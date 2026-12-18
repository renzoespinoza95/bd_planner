// =========================================================================
// 01. ESTADO GLOBAL, VARIABLES DOM E INSTANCIAS
// =========================================================================
const EDITOR_FONT_SIZE_PX = 20;

let apiData = [];
let modalPmtInstance = null;
let modalNuevoTabInfoInstance = null;
let toastInstance = null;

let state = {
  tabs: [],
  activeTabId: null,
  nextId: 1
};

let tabsPendientesPorNombrar = [];
let tabPendienteActual = null;
let modoEdicionIndividual = false;
let draggedTabId = null;

// Elementos del Editor y Pestañas
const tabsContainer = document.getElementById('tabsContainer');
const btnAddTab = document.getElementById('btnAddTab');
const editorWrapper = document.querySelector('.editor-wrapper');
const editor = document.getElementById('editor');
const lineNumbers = document.getElementById('lineNumbers');
const textMirror = document.getElementById('textMirror');

// Botones Flotantes
const btnFloatingCopyTab = document.getElementById('btnFloatingCopyTab');
const btnFloatingToggleImgs = document.getElementById('btnFloatingToggleImgs');
const btnFloatingTop = document.getElementById('btnFloatingTop');
const btnFloatingBottom = document.getElementById('btnFloatingBottom');
const btnFloatingCopyContent = document.getElementById('btnFloatingCopyContent');
const btnFloatingEdit = document.getElementById('btnFloatingEdit');
const btnFloatingFolder = document.getElementById('btnFloatingFolder');
const btnFloatingSave = document.getElementById('btnFloatingSave');

// Modal Catálogo de Clips (Pestañas superiores y tarjetas)
const navTabsTiposContainer = document.getElementById('navTabsTiposContainer');
const listaModelosContainer = document.getElementById('listaModelosContainer');
const lblModelosTitle = document.getElementById('lblModelosTitle');
const txtBuscarModeloPmt = document.getElementById('txtBuscarModeloPmt');
const btnFiltroUsados = document.getElementById('btnFiltroUsados');

// Modal Asignar/Editar Tab
const txtNuevoTabDesc01 = document.getElementById('txtNuevoTabDesc01');
const selNuevoTabTipo = document.getElementById('selNuevoTabTipo');
const btnConfirmarGuardarTab = document.getElementById('btnConfirmarGuardarTab');
const btnOmitirGuardarTab = document.getElementById('btnOmitirGuardarTab');
const lblTabActualPrompt = document.getElementById('lblTabActualPrompt');
