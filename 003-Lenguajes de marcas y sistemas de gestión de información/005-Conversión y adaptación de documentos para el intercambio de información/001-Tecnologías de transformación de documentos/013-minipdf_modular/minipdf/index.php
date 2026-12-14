<?php
setlocale(LC_CTYPE, 'C.UTF-8');
$opciones = [
  'separar' => ['Separar PDF', 'Un PDF por página', 'pdf', false, 'paginas.zip', 'separar_pdf.py'],
  'unir' => ['Unir PDF', 'Combina varios documentos', 'pdf', true, 'unido.pdf', 'unir_pdf.py'],
  'pdfajpg' => ['PDF a JPG', 'Una imagen por página', 'pdf', false, 'imagenes.zip', 'pdf_a_jpg.py'],
  'jpgapdf' => ['JPG a PDF', 'Convierte varias imágenes', 'jpg', true, 'imagenes.pdf', 'jpg_a_pdf.py']
];
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $carpeta = null;
  try {
    $operacion = $_POST['operacion'] ?? '';
    if (!is_string($operacion) || !isset($opciones[$operacion])) throw new Exception('Operación inválida');
    $opcion = $opciones[$operacion];
    $subidas = $_FILES['archivos'] ?? null;
    if (!$subidas || !is_array($subidas['name'])) throw new Exception('Selecciona los archivos');
    $cantidad = count($subidas['name']);
    if ($cantidad < 1 || $cantidad > 20 || (!$opcion[3] && $cantidad !== 1)) throw new Exception('Cantidad de archivos incorrecta');
    $temporal = sys_get_temp_dir().'/minipdf_'.bin2hex(random_bytes(16));
    if (!mkdir($temporal, 0700)) throw new Exception('No se pudo crear la carpeta temporal');
    $carpeta = $temporal;
    $archivos = [];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    foreach ($subidas['name'] as $i => $nombre) {
      if ($subidas['error'][$i] !== UPLOAD_ERR_OK) throw new Exception('Error al subir un archivo');
      if ($subidas['size'][$i] > 25*1024*1024) throw new Exception('Máximo 25 MB por archivo');
      $tmp = $subidas['tmp_name'][$i];
      $mime = $finfo->file($tmp);
      if ($mime !== ($opcion[2] === 'pdf' ? 'application/pdf' : 'image/jpeg')) throw new Exception('Tipo de archivo incorrecto');
      $ruta = $carpeta.'/entrada_'.$i.'.'.$opcion[2];
      if (!move_uploaded_file($tmp, $ruta)) throw new Exception('No se pudo guardar el archivo');
      $archivos[] = $ruta;
    }
    $destino = $carpeta.'/'.$opcion[4];
    $script = __DIR__.'/herramientas/'.$opcion[5];
    $argumentos = array_merge([$script, $destino], $archivos);
    $comando = '/usr/bin/timeout 120s /usr/bin/python3 '.implode(' ', array_map('escapeshellarg', $argumentos)).' 2>&1';
    exec($comando, $salida, $codigo);
    if ($codigo !== 0 || !is_file($destino)) {
      error_log(implode("\n", $salida));
      throw new Exception('No se pudo procesar el documento. Comprueba los archivos y el registro de Apache.');
    }
    header('Content-Type: '.(str_ends_with($destino, '.zip') ? 'application/zip' : 'application/pdf'));
    header('Content-Disposition: attachment; filename="'.$opcion[4].'"');
    header('Content-Length: '.filesize($destino));
    readfile($destino);
  } catch (Throwable $e) {
    $error = $e->getMessage();
  } finally {
    if ($carpeta !== null) {
      foreach (glob($carpeta.'/*') as $archivo) unlink($archivo);
      rmdir($carpeta);
    }
  }
  if ($error === '') exit;
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>MiniPDF</title>
<link rel="stylesheet" href="estilo.css">
</head>
<body>
<header><strong>Mini<span>PDF</span></strong><small>Herramientas para documentos</small></header>
<main>
<h1>Todo lo que necesitas para tus PDF</h1>
<p>Separa, combina y convierte documentos desde tu navegador.</p>
<?php if ($error !== '') { ?><p class="error"><?= htmlspecialchars($error) ?></p><?php } ?>
<section class="herramientas">
<?php foreach ($opciones as $clave => $opcion) { ?>
<article>
<div class="simbolo"><?= $opcion[2] === 'jpg' ? 'JPG' : 'PDF' ?></div>
<h2><?= $opcion[0] ?></h2>
<p><?= $opcion[1] ?></p>
<form method="POST" enctype="multipart/form-data">
<input type="hidden" name="operacion" value="<?= $clave ?>">
<input type="file" name="archivos[]" accept="<?= $opcion[2] === 'pdf' ? '.pdf' : '.jpg,.jpeg' ?>" <?= $opcion[3] ? 'multiple' : '' ?> required>
<ol class="orden"></ol>
<button>Convertir y descargar</button>
</form>
</article>
<?php } ?>
</section>
</main>
<script>
document.querySelectorAll('input[type=file]').forEach(input => {
  input.addEventListener('change', () => {
    const lista = input.nextElementSibling;
    lista.replaceChildren();
    Array.from(input.files).forEach(archivo => {
      const li = document.createElement('li');
      li.textContent = archivo.name;
      lista.append(li);
    });
  });
});
</script>
</body>
</html>
