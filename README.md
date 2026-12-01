# API REST - Recetario Digital

Backend desarrollado en **Laravel** con **MySQL** para gestionar un recetario digital mediante una API RESTful con operaciones CRUD completas, relaciones entre entidades y validación de datos.

## Requisitos previos

- PHP >= 8.2
- Composer
- MySQL 8.x (o entorno local como Laragon / XAMPP)

## Instalación y ejecución local

1. **Clonar el repositorio:**
   ```bash
   git clone https://github.com/sebastianmardonesccp/recetario-backend.git
   cd recetario-backend
   ```

2. **Instalar dependencias de PHP:**
   ```bash
   composer install
   ```

3. **Configurar variables de entorno:**
   Copiar `.env.example` a `.env`, generar la clave de aplicación y configurar la base de datos MySQL (`recetario_api`):
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   En `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=recetario_api
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Ejecutar las migraciones:**
   ```bash
   php artisan migrate
   ```

5. **Levantar el servidor de desarrollo:**
   ```bash
   php artisan serve
   ```
   La API quedará disponible en `http://127.0.0.1:8000/api`.

---

## Modelo de Datos y Relaciones

- **`Categoria`**: agrupa recetas (`hasMany` hacia `Receta`). Campos: `id`, `nombre` (único), `descripcion`.
- **`Receta`**: pertenece a una categoría (`belongsTo` `Categoria`) y contiene múltiples ingredientes (`hasMany` `Ingrediente`). Campos: `id`, `categoria_id`, `titulo`, `instrucciones`, `tiempo_preparacion_min`.
- **`Ingrediente`**: pertenece a una receta (`belongsTo` `Receta`). Campos: `id`, `receta_id`, `nombre`, `cantidad`.

---

## Endpoints disponibles

Incluir cabecera `Accept: application/json` en las peticiones (y `Content-Type: application/json` al enviar cuerpo JSON).

### Categorías (`/api/categorias`)
| Método | Endpoint | Descripción |
| :--- | :--- | :--- |
| `GET` | `/api/categorias` | Lista todas las categorías con sus recetas |
| `POST` | `/api/categorias` | Crea una nueva categoría |
| `GET` | `/api/categorias/{id}` | Muestra una categoría específica |
| `PUT` | `/api/categorias/{id}` | Actualiza una categoría existente |
| `DELETE` | `/api/categorias/{id}` | Elimina una categoría |

### Recetas (`/api/recetas`)
| Método | Endpoint | Descripción |
| :--- | :--- | :--- |
| `GET` | `/api/recetas` | Lista todas las recetas con categoría e ingredientes |
| `POST` | `/api/recetas` | Crea una nueva receta |
| `GET` | `/api/recetas/{id}` | Muestra una receta específica |
| `PUT` | `/api/recetas/{id}` | Actualiza una receta existente |
| `DELETE` | `/api/recetas/{id}` | Elimina una receta |

### Ingredientes (`/api/ingredientes`)
| Método | Endpoint | Descripción |
| :--- | :--- | :--- |
| `GET` | `/api/ingredientes` | Lista todos los ingredientes con su receta |
| `POST` | `/api/ingredientes` | Crea un nuevo ingrediente |
| `GET` | `/api/ingredientes/{id}` | Muestra un ingrediente específico |
| `PUT` | `/api/ingredientes/{id}` | Actualiza un ingrediente existente |
| `DELETE` | `/api/ingredientes/{id}` | Elimina un ingrediente |

### Ejemplo de cuerpo JSON para crear una receta (`POST /api/recetas`)
```json
{
  "categoria_id": 1,
  "titulo": "Pie de limón",
  "instrucciones": "Preparar base de galleta, verter relleno y refrigerar.",
  "tiempo_preparacion_min": 30
}
```

---

## Evidencia de Pruebas (Thunder Client)

- **Crear categoría (`POST /api/categorias`):**
  ![Crear categoría](evidencias/01-post-categoria.png)

- **Crear receta (`POST /api/recetas`):**
  ![Crear receta](evidencias/02-post-receta.png)

- **Consultar receta (`GET /api/recetas/2`):**
  ![Consultar receta](evidencias/03-get-receta.png)

- **Actualizar receta (`PUT /api/recetas/2`):**
  ![Actualizar receta](evidencias/04-put-receta.png)

- **Eliminar receta (`DELETE /api/recetas/2`):**
  ![Eliminar receta](evidencias/05-delete-receta.png)