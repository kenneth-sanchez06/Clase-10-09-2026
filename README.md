# Práctica Inicial de Web Estática y Conexión PHP + MySQL (`crud_app`) - Clase-10-09-2026

Repositorio introductorio que reúne una primera práctica de estructura HTML y estilos CSS junto con el script de definición de base de datos (`crud_app`) y conexión inicial en PHP mediante `mysqli` y manejo de excepciones.

## Tecnologías
- HTML5
- CSS3
- PHP 
- MySQL

## Estructura del proyecto
```text
├── primero.html: Documento HTML básico con encabezado <h1>, párrafo <p>, lista no ordenada (<ul>) y enlace hacia la hoja de estilos style.css.
├── style.css: Regla CSS que aplica fondo azul (rgb(0, 149, 255)), texto blanco y relleno de 10px a los encabezados <h1>.
├── db.sql: Script SQL que crea la base de datos crud_app, la selecciona y define la tabla users con id (INT AUTO_INCREMENT PRIMARY KEY), name (VARCHAR(150) NOT NULL), email (VARCHAR(150) NOT NULL UNIQUE) y telefono (VARCHAR(15) NOT NULL).
├── conexion.php: Configura los parámetros de conexión (localhost, root, contraseña y base de datos crud_app), instancia new mysqli(...) dentro de un bloque try / catch capturando mysqli_sql_exception e imprime un mensaje de confirmación o detiene la ejecución mostrando el error.
└── README.md
```

## Ejecución
- Clona o descarga los archivos en tu entorno local.
- Ejecuta db.sql en MySQL para crear la base de datos crud_app y la tabla users.
- Revisa y ajusta las credenciales del script PHP ($host, $user, $password, $dbName) según tu servidor local y ábrelo desde el navegador para comprobar la conexión.
- Abre index.html directamente en un navegador para visualizar la estructura HTML básica.

## Autor
Angel Kenneth Sánchez Sandoval
