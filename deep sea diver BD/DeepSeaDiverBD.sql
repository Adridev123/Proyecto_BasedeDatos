create database deep;

use deep;

create table Objetos(
IDObjeto int primary key auto_increment not null,
Nombre varchar(30),
Costo int(10),
Rareza enum("Comun", "Raro", "Epico", "Legendario")
);

create table Inventario(
IDJugador int,
IDObjeto int,
Cantidad int,

primary key (IDJugador, IDObjeto),
foreign key (IDJugador) references Jugadores(IDJugador),
foreign key (IDObjeto) references Objetos(IDObjeto)
);

create table Jugadores(
IDJugador int primary key auto_increment not null,
Usuario varchar(25),
Dinero int(10),
Nivel float(10)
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
Nombre int(2),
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
IDDescubrimiento int,
foreign key(IDJugador) references Jugadores(IDJugador),
foreign key(IDDescubrimiento) references Descubrimientos(IDDescubrimiento),
ProfundidadFinal int(4)
);

create table Sesiones(
IDSesion int primary key auto_increment not null,
IDProgresoFinal int,
foreign key(IDProgresoFinal) references ProgresoFinal(IDProgresoFinal),
IDDificultad int,
Fecha date
);