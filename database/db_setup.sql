CREATE DATABASE IF NOT EXISTS medipty
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE medipty;

-- 1. Cuentas y roles del sistema
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL,
    apellido VARCHAR(60) NOT NULL,
    correo VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    telefono VARCHAR(20) NULL,
    direccion VARCHAR(200) NULL,
    rol ENUM('Visitante', 'Usuario', 'Admin') NOT NULL DEFAULT 'Usuario',
    fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Categorías farmacéuticas
CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL UNIQUE,
    descripcion VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Catálogo e inventario de medicamentos
CREATE TABLE medicamentos (
    id_medicamento INT AUTO_INCREMENT PRIMARY KEY,
    id_categoria INT NOT NULL,
    nombre_comercial VARCHAR(100) NOT NULL,
    principio_activo VARCHAR(100) NOT NULL,
    concentracion VARCHAR(50) NOT NULL,
    presentacion VARCHAR(50) NOT NULL,
    precio DECIMAL(8,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    imagen_url VARCHAR(255) NULL,
    estado_activo TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT fk_medicamentos_categoria
        FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_medicamentos_busqueda (nombre_comercial, principio_activo),
    INDEX idx_medicamentos_filtro (estado_activo, id_categoria, precio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Cabecera de órdenes de compra
CREATE TABLE pedidos (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    fecha_pedido DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL,
    metodo_pago VARCHAR(50) NOT NULL,
    tipo_entrega ENUM('Retiro', 'Delivery') NOT NULL,
    direccion_entrega VARCHAR(200) NULL,
    estado ENUM('Pendiente', 'Preparando', 'Despachado', 'Entregado') NOT NULL DEFAULT 'Pendiente',
    CONSTRAINT fk_pedidos_usuario
        FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_pedidos_usuario (id_usuario, fecha_pedido)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Líneas asociadas a cada pedido
CREATE TABLE detalle_pedidos (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT NOT NULL,
    id_medicamento INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(8,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_detalle_pedido
        FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_detalle_medicamento
        FOREIGN KEY (id_medicamento) REFERENCES medicamentos(id_medicamento)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Avisos sanitarios y promociones
CREATE TABLE avisos (
    id_aviso INT AUTO_INCREMENT PRIMARY KEY,
    id_creador INT NOT NULL,
    titulo VARCHAR(120) NOT NULL,
    contenido TEXT NOT NULL,
    imagen_url VARCHAR(255) NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    estado_activo TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT fk_avisos_creador
        FOREIGN KEY (id_creador) REFERENCES usuarios(id_usuario)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_avisos_vigencia (estado_activo, fecha_inicio, fecha_fin)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--7. Crear usuarios de pruebas. Password de admin es admin123
--                               Password de cliente es Cliente123*

insert into usuarios(nombre,apellido,correo,password_hash,telefono,direccion,rol)VALUES
('John','Fortnite','admin@medipty.com','$2y$10$Ybv8WKApT4GaH8Kub4/8Iucq75nGBdeZkEWxs/vJcUPWmfsZePT0W','-','-','Admin');
('Cliente',      'Demo', 'cliente@medipty.com', '$2y$10$gKRNCIYu8HxFLqHPU4T9muqOfFEN1v1QU6N1H0G5XjcutDI63Pwke', 'Usuario');