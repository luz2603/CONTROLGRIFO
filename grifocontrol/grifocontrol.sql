DROP DATABASE IF EXISTS grifocontrol;
CREATE DATABASE grifocontrol CHARACTER SET utf8mb4;
USE grifocontrol;
CREATE TABLE usuarios(id INT AUTO_INCREMENT PRIMARY KEY,nombre VARCHAR(100) NOT NULL,usuario VARCHAR(40) NOT NULL UNIQUE,clave VARCHAR(255) NOT NULL,rol ENUM('admin','operador') NOT NULL,activo TINYINT NOT NULL DEFAULT 1) ENGINE=InnoDB;
CREATE TABLE clientes(id INT AUTO_INCREMENT PRIMARY KEY,nombre VARCHAR(120) NOT NULL,documento VARCHAR(11) NOT NULL UNIQUE,telefono VARCHAR(20),placa VARCHAR(10),categoria ENUM('Nuevo','Ocasional','Regular','Permanente') NOT NULL DEFAULT 'Nuevo',activo TINYINT NOT NULL DEFAULT 1,creado DATETIME DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE promociones(id INT AUTO_INCREMENT PRIMARY KEY,nombre VARCHAR(100) NOT NULL,descripcion TEXT,tipo ENUM('puntos_extra','descuento','premio') NOT NULL,valor DECIMAL(10,2) NOT NULL,costo_puntos INT UNSIGNED NOT NULL DEFAULT 0,publico ENUM('Ocasional','Regular','Permanente','Ambos') NOT NULL,inicio DATE NOT NULL,fin DATE NOT NULL,monto_minimo DECIMAL(10,2) NOT NULL DEFAULT 0,condiciones TEXT,activa TINYINT NOT NULL DEFAULT 1) ENGINE=InnoDB;
CREATE TABLE config(id TINYINT PRIMARY KEY,soles_por_punto DECIMAL(8,2) NOT NULL,monto_minimo DECIMAL(10,2) NOT NULL,bono_desde DECIMAL(10,2) NOT NULL,bono_puntos INT NOT NULL,vis_ocasional INT NOT NULL,vis_regular INT NOT NULL,vis_permanente INT NOT NULL,dias INT NOT NULL) ENGINE=InnoDB;
CREATE TABLE acumulaciones(id INT AUTO_INCREMENT PRIMARY KEY,cliente_id INT NOT NULL,referencia VARCHAR(50) NOT NULL UNIQUE,monto DECIMAL(10,2) NOT NULL,puntos INT UNSIGNED NOT NULL,promocion_id INT NULL,usuario_id INT NOT NULL,fecha DATETIME NOT NULL,FOREIGN KEY(cliente_id) REFERENCES clientes(id),FOREIGN KEY(promocion_id) REFERENCES promociones(id),FOREIGN KEY(usuario_id) REFERENCES usuarios(id)) ENGINE=InnoDB;
CREATE TABLE canjes(id INT AUTO_INCREMENT PRIMARY KEY,cliente_id INT NOT NULL,premio VARCHAR(100) NOT NULL,puntos INT UNSIGNED NOT NULL,saldo_restante INT UNSIGNED NOT NULL,promocion_id INT NOT NULL,usuario_id INT NOT NULL,fecha DATETIME NOT NULL,FOREIGN KEY(cliente_id) REFERENCES clientes(id),FOREIGN KEY(promocion_id) REFERENCES promociones(id),FOREIGN KEY(usuario_id) REFERENCES usuarios(id)) ENGINE=InnoDB;
INSERT INTO config VALUES(1,5,10,100,5,1,3,8,60);
INSERT INTO usuarios(nombre,usuario,clave,rol) VALUES('Administrador','admin','$2y$12$.bfgOxUgiuSCLlP0qhCrG.tsUe/djEaLc3SyvNZZM2uD/em6WTGVq','admin'),('Operador','operador','$2y$12$Wvl45wakWlvvhVN6DrBcnOvLAURVDJlK6GqoqL/15.7gRG.7Jg5au','operador');
INSERT INTO clientes(nombre,documento,telefono,placa) VALUES('Juan Pérez','45678912','987654321','ABC-123'),('Transportes Sur SAC','20123456789','956123456','XYZ-789');
INSERT INTO promociones(nombre,descripcion,tipo,valor,costo_puntos,publico,inicio,fin,monto_minimo) VALUES
('Bono de fin de año','Puntos extra','puntos_extra',5,0,'Ambos','2026-12-01','2027-01-15',50),
('Canasta familiar','Canasta de víveres','premio',1,120,'Ambos','2026-12-01','2027-12-31',0),
('Panetón','Un panetón','premio',1,35,'Ambos','2026-12-01','2027-12-31',0),
('Gorra del grifo','Gorra institucional','premio',1,20,'Ambos','2026-12-01','2027-12-31',0),
('Botella térmica','Tomatodo térmico','premio',1,50,'Ambos','2026-12-01','2027-12-31',0),
('Kit de limpieza para auto','Paño, silicona y ambientador','premio',1,70,'Ambos','2026-12-01','2027-12-31',0);
ALTER TABLE config ADD puntos_por_tramo INT NOT NULL DEFAULT 1;
