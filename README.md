<div align="center">
  <h1 align="center">Task Manager - Gestor de Tareas</h1>
  <p align="center">
    Una aplicación web Full-Stack para la gestión de tareas construida con Laravel y Vue.js.
  </p>
</div>

<br>

## 📝 Sobre el Proyecto

**Task Manager** es una aplicación de página única (SPA) diseñada para ayudar a los usuarios a organizar sus actividades diarias. Permite registrarse, iniciar sesión y gestionar una lista de tareas personales. Los usuarios pueden crear, editar, eliminar y marcar tareas como completadas.

Este proyecto fue desarrollado como una demostración de habilidades en el desarrollo Full-Stack, integrando un backend robusto con un frontend moderno y reactivo.

### ✨ Características Principales

*   **Autenticación de Usuarios:** Sistema seguro de registro e inicio de sesión.
*   **Gestión de Tareas (CRUD):**
    *   **Crear:** Añadir nuevas tareas a la lista.
    *   **Leer:** Visualizar todas las tareas pendientes y completadas.
    *   **Actualizar:** Editar el título de las tareas existentes.
    *   **Eliminar:** Borrar tareas de la lista.
*   **Estado de Tareas:** Marcar y desmarcar tareas como completadas, con una clara diferenciación visual.
*   **API RESTful:** Backend con endpoints bien definidos para una comunicación eficiente.
*   **Interfaz Reactiva:** Experiencia de usuario fluida y dinámica gracias a Vue.js.

## 🛠️ Tecnologías Utilizadas

Este proyecto se divide en dos componentes principales: un backend construido con Laravel y un frontend con Vue.js.

### Backend (API)
*   **[Laravel](https://laravel.com/):** Framework de PHP para la construcción de la API RESTful.
*   **[Laravel Sanctum](https://laravel.com/docs/sanctum):** Para la autenticación basada en tokens.
*   **MySQL:** Como sistema de gestión de base de datos.

### Frontend (Cliente)
*   **[Vue.js (v3)](https://vuejs.org/):** Framework progresivo de JavaScript para la interfaz de usuario.
*   **[Vue Router](https://router.vuejs.org/):** Para la gestión de rutas en la SPA.
*   **[Axios](https://axios-http.com/):** Para realizar las peticiones HTTP a la API.
*   **[Bootstrap](https://getbootstrap.com/):** Para el diseño y los estilos de la aplicación.

## 🚀 Puesta en Marcha y Funcionamiento

Para ejecutar este proyecto en tu entorno local, sigue los siguientes pasos.

### Prerrequisitos
Asegúrate de tener instalado lo siguiente:
*   PHP (>= 8.1)
*   Composer
*   Node.js y npm (o yarn)
*   Un servidor de base de datos como MySQL.

### 1. Configuración del Backend (Laravel)

1.  **Clona el repositorio:**
    ```bash
    git clone https://github.com/tu-usuario/task-manager.git
    cd task-manager
    ```

2.  **Navega al directorio del backend:**
    ```bash
    cd task-manager
    ```

3.  **Instala las dependencias de PHP:**
    ```bash
    composer install
    ```

4.  **Configura el archivo de entorno:**
    Copia el archivo `.env.example` a `.env` y configúralo con tus credenciales de base de datos.
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    Modifica las siguientes líneas en tu archivo `.env`:
    ```
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=task_manager
    DB_USERNAME=root
    DB_PASSWORD=
    ```

5.  **Ejecuta las migraciones** para crear las tablas en la base de datos:
    ```bash
    php artisan migrate
    ```

6.  **Inicia el servidor de desarrollo de Laravel:**
    ```bash
    php artisan serve
    ```
    La API estará disponible en `http://127.0.0.1:8000`.

### 2. Configuración del Frontend (Vue.js)

1.  **Abre una nueva terminal y navega al directorio del cliente:**
    ```bash
    cd ../client
    ```

2.  **Instala las dependencias de Node.js:**
    ```bash
    npm install
    ```

3.  **Inicia el servidor de desarrollo de Vue:**
    ```bash
    npm run dev
    ```
    La aplicación estará funcionando en `http://localhost:5173` (o el puerto que indique la terminal).

¡Y listo! Ahora puedes abrir tu navegador, visitar `http://localhost:5173`, registrar un nuevo usuario y comenzar a gestionar tus tareas.
