# Servidor web con Docker (PHP + Apache + MySQL)

Aplicación web de registro de usuarios (alta, consulta, actualización, eliminación y envío de correo) desplegada con Docker en AWS EC2.

- Sitio activo: http://18.188.247.32
- Repositorio: https://github.com/romerohy/servidor-web-docker

## Arquitectura

| Servicio | Contenedor | Imagen | Puerto |
|----------|------------|--------|--------|
| Apache + PHP 8.2 | servidor_apache | Construida con el Dockerfile | 8080 (local) / 80 (nube) |
| MySQL 8.4 | servidor_mysql | mysql:8.4 | 3306 (solo red interna) |

- Red: `servidor-web_default` (creada por Docker Compose).
- Volumen de persistencia: `datos_mysql` (en `/var/lib/mysql`).

## Despliegue desde cero

```bash
git clone https://github.com/romerohy/servidor-web-docker.git
cd servidor-web-docker
cp .env.example .env
nano .env        # escribir contraseñas y datos reales
docker compose up -d --build
docker compose ps
```

Después hay que crear la tabla `usuarios` en `formulario_db` (restaurando un respaldo, ver abajo).

## Respaldo y restauración de MySQL

Respaldo:

```bash
docker exec servidor_mysql sh -c 'mysqldump -uroot -p"$MYSQL_ROOT_PASSWORD" formulario_db' > respaldo_formulario_db.sql
```

Restauración (sobrescribe los datos actuales de la base):

```bash
docker exec -i servidor_mysql sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" formulario_db' < respaldo_formulario_db.sql
```

## Seguridad

- El archivo `.env` con las credenciales reales no se sube al repositorio.
- `.env.example` contiene las variables con valores de muestra.
- No usar `docker compose down -v`: elimina el volumen y borra la base de datos.
