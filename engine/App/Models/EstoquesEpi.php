<?php

class EstoquesEpi extends ADAO
{

    /**
     * ESTOQUE FISICO
     */
    const MOVIMENTO_ENTRADA = 1;

    /**
     * ESTOQUE VIRTUAL
     */
    const MOVIMENTO_SAIDA = 2;

   public function listarDadosAMF(EstoquesEpiVO $dados = null)
    {

        $obQuery = new QueryManager();
        $filtro = "SELECT 
            ee.codestoqueepi as id, 
            (SELECT c.nome FROM {$this->getSchema("cadastros")} c WHERE c.codcadastro = ee.codcliente ) AS cliente, 
            (SELECT f.nome FROM {$this->getSchema("funcionarios")} f WHERE f.codfuncionario = ee.codfuncionario ) AS funcionario, 
            p.descricao AS produto, 
            p.ca, 
            ee.* 
            FROM {$this->getSchema("estoquesepi")} ee 
            INNER JOIN {$this->getSchema("produtos")} p ON p.codproduto = ee.codproduto 
            WHERE 1=1 ";

        if (!empty($dados->codestoqueepi)) {
            $filtro .= " AND ee.codestoqueepi = {$dados->codestoqueepi} ";
        }

        if (!empty($dados->codcliente)) {
            $filtro .= " AND ee.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->codfuncionario)) {
            $filtro .= " AND ee.codfuncionario = {$dados->codfuncionario} ";
        }

        if (!empty($dados->codproduto)) {
            $filtro .= " AND ee.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->ca)) {
            $filtro .= " AND p.ca = '{$dados->ca}' ";
        }

        if (!empty($dados->tipomovimento)) {
            $filtro .= " AND ee.tipomovimento = {$dados->tipomovimento} ";
        }

        if (!empty($dados->datamovimentoinicial)) {
            $filtro .= " AND ee.datamovimento >= '{$dados->datamovimentoinicial}' ";
        }

        if (!empty($dados->datamovimentofinal)) {
            $filtro .= " AND ee.datamovimento <= '{$dados->datamovimentofinal}' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $filtro .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $filtro .= " ORDER BY datamovimento DESC";
        }

        if (!empty($dados->limite)) {
            $filtro .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $filtro .= " OFFSET {$dados->offset}";
        }

        parent::select($filtro);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(EstoquesEpiVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codestoqueepi) AS proximocodigo
												FROM {$obQuery->getSchema('estoquesepi')} p
												WHERE p.codcliente IS NULL ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('estoquesepi')}(
            									codestoqueepi, codcliente)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codestoqueepi),0)) AS proximocodigo
												FROM {$obQuery->getSchema('estoquesepi')} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(EstoquesEpiVO $dados)
    {

        $dados->mandatoryProp(array('codcliente', 'codproduto', 'tipomovimento', 'datamovimento'));

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("estoquesepi"));

        $obQuery->setFieldAndValue("codcliente", $dados->codcliente, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("codfuncionario", $dados->codfuncionario, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("tipomovimento", $dados->tipomovimento, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("datamovimento", $dados->datamovimento, QueryManager::$tipo_data, $this->emptyRec);
        $obQuery->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number, $this->emptyRec);

        $obQuery->setFieldAndValueWhereCondition("codestoqueepi", $dados->codestoqueepi, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        return $obQuery->getObjetoDados();
    }

    public function deletarDadosAMF(EstoquesEpiVO $dados)
    {

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('estoquesepi')}  WHERE codestoqueepi = {$dados->codestoqueepi} ");

        return $obQuery->getObjetoDados();

    }

    /**
     * Smart insert Estoque
     */
    public function insertNewBlock(EstoquesEpiVO $dados)
    {

        /**
         * Mandatory field
         */
        $dados->codestoqueepi = $this->inserirDadosAMF()->proximocodigo;

        if (empty($dados->datamovimento)) {
            $dados->datamovimento = $this->getCurrentDate();
        }

        $this->forceFieldsEmpty();
        $this->alterarDadosAMF($dados);

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewEstoquesEpi(EstoquesEpiVO $dados)
    {
        if (empty($dados->codestoqueepi)) {
            $dados->codestoqueepi = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codcliente", "codproduto", "tipomovimento", "datamovimento"));

        $this->alterarDadosAMF($dados);

        return $dados->codestoque;

    }

    public function toggleInativar(EstoquesEpiVO $dados) {
        $dados->mandatoryProp(["codestoqueepi", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("estoquesepi"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codestoqueepi", $dados->codestoqueepi, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    public function countData(EstoquesEpiVO $dados = null)
    {

        $filtro = "SELECT count(codestoqueepi) FROM {$this->getSchema("estoquesepi")} WHERE 1=1 ";

        if (!empty($dados->codestoqueepi)) {
            $filtro .= " AND codestoqueepi = {$dados->codestoqueepi} ";
        }

        if (!empty($dados->codcliente)) {
            $filtro .= " AND codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->codfuncionario)) {
            $filtro .= " AND codfuncionario = {$dados->codfuncionario} ";
        }

        if (!empty($dados->codproduto)) {
            $filtro .= " AND codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->tipomovimento)) {
            $filtro .= " AND tipomovimento = {$dados->tipomovimento} ";
        }

        if (!empty($dados->datamovimentoinicial)) {
            $filtro .= " AND datamovimento >= '{$dados->datamovimentoinicial}' ";
        }

        if (!empty($dados->datamovimentofinal)) {
            $filtro .= " AND datamovimento <= '{$dados->datamovimentofinal}' ";
        }

        parent::select($filtro);

        return parent::getObjetoDados();
    }
}
