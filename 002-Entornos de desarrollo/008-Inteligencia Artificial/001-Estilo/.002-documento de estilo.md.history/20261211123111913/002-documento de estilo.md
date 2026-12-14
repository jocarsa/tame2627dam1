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

# CSS
No compactes el código
Escribe por bloques
No introduzcas dobles saltos de linea

Ejemplo de código:

```
/* Todo lo que pongamos aqui dentro será CSS */
      body{
      	background:lightgray;
        font-family:sans-serif;
      }
      header,main,footer{
      	background:white;
        width:800px;
        margin:auto;
        padding:50px;
      }
      img{
      	width:100%;
      }
      p{
      	text-align:justify;
      }
      h1{
      	font-size:35px;
        margin:0px;
      }
      h2{
      	font-size:16px;
      }
      a{
      	background:indigo;
        color:white;
        text-decoration:none;
        padding:5px 10px;
        font-size:11px;
      }
```
Pon comentarios en cada uno de los bloques principales


# Javascript

Añade comentarios profusos
Añade comentarios por bloque y al final de cada linea

Ejemplo de código:

```
// Primero cojo elementos
      let numeroclientes = document.querySelector("#clientes")
      let ingresoporcliente = document.querySelector("#ingresomedio")
      let boton = document.querySelector("button")
      let salida = document.querySelector("output")
      
      let numerotrabajadores= document.querySelector("#numerotrabajadores")
      let nominatrabajadores= document.querySelector("#nominatrabajadores")
      
      // Escucho el boton
      boton.onclick = function(){
        let ingresos = numeroclientes.value * ingresoporcliente.value
        let gastos = numerotrabajadores.value * nominatrabajadores.value
      	salida.textContent = ingresos - gastos
      }
```

# Distribución de proyectos
Crea los archivos HTML, CSS, y JS por separado
El archivo principal se debe llamar index.html o index.php
Todo el estilo debe estar en un archivo llamado estilo.css
Todo el javascript debe estar en un archivo llamado codigo.js
No me gusta usar addEventListener - prefiero usar on[evento] (onlick, onchange...)
El proyecto debe tener la siguiente estructura:

```
└── proyecto
    ├── estilo
    │   └── estilo.css
    ├── index.html
    └── javascript
        └── codigo.js
```

# Estilo PHP

Quiero un estilo de PHP estructurado
Usamos funciones solo cuando sea necesario
Usamos objetos solo cuando sea necesario
Pon bloques de comentarios (lineas largas) para separar secciones del código

Ejemplo de código:

```
<!doctype html>
<html>
	<head>
  </head>
  <body>
  	<nav>
      <?php
        $db = new SQLite3('empresa.db');

        //////////////// PRIMERO COJO LAS TABLAS Y LAS CONVIERTO EN BOTONES /////////////////////

        $resultado = $db->query("
            SELECT name
            FROM sqlite_master
            WHERE type = 'table'
            ORDER BY name
        ");
        while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
            echo "<a href='?tabla=".$fila['name'] . "'>".$fila['name'] . "</a>";
        }
        ?>
        </nav>
        <main>
        <?php
        ///////////////// Y LUEGO CARGO LA TABLA CORRESPONDIENTE AL BOTON QUE SE HA PULSADO ///////////////
        $resultado = $db->query("SELECT * FROM ".$_GET['tabla']);

        while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
            foreach($fila as $clave=>$valor){
              echo $fila[$clave]." - ";
            }
            echo "<hr>";
        }

        $db->close();

      ?>
    </main>
	</body>
</html>
```


