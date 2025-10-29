-- Crear tabla Empresa
CREATE TABLE `Empresa` (
  `Nombre` varchar(255) NOT NULL,
  `Ruc` varchar(14) NOT NULL PRIMARY KEY,
  `Direccion` text DEFAULT NULL,
  `Telefono` varchar(255) DEFAULT NULL,
  `Correo` varchar(255) DEFAULT NULL,
  `Administrador` int NOT NULL,
  `Logo` varchar(255) DEFAULT NULL,
  `Impuestos` json DEFAULT NULL,
  `Documentos` json DEFAULT NULL,
  `Regimen` text DEFAULT NULL,
  `RecaudaIva` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Crear tabla Permisos
CREATE TABLE `Permisos` (
  `IdPermiso` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `Nombre` varchar(255) DEFAULT NULL,
  `PermisoRn` varchar(255) DEFAULT NULL,
  `permiso` text DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `Pagina` int DEFAULT NULL,
  `Url` varchar(255) DEFAULT NULL,
  `Titulo` varchar(255) DEFAULT NULL,
  `Icono` varchar(255) DEFAULT NULL,
  `Type` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Crear tabla Roles
CREATE TABLE `Roles` (
  `IdRol` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `Nombre` varchar(255) DEFAULT NULL,
  `Icono` varchar(255) DEFAULT NULL,
  `Color` varchar(255) DEFAULT NULL,
  `Descripcion` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Insertar datos en Roles
INSERT INTO `Roles` (`IdRol`, `Nombre`, `Icono`, `Color`, `Descripcion`) VALUES
(1, 'Sistema', 'code-dots', 'primary', 'Acceso total al sistema'),
(2, 'Administrador', 'geometry', 'secondary', 'Acceso Total-parcial'),
(3, 'Usuario', 'user-bolt', 'dark', 'Acceso parcial');
(4, 'Mayorista', 'user-bolt', 'dark', 'Mayorista');

-- Crear tabla RolesUsuario
CREATE TABLE `RolesUsuario` (
  `IdUserRol` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `RolId` int DEFAULT NULL,
  `UserRn` varchar(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Crear tabla RolPermisos
CREATE TABLE `RolPermisos` (
  `Id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `PermisoRn` varchar(255) DEFAULT NULL,
  `IdRol` int DEFAULT NULL,
  `Valor` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Crear tabla Usuarios
CREATE TABLE `Usuarios` (
  `Cedula` varchar (14) NOT NULL,
  `Usuario` varchar(255) DEFAULT NULL,
  `Password` varchar(255) DEFAULT NULL,
  `UltimoLogin` datetime DEFAULT CURRENT_TIMESTAMP,
  `HomePage` varchar(255) DEFAULT NULL,
  `UserRn` varchar(11) DEFAULT NULL PRIMARY KEY,
  `Avatar` varchar(255) DEFAULT NULL,
  `Estado` int NOT NULL,
  `Nombre` varchar(255) DEFAULT NULL,
  `Direccion` varchar(255) DEFAULT NULL,
  `Telefono` varchar(25) DEFAULT NULL,
  `Cargo` varchar(255) DEFAULT NULL,
  `Terminos` varchar(255) DEFAULT NULL,
  `Notificaciones` varchar(255) DEFAULT NULL,
  `Intentos` INT NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Insertar datos en Usuarios
INSERT INTO `Usuarios` (`Cedula`, `Usuario`, `Password`, `UltimoLogin`, `HomePage`, `UserRn`, `Avatar`, `Estado`, `Nombre`, `Telefono`, `Cargo`, `Direccion`, `Terminos`, `Notificaciones`) VALUES
(1722434261, 'estefano1705@hotmail.com', 'd11a0ead479f8e582958b011cd5b046db5c42bf0', '2025-04-15 11:58:19', 'index.php', 'SMEL', 'user-1.jpg', 1, 'Estefano Perez', '0987012286', 'Ing Software','Alonso de la fuente y alejandrino Velasco','true','true');

-- Insertar Permisos

INSERT INTO `Permisos` (`IdPermiso`, `Nombre`, `PermisoRn`, `permiso`, `descripcion`, `Pagina`, `Url`, `Titulo`, `Icono`, `Type`) VALUES
(1, 'HOME', 'HOME', 'Ver HOME', 'Puede ver HOME', 1, 'index.php', '', '', 'checkbox'),
(2, 'GROSSHANDEL', 'GROSSHANDEL', 'Ver GROSSHANDEL', 'Puede ver GROSSHANDEL', 1, 'grosshandel.php', '', '', 'checkbox'),
(3, 'PRODUKTE', 'PRODUKTE', 'Ver PRODUKTE', 'Puede ver PRODUKTE', 1, 'produkte.php', '', '', 'checkbox'),
(4, 'Cierre de Sesion', 'SESSION', 'Tiempo cierre de session', 'Establece el tiempo de cierre de sesion despues de la inactividad', 0, NULL, 'ADMIN', NULL, 'number'),
(5, NULL, 'ADDPERMISO', 'Agregar Permisos', 'Puede agregar Permisos', 0, NULL, 'ADMIN', NULL, 'checkbox'),
(6, 'SALE', 'SALE', 'Ver SALE', 'Puede ver SALE', 1, 'sale.php', NULL, NULL, 'checkbox'),
(7, 'KONTAKT', 'KONTAKT', 'Ver KONTAKT', 'Puede ver KONTAKT', 1, 'kontakt.php', NULL, NULL, 'checkbox');

-- Insertar Roles Usuario
INSERT INTO `RolesUsuario` (`IdUserRol`, `RolId`, `UserRn`) VALUES
(1, 1, 'SMEL'),
(2, 2, 'SMEL'),
(3, 3, 'SMEL'),
(4, 4, 'SMEL');

-- Insertar Rol permisos
INSERT INTO `RolPermisos` (`Id`, `PermisoRn`, `IdRol`, `Valor`) VALUES
(1,'SESSION', 1, '60'),
(2,'SESSION', 2, '90'),
(3,'SESSION', 3, '26'),
(4,'SESSION', 4, '90'),
(7, 'HOME', 1, NULL),
(8,'GROSSHANDEL', 1, NULL),
(9, 'PRODUKTE', 1, NULL),
(10, 'SALE', 1, NULL),
(11,'KONTAKT', 1, NULL),
(12, 'HOME', 2, NULL),
(13,'GROSSHANDEL', 2, NULL),
(14, 'PRODUKTE', 2, NULL),
(15, 'SALE', 2, NULL),
(16,'KONTAKT', 2, NULL),
(17,'ADDPRODUCT', 2, NULL),
(18,'ADDCATEGORY', 2, NULL),
(19,'ADDCATEGORY', 1, NULL),
(20,'ADDPRODUCT', 1, NULL),
(21, 'HOME', 3, NULL),
(22, 'PRODUKTE', 3, NULL),
(23, 'SALE', 3, NULL),
(24,'KONTAKT', 3, NULL),
(25, 'HOME', 4, NULL),
(26,'GROSSHANDEL', 4, NULL),
(27, 'PRODUKTE', 4, NULL),
(28, 'SALE', 4, NULL),
(29,'KONTAKT', 4, NULL);



INSERT INTO `Permisos` (`Nombre`,`PermisoRn`, `permiso`, `descripcion`, `Pagina`, `Url`, `Titulo`, `Icono`, `Type`) VALUES
('ADMIN', 'SEEADMIN', 'ADMIN', 'Puede ver administrador', 1, 'subirCategoria.php', 'ADMIN', '', 'checkbox'),
('Categorias', 'SEECAT', 'Ver Categorias', 'Puede ver categorias', 1, 'subirCategoria.php', 'ADMIN', 'tag', 'checkbox'),
('Productos', 'SEEPROD', 'Ver Productos', 'Puede ver Productos', 1, 'subirProductos.php', 'ADMIN', 'bag', 'checkbox'),
('Recetas', 'SEERECET', 'Ver Recetas', 'Puede ver recetas', 1, 'subirResetas.php', 'ADMIN', 'receipt', 'checkbox'),
( '', 'EDITCAT', 'Editar Categorias', 'Puede editar Categorias', 0, '', 'ADMIN', '', 'checkbox'),
( '', 'ADDCAT', 'Agregar Categorias', 'Puede agregar Categorias', 0, '', 'ADMIN', '', 'checkbox'),
( '', 'DELCAT', 'Eliminar Categorias', 'Puede eliminar Categorias', 0, '', 'ADMIN', '', 'checkbox'),

( '', 'EDITPROD', 'Editar Productos', 'Puede editar Productos', 0, '', 'ADMIN', '', 'checkbox'),
( '', 'ADDPROD', 'Agregar Productos', 'Puede agregar Productos', 0, '', 'ADMIN', '', 'checkbox'),
( '', 'DELPROD', 'Eliminar Productos', 'Puede eliminar Productos', 0, '', 'ADMIN', '', 'checkbox'),


( 'Editar Home', 'EDITHOME', 'Editar Home', 'Puede editar Home', 1, 'editarIndex.php', 'ADMIN', 'pencil', 'checkbox'),
( 'Editar UNTERNEHMEN', 'EDITUNTERNEHMEN', 'Editar UNTERNEHMEN', 'Puede editar UNTERNEHMEN', 1, 'editarUNTERNEHMEN.php', 'ADMIN', 'pencil', 'checkbox'),
( 'Editar GROSSHANDEL', 'EDITGROSSHANDEL', 'Editar GROSSHANDEL', 'Puede editar GROSSHANDEL', 1, 'editarGROSSHANDEL.php', 'ADMIN', 'pencil', 'checkbox'),
( 'Editar SALE', 'EDITSALE', 'Editar SALE', 'Puede editar SALE', 1, 'editarSALE.php', 'ADMIN', 'pencil', 'checkbox'),

( '', 'EDITRECET', 'Editar Recetas', 'Puede editar Recetas', 0, '', 'ADMIN', '', 'checkbox'),
( '', 'ADDRECET', 'Agregar Recetas', 'Puede agregar Recetas', 0, '', 'ADMIN', '', 'checkbox'),
( '', 'DELRECET', 'Eliminar Recetas', 'Puede eliminar Recetas', 0, '', 'ADMIN', '', 'checkbox');


INSERT INTO `RolPermisos` (`PermisoRn`, `RolRn`, `Valor`) VALUES
('SEEADMIN', 'ADMIN', NULL),
('SEEADMIN', 'SYS', NULL),
('SEECAT', 'ADMIN', NULL),
('SEECAT', 'SYS', NULL),
('SEEPROD', 'ADMIN', NULL),
('SEEPROD', 'SYS', NULL),
('SEERECET', 'ADMIN', NULL),
('SEERECET', 'SYS', NULL),

('EDITCAT', 'SYS', NULL),
('EDITCAT', 'ADMIN', NULL),

('ADDCAT', 'ADMIN', NULL),
('ADDCAT', 'SYS', NULL),
('DELCAT', 'ADMIN', NULL),
('DELCAT', 'SYS', NULL),

('ADDPROD', 'ADMIN', NULL),
('DELPROD', 'ADMIN', NULL),
('ADDPROD', 'SYS', NULL),
('DELPROD', 'SYS', NULL),

('EDITRECET', 'SYS', NULL),
('EDITRECET', 'ADMIN', NULL),

('EDITHOME', 'SYS', NULL),
('EDITHOME', 'ADMIN', NULL),
('EDITUNTERNEHMEN', 'SYS', NULL),
('EDITUNTERNEHMEN', 'ADMIN', NULL),
('EDITGROSSHANDEL', 'SYS', NULL),
('EDITGROSSHANDEL', 'ADMIN', NULL),
('EDITSALE', 'SYS', NULL),
('EDITSALE', 'ADMIN', NULL),



('ADDRECET', 'ADMIN', NULL),
('DELRECET', 'ADMIN', NULL),
('ADDRECET', 'SYS', NULL),
('DELRECET', 'SYS', NULL);


CREATE TABLE Categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    precio DECIMAL(10, 2) NOT NULL,
    imagen VARCHAR(255) NOT NULL
);

CREATE TABLE Articulo (
    idDeProducto INT AUTO_INCREMENT PRIMARY KEY,
    nombreDeProducto VARCHAR(255) NOT NULL,
    imagenDeProducto VARCHAR(255) NOT NULL,
    precioNormal DECIMAL(10, 2) NOT NULL,
    precioMayorista DECIMAL(10, 2) NOT NULL,
    numeroDeEstrellas INT NOT NULL,
    descripcionDeProducto TEXT NOT NULL,
    coloresDisponiblesDeProducto JSON NOT NULL,
    stockDeProducto INT NOT NULL
);


CREATE TABLE Receta (
    idReceta INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(255) NOT NULL,
    Descripcion VARCHAR(255) NOT NULL,
    TiempoActividad INT,
    TiempoTotal INT,
    Pasos JSON,
    Ingredientes JSON
);


CREATE TABLE Home (
    id INT AUTO_INCREMENT PRIMARY KEY,
    VideoInicio VARCHAR(255) NOT NULL,
    VideoFinal VARCHAR(255) NOT NULL,
    TituloSeccion VARCHAR(255) NOT NULL,
    DescripcionSeccion TEXT NOT NULL

);

CREATE TABLE LogosHome (
   id INT AUTO_INCREMENT PRIMARY KEY,
   imagen VARCHAR(255) NOT NULL
);

CREATE TABLE CaracteristicasHome (
   id INT AUTO_INCREMENT PRIMARY KEY,
   Titulo VARCHAR (255),
   Descripcion VARCHAR(255)
);

CREATE TABLE Unternehmen (
    id INT AUTO_INCREMENT PRIMARY KEY,
   Fondo VARCHAR(255),
   FondoMobil VARCHAR(255)
);


CREATE TABLE ImagenesUnternehmen (
   id INT AUTO_INCREMENT PRIMARY KEY,
   imagen VARCHAR(255) NOT NULL
);

CREATE TABLE TextosUnternehmen (
   id INT AUTO_INCREMENT PRIMARY KEY,
   Titulo VARCHAR (255),
   Descripcion VARCHAR(255)
);

CREATE TABLE Grosshandel (
    id INT AUTO_INCREMENT PRIMARY KEY,
   Imagen VARCHAR(255),
Descripcion TEXT,
TituloSeccion1 TEXT,
TextoSeccion1 TEXT,
TituloSeccion2 TEXT,
TituloSeccion3 TEXT,
TituloSeccion4 TEXT,
TextoSeccion4 TEXT

);

CREATE TABLE CaracteristicasGrosshandel (
   id INT AUTO_INCREMENT PRIMARY KEY,
   Icono VARCHAR (255),
   Descripcion VARCHAR(255)
);

CREATE TABLE Caracteristicas2Grosshandel (
   id INT AUTO_INCREMENT PRIMARY KEY,
   Icono VARCHAR (255),
   Descripcion VARCHAR(255)
);

CREATE TABLE Sale (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Texto1 TEXT,
    Texto2 TEXT,
   Fondo VARCHAR(255)
);


CREATE TABLE ImagenesSale (
   id INT AUTO_INCREMENT PRIMARY KEY,
   imagen VARCHAR(255) NOT NULL
);