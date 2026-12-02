from lxml import etree
import requests

respuesta = requests.get("https://www.aemet.es/xml/municipios/localidad_46169.xml")

xml = etree.fromstring(respuesta.content)

print(xml.findtext('.//dia[@fecha="2026-11-30"]/prob_precipitacion[@periodo="00-24"]'))