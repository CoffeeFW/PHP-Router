<?php

class ProductController {
	//el ? en el id es porque puede ser null
	public function processRequest(string $method, ?string $id): void
	{
		if($id){
			$this->processResourceRequest($method, $id);
		}else{
			$this->processCollectionRequest($method);
		}
		
	}

	//para procesar en metodos separados los requests, este para procesar algun producto en 
	//especifico como /producst/123, get, put/patch, delete	
	private function processResourceRequest(string $method, string $id): void 
	{
		
	}
	
	//para las rutas de post y get de /products
	private function processCollectionRequest(string $method): void 
	{
		switch($method){
		case "GET": 
			echo json_encode(["id" => 123]);
			break;
		}
		
	}
	
}
