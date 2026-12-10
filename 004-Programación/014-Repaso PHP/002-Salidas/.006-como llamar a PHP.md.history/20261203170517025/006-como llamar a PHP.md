Los archivos PHP no se pueden abrir directamente en el navegador como los archivos HTML

La forma correcta de invocar a un archivo PHP es usando la URL del navegador

Si la carpeta está en (ejemplo):

/var/www/html/proyecto1/hola.php

Incorrecto:
file:///var/www/html/proyecto1/hola.php - Esto no va a funcionar
Correcto:
http://localhost/proyecto1/hola.php - Esto sí que va a funcionar