# Guía de Instalación y Configuración - VentasFix

## Pasos Detallados de Instalación

### 1. Requisitos Previos

Verificar que tienes instalado:
- PHP >= 8.1 con las siguientes extensiones:
  - OpenSSL
  - PDO
  - Mbstring
  - Tokenizer
  - XML
  - Ctype
  - JSON
  - BCMath
  - Fileinfo
- Composer
- MySQL o MariaDB
- (Opcional) Node.js y NPM

### 2. Configuración de la Base de Datos

1. Crear una base de datos en MySQL:
```sql
CREATE DATABASE ventasfix_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Crear un usuario (opcional):
```sql
CREATE USER 'ventasfix_user'@'localhost' IDENTIFIED BY 'tu_contraseña';
GRANT ALL PRIVILEGES ON ventasfix_db.* TO 'ventasfix_user'@'localhost';
FLUSH PRIVILEGES;
```

### 3. Configuración del Proyecto

1. **Navegar a la carpeta del proyecto:**
```bash
cd exa-dsw-jeanGuitard
```

2. **Copiar el archivo de configuración:**
```bash
copy .env.example .env
```

3. **Editar el archivo .env y configurar:**
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ventasfix_db
DB_USERNAME=root
DB_PASSWORD=tu_contraseña
```

4. **Instalar dependencias de Composer:**
```bash
composer install
```

5. **Generar la clave de aplicación:**
```bash
php artisan key:generate
```

6. **Ejecutar las migraciones:**
```bash
php artisan migrate
```

7. **Ejecutar los seeders (crear usuario administrador):**
```bash
php artisan db:seed
```

8. **Crear el enlace simbólico para el almacenamiento:**
```bash
php artisan storage:link
```

9. **Iniciar el servidor:**
```bash
php artisan serve
```

### 4. Acceso al Sistema

- **URL:** http://localhost:8000
- **Email:** admin@ventasfix.cl
- **Password:** password123

**IMPORTANTE:** Cambiar la contraseña después del primer acceso.

## Estructura de las Tablas

### Tabla: users
- id (PK)
- rut (unique)
- nombre
- apellido
- email (unique)
- password (hashed)
- remember_token
- created_at
- updated_at

### Tabla: productos
- id (PK)
- sku (unique)
- nombre
- descripcion_corta
- descripcion_larga
- imagen
- precio_neto
- precio_venta (precio con IVA 19%)
- stock_actual
- stock_minimo
- stock_bajo
- stock_alto
- created_at
- updated_at

### Tabla: clientes
- id (PK)
- rut_empresa (unique)
- rubro
- razon_social
- telefono
- direccion
- nombre_contacto
- email_contacto
- created_at
- updated_at

## Funcionalidades Implementadas

### Sistema Web (Backoffice)
✅ Login de acceso con autenticación
✅ Dashboard con estadísticas
✅ CRUD completo de Usuarios
✅ CRUD completo de Productos (con imágenes)
✅ CRUD completo de Clientes
✅ Validación de formularios
✅ Mensajes de éxito/error
✅ Interfaz responsive con Bootstrap 5

### API REST
✅ Autenticación con Laravel Sanctum
✅ Endpoints para Usuarios (CRUD)
✅ Endpoints para Productos (CRUD)
✅ Endpoints para Clientes (CRUD)
✅ Validación de datos
✅ Respuestas JSON estandarizadas

## Validaciones Implementadas

### Usuarios
- RUT: requerido, único
- Nombre: requerido
- Apellido: requerido
- Email: requerido, email válido, único, debe terminar en @ventasfix.cl
- Password: requerido, mínimo 8 caracteres (cifrado en BD)

### Productos
- SKU: requerido, único
- Nombre: requerido
- Descripción Corta: requerida
- Descripción Larga: requerida
- Imagen: opcional, formato imagen válido
- Precio Neto: requerido, numérico, mayor a 0
- Precio Venta: requerido, numérico, mayor a 0
- Stock Actual: requerido, entero, mayor o igual a 0
- Stock Mínimo: requerido, entero, mayor o igual a 0
- Stock Bajo: requerido, entero, mayor o igual a 0
- Stock Alto: requerido, entero, mayor o igual a 0

### Clientes
- RUT Empresa: requerido, único
- Rubro: requerido
- Razón Social: requerida
- Teléfono: requerido
- Dirección: requerida
- Nombre Contacto: requerido
- Email Contacto: requerido, email válido

## Uso de la API

### Autenticación

Para usar la API, necesitas autenticarte primero. Laravel Sanctum proporciona tokens de autenticación.

### Ejemplos de Uso con cURL

#### Listar Usuarios
```bash
curl -X GET http://localhost:8000/api/usuarios \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

#### Crear Usuario
```bash
curl -X POST http://localhost:8000/api/usuarios \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "rut": "12345678-9",
    "nombre": "Juan",
    "apellido": "Pérez",
    "email": "juan.perez@ventasfix.cl",
    "password": "password123"
  }'
```

#### Listar Productos
```bash
curl -X GET http://localhost:8000/api/productos \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

#### Crear Producto
```bash
curl -X POST http://localhost:8000/api/productos \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json" \
  -F "sku=PROD-001" \
  -F "nombre=Producto Demo" \
  -F "descripcion_corta=Descripción corta del producto" \
  -F "descripcion_larga=Descripción detallada del producto" \
  -F "precio_neto=10000" \
  -F "precio_venta=11900" \
  -F "stock_actual=100" \
  -F "stock_minimo=10" \
  -F "stock_bajo=20" \
  -F "stock_alto=200" \
  -F "imagen=@/ruta/a/imagen.jpg"
```

## Solución de Problemas Comunes

### Error: "SQLSTATE[HY000] [2002] Connection refused"
- Verificar que MySQL está ejecutándose
- Verificar las credenciales en el archivo .env

### Error: "The stream or file could not be opened"
- Ejecutar: `php artisan cache:clear`
- Verificar permisos de las carpetas storage y bootstrap/cache

### Error: "No application encryption key has been specified"
- Ejecutar: `php artisan key:generate`

### Las imágenes no se muestran
- Ejecutar: `php artisan storage:link`
- Verificar que la carpeta storage/app/public existe

## Notas de Seguridad

1. **Cambiar credenciales por defecto** después de la instalación
2. **No exponer el archivo .env** en repositorios públicos
3. **Usar HTTPS en producción**
4. **Configurar firewalls** apropiadamente
5. **Mantener Laravel y dependencias actualizadas**

## Comandos Útiles

```bash
# Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Ver rutas disponibles
php artisan route:list

# Crear nuevo modelo, migración y controlador
php artisan make:model NombreModelo -mcr

# Revertir migraciones
php artisan migrate:rollback

# Refrescar base de datos (borra todos los datos)
php artisan migrate:fresh --seed
```

---

**Desarrollado para VentasFix**
Sistema de Gestión de Ventas Online - Backoffice
