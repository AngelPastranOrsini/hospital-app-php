Proyecto Final - Gestión de Entidades (CIP)
==========================================
Autor: <Tu nombre>
Fecha: 2025

Resumen:
Aplicación PHP que gestiona Pacientes (modelo, DAO, UI, tests). 
Incluye:
- db/ : conexión PDO y excepciones
- class/ : modelos y DAOs
- public/ : páginas para interactuar (alta/listado)
- tests/ : scripts de prueba
- basededatos.sql : script para crear BD y tablas

Instalación:
1. Crear la BD:
   mysql -u root -p < basededatos.sql
2. Editar db/config.db.php si necesitas cambiar credenciales.
3. Configurar DocumentRoot de tu servidor a la carpeta public/ (opcional).
4. Ejecutar tests:
   php tests/test.paciente.php

Notas técnicas:
- PDO con sentencias preparadas para seguridad.
- Validaciones en setters (DNI, email, formato fecha).
- Excepciones específicas en class/class.DataExceptions.php.
- Logs en log/db.log

Recomendaciones:
- Ejecutar tests en entorno de desarrollo primero.
- Proteger public/ con autenticación en produccion.
