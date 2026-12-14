import sys
from pypdf import PdfWriter

# Recibimos el destino y los archivos desde PHP
destino, *archivos = sys.argv[1:]

writer = PdfWriter()
for archivo in archivos:
    writer.append(archivo)
with open(destino, 'wb') as salida:
    writer.write(salida)
