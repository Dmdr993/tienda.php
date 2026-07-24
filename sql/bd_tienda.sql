CREATE DATABASE bd_tienda;
USE bd_tienda;

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    fecha_registro DATE NOT NULL
);

INSERT INTO productos (nombre, descripcion, precio, stock, categoria, fecha_registro) VALUES
('Laptop HP 15', 'Laptop 8GB RAM, 512GB SSD', 2499.90, 10, 'Tecnología', CURDATE()),
('Mouse Logitech', 'Mouse inalámbrico M170', 39.90, 50, 'Accesorios', CURDATE()),
('Teclado Mecánico', 'Teclado mecánico RGB', 129.90, 20, 'Accesorios', CURDATE()),
('Monitor Samsung 24"', 'Monitor Full HD 75Hz', 599.90, 15, 'Tecnología', CURDATE()),
('Audífonos Sony WH-CH510', 'Audífonos inalámbricos Bluetooth', 149.90, 30, 'Accesorios', CURDATE()),
('Impresora Epson L3250', 'Impresora multifuncional tinta continua', 899.00, 8, 'Oficina', CURDATE()),
('Silla Gamer Xtrike', 'Silla ergonómica reclinable', 549.00, 12, 'Muebles', CURDATE()),
('Disco Duro Externo 1TB', 'Disco duro portátil USB 3.0', 219.90, 25, 'Almacenamiento', CURDATE()),
('Memoria USB 64GB', 'Pendrive Kingston USB 3.1', 39.90, 60, 'Almacenamiento', CURDATE()),
('Webcam Logitech C920', 'Webcam Full HD 1080p', 259.90, 18, 'Accesorios', CURDATE()),
('Router TP-Link Archer', 'Router WiFi 6 doble banda', 329.90, 14, 'Tecnología', CURDATE()),
('Cargador Anker 20W', 'Cargador rápido USB-C', 59.90, 45, 'Accesorios', CURDATE()),
('Escritorio de melamina', 'Escritorio 120x60cm color nogal', 389.00, 9, 'Muebles', CURDATE()),
('Parlante JBL Go 3', 'Parlante portátil Bluetooth', 129.00, 22, 'Accesorios', CURDATE()),
('Tablet Lenovo Tab M10', 'Tablet 10.1" 32GB', 699.90, 11, 'Tecnología', CURDATE());