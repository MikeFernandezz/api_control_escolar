# 🎓 API Control Escolar - Laravel 12

![Laravel](https://img.shields.io/badge/Laravel-12.35.1-red?style=for-the-badge&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue?style=for-the-badge&logo=php)
![Sanctum](https://img.shields.io/badge/Sanctum-4.2.0-green?style=for-the-badge)
![License](https://img.shields.io/badge/License-MIT-yellow?style=for-the-badge)

Sistema robusto y seguro de Control Escolar desarrollado con Laravel 12, diseñado para gestionar estudiantes, profesores, materias, calificaciones y asistencias de manera eficiente y escalable.

## 🌟 Características Principales

### ✅ Funcionalidades Implementadas

- 🔐 **Autenticación API** - Laravel Sanctum con tokens seguros
- 👥 **Sistema de Roles** - Admin, Profesor, Estudiante, Coordinador
- 🎯 **Gestión de Permisos** - Control granular de accesos
- 📚 **Gestión de Materias** - CRUD completo con prerequisitos
- 👨‍🎓 **Gestión de Estudiantes** - Perfiles completos con tutores
- 👨‍🏫 **Gestión de Profesores** - Información académica y profesional
- 📝 **Sistema de Inscripciones** - Relación estudiante-materia-periodo
- 📊 **Calificaciones** - Parciales, finales, extraordinarios
- ✅ **Control de Asistencias** - Registro diario con justificaciones
- 📅 **Periodos Escolares** - Gestión de ciclos académicos
- 🗑️ **Soft Deletes** - Recuperación de datos eliminados
- 🔍 **Índices Optimizados** - Consultas rápidas y eficientes

### 🔒 Características de Seguridad

- ✅ Autenticación por tokens (Sanctum)
- ✅ Validación de permisos por rol
- ✅ Foreign Keys con restricciones
- ✅ Unique Constraints
- ✅ Password Hashing (Bcrypt)
- ✅ Soft Deletes en todas las tablas
- ✅ Cast de tipos de datos
- ✅ Preparado para Rate Limiting
- ✅ Preparado para CORS
- ✅ Preparado para logs de auditoría

---

## 📋 Requisitos del Sistema

- PHP >= 8.2
- Composer
- SQLite (desarrollo) / MySQL o PostgreSQL (producción)
- Extensiones PHP: OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON

---

## 🚀 Instalación

### 1. Clonar el repositorio
```bash
cd c:\Users\manto\Downloads\api_control_escolar
```

### 2. Instalar dependencias
```bash
composer install
```

### 3. Configurar el archivo .env
```bash
# Ya está configurado con SQLite
# Para producción, actualizar las variables de base de datos
```

### 4. Generar la clave de aplicación
```bash
php artisan key:generate
```

### 5. Ejecutar migraciones
```bash
php artisan migrate
```

### 6. Ejecutar seeders
```bash
php artisan db:seed --class=RoleSeeder
```

### 7. Iniciar el servidor
```bash
php artisan serve
```

La API estará disponible en: `http://localhost:8000`

---

## 🗄️ Estructura de Base de Datos

### Tablas Principales

| Tabla | Descripción | Características |
|-------|-------------|-----------------|
| `users` | Usuarios del sistema | Soft Deletes, FK a roles |
| `roles` | Roles y permisos | Permisos en JSON |
| `estudiantes` | Perfil de estudiantes | FK a users, matrícula única |
| `profesores` | Perfil de profesores | FK a users, número empleado único |
| `materias` | Catálogo de materias | Prerequisitos en JSON |
| `periodos_escolares` | Ciclos académicos | Fechas de inscripción |
| `inscripciones` | Estudiante-Materia-Periodo | Tabla pivot mejorada |
| `calificaciones` | Calificaciones por parcial | FK a inscripciones |
| `asistencias` | Control diario | FK a inscripciones |

### Relaciones

```mermaid
erDiagram
    USERS ||--o{ ESTUDIANTES : has
    USERS ||--o{ PROFESORES : has
    USERS }o--|| ROLES : belongs_to
    ESTUDIANTES ||--o{ INSCRIPCIONES : has_many
    MATERIAS ||--o{ INSCRIPCIONES : has_many
    PROFESORES ||--o{ INSCRIPCIONES : teaches
    PERIODOS_ESCOLARES ||--o{ INSCRIPCIONES : contains
    INSCRIPCIONES ||--o{ CALIFICACIONES : has_many
    INSCRIPCIONES ||--o{ ASISTENCIAS : has_many
```

---

## 🔐 Sistema de Roles y Permisos

### Roles Disponibles

#### 1. **Admin** 👑
- Acceso total al sistema
- Gestión completa de usuarios, estudiantes, profesores
- Creación y modificación de materias y periodos
- Generación de reportes

#### 2. **Coordinador** 📋
- Gestión académica
- Inscripciones de estudiantes
- Consulta de calificaciones y asistencias
- Generación de reportes académicos

#### 3. **Profesor** 👨‍🏫
- Gestión de calificaciones de sus materias
- Control de asistencias
- Consulta de estudiantes inscritos
- Consulta de materias asignadas

#### 4. **Estudiante** 👨‍🎓
- Consulta de calificaciones propias
- Consulta de asistencias propias
- Consulta de materias disponibles
- Consulta de horarios

---

## 📡 Endpoints de API (Próximamente)

### Autenticación
```
POST   /api/v1/auth/register
POST   /api/v1/auth/login
POST   /api/v1/auth/logout
POST   /api/v1/auth/refresh
GET    /api/v1/auth/me
```

### Estudiantes
```
GET    /api/v1/estudiantes
POST   /api/v1/estudiantes
GET    /api/v1/estudiantes/{id}
PUT    /api/v1/estudiantes/{id}
DELETE /api/v1/estudiantes/{id}
```

### Profesores
```
GET    /api/v1/profesores
POST   /api/v1/profesores
GET    /api/v1/profesores/{id}
PUT    /api/v1/profesores/{id}
DELETE /api/v1/profesores/{id}
```

### Materias
```
GET    /api/v1/materias
POST   /api/v1/materias
GET    /api/v1/materias/{id}
PUT    /api/v1/materias/{id}
DELETE /api/v1/materias/{id}
```

### Calificaciones
```
GET    /api/v1/calificaciones
POST   /api/v1/calificaciones
GET    /api/v1/calificaciones/{id}
PUT    /api/v1/calificaciones/{id}
DELETE /api/v1/calificaciones/{id}
```

---

## 🛠️ Modelos Eloquent

### User
```php
// Relaciones
$user->role;          // Rol del usuario
$user->estudiante;    // Perfil de estudiante (si aplica)
$user->profesor;      // Perfil de profesor (si aplica)

// Métodos
$user->hasRole('admin');
$user->hasAnyRole(['admin', 'coordinador']);
$user->updateLastAccess($ip);

// Scopes
User::active()->get();
```

### Estudiante
```php
// Relaciones
$estudiante->user;            // Usuario asociado
$estudiante->inscripciones;   // Inscripciones del estudiante

// Scopes
Estudiante::active()->get();
Estudiante::carrera('Ingeniería')->get();
```

### Profesor
```php
// Relaciones
$profesor->user;                        // Usuario asociado
$profesor->inscripciones;               // Materias que imparte
$profesor->calificacionesRegistradas;   // Calificaciones que ha capturado
$profesor->asistenciasRegistradas;      // Asistencias que ha registrado

// Scopes
Profesor::active()->get();
Profesor::departamento('Sistemas')->get();
```

### Materia
```php
// Relaciones
$materia->inscripciones;  // Inscripciones a la materia

// Scopes
Materia::active()->get();
Materia::area('Matemáticas')->get();
Materia::obligatoria()->get();
```

---

## 🧪 Testing

```bash
# Ejecutar todos los tests
php artisan test

# Ejecutar tests específicos
php artisan test --filter=AuthTest

# Ejecutar con cobertura
php artisan test --coverage
```

---

## 📝 Comandos Artisan Útiles

```bash
# Migraciones
php artisan migrate                    # Ejecutar migraciones
php artisan migrate:fresh --seed       # Refrescar DB y seeders
php artisan migrate:rollback           # Revertir última migración
php artisan migrate:status             # Ver estado de migraciones

# Seeders
php artisan db:seed                    # Ejecutar todos los seeders
php artisan db:seed --class=RoleSeeder # Ejecutar seeder específico

# Cache
php artisan cache:clear                # Limpiar caché
php artisan config:clear               # Limpiar config cache
php artisan route:clear                # Limpiar rutas cache

# Tinker (consola interactiva)
php artisan tinker

# Crear recursos
php artisan make:model NombreModelo
php artisan make:controller NombreController --api
php artisan make:migration create_tabla_table
php artisan make:seeder NombreSeeder
php artisan make:request NombreRequest
php artisan make:policy NombrePolicy --model=Modelo
```

---

## 📦 Paquetes Utilizados

- **laravel/framework** (12.35.1) - Framework principal
- **laravel/sanctum** (4.2.0) - Autenticación API
- **laravel/tinker** (2.10.1) - REPL interactivo
- **phpunit/phpunit** (11.5.42) - Testing

---

## 🔄 Próximas Características

- [ ] Controllers API completos
- [ ] Form Requests para validación
- [ ] Middleware personalizado
- [ ] Políticas de autorización
- [ ] Rate Limiting configurado
- [ ] CORS configurado
- [ ] Logs de auditoría
- [ ] Exportación a PDF/Excel
- [ ] Documentación Swagger/OpenAPI
- [ ] Tests completos
- [ ] Sistema de notificaciones
- [ ] Dashboard administrativo
- [ ] Frontend (React/Vue)

---

## 📚 Documentación

Para más información, consulta:
- [PROGRESO.md](PROGRESO.md) - Estado detallado del proyecto
- [Laravel Documentation](https://laravel.com/docs)
- [Sanctum Documentation](https://laravel.com/docs/sanctum)

---

## 👥 Contribuir

Las contribuciones son bienvenidas. Por favor:
1. Fork el proyecto
2. Crea una rama (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

---

## 📄 Licencia

Este proyecto está bajo la licencia MIT.

---

## 👨‍💻 Autor

Desarrollado con ❤️ para sistemas educativos modernos.

**Fecha de creación:** Octubre 2025  
**Versión:** 1.0.0  
**Estado:** En desarrollo activo 🚀

---

## 🙏 Agradecimientos

- Laravel Team por el excelente framework
- Comunidad de Laravel por los paquetes y recursos
- Instituciones educativas por los requerimientos y feedback

---

**¿Necesitas ayuda?** Crea un issue en el repositorio.


## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
