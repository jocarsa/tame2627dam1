# CAMISETA. — v1.2

Tienda PHP 8 + PDO SQLite. En Ubuntu: `sudo apt install php-cli php-sqlite3`.

Desde esta carpeta:

```bash
export SHOP_ADMIN_EMAIL=admin@example.com
export SHOP_ADMIN_PASSWORD='cambia-esta-clave-larga'
export SHOP_DB="$HOME/camisetas.sqlite"
php -S localhost:8000
```

Abre http://localhost:8000. La primera visita crea la base, cuatro productos de muestra y el administrador si se han definido ambas variables. Inicia sesión con esas credenciales y entra en Admin. La contraseña se almacena mediante password_hash. La base debe permanecer fuera del directorio público. Para Apache configura SHOP_DB y permisos de escritura para el usuario del servidor, y las variables de alta inicial; retira la contraseña de entorno tras crear el administrador. No uses el servidor integrado en producción.

Las imágenes iniciales son dibujos SVG; puedes sustituirlas por URLs HTTPS. Los precios se almacenan en céntimos. El checkout descuenta stock en una transacción. Cantidad cero elimina una línea. No hay cobro real, cálculo de transporte, cupones, facturación fiscal ni envío de correos. Antes de publicar añade HTTPS, textos legales, política de privacidad, gestión de devoluciones, impuestos y una pasarela de pago, además de pruebas de seguridad y copias de seguridad.

## Cambios de la versión 1.1

Separación de PHP, CSS y JavaScript, sangrado de dos espacios y comentarios en español. Se conserva el esquema SQLite original. El acceso admin/index.php redirige al controlador principal. Las imágenes de muestra siguen siendo SVG generados por PHP.

## Cambios de la versión 1.2

PHP estructurado con separadores de sección, condicionales y bucles desarrollados, eliminación de la función de excepción redundante y eventos JavaScript mediante propiedades onload y onchange. Se mantienen las funciones reutilizables de seguridad y consultas, PDO y el esquema original.
