# Desplegar en Render (gratis)

Mismo esquema que PoolBook: Render ejecuta el código (Dockerfile) y la base MySQL vive en un servicio aparte.

## 1. Base de datos MySQL gratis
Aiven ya no crea MySQL gratis (desde el 6 nov 2026) y borra los gratuitos existentes el 21 dic 2026.
La opción gratis sin tarjeta es TiDB Cloud Starter (compatible con MySQL, 5 GiB). Crea una instancia y apunta host, puerto (4000), base, usuario y contraseña.
Exige conexión segura (TLS): por eso hay que poner `MYSQL_ATTR_SSL_CA` (abajo).

## 2. Servicio en Render
New > Web Service > repo `almacen` > Runtime: Docker > plan Free.

## 3. Variables de entorno (en el panel de Render, nunca en el repo)
| Variable | Valor |
|---|---|
| APP_ENV | production |
| APP_DEBUG | false |
| APP_KEY | sal de `php artisan key:generate --show` en tu PC |
| APP_URL | la URL que te dé Render |
| DB_CONNECTION | mysql |
| DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD | los de tu MySQL |
| MYSQL_ATTR_SSL_CA | /etc/ssl/certs/ca-certificates.crt |
| ADMIN_PASSWORD | una contraseña tuya (admin@almacen.test) |
| EMPLOYEE_PASSWORD | otra distinta (empleado@almacen.test) |
| SEED_DEMO_DATA | true (productos de ejemplo) |

Si algo falla, copia el error de los logs de Render (sin contraseñas) y lo ajustamos.

## Qué hace al arrancar
`docker/start.sh` ejecuta `migrate`, `db:seed` y arranca el servidor. El seeder no pisa productos que ya existan y en producción no crea cuentas sin contraseña en el entorno.

## Notas
- Plan gratis de Render: tarda ~30 s en despertar tras un rato sin uso.
- En local no cambia nada: SQLite y cuentas con "password".
