// =========================================================================
// 02. COMPORTAMIENTO VISUAL DEL EDITOR, TOASTS Y NÚMEROS DE LÍNEA
// =========================================================================

function showToast(emoji, message) {
  const toastEl = document.getElementById('appToast');
  const toastBody = document.getElementById('toastMessage');
  toastBody.innerHTML = `<span class="me-2 fs-5">${emoji}</span> ${message}`;

  if (!toastInstance) {
    toastInstance = new bootstrap.Toast(toastEl, { delay: 3000 });
  }
  toastInstance.show();
}

function scrollToTop() {
  editor.focus();
  editor.setSelectionRange(0, 0);
  editor.scrollTop = 0;
  lineNumbers.scrollTop = 0;
}

function scrollToBottom() {
  editor.focus();
  const length = editor.value.length;
  editor.setSelectionRange(length, length);
  editor.scrollTop = editor.scrollHeight;
  lineNumbers.scrollTop = editor.scrollHeight;
}

function htmlToPlainText(html) {
  if (!html) return '';
  let temp = document.createElement('div');
  temp.innerHTML = html;

  temp.querySelectorAll('br').forEach(br => br.replaceWith('\n'));
  temp.querySelectorAll('p, div, blockquote, h1, h2, h3, h4, h5, h6, li').forEach(el => {
    el.after('\n');
  });

  return temp.textContent || temp.innerText || '';
}

function applyFontSize() {
  document.documentElement.style.setProperty('--editor-font-size', `${EDITOR_FONT_SIZE_PX}px`);
  const minWidth = Math.max(70, EDITOR_FONT_SIZE_PX * 2.5);
  lineNumbers.style.minWidth = `${minWidth}px`;
}

function updateLineNumbers() {
  const lines = editor.value.split('\n');

  const style = window.getComputedStyle(editor);
  textMirror.style.fontSize = style.fontSize;
  textMirror.style.fontFamily = style.fontFamily;
  textMirror.style.lineHeight = style.lineHeight;
  textMirror.style.padding = style.padding;
  textMirror.style.width = `${editor.clientWidth}px`;

  textMirror.textContent = 'M';
  const singleLineHeight = textMirror.getBoundingClientRect().height;

  let numbersFragment = document.createDocumentFragment();

  lines.forEach((lineText, index) => {
    const lineNum = index + 1;
    textMirror.textContent = lineText || ' ';
    const totalHeight = textMirror.getBoundingClientRect().height;

    const span = document.createElement('span');
    span.style.height = `${totalHeight}px`;
    span.style.lineHeight = style.lineHeight;
    span.textContent = lineNum;
    numbersFragment.appendChild(span);
  });

  lineNumbers.innerHTML = '';
  lineNumbers.appendChild(numbersFragment);
  lineNumbers.scrollTop = editor.scrollTop;
}

// Copiar todo el contenido del tab activo al portapapeles
function copiarContenidoTabActivo() {
  const texto = editor.value || '';
  if (!texto) {
    showToast('⚠️', 'La pestaña actual no tiene contenido para copiar.');
    return;
  }

  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(texto)
      .then(() => {
        showToast('📸', '¡Contenido copiado exitosamente en el portapapeles!');
      })
      .catch(err => {
        console.error('Error al copiar:', err);
        fallbackCopiarTexto(texto);
      });
  } else {
    fallbackCopiarTexto(texto);
  }
}

function fallbackCopiarTexto(texto) {
  const tempInput = document.createElement('textarea');
  tempInput.value = texto;
  document.body.appendChild(tempInput);
  tempInput.select();
  try {
    document.execCommand('copy');
    showToast('📸', '¡Contenido copiado exitosamente en el portapapeles!');
  } catch (e) {
    showToast('❌', 'No se pudo copiar el contenido.');
  }
  document.body.removeChild(tempInput);
}

// Eventos de teclado y scroll del editor
editor.addEventListener('keydown', (e) => {
  if (e.key === 'Tab') {
    e.preventDefault();
    const start = editor.selectionStart;
    const end = editor.selectionEnd;
    editor.value = editor.value.substring(0, start) + '  ' + editor.value.substring(end);
    editor.selectionStart = editor.selectionEnd = start + 2;
    editor.dispatchEvent(new Event('input'));
  }
});

editor.addEventListener('scroll', () => {
  lineNumbers.scrollTop = editor.scrollTop;
});

editor.addEventListener('input', () => {
  const currentTab = state.tabs.find(t => t.id === state.activeTabId);
  if (currentTab) currentTab.content = editor.value;
  updateLineNumbers();
});

window.addEventListener('resize', updateLineNumbers);
btnFloatingTop.addEventListener('click', scrollToTop);
btnFloatingBottom.addEventListener('click', scrollToBottom);

if (btnFloatingCopyContent) {
  btnFloatingCopyContent.addEventListener('click', copiarContenidoTabActivo);
}