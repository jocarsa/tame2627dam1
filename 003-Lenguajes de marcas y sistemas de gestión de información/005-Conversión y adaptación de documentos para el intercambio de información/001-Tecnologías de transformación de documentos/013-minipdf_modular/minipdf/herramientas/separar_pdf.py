import sys
import io
import zipfile
from pypdf import PdfReader, PdfWriter

# Recibimos el destino y los archivos desde PHP
destino, *archivos = sys.argv[1:]

reader = PdfReader(archivos[0])
with zipfile.ZipFile(destino, 'w', zipfile.ZIP_DEFLATED) as zip:
    for i, pagina in enumerate(reader.pages, 1):
        writer = PdfWriter()
        writer.add_page(pagina)
        memoria = io.BytesIO()
        writer.write(memoria)
        zip.writestr(f'pagina_{i:03d}.pdf', memoria.getvalue())
