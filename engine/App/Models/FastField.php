<?php

class FastField {

	public function listarDadosAMF(FastFieldVO $dados = null) {

		$obQuery = new QueryManager();
		
		$columns = "";

		for ($i = 0; $i < getCounter($dados -> columns); $i++) {
			$columns .= $dados -> columns[$i] . ", ";
		}

		// remove a virgula
		//$columns = substr($columns, 0, strlen($columns) - 1);
		$columns .= " * "; // trás todos os campos
		
		$sqlFiltro = " SELECT {$columns} FROM {$obQuery->getSchema($dados->tabela)} 
		WHERE {$dados->campocodigo} = {$dados->codigo} AND reciclar = false";

		$obQuery -> selectDados($sqlFiltro);

		return $obQuery -> getObjetoDados();
	}

}
