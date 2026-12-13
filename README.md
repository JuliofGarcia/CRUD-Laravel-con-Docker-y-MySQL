# CRUD Laravel con Docker y MySQL

Aplicación web de gestión de usuarios construida con **Laravel**, **AdminLTE v4 (Bootstrap 5)** y **MySQL 8.0**, completamente contenedorizada con **Docker** y **Docker Compose**.

---

## Características principales

- **Entorno contenedorizado:** PHP 8.3 CLI + Composer y MySQL 8.0 con volumen persistente (`db_data`).
- **Autenticación completa:** registro, inicio de sesión, cierre de sesión y recuperación de contraseña con `laravel/ui`.
- **Interfaz moderna:** plantilla **AdminLTE v4** con Bootstrap 5, modo claro/oscuro/automático y assets locales en `src/public/dist/` (sin Vite ni jQuery).
- **Panel administrativo (`/admin`):** dashboard protegido con middleware `auth` y widget de conteo de usuarios registrados.
- **CRUD completo de Usuarios (`/usuarios`):**
  - Listado con paginación estilizada para Bootstrap 5 (`Paginator::useBootstrapFive()`).
  - Creación, visualización de detalles, edición (con cambio opcional de contraseña) y eliminación.
  - Protección contra auto-eliminación del usuario autenticado.
  - Alertas y confirmaciones interactivas con **SweetAlert2**.

---

## Arquitectura del proyecto

```text
CRUD-Laravel/
├── Dockerfile        # Imagen PHP 8.3 CLI + extensiones (pdo_mysql, mbstring, zip, bcmath, xml) + Composer
├── compose.yml       # Orquestación de servicios app (8000) y db (3307 -> 3306)
├── .gitignore        # Exclusiones globales del repositorio
├── README.md         # Documentación del proyecto
└── src/              # Código fuente de la aplicación Laravel
```

### Servicios en `compose.yml`

| Servicio | Contenedor | Imagen / Build | Puerto Host -> Contenedor | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `app` | `laravel_app` | `Dockerfile` (PHP 8.3) | `8000:8000` | Servidor web de desarrollo de Laravel |
| `db` | `laravel_db` | `mysql:8.0` | `3307:3306` | Base de datos MySQL (`laravel_crud`) con volumen `db_data` |

---

## Requisitos previos

- [Docker](https://docs.docker.com/get-docker/)
- [Docker Compose](https://docs.docker.com/compose/)

---

## Instalación y puesta en marcha

1. **Clonar el repositorio:**
   ```bash
   git clone https://github.com/JuliofGarcia/CRUD-Laravel-con-Docker-y-MySQL.git
   cd CRUD-Laravel-con-Docker-y-MySQL
   ```

2. **Construir y levantar los contenedores:**
   ```bash
   docker compose up -d --build
   ```

3. **Instalar dependencias de PHP:**
   ```bash
   docker compose exec app composer install
   ```

4. **Configurar variables de entorno:**
   ```bash
   cp src/.env.example src/.env
   ```
   Ajusta la conexión a MySQL dentro de `src/.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=db
   DB_PORT=3306
   DB_DATABASE=laravel_crud
   DB_USERNAME=root
   DB_PASSWORD=secret
   ```

5. **Generar la clave de la aplicación y ejecutar las migraciones:**
   ```bash
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate
   ```

6. **Abrir en el navegador:**
   - Aplicación: `http://localhost:8000`
   - Base de datos (DBeaver / MySQL Workbench): `localhost:3307` (`root` / `secret`)

---

## Comandos útiles

```bash
# Ver estado de los contenedores
docker compose ps

# Ver logs de Laravel
docker compose logs -f app

# Limpiar cachés de Laravel
docker compose exec app php artisan optimize:clear

# Listar rutas registradas
docker compose exec app php artisan route:list

# Detener contenedores conservando los datos
docker compose down
```
