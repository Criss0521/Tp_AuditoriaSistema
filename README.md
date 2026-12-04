# Sistema de gestión veterinaria con trazabilidad e integridad

Proyecto desarrollado sobre CodeIgniter 4 y MySQL para incorporar mecanismos de trazabilidad e integridad de la información en la gestión de clientes de una veterinaria.

## Funcionalidades implementadas

- Gestión de clientes: alta, consulta, modificación y eliminación lógica.
- Registro de auditoría de las operaciones realizadas sobre clientes.
- Registro de usuario operador, cliente afectado, tipo de acción y fecha/hora.
- Acciones auditadas: `INSERT`, `UPDATE` y `SOFT_DELETE`.
- Verificación de integridad mediante hashes HMAC-SHA256.
- Panel de verificación que permite identificar registros cuyo contenido ya no coincide con el hash almacenado.
- Navegación lateral para acceder al panel, clientes, historial de auditoría y verificación de integridad.

## Tecnologías

- PHP
- CodeIgniter 4
- MySQL / MariaDB
- Composer
- HTML, CSS y JavaScript

## Requisitos

- PHP compatible con la versión de CodeIgniter 4 utilizada por el proyecto.
- Composer.
- MySQL o MariaDB.
- Servidor local, por ejemplo XAMPP.

## Instalación

1. Clonar o descargar este repositorio dentro de la carpeta de proyectos del servidor local.
2. Abrir una terminal en la carpeta del proyecto y ejecutar:

   ```bash
   composer install
   ```

3. Crear una base de datos llamada `veterinaria` en MySQL.
4. Importar el archivo SQL incluido en este repositorio desde phpMyAdmin o mediante la consola de MySQL.
5. Copiar `env` como `.env` si todavía no existe y configurar la conexión a la base de datos:

   ```ini
   database.default.hostname = localhost
   database.default.database = veterinaria
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

6. Generar una clave secreta para el cálculo de integridad. Por ejemplo, desde la terminal:

   ```bash
   php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
   ```

7. Agregar la clave generada al archivo `.env`:

   ```ini
   HASH_SECRET = "REEMPLAZAR_POR_LA_CLAVE_GENERADA"
   ```

8. Iniciar el servidor de desarrollo:

   ```bash
   php spark serve
   ```

9. Abrir `http://localhost:8080` en el navegador.

> No publicar el archivo `.env` ni compartir el valor de `HASH_SECRET`. Cada instalación debe configurar su propia clave secreta y conservarla: si se cambia, los hashes existentes dejarán de coincidir.

## Uso de la trazabilidad

Desde la sección **Clientes** se pueden realizar operaciones sobre los registros. El sistema agrega entradas en la tabla `auditoria` para identificar:

- El usuario operador, cuando hay un usuario identificado en la sesión.
- El cliente afectado.
- La acción realizada (`INSERT`, `UPDATE` o `SOFT_DELETE`).
- La fecha y hora.
- Los detalles registrados para la operación, cuando corresponda.

El historial se consulta desde **Historial de auditoría**.

## Verificación de integridad

La integridad de cada registro de cliente se comprueba mediante un HMAC con SHA-256, calculado a partir de los campos del registro y una clave secreta configurada en `.env`.

La primera inicialización genera los hashes de referencia para los registros que todavía no tienen uno. Luego, la sección **Verificar integridad** compara el hash calculado con el almacenado y permite detectar modificaciones posteriores en los datos protegidos.

**Importante:** la inicialización establece una referencia a partir de los datos existentes en ese momento; no demuestra que esos datos no hayan sido modificados antes de la inicialización. El mecanismo permite detectar alteraciones en los campos protegidos, pero por sí solo no impide que alguien con acceso privilegiado modifique o elimine también los registros de auditoría o los hashes.

## Base de datos

El archivo SQL del repositorio permite reconstruir la estructura necesaria para ejecutar el proyecto. Antes de publicar el repositorio, verificar que el archivo SQL no contenga datos personales reales ni credenciales.

## Licencia

Este proyecto se distribuye bajo la licencia MIT. Consultar el archivo `LICENSE`.
