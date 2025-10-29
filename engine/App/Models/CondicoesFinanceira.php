<?php

class CondicoesFinanceira extends ADAO
{

    public function listarDadosAMF(CondicoesFinanceirasVO $dados = null)
    {
        $this->sql = "SELECT
							c.codcondicaofinanceira as id,
							c.*,
							f.descricao AS financeira,
							f.tipo,
                            (f.descricao||' > '||c.descricao) as condicaocompleta
							FROM {$this->getSchema('condicoesfinanceiras')} c
							LEFT JOIN {$this->getSchema('financeiras')} f ON c.codfinanceira = f.codfinanceira
							WHERE c.reciclar 	= false
							AND f.inativar 		= false ";

        if (!empty($dados->codcondicaofinanceira)) {
            $this->sql .= " AND c.codcondicaofinanceira = {$dados->codcondicaofinanceira} ";
        }

        if (!empty($dados->codfinanceira)) {
            $this->sql .= " AND c.codfinanceira = {$dados->codfinanceira} ";
        }

        // if (!empty($dados->codfornecedor) && ($this->getValParamForceFalse("condicoespagamentonorepresentante") == "S")) {
        if (!empty($dados->codfornecedor)) {
            $this->sql .= " AND c.codcondicaofinanceira 
                            IN ( SELECT cff.codcondicaofinanceira 
                                        FROM {$this->getSchema('condicoesfinanceirasfornecedores')} cff 
                                        WHERE codfornecedor = {$dados->codfornecedor} ) ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND c.inativar = true ";
            } else {
                $this->sql .= " AND c.inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY c.codfinanceira ASC, c.prazo ASC, c.parcela ASC";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset}";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * Lista dados para a api
     */
    public function listToServices(CondicoesFinanceirasVO $dados)
    {

        $this->sql = " SELECT
						c.*,
						f.descricao AS financeira,
						f.tipo
						FROM {$this->getSchema('condicoesfinanceiras')} c
						LEFT JOIN {$this->getSchema('financeiras')} f ON c.codfinanceira = f.codfinanceira
						WHERE c.reciclar 	= false
						AND c.inativar 		= false 
                        AND f.inativar 		= false ";

        if (!empty($dados->parcela)) {
            $this->sql .= " AND c.parcela = {$dados->parcela} ";
            $this->lock = false;
        }

        if (!empty($dados->codcondicaofinanceira)) {
            $this->sql .= " AND c.codcondicaofinanceira = {$dados->codcondicaofinanceira} ";
            $this->lock = false;
        }

        if (!empty($dados->codfinanceira)) {
            $this->sql .= " AND c.codfinanceira = {$dados->codfinanceira} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND c.codcondicaofinanceira = 0 ";
        }

        $this->sql .= " ORDER BY c.codcondicaofinanceira ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listFreeConditions(CondicoesFinanceirasVO $dados)
    {

        $this->sql = " SELECT
						c.*,
						f.descricao AS financeira,
						f.tipo
						FROM {$this->getSchema('condicoesfinanceiras')} c
						LEFT JOIN {$this->getSchema('financeiras')} f ON c.codfinanceira = f.codfinanceira
						WHERE c.visivelapi  = true 
                        AND c.reciclar 	    = false
						AND c.inativar 		= false 
                        AND f.inativar 		= false ";

        if (!empty($dados->parcela)) {
            $this->sql .= " AND c.parcela = {$dados->parcela} ";
            $this->lock = false;
        }

        if (!empty($dados->codcondicaofinanceira)) {
            $this->sql .= " AND c.codcondicaofinanceira = {$dados->codcondicaofinanceira} ";
            $this->lock = false;
        }

        if (!empty($dados->codfinanceira)) {
            $this->sql .= " AND c.codfinanceira = {$dados->codfinanceira} ";
            $this->lock = false;
        }

        $this->sql .= " ORDER BY c.codcondicaofinanceira ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(CondicoesFinanceirasVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codcondicaofinanceira) AS proximocodigo
												FROM {$obQuery->getSchema('condicoesfinanceiras')} p
												WHERE p.parcela is null
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('condicoesfinanceiras')}(
            									codcondicaofinanceira, parcela)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codcondicaofinanceira),0)) AS proximocodigo
												FROM {$obQuery->getSchema('condicoesfinanceiras')} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(CondicoesFinanceirasVO $dados)
    {

        $this->setTable($this->getSchema("condicoesfinanceiras"));
        $this->setFieldAndValue("codfinanceira", $dados->codfinanceira, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("parcela", $dados->parcela, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipopercentual", $dados->tipopercentual, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("coeficiente", $dados->coeficiente, QueryManager::$tipo_number_precision, $this->emptyRec);
        $this->setFieldAndValue("percentual", $dados->percentual, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("prazo", $dados->prazo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("retencao", $dados->retencao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("visivelapi", $dados->visivelapi, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');
        $this->setFieldAndValueWhereCondition("codcondicaofinanceira", $dados->codcondicaofinanceira, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(CondicoesFinanceirasVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('condicoesfinanceiras')} WHERE codcondicaofinanceira = {$dados->codcondicaofinanceira} ");
    }

    public function verificaTabelaUsadaOrcamento(CondicoesFinanceirasVO $dados = null)
    {

        $obQuery = new QueryManager();

        $filtroSql = "  SELECT count(*) AS codfinanceira
						FROM {$obQuery->getSchema('orcamentos')}
						WHERE codfinanceira = {$dados->codfinanceira} ";

        $obQuery->selectDados($filtroSql);

        return $obQuery->getObjetoDados();
    }

    public function deletarTodasCondicoesTabela(CondicoesFinanceirasVO $dados = null)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('condicoesfinanceiras')} WHERE codfinanceira = {$dados->codfinanceira} ");

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(CondicoesFinanceirasVO $dados)
    {
        if (empty($dados->codcondicaofinanceira)) {
            $dados->codcondicaofinanceira = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codfinanceira", "codcondicaofinanceira"));

        $this->alterarDadosAMF($dados);

        return $dados->codcondicaofinanceira;

    }
    public function excluir(CondicoesFinanceirasVO $dados)
    {
        $dados->mandatoryProp(array("codcondicaofinanceira"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("condicoesfinanceiras")}
									WHERE codcondicaofinanceira = {$dados->codcondicaofinanceira} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(CondicoesFinanceirasVO $dados) {
        $dados->mandatoryProp(["codcondicaofinanceira", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("condicoesfinanceiras"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcondicaofinanceira", $dados->codcondicaofinanceira, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(CondicoesFinanceirasVO $dados = null)
    {

        $this->sql = "SELECT count(codcondicaofinanceira) FROM {$this->getSchema("condicoesfinanceiras")} WHERE reciclar = false ";

        if (!empty($dados->codfinanceira)) {
            $this->sql .= " AND codfinanceira = {$dados->codfinanceira} ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND inativar = true ";
            } else {
                $this->sql .= " AND inativar = false ";
            }
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}
