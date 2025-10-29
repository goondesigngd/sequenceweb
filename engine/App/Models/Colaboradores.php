<?php

class Colaboradores extends ADAO
{

    public function listarDadosAMF(FornecedoresVO $dados = null)
    {

        $obQuery = new QueryManager();

        $sqlFiltro = "
			SELECT
			(
			 SELECT COUNT(codfornecedor) FROM {$obQuery->getSchema('fornecedores')}  f
			 JOIN {$obQuery->getSchema('grupocolaboradores')}  gc ON gc.codgrupocolaborador = f.codgrupocolaborador
			 WHERE colaborador = true
			 AND gc.tipocolaborador = 1
			 AND f.inativar = false
			) AS contavendedores,
			 f.*,
			 gc.descricao AS descgrupocolab
			 FROM {$obQuery->getSchema('fornecedores')} f
			 JOIN {$obQuery->getSchema('grupocolaboradores')} gc ON gc.codgrupocolaborador = f.codgrupocolaborador
			 WHERE colaborador = true ";

        //$sqlFiltro .= $this->stringFiltros($dados);

        $obQuery->selectDados($sqlFiltro);

        return $obQuery->getObjetoDados();
    }

    public function listToExport(FornecedoresVO $dados = null)
    {

        $this->sql = " SELECT * FROM {$this->getSchema("fornecedores")}
		WHERE colaborador = true ";

        $this->sql .= " ORDER BY razao ASC";
//$sqlFiltro .= $this->stringFiltros($dados);

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    private function stringFiltros(FornecedoresVO $dados = null)
    {
        /*
    $sqlFiltro = '';
    // FILTROS
    if(!empty($dados->codcadastro)){
    $sqlFiltro .= "AND c.codcadastro = {$dados->codcadastro} ";
    }
    if(!empty($dados->tipopessoa)){
    $sqlFiltro .= "AND c.tipopessoa  = {$dados->tipopessoa} ";
    }
    if(!empty($dados->tipocadastro)){
    $sqlFiltro .= "AND c.tipocadastro = {$dados->tipocadastro} ";
    }
    if(!empty($dados->nome)){
    $sqlFiltro .= "AND c.nome ILIKE '%{$dados->nome}%' ";
    }
    if(!empty($dados->fantasia)){
    $sqlFiltro .= "AND c.fantasia ILIKE '%{$dados->fantasia}%' ";
    }
    if(!empty($dados->estadocivil)){
    $sqlFiltro .= "AND c.estadocivil = {$dados->estadocivil} ";
    }
    if(!empty($dados->sexo)){
    $sqlFiltro .= "AND c.sexo = {$dados->sexo} ";
    }
    if(!empty($dados->codindicacao)){
    $sqlFiltro .= "AND c.codindicacao = {$dados->codindicacao} ";
    }
    if(!empty($dados->codprofissao)){
    $sqlFiltro .= "AND c.codprofissao = {$dados->codprofissao} ";
    }
    if(!empty($dados->perfil)){
    $sqlFiltro .= "AND c.perfil = {$dados->perfil} ";
    }

    return $sqlFiltro .= " ORDER BY c.nome ASC";
     */

    }

    public function inserirDadosAMF(FornecedoresVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codfornecedor) AS proximocodigo
												 FROM  {$obQuery->getSchema('fornecedores')} c
												 WHERE c.razao is null
												 AND c.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	 INSERT INTO {$obQuery->getSchema('fornecedores')}(codfornecedor)
    											 VALUES (null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	 SELECT (COALESCE(MAX(codfornecedor),0)) AS proximocodigo
												 FROM {$obQuery->getSchema('fornecedores')} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(FornecedoresVO $dados)
    {

        $obQuery = new QueryManager();

        $obQuery->updateDados(" UPDATE {$obQuery->getSchema('fornecedores')} SET
									codgrupocolaborador		= {$dados->codgrupocolaborador},
									razao					='{$dados->razao}',
									fantasia				='{$dados->fantasia}',
									estadocivil				= {$dados->estadocivil},
									sexo					= {$dados->sexo},
									fone					='{$dados->fone}',
									fax						='{$dados->fax}',
									cel						='{$dados->celular}',
									email					='{$dados->email}',
									cnpj					='{$dados->cnpj}',
									ie						='{$dados->ie}',
									endereco				='{$dados->endereco}',
									numero					='{$dados->numero}',
									complemento				='{$dados->complemento}',
									cep						='{$dados->cep}',
									codpais					= {$dados->codpais},
									codestado				= {$dados->codestado},
									codcidade				= {$dados->codcidade},
									codbairro				= {$dados->codbairro},
									codregiao				= {$dados->codregiao},
									nascionalidade			='{$dados->nascionalidade}',
									naturalidade			='{$dados->naturalidade}',
									observacoes				='{$dados->observacoes}',
									datanascimento			= {$dados->datanascimento},
									colaborador				= {$dados->colaborador},
									funcionario				= {$dados->funcionario},
									fornecedor				= {$dados->fornecedor},
									transportadora			= {$dados->transportadora},
									comissao				= {$dados->comissao},
									inativar 				= {$dados->inativar},
									marca 					= {$dados->marca},
									reciclar				= false
									WHERE codfornecedor	={$dados->codfornecedor}
				");

        return $obQuery->getObjetoDados();
    }

    public function deletarDadosAMF(FornecedoresVO $dados = null)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados("
									DELETE FROM {$obQuery->getSchema('fornecedores')}
									WHERE codfornecedor 	= {$dados->codfornecedor}
									");
        return $obQuery->getObjetoDados();

    }
}
