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

# Documentación del proyecto en formato markdown:

Crea un archivo llamado README.md en la raiz del proyecto
Si el archivo no existe, compila y detalla las características del software
Si el archivo existe y tiene versión inicial, detalla el diferencial de esta nueva versión.
Ejemplo
```markdown


# jocarsa-conversacion

**jocarsa | conversación** es una aplicación web multiusuario que permite establecer conversaciones con una inteligencia artificial ejecutada localmente mediante Ollama.

Los usuarios pueden registrarse, iniciar sesión y gestionar sus propias conversaciones, manteniendo un historial persistente de sus interacciones con la inteligencia artificial.

Por otra parte, dispone de un panel de administración desde el cual se pueden gestionar los usuarios, las conversaciones y los mensajes almacenados en el sistema.

La aplicación está desarrollada con PHP, SQLite, HTML, CSS y JavaScript, sin necesidad de frameworks externos.

## Versiones

### 1.3 — What's new

- Centrado dinámico del conjunto chat y panel lateral con transición animada.
- Panel superpuesto en pantallas estrechas.
- Renderizado Markdown de respuestas: encabezados, listas, tablas, citas, enlaces y código.
- Estilos para código y tablas con desplazamiento horizontal.
- Marked incluido localmente, sin CDN. HTML crudo escapado y salida reconstruida con etiquetas y atributos permitidos; no se cargan imágenes externas.
- Mensajes humanos en texto plano y contenido original intacto en SQLite. No requiere migración adicional.

### 1.2 — What's new

- Acciones Renombrar y Eliminar siempre visibles en el panel de conversaciones.
- Confirmación antes de eliminar una conversación y todos sus mensajes.
- Generación de títulos representativos en español con el modelo de la conversación, tras cada uno de los tres primeros intercambios.
- Si falla la generación del título, se conserva el título anterior (o el extracto inicial de la pregunta). La respuesta del chat se guarda antes de solicitar el título.
- Los títulos manuales quedan protegidos de cambios automáticos, también cuando se editan desde administración.
- Migración automática del campo `titulo_manual`. Los títulos existentes distintos de «Nueva conversación» se protegen por precaución, ya que no es posible distinguir los manuales de los automáticos de versiones anteriores.
- La generación de títulos añade una petición a Ollama con un tiempo de espera de hasta 30 segundos.

Para actualizar, realiza una copia de seguridad y sustituye los archivos sin eliminar `conversaciones.db`.

### 1.1 — What's new

- Descubrimiento dinámico de modelos instalados mediante `GET /api/tags` de Ollama.
- Selector obligatorio al crear una conversación, incluida la primera tras registrarse.
- Persistencia del modelo por conversación en SQLite y uso en cada petición a `/api/chat`.
- Visualización del modelo en la cabecera y el historial lateral.
- Gestión del modelo desde el CRUD administrativo (el administrador puede cambiarlo).
- Validación del modelo en el servidor; no se aceptan modelos no instalados para nuevas conversaciones.
- Avisos cuando Ollama no responde, no tiene modelos o el modelo asociado ya no está instalado. No se sustituye automáticamente por otro.
- Migración automática e idempotente del campo `modelo`; las conversaciones de 1.0 conservan `phi3:mini`, sin perder datos.

Para actualizar desde 1.0, realiza una copia de seguridad de SQLite y sustituye los archivos de código y documentación. **Conserva `conversaciones.db`**. La migración se ejecuta en el primer acceso. No es necesario ejecutar SQL manualmente.


### 1.0 — codename aliceblue

#### Gestión de usuarios

- Registro de nuevos usuarios mediante nombre, usuario y contraseña.
- Inicio y cierre de sesión.
- Inicio de sesión automático tras el registro.
- Identificadores de usuario únicos.
- Almacenamiento de contraseñas mediante hash.
- Validación de contraseñas de entre 8 y 72 bytes.
- Separación de las conversaciones de cada usuario.

#### Gestión de conversaciones

- Creación de nuevas conversaciones.
- Consulta y recuperación de conversaciones anteriores.
- Edición del título de las conversaciones.
- Eliminación de conversaciones y sus mensajes asociados.
- Generación automática del título a partir del primer mensaje.
- Ordenación por última actualización.
- Recuperación de la conversación activa mediante la sesión.
- Panel lateral retráctil situado detrás de la ventana principal del chat.
- Posibilidad de mostrar y ocultar las acciones de gestión.

#### Inteligencia artificial

- Integración con la API local de Ollama.
- Utilización del modelo `phi3:mini`.
- Envío del historial de la conversación como contexto.
- Instrucciones de sistema orientadas a responder en español.
- Almacenamiento persistente de preguntas y respuestas.
- Indicador visual de espera mientras se genera la respuesta.
- Gestión de errores de comunicación con Ollama.
- Prevención de envíos duplicados desde el formulario durante la espera.

#### Panel de administración

- Autenticación administrativa independiente.
- Gestión CRUD de usuarios, conversaciones y mensajes.
- Creación, consulta, modificación y eliminación de registros.
- Modificación de las contraseñas de los usuarios.
- Asignación y reasignación de conversaciones a usuarios.
- Filtrado de conversaciones por usuario.
- Filtrado de mensajes por usuario y conversación.
- Navegación entre usuarios, conversaciones y mensajes relacionados.
- Eliminación de registros dependientes al borrar usuarios o conversaciones.
- Confirmación antes de realizar eliminaciones.

#### Interfaz de usuario

- Diseño adaptable a dispositivos móviles.
- Diferenciación visual entre mensajes humanos y respuestas de la IA.
- Desplazamiento automático al último mensaje.
- Animaciones de aparición de mensajes.
- Conservación del estado visual del panel lateral mediante `sessionStorage`.
- Formularios de autenticación y administración integrados.

#### Persistencia y seguridad

- Base de datos SQLite.
- Creación automática de las tablas necesarias.
- Compatibilidad con dos esquemas históricos de la tabla de mensajes.
- Migración del campo de propietario de las conversaciones cuando no existe.
- Consultas SQL preparadas y parametrizadas.
- Protección CSRF en las operaciones POST.
- Escapado HTML de los datos mostrados.
- Regeneración del identificador de sesión durante la autenticación y el cierre de sesión.
- Comprobación de la propiedad de las conversaciones antes de acceder a ellas o modificarlas.
- Transacciones SQLite para operaciones que afectan a varios registros.

## Arquitectura


El navegador se comunica con la aplicación PHP. PHP gestiona la autenticación, las conversaciones y la persistencia de los datos, además de realizar las peticiones HTTP al servidor local de Ollama.

## Tecnologías utilizadas

| Tecnología | Función |
| --- | --- |
| PHP | Lógica de servidor, autenticación y gestión de datos |
| SQLite 3 | Persistencia de usuarios, conversaciones y mensajes |
| HTML5 | Estructura de la interfaz |
| CSS3 | Diseño visual, animaciones y adaptación a pantallas |
| JavaScript | Interactividad del chat y del panel lateral |
| Ollama | Ejecución local del modelo de lenguaje |
| Modelos instalados en Ollama | Generación de respuestas |
| Apache | Servidor web recomendado |

## Estructura del proyecto


001-aplicacion-multiusuario/
├── .README.md.history/   # Historial de documentación
├── .htaccess           # Protección de archivos privados
├── README.md           # Documentación del proyecto
├── assets/           # Motor Markdown, licencia y renderizador
├── admin.php           # Panel de administración
├── comun.php           # Funciones compartidas y acceso a SQLite
├── conversaciones.db  # Base de datos SQLite
└── index.php           # Autenticación y chat de usuarios


## Instalación

### Requisitos

- Servidor web con PHP 7.4 o superior (preferiblemente una versión 8.x mantenida).
- Extensión SQLite3 de PHP.
- Extensión mbstring recomendada para títulos multibyte.
- `allow_url_fopen` habilitado en PHP para las peticiones HTTP a Ollama.
- Ollama instalado y accesible desde el servidor PHP.
- Permisos de escritura sobre la base de datos y su directorio para el proceso PHP.

### 1. Preparar el servidor en Ubuntu



### 2. Preparar Ollama

Si Ollama ya está instalado, descargar al menos un modelo (por ejemplo, el modelo histórico):


Comprobar que el servicio está disponible:

Si Ollama no está ejecutándose como servicio, se puede iniciar mediante `ollama serve`.

### 3. Desplegar la aplicación

Desde el directorio que contiene la carpeta del proyecto:



Estos permisos presuponen que Apache ejecuta PHP como `www-data`. Adaptarlos si se utiliza otro usuario de servicio. Los archivos PHP deben ser legibles por dicho usuario.

La aplicación crea automáticamente la base de datos y las tablas si no existen. Si se conserva una base de datos anterior, realizar una copia de seguridad antes de iniciar la aplicación.

### 4. Proteger los archivos privados

Antes de publicar la aplicación, verificar que Apache impide descargar la base de datos y acceder al historial de documentación. La versión 1.1 incluye un `.htaccess` de protección para Apache 2.4; verifica que AllowOverride permite aplicarlo.

Como configuración recomendada, incorporar estas directivas al bloque de configuración de Apache correspondiente al directorio del proyecto:

Bloquear también el acceso HTTP al directorio `.README.md.history` o mantenerlo fuera del directorio público. Preferiblemente, almacenar la base de datos fuera de la raíz web, adaptando su ruta en `comun.php`.

### 5. Acceder a la aplicación

- Chat: `http://localhost/001-aplicacion-multiusuario/index.php`
- Administración: `http://localhost/001-aplicacion-multiusuario/admin.php`

## Manual de usuario

1. Acceder a `index.php`.
2. Pulsar «Crear una cuenta» e introducir los datos de registro.
3. Iniciar sesión si ya se dispone de una cuenta.
4. Seleccionar un modelo instalado y crear una conversación. Escribir un mensaje y pulsar Intro para enviarlo a la inteligencia artificial.
5. Abrir la pestaña «Conversaciones» para consultar el historial o crear una nueva conversación.
6. Usar los botones «Renombrar» y «Eliminar» de cada conversación.
7. Utilizar «Cerrar sesión» para finalizar el acceso.

Cada usuario puede acceder únicamente a las conversaciones que tiene asignadas. El historial permanece almacenado en SQLite entre sesiones.

## Manual de administración

El panel administrativo se encuentra en `admin.php`.

Las credenciales de desarrollo definidas directamente en el código son:

| Campo | Valor |
| --- | --- |
| Usuario | `jocarsa` |
| Contraseña | `jocarsa` |

**Advertencia:** estas credenciales son exclusivamente adecuadas para pruebas locales. Deben sustituirse antes de exponer la aplicación a una red no confiable.

El panel contiene tres secciones:

| Sección | Operaciones |
| --- | --- |
| Usuarios | Crear, consultar, editar, cambiar contraseña y eliminar usuarios |
| Conversaciones | Crear, consultar, editar, reasignar, filtrar y eliminar conversaciones |
| Mensajes | Crear, consultar, editar, filtrar y eliminar mensajes |

La eliminación de un usuario elimina también sus conversaciones y los mensajes asociados. La eliminación de una conversación elimina todos sus mensajes. Estas operaciones son irreversibles salvo que exista una copia de seguridad.

## Base de datos

### Tabla `usuarios`

| Campo | Tipo | Descripción |
| --- | --- | --- |
| id | INTEGER | Identificador único |
| nombre | TEXT | Nombre del usuario |
| usuario | TEXT | Nombre de acceso único |
| contrasena | TEXT | Hash de la contraseña |

### Tabla `conversaciones`

| Campo | Tipo | Descripción |
| --- | --- | --- |
| id | INTEGER | Identificador único |
| titulo | TEXT | Título de la conversación |
| titulo_manual | INTEGER | 1 si el título está protegido de cambios automáticos; 0 en caso contrario |
| actualizada | TEXT | Fecha de actualización |
| id_usuario | INTEGER | Referencia al usuario propietario |
| modelo | TEXT | Modelo Ollama asociado; valor histórico por defecto `phi3:mini` |

### Tabla `mensajes`

| Campo | Tipo | Descripción |
| --- | --- | --- |
| id | INTEGER | Identificador único |
| emisor | TEXT | `humano` o `ia` |
| fecha | TEXT | Fecha del mensaje |
| mensaje | TEXT | Contenido textual |
| id_conversacion | INTEGER | Referencia a la conversación |

Las relaciones se declaran como claves foráneas, pero el esquema permite referencias nulas y el código no activa explícitamente `PRAGMA foreign_keys`. Las eliminaciones dependientes se gestionan desde PHP, no mediante `ON DELETE CASCADE`.

## Configuración de la inteligencia artificial

La configuración se encuentra en `index.php`.

| Parámetro | Valor actual |
| --- | --- |
| Endpoint | `http://localhost:11434/api/chat` |
| Modelo | Seleccionado por conversación |
| Catálogo | `http://localhost:11434/api/tags` |
| Temperatura | `0.2` |
| Contexto (`num_ctx`) | `8192` tokens |
| Generación máxima (`num_predict`) | `1024` tokens |
| Tiempo de espera HTTP | 120 segundos |
| Streaming | Desactivado |
| Idioma solicitado | Español |

Para utilizar otro modelo, descargarlo mediante `ollama pull nombre:etiqueta`, recargar la página y seleccionarlo al crear una conversación. El usuario no cambia el modelo de una conversación existente; el administrador sí puede hacerlo, conservando el historial.

El historial se envía al modelo en cada petición. Las preguntas y respuestas se almacenan conjuntamente cuando Ollama devuelve una respuesta válida. Si la petición falla, la pregunta no se guarda.

## Copias de seguridad

Con la utilidad de línea de comandos de SQLite instalada, se puede crear una copia consistente de la base de datos:


Ejecutar desde el directorio del proyecto y proteger las copias, ya que contienen conversaciones y hashes de contraseñas.

## Limitaciones de la versión actual

- La dirección de Ollama está definida directamente en el código.
- Las respuestas no se transmiten progresivamente mediante streaming.
- No existe recuperación de contraseña por correo electrónico.
- No existe limitación explícita de intentos de autenticación.
- Las credenciales administrativas están codificadas en `admin.php`.
- Los mensajes generados desde el chat almacenan la fecha sin hora.
- El historial completo se envía en cada petición, sin un mecanismo explícito de resumen o recorte.
- Las conversaciones antiguas sin propietario deben asignarse a un usuario desde administración.
- No se ha documentado una política de retención de datos ni un registro de auditoría administrativa.

## Posibles mejoras futuras

Estas funcionalidades son propuestas de evolución y no forman parte de la versión 1.3:

- Generación de respuestas en tiempo real mediante streaming.
- Configuración mediante variables de entorno.
- Gestión de administradores y permisos por roles.
- Recuperación y cambio de contraseña desde el área de usuario.
- Exportación de conversaciones en Markdown o JSON.
- Soporte para documentos adjuntos y sistemas RAG.
- Búsqueda en el historial de conversaciones.
- Cuotas de utilización y estadísticas por usuario.
- Registro de auditoría y copias de seguridad automatizadas.
- Pruebas automatizadas de autenticación, autorización y persistencia.

## Autoría

**JOCARSA** — https://jocarsa.com

## Licencia

No se ha especificado una licencia en los archivos documentados del proyecto.


```
