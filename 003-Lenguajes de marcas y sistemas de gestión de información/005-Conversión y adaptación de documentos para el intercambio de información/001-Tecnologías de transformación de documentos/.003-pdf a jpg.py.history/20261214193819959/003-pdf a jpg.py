# pip install pymupdf

import pymupdf
import os

# Abrimos el PDF original
documento = pymupdf.open("manual.pdf")

# Creamos la carpeta de salida
os.makedirs("paginas", exist_ok=True)

# Para cada una de las páginas
for i, pagina in enumerate(documento):

    # Convertimos la página en una imagen
    imagen = pagina.get_pixmap(dpi=150)

    # Guardamos la página como JPG
    filename = f"paginas/pagina_{i+1:03d}.jpg"
    imagen.save(filename)

    print(f"Created: {filename}")

# Cerramos el documento
documento.close()