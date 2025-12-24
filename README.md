# Sistema VentasFix - Backoffice

Sistema de gestión de carrito de compras desarrollado con Laravel para la empresa VentasFix.

## Características

### Módulos Implementados

1. **Usuarios**
   - CRUD completo
   - Campos: RUT, nombre, apellido, email (@ventasfix.cl), password
   - Contraseñas cifradas en base de datos

2. **Productos**
   - CRUD completo
   - Campos: SKU, nombre, descripción corta, descripción larga, imagen, precio neto, precio de venta (con IVA 19%), stock actual, stock mínimo, stock bajo, stock alto
   - Manejo de imágenes de productos

3. **Clientes** (Empresas)
   - CRUD completo
   - Campos: RUT empresa, rubro, razón social, teléfono, dirección, nombre contacto, email contacto

4. **Dashboard**
   - Información estadística del sistema
   - Contador de usuarios
   - Contador de productos
   - Contador de clientes

### Funcionalidades Técnicas

- Sistema de autenticación con login
- Validación de datos en todos los formularios
- Interfaz web (Backoffice) con Bootstrap 5
- API REST con autenticación Laravel Sanctum
- Rutas protegidas con middleware de autenticación
- Diseño responsive

## Requisitos del Sistema

- PHP 8.1 o superior
- Composer
- MySQL 5.7 o superior / PostgreSQL
- Node.js y NPM (opcional, para compilar assets)

## Instalación

1. **Copiar el archivo de configuración**
```bash
cp .env.example .env
```

2. **Configurar la base de datos en el archivo .env**
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ventasfix_db
DB_USERNAME=root
DB_PASSWORD=
```

3. **Instalar dependencias**
```bash
composer install
```

4. **Generar la clave de la aplicación**
```bash
php artisan key:generate
```

5. **Ejecutar las migraciones**
```bash
php artisan migrate
```

6. **Ejecutar los seeders (crea usuario administrador por defecto)**
```bash
php artisan db:seed
```

7. **Crear el enlace simbólico para el almacenamiento**
```bash
php artisan storage:link
```

8. **Iniciar el servidor de desarrollo**
```bash
php artisan serve
```

## Credenciales por Defecto

- **Email:** admin@ventasfix.cl
- **Password:** password123

**IMPORTANTE:** Cambiar estas credenciales después del primer inicio de sesión.

## Uso del Sistema

### Acceso Web (Backoffice)

Acceder a: `http://localhost:8000`

El sistema redirigirá automáticamente al login. Una vez autenticado, se puede acceder a:
- Dashboard: `/dashboard`
- Usuarios: `/usuarios`
- Productos: `/productos`
- Clientes: `/clientes`

### Uso de la API

Todas las rutas de la API están protegidas con Laravel Sanctum y requieren autenticación.

**Base URL:** `http://localhost:8000/api`

#### Usuarios
- `GET /api/usuarios` - Listar todos los usuarios
- `GET /api/usuarios/{id}` - Obtener un usuario por ID
- `POST /api/usuarios` - Crear un nuevo usuario
- `PUT /api/usuarios/{id}` - Actualizar un usuario
- `DELETE /api/usuarios/{id}` - Eliminar un usuario

#### Productos
- `GET /api/productos` - Listar todos los productos
- `GET /api/productos/{id}` - Obtener un producto por ID
- `POST /api/productos` - Crear un nuevo producto
- `PUT /api/productos/{id}` - Actualizar un producto
- `DELETE /api/productos/{id}` - Eliminar un producto

#### Clientes
- `GET /api/clientes` - Listar todos los clientes
- `GET /api/clientes/{id}` - Obtener un cliente por ID
- `POST /api/clientes` - Crear un nuevo cliente
- `PUT /api/clientes/{id}` - Actualizar un cliente
- `DELETE /api/clientes/{id}` - Eliminar un cliente

## Estructura del Proyecto

```
exa-dsw-jeanGuitard/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Api/
│   │       │   ├── UserApiController.php
│   │       │   ├── ProductoApiController.php
│   │       │   └── ClienteApiController.php
│   │       ├── Auth/
│   │       │   └── LoginController.php
│   │       ├── UserController.php
│   │       ├── ProductoController.php
│   │       ├── ClienteController.php
│   │       └── DashboardController.php
│   └── Models/
│       ├── User.php
│       ├── Producto.php
│       └── Cliente.php
├── database/
│   ├── migrations/
│   │   ├── 2025_12_24_000001_create_users_table.php
│   │   ├── 2025_12_24_000002_create_productos_table.php
│   │   └── 2025_12_24_000003_create_clientes_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── auth/
│       │   └── login.blade.php
│       ├── usuarios/
│       ├── productos/
│       ├── clientes/
│       └── dashboard.blade.php
└── routes/
    ├── web.php
    └── api.php
```

## Notas Importantes

1. Todas las validaciones están implementadas para evitar datos vacíos
2. Las contraseñas se almacenan cifradas en la base de datos
3. Los emails de usuario deben terminar en @ventasfix.cl
4. El precio de venta incluye el IVA del 19%
5. Las imágenes de productos se almacenan en `storage/app/public/productos`
6. La API requiere autenticación mediante Laravel Sanctum

## Desarrollo

Este sistema fue desarrollado siguiendo la estructura de Laravel y las mejores prácticas de desarrollo web.

---

Desarrollado para VentasFix - Sistema de Gestión de Ventas Online
