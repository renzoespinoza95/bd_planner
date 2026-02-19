<?php
// /routes/modelo_pmt.php

// INICIO (incluye la vista con el frontend)
Flight::route('GET /modelo_pmt/inicio', function () {
    include DEFINITION;
    login_admin::autentificar_administrador();
    global $path_public; // definido en tu bootstrap
    include $path_public . '/admin/tab_modelo_pmt/inicio.php';
});

// ===== Helpers de subida =====
function mpmt_upload_dir() {
    include DEFINITION;
    $rel = VARPATH . '/pics/modelo_pmt';
    $abs = rtrim($path_public, '/').$rel;
    if (!is_dir($abs)) @mkdir($abs, 0775, true);
    return [$abs, $rel];
}
function mpmt_sanitize_filename($name) {
    $name = preg_replace('/[^A-Za-z0-9_\.-]/', '_', $name);
    return substr($name, 0, 140);
}
function mpmt_move_image($file) {
    if (!$file || !isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) return [null, null];
    $allowed = ['jpg','jpeg','png','gif','webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) throw new Exception('Formato de imagen no permitido');
    if ($file['size'] > 10*1024*1024) throw new Exception('Imagen excede 10MB');

    list($abs, $rel) = mpmt_upload_dir();
    $base = date('Ymd_His').'_'.bin2hex(random_bytes(3)).'.'.$ext;
    $safe = mpmt_sanitize_filename($base);
    $dest_abs = $abs.'/'.$safe;
    if (!move_uploaded_file($file['tmp_name'], $dest_abs)) throw new Exception('No se pudo guardar la imagen');
    $dest_rel = $rel.'/'.$safe; // para URL pública
    return [$dest_abs, $dest_rel];
}
function mpmt_delete_image_path($rel_url) {
    include DEFINITION;
    if (!$rel_url) return;    
    $abs = rtrim(VARPATH, '/').$rel_url;
    if (is_file($abs)) @unlink($abs);
}

/**
 * Devuelve la ruta absoluta donde guardar el archivo en PICS_MODELO_FULL.
 */
function mpmt_full_path(string $filename): string {
    include DEFINITION;
    return VARPATH . vari('PICS_MODELO_FULL') . '/' . $filename;
}

/**
 * Borra el archivo (si existe) en PICS_MODELO_FULL.
 */
function mpmt_delete_full(?string $filename): void {
    if (!$filename) return;
    $abs = mpmt_full_path($filename);
    if (is_file($abs)) @unlink($abs);
}

/**
 * Procesa $_FILES['img'] como en el ejemplo:
 * - Usa SimpleImage
 * - No escala hacia arriba
 * - Redimensiona si excede IMG_FULL
 * - Guarda en VARPATH + PICS_MODELO_FULL
 * Devuelve el nombre final (destName).
 */
function procesarImagenModelo(array $file, string $destName): string {
    include DEFINITION;

    if (empty($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new Exception('Falta archivo img o error en la subida');
    }

    // Validación simple de extensión (opcional)
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
        throw new Exception('Formato de imagen no permitido');
    }

    $si = new SimpleImage();
    $si->load($file['tmp_name']);
    $originalWidth = (int) $si->getWidth();

    $maxFull = (int) vari('IMG_FULL');
    if ($originalWidth > $maxFull) {
        $si->resizeToWidth($maxFull);
    }

    // Asegurar carpeta destino
    $absPath = mpmt_full_path($destName);
    $dir = dirname($absPath);
    if (!is_dir($dir)) @mkdir($dir, 0775, true);

    $si->save($absPath);

    return $destName;
}


Flight::route('GET /modelo_pmt/listar', function() {
    include DEFINITION;
    // Charset
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    // 1) Fallback si PICS_MODELO_FULL no está definido
    $base = $varhost . vari('PICS_MODELO_FULL');

    // 2) (Opcional) silencia sólo "Deprecated" en esta ruta
    $oldLevel = error_reporting();
    error_reporting($oldLevel & ~E_DEPRECATED);

    $fmt = '%Y-%m-%d %H:%i:%s';
    // 3) Query usando placeholder %s
    $rows = DB::query("
    SELECT 
        m.modelo_pmt_id, 
        m.desc01, 
        m.desc02, 
        m.prompt, 
        m.img, 
        m.tipo_pmt_id,
        DATE_FORMAT(m.fecha_creacion, %s) AS fecha_creacion,
        t.descripcion AS tipo_desc,
        CASE 
            WHEN m.img IS NOT NULL AND m.img <> '' 
            THEN CONCAT(%s, '/', m.img)
            ELSE NULL
        END AS img_url
    FROM modelo_pmt m
    LEFT JOIN tipo_pmt t ON t.tipo_pmt_id = m.tipo_pmt_id
    ORDER BY m.modelo_pmt_id DESC
    ", $fmt, $base);


    // 4) Restaura nivel de errores
    error_reporting($oldLevel);

    // 5) Respuesta JSON limpia
    Flight::json($rows);
});



    // CREAR (multipart)
    Flight::route('POST /modelo_pmt/crear', function() {
        DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");  

        try {
            $desc01      = trim((string)($_POST['desc01'] ?? ''));
            $desc02      = trim((string)($_POST['desc02'] ?? ''));
            $tipo_pmt_id = intval($_POST['tipo_pmt_id'] ?? 0);
            $prompt      = (string)($_POST['prompt'] ?? '');

            if ($desc01 === '' || $tipo_pmt_id <= 0) {
                Flight::json(['status'=>'error','msg'=>'Datos incompletos','debug'=>[
                    'desc01'=>$desc01, 'tipo_pmt_id'=>$_POST['tipo_pmt_id'] ?? null
                ]], 400);
                return;
            }

            // dentro de /modelo_pmt/crear, antes de decidir el $imgName:
            $imgName = null;

            // 1) Si viene archivo, como ya lo tienes:
            if (!empty($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK) {
                $ext  = strtolower(pathinfo($_FILES['img']['name'], PATHINFO_EXTENSION));
                $imgName = uniqid('modelo_', true) . '.' . $ext;
                procesarImagenModelo($_FILES['img'], $imgName);
            }
            // 2) Si no hay archivo pero sí foto_base64 (data URL)
            else if (!empty($_POST['foto_base64'])) {
                $dataUrl = $_POST['foto_base64'];
                if (preg_match('#^data:image/(png|jpe?g|gif|webp);base64,#i', $dataUrl, $m)) {
                    $ext = strtolower($m[1] === 'jpeg' ? 'jpg' : $m[1]);
                    $raw = base64_decode(preg_replace('#^data:image/[^;]+;base64,#i', '', $dataUrl));
                    if ($raw !== false) {
                        $tmp = tempnam(sys_get_temp_dir(), 'sn_');
                        file_put_contents($tmp, $raw);
                        // simular $_FILES para reutilizar el mismo flujo
                        $fake = ['tmp_name'=>$tmp, 'name'=>'summernote.'.$ext, 'error'=>UPLOAD_ERR_OK];
                        $imgName = uniqid('modelo_', true) . '.' . $ext;
                        procesarImagenModelo($fake, $imgName);
                        @unlink($tmp);
                    }
                }
            }


            DB::insert('modelo_pmt', [
                'desc01'         => $desc01,
                'desc02'         => $desc02,
                'prompt'         => $prompt,
                'img'            => $imgName, // solo filename
                'tipo_pmt_id'    => $tipo_pmt_id,
                'fecha_creacion' => date('Y-m-d H:i:s')
            ]);

            Flight::json([
                'status'   => 'ok',
                'insertId' => DB::insertId(),
                'img_url'  => $imgName ? vari('PICS_MODELO_FULL').'/'.$imgName : null
            ]);
        } catch (Exception $e) {
            Flight::json(['status'=>'error','msg'=>$e->getMessage()], 500);
        }
    });


// EDITAR (multipart)
Flight::route('POST /modelo_pmt/editar', function() {
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    try {
        $id          = intval($_POST['modelo_pmt_id'] ?? 0);
        $desc01      = trim((string)($_POST['desc01'] ?? ''));
        $tipo_pmt_id = intval($_POST['tipo_pmt_id'] ?? 0);
        $prompt_raw  = (string)($_POST['prompt'] ?? '');

        if ($id <= 0 || $desc01 === '' || $tipo_pmt_id <= 0) {
            Flight::json([
                'status' => 'error',
                'msg'    => 'Datos inválidos',
                'debug'  => compact('id','desc01','tipo_pmt_id')
            ], 400);
            return;
        }

        // 📌 Obtener estado actual
        $antes = DB::queryFirstRow("
            SELECT desc01, tipo_pmt_id, prompt
            FROM modelo_pmt
            WHERE modelo_pmt_id = %i
        ", $id);

        if (!$antes) {
            Flight::json(['status'=>'error','msg'=>'Registro no encontrado'], 404);
            return;
        }

        // ✅ ESCAPAR PROMPT PARA GUARDAR CÓDIGO
        $prompt_guardar = $prompt_raw;

        $test = DB::queryFirstRow(
          "SELECT modelo_pmt_id FROM modelo_pmt WHERE modelo_pmt_id = %i",
          $id
        );

        $currentDb = DB::queryFirstField("SELECT DATABASE()");

        // 📌 como se usa mediumtext es mejor usar el update de esta manera xq la forma clasica de update no actualiza bien cuando es mediumtext

        DB::query("
            UPDATE modelo_pmt
            SET desc01=%s,
                tipo_pmt_id=%i,
                prompt=%s
            WHERE modelo_pmt_id=%i
        ", $desc01, $tipo_pmt_id, $prompt_guardar, $id);

        $rows = DB::affectedRows();

        $afterUpdate = DB::queryFirstRow(
          "SELECT desc01, prompt FROM modelo_pmt WHERE modelo_pmt_id=%i",
          $id
        );

        $autocommit = DB::queryFirstField("SELECT @@autocommit");


        Flight::json([
            'status' => 'ok',
            'msg'    => 'Modelo actualizado',
            'debug'  => [
                'modelo_pmt_id' => $id,

                'antes' => [
                    'desc01'            => $antes['desc01'] ?? null,
                    'tipo_pmt_id'       => $antes['tipo_pmt_id'] ?? null,
                    'prompt_length_bd'  => isset($antes['prompt']) 
                                            ? strlen($antes['prompt']) 
                                            : null
                ],

                'despues' => [
                    'desc01'            => $desc01,
                    'tipo_pmt_id'       => $tipo_pmt_id,
                    'prompt_length_new' => strlen($prompt_guardar)
                ],

                'prompt_escapado' => true,
                'existe_en_bd' => $test ? true : false,
                'prompt_igual' => ($antes['prompt'] === $prompt_guardar),
                'post_update_desc01' => $afterUpdate['desc01'],
                'post_update_prompt_length' => strlen($afterUpdate['prompt']),
                'db_actual' => $currentDb,
                'autocommit' => $autocommit,
                'rows_affected'   => $rows
            ]
        ]);
    } catch (Exception $e) {
        Flight::json([
            'status' => 'error',
            'msg'    => $e->getMessage()
        ], 500);
    }
});



// ELIMINAR (borra archivo si existe)
Flight::route('POST /modelo_pmt/eliminar', function() {
    $data = Flight::request()->data->getData();
    $id = intval($data['modelo_pmt_id'] ?? 0);
    if ($id <= 0) {
        Flight::json(['status'=>'error','msg'=>'ID inválido'], 400);
        return;
    }

    DB::startTransaction();
    try {
        $curr = DB::queryFirstRow("SELECT img FROM modelo_pmt WHERE modelo_pmt_id=%i", $id);
        if ($curr && $curr['img']) {
            mpmt_delete_full($curr['img']);
        }
        DB::delete('modelo_pmt', "modelo_pmt_id=%i", $id);
        DB::commit();
        Flight::json(['status'=>'ok']);
    } catch (Exception $e) {
        DB::rollback();
        Flight::json(['status'=>'error','msg'=>$e->getMessage()], 500);
    }
});

Flight::route('GET /modelo_pmt/detalle/@id', function ($id) {
    include DEFINITION;
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    // Base para armar la URL (ajusta si necesitas host absoluto)
    $base = $varhost . vari('PICS_MODELO_FULL');
    if (!$base) { $base = '/pics/modelo_pmt'; }
    $base = rtrim($base, '/');

    $row = DB::queryFirstRow("
        SELECT
            m.*,
            t.descripcion AS tipo_pmt_desc,
            CASE
              WHEN m.img IS NULL OR m.img = ''
                THEN NULL
              ELSE CONCAT(%s, '/', m.img)
            END AS img_url
        FROM modelo_pmt m
        LEFT JOIN tipo_pmt t ON t.tipo_pmt_id = m.tipo_pmt_id
        WHERE m.modelo_pmt_id = %i
    ", $base, (int)$id);


    Flight::json($row);
});

// ACTUALIZAR FOTO (BLOB) vía Summernote HTML
Flight::route('POST /modelo_pmt/foto', function () {
    DB::query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

    $id = intval($_POST['modelo_pmt_id'] ?? 0);
    if ($id <= 0) {
        Flight::json(['status'=>'error','msg'=>'ID inválido'], 400);
        return;
    }

    // Traer imagen actual para borrarla después
    $curr = DB::queryFirstRow("SELECT img FROM modelo_pmt WHERE modelo_pmt_id=%i", $id);
    if (!$curr) {
        Flight::json(['status'=>'error','msg'=>'Registro no encontrado'], 404);
        return;
    }
    $old = $curr['img'];

    // Debe llegar una dataURL
    $dataUrl = $_POST['foto_base64'] ?? '';
    if (!preg_match('#^data:image/(png|jpe?g|gif|webp);base64,#i', $dataUrl, $m)) {
        Flight::json(['status'=>'error','msg'=>'Imagen base64 no recibida o formato no soportado'], 400);
        return;
    }

    try {
        $ext = strtolower($m[1] === 'jpeg' ? 'jpg' : $m[1]);
        $raw = base64_decode(preg_replace('#^data:image/[^;]+;base64,#i', '', $dataUrl));
        if ($raw === false) throw new Exception('Base64 inválido');

        // Guardar como archivo temporal para pasar por el mismo pipeline
        $tmp = tempnam(sys_get_temp_dir(), 'sn_');
        file_put_contents($tmp, $raw);
        $fake = ['tmp_name'=>$tmp, 'name'=>'sn.'.$ext, 'error'=>UPLOAD_ERR_OK];

        // Procesar y guardar en PICS_MODELO_FULL
        $newName = uniqid('modelo_', true) . '.' . $ext;
        procesarImagenModelo($fake, $newName);
        @unlink($tmp);

        // Borrar anterior si existía
        if ($old && $old !== $newName) {
            mpmt_delete_full($old);
        }

        // Actualizar BD
        DB::update('modelo_pmt', ['img' => $newName], "modelo_pmt_id=%i", $id);

        $base = vari('PICS_MODELO_FULL');
        Flight::json(['status'=>'ok', 'img_url' => $base . '/' . $newName]);
    } catch (Exception $e) {
        Flight::json(['status'=>'error','msg'=>$e->getMessage()], 500);
    }
});

Flight::route('GET /tipo_pmt/listar', function() {
  DB::query("SET NAMES 'utf8mb4'");
  Flight::json(DB::query("SELECT * FROM tipo_pmt ORDER BY tipo_pmt_id DESC"));
});

Flight::route('POST /tipo_pmt/editar', function() {
  
    $data = Flight::request()->data;

    $id   = intval($data->tipo_pmt_id ?? 0);
    $desc = trim((string)($data->descripcion ?? ''));


  if ($id <= 0 || $desc === '') {
    Flight::json(['status'=>'error','msg'=>'Datos inválidos'], 400);
    return;
  }

  DB::update('tipo_pmt', ['descripcion'=>$desc], "tipo_pmt_id=%i", $id);
  Flight::json(['status'=>'ok']);
});


Flight::route('POST /tipo_pmt/eliminar', function() {
  $data = Flight::request()->data->getData();
  $id = intval($data['tipo_pmt_id'] ?? 0);

  if ($id <= 0) {
    Flight::json(['status'=>'error','msg'=>'ID inválido'], 400);
    return;
  }

  // Protección: si está en uso
  $uso = DB::queryFirstField(
    "SELECT COUNT(*) FROM modelo_pmt WHERE tipo_pmt_id=%i", $id
  );
  if ($uso > 0) {
    Flight::json(['status'=>'error','msg'=>'Tipo en uso, no se puede eliminar'], 409);
    return;
  }

  DB::delete('tipo_pmt', "tipo_pmt_id=%i", $id);
  Flight::json(['status'=>'ok']);
});

Flight::route('POST /tipo_pmt/crear', function() {
  $data = Flight::request()->data;   // 👈 aquí está el JSON
  $desc = trim((string)($data->descripcion ?? ''));

  if ($desc === '') {
    Flight::json(['status'=>'error','msg'=>'Descripción requerida'], 400);
    return;
  }

  DB::insert('tipo_pmt', [
    'descripcion' => $desc
  ]);

  Flight::json([
    'status'   => 'ok',
    'insertId' => DB::insertId()
  ]);
});


Flight::route('POST /tipo_pmt/favorito', function() {

  DB::query("SET NAMES 'utf8mb4'");

  $data = Flight::request()->data->getData();
  $id = intval($data['tipo_pmt_id'] ?? 0);

  if ($id <= 0) {
    Flight::json(['status'=>'error','msg'=>'ID inválido'], 400);
    return;
  }

  $row = DB::queryFirstRow(
    "SELECT is_favorito FROM tipo_pmt WHERE tipo_pmt_id=%i",
    $id
  );

  if (!$row) {
    Flight::json(['status'=>'error','msg'=>'Registro no encontrado'], 404);
    return;
  }

  $nuevo = ($row['is_favorito'] == 1) ? 0 : 1;

  DB::update(
    'tipo_pmt',
    ['is_favorito' => $nuevo],
    "tipo_pmt_id=%i",
    $id
  );

  Flight::json([
    'status' => 'ok',
    'is_favorito' => $nuevo
  ]);
});


