drop database if exists deep;

create database deep;

use deep;

create table Objetos(
IDObjeto int primary key auto_increment not null,
Nombre varchar(30),
Costo decimal(10, 2),
Rareza enum("Comun", "Raro", "Epico", "Legendario")
);

create table Jugadores(
IDJugador int primary key auto_increment not null,
Usuario varchar(25),
Dinero decimal(10, 2),
Nivel float(10)
);

create table Inventarios(
IDJugador int,
IDObjeto int,
primary key (IDJugador, IDObjeto),
Cantidad int(10),
foreign key (IDJugador) references Jugadores(IDJugador),
foreign key (IDObjeto) references Objetos(IDObjeto)
);

create table Zonas(
IDZona int primary key auto_increment not null,
Nombre varchar(30),
ProfundidadInicial int(10),
ProfundidadFinal int(10)
);

create table Enemigos(
IDEnemigo int primary key auto_increment not null,
IDZona int not null,
Nombre varchar(30),
Vida int(6),
Descripcion text,
Danio int(3),
foreign key (IDZona) references Zonas(IDZona)
);

create table Descubrimientos(
IDDescubrimiento int primary key auto_increment not null,
IDEnemigo int,
foreign key(IDEnemigo) references Enemigos(IDEnemigo)	
);

create table ProgresoFinal(
IDProgresoFinal int primary key auto_increment not null,
IDJugador int,
foreign key(IDJugador) references Jugadores(IDJugador),
IDDescubrimiento int,
foreign key(IDDescubrimiento) references Descubrimientos(IDDescubrimiento),
ProfundidadFinal int(10)
);

create table Sesiones(
IDSesion int primary key auto_increment not null,
IDProgresoFinal int,
foreign key(IDProgresoFinal) references ProgresoFinal(IDProgresoFinal),
Dificultad enum("Facil", "Medio", "Dificil"),
Fecha date
);

USE deep;

INSERT INTO Objetos (Nombre, Costo, Rareza) VALUES
('Poción de Vida', 50.00, 'Comun'),
('Linterna de Cobre', 120.50, 'Comun'),
('Arpón Reforzado', 350.75, 'Raro'),
('Tanque de Oxígeno Extra', 1250.00, 'Epico'),
('Reliquia del Abismo', 5000.99, 'Legendario');

INSERT INTO Jugadores (Usuario, Dinero, Nivel) VALUES
('BuzoAlpha', 450.50, 5.5),
('Marina99', 2300.00, 14.2),
('CapitanNemo', 8500.75, 28.0),
('NovatoSub', 100.00, 1.0);

INSERT INTO Inventarios (IDJugador, IDObjeto, Cantidad) VALUES
(1, 1, 5),
(1, 2, 1),
(2, 3, 1),
(2, 4, 2),
(3, 5, 1),
(4, 1, 2);

INSERT INTO Zonas (Nombre, ProfundidadInicial, ProfundidadFinal) VALUES
('Arrecife Superficial', 0, 100),
('Cueva Bioluminiscente', 101, 500),
('Fosa de las Marianas', 501, 1500),
('Núcleo Volcánico', 1501, 3000);

INSERT INTO Enemigos (IDZona, Nombre, Vida, Descripcion, Danio) VALUES
(1, 'Medusa Eléctrica', 1, 'rapido',1),
(1, 'Cangrejo Gigante', 2,'lento pero fuerte',1),
(2, 'Anguila Abisal', 1,'lento',1),
(3, 'Calamar Colosal', 2,'reflejos buenos menos posibilidad de ganar',1),
(4, 'Leviatán de Magma', 3,'rapido con buenos reflejos ultra fuerte',2);

INSERT INTO Descubrimientos (IDEnemigo) VALUES
(1),
(2),
(3),
(4),
(5);

INSERT INTO ProgresoFinal (IDJugador, IDDescubrimiento, ProfundidadFinal) VALUES
(1, 2, 95),
(2, 3, 480),
(3, 5, 2450),
(4, 1, 40);

INSERT INTO Sesiones (IDProgresoFinal, Dificultad, Fecha) VALUES
(1, 'Facil', '2026-11-28'),
(2, 'Medio', '2026-11-29'),
(3, 'Dificil', '2026-11-30'),
(4, 'Facil', '2026-12-01');


Delimiter //
create procedure BuscarRareza(IN r varchar(30))
Begin
	select Jugadores.Usuario, max(Inventarios.Cantidad) from Jugadores
    join Inventarios on Jugadores.IDJugador = Inventarios.IDJugador
    join Objetos on Inventarios.IDObjeto = Objetos.IDObjeto
    where r = Objetos.Rareza
    group by Usuario;
End //
Delimiter ;

call BuscarRareza("Epico");
