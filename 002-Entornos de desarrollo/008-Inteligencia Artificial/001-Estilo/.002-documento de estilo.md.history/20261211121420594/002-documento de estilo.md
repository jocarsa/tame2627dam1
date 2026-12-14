# Introducción y objetivo
El objetivo de este documento consiste en especificar el estilo de programación que define a Jose Vicente Carratalá Sanchis.

Reglas generales de diseño


# HTML
## Sangrado
Sangrar correctamente las etiquetas
Usar el mínimo número posible de etiquetas
En HTML para CSS, usar, siempre que se pueda, etiquetas semánticas y usar cuantas menos clases e id posible - a menos que sea necesario para CSS y JS
Ejemplo:

```
	<!doctype html>
  <html lang="es">
    <head>
      <!-- Se envía al navegador -->
      <title>Jose Vicente Carratala</title>
      <meta charset="utf-8">
    </head>
    <body>
      <!-- Lo ve el ser humano en el navegador web -->
      <header>
        <h1>Jose Vicente Carratala Sanchis</h1>
        <h2>Programador, profesor y diseñador en Valencia</h2>
        <nav>
          <a href="#destacado">Destacado</a>
          <a href="#sobremi">Sobre mi</a>
          <a href="#blog">Blog</a>
          <a href="#contacto">Contacto</a>
        </nav>
      </header>
      <main>
        <section id="destacado">
          <h3>Destacado</h3>
        </section>
        <section id="sobremi">
          <h3>Sobre mi</h3>
        </section>
        <section id="blog">
          <h3>Blog</h3>
        </section>
        <section id="contacto">
          <h3>Contacto</h3>
        </section>
      </main>
      <footer></footer>
    </body>
  </html>
```
No pongas dobles saltos entre linea y linea de código
Usa comentarios cuando sea necesario, en el principio de cada bloque