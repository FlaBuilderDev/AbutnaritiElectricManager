# Abutnariti Electric Manager

Gestor de clientes, presupuestos y trabajos para pequeñas empresas de instalaciones eléctricas.

---

## Descripción del proyecto

**Abutnariti Electric Manager** es una aplicación web desarrollada como proyecto final del ciclo formativo de Desarrollo de Aplicaciones Web (DAW).

El objetivo es digitalizar y centralizar la gestión diaria de una pequeña empresa de instalaciones eléctricas, sustituyendo el papel, las hojas de cálculo y la mensajería informal por una única herramienta que controla:

- Clientes
- Presupuestos y sus líneas
- Generación de presupuestos en PDF
- Trabajos (obras)
- Catálogo de productos y materiales

## Objetivos

- Centralizar la información en una única aplicación web
- Facilitar la creación y el seguimiento de presupuestos
- Asociar los presupuestos aceptados a trabajos reales
- Aplicar una arquitectura clara y mantenible (MVC)
- Utilizar tecnologías reales del ecosistema Laravel

## Tecnologías utilizadas

| Capa | Tecnología |
|---|---|
| Backend | Laravel 12 (PHP 8.2+) |
| Frontend | Blade + Tailwind CSS |
| Base de datos | MySQL / MariaDB |
| Autenticación | Laravel Jetstream (incluye doble factor) |
| API tokens | Laravel Sanctum |
| Generación de PDF | barryvdh/laravel-dompdf |
| Dependencias | Composer y NPM |
| Compilación de assets | Vite |

## Arquitectura

El proyecto sigue el patrón **Modelo–Vista–Controlador**:

- **Modelo:** entidades del dominio y lógica de datos (Eloquent).
- **Vista:** interfaces construidas con Blade y Tailwind CSS.
- **Controlador:** coordinación entre vistas y modelos, validación de entrada.

El modelo de datos cubre el flujo completo del negocio: cliente → presupuesto → líneas de presupuesto → trabajo → partes de horas → incidencias, además de productos y roles de usuario.

## Funcionalidades implementadas

### Gestión de clientes
- Alta, edición y baja de clientes (borrado lógico)
- Datos de contacto, dirección y NIF/CIF con validación de duplicados

### Gestión de productos
- Catálogo de materiales con precio, unidad y stock
- Reutilización de productos en las líneas de presupuesto

### Gestión de presupuestos
- Creación de presupuestos asociados a un cliente
- Líneas de presupuesto con cantidad, unidad y precio
- Cálculo automático del total
- Estados: borrador, enviado, aceptado y rechazado
- **Descarga del presupuesto en PDF**

### Gestión de trabajos (obras)
- Creación de trabajos, opcionalmente a partir de un presupuesto
- Control de estado, fechas de inicio y fin, horas y notas
- Asignación de técnicos al trabajo

### Seguridad y acceso
- Autenticación de usuarios con Laravel Jetstream
- Doble factor de autenticación disponible
- Rutas internas protegidas por middleware
- Importes almacenados como `decimal`, no como coma flotante

## Requisitos del sistema

- PHP 8.2 o superior
- Composer
- MySQL o MariaDB
- Node.js 18 o superior y NPM

## Instalación y puesta en marcha

**1. Clonar el repositorio**

```bash
git clone https://github.com/FlaBuilderDev/AbutnaritiElectricManager.git
cd AbutnaritiElectricManager
```

**2. Copiar el archivo de entorno**

```bash
cp .env.example .env
```

**3. Configurar la base de datos en `.env`**

```env
DB_DATABASE=abutnariti_manager
DB_USERNAME=root
DB_PASSWORD=tu_password
```

**4. Instalar dependencias**

```bash
composer install
npm install
```

**5. Generar la clave de la aplicación**

```bash
php artisan key:generate
```

**6. Ejecutar las migraciones**

```bash
php artisan migrate:fresh
```

**7. Compilar los estilos**

```bash
npm run dev      # entorno de desarrollo
npm run build    # entorno de producción
```

**8. Iniciar el servidor**

```bash
php artisan serve
```

La aplicación queda disponible en `http://127.0.0.1:8000`.

## Estructura del modelo de datos

| Tabla | Contenido |
|---|---|
| `clients` | Clientes de la empresa |
| `products` | Catálogo de materiales |
| `quotes` / `quote_items` | Presupuestos y sus líneas |
| `works` / `work_user` | Trabajos y técnicos asignados |
| `work_logs` | Partes de horas por trabajo |
| `incidents` | Incidencias asociadas a un trabajo |
| `orders` | Pedidos derivados de un presupuesto |
| `users` / `roles` | Usuarios y roles del sistema |

## Líneas futuras

- Ciclo de facturación completo
- Interfaz para pedidos, partes de horas e incidencias, cuyo modelo de datos ya está definido
- Gestión efectiva de roles y permisos
- Agenda y planificación de trabajos
- Informes y estadísticas ampliados
- Adjuntos y documentación técnica por trabajo
- Versión móvil

## Autor

**Flavius Abutnariti**
Proyecto final del ciclo de Desarrollo de Aplicaciones Web — ILERNA Online
