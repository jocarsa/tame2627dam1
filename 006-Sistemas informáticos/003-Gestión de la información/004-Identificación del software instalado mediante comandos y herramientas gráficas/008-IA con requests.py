import requests

# Get website HTML
respuesta = requests.get("https://jocarsa.com")

# Send HTML to Ollama
resultado = requests.post(
    "http://localhost:11434/api/generate",
    json={
        "model": "granite4.1:8b",
        "prompt": "Resume el contenido de esta página web en un solo parrafo, en español, no me muestres codigo:\n\n" + respuesta.text,
        "stream": False
    }
)

# Print the summary
print(resultado.json()["response"])