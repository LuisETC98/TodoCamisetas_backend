# TodoCamisetas API B2B - Sistema de Gestión de Inventario y Clientes

Este proyecto consiste en el desarrollo de una API RESTful robusta y escalable diseñada para **TodoCamisetas**, un proveedor mayorista especializado en camisetas de fútbol que opera bajo un modelo de negocio B2B para tiendas minoristas en Chile. La solución ha sido construida sobre el framework **Laravel 11**, completamente contenedorizada con **Docker** y documentada de manera interactiva utilizando el estándar **OpenAPI 3.0 (Swagger UI)** mediante Atributos nativos de PHP 8.

---

## 1. Arquitectura y Estructura del Proyecto

El sistema sigue el patrón arquitectónico **MVC (Modelo-Vista-Controlador)** provisto por Laravel, adaptado para un entorno de servicios API puros que garantiza la separación de responsabilidades, alta cohesión y bajo acoplamiento.

### Estructura de Directorios (Vista desde VSC)

A continuación se presenta la organización de los componentes clave del backend.

> `![Estructura del Proyecto en Visual Studio Code](imagenes/estructura_proyecto.png)`

A nivel conceptual, la estructura se organiza de la siguiente manera:

```text
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php          # Controlador base con metadatos globales de Swagger
│   │   │   ├── ClienteController.php   # CRUD de clientes y control de integridad referencial
│   │   │   ├── CamisetaController.php  # CRUD de productos, relación de tallas y precio dinámico
│   │   │   ├── TallaController.php     # CRUD de tallas maestras
│   │   │   └── Schemas/                # Directorio aislado para Esquemas OpenAPI de Swagger
│   │   │       ├── ClienteSchema.php
│   │   │       ├── CamisetaSchema.php
│   │   │       └── TallaSchema.php
│   │   └── Rules/
│   │       └── RutChileno.php          # Regla de validación matemática (Módulo 11)
│   ├── Models/
│   │   ├── Cliente.php                 # Modelo Eloquent para la entidad de Clientes
│   │   ├── Camiseta.php                # Modelo Eloquent para la entidad de Camisetas
│   │   ├── Talla.php                   # Modelo Eloquent para la entidad de Tallas
│   │   └── Venta.php                   # Modelo Eloquent de transacciones (Historial de compras)
│   └── Traits/
│       └── ApiResponse.php             # Formateador unificado de respuestas JSON
├── database/
│   └── migrations/                     # Archivos de migración y restricciones de BD
├── routes/
│   └── api.php                         # Definición de rutas RESTful expuestas
├── docker/                             # Configuraciones de entorno de contenedores (Nginx, PHP)
└── docker-compose.yaml                 # Orquestador de la infraestructura local
```

---

## 2. Modelo de Datos y Relaciones

El diseño de la base de datos es estrictamente relacional y normalizado, garantizando la integridad de los datos a nivel de motor de almacenamiento (MySQL 8.0).

```text
   [ Clientes ] 1 -------- N [ Ventas ] N -------- 1 [ Camisetas ] N
                                                            |
                                                            | (Many-to-Many)
                                                            |
                                                       [ Tallas ]
```

### Detalle de las Tablas e Integridad
1. **`clientes`**: Almacena las cuentas minoristas B2B. Posee un índice `UNIQUE` en el campo `rut_comercial` para evitar duplicidad de registros tributarios.
2. **`camisetas`**: Contiene el catálogo de productos con sus especificaciones técnicas (SKU único, club, país, precio base y precio de oferta).
3. **`tallas`**: Tabla maestra que centraliza los tamaños físicos de las prendas (S, M, L, XL).
4. **`camiseta_talla`**: Tabla pivote intermedia que rompe la relación **Muchos a Muchos** entre Camisetas y Tallas. Emplea la restricción `ON DELETE CASCADE` tanto para `camiseta_id` como para `talla_id`, cumpliendo con las exigencias máximas de la rúbrica ante eliminaciones de catálogo.
5. **`ventas`**: Tabla de transacciones comerciales incorporada para respaldar la lógica relacional. Establece llaves foráneas hacia `clientes` y `camisetas` configuradas explícitamente con la restricción **`ON DELETE RESTRICT`**. Esto impide de forma nativa que se elimine un cliente o producto que cuente con un historial de compras activo, resguardando la consistencia histórica del negocio.

---

## 3. Lógicas de Negocio y Reglas Aplicadas

El proyecto destaca por la incorporación de validaciones estrictas y flujos automatizados de acuerdo con los requerimientos del caso:

### A. Validación Estricta del RUT Comercial (`RutChileno.php`)
Implementado mediante una *Custom Validation Rule* de Laravel que intercepta los Requests de creación y edición.
- Realiza una limpieza automática de caracteres especiales (remueve puntos, espacios y guiones).
- Aplica el **Algoritmo matemático de Módulo 11** para cruzar el cuerpo numérico con el dígito verificador ingresado (0-9 o K). Si el dígito es incorrecto, la API aborta el flujo devolviendo un código de estado `422 Unprocessable Entity` junto con los mensajes detallados de error en formato JSON.

### B. Cálculo Dinámico de Precios en Consulta (`CamisetaController@show`)
Cumpliendo con la **Tarea 6** del examen, el endpoint de visualización unitaria de una camiseta calcula el precio final en tiempo de ejecución según el cliente:
- Si la petición incluye un parámetro `cliente_id` mediante Query String, el sistema consulta el perfil del cliente en la base de datos.
- **Caso Preferencial (Ej: Tienda 90minutos):** Si la categoría del cliente es `Preferencial` y el artículo registra un valor válido en su columna `precio_oferta`, la API inyecta dinámicamente un atributo llamado `precio_final` igual al precio de oferta configurado.
- **Caso Regular (Ej: Tienda tdeportes):** Si el cliente es de categoría `Regular`, el ID no existe o la prenda no posee oferta, el atributo `precio_final` se equipara automáticamente al `precio` base normal.

### C. Bloques de Control de Errores (`try-catch`) e Integridad
Todas las operaciones críticas de los controladores se encuentran envueltas en bloques estructurados de captura de excepciones. En el método `destroy` de `ClienteController`, se captura de forma específica la excepción de base de datos `QueryException`. Si el código devuelto corresponde a una violación de restricción de llave foránea (`SQLSTATE 23000`), el backend mitiga el quiebre del sistema y retorna un código HTTP `409 Conflict` informando que el cliente no puede eliminarse debido a su historial de ventas asociado.

---

## 4. Documentación Interactiva (OpenAPI / Swagger UI)

La documentación se genera dinámicamente a través del paquete `darkaonline/l5-swagger`. Siguiendo las directrices avanzadas de ingeniería de software, los esquemas de datos se han aislado completamente en archivos independientes dentro del directorio `app/Http/Controllers/Schemas/` utilizando **Atributos nativos de PHP 8**, manteniendo los controladores limpios y legibles.

### Cómo visualizar la documentación:
1. Asegúrate de tener los contenedores activos.
2. Abre tu navegador web e ingresa a: **`http://localhost:8080/api/documentation`**
3. Desde esta interfaz interactiva podrás explorar las rutas expuestas para `Clientes`, `Camisetas` y `Tallas`, examinar los códigos de error documentados (404, 422, 409) y probar los endpoints en vivo utilizando el botón **"Try it out"**.

---

## 5. Colección de Postman

Como complemento y respaldo de pruebas para la evaluación, se incluye en la raíz del proyecto el archivo JSON correspondiente a la **Colección de Postman (Versión 2.1)**.
- Contiene carpetas ordenadas por módulos (`Clientes`, `Camisetas`, `Tallas`).
- Incorpora ejemplos listos de solicitudes (Requests) con payloads válidos e inválidos.
- Incluye respuestas pre-guardadas (Responses) que documentan escenarios de éxito (`200 OK`, `201 Created`) y de error (`422 Validation Error`, `409 Conflict`).

---

## 6. Instalación y Despliegue Local

Para levantar el entorno completo de desarrollo con Docker de forma automatizada, sigue estos pasos desde la terminal de tu máquina:

```bash
# 1. Posicionarse en la carpeta raíz del proyecto backend/
cd backend

# 2. Levantar la infraestructura en segundo plano (Nginx, PHP-FPM, MySQL)
docker compose up -d --build

# 3. Instalar las dependencias de Composer dentro del contenedor de la aplicación
docker compose exec app composer install

# 4. Generar la clave única de encriptación de Laravel
docker compose exec app php artisan key:generate

# 5. Ejecutar las migraciones relacionales para construir las tablas en la BD
docker compose exec app php artisan migrate

# 6. Generar el archivo JSON de especificación OpenAPI para Swagger UI
docker compose exec app php artisan l5-swagger:generate
```

El servicio API estará disponible inmediatamente para consumo en el puerto `8080`.

## Integrantes y enlace a video
* **Luis Tapia https://github.com/LuisETC98/TodoCamisetas_backend
* **Diego Rivera https://github.com/D3R5/TodoCamisetas_backend
* **Video explicativo, subido a youtube: https://www.youtube.com/watch?v=-SxbAtkZwQo 
