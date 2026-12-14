# pip install pymupdf

import pymupdf
import os

# Creamos un documento PDF vacío
documento = pymupdf.open()

# Recorremos las imágenes de la carpeta
for archivo in sorted(os.listdir("paginas")):

    if archivo.lower().endswith(".jpg"):

        # Abrimos la imagen
        imagen = pymupdf.open("paginas/" + archivo)

        # Convertimos la imagen a PDF
        pdf = pymupdf.open("pdf", imagen.convert_to_pdf())

        # Añadimos la página al documento
        documento.insert_pdf(pdf)

        # Cerramos los archivos temporales
        pdf.close()
        imagen.close()

        print(f"Añadido: {archivo}")

# Guardamos el documento PDF
documento.save("manual_reconstruido.pdf")

# Cerramos el documento
documento.close()