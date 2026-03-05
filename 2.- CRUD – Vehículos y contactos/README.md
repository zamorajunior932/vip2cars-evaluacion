CRUD Vehículos y Clientes – VIP2CARS

En esta carpeta se encuentra la aplicación web desarrollada con Laravel, que permite gestionar un CRUD de vehículos y datos de clientes.

La aplicación permite:

    - Crear vehículos
    - Listar vehículos
    - Editar vehículos
    - Eliminar vehículos
    - Validaciones de datos
    - Migraciones y seeders
    - Interfaz simple con Blade + TailwindCSS
    - Confirmaciones con SweetAlert

Tecnologías utilizadas:

    - PHP
    - Laravel
    - Blade (motor de plantillas)
    - TailwindCSS
    - MySQL
    - SweetAlert2
    - FontAwesome

Requisitos del entorno:

    - Para ejecutar el proyecto se necesita:
        . PHP 8.1 o superior
        . Composer
        . MySQL o MariaDB
        . Node.js y NPM
        . Servidor local (XAMPP)

Instalación del proyecto:

    Clonar el repositorio:
        git clone URL_DEL_REPOSITORIO
        Entrar a la carpeta del proyecto: cd "2.- CRUD – Vehículos y contactos"
    
    Instalar dependencias de PHP
        composer install

    Instalar dependencias de Node
        npm install
    
    Configurar variables de entorno
        cp .env.example .env
    
    Configurar la base de datos
        DB_DATABASE=vip2cars
        DB_USERNAME=root
        DB_PASSWORD=

    Generar la clave de la aplicación
        php artisan key:generate

    Ejecutar migraciones y seeders
        php artisan migrate --seed

    Compilar los assets del frontend
        npm run build
    
    Ejecutar la aplicación
        php artisan serve

    Iniciar sesion
        email:demo@demo.com
        password:Peru2026$