<!doctype html>
<html>
  <head>
    <style>

    </style>
  </head>
  <body>
    <canvas></canvas>
    <script>
      let lienzo = document.querySelector("canvas")
      lienzo.width = 600;
      lienzo.height = 256;
      let contexto = lienzo.getContext("2d")

      // Parámetros de configuración
      let grosor_linea = 4;
      let radio_interior = 60;

      let datos = 
        <?php
          $db = new SQLite3('datos.db');

          $resultado = $db->query("SELECT * FROM datos");  
          $contenido = [];
          while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
            $contenido[] = $fila;
          }   
          echo json_encode($contenido);
          $db->close();
        ?>;

      // Adaptamos la altura si hay muchos datos
      lienzo.height = Math.max(256, datos.length*30 + 40);

      // Calculamos la suma de todos los valores
      let suma = 0;
      datos.forEach(function(dato){
        suma += dato.valor*1
      })

      // Empezamos en el ángulo cero
      let angulo_inicio = 0;

      // Dibujamos todas las porciones de la tarta
      datos.forEach(function(dato){

        // Calculamos el ángulo de la porción
        let angulo = dato.valor / suma * Math.PI * 2;
        let angulo_final = angulo_inicio + angulo;

        contexto.beginPath()
        contexto.fillStyle = dato.color
        contexto.moveTo(128,128)
        contexto.lineTo(
          128 + Math.cos(angulo_inicio)*128,
          128 + Math.sin(angulo_inicio)*128
        )
        contexto.arc(128,128,128,angulo_inicio,angulo_final)
        contexto.lineTo(128,128)
        contexto.fill()

        // La siguiente porción empieza donde acaba esta
        angulo_inicio = angulo_final;

      })

      // Dibujamos las líneas blancas entre las porciones
      angulo_inicio = 0;

      datos.forEach(function(dato){

        if(grosor_linea > 0){
          contexto.beginPath()
          contexto.strokeStyle = "white"
          contexto.lineWidth = grosor_linea
          contexto.moveTo(128,128)
          contexto.lineTo(
            128 + Math.cos(angulo_inicio)*128,
            128 + Math.sin(angulo_inicio)*128
          )
          contexto.stroke()
        }

        angulo_inicio += dato.valor / suma * Math.PI * 2;

      })

      // Dibujamos los valores absolutos
      angulo_inicio = 0;

      datos.forEach(function(dato){

        let angulo = dato.valor / suma * Math.PI * 2;
        let angulo_final = angulo_inicio + angulo;

        // Calculamos el ángulo medio de la porción
        let angulo_medio = (angulo_inicio + angulo_final)/2;

        // Calculamos la posición del texto
        let x = 128 + Math.cos(angulo_medio)*94;
        let y = 128 + Math.sin(angulo_medio)*94;

        // Dibujamos el valor absoluto
        contexto.fillStyle = "white"
        contexto.font = "bold 16px Arial"
        contexto.textAlign = "center"
        contexto.textBaseline = "middle"
        contexto.fillText(dato.valor,x,y)

        angulo_inicio = angulo_final;

      })

      // Le ponemos un centro blanco
      contexto.beginPath()
      contexto.fillStyle = "white"
      contexto.arc(128,128,radio_interior,0,Math.PI*2)
      contexto.fill()

      // Le ponemos un centro gris
      contexto.beginPath()
      contexto.fillStyle = "grey"
      contexto.arc(
        128,
        128,
        radio_interior-grosor_linea,
        0,
        Math.PI*2
      )
      contexto.fill()

      // Le ponemos un texto en el centro
      contexto.fillStyle = "white"
      contexto.font = "bold 30px Arial"
      contexto.textAlign = "center"
      contexto.textBaseline = "middle"
      contexto.fillText(suma,128,128)

      // Dibujamos la leyenda de la gráfica
      let posicion_y = 30;

      datos.forEach(function(dato){

        // Dibujamos el círculo de color
        contexto.beginPath()
        contexto.fillStyle = dato.color
        contexto.arc(280,posicion_y,7,0,Math.PI*2)
        contexto.fill()

        // Calculamos el porcentaje relativo
        let porcentaje = dato.valor / suma * 100;

        // Configuramos el texto
        contexto.fillStyle = "black"
        contexto.font = "14px Arial"
        contexto.textAlign = "left"
        contexto.textBaseline = "middle"

        // Dibujamos la clave
        contexto.fillText(dato.clave,300,posicion_y)

        // Dibujamos el valor absoluto
        contexto.textAlign = "right"
        contexto.fillText(dato.valor,490,posicion_y)

        // Dibujamos el porcentaje relativo
        contexto.fillText(
          porcentaje.toFixed(2)+"%",
          580,
          posicion_y
        )

        // Bajamos a la siguiente fila
        posicion_y += 30;

      })

    </script>
  </body>
</html>