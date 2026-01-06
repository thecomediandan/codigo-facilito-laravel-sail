# Copia version Laravel Sail del Proyecto de Codigo Facilito

## Version Local

### Dependencias de Laravel usadas en el proyecto

Para depurar en el mismo navegador que se esta ejecutando el proyecto:

```bash
composer require barryvdh/laravel-debugbar --dev
```

Plantillas para la autenticación básica:

```bash
composer require laravel/breeze --dev
```

Una vez instalado deberemos ejecutar el instalador de **_breeze_**:

```bash
php artisan breeze:install
```

Si no se construye el frontend con los cambios de *** breeze ***:

```bash
npm run build && npm run dev
```

Para instalar dependencias de Laravel que no sean de desarrollo usar la flag *** ---no-dev ***.

- Instalar dependencias de Laravel:
```bash
compose install
```
- Compilar el front:
```bash
npm run build
```
- Debes tener instalado MySQL o MariaDB
- Configurar las variables de entorno en el archivo *** .env ***
    A parte de las configuraciones de la base de datos:
    - Mantener o crearla APP_PORT=80
- Crear una base de datos y agregarlo al archivo de configuracion *** .env ***
- Ejecutar las migraciones:
```bash
php artisan migrate
```
- Ejecutar las migraciones con las semillas o cunfiguracion de los Seeders:
```bash
php artisan migrate:refresh --seed
```
- Ejecutar el servidor de Laravel y conectarse:
```bash
php artisan serve
```


## Version Laravel Sail con Docker

- Tener Docker instalado
- Activar Laravel Sail:
```bash
php artisan sail:install
```
- En las variables de entorno en *** .env ***
    - Cambiar APP_PORT=8080 para no tener conflictos
- En el archivo *** compose.yml ***
    - Podemos crear la variable de entorno FORWARD_DB_PORT en*** .env ***o modificar el por defecto en el archivo ***compose.yml*** con 3307 esto para no generar conflictos si tenemos instalado MySQL o MariaDB
- Levantamos los servicios de Docker con Laravel Sail:
```bash
./vendor/bin/sail up
```
No deberia haber errores de ningun tipo
- Ejecutar las migraciones:
```bash
./vendor/bin/sail artisan migrate
```
- Ejecutar las migraciones con las semillas o cunfiguracion de los Seeders:
```bash
./vendor/bin/sail artisan migrate:refresh --seed
```
- Ejecutar el servidor de Laravel y conectarse:
```bash
./vendor/bin/sail artisan serve
```

