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
      html,body{width:100%;height:100%;font-family:ubuntu,sans-serif;font-size:10px;padding:0px;margin:0px;}
      body{display:flex;align-items:center;justify-content:center;}
      main{width:300px;height:400px;border:1px solid grey;display:flex;flex-direction:column;justify-content:space-between;padding:10px;}
      form{width:100%;}
      input{width:100%;border:1px solid grey;padding:10px;box-sizing:border-box;outline:none;font-size:10px;}
      section{
        flex:1;
        overflow-y:auto;
      }

      section article{
        border:1px solid grey;
        padding:10px;
        margin-bottom:10px;
        width:80%;
        box-sizing:border-box;
        clear:both;
      }

      section article:nth-child(odd){
        float:left;
        background:#eeeeee;
      }

      section article:nth-child(even){
        float:right;
        background:#e3f2fd;
      }
    </style>
  </head>
  <body>
    <main>
      <section>
        <?php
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
                    "prompt" => $_POST['prompt'],
                    "stream" => false
                ])
            ]])
       		 );
           $_SESSION['conversacion'][] = json_decode($respuesta, true)["response"];	// Añado la respuesta de la IA
           // Recorro todos los mensajes de la conversación
        		foreach($_SESSION['conversacion'] as $mensaje){
            	echo '<article>'.$mensaje.'</article>';
            }
        
        	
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