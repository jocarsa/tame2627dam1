import requests

respuesta = requests.get("https://jocarsa.com")

print(respuesta.text)