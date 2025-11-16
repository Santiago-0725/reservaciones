# Informacion del proyecto

### CRUD Espacios

| Operación    | Endpoint/ruta              | Método | Descripción                            |
| ------------ | --------------------- | ------ | -------------------------------------- |
| Listar       | `/espacios`           | GET    | Muestra tabla paginada (10 por página) |
| Crear        | `/espacios/create`    | GET    | Formulario para crear espacio          |
| Guardar      | `/espacios`           | POST   | Valida y guarda nuevo espacio          |
| Ver detalles | `/espacios/{id}`      | GET    | Muestra detalles de un espacio         |
| Editar       | `/espacios/{id}/edit` | GET    | Formulario para editar espacio         |
| Actualizar   | `/espacios/{id}`      | PUT    | Valida y actualiza espacio             |
| Eliminar     | `/espacios/{id}`      | DELETE | Elimina espacio (con confirmación)     |

**Campos obligatorios para Espacio:**

-   `nombre` (string, max 255)
-   `tipo` (string, max 255)
-   `capacidad` (integer, ≥1)
-   `ubicacion` (string, max 255)

### CRUD Reservas

| Operación    | Endpoint/ruta              | Método | Descripción                                        |
| ------------ | --------------------- | ------ | -------------------------------------------------- |
| Listar       | `/reservas`           | GET    | Muestra tabla paginada con relación a Espacio      |
| Crear        | `/reservas/create`    | GET    | Formulario para crear reserva (select de espacios) |
| Guardar      | `/reservas`           | POST   | Valida y guarda nueva reserva                      |
| Ver detalles | `/reservas/{id}`      | GET    | Muestra detalles de una reserva                    |
| Editar       | `/reservas/{id}/edit` | GET    | Formulario para editar reserva                     |
| Actualizar   | `/reservas/{id}`      | PUT    | Valida y actualiza reserva                         |
| Eliminar     | `/reservas/{id}`      | DELETE | Elimina reserva (con confirmación)                 |

**Campos para Reserva:**

-   `espacio_id` (FK existe en espacios)
-   `solicitante` (string, max 255)
-   `fecha` (date)
-   `hora_inicio` (time, formato H:i)
-   `hora_fin` (time, formato H:i)
-   `motivo` (nullable, string, max 255)

## Validaciones

### Espacio

-   `nombre`: required, string, max:255
-   `tipo`: required, string, max:255
-   `capacidad`: required, integer, min:1
-   `ubicacion`: required, string, max:255

### Reserva

-   `espacio_id`: required, exists:espacios,id
-   `solicitante`: required, string, max:255
-   `fecha`: required, date
-   `hora_inicio`: required, date_format:H:i
-   `hora_fin`: required, date_format:H:i
-   `motivo`: nullable, string, max:255

> Tras cada operaci n (create/update/delete), se muestra un mensaje de éxito

## Comandos Útiles

```powershell
# Resetear base de datos (elimina y recrea tablas)
php artisan migrate:refresh

# Ver todas las rutas
php artisan route:list

# Acceder a la consola interactiva de Laravel
php artisan tinker

# Borrar caché
php artisan cache:clear
```

## Notas

-   El proyecto usa **Bootstrap 5** para estilos (via CDN en `layout.blade.php`).
-   No requiere login; todas las rutas son públicas.
-   Los formularios incluyen confirmación de eliminación mediante JavaScript.
-   Las relaciones entre modelos están correctamente configuradas para mostrar el nombre del Espacio en la tabla de Reservas.


---

```powershell
```
# Crear proyecto con laravel

- composer create-project laravel/laravel nombre-proyecto
- Entar al proyecto con el comando cd nombre-proyecto
- para crear controllers usamos php artisan make:controller serviciosController --resource
- para los modelos usamos php artisan make:model servicios -m
- en el archivo .env configuramos la base de datos y ponemos el nombre de nuestra base de datos, asi se establece la conexion y ejecutamos el comando php artisan make:migrations
- confirguramos la base de datos en la siguiente ruta database/migrations aqui escogemos las migraciones que creamos e ingresamos los campos de las bases de datos y nuevamente creamos una migracion

```