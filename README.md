# Seguimiento de Prácticas • Unisimón (MVC + Bootstrap)

## Estructura
- MVC básico: `app/` (core, controllers, views)
- Punto de entrada: `public/index.php`
- Estilos: `public/assets/css/style.css` (verde institucional aprox)
- Logo: `public/assets/img/unisimon_logo.svg` (placeholder; reemplázalo por el oficial)

## Instalación (XAMPP)
1. Copia la carpeta a:
   C:\xampp\htdocs\unisimon-practicas-mvc\

2. Importa:
   - tools/01_schema_auth.sql

3. Configura la BD en:
   - app/config/config.php

4. Crea un usuario (hash):
   php tools/hash.php "ClaveSegura"
   Copia el hash e insértalo en la tabla `usuarios`.

5. Abre:
   http://localhost/unisimon-practicas-mvc/public/

## Login

## Módulo Administrador: Usuarios
- Ruta: `index.php?c=users&a=index`
- Solo rol `admin`
- CRUD: crear/editar/eliminar, activar/desactivar
- Cambio de contraseña desde edición (se guarda hasheada)

## Login
- Solo correo + contraseña
- El rol se detecta automáticamente desde `usuarios.rol`
- Dashboards: estudiante, tutor_academico, tutor_empresarial, lider_practicas, admin

## Seguridad
- `password_hash` / `password_verify`
- CSRF token en login
- Sesiones + rutas protegidas


## Administrador: CRUD de todas las tablas
- Menú **BD** (solo admin) o botón en Dashboard Admin
- Ruta: `index.php?c=admincrud&a=index&t=usuarios`
- CRUD genérico basado en el esquema (INFORMATION_SCHEMA)


## Registro de encuentros (Tutor Académico) y firma (Estudiante)
1) Ejecuta `tools/03_alter_encuentro_asistencia.sql`
2) Vincula usuarios a perfiles en `usuario_perfil` (tipo/cedula)
3) Tutor Académico: menú **Encuentros**
4) Estudiante: menú **Firmas**
