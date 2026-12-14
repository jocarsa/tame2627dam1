import sys
import os
from pypdf import PdfReader, PdfWriter

# Recibimos la ruta desde PHP
ruta = sys.argv[1]

print("Archivo recibido:", ruta)

# Obtenemos la carpeta del script
directorio = os.path.dirname(os.path.abspath(__file__))

# Abrimos el PDF
reader = PdfReader(ruta)

# Creamos la carpeta de salida
carpeta = os.path.join(directorio, "paginas")
os.makedirs(carpeta, exist_ok=True)

# Para cada una de las páginas
for i, page in enumerate(reader.pages):

    writer = PdfWriter()
    writer.add_page(page)

    filename = os.path.join(
        carpeta,
        f"pagina_{i+1:03d}.pdf"
    )

    with open(filename, "wb") as file:
        writer.write(file)

    print("Creado:", filename)

print("Proceso finalizado correctamente")