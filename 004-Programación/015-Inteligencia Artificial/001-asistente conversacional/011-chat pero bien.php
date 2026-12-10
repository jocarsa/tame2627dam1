<?php
  session_start(); // Arrancamos la sesión

  if(!isset($_SESSION['conversacion'])){
    $_SESSION['conversacion'] = [];
  }

  // Adaptamos el histórico anterior al nuevo formato
  foreach($_SESSION['conversacion'] as $indice => $mensaje){
    if(is_string($mensaje)){
      $_SESSION['conversacion'][$indice] = [
        "role" => $indice % 2 == 0 ? "user" : "assistant",
        "content" => $mensaje
      ];
    }
  }

  $error = "";

  // Comprobamos si el usuario ha enviado una pregunta
  if(isset($_POST['prompt']) && trim($_POST['prompt']) != ""){

    // Añadimos la pregunta al histórico
    $_SESSION['conversacion'][] = [
      "role" => "user",
      "content" => trim($_POST['prompt'])
    ];

    // Enviamos toda la conversación a Ollama
    $respuesta = @file_get_contents(
      "http://localhost:11434/api/chat",
      false,
      stream_context_create(["http" => [
        "method" => "POST",
        "header" => "Content-Type: application/json",
        "timeout" => 300,
        "content" => json_encode([
          "model" => "phi3:mini",
          "messages" => $_SESSION['conversacion'],
          "stream" => false,
          "options" => [
            "num_ctx" => 4096,
            "temperature" => 0.3
          ]
        ])
      ]])
    );

    // Decodificamos la respuesta
    $datos = $respuesta !== false
      ? json_decode($respuesta, true)
      : null;

    // Añadimos la respuesta al histórico
    if(isset($datos["message"]["content"])){

      $_SESSION['conversacion'][] = [
        "role" => "assistant",
        "content" => $datos["message"]["content"]
      ];

      // Evitamos repetir la pregunta al recargar la página
      header("Location: ?");
      exit;

    }else{

      // Retiramos la pregunta si no hemos obtenido respuesta
      array_pop($_SESSION['conversacion']);

      $error = "No se ha podido obtener una respuesta de Ollama.";

    }
  }
?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
        background:#fee2e2;
        color:#991b1b;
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
    <main>
      <section>
        <?php

          // Recorremos todos los mensajes de la conversación
          foreach($_SESSION['conversacion'] as $mensaje){

            echo '<article class="'.htmlspecialchars($mensaje["role"]).'">';

            echo htmlspecialchars($mensaje["content"]);

            echo '</article>';

          }

          // Mostramos los errores, si existen
          if($error != ""){
            echo '<div class="error">';
            echo htmlspecialchars($error);
            echo '</div>';
          }

        ?>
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

      // Desplazamos la conversación hasta el último mensaje
      let mensajes = document.querySelector("section")
      mensajes.scrollTop = mensajes.scrollHeight

      // La entrada adquiere automáticamente el foco
      let entrada = document.querySelector("input")
      entrada.focus()

    </script>
  </body>
</html>