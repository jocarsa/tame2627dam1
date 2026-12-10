PHP es un lenguaje standalone
Puedo ejecutar PHP en la terminal (PHP-CLI)

Pero no es lo normal
Lo normal es que PHP actúe como módulo de Apache2 o de NGINX

Primero instalamos Apache2
sudo apt install apache2
Luego instalamos php
sudo apt install php

PHP se queda instalado como módulo de PHP

en PHP los script solo pueden estar en la carpeta de publicación de Apache:
Si estáis en Ubuntu:
/var/www/html/[subcarpetas]
Si estáis en Windows, y habéis instalado Apache con XAMPP (frecuente)
C:/xampp/htdocs/[subcarpetas]