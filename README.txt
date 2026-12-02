LEARNUP — Academia EducaPro
Instalación en Windows con XAMPP (PHP 8 + MySQL/MariaDB)
1. Extrae la carpeta LearnUp dentro de C:\xampp\htdocs\.
2. Inicia Apache y MySQL desde XAMPP.
3. Abre http://localhost/phpmyadmin y usa Importar para seleccionar database.sql (una sola vez).
4. Abre CMD y ejecuta: C:\xampp\php\php.exe C:\xampp\htdocs\LearnUp\seed.php
5. Abre http://localhost/LearnUp/ en el navegador.
Si MySQL tiene contraseña, modifica config.php. Abre la carpeta en VS Code para editar.

CUENTAS DE PRUEBA (datos ficticios)
Instructor: instructor1@educapro.test (también instructor2 a instructor5)
Estudiante: estudiante@educapro.test
Contraseña común: LearnUp2026!

DEMOSTRACIÓN
Instructor: Mis cursos > Nuevo curso > guardar > añadir módulo > añadir lección > publicar.
Estudiante: registrarse o iniciar sesión > catálogo > inscribirse > seleccionar lección > marcar completada. El progreso se guarda en MySQL.
Prueba de autorización: un instructor no puede acceder al ID de un curso ajeno; un estudiante no puede abrir un curso sin inscripción. La API valida esto en servidor.

ARCHIVOS
index.php, app.js, style.css: interfaz adaptable sin dependencias externas.
api.php: API HTTP JSON por acciones (GET para consultas, POST para cambios).
common.php: conexión PDO, autorización y cálculo de progreso.
database.sql: seis tablas relacionales; seed.php: datos de demostración.
Las imágenes y videos se agregan mediante URL HTTP(S); los videos abren en otra pestaña. Los contenidos iniciales son ejemplos, no cursos profesionales completos.
La API usa sesiones, tokens CSRF, consultas preparadas y password_hash. No es una auditoría de seguridad ni una instalación de producción. Antes de publicar, cambiar credenciales de prueba, configurar HTTPS y restringir archivos de configuración/SQL.
