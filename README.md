# ShopCat - Tienda Online para Gatos

## Estructura del Proyecto

```
entorno_docker/
├── public/                    # ✅ Archivos públicos (accesibles desde navegador)
│   ├── index.php             # ✅ Punto de entrada principal
│   ├── autoload.php          # ✅ Autoloader de clases
│   ├── .htaccess            # ✅ Configuración de Apache y seguridad
│   ├── uploads/              # ✅ Imágenes de productos (accesibles)
│   │   ├── catstore.webp
│   │   ├── esquiladora.webp
│   │   ├── interactiveCatBall.webp
│   │   ├── limpiapelo.webp
│   │   ├── protectorsofa.webp
│   │   ├── raton-peludo.jpg
│   │   └── tunelAcolchado.webp
│   └── assets/              # ✅ Recursos estáticos (CSS, JS, imágenes de diseño)
│       ├── styles.css
│       ├── script.js
│       ├── sql/
│       │   └── proyectotienda.sql
│       └── img/
│           └── catstore.webp
├── src/                      # 🔒 Código de aplicación (PROTEGIDO)
│   ├── controllers/          # 🔒 Controladores MVC
│   │   ├── CarritoController.php
│   │   ├── CategoriaController.php
│   │   ├── ErrorController.php
│   │   ├── PedidoController.php
│   │   ├── ProductoController.php
│   │   └── UsuarioController.php
│   ├── models/              # 🔒 Modelos de datos
│   │   ├── Categoria.php
│   │   ├── DetallePedidos.php
│   │   ├── Pedido.php
│   │   ├── Producto.php
│   │   └── Usuario.php
│   ├── views/               # 🔒 Vistas/templates
│   │   ├── carrito/
│   │   │   └── verCarrito.php
│   │   ├── categoria/
│   │   │   ├── categindex.php
│   │   │   └── listaProd.php
│   │   ├── pedido/
│   │   │   ├── confirmado.php
│   │   │   └── verPedidos.php
│   │   ├── producto/
│   │   │   ├── crear.php
│   │   │   ├── gestion.php
│   │   │   ├── modificar.php
│   │   │   ├── pcategoria.php
│   │   │   ├── todos.php
│   │   │   └── ver.php
│   │   ├── usuario/
│   │   │   ├── login.php
│   │   │   ├── perfil.php
│   │   │   └── registro.php
│   │   ├── features.php
│   │   ├── footer.php
│   │   ├── header.php
│   │   ├── inicio.php
│   │   └── vproductos.php
│   └── config/              # 🔒 Configuraciones
│       ├── db.php
│       └── parameters.php
├── database/                 # 📊 Scripts de base de datos
│   └── init.sql             # ✅ Script de inicialización de BD
│       
├── docker-compose.yml       # 🐳 Configuración de Docker
├── dockerfile              # 🐳 Imagen de Docker
├── docker-entrypoint.sh    # 🐳 Script de inicialización de Docker
└── README.md               # 📖 Documentación
```

**Configuración de Apache**: Archivo `.htaccess` con reglas de seguridad

## 🚀 Cómo usar

1. **Iniciar la aplicación**:
   ```bash
   docker-compose up -d
   ```

2. **Acceder a la aplicación**:
   - **URL principal**: `http://localhost:8080`
   - **Adminer (BDD)**: `http://localhost:8081`

3. **Punto de entrada**: `public/index.php`

## ✨ Características de la Aplicación

- **🛒 Carrito de compras**: Gestión completa de productos
- **👤 Sistema de usuarios**: Registro, login y perfiles
- **📦 Gestión de productos**: CRUD completo con imágenes
- **🏷️ Categorías**: Organización por categorías
- **📋 Pedidos**: Historial y seguimiento de pedidos
- **📱 Diseño responsive**: Adaptable a todos los dispositivos

## 🛠️ Tecnologías Utilizadas

- **Backend**: PHP 8.0, MySQL 8.0
- **Frontend**: HTML5, CSS3, JavaScript
- **Contenedores**: Docker, Docker Compose
- **Servidor**: Apache 2.4
- **Base de datos**: MySQL 8.0 + PostgreSQL 12 (opcional)

## 🏗️ Arquitectura del Proyecto

### Patrón MVC (Modelo-Vista-Controlador)

Esta aplicación sigue el patrón arquitectónico **MVC** para mantener una separación clara de responsabilidades:

#### 📋 **Modelo (Models)**
- Representa las **entidades de la base de datos**
- Contiene la **lógica de acceso a datos**
- Maneja las **operaciones CRUD** (Create, Read, Update, Delete)
- Ejemplos: `Producto.php`, `Usuario.php`, `Pedido.php`

#### 🎮 **Controlador (Controllers)**
- Procesa las **peticiones del usuario**
- Implementa la **lógica de negocio**
- **Comunica** el Modelo con la Vista
- Maneja la **navegación** entre páginas
- Ejemplos: `ProductoController.php`, `UsuarioController.php`

#### 👁️ **Vista (Views)**
- Presenta la **interfaz de usuario**
- Muestra los **datos** obtenidos del Modelo
- Contiene **HTML, CSS**
- Ejemplos: `producto/ver.php`, `usuario/login.php`

### 🔄 Flujo de la Aplicación

1. **Punto de entrada**: `public/index.php`
2. **Autoloader**: Carga automáticamente todas las clases
3. **Sesiones**: Se inicializan una sola vez en `index.php`
4. **Enrutamiento**: El controlador correspondiente procesa la petición
5. **Modelo**: Si es necesario, consulta la base de datos
6. **Vista**: Se renderiza la respuesta al usuario

### ✨ Ventajas de esta Arquitectura

- **🔒 Seguridad**: El código fuente está protegido fuera de `public/`
- **🧹 Código limpio**: Separación clara de responsabilidades
- **🔄 Reutilización**: Los modelos pueden ser usados por múltiples controladores
- **🛠️ Mantenimiento**: Fácil de mantener y extender
- **📦 Autoloading**: No necesitas `require_once` manualmente

## GitHUB
https://github.com/ElPotroFeroz/CatShop.git