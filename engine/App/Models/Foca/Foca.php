<?php

class Foca extends ADAO {


	/**
	 * Insert or update data into table clientes
	 */
	public function insert(FocaVO $dados) {


		$conexaoFoca = ConexaoFoca::getConnection();
		$conexaoFoca -> listCustomer($conexaoFocaVO);
	
	}

	

}
