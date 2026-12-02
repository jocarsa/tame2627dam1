import requests

respuesta = requests.get("https://www.aemet.es/es/eltiempo/prediccion/municipios/mislata-id46169")

print(respuesta.text)