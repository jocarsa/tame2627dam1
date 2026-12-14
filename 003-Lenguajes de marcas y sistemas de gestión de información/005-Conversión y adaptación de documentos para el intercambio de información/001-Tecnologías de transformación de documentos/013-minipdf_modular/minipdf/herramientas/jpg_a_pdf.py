import sys
import pymupdf

# Recibimos el destino y los archivos desde PHP
destino, *archivos = sys.argv[1:]

with pymupdf.open() as documento:
    for archivo in archivos:
        with pymupdf.open(archivo) as imagen:
            with pymupdf.open('pdf', imagen.convert_to_pdf()) as pdf:
                documento.insert_pdf(pdf)
    documento.save(destino)
