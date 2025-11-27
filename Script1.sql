
DROP DATABASE IF EXISTS carnes_exoticas;
CREATE DATABASE carnes_exoticas;
USE carnes_exoticas;
CREATE TABLE categoria (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT
);
CREATE TABLE producto (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    id_categoria INT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria)
);
CREATE TABLE cliente (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    email VARCHAR(200) UNIQUE NOT NULL,
    telefono VARCHAR(20),
    direccion TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE pedido (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('pendiente', 'procesando', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
    total DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente)
);
CREATE TABLE detalles_pedido (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT NOT NULL,
    id_producto INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) GENERATED ALWAYS AS (cantidad * precio_unitario) STORED,
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido) ON DELETE CASCADE,
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);
INSERT INTO categorias (nombre, descripcion) VALUES
('Exótica', 'Carnes de animales exóticos no tradicionales'),
('Silvestre', 'Carnes de caza silvestre'),
('Premium', 'Cortes especiales y de alta calidad');

INSERT INTO productos (nombre, descripcion, precio, stock, id_categoria) VALUES
('Carne de Canguro', 'Carne magra y saludable, rica en proteínas y hierro', 45.99, 50, 1),
('Carne de Avestruz', 'Baja en grasa y colesterol, textura similar a la carne de res', 39.99, 30, 1),
('Carne de Búfalo', 'Rica en proteínas y hierro, sabor intenso', 52.50, 25, 1),
('Carne de Jabalí', 'Sabor intenso y único, ideal para guisos', 48.75, 20, 2),
('Carne de Cocodrilo', 'Textura similar al pollo con sabor único', 65.00, 15, 1),
('Carne de Venado', 'Magra y de sabor delicado, perfecta para filetes', 55.25, 35, 2);

INSERT INTO clientes (nombre, email, telefono, direccion) VALUES
('Juan Pérez', 'juan.perez@email.com', '+1234567890', 'Calle Principal 123, Ciudad'),
('María García', 'maria.garcia@email.com', '+0987654321', 'Avenida Central 456, Ciudad'),
('Carlos López', 'carlos.lopez@email.com', '+1122334455', 'Plaza Mayor 789, Ciudad');