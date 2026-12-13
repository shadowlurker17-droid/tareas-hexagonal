# Gestión de tareas para ópticas — Hexagonal

Proyecto académico: registrar, consultar, editar, eliminar y cambiar el estado de tareas. Diseño inspirado en un sistema de ópticas, sin datos ni credenciales reales.

## Requisitos y ejecución

PHP 8.1 o superior en el PATH (por ejemplo, PHP de XAMPP). No requiere Composer, MySQL ni conexión a Internet.

Desde la carpeta del proyecto, ejecutar:

```bash
php -S localhost:8001 -t public
```

Abrir http://localhost:8001 en el navegador. Si PHP no está en el PATH en Windows y se usa XAMPP: `C:\xampp\php\php.exe -S localhost:8001 -t public` (ajustar la ruta si corresponde). Detener con Ctrl+C.

## Estructura

- `public/index.php`: punto de entrada y composición de dependencias.
- `public/estilos.css`: estilos de la interfaz.
- `src/Dominio/`: entidad Tarea y sus reglas.
- `src/Aplicacion/Puertos/Entrada/`: interfaz de casos de uso.
- `src/Aplicacion/Puertos/Salida/`: contrato de repositorio.
- `src/Aplicacion/ServicioTareas.php`: implementa los casos de uso y depende del puerto de salida.
- `src/Adaptadores/Entrada/`: adaptador web y vista.
- `src/Adaptadores/Salida/`: repositorio en memoria respaldado por sesión.

## Datos y validaciones

El almacenamiento es un arreglo en memoria respaldado por la sesión PHP para conservar las tareas entre peticiones. Los datos son independientes por navegador/sesión y por aplicación; no hay base de datos permanente ni sincronización entre usuarios. El nombre no puede estar vacío ni exceder 120 caracteres; se validan ID y acciones, se escapa HTML y se exige token CSRF en cambios.

## Demostración

1. Registrar «Contactar al cliente para su chequeo visual».
2. Registrar «Entregar lentes al cliente».
3. Completar y reabrir una tarea.
4. Editar una tarea y comprobar que el listado se actualiza.
5. Eliminar una tarea y confirmar el diálogo.
6. Intentar registrar un título vacío o con solo espacios: debe rechazarse.

## Git

El proyecto incluye historial local. Para publicar en un repositorio vacío de GitHub, ejecutar `git remote add origin URL_DEL_REPOSITORIO` y `git push -u origin main`. Reemplazar la URL por la real. No publicar datos de sesiones ni credenciales.
