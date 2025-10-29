<?php

// class teste, preparando seuquence para um front-end HTML

class ClassesConversions {

	private $_data_request = null;
	private $_array_collections = null;

	public function getDataRequest() {
		$this -> _data_request = file_get_contents('php://input');

		if (!empty($this -> _data_request)) {
			return $this -> _data_request = json_decode($this -> _data_request);
		}
		return false;
	}

	public function setClass($class, $method_name, $map = null, $params = null) {

		if ($class == "") {
			throw new Exception("Necessário informar uma classe");
		}

		if (!class_exists($class)) {
			throw new Exception("Classe: $class nao existe");
		}

		$instance_class = new $class();

		if (!method_exists($instance_class, $method_name)) {
			throw new Exception("Metodo: $method_name nao existe na classe: " . $class);
		}

		// valida DT Object
		if (is_null($map)) {
			$map .= "VO";
			if (!class_exists($map)) {
				throw new Exception("Classe: $map nao existe");
			}
		}

		$instance_class_map = new $map();

		//var_dump($instance_class_map);
		//exit ;
		if (is_null($params)) {
			$this -> getDataRequest();
			$params = $this -> _data_request;
		}

		foreach ($params as $key => $value) {
			$instance_class_map -> $key = $value;
		}

		//$obGeraSession = new GeraTxtSession();
		//$servidorVO = $obGeraSession -> getSessionServidor($instance_class_map -> codempresa);

		//$obQuery = new QueryManager($servidorVO);

		$this -> _array_collections = $instance_class -> $method_name($instance_class_map);

	}

	public function getDataResponse() {

		return json_encode($this -> _array_collections);

	}

	public function handle() {

		return $this -> getDataResponse();
	}

}
