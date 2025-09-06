# Cargo Panel

Panel de administración desarrollado con Laravel y Filament PHP.

## Características

- **Laravel 12.26.4** - Framework PHP
- **Filament v4.0.5** - Panel de administración
- **Filament Shield** - Sistema de roles y permisos
- **MySQL** - Base de datos
- **Idioma**: Español
- **Color primario**: #059669 (Verde esmeralda)

## Instalación

1. Clonar el repositorio:
```bash
git clone <repository-url>
cd cargo-panel
```

2. Instalar dependencias:
```bash
composer install
npm install
```

3. Configurar variables de entorno:
```bash
cp .env.example .env
php artisan key:generate
```

4. Configurar base de datos en `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=system
DB_USERNAME=wordpress
DB_PASSWORD=Randy1995
```

5. Ejecutar migraciones:
```bash
php artisan migrate
```

6. Compilar assets:
```bash
npm run build
```

7. Iniciar servidor:
```bash
php artisan serve
```

## Acceso al Panel

- **URL**: http://localhost:8000/
- **Email**: admin@cargopanel.com
- **Password**: admin123

## Estructura del Proyecto

```
app/
├── Filament/
│   └── Resources/
│       └── Users/
│           ├── UserResource.php
│           ├── Pages/
│           ├── Schemas/
│           └── Tables/
├── Models/
└── Providers/
    └── Filament/
        └── AdminPanelProvider.php
```

## Tecnologías Utilizadas

- Laravel 12.26.4
- Filament PHP v4.0.5
- Filament Shield
- MySQL
- Tailwind CSS
- Alpine.js
- Livewire

## Desarrollo

Para desarrollo local:

```bash
# Modo desarrollo
npm run dev

# Compilar para producción
npm run build

# Limpiar caché
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

## Licencia

Este proyecto es privado y confidencial.