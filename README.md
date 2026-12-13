# PracticeFlow

![PHP](https://img.shields.io/badge/PHP-8.4%2B-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![Tests](https://img.shields.io/badge/PHPUnit-72%20passed-16A34A)
![Version](https://img.shields.io/badge/version-v2.0-111827)

Sistema web de gestión de prácticas profesionales desarrollado en **Laravel 13**, migrado desde el proyecto original en PHP puro. Cubre el ciclo completo de una práctica profesional, desde la solicitud inicial y seguimiento por bitácoras hasta la evaluación de la empresa y calificación final.

---

## Capturas de pantalla

### Inicio de sesión
![Inicio de sesión](docs/screenshots/login.png)

### Panel de Administración
![Panel de Administración](docs/screenshots/admin-panel.png)

### Panel del Alumno (bitácora diaria y resumen)
![Panel del Alumno](docs/screenshots/student-dashboard.png)

### Panel del Tutor y gestión de alumnos
![Panel del Tutor](docs/screenshots/tutor-dashboard.png)
![Alumnos del Tutor](docs/screenshots/tutor-students.png)

### Panel del Jefe de Carrera
![Panel del Jefe de Carrera](docs/screenshots/career-head.png)

---

## Flujo de la práctica

```mermaid
flowchart LR
    A[Alumno envía solicitud] --> B{Jefe de carrera}
    B -- Rechaza --> C[Solicitud rechazada]
    B -- Aprueba + asigna tutor --> D[Práctica en curso + Carta]
    D --> E[Bitácoras diarias y consultas]
    E --> F[Evaluación externa de empresa]
    F --> G[Entrega de informe final]
    G --> H{Revisión Tutor y Jefe}
    H -- Requiere cambios --> I[Pendiente de correcciones]
    I --> G
    H -- Aprueba --> J[Aprobada]
    H -- Reprueba --> K[Reprobada]
```

## Roles y funcionalidades

| Rol | Qué puede hacer |
|---|---|
| **Administrador** | Panel general con KPIs por estado, CRUD de usuarios y centros de práctica, configuración de carreras, tipos de práctica, horas, plazos y carga masiva de alumnos por CSV |
| **Jefe de carrera** | Resolver solicitudes de práctica, asignar tutores y evaluar informes finales de sus carreras |
| **Tutor** | Vincular/desvincular alumnos, revisar bitácoras semanales, responder consultas y emitir recomendación sobre informes |
| **Alumno** | Solicitar práctica, registrar bitácoras diarias con adjuntos, enviar consultas al tutor, descargar reglamento/formato y entregar informe final |
| **Empresa (externo)** | Evaluar el desempeño del practicante mediante enlace único sin necesidad de crear cuenta |

---

## Arquitectura y seguridad (v2.0)

- **Separación por módulos:** rutas, controladores, `FormRequest` y `Actions` organizados por rol (`Admin`, `Student`, `Supervisor`, `CareerHead` y `Practice`).
- **Control de acceso estricto:** middleware por rol (`EnsureUserHasRole`) y Policies (`FinalReportPolicy`, `LogbookPolicy`, `InquiryPolicy`) para evitar accesos a datos de otros usuarios (IDOR).
- **Archivos privados:** reglamentos, adjuntos de bitácoras e informes PDF se guardan en `storage/app/private` y se descargan únicamente mediante rutas autenticadas y autorizadas.
- **Protecciones activas:** consultas Eloquent parametrizadas, contraseñas hasheadas, protección CSRF en formularios/borrados (`DELETE`) y límite de intentos en el login.
- **Alertas programadas:** comando `practice:notify-unanswered-logbooks` para avisar a tutores (≥7 días) y escalar a jefes de carrera (≥14 días) por bitácoras sin respuesta.

---

## Probar la demo local

Requisitos: **PHP 8.4.1 o superior** (con SQLite) y [Composer](https://getcomposer.org). No requiere MySQL ni Node.

```sh
git clone git@github.com:bryanrodrguez/PracticeUnab.git
cd PracticeUnab
composer install
cp .env.example .env
php artisan key:generate
./demo.sh
```

Abre <http://127.0.0.1:8010>. En Windows, ejecuta `demo.sh` desde Git Bash o WSL.

- `./demo.sh --reset` reinicia la base de datos de la demo.
- `PORT=9000 ./demo.sh` levanta el servidor en otro puerto.

### Usuarios de prueba

Contraseña para todos: `demo1234`

| Correo | Rol / Escenario |
|---|---|
| `admin@demo.test` | Administrador |
| `jefe@demo.test` | Jefe de carrera |
| `tutor@demo.test` | Tutor |
| `nuevo@demo.test` | Alumno sin práctica (puede enviar solicitud) |
| `solicitud@demo.test` | Alumno con solicitud pendiente |
| `curso@demo.test` | Alumna con práctica en curso y consultas |
| `revision@demo.test` | Alumno con informe en revisión |
| `correccion@demo.test` | Alumna con correcciones pendientes |
| `aprobado@demo.test` | Alumno con práctica aprobada |

Los correos de prueba se registran en `storage/logs`.

---

## Desarrollo y pruebas

```sh
php artisan test          # Suite completa (72 tests / 349 assertions)
vendor/bin/pint --test    # Verificación de estilo de código
```

- Las transiciones de estado de una práctica están centralizadas en `app/Actions/Practice/PracticeWorkflow.php`.
- Para ejecutar los recordatorios automáticos de bitácoras, programa `php artisan schedule:run` cada minuto en cron.

### Migración desde la versión PHP original

Si tienes la base MySQL del sistema antiguo (disponible en el historial inicial del repositorio):

```sh
php artisan legacy:import --database=usuarios --legacy-path=/ruta/al/proyecto/antiguo
```

Con `--fresh` se limpian antes las tablas de destino (pide confirmación).

---

## Próximas mejoras

- Recuperación de contraseña por correo.
- Exportación de bitácoras y reportes a PDF / Excel.
- Evitar repetición diaria de alertas ya enviadas por una misma bitácora.
- Expiración configurable para el enlace de evaluación de empresa.
- Pipeline CI en GitHub Actions + entorno Docker.

## Colaboradores

- **[@bryanrodrguez](https://github.com/bryanrodrguez)**
- **[@conettoovando](https://github.com/conettoovando)**

## Licencia

Distribuido bajo licencia [MIT](LICENSE). Todos los datos de prueba y documentos incluidos son genéricos y ficticios para fines de demostración y portafolio.
