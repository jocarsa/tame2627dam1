from lxml import etree
import requests

respuesta = requests.get("https://www.aemet.es/xml/municipios/localidad_46169.xml")

xml = etree.fromstring(respuesta.content)

print(xml.find("nombre").text)