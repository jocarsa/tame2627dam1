# pip install pypdf

from pypdf import PdfReader, PdfWriter
import os

# Open the original PDF
reader = PdfReader("manual.pdf")

# Create the output folder
os.makedirs("paginas", exist_ok=True)

# Par cada una de las paginas
for i, page in enumerate(reader.pages):
    writer = PdfWriter()
    writer.add_page(page)

    filename = f"pages/page_{i+1:03d}.pdf"

    with open(filename, "wb") as file:
        writer.write(file)

    print(f"Created: {filename}")