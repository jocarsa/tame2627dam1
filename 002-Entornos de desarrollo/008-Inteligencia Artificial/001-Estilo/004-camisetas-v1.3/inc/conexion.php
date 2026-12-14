<?php
//////////////////// INICIAMOS LA SESIÓN Y CONECTAMOS CON SQLITE ////////////////////
session_start();
$db=new PDO('sqlite:'.(getenv('SHOP_DB') ?: __DIR__.'/../camisetas.sqlite'));
$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA foreign_keys=ON; PRAGMA busy_timeout=5000');
//////////////////// CREAMOS LAS TABLAS SI NO EXISTEN ////////////////////
$db->exec("
  CREATE TABLE IF NOT EXISTS products(id INTEGER PRIMARY KEY,name TEXT,category TEXT,description TEXT,price INTEGER, image TEXT,active INTEGER DEFAULT 1);
  CREATE TABLE IF NOT EXISTS variants(id INTEGER PRIMARY KEY,product INTEGER REFERENCES products(id),size TEXT,color TEXT,stock INTEGER,UNIQUE(product,size,color));
  CREATE TABLE IF NOT EXISTS users(id INTEGER PRIMARY KEY,email TEXT UNIQUE,password TEXT,name TEXT,admin INTEGER DEFAULT 0);
  CREATE TABLE IF NOT EXISTS orders(id INTEGER PRIMARY KEY,user INTEGER REFERENCES users(id),address TEXT,total INTEGER,status TEXT DEFAULT 'Pendiente',created TEXT DEFAULT CURRENT_TIMESTAMP);
  CREATE TABLE IF NOT EXISTS items(id INTEGER PRIMARY KEY,order_id INTEGER REFERENCES orders(id),name TEXT,size TEXT,color TEXT,price INTEGER,qty INTEGER);
  CREATE TABLE IF NOT EXISTS settings(key TEXT PRIMARY KEY,value TEXT);
  INSERT OR IGNORE INTO settings VALUES('name','CAMISETA.');
");
