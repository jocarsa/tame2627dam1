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
      lienzo.width = 800;
      lienzo.height = 350;
      let contexto = lienzo.getContext("2d")

      // Parámetros de configuración
      let grosor_linea = 3;
      let radio_punto = 6;
      let grosor_contorno = 2;
      let anchura_grafica = 400;
      let altura_grafica = 256;
      let margen_izquierdo = 50;
      let margen_superior = 20;
      let divisiones = 5;
      let color_rejilla = "#eeeeee";
      let color_ejes = "#999999";
      let color_linea = "#666666";
      let opacidad_area = 0.08;

      let datos =
        <?php
          $db = new SQLite3('datos.db');

          $resultado = $db->query("SELECT * FROM datos ORDER BY id");
          $contenido = [];
          while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
            $contenido[] = $fila;
          }
          echo json_encode($contenido);
          $db->close();
        ?>;

      // Adaptamos la altura si hay muchos datos
      lienzo.height = Math.max(350, datos.length*30 + 40);

      // Calculamos la suma y el valor máximo
      let suma = 0;
      let maximo = 0;

      datos.forEach(function(dato){
        suma += dato.valor*1;

        if(dato.valor*1 > maximo){
          maximo = dato.valor*1;
        }
      })

      // Calculamos una escala redondeada
      let paso = Math.max(1,Math.ceil(maximo/divisiones));
      let escala_maxima = paso*divisiones;

      // Calculamos los límites de la gráfica
      let izquierda = margen_izquierdo;
      let derecha = izquierda + anchura_grafica;
      let arriba = margen_superior;
      let abajo = arriba + altura_grafica;

      // Dibujamos la rejilla horizontal y la escala
      for(let i = 0;i <= divisiones;i++){

        let y = abajo - i/divisiones*altura_grafica;
        let valor = i*paso;

        contexto.beginPath()
        contexto.strokeStyle = color_rejilla;
        contexto.lineWidth = 1;
        contexto.moveTo(izquierda,y)
        contexto.lineTo(derecha,y)
        contexto.stroke()

        // Valor numérico de la escala
        contexto.fillStyle = "grey";
        contexto.font = "12px Arial";
        contexto.textAlign = "right";
        contexto.textBaseline = "middle";
        contexto.fillText(valor,izquierda-10,y)

      }

      // Calculamos la separación horizontal entre puntos
      let separacion = anchura_grafica /
        Math.max(1,datos.length);

      // Calculamos las coordenadas de todos los puntos
      let puntos = [];

      datos.forEach(function(dato,indice){

        let x = izquierda + separacion/2 + indice*separacion;
        let y = abajo - dato.valor/escala_maxima*altura_grafica;

        puntos.push({
          x:x,
          y:y,
          clave:dato.clave,
          valor:dato.valor,
          color:dato.color
        })

      })

      // Dibujamos la rejilla vertical
      puntos.forEach(function(punto){

        contexto.beginPath()
        contexto.strokeStyle = color_rejilla;
        contexto.lineWidth = 1;
        contexto.moveTo(punto.x,arriba)
        contexto.lineTo(punto.x,abajo)
        contexto.stroke()

      })

      // Dibujamos el área debajo de la línea
      if(puntos.length > 0){

        contexto.beginPath()
        contexto.moveTo(puntos[0].x,abajo)

        puntos.forEach(function(punto){
          contexto.lineTo(punto.x,punto.y)
        })

        contexto.lineTo(puntos[puntos.length-1].x,abajo)
        contexto.closePath()

        contexto.fillStyle = "rgba(100,100,100,"+opacidad_area+")";
        contexto.fill()

      }

      // Dibujamos la línea que conecta los puntos
      if(puntos.length > 0 && grosor_linea > 0){

        contexto.beginPath()
        contexto.strokeStyle = color_linea;
        contexto.lineWidth = grosor_linea;
        contexto.lineJoin = "round";
        contexto.lineCap = "round";

        contexto.moveTo(puntos[0].x,puntos[0].y)

        puntos.forEach(function(punto){
          contexto.lineTo(punto.x,punto.y)
        })

        contexto.stroke()

      }

      // Dibujamos los puntos y sus valores
      puntos.forEach(function(punto){

        // Dibujamos el punto de color
        contexto.beginPath()
        contexto.fillStyle = punto.color;
        contexto.arc(
          punto.x,
          punto.y,
          radio_punto,
          0,
          Math.PI*2
        )
        contexto.fill()

        // Dibujamos el contorno blanco
        if(grosor_contorno > 0){
          contexto.strokeStyle = "white";
          contexto.lineWidth = grosor_contorno;
          contexto.stroke()
        }

        // Dibujamos el valor absoluto
        contexto.fillStyle = punto.color;
        contexto.font = "bold 16px Arial";
        contexto.textAlign = "center";
        contexto.textBaseline = "bottom";

        contexto.fillText(
          punto.valor,
          punto.x,
          punto.y-radio_punto-4
        )

        // Dibujamos la clave en el eje de abscisas
        contexto.fillStyle = "grey";
        contexto.font = "12px Arial";
        contexto.textAlign = "center";
        contexto.textBaseline = "top";

        contexto.fillText(
          punto.clave,
          punto.x,
          abajo+10,
          Math.max(1,separacion-4)
        )

      })

      // Dibujamos el eje de ordenadas (Y)
      contexto.beginPath()
      contexto.strokeStyle = color_ejes;
      contexto.lineWidth = 1;
      contexto.moveTo(izquierda,arriba)
      contexto.lineTo(izquierda,abajo)
      contexto.stroke()

      // Dibujamos el eje de abscisas (X)
      contexto.beginPath()
      contexto.strokeStyle = color_ejes;
      contexto.moveTo(izquierda,abajo)
      contexto.lineTo(derecha,abajo)
      contexto.stroke()

      // Dibujamos la leyenda de la gráfica
      let posicion_y = 30;

      datos.forEach(function(dato){

        // Dibujamos el círculo de color
        contexto.beginPath()
        contexto.fillStyle = dato.color;
        contexto.arc(480,posicion_y,7,0,Math.PI*2)
        contexto.fill()

        // Calculamos el porcentaje relativo
        let porcentaje = suma > 0
          ? dato.valor / suma * 100
          : 0;

        // Configuramos el texto
        contexto.fillStyle = "black";
        contexto.font = "14px Arial";
        contexto.textAlign = "left";
        contexto.textBaseline = "middle";

        // Dibujamos la clave
        contexto.fillText(dato.clave,500,posicion_y)

        // Dibujamos el valor absoluto
        contexto.textAlign = "right";
        contexto.fillText(dato.valor,690,posicion_y)

        // Dibujamos el porcentaje relativo
        contexto.fillText(
          porcentaje.toFixed(2)+"%",
          780,
          posicion_y
        )

        // Bajamos a la siguiente fila
        posicion_y += 30;

      })

    </script>
  </body>
</html>