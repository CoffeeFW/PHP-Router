<?php

//para poder utilizar la clases 
declare(strict_types=1);

//funcion para hacer require automaticamente de las clases
spl_autoload_register(function ($class) {
	require __DIR__ . "/src/$class.php";
});	

//var_dump($_SERVER["REQUEST_URI"]);
$parts = explode("/", $_SERVER["REQUEST_URI"]);

//debug para ver los valores (ruta)
print_r($parts);

//Verificamos que la ruta sea la correcta
if($parts[2] != "products"){
	http_response_code(404);
	exit;
}

$id = $parts[3] ?? null;

//llammamos al metodo dentro de la clase productController, esto instanciando un objeto

$controller = new ProductController;

$controller->processRequest($_SERVER["REQUEST_METHOD"], $id);

