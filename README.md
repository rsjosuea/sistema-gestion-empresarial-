# Sistema de Gestión Empresarial - Laravel

Sistema de gestión empresarial desarrollado en Laravel, enfocado en el control de inventario, ventas, compras y finanzas, con manejo de múltiples tiendas y control de roles y permisos.

## 🚀 Tecnologías Utilizadas
- PHP 8+
- Laravel 11
- MySQL / MariaDB
- Blade
- JavaScript
- HTML5 / CSS3
- Git & GitHub
- Composer
- NPM

## 🧩 Funcionalidades Principales

### 🔐 Autenticación y Seguridad
- Inicio de sesión de usuarios
- Sistema de roles y permisos
- Acceso controlado por middleware

### 🏪 Gestión de Tiendas
- Registro y administración de múltiples tiendas
- Control de stock independiente por tienda

### 📦 Inventario
- Gestión de productos
- Categorías, marcas y presentaciones
- Control de stock por tienda
- Ajustes de inventario
- Historial de movimientos (entradas, salidas y ajustes)

### 🛒 Compras
- Registro de compras a proveedores
- Entrada automática de stock
- Gestión de proveedores
- Cuentas por pagar
- Abonos a cuentas por pagar

### 💰 Ventas
- Registro de ventas
- Selección de tienda desde donde se realiza la venta
- Descuento automático de stock
- Registro de movimientos de salida
- Cuentas por cobrar
- Abonos a cuentas por cobrar

### 🏦 Finanzas
- Ingresos y egresos
- Arqueo de caja
- Control de saldo
- Nómina y horas extras
- Módulo de bancos y movimientos bancarios

### 📊 Reportes
- Historial de movimientos de inventario
- Reportes financieros
- Control administrativo centralizado

## ⚙️ Instalación

```bash
# Clonar el repositorio
git clone https://github.com/rsjosuea/sistema-gestion-empresarial.git

# Entrar al proyecto
cd sistema-gestion-empresarial

# Instalar dependencias
composer install

# Copiar archivo de entorno
cp .env.example .env

# Generar clave de la aplicación
php artisan key:generate

# Configurar base de datos en el archivo .env
DB_DATABASE=nombre_db
DB_USERNAME=usuario
DB_PASSWORD=clave

# Ejecutar migraciones
php artisan migrate

# (Opcional) Ejecutar seeders
php artisan db:seed

# Instalar dependencias frontend
npm install
npm run build

# Ejecutar el servidor
php artisan serve
