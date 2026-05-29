<?php
	$dsn = "mysql:host=localhost;dbname=sistema_clientes;charset=utf8";
	$user = "root";
	$pass = "";
	$opciones = [
					PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
					PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
				];

	try {
		$pdo = new PDO($dsn,$user,$pass,$opciones);
	} catch (Exception $e) {
		echo "Error en la conexion: " . $e->getMessage();
	}