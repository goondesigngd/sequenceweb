<?php

class SequenceException extends Exception {

	// Redefine a exceção de forma que a mensagem não seja opcional
	public function __construct($message, $code = 0, Exception $previous = null) {
		// código

		// garante que tudo está corretamente inicializado
		parent::__construct( $message, $code, $previous);
	}

	public function setErros($class, $function) {

		$obErro = new GeraLogErros();
		$loja = isset(ConexaoPadrao::getClienteFoca() -> codlojafoca) ? ConexaoPadrao::getClienteFoca() -> codlojafoca : "";
		$razao = isset(ConexaoPadrao::getClienteFoca() -> razao) ? ConexaoPadrao::getClienteFoca() -> razao : "";
		$obErro -> writeExceptionsErrors($loja, $razao, $class, $function, $this -> getMessage());

	}

}
