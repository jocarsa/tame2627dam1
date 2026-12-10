Utilizamos ollama como forma sencilla de descargar y utilizar modelos de IA en local en nuestro equipo.

https://ollama.com/

Linux: curl -fsSL https://ollama.com/install.sh | sh

Windows: irm https://ollama.com/install.ps1 | iex

macOS: curl -fsSL https://ollama.com/install.sh | sh

Lista de los modelos actuales:
ollama list

Descargamos un modelo basico para trabajar en clase:

ollama run phi3:mini

salir del interprete de ollama: /bye