drop database if exists Consecionario;
create database Consecionario character set utf8mb4;
use Consecionario;

create table Modelos(
IDModelo int primary key auto_increment not null,
Color varchar(20),
Nombre varchar(30)
);

create table Marcas(
IDMarca int primary key auto_increment not null,
IDModelo int,
foreign key(IDModelo) references Modelos(IDModelo),
Nombre varchar(30)
);

create table Piezas(
IDPieza int primary key auto_increment not null,
IDMarca int,
foreign key(IDMarca) references Marcas(IDMarca),
IDModelo int,
foreign key(IDModelo) references Modelos(IDModelo),
Nombre varchar(50),
Stock int,
Precio decimal(12,2)
);

create table Provincias(
IDProvincia int primary key auto_increment not null,
Nombre varchar(50)
);

create table Contactos(
IDContacto int primary key auto_increment not null,
Telefono varchar(20),
Gmail varchar(60)
);

create table Seguros(
IDSeguro int primary key auto_increment not null,
Costo decimal(12,2),
Nivel enum("Bajo", "Alto", "Medio")
);

create table Consecionarios(
IDConsecionario int primary key auto_increment not null,
Nombre varchar(40),
Direccion varchar(80),
Horario varchar(100),
IDProvincia int,
foreign key(IDProvincia) references Provincias(IDProvincia),
IDContacto int,
foreign key(IDContacto) references Contactos(IDContacto)
);

create table Empleados(
IDEmpleado int primary key auto_increment not null,
IDConsecionario int,
foreign key(IDConsecionario) references Consecionarios(IDConsecionario),
Nombre varchar(30),
Apellido varchar(30)
);

create table Usuarios (
IDUsuario int primary key auto_increment,
Nombre varchar(50) not null,
Contrasenia varchar(255) not null,
Foto varchar(255) default null,
correo varchar(255) not null
);

create table Clientes(
IDCliente int primary key auto_increment not null,
Nombre varchar(50),
Apellido varchar(30),
IDUsuario int,
foreign key(IDUsuario) references Usuarios(IDUsuario)
);

create table Coches(
IDCoche int primary key auto_increment not null,
IDMarca int,
foreign key(IDMarca) references Marcas(IDMarca),
IDConsecionario int,
foreign key(IDConsecionario) references Consecionarios(IDConsecionario),
IDEmpleado int,
foreign key(IDEmpleado) references Empleados(IDEmpleado),
Matricula varchar(10),
Precio decimal(12,2)
);

create table PruebasDeManejo(
IDPruebaDeManejo int primary key auto_increment not null,
IDCliente int,
foreign key(IDCliente) references Clientes(IDCliente),
IDCoche int,
foreign key(IDCoche) references Coches(IDCoche),
IDEmpleado int,
foreign key(IDEmpleado) references Empleados(IDEmpleado),
Fecha date,
Duracion varchar(30)
);

create table FormasDePago(
IDFormaDePago int primary key auto_increment not null,
Tipo enum("Debito", "Credito", "Efectivo")
);

create table Permutaciones(
IDPermutacion int primary key auto_increment not null,
IDCliente int,
foreign key(IDCliente) references Clientes(IDCliente),
IDCocheNuevo int,
foreign key(IDCocheNuevo) references Coches(IDCoche),
IDCocheUsado int,
foreign key(IDCocheUsado) references Coches(IDCoche),
MontoAdicional decimal(12,2)
);

CREATE TABLE Compras (
IDCompra INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
IDCliente INT,
IDCoche INT,
IDPieza INT,
IDPermutacion INT,
IDFormaDePago INT,
IDSeguro INT,
Fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
Total DECIMAL(12,2),
FOREIGN KEY(IDCliente) REFERENCES Clientes(IDCliente),
FOREIGN KEY(IDCoche) REFERENCES Coches(IDCoche),
FOREIGN KEY(IDPieza) REFERENCES Piezas(IDPieza),
FOREIGN KEY(IDPermutacion) REFERENCES Permutaciones(IDPermutacion),
FOREIGN KEY(IDFormaDePago) REFERENCES FormasDePago(IDFormaDePago),
FOREIGN KEY(IDSeguro) REFERENCES Seguros(IDSeguro)
);

create table Envios(
IDEnvio int primary key auto_increment not null,
IDConsecionario int,
foreign key(IDConsecionario) references Consecionarios(IDConsecionario),
IDCompra int,
foreign key(IDCompra) references Compras(IDCompra),
Costo decimal(12,2),
FechaSalida date,
FechaLLegada date,
Estado enum("Entregado", "Cancelado", "Atrasado", "En viaje")
);

-- =====================  DATOS INICIALES  =====================

insert into Modelos (Color, Nombre) values ("Blanco", "Corolla"), ("Rojo", "Yaris Hatchback");

-- Cada marca queda asociada a un modelo (así está en tu diseño original)
insert into Marcas (IDModelo, Nombre) values (1, "Toyota"), (2, "Toyota");

insert into Piezas (IDMarca, IDModelo, Nombre, Stock, Precio) values
(1, 1, "Filtro de aceite",               42,  18500),
(1, 1, "Filtro de aire",                 30,  27000),
(1, 1, "Pastillas de freno delanteras",  15,  92000),
(1, 1, "Batería 12V",                     5, 185000),
(2, 2, "Filtro de aceite",               38,  16900),
(2, 2, "Bujías (juego x4)",              20,  64000),
(2, 2, "Limpiaparabrisas (par)",          3,  31000),
(2, 2, "Pastillas de freno delanteras",  12,  84000);

insert into Provincias (Nombre) values ("Ciudad Autónoma de Buenos Aires");

insert into Contactos (Telefono, Gmail) values
("(011) 4555-3120", "chacarita@feramotors.com.ar"),
("(011) 4433-7841", "caballito@feramotors.com.ar"),
("(011) 4312-9058", "puertomadero@feramotors.com.ar");

insert into Consecionarios (Nombre, Direccion, Horario, IDProvincia, IDContacto) values
("Fera Chacarita",     "Av. Federico Lacroze 3150, Chacarita",       "Lunes a viernes de 9 a 19 h - Sábados de 9 a 13 h",   1, 1),
("Fera Caballito",     "Av. Rivadavia 5120, Caballito",              "Lunes a viernes de 9 a 19 h - Sábados de 9 a 13 h",   1, 2),
("Fera Puerto Madero", "Av. Alicia Moreau de Justo 1150, Puerto Madero", "Lunes a viernes de 10 a 20 h - Sábados de 10 a 14 h", 1, 3);

insert into Empleados (IDConsecionario, Nombre, Apellido) values
(1, "Lucas", "Pérez"),  (1, "Marina", "Gómez"),
(2, "Julián", "Rossi"), (2, "Carla", "Díaz"),
(3, "Tomás", "Silva"),  (3, "Paula", "Ruiz");

insert into Seguros (Costo, Nivel) values (150000, "Bajo"), (280000, "Medio"), (450000, "Alto");

insert into FormasDePago (Tipo) values ("Debito"), ("Credito"), ("Efectivo");

-- Coches nuevos en venta (IDMarca, IDConsecionario, IDEmpleado, Matricula, Precio)
insert into Coches (IDMarca, IDConsecionario, IDEmpleado, Matricula, Precio) values
(1, 1, 1, "AG101AA", 38000000),
(1, 2, 3, "AG102BB", 38500000),
(1, 3, 5, "AG103CC", 39000000),
(2, 1, 2, "AG201DD", 28000000),
(2, 2, 4, "AG202EE", 28500000),
(2, 3, 6, "AG203FF", 29000000);
