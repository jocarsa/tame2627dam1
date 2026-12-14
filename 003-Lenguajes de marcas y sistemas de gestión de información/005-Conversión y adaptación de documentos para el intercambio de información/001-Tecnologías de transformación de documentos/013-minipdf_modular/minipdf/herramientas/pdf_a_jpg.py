import sys
import zipfile
import pymupdf

# Recibimos el destino y los archivos desde PHP
destino, *archivos = sys.argv[1:]

with pymupdf.open(archivos[0]) as documento:
    with zipfile.ZipFile(destino, 'w', zipfile.ZIP_DEFLATED) as zip:
        for i, pagina in enumerate(documento, 1):
            imagen = pagina.get_pixmap(dpi=150, alpha=False)
            zip.writestr(f'pagina_{i:03d}.jpg', imagen.tobytes('jpeg'))
