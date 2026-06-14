# Sistema de login con PHP y MySQL

Proyecto basado en la guía **Desarrollo de un Sistema de Login con PHP y MySQL**.

## Requisitos

- PHP 8.0 o superior con la extensión `mysqli`
- MySQL 8 o MariaDB 10.4 o superior
- Apache, Nginx o el servidor integrado de PHP

## Instalación

1. Importe `database.sql` en MySQL.
2. Genere una contraseña cifrada:

   ```bash
   php generar_password.php 123456
   ```

3. Copie el hash generado y ejecute en MySQL:

   ```sql
   INSERT INTO usuarios (nombre, email, password)
   VALUES ('Administrador', 'admin@practica.com', 'HASH_GENERADO');
   ```

4. Ajuste las variables de entorno `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASSWORD` y `DB_NAME` si su configuración difiere de los valores locales habituales.
5. Publique esta carpeta en su servidor web y abra `index.php`.

Credenciales sugeridas para la práctica: `admin@practica.com` / `123456`.

## Funciones incluidas

- Inicio y cierre seguro de sesión
- Contraseñas verificadas con `password_verify`
- Consultas preparadas para autenticación y registros
- Protección CSRF en formularios
- Dashboard con métricas reales
- Registro, búsqueda y listado responsivo de estudiantes
