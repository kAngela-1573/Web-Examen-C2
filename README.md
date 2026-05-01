# Zay Shop - Tienda de Ropa 

Proyecto de comercio electronico desarrollado con PHP puro y arquitectura MVC para la venta de ropa para dama y caballero.

## Tecnologias Utilizadas

- PHP 8.2
- MySQL / MariaDB
- Bootstrap 5
- Font Awesome 5
- jQuery
- Slick Carousel
- XAMPP (Apache)

## Caracteristicas Principales

### Modulo de Usuarios
- Registro de nuevos usuarios con foto de perfil
- Inicio y cierre de sesion
- Edicion de perfil (nombre, email, foto, contraseña)
- Eliminacion de cuenta
- Panel de administracion para gestion de usuarios (CRUD)

### Modulo de Productos
- Catalogo de productos con imagenes
- Vista detallada de cada producto
- Productos relacionados por categoria
- Categorias: Ropa Mujer, Ropa Hombre, Accesorios

### Carrito de Compras
- Agregar productos al carrito
- Eliminar productos del carrito
- Vaciar carrito completo
- Finalizar compra
- Registro de pedidos en base de datos
- Acceso restringido solo para usuarios logueados

### Seguridad
- Contraseñas encriptadas con password_hash()
- Proteccion contra SQL Injection (mysqli_real_escape_string)
- Sesiones protegidas
- Verificacion de sesion activa en areas restringidas

## Estructura del Proyecto (MVC)

```
zay-shop/
├── modelo/
│   ├── Database.php          # Conexion a base de datos
│   └── install.php           # Instalador inicial
├── vista/
│   ├── about/                # Vistas de la pagina About
│   ├── contact/              # Vistas de la pagina Contacto
│   ├── includes/             # Vistas de la pagina principal
│   ├── shop/                 # Vistas de la tienda
│   ├── shop-single/          # Vistas del detalle de producto
│   ├── css/                  # Hojas de estilo
│   ├── js/                   # Scripts JavaScript
│   ├── img/                  # Imagenes de la plantilla
│   └── webfonts/             # Fuentes web
├── users/
│   ├── login.php             # Inicio de sesion
│   ├── logout.php            # Cerrar sesion
│   ├── register.php          # Registro de usuario
│   ├── perfil.php            # Editar perfil
│   ├── eliminar_cuenta.php   # Eliminar cuenta
│   ├── auth.php              # Funciones de autenticacion
│   └── crud_usuarios.php     # Gestion de usuarios (admin)
├── carrito/
│   ├── index.php             # Ver carrito
│   ├── agregar.php           # Agregar producto
│   ├── quitar.php            # Quitar producto
│   ├── vaciar.php            # Vaciar carrito
│   └── comprar.php           # Finalizar compra
├── uploads/                  # Imagenes de perfil de usuarios
├── index.php                 # Pagina principal
├── about.php                 # Pagina About
├── contact.php               # Pagina Contacto
├── shop.php                  # Tienda de productos
└── shop-single.php           # Detalle del producto
```

## Base de Datos

### Tablas Principales

**usuarios**
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- nombre (VARCHAR 100)
- email (VARCHAR 100, UNIQUE)
- password (VARCHAR 255)
- imagen (VARCHAR 255, DEFAULT 'default.png')
- rol (ENUM: 'admin', 'cliente')
- created_at (TIMESTAMP)

**productos**
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- nombre (VARCHAR 200)
- descripcion (TEXT)
- precio (DECIMAL 10,2)
- imagen (VARCHAR 255)
- talla (VARCHAR 50)
- categoria (VARCHAR 100)
- stock (INT)

**pedidos**
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- usuario_id (INT, FOREIGN KEY)
- total (DECIMAL 10,2)
- estado (ENUM: 'pendiente', 'completado', 'cancelado')
- fecha (TIMESTAMP)

**detalle_pedidos**
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- pedido_id (INT, FOREIGN KEY)
- producto_id (INT, FOREIGN KEY)
- cantidad (INT)
- precio (DECIMAL 10,2)

## Instalacion

1. Clonar el repositorio en la carpeta htdocs de XAMPP:
```
git clone https://github.com/kAngela-1573/Web-Examen-C2.git
```

2. Iniciar Apache y MySQL desde el panel de control de XAMPP.

3. Crear la base de datos ejecutando en phpMyAdmin el archivo SQL o accediendo a:
```
http://localhost/Web-Examen-C2/modelo/install.php
```

4. Configurar la conexion a la base de datos en `modelo/Database.php`:
```php
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$basedatos = "zay_shop";
```

5. Acceder al proyecto:
```
http://localhost/Web-Examen-C2/
```

## Credenciales de Prueba

### Administrador
- Email: admin@zay.com
- Contraseña: admin123

### Cliente
- Email: cliente@demo.com
- Contraseña: cliente123

## Productos Disponibles

| ID | Producto | Categoria | Precio |
|----|----------|-----------|--------|
| 1 | Blusa Blanca de Mujer | Ropa Mujer | S/ 89.90 |
| 2 | Vestido Verde Pacay de Mujer | Ropa Mujer | S/ 149.90 |
| 3 | Vestido Veraniego Azul de Mujer | Ropa Mujer | S/ 129.90 |
| 4 | Chaleco Plomo Tradicional de Hombre | Ropa Hombre | S/ 119.90 |
| 5 | Saco Elegante Negro de Hombre | Ropa Hombre | S/ 199.90 |
| 6 | Chal Negro Veraniego de Mujer | Ropa Mujer | S/ 79.90 |
| 7 | Saco Formal Azul de Hombre | Ropa Hombre | S/ 219.90 |
| 8 | Conjunto Deportivo Rojo Vino de Mujer | Ropa Mujer | S/ 159.90 |
| 9 | Lentes de Sol Oscuros de Mujer | Accesorios | S/ 69.90 |

## Funcionalidades del Sistema

### Para Clientes
- Navegar por el catalogo de productos
- Ver detalles de cada producto
- Registrarse con foto de perfil
- Iniciar sesion
- Agregar productos al carrito
- Gestionar el carrito de compras
- Realizar pedidos
- Editar perfil personal
- Eliminar cuenta

### Para Administradores
- Todas las funciones de cliente
- Gestion de usuarios (CRUD completo)
- Panel de administracion


---

Desarrollado con PHP, MySQL y Bootstrap 5.
