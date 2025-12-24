# Comandos Útiles - VentasFix

## Instalación Inicial

```bash
# Copiar archivo de configuración
copy .env.example .env

# Instalar dependencias de Composer
composer install

# Generar clave de aplicación
php artisan key:generate

# Ejecutar migraciones
php artisan migrate

# Ejecutar seeders (crear usuario admin)
php artisan db:seed

# Crear enlace simbólico para storage
php artisan storage:link

# Iniciar servidor de desarrollo
php artisan serve
```

## Base de Datos

```bash
# Ejecutar migraciones
php artisan migrate

# Revertir última migración
php artisan migrate:rollback

# Revertir todas las migraciones
php artisan migrate:reset

# Refrescar BD (elimina todo y recrea)
php artisan migrate:fresh

# Refrescar BD y ejecutar seeders
php artisan migrate:fresh --seed

# Ejecutar seeders
php artisan db:seed

# Ejecutar un seeder específico
php artisan db:seed --class=DatabaseSeeder
```

## Caché

```bash
# Limpiar toda la caché
php artisan cache:clear

# Limpiar caché de configuración
php artisan config:clear

# Limpiar caché de rutas
php artisan route:clear

# Limpiar caché de vistas
php artisan view:clear

# Limpiar todo
php artisan optimize:clear
```

## Información del Sistema

```bash
# Ver todas las rutas
php artisan route:list

# Ver rutas filtradas
php artisan route:list --path=usuarios

# Ver comandos disponibles
php artisan list

# Ver información de Laravel
php artisan about
```

## Generación de Código

```bash
# Crear modelo
php artisan make:model NombreModelo

# Crear modelo con migración
php artisan make:model NombreModelo -m

# Crear modelo con migración, factory y seeder
php artisan make:model NombreModelo -mfs

# Crear modelo completo (migración, controlador, resource)
php artisan make:model NombreModelo -mcr

# Crear controlador
php artisan make:controller NombreController

# Crear controlador de recursos
php artisan make:controller NombreController --resource

# Crear migración
php artisan make:migration create_nombre_table

# Crear seeder
php artisan make:seeder NombreSeeder

# Crear middleware
php artisan make:middleware NombreMiddleware

# Crear request (validación)
php artisan make:request NombreRequest
```

## Storage

```bash
# Crear enlace simbólico
php artisan storage:link

# Verificar enlaces simbólicos
dir public\storage
```

## Comandos de Mantenimiento

```bash
# Modo mantenimiento ON
php artisan down

# Modo mantenimiento OFF
php artisan up

# Modo mantenimiento con secreto (permite acceso con ?secret=clave)
php artisan down --secret="clave-secreta"
```

## Testing

```bash
# Ejecutar todos los tests
php artisan test

# Ejecutar tests específicos
php artisan test --filter NombreTest
```

## Composer

```bash
# Instalar dependencias
composer install

# Actualizar dependencias
composer update

# Instalar una dependencia específica
composer require vendor/paquete

# Eliminar una dependencia
composer remove vendor/paquete

# Autoload
composer dump-autoload
```

## Git (Control de Versiones)

```bash
# Inicializar repositorio
git init

# Agregar todos los archivos
git add .

# Hacer commit
git commit -m "Mensaje del commit"

# Ver estado
git status

# Ver log de commits
git log

# Crear rama
git branch nombre-rama

# Cambiar de rama
git checkout nombre-rama

# Crear y cambiar a nueva rama
git checkout -b nombre-rama
```

## Verificación de Instalación

```bash
# Verificar versión de PHP
php -v

# Verificar versión de Composer
composer -V

# Verificar extensiones de PHP
php -m

# Verificar configuración de Laravel
php artisan about
```

## Solución de Problemas Comunes

```bash
# Error de permisos en storage
# Windows (ejecutar como administrador)
icacls "storage" /grant Everyone:F /T
icacls "bootstrap\cache" /grant Everyone:F /T

# Regenerar autoload
composer dump-autoload

# Limpiar todo y regenerar
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Error "Please provide a valid cache path"
# Crear directorios manualmente
mkdir storage\framework\cache\data
mkdir storage\framework\sessions
mkdir storage\framework\views
mkdir bootstrap\cache
```

## Desarrollo Local

```bash
# Iniciar servidor en puerto específico
php artisan serve --port=8080

# Iniciar servidor en host específico
php artisan serve --host=192.168.1.100

# Ver logs en tiempo real (Windows PowerShell)
Get-Content -Path "storage\logs\laravel.log" -Wait -Tail 50
```

## Backup de Base de Datos

```bash
# Exportar BD (MySQL)
mysqldump -u root -p ventasfix_db > backup.sql

# Importar BD (MySQL)
mysql -u root -p ventasfix_db < backup.sql
```

## Usuario Administrador por Defecto

```
Email: admin@ventasfix.cl
Password: password123
```

## Estructura de Comandos Artisan Personalizados

Si necesitas crear comandos personalizados:

```bash
# Crear comando personalizado
php artisan make:command NombreComando

# Ejecutar comando personalizado
php artisan comando:nombre
```

## Notas Importantes

1. Siempre ejecuta `composer install` después de clonar el proyecto
2. Nunca subas el archivo `.env` a control de versiones
3. Ejecuta `php artisan key:generate` en cada instalación nueva
4. Los archivos en `storage/` y `bootstrap/cache/` deben tener permisos de escritura
5. Usa `php artisan migrate:fresh --seed` solo en desarrollo (elimina todos los datos)

## Acceso al Sistema

- **URL Local:** http://localhost:8000
- **Panel de Administración:** http://localhost:8000/dashboard
- **Login:** http://localhost:8000/login
- **API Base:** http://localhost:8000/api

---

**Para más información, consulta:**
- README.md - Documentación completa
- INSTALACION.md - Guía de instalación detallada
- RESUMEN.md - Resumen del proyecto
