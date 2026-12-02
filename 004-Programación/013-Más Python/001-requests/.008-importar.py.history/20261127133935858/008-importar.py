from lxml import etree
import requests
import sqlite3
from pathlib import Path

ruta = Path(__file__).resolve().parent

respuesta = requests.get(
    "https://www.aemet.es/xml/municipios/localidad_46169.xml",
    timeout=30
)

respuesta.raise_for_status()

xml = etree.fromstring(respuesta.content)

conexion = sqlite3.connect(ruta / "meteorologia.db")
cursor = conexion.cursor()

cursor.execute("""
    CREATE TABLE IF NOT EXISTS temperaturas (
        fecha TEXT PRIMARY KEY,
        maxima INTEGER NOT NULL,
        minima INTEGER NOT NULL
    )
""")

for dia in xml.findall(".//prediccion/dia"):

    fecha = dia.get("fecha")
    maxima = dia.findtext("temperatura/maxima")
    minima = dia.findtext("temperatura/minima")

    cursor.execute("""
        INSERT INTO temperaturas (fecha, maxima, minima)
        VALUES (?, ?, ?)
        ON CONFLICT(fecha) DO UPDATE SET
            maxima = excluded.maxima,
            minima = excluded.minima
    """, (fecha, int(maxima), int(minima)))

    print(fecha, maxima, minima)

conexion.commit()
conexion.close()