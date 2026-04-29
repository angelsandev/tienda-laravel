# 🛒 Tenda Online - Proyecto Laravel

[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=flat&logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-11+-FF2D20?style=flat&logo=laravel&logoColor=white)](https://laravel.com/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=flat&logo=mysql&logoColor=white)](https://www.mysql.com/)

---

Este proyecto consiste en el desarrollo de una tienda online completa utilizando el framework **Laravel 11**. La aplicación ha evolucionado desde una estructura de datos estáticos (Mock) hasta una integración total con bases de datos MySQL, implementando el patrón de diseño MVC y estándares modernos de desarrollo.

![Tienda con Laravel pagina principal](/public/images/tienda-laravel-principal.png)

---

## 🚀 Características Principales

### 🏗️ Arquitectura y Lógica
* **Arquitectura MVC:** Separación clara de responsabilidades entre Modelos, Vistas y Controladores.
* **Migración de Mock a DB:** Evolución de arrays de datos en `database/data/` a tablas relacionales en MySQL.
* **Relaciones Eloquent:** Definición de relaciones entre Productos, Categorías y Ofertas.
* **Trait LoadsMockData:** Implementado inicialmente para centralizar la carga de datos y el cálculo dinámico de precios con descuento.

### 🎨 Interfaz de Usuario (UI)
* **Sistema de Layouts:** Uso de un layout maestro (`app.blade.php`) para una estructura coherente.
* **Componentes Blade:** Creación de componentes reutilizables como `ProductCard` y `CategoryCard` con paso de propiedades (props).
* **Diseño Responsivo:** Implementado con Tailwind CSS y configuraciones de colores personalizadas.
* **Secciones Dinámicas:** Páginas de inicio, catálogo de productos, filtrado por categorías y sección de ofertas especiales.

### 🛠️ Herramientas de Desarrollo y Calidad
* **Laravel Telescope:** Monitorización de solicitudes, excepciones y consultas SQL en tiempo real.
* **Análisis Estático:** Uso de **PHPStan** (Nivel 5) para garantizar un código libre de errores lógicos.
* **Estándares de Código:** Validación de estilo con **PHP_CodeSniffer** (PSR12) y formateo automático con **Laravel Pint**.

---

## 📂 Estructura del Proyecto

```text
├── app/
│   ├── Http/Controllers/   # Lógica de negocio (Product, Category, Cart...)
│   ├── Models/             # Modelos Eloquent (Base de datos)
│   ├── Traits/             # Trait LoadsMockData para gestión inicial
│   └── View/Components/    # Lógica de componentes Blade
├── database/
│   ├── data/               # Archivos Mock originales (PHP Arrays)
│   ├── migrations/         # Definición de tablas MySQL
│   └── seeders/            # Población de la DB a partir de los Mocks
├── resources/views/
│   ├── components/         # Piezas UI reutilizables (Tarjetas)
│   ├── layouts/            # Esqueleto principal de la app
│   ├── partials/           # Fragmentos (Head, Header, Footer)
│   └── [sections]/         # Vistas específicas (Products, Cart...)
└── routes/web.php          # Definición de rutas amigables
```

---

## 🚀 Cómo probar el proyecto

Sigue estos pasos para arrancar la tienda en tu entorno local:

1.  **Iniciar el servidor**: Abre la aplicación **Laragon** desde el escritorio de Windows y pulsa el botón **"Start All"**.
2.  **Compilar activos**: Abre una terminal en la carpeta del proyecto y ejecuta el siguiente comando para activar Vite:
    ```bash
    npm run dev
    ```
3.  **Acceder a la tienda**: Abre tu navegador preferido y escribe la siguiente URL:
    [http://tenda.test](http://tenda.test)

---

## 📸 Capturas del Proyecto

A continuación se muestran las capturas de pantalla de las secciones principales:

### Tienda con Laravel - Página principal
![Tienda con Laravel pagina principal](/public/images/tienda-laravel-principal.png)

### Catálogo de Productos
![Pagina de Productos](/public/images/pagina-de-productos.png)

### Detalle de Producto
![Pagina de Producto](/public/images/pagina-de-producto.png)

### Ofertas Especiales
![Pagina de ofertas](/public/images/pagina-de-ofertas.png)

### Explorar Categorías
![Pagina de Categorías](/public/images/pagina-de-categorias.png)
