<?php 
	session_start(); 													// Arrancamos la sesión
	if(!isset($_SESSION['conversacion'])){		// Si no existe la sesión
  	$_SESSION['conversacion'] = [];					// Vamos a crear una nueva
  }  
?>
<!doctype html>
<html lang="es">
  <head>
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

      section article:nth-child(odd){
        align-self:flex-end;
        background:#2563eb;
        color:white;
        border-radius:18px 18px 4px 18px;
      }

      /* Mensajes de la inteligencia artificial */

      section article:nth-child(even){
        align-self:flex-start;
        background:white;
        color:#334155;
        border:1px solid #e2e8f0;
        border-radius:18px 18px 18px 4px;
      }

      /* Identificación de la inteligencia artificial */

      section article:nth-child(even)::before{
        content:"✦ Asistente";
        display:block;
        font-size:11px;
        font-weight:bold;
        color:#2563eb;
        margin-bottom:8px;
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
        	// Abro la base de datos
          $db = new SQLite3('conversaciones.db');
          // Guardo en la base de datos el mensaje del humano
          $db->exec("
            INSERT INTO mensajes VALUES(
                NULL,
                'humano',
                '".date("Y-m-d")."',
                '".SQLite3::escapeString($_POST['prompt'])."',
                1
            );
        ");
        	$memoria = "";
          foreach($_SESSION['conversacion'] as $mensaje){
            	$memoria .= $mensaje." | ";
            }
        	$_SESSION['conversacion'][] = $_POST['prompt']; // A la conversacion le añado mi pregunta
          // Ahora me conecto a la IA y le pregunto algo
          $respuesta = file_get_contents(
            "http://localhost:11434/api/generate",
            false,
            stream_context_create(["http" => [
                "method" => "POST",
                "header" => "Content-Type: application/json",
                "content" => json_encode([
                    "model" => "phi3:mini",
                    "prompt" => "Responde a esta pregunta: ".$_POST['prompt']." - esta ha sido la conversación hasta el momento (por contexto): ".$memoria,
                    "stream" => false
                ])
            ]])
       		 );
           // Guardo en la base de datos la respuesta de la IA
           $db->exec("
              INSERT INTO mensajes VALUES(
                  NULL,
                  'ia',
                  '".date("Y-m-d")."',
                  '".SQLite3::escapeString(json_decode($respuesta, true)["response"])."',
                  1
              );
          ");
           $_SESSION['conversacion'][] = json_decode($respuesta, true)["response"];	// Añado la respuesta de la IA
           // Recorro todos los mensajes de la conversación
        		foreach($_SESSION['conversacion'] as $mensaje){
            	echo '<article>'.$mensaje.'</article>';
            }
        	// Cierro la base de datos
          $db->close();
        	
        ?>
      </section>
      <form action="?" method="POST">
        <input type="text" name="prompt">
      </form>
    </main>
    <script>
    	let mensajes = document.querySelector("section")
      mensajes.scrollTop = 1000000000000000			// Este scroll fuerza a ir al final del todo
      let entrada = document.querySelector("input")
      entrada.focus()														// La entrada adquiere automaticamente el foco
    </script>
  </body>
</html>