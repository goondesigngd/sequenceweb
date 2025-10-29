<?php

class DadosAtleta extends ADAO
{

    const TURNO_ESCOLA_MANHA = 1;
    const TURNO_ESCOLA_TARDE = 2;
    const TURNO_ESCOLA_NOITE = 3;

    public function listarDadosAMF(DadosAtletaVO $dados = null)
    {
		$dados->mandatoryProp(array("codcadastro"));

		$this->sql = "SELECT * FROM {$this->getSchema("dadosatleta")} WHERE 1=1 AND codcadastro = {$dados->codcadastro} ";

		parent::select($this->sql);

		return parent::getObjetoDados();
    }

    public function inserirDadosAMF(DadosAtletaVO $dados)
    {

        $dados->mandatoryProp(array("codcadastro"));

        $this->setTable($this->getSchema("dadosatleta"));
        $this->setFieldAndValue("codcadastro", $dados->codcadastro, QueryManager::$tipo_number);
        $this->setReturningFields(array("coddadoatleta"));

        return $this->getNewCodeByInsert();

    }

    public function alterarDadosAMF(DadosAtletaVO $dados)
    {

        $this->setTable($this->getSchema("dadosatleta"));

        $this->setFieldAndValue("codposicaoatleta", $dados->codposicaoatleta, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codturmaatleta", $dados->codturmaatleta, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcategoriaatleta", $dados->codcategoriaatleta, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("nomeresponsavel", $dados->nomeresponsavel, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("nomeresponsavel2", $dados->nomeresponsavel2, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("escola", $dados->escola, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("telefoneescola", $dados->telefoneescola, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("turnoescola", $dados->turnoescola, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("peso", $dados->peso, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("altura", $dados->altura, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codnucleoesportivo", $dados->codnucleoesportivo, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("coddadoatleta", $dados->coddadoatleta, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(DadosAtletaVO $dados)
    {
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('dadosatleta')} WHERE coddadoatleta = {$dados->coddadoatleta} ");
    }

    
    public function insertNew(DadosAtletaVO $dados)
    {

        $this->lastOperation = QueryManager::$update_op;

        if (empty($dados->coddadoatleta)) {
            $dados->coddadoatleta = $this->inserirDadosAMF($dados)->coddadoatleta;
            $this->lastOperation = QueryManager::$insert_op;
        }

        $dados->mandatoryProp(array('coddadoatleta', 'codcadastro'));
        $this->alterarDadosAMF($dados);

        return $dados->coddadoatleta;
    }

    public function excluir(DadosAtletaVO $dados) {
        $dados->mandatoryProp(array("coddadoatleta"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("dadosatleta")}
									WHERE coddadoatleta = {$dados->coddadoatleta} ");
        //return $obQuery->getObjetoDados();
    }

    // Seleciona os atletas para o boot de uma avaliação coletiva 
    public function listarAtletasParaAvaliacaoColetiva(DadosAtletaVO $dados = null)
    {
        $dados->mandatoryProp(["codturmaatleta", "codcategoriaatleta"]);

        $this->sql = " SELECT * FROM {$this->getSchema('dadosatleta')} da 
                                INNER JOIN {$this->getSchema('cadastros')} c ON c.codcadastro = da.codcadastro 
                                WHERE da.codturmaatleta = {$dados->codturmaatleta} 
                                AND da.codcategoriaatleta = {$dados->codcategoriaatleta}
                                AND c.inativar = false ";

//dd($this->sql);

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    // Seleciona os dados para a ficha do atleta
    public function listarDadosFichaAtleta(DadosAtletaVO $dados = null)
    {
		$dados->mandatoryProp(array("codcadastro"));

		$this->sql = "SELECT da.*, 
                        pa.descricao AS posicao,
                        ca.descricao AS categoria,
                        ta.descricao AS turma,
                        c.nome AS nome,
                        c.datanascimento AS datanascimento,
                        c.observacoes,
                        c.codlojacadastro AS codloja,

                        (SELECT subform.telefone FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS telefone,
                        (SELECT subform.celular FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.celular is not null LIMIT 1) AS celular,
                        (SELECT subform.email FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.email is not null LIMIT 1) AS email,
                        (SELECT subform.emailnfe FROM {$this->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.emailnfe is not null LIMIT 1) AS emailnfe,
                        {$this->getSchema('retornaCpfCnpj(c.tipopessoa,c.codcadastro)')} as cpf,
                        {$this->getSchema('retornaRgIe(c.tipopessoa,c.codcadastro)')}  as rg

                        FROM {$this->getSchema("dadosatleta")} da 
                        LEFT JOIN {$this->getSchema("posicoesatleta")} pa ON pa.codposicaoatleta = da.codposicaoatleta 
                        LEFT JOIN {$this->getSchema("categoriasatleta")} ca ON ca.codcategoriaatleta = da.codcategoriaatleta 
                        LEFT JOIN {$this->getSchema("turmasatleta")} ta ON ta.codturmaatleta = da.codturmaatleta 
                        LEFT JOIN {$this->getSchema("cadastros")} c ON c.codcadastro = da.codcadastro 

                        WHERE da.codcadastro = {$dados->codcadastro} ";

		parent::select($this->sql);

		return parent::getObjetoDados();
    }

    public function listToReport(DadosAtletaVO $dados) {

        $this->sql = " SELECT
                c.nome AS nome,
                c.datanascimento AS datanascimento, 
                ca.descricao AS categoria,
                ta.descricao AS turma,
                pa.descricao AS posicao,
				da.*
				FROM {$this->getSchema("dadosatleta")} da
                LEFT JOIN {$this->getSchema("cadastros")} c ON c.codcadastro = da.codcadastro 
                LEFT JOIN {$this->getSchema("categoriasatleta")} ca ON ca.codcategoriaatleta = da.codcategoriaatleta 
                LEFT JOIN {$this->getSchema("turmasatleta")} ta ON ta.codturmaatleta = da.codturmaatleta 
                LEFT JOIN {$this->getSchema("posicoesatleta")} pa ON pa.codposicaoatleta = da.codposicaoatleta 
				WHERE c.inativar=false ";

        if (!empty($dados->codposicaoatleta)) {
            $this->sql .= " AND da.codposicaoatleta = {$dados->codposicaoatleta} ";
        }

        if (!empty($dados->codturmaatleta)) {
            $this->sql .= " AND da.codturmaatleta = {$dados->codturmaatleta} ";
        }

        if (!empty($dados->codcategoriaatleta)) {
            $this->sql .= " AND da.codcategoriaatleta = {$dados->codcategoriaatleta} ";
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND c.codlojacadastro = {$dados->codloja} ";
        }

        $this->sql .= " ORDER BY nome ASC, categoria ASC, turma ASC, posicao ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}
