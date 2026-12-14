# pip install pypdf

from pypdf import PdfReader, PdfWriter
import os

# Creamos el documento PDF de destino
writer = PdfWriter()

# Recorremos los archivos de la carpeta ordenados por nombre
for archivo in sorted(os.listdir("paginas")):

    # Comprobamos que el archivo sea un PDF
    if archivo.lower().endswith(".pdf"):

        # Abrimos el documento PDF
        reader = PdfReader("paginas/" + archivo)

        # Añadimos todas sus páginas al documento de destino
        for pagina in reader.pages:
            writer.add_page(pagina)

        print(f"Añadido: {archivo}")

# Guardamos el documento resultante
with open("manual_unido.pdf", "wb") as file:
    writer.write(file)

print("PDF unido correctamente")