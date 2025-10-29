<?php

class QueryExecute extends ADAO {

	public function listarDadosAMF(QueryExecuteVO $dados) {

		parent::select($dados -> query);

		return parent::getObjetoDados();
	}

}
