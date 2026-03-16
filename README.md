# **API de apuestas deportivas**

En esta actividad se busca que la gestión de eventos, cuotas y apuestas sea automática y segura. El código está organizado, aplicando una estructura lógica vista en clase donde los datos parten desde la creación del evento, hasta que el usuario realiza su apuesta.

### Caracteristicas principales:

- Seguridad de dos pasos
- Gestion de roles
- control de saldo

### Tecnologias usadas:

- Use el framework de laravel para hacer toda la logica de negodio descrita en el taller. Se utilizo JWT y MySQL para guardar los datos de las acciones que se hagan 

### Requisitos previos:
Para poder ejecutar este sistema en tu maquina, necesitaras lo siguiente:
- Intellij -> Es el entorno de desarrollo recomendado para abrir el proyecto.

- XAMPP o Laragon-> Para el servidor local y la base de datos.

- Composer -> Es la herramienta que descarga las librerías necesarias para que Laravel funcione.

- Postman -> Recomendado para probar las rutas de la API

- Git -> Para clonar el proyecto, git es la herramienta recomendada.

### Intalacion y configuracion:

- Clonar el repositorio -> Abre tu terminal, ubicate donde quieres que se genere el proyecto y ejecuta el siguiente comando 'git clone <URL del repositorio>'.
- Abrir en Intellij -> Abre intelliJ, haz clic en File > Open y seleccionas la carpeta del proyecto que acabas de clonar.
- Instalar dependencias -> Dentro de la carpeta del proyecto, ejecuta el comando composer install
- Configurar el entorno -> abre el archivo .env y configura los datos de la base de datos y en el mail, pon log
- Generar tablas -> ejecuta 'php artisan migrate' para que se creen las tablas de usuarios, eventos y apuestas.
- Ejecutar el proyecto -> Usar el comando de 'php artisan serve' para encender el servidor.

### Uso:
Para utilizar el sistema de apuestas, sigue estos pasos a través de Postman:

1. Registrar Usuario -> Crea un usuario con rol de "admin" o "usuario" y un saldo inicial.
2. Login y OTP -> Inicia sesión para recibir tu código. Luego úsalo para obtener tu Token de acceso.
3. Crear Eventos (Admin) -> Como administrador, crea el partido o evento y asignale cuotas
4. Realizar Apuesta(usuario) -> Como usuario, elige un evento y un monto. El sistema verificará si tienes dinero suficiente
5. Verificacion de saldo -> Al confirmar la apuesta, verás que tu saldo disminuye automáticamente y la apuesta queda guardada como "pendiente"

### Autor: 
- Juan Sebastian Lopez Guzman
