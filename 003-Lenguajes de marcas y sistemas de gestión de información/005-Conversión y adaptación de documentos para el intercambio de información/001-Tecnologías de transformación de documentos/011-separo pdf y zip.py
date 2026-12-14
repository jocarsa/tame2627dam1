import sys
import io
import zipfile
from pypdf import PdfReader, PdfWriter

# Recibimos los parámetros desde PHP
ruta = sys.argv[1]
ruta_zip = sys.argv[2]

# Abrimos el PDF original
reader = PdfReader(ruta)

# Creamos el archivo ZIP
with zipfile.ZipFile(ruta_zip, "w", zipfile.ZIP_DEFLATED) as archivo_zip:

    # Para cada una de las páginas
    for i, page in enumerate(reader.pages):

        # Creamos un PDF individual
        writer = PdfWriter()
        writer.add_page(page)

        # Guardamos el PDF en memoria
        memoria = io.BytesIO()
        writer.write(memoria)

        # Introducimos el PDF dentro del ZIP
        nombre = f"pagina_{i+1:03d}.pdf"

        archivo_zip.writestr(nombre, memoria.getvalue())

        print("Añadido:", nombre)

print("ZIP creado correctamente")