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
      section article{border:1px solid grey;padding:10px;margin-bottom:10px;}
      section article:first-child{width:80%;float:left;}
      section article:nth-child(even){width:80%;float:right;}
    </style>
  </head>
  <body>
    <main>
      <section>
        <?php
        	$_SESSION['conversacion'][] = $_POST['prompt']; // A la conversacion le añado mi pregunta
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
           $_SESSION['conversacion'][] = json_decode($respuesta, true)["response"];
          
        
        	// Primero repito mi pregunta
					if(isset($_POST['prompt'])){
     				echo '<article>'.$_POST['prompt'].'</article>';
					}
				?>
        <?php
        	// Y ahora le paso mi pregunta a la inteligencia artificial
          

        echo '<article>'.json_decode($respuesta, true)["response"].'</article>';
        ?>
      </section>
      <form action="?" method="POST">
        <input type="text" name="prompt">
      </form>
    </main>
  </body>
</html>