<?php
	session_start();										// Primero arranca la sesion
  if(!isset($_SESSION['anio'])){			// Si nadie antes te habia declarado la variable anio
  	$_SESSION['anio'] = date('Y');		// Te la declaro yo ahora (actual)
    $_SESSION['mes'] = date('m');			// Y tambien te declaro el mes (actual)
  }
?>
<?php
	// Atrapo el formulario y lo meto en la base de datos
  if(isset($_POST['anio'])){
  	$basededatos = new SQLite3('calendario.db');
    $basededatos->exec("
    	INSERT INTO eventos VALUES(
      	NULL,
        '".$_POST['nombre']."',
        '".$_POST['anio']."',
        '".str_pad($_POST['mes'], 2, "0", STR_PAD_LEFT)."',
        '".str_pad($_POST['dia'], 2, "0", STR_PAD_LEFT)."',
        '',
        '',
        '".$_POST['color']."'
      );
    ");
    $basededatos->close();
  }
?>
<!doctype html>
<html lang="es">
  <head>
    <title>Calendario DAM</title>
    <meta charset="UTF-8">
    <style>
      * {
    box-sizing: border-box;
}

html, body {
    width: 100%;
    min-height: 100%;
    padding: 0;
    margin: 0;
    font-family: Ubuntu, "Segoe UI", sans-serif;
    background: #f1f5f9;
    color: #334155;
}

body {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    min-height: 100vh;
    padding: 30px;
}

/* Cabecera del calendario */

#fecha {
    width: 900px;
    max-width: 100%;
    background: white;
    padding: 20px 25px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-radius: 16px 16px 0 0;
    font-size: 20px;
    font-weight: 600;
    color: #1e293b;
    box-shadow: 0 4px 30px #00000008;
}

#fecha button {
    border: 1px solid #e2e8f0;
    background: white;
    color: #64748b;
    width: 38px;
    height: 38px;
    border-radius: 10px;
    font-size: 18px;
    cursor: pointer;
    transition: all 0.2s;
}

#fecha button:hover {
    background: cornflowerblue;
    border-color: cornflowerblue;
    color: white;
}

/* Días de la semana */

#diasdelasemana {
    width: 900px;
    max-width: 100%;
    background: white;
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    color: #94a3b8;
    text-align: center;
    border-bottom: 1px solid #e2e8f0;
}

#diasdelasemana .dia {
    padding: 15px;
    font-size: 12px;
    font-weight: 600;
}

/* Cuadrícula del calendario */

#calendario {
    width: 900px;
    max-width: 100%;
    min-height: 550px;
    background: white;
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    grid-auto-rows: minmax(100px, 1fr);
    box-shadow: 0 10px 30px #00000008;
    border-radius: 0 0 16px 16px;
    overflow: hidden;
}

#calendario .dia {
    border-right: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
    padding: 12px;
    font-size: 13px;
    font-weight: 500;
    transition: background 0.2s;
    min-width: 0;
}

#calendario .dia:hover {
    background: #f8fafc;
}

#calendario .dia:nth-child(7n) {
    border-right: none;
}

#calendario .dia:nth-child(7n),
#calendario .dia:nth-child(7n - 1) {
    background: #f8fafc;
}

#calendario .dia:empty {
    background: #f1f5f9;
}

/* Día actual */

#calendario .actual {
    background: #eff6ff !important;
    color: #2563eb;
    font-weight: bold;
    box-shadow: inset 0 0 0 2px cornflowerblue;
}

/* Eventos */

.dia .evento {
    background: cornflowerblue;
    padding: 6px 8px;
    margin-top: 6px;
    color: white;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 400;
    line-height: 1.4;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    cursor: pointer;
    transition: all 0.2s;
}

.dia .evento:hover {
    filter: brightness(1.1);
    transform: translateY(-2px);
    box-shadow: 0 3px 8px #00000020;
    white-space: normal;
    overflow-wrap: anywhere;
}

.dia .azul {
    background: cornflowerblue;
}

.dia .verde {
    background: #16a34a;
}

.dia .rojo {
    background: #ef4444;
}

/* Formulario de creación de eventos */

#formulario {
    width: 900px;
    max-width: 100%;
    background: white;
    margin-top: 20px;
    border-radius: 14px;
    box-shadow: 0 4px 20px #00000008;
}

#formulario form {
    display: flex;
    align-items: center;
    padding: 18px;
    gap: 10px;
}

#formulario form input {
    min-width: 0;
    height: 42px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    outline: none;
    padding: 10px;
    background: #f8fafc;
    font-family: inherit;
    font-size: 13px;
    color: #334155;
    transition: all 0.2s;
}

#formulario form input:focus {
    border-color: cornflowerblue;
    box-shadow: 0 0 0 3px #6495ed20;
    background: white;
}

#formulario input[type="number"] {
    width: 75px;
}

#formulario input[type="text"] {
    flex: 1;
}

#formulario input[type="color"] {
    width: 42px;
    padding: 5px;
    cursor: pointer;
}

#formulario input[type="submit"] {
    background: cornflowerblue;
    color: white;
    border: none;
    padding: 0 25px;
    font-weight: 600;
    cursor: pointer;
}

#formulario input[type="submit"]:hover {
    background: #487bd8;
}

/* Adaptación a dispositivos móviles */

@media (max-width: 650px) {
    body {
        padding: 10px;
    }

    #fecha {
        font-size: 15px;
        padding: 15px;
    }

    #calendario {
        min-height: 400px;
        grid-auto-rows: minmax(80px, 1fr);
    }

    #calendario .dia {
        padding: 5px;
        font-size: 11px;
    }

    .dia .evento {
        font-size: 9px;
        padding: 3px;
    }

    #formulario form {
        flex-wrap: wrap;
    }

    #formulario input[type="text"] {
        flex-basis: 100%;
    }

    #formulario input[type="submit"] {
        flex: 1;
    }
}
    </style>
  </head>
  <body>
  	<?php 
    	if(isset($_GET['mes'])){								// Si está puesto el mes en la url
      	if($_GET['mes'] == "anterior"){				// Si el mes es anterior
        	if($_SESSION['mes'] <= 1){					// Si el mes es superior a doce (no puede ser)
          	$_SESSION['mes'] = 12;							// En ese caso el mes es uno
            $_SESSION['anio']--;							// Y suma un año
          }else{															// en caso contrario
          	$_SESSION['mes']--;								// Sumale un mes
          }
        }
        if($_GET['mes'] == "siguiente"){			// Si el mes es siguiente
        	if($_SESSION['mes'] >= 12){					// Si el mes es superior a doce (no puede ser)
          	$_SESSION['mes'] = 1;							// En ese caso el mes es uno
            $_SESSION['anio']++;							// Y suma un año
          }else{															// en caso contrario
          	$_SESSION['mes']++;								// Sumale un mes
          } 
        }
      }
    	$fecha = new DateTime($_SESSION['anio']."-".$_SESSION['mes']."-01");
      $primerlunes = $fecha->format('w');
    ?>
  	<section id="fecha">
    <a href="?mes=anterior"><button><</button></a>
    	<?php
      	echo $_SESSION['anio']." - ".$_SESSION['mes']." - ".date('d')." - ".$fecha->format('F');;
      ?>
    <a href="?mes=siguiente"><button>></button></a>
    </section>
    <section id="diasdelasemana">
    	<div class="dia">L</div>
      <div class="dia">M</div>
      <div class="dia">X</div>
      <div class="dia">J</div>
      <div class="dia">V</div>
      <div class="dia">S</div>
      <div class="dia">D</div>
    </section>
    <section id="calendario">
    	<?php
      	// Abro la base de datos
        $basededatos = new SQLite3('calendario.db');
      	// Primero pinto los dias vacios
        for($dia = 1;$dia<=$primerlunes-1;$dia++){
        	echo '<div class="dia"></div>';		// Pinto un dia vacío
        }
        // Y luego pinto los dias de verdad
        for($dia = 1;$dia<=$fecha->format('t');$dia++){
        	if($dia == date('d')){
          	echo '<div class="dia actual">'.$dia.'</div>';
          }else{
          	echo '<div class="dia">
            	'.$dia.'
            ';
            // Ahora que estoy dentro del dia le pregunto a la base de datos si tiene eventos
            $peticion = "
              	SELECT * FROM eventos
              	WHERE 
                anio = '".$_SESSION['anio']."'
                AND 
                mes = '".str_pad($_SESSION['mes'], 2, "0", STR_PAD_LEFT)."' 
                AND 
                dia = '".str_pad($dia, 2, "0", STR_PAD_LEFT)."'
              ";
              //echo $peticion;
            	$resultado = $basededatos->query($peticion);
              while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
                  echo '<div class="evento" style="background:'.$fila['color'].'">'.$fila['nombre'].'</div>';
              }
            // Hasta aqui
            echo '</div>';
          }   
        }
        // Y cerramos la conexión
				$basededatos->close();
      ?>
    </section>
    <section id="formulario">
    	<form action="?" method="POST">
      	<input type="number" name="anio" value="<?php echo date('Y')?>">
        <input type="number" name="mes" value="<?php echo date('m')?>">
        <input type="number" name="dia" value="<?php echo date('d')?>">
        <input type="text" name="nombre">
        <input type="color" name="color">
        <input type="submit">
      </form>
    </section>
  </body>
</html>





