// Esperamos a que el documento esté disponible
document.addEventListener("DOMContentLoaded",function(){
  // Seleccionamos los campos de cantidad del carrito
  let cantidades = document.querySelectorAll('input[name="qty"]'); // Campos numéricos de cantidad
  cantidades.forEach(function(cantidad){ // Recorremos cada campo
    cantidad.addEventListener("change",function(){ // Escuchamos los cambios de cantidad
      if(cantidad.value !== "" && Number(cantidad.value) < Number(cantidad.min)){ // Comprobamos el mínimo
        cantidad.value = cantidad.min; // Ajustamos la cantidad al mínimo permitido
      }
    });
  });
});
