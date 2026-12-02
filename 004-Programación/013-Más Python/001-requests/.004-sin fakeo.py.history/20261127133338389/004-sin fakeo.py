import requests

respuesta = requests.get("https://www.aemet.es/xml/municipios/localidad_46169.xml")

print(respuesta.text)