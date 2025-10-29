<?php

class MovimentacoesCreditoCliente extends ADAO
{

    const TIPO_MOVIMENTO_CREDITO = 1;
    const TIPO_MOVIMENTO_DEBITO = 2;

    public function listarDadosAMF(MovimentacoesCreditoClienteVO $dados = null)
    {
        $this->sql = " SELECT mcc.codmovimetacaocreditocliente as id,
		 		        (SELECT c.nome FROM {$this->getSchema("cadastros")} c WHERE c.codcadastro = mcc.codcliente ) AS cliente,
                        mcc.*
                        FROM {$this->getSchema('movimentacoescreditocliente')} mcc WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND mcc.codmovimetacaocreditocliente = {$dados->id} ";
        }

        if (!empty($dados->codmovimetacaocreditocliente)) {
            $this->sql .= " AND mcc.codmovimetacaocreditocliente = {$dados->codmovimetacaocreditocliente} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND mcc.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->tipomovimento)) {
            $this->sql .= " AND mcc.tipomovimento = {$dados->tipomovimento} ";
        }

        if (!empty($dados->datamovimentoinicial)) {
            $this->sql .= " AND mcc.datamovimento >= '{$dados->datamovimentoinicial}' ";
        }

        if (!empty($dados->datamovimentofinal)) {
            $this->sql .= " AND mcc.datamovimento <= '{$dados->datamovimentofinal}' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY mcc.datamovimento ASC, mcc.horamovimento ASC";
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

    public function inserirDadosAMF(MovimentacoesCreditoClienteVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codmovimetacaocreditocliente) AS proximocodigo FROM {$obQuery->getSchema('movimentacoescreditocliente')} i WHERE i.codcliente is null ");
        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('movimentacoescreditocliente')}(codmovimetacaocreditocliente, codcliente) VALUES (null,null) ");
        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codmovimetacaocreditocliente),0)) AS proximocodigo FROM {$obQuery->getSchema('movimentacoescreditocliente')} ");
        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(MovimentacoesCreditoClienteVO $dados)
    {
        $this->setTable($this->getSchema("movimentacoescreditocliente"));

        $this->setFieldAndValue("codcliente", $dados->codcliente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipomovimento", $dados->tipomovimento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valormovimento", $dados->valormovimento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datamovimento", $dados->datamovimento, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horamovimento", $dados->horamovimento, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("historico", $dados->historico, QueryManager::$tipo_char, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codmovimetacaocreditocliente", $dados->codmovimetacaocreditocliente, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(MovimentacoesCreditoClienteVO $dados)
    {
        if (empty($dados->codmovimetacaocreditocliente)) {
            $dados->codmovimetacaocreditocliente = $this->inserirDadosAMF()->proximocodigo;
        }

        $dados->mandatoryProp(["codcliente", "tipomovimento", "datamovimento", "horamovimento", "codmovimetacaocreditocliente"]);

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function excluir(MovimentacoesCreditoClienteVO $dados)
    {
        $dados->mandatoryProp(["codmovimetacaocreditocliente"]);

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("movimentacoescreditocliente")} WHERE codmovimetacaocreditocliente = {$dados->codmovimetacaocreditocliente} ");
    }

    public function countData(MovimentacoesCreditoClienteVO $dados = null)
    {
        $this->sql = "SELECT count(mcc.codmovimetacaocreditocliente) FROM {$this->getSchema("movimentacoescreditocliente")} mcc WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND mcc.codmovimetacaocreditocliente = {$dados->id} ";
        }

        if (!empty($dados->codmovimetacaocreditocliente)) {
            $this->sql .= " AND mcc.codmovimetacaocreditocliente = {$dados->codmovimetacaocreditocliente} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND mcc.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->tipomovimento)) {
            $this->sql .= " AND mcc.tipomovimento = {$dados->tipomovimento} ";
        }

        if (!empty($dados->datamovimentoinicial)) {
            $this->sql .= " AND mcc.datamovimento >= '{$dados->datamovimentoinicial}' ";
        }

        if (!empty($dados->datamovimentofinal)) {
            $this->sql .= " AND mcc.datamovimento <= '{$dados->datamovimentofinal}' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listarDadosApi(MovimentacoesCreditoClienteVO $dados = null)
    {
        $this->sql = " SELECT mcc.codmovimetacaocreditocliente as id,
		 		        (SELECT c.nome FROM {$this->getSchema("cadastros")} c WHERE c.codcadastro = mcc.codcliente ) AS cliente,
                        mcc.tipomovimento,
                        mcc.valormovimento,
                        mcc.datamovimento,
                        mcc.horamovimento,
                        mcc.historico
                        FROM {$this->getSchema('movimentacoescreditocliente')} mcc WHERE 1=1 ";

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND mcc.codcliente = {$dados->codcliente} ";
        }

        $this->sql .= " ORDER BY mcc.datamovimento ASC, mcc.horamovimento ASC";

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset}";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function countDataToApi(MovimentacoesCreditoClienteVO $dados = null)
    {
        $this->sql = "SELECT count(mcc.codmovimetacaocreditocliente) FROM {$this->getSchema("movimentacoescreditocliente")} mcc WHERE 1=1 ";

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND mcc.codcliente = {$dados->codcliente} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}
