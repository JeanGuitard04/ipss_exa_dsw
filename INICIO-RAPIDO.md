# 🚀 Guía de Inicio Rápido - VentasFix

## ⚡ Instalación en 5 Pasos

### 1️⃣ Configurar Base de Datos
Crear una base de datos MySQL:
```sql
CREATE DATABASE ventasfix_db;
```

### 2️⃣ Configurar Variables de Entorno
Copiar y editar el archivo `.env`:
```bash
copy .env.example .env
```

Editar en `.env`:
```
DB_DATABASE=ventasfix_db
DB_USERNAME=root
DB_PASSWORD=tu_contraseña
```

### 3️⃣ Instalar Dependencias
```bash
composer install
```

### 4️⃣ Inicializar Laravel
```bash
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### 5️⃣ Iniciar el Servidor
```bash
php artisan serve
```

Acceder a: **http://localhost:8000**

---

## 🔑 Credenciales de Acceso

```
Email:    admin@ventasfix.cl
Password: password123
```

**⚠️ Cambiar estas credenciales después del primer acceso**

---

## 📱 Funcionalidades Disponibles

### 🏠 Dashboard
- Vista general del sistema
- Contadores de usuarios, productos y clientes

### 👥 Usuarios
- Crear, editar, ver y eliminar usuarios
- Campos: RUT, nombre, apellido, email, contraseña

### 📦 Productos
- Gestión completa de productos
- Upload de imágenes
- Control de precios y stock
- Campos: SKU, nombre, descripciones, imagen, precios, stocks

### 🏢 Clientes
- Gestión de clientes empresariales
- Campos: RUT empresa, rubro, razón social, contacto

---

## 🌐 Rutas del Sistema

### Web (Backoffice)
- `/login` - Página de inicio de sesión
- `/dashboard` - Panel principal
- `/usuarios` - Gestión de usuarios
- `/productos` - Gestión de productos
- `/clientes` - Gestión de clientes

### API REST
Base URL: `http://localhost:8000/api`

- `GET /api/usuarios` - Listar usuarios
- `POST /api/usuarios` - Crear usuario
- `GET /api/usuarios/{id}` - Ver usuario
- `PUT /api/usuarios/{id}` - Actualizar usuario
- `DELETE /api/usuarios/{id}` - Eliminar usuario

*Las mismas rutas aplican para `/productos` y `/clientes`*

**Nota:** Todas las rutas API requieren autenticación con Laravel Sanctum

---

## 🛠️ Comandos Más Usados

```bash
# Iniciar servidor
php artisan serve

# Limpiar caché
php artisan cache:clear

# Ver rutas
php artisan route:list

# Refrescar base de datos (⚠️ elimina datos)
php artisan migrate:fresh --seed

# Ver logs
Get-Content storage\logs\laravel.log -Tail 50
```

---

## ✅ Checklist de Verificación

Después de la instalación, verificar:

- [ ] El servidor inicia sin errores
- [ ] Puedes acceder a http://localhost:8000
- [ ] Puedes iniciar sesión con las credenciales
- [ ] El dashboard muestra los contadores
- [ ] Puedes crear un nuevo usuario
- [ ] Puedes crear un nuevo producto
- [ ] Puedes crear un nuevo cliente
- [ ] Las imágenes de productos se suben correctamente

---

## 🆘 Problemas Comunes

### No puedo iniciar sesión
- Verificar que ejecutaste `php artisan db:seed`
- Las credenciales son: admin@ventasfix.cl / password123

### Error de conexión a base de datos
- Verificar que MySQL está ejecutándose
- Verificar las credenciales en `.env`
- Ejecutar: `php artisan config:clear`

### Las imágenes no se muestran
- Ejecutar: `php artisan storage:link`
- Verificar que existe la carpeta `storage/app/public`

### Error "APP_KEY not set"
- Ejecutar: `php artisan key:generate`

---

## 📚 Documentación Completa

Para información detallada, consultar:

- **README.md** - Documentación principal del proyecto
- **INSTALACION.md** - Guía detallada de instalación
- **COMANDOS.md** - Lista completa de comandos útiles
- **RESUMEN.md** - Resumen del proyecto y requisitos

---

## 🎯 Próximos Pasos

Después de instalar el sistema:

1. ✅ Cambiar la contraseña del administrador
2. ✅ Crear usuarios adicionales
3. ✅ Agregar productos al catálogo
4. ✅ Registrar clientes
5. ✅ Explorar la API REST

---

## 💡 Tips Útiles

- **Ctrl + C** en el terminal para detener el servidor
- Usa `php artisan route:list` para ver todas las rutas disponibles
- Los cambios en archivos `.blade.php` se reflejan automáticamente
- Los cambios en archivos `.php` (controladores, modelos) también se actualizan sin reiniciar

---

## 📞 Estructura del Proyecto

```
exa-dsw-jeanGuitard/
├── app/                    # Lógica de la aplicación
│   ├── Http/Controllers/  # Controladores
│   └── Models/            # Modelos
├── database/              # Migraciones y seeders
├── resources/views/       # Vistas Blade
├── routes/                # Definición de rutas
├── storage/               # Archivos generados
└── public/                # Punto de entrada (index.php)
```

---

**🎉 ¡Sistema listo para usar!**

Para soporte adicional, revisar la documentación completa en los archivos MD del proyecto.

---

Desarrollado para **VentasFix** - Sistema de Gestión de Ventas Online
