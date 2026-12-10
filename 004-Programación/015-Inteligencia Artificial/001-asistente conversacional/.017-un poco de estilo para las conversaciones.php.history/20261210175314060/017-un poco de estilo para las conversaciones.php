<?php
  session_start();

  // Si no existe la conversación, la creamos
  if(!isset($_SESSION['conversacion'])){
    $_SESSION['conversacion'] = [];
  }

  // Elimino el historial antiguo si tiene un formato incompatible
  if(
    !empty($_SESSION['conversacion']) &&
    !is_array($_SESSION['conversacion'][0])
  ){
    $_SESSION['conversacion'] = [];
  }

  // Abro la base de datos
  $db = new SQLite3('conversaciones.db');

  $error = "";

  // Compruebo si el usuario ha enviado una pregunta
  if(isset($_POST['prompt']) && trim($_POST['prompt']) != ""){

    $pregunta = trim($_POST['prompt']);

    // Guardo en la base de datos el mensaje del humano
    $db->exec("
      INSERT INTO mensajes VALUES(
        NULL,
        'humano',
        '".date("Y-m-d")."',
        '".SQLite3::escapeString($pregunta)."',
        1
      );
    ");

    // Añado la pregunta del humano a la conversación
    $_SESSION['conversacion'][] = [
      "role" => "user",
      "content" => $pregunta
    ];

    // Establezco las instrucciones del asistente
    $mensajes = [
      [
        "role" => "system",
        "content" => "
          Eres un asistente inteligente.
          Responde siempre en español.
          Responde únicamente a la pregunta del usuario.
          No inventes conversaciones.
          No inventes preguntas del usuario.
          No simules mensajes del usuario.
          No inventes recuerdos de conversaciones anteriores.
          Si no conoces una información, reconoce que no la sabes.
          Utiliza únicamente el historial real proporcionado.
          No continúes la conversación después de tu respuesta.
        "
      ]
    ];

    // Añado el historial real de la conversación
    foreach($_SESSION['conversacion'] as $mensaje){
      $mensajes[] = $mensaje;
    }

    // Me conecto a la inteligencia artificial
    $respuesta = @file_get_contents(
      "http://localhost:11434/api/chat",
      false,
      stream_context_create(["http" => [
        "method" => "POST",
        "header" => "Content-Type: application/json",
        "timeout" => 120,
        "content" => json_encode([
          "model" => "phi3:mini",
          "messages" => $mensajes,
          "stream" => false,
          "options" => [
            "temperature" => 0.2,
            "num_predict" => 1024,
            "num_ctx" => 8192
          ]
        ])
      ]])
    );

    // Decodifico la respuesta de la inteligencia artificial
    $datos = json_decode($respuesta ?: "", true);

    // Compruebo que la respuesta sea correcta
    if(isset($datos["message"]["content"])){

      $texto = $datos["message"]["content"];

      // Guardo en la base de datos la respuesta de la IA
      $db->exec("
        INSERT INTO mensajes VALUES(
          NULL,
          'ia',
          '".date("Y-m-d")."',
          '".SQLite3::escapeString($texto)."',
          1
        );
      ");

      // Añado la respuesta de la IA a la conversación
      $_SESSION['conversacion'][] = [
        "role" => "assistant",
        "content" => $texto
      ];

    }else{

      // Si falla la petición, retiro la pregunta de la memoria
      array_pop($_SESSION['conversacion']);

      $error = "No se ha podido conectar con la inteligencia artificial.";

    }

    // Cierro la base de datos
    $db->close();

    // Evito que se repita la pregunta al recargar la página
    $_SESSION['error'] = $error;

    header("Location: ".$_SERVER['SCRIPT_NAME']);
    exit;

  }

  // Cierro la base de datos
  $db->close();

  // Recupero posibles errores
  if(isset($_SESSION['error'])){
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
  }
?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Asistente inteligente</title>

    <style>
      *{
        box-sizing:border-box;
      }

      html,body{
        width:100%;
        height:100%;
        padding:0;
        margin:0;
        font-family:Ubuntu,Arial,sans-serif;
        font-size:14px;
        background:#edf0f5;
        color:#334155;
      }

      body{
        display:flex;
        align-items:center;
        justify-content:center;
        background:linear-gradient(135deg,#e2e8f0,#f8fafc);
      }

      main{
        width:600px;
        height:80vh;
        max-width:95%;
        background:white;
        border:1px solid #e2e8f0;
        border-radius:20px;
        box-shadow:0 20px 60px rgba(0,0,0,0.10);
        display:flex;
        flex-direction:column;
        overflow:hidden;
      }

      /* Cabecera de la aplicación */

      main::before{
        content:"✦  Asistente inteligente";
        display:block;
        padding:22px;
        background:#1e293b;
        color:white;
        font-size:17px;
        font-weight:bold;
        letter-spacing:0.5px;
      }

      /* Área de conversación */

      section{
        flex:1;
        overflow-y:auto;
        padding:24px;
        display:flex;
        flex-direction:column;
        gap:18px;
        background:#f8fafc;
      }

      /* Mensajes */

      section article{
        padding:14px 18px;
        max-width:85%;
        width:fit-content;
        line-height:1.6;
        overflow-wrap:anywhere;
        white-space:pre-wrap;
        box-shadow:0 2px 5px rgba(0,0,0,0.04);
        animation:aparecer 0.25s ease-out;
      }

      /* Mensajes del usuario */

      section article.user{
        align-self:flex-end;
        background:#2563eb;
        color:white;
        border-radius:18px 18px 4px 18px;
      }

      /* Mensajes de la inteligencia artificial */

      section article.assistant{
        align-self:flex-start;
        background:white;
        color:#334155;
        border:1px solid #e2e8f0;
        border-radius:18px 18px 18px 4px;
      }

      /* Identificación de la inteligencia artificial */

      section article.assistant::before{
        content:"✦ Asistente";
        display:block;
        font-size:11px;
        font-weight:bold;
        color:#2563eb;
        margin-bottom:8px;
      }

      /* Mensajes de error */

      .error{
        padding:14px;
        background:#fef2f2;
        color:#b91c1c;
        border:1px solid #fecaca;
        border-radius:10px;
      }

      /* Formulario */

      form{
        width:100%;
        padding:18px;
        background:white;
        border-top:1px solid #e2e8f0;
      }

      input{
        width:100%;
        padding:16px 20px;
        border:1px solid #cbd5e1;
        border-radius:30px;
        background:#f8fafc;
        outline:none;
        font-family:inherit;
        font-size:14px;
        color:#334155;
        transition:all 0.2s;
      }

      input:focus{
        background:white;
        border-color:#2563eb;
        box-shadow:0 0 0 4px rgba(37,99,235,0.08);
      }

      input:disabled{
        opacity:0.6;
        cursor:wait;
      }

      /* Indicador de pensamiento */

      #pensando{
        display:none;
        align-self:flex-start;
        padding:14px 18px;
        background:white;
        border:1px solid #e2e8f0;
        border-radius:18px 18px 18px 4px;
        color:#64748b;
        font-size:12px;
      }

      #pensando.visible{
        display:block;
        animation:pensamiento 1s infinite alternate;
      }

      @keyframes pensamiento{
        from{opacity:0.4;}
        to{opacity:1;}
      }

      /* Barra de desplazamiento */

      section::-webkit-scrollbar{
        width:6px;
      }

      section::-webkit-scrollbar-thumb{
        background:#cbd5e1;
        border-radius:10px;
      }

      section::-webkit-scrollbar-track{
        background:transparent;
      }
      aside{
      	background:white;
        padding:10px;border-radius:10px 0px 0px 10px;
        height:300px;width:200px;
      }
      aside a{
      	text-decoration:none;
        color:white;
        background:#1e293b;
        padding:10px;
        border-radius:5px;
        margin:5px;
        display:block;
      }

      /* Animación de entrada de los mensajes */

      @keyframes aparecer{
        from{
          opacity:0;
          transform:translateY(8px);
        }
        to{
          opacity:1;
          transform:translateY(0);
        }
      }

      /* Adaptación a dispositivos móviles */

      @media(max-width:600px){
        main{
          width:100%;
          max-width:100%;
          height:100dvh;
          border-radius:0;
          border:none;
        }

        section{
          padding:16px;
        }

        section article{
          max-width:90%;
        }
      }
    </style>
  </head>
  <body>
  <aside>
    	<h3>Conversaciones</h3>
      <a href="?c=1">Conversación 1</a>
      <a href="?c=2">Conversación 2</a>
      <a href="?c=3">Conversación 3</a>
      <a href="?c=4">Conversación 4</a>
    </aside>
    <main>
      <section>
        <?php

          // Recorro todos los mensajes de la conversación
          foreach($_SESSION['conversacion'] as $mensaje){

            // Obtengo el rol del mensaje
            $rol = $mensaje["role"];

            // Obtengo el contenido del mensaje
            $contenido = $mensaje["content"];

            // Muestro el mensaje en pantalla
            echo '<article class="'.$rol.'">';
            echo htmlspecialchars($contenido, ENT_QUOTES, 'UTF-8');
            echo '</article>';

          }

          // Muestro posibles errores
          if($error != ""){
            echo '<div class="error">';
            echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8');
            echo '</div>';
          }

        ?>

        <div id="pensando">
          ✦ El asistente está pensando...
        </div>

      </section>

      <form action="?" method="POST">
        <input
          type="text"
          name="prompt"
          placeholder="Escribe tu mensaje..."
          autocomplete="off"
          required
        >
      </form>

    </main>
    

    <script>

      let mensajes = document.querySelector("section");
      let entrada = document.querySelector("input");
      let formulario = document.querySelector("form");
      let pensando = document.querySelector("#pensando");

      // Desplazo la conversación hasta el último mensaje
      mensajes.scrollTop = mensajes.scrollHeight;

      // La entrada adquiere automáticamente el foco
      entrada.focus();

      // Cuando el usuario envía el formulario
      formulario.addEventListener("submit",function(){

        // Creo visualmente el mensaje del usuario
        let mensaje = document.createElement("article");

        mensaje.classList.add("user");
        mensaje.textContent = entrada.value;

        mensajes.insertBefore(mensaje,pensando);

        // Muestro el indicador de pensamiento
        pensando.classList.add("visible");

        // Desplazo la conversación hasta el final
        mensajes.scrollTop = mensajes.scrollHeight;

        // Evito que el usuario modifique la pregunta
        entrada.readOnly = true;

      });

    </script>
  </body>
</html>