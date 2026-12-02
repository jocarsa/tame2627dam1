Linux:

curl -fsSL https://ollama.com/install.sh | sh

Windows:
irm https://ollama.com/install.ps1 | iex


macOS:
curl -fsSL https://ollama.com/install.sh | sh

ollama list - saca la lista de los modelos instalados

ollama pull [modelo] - descarga un modelo de internet

ollama run [modelo] - ejecuta y/o descarga un modelo de internet

recomendación para empezar:

ollama run phi3:mini "quien eres?"
ollama run phi3:mini "que empresa te ha fabricado?"




