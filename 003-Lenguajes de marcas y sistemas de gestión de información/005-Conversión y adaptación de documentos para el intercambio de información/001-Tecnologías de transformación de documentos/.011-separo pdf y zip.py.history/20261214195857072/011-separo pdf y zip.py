import sys
from pypdf import PdfReader, PdfWriter
import os

# Recibimos la ruta del PDF desde PHP
ruta = sys.argv[1]

# Abrimos el PDF
reader = PdfReader(ruta)

# Creamos la carpeta de salida
os.makedirs("paginas", exist_ok=True)

# Para cada una de las páginas
for i, page in enumerate(reader.pages):
    writer = PdfWriter()
    writer.add_page(page)

    filename = f"paginas/pagina_{i+1:03d}.pdf"

    with open(filename, "wb") as file:
        writer.write(file)