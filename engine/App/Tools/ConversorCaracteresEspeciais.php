<?php

class ConversorCaracteresEspeciais {
	
	private $texto;
	/**
	 * @return the $texto
	 */
	public function getTexto() {
		return $this->texto;
	}
	
	/**
	 * @param field_type $texto
	 */
	public function setTexto($texto) {
		$this->texto = htmlentities ( $texto );
	}

}