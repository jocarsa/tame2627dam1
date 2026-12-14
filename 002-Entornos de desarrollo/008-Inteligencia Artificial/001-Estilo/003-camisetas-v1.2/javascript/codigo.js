// Esperamos a que el documento esté disponible
window.onload = function(){ // Ejecutamos el código cuando termina la carga
  // Seleccionamos los campos de cantidad del carrito
  let cantidades = document.querySelectorAll('input[name="qty"]'); // Recuperamos los campos de cantidad
  cantidades.forEach(function(cantidad){ // Recorremos cada campo
    cantidad.onchange = function(){ // Escuchamos el cambio de cantidad
      if(cantidad.value !== "" && Number(cantidad.value) < Number(cantidad.min)){ // Comprobamos el mínimo
        cantidad.value = cantidad.min; // Ajustamos la cantidad al mínimo permitido
      }
    };
  });
};
