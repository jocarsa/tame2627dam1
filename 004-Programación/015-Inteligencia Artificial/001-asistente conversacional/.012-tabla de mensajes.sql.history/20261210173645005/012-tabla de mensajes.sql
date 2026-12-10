CREATE TABLE "mensajes" (
	"id"	INTEGER,
	"emisor"	TEXT,
	"fecha"	TEXT,
	"mensaje"	TEXT,
	"id_conversacion"	INTEGER,
	PRIMARY KEY("id" AUTOINCREMENT)
);

CREATE TABLE "conversaciones" (
	"id"	INTEGER,
	"nombre"	TEXT,
	"fecha"	TEXT,
	PRIMARY KEY("id" AUTOINCREMENT)
);