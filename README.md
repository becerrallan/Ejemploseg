# EjemploSeg — Laravel Auth & CRUD App

Materia: Lenguajes de Programación (Ingeniería en Ciencias de la Computación — UEES) | Periodo: 2026-2 | Estado: Completado

Aplicación web full-stack desarrollada con **PHP 8.3+**, **Laravel 13**, **Laravel Fortify** y **Tailwind CSS v4**, que implementa autenticación segura de usuarios, rutas protegidas mediante *middleware*, un panel de control con métricas en tiempo real y gestión relacional muchos-a-muchos (**Personas ↔ Intereses**) usando Eloquent ORM y vistas Blade.

> **Portafolio principal:** [https://becerrallan.github.io](https://becerrallan.github.io)

---

## Capturas / Demo

![Panel Principal — EjemploSeg](docs/screenshots/main.png)

![Registro de Persona y asignación de intereses](docs/screenshots/registro-persona.png)

---

## Funcionalidad

- [x] Inicialización del proyecto con Laravel 13, Fortify, Vite y Tailwind CSS v4 ([Commit `a1e38b7`](https://github.com/becerrallan/Ejemploseg/commit/a1e38b7c046ff619c4c9b826914e6c336614b3ac))
- [x] Migraciones relacionales (`users`, `personas`, `intereses`, tabla pivote `interes_persona`, 2FA y passkeys), modelos Eloquent con relación `belongsToMany` y controladores de recursos ([Commit `efd1381`](https://github.com/becerrallan/Ejemploseg/commit/efd1381fb8d630bf25184585f2cb1c64bb733e9e))
- [x] Vistas Blade con plantilla maestra (`plantilla.blade.php`), navegación, barra lateral, pantallas de autenticación (`login` / `register`) y formularios de creación de Personas e Intereses ([Commit `fe7890e`](https://github.com/becerrallan/Ejemploseg/commit/fe7890e817f4ef15a584218ba3683238a9342940))
- [x] Integración final del Panel Principal (`DashboardController`) con conteo de registros, módulo de listado de usuarios (`UserController`) y protección completa de rutas bajo `middleware(['auth'])` ([Commit `2d6f75b`](https://github.com/becerrallan/Ejemploseg/commit/2d6f75b5453eaecb03e4d2d7deaf9fc5b8470f44))

### Arquitectura MVC y Rutas Protegidas (`routes/web.php`)

| Ruta | Controlador | Descripción |
|---|---|---|
| `GET /` | Vista `welcome` | Página de bienvenida y acceso a inicio de sesión / registro. |
| `GET /dashboard` *(auth)* | `DashboardController@index` | Panel principal con métricas totales de Personas, Intereses y Usuarios. |
| `personas.*` *(auth)* | `PersonaController` | Registro de personas con validación de correo único y asignación múltiple de intereses (`attach`). |
| `intereses.*` *(auth)* | `InteresController` | Creación y validación de categorías de intereses con descripción opcional. |
| `GET /usuarios` *(auth)* | `UserController@index` | Vista administrativa con el listado de usuarios registrados en el sistema. |

---

## Tecnologías

`PHP 8.3+` | `Laravel 13` | `Laravel Fortify` | `Eloquent ORM` | `Blade` | `Tailwind CSS v4` | `Vite` | `SQLite / SQL`

---

## Ejecución

### Requisitos previos
- **PHP >= 8.3** y **Composer**
- **Node.js >= 20** y **npm**

### Pasos para ejecutar localmente
```bash
# 1. Clonar el repositorio
git clone https://github.com/becerrallan/Ejemploseg.git
cd Ejemploseg

# 2. Instalar dependencias, generar .env / APP_KEY, migrar BD y compilar assets
composer run setup

# 3. Iniciar servidor de desarrollo Laravel + Vite
php artisan serve
# En otra terminal (si necesitas recarga en vivo de Tailwind/Vite):
npm run dev
```

Abrir en el navegador: **http://127.0.0.1:8000** (crear cuenta en `/register` o iniciar sesión en `/login` para acceder a `/dashboard`).

### Ejecutar pruebas
```bash
composer test
```

---

## Métricas de Progreso

| Indicador | Valor |
|---|---|
| Commits totales | 6 |
| Issues/PRs fusionados | 0 / 1 (PR pendiente en `docs/capturas-modulos`) |
| Cobertura de pruebas | Suite base de PHPUnit / Artisan (`composer test`) y verificación manual de rutas protegidas |
| Última actualización | 2026-12-17 |

---

## Reflexión y Aprendizajes

- **Habilidades desarrolladas:** Construcción de aplicaciones web seguras siguiendo el patrón MVC en Laravel, diseño de migraciones y relaciones muchos-a-muchos en Eloquent ORM, protección de rutas con *middleware* de autenticación (`Laravel Fortify`) y maquetación modular con Blade y Tailwind CSS v4.
- **Qué funcionó bien:** La separación clara entre migraciones, modelos (`Persona`, `Interes`, `User`), controladores y layouts reutilizables de Blade permitió levantar rápidamente un panel coherente con métricas y formularios validados.
- **Qué se podría mejorar:** Completar los métodos `index`, `edit`, `update` y `destroy` de `PersonaController` e `InteresController`, corregir el nombre de tabla en `down()` de la migración `create_interes_table.php` (`interes` → `intereses`) y añadir pruebas de *Feature* para el flujo de autenticación y creación de registros.
- **Conceptos clave aplicados de la materia:** Arquitectura MVC, tipado y programación orientada a objetos en PHP moderno, mapeo objeto-relacional (ORM), validación de entradas del lado del servidor y control de acceso mediante *middleware*.
