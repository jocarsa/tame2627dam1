# CAMISETA.

**CAMISETA.** es una tienda online de camisetas desarrollada con PHP, SQLite, HTML, CSS y JavaScript, sin frameworks externos. Permite consultar el catálogo, seleccionar variantes, gestionar una cesta y registrar pedidos. Dispone de administración de productos, existencias y pedidos.

## Versiones

### 1.3 — What's new

- Reorganización del README.md según el nuevo estándar de documentación del proyecto.
- Historial acumulativo de versiones, con la actualización más reciente en primer lugar.
- Incorporación de arquitectura, tecnologías, estructura, instalación, manuales de usuario y administración, esquema de datos, seguridad, copias de seguridad y limitaciones.
- Se conserva íntegramente el código de la versión 1.2. No hay cambios funcionales ni migraciones de datos.

### 1.2 — What's new

- PHP estructurado con separadores de sección, condicionales y bucles desarrollados.
- Eliminación de la función de excepción redundante.
- Eventos JavaScript mediante propiedades `onload` y `onchange`, sin `addEventListener`.
- Conservación de funciones reutilizables de seguridad y consultas, PDO y esquema SQLite original.

### 1.1 — What's new

- Separación de PHP, CSS y JavaScript en archivos independientes.
- Sangrado de dos espacios y comentarios en español.
- Acceso `admin/index.php` que redirige al controlador principal.
- Conservación del esquema SQLite original y de las imágenes SVG de muestra generadas por PHP.

### 1.0 — Versión inicial

#### Catálogo y compra

- Cuatro camisetas de demostración, búsqueda por nombre y filtro por categoría.
- Fichas de producto, tallas, colores y existencias por variante.
- Cesta en sesión, modificación de cantidades y eliminación de líneas.
- Registro e inicio de sesión de clientes, dirección de entrega e historial de pedidos.
- Confirmación de pedidos con descuento de existencias dentro de una transacción.

#### Administración

- Creación y edición de productos, activación y desactivación.
- Gestión de variantes y existencias.
- Consulta de pedidos y modificación de su estado.
- Configuración del nombre comercial.

## Arquitectura

El navegador envía peticiones al controlador `index.php`. PHP procesa los formularios y las sesiones, consulta SQLite mediante PDO y genera HTML. CSS y JavaScript se cargan desde archivos independientes. La cesta reside en la sesión; los pedidos y el inventario se almacenan en SQLite.

## Tecnologías utilizadas

| Tecnología | Función |
| --- | --- |
| PHP 8 | Lógica, sesiones y generación HTML |
| PDO SQLite | Persistencia y consultas preparadas |
| HTML5 | Estructura de la interfaz |
| CSS3 | Diseño adaptable |
| JavaScript | Validación visual de cantidades |
| Apache | Servidor recomendado para despliegue |

## Estructura del proyecto

```text
camisetas-v1.3/
├── index.php
├── admin/
│   └── index.php
├── estilo/
│   └── estilo.css
├── javascript/
│   └── codigo.js
├── imagenes/
├── inc/
│   ├── conexion.php
│   ├── funciones.php
│   └── aplicacion.php
└── README.md
```

## Instalación

Requisitos: PHP 8, extensión PDO SQLite y permisos de escritura en la ubicación de la base de datos.

```bash
sudo apt install php-cli php-sqlite3 sqlite3
export SHOP_ADMIN_EMAIL=admin@example.com
export SHOP_ADMIN_PASSWORD='cambia-esta-clave-larga'
export SHOP_DB="$HOME/camisetas.sqlite"
php -S localhost:8000
```

Ejecutar desde la raíz del proyecto. Abrir http://localhost:8000. La primera visita crea las tablas, los productos de muestra y el administrador si se han definido ambas variables de credenciales. Retirar la contraseña del entorno después del alta inicial. Mantener `SHOP_DB` fuera de la raíz pública: si se omite, el código actual utiliza un archivo dentro del proyecto, lo cual no es apropiado para producción.

Para Apache, configurar las variables de entorno y permisos del usuario de servicio, proteger los directorios internos y utilizar HTTPS. El servidor integrado de PHP es únicamente para desarrollo.

## Actualización desde 1.2

Realizar una copia de seguridad de SQLite y sustituir los archivos del proyecto conservando la base de datos y su ruta. Esta versión solo modifica README.md, por lo que también basta con sustituir ese archivo. No requiere migraciones.

## Manual de usuario

1. Acceder a la tienda y buscar o filtrar camisetas.
2. Abrir una ficha, seleccionar variante y cantidad y añadir a la cesta.
3. Revisar la cesta y modificar cantidades si es necesario (cero elimina una línea).
4. Registrarse o iniciar sesión, introducir la dirección y confirmar el pedido.
5. Consultar los pedidos desde el área personal.

La confirmación registra el pedido, pero no cobra dinero.

## Manual de administración

Acceder a http://localhost:8000/admin/ e iniciar sesión con las credenciales configuradas. El acceso redirige al controlador principal. Desde Admin se pueden crear o editar productos, indicar una URL HTTPS de imagen o un color hexadecimal para el dibujo de muestra, gestionar variantes y stock, modificar el estado de pedidos y cambiar el nombre comercial.

## Base de datos

| Tabla | Campos | Función |
| --- | --- | --- |
| `products` | id, name, category, description, price, image, active | Catálogo |
| `variants` | id, product, size, color, stock | Variantes y existencias |
| `users` | id, email, password, name, admin | Clientes y administradores |
| `orders` | id, user, address, total, status, created | Pedidos |
| `items` | id, order_id, name, size, color, price, qty | Líneas de pedido |
| `settings` | key, value | Configuración |

Los precios se guardan en céntimos. Las variantes son únicas por producto, talla y color. Las líneas de pedido conservan el nombre y precio de la compra. Los estados disponibles son Pendiente, Preparando, Enviado y Entregado.

## Persistencia y seguridad

El código utiliza consultas preparadas, hash de contraseñas, protección CSRF, escapado HTML, regeneración de sesión y comprobaciones de permisos administrativos. SQLite tiene activadas las claves foráneas. La confirmación del pedido emplea una transacción para comprobar y descontar existencias. Estas medidas no sustituyen una auditoría de seguridad antes de publicar.

## Copias de seguridad

Con la herramienta sqlite3 instalada y SHOP_DB configurada:

```bash
sqlite3 "$SHOP_DB" ".backup 'camisetas-copia.sqlite'"
```

Guardar la copia fuera de la raíz web, con acceso restringido, ya que contiene datos personales y hashes de contraseñas.

## Limitaciones de la versión actual

- No hay cobros reales, cálculo de transporte, cupones, facturación fiscal ni envío de correos.
- Las imágenes iniciales son ilustraciones SVG, no fotografías comerciales.
- No se ha implementado recuperación de contraseña ni limitación explícita de intentos de autenticación.
- Antes de publicar se requieren pruebas funcionales y de seguridad, HTTPS, textos legales, privacidad, devoluciones y configuración fiscal.

## Posibles mejoras futuras

- Integración de pasarela de pago y gestión de envíos.
- Facturación, descuentos y cupones.
- Gestión avanzada de clientes e imágenes y estadísticas de ventas.
- Pruebas automatizadas y auditoría administrativa.

## Autoría

Proyecto adaptado al estilo de programación de José Vicente Carratalá Sanchis.

## Licencia

No se ha especificado una licencia.
