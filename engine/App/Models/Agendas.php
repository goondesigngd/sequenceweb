<?php

class Agendas extends ADAO{
	
	public function listarDadosAMF(AgendasVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$sqlFiltro = "
				SELECT a.* FROM {$obQuery->getSchema('v_agendas')} a WHERE 1=1 ";
		
		if (! empty ( $dados->tipoagenda )) {
			$sqlFiltro .= " AND a.tipoagenda = {$dados->tipoagenda} ";
		}
		
		if (! empty ( $dados->codcolaborador )) {
			$sqlFiltro .= " AND a.codcolaborador = {$dados->codcolaborador} ";
		}
		
		if (! empty ( $dados->lojasVO->codloja )) {
			$sqlFiltro .= " AND a.codloja = {$dados->lojasVO->codloja} ";
		}
		
		if (! empty ( $dados->cadastrosVO->codcadastro )) {
			$sqlFiltro .= " AND a.codcadastro = {$dados->cadastrosVO->codcadastro} ";
		}
		
		if (! empty ( $dados->situacao )) {
			$sqlFiltro .= " AND a.situacao = {$dados->situacao} ";
		}
		
		if (! empty ( $dados->codmodulo )) {
			$sqlFiltro .= " AND a.codmodulo = {$dados->codmodulo} ";
		}
		
		if (! empty ( $dados->modulo )) {
			$sqlFiltro .= " AND a.modulo = {$dados->modulo} ";
		}
		
		if (! empty ( $dados->dataagendainicial )) {
			$sqlFiltro .= " AND a.dataagenda >=  {$dados->dataagendainicial} ";
		}
		
		if (! empty ( $dados->dataagendafinal )) {
			$sqlFiltro .= " AND a.dataagenda <= {$dados->dataagendafinal} ";
		}
		
		$sqlFiltro .= " ORDER BY a.dataagenda, a.codagenda  DESC ";
		
		$obQuery->selectDados ( $sqlFiltro );
		
		return $obQuery->getObjetoDados ();
	}
	
	// relatorio projetos situa��o
	public function relatorioAgedamentosProjetos(FiltroAgendamentoProjetosVO $dados = null) {
		
		$obQuery = new QueryManager ();
		
		$sqlFiltro = "
			SELECT
			COALESCE(f.razao,'sem informacao') AS razao,
			a.*
			FROM {$obQuery->getSchema('agendas')} a
			LEFT JOIN {$obQuery->getSchema('fornecedores')} f 	ON f.codfornecedor = a.codcolaborador
			LEFT JOIN {$obQuery->getSchema('projetos')} p 		ON p.codprojeto = a.codmodulo
			WHERE a.reciclar = false
			AND a.modulo = 1 ";
		
		/*
		if(!empty($dados->codcolaborador)){
			$sqlFiltro .=" AND posicao = {$dados->posicao} ";	
		}

		if(!empty($dados->codcliente)){
			$sqlFiltro .=" AND p.codcliente = {$dados->codcliente}";
		}
		
		if(!empty($dados->codloja)){
			$sqlFiltro .=" AND p.codloja = {$dados->codloja}";
		}
		
		if(!empty($dados->codcolaborador)){
			$sqlFiltro .=" AND ep.codcolaborador = {$dados->codcolaborador} ";	
		}		
		
		if(!empty($dados->datainclusaoinicial)){
			$sqlFiltro .=" AND p.datainclusao >= {$dados->datainclusaoinicial} ";	
		}		
		
		if(!empty($dados->datainclusaofinal)){
			$sqlFiltro .=" AND p.datainclusao <= {$dados->datainclusaofinal} ";	
		}				
		
		$sqlFiltro .="
			GROUP BY p.codprojeto,p.valortotalambientes ";
		
		$sqlFiltro .="
			ORDER BY {$dados->ordenacao} ";		
		*/
		$obQuery->selectDados ( $sqlFiltro );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function inserirDadosAMF(AgendasVO $dados = NULL) {
		$obQuery = new QueryManager ();
		
		$obQuery->setSqlVerificaRegistroPerdido ( "SELECT MIN(codagenda) AS proximocodigo 
												FROM {$obQuery->getSchema('agendas')}  a
												WHERE a.descricao is null
												AND codagenda is null 
												AND a.reciclar = true " );
		
		$obQuery->setSqlGeraProximoCodigo ( " 	INSERT INTO {$obQuery->getSchema('agendas')} (
            									codagenda, descricao)
    											VALUES (null,null) " );
		
		$obQuery->setSqlRecuperaProximoCodigo ( "	SELECT (COALESCE(MAX(codagenda),0)) AS proximocodigo 
												FROM {$obQuery->getSchema('agendas')}  " );
		
		return $obQuery->getCodigoRegistro ();
	}
	
	public function alterarDadosAMF(AgendasVO $dados) {
		
		$obQuery = new QueryManager ();
		
		@$dados->datacadastro = date ( 'Y-m-d' );
		$dados->descricao = TrataCaracteres::caracteresParaBanco ( $dados->descricao );
		
		$obQuery->updateDados ( " 
									UPDATE {$obQuery->getSchema('agendas')}  SET 
									codmodulo 		= {$dados->codmodulo},
									codcolaborador 	= {$dados->codcolaborador},
									datacadastro 	= '{$dados->datacadastro}', 
									dataagenda 		= {$dados->dataagenda},
									hora 			= {$dados->hora}, 
									tipoagenda 		= {$dados->tipoagenda}, 
									situacao 		= {$dados->situacao}, 
									descricao 		= '{$dados->descricao}',
									modulo 			= '{$dados->modulo}',
									reciclar 		=  false
									WHERE codagenda = {$dados->codagenda}  
				" );
		
		return $obQuery->getObjetoDados ();
	}
	
	public function deletarDadosAMF(AgendasVO $dados = NULL) {
		
		$obQuery = new QueryManager ();
		$obQuery->deleteDados ( "
									DELETE FROM {$obQuery->getSchema('agendas')}  
									WHERE codagenda = {$dados->codagenda}
									AND codcolaborador = {$dados->codcolaborador} 
									AND modulo = {$dados->modulo}
									" );
		
		return $obQuery->getObjetoDados ();
	
	}

	public function listToReport(AgendasFilterVO $dados = null) {
		$this->sql = "SELECT (SELECT razao FROM ". $this->getSchema('fornecedores') . " WHERE codfornecedor = a.codcolaborador) AS colaboradores, "
		. "(CASE WHEN (a.modulo=1) THEN (SELECT c.nome FROM ". $this->getSchema('projetos') . " p INNER JOIN ". $this->getSchema('cadastros') . " c "
		. "ON p.codcliente = c.codcadastro WHERE p.codprojeto = a.codmodulo) "
		. "WHEN (a.modulo=2) THEN (SELECT c.nome FROM ". $this->getSchema('contratos') . " cont INNER JOIN ". $this->getSchema('cadastros') . " c " 
		. "ON cont.codcliente = c.codcadastro WHERE cont.codcontrato = a.codmodulo) "
		. "ELSE 'sem vinculo' END ) AS cliente, "
		. "a.* FROM ". $this->getSchema('agendas') . " a WHERE 1=1 ";

		if(!is_null($dados->codcolaborador)) {
			$this->sql .= " AND a.codcolaborador = " . $dados->codcolaborador;
		}

		if(!is_null($dados->tipoagenda)) {
			$this->sql .= " AND a.tipoagenda = " . $dados->tipoagenda;
		}
		
		$this->sql .= " ORDER BY a.modulo ASC, a.dataagenda  ASC ";
		parent::select($this->sql);
		return parent::getObjetoDados();
	}
}