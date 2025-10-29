<?php

class TransportadorasLojas extends ADAO
{

    const api_correios = "correios";
    const api_melhorenvio = "melhorenvio";
    const api_frenet = "frenet";
    const api_flixlog = "flixlog";

    public function listarDadosAMF(TransportadorasLojasVO $dados)
    {

        $dados->mandatoryProp(array("codloja"));

        $this->sql = "SELECT * FROM {$this->getSchema("transportadoraslojas")}
								WHERE reciclar = false
								AND codloja = {$dados->codloja}";

        if (!empty($dados->codtransportadoraloja)) {
            $this->sql .= " AND codtransportadoraloja = {$dados->codtransportadoraloja} ";
        }

        $this->sql .= " ORDER BY api ASC, ambiente ASC  ";

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function listToServices(TransportadorasLojasVO $dados)
    {

        $dados->mandatoryProp(array("codloja"));

        $this->sql = "SELECT * FROM {$this->getSchema("transportadoraslojas")}
								WHERE reciclar = false
								AND inativar = false
								AND codloja = {$dados->codloja} ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(TransportadorasLojasVO $dados)
    {

        $dados->mandatoryProp(array("codloja"));

        $this->setTable($this->getSchema("transportadoraslojas"));
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number);
        $this->setReturningFields(array("codtransportadoraloja"), array("proximocodigo"));

        return $this->getNewCodeByInsert();
    }

    public function alterarDadosAMF(TransportadorasLojasVO $dados)
    {

        $dados->mandatoryProp(array("codtransportadoraloja"));

        // $obQuery = new QueryManager();
        // $obQuery->strartTransaction(__METHOD__);

        $this->setTable($this->getSchema("transportadoraslojas"));
        //$this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgateway", $dados->codgateway, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("identifier", $dados->identifier, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("secret", $dados->secret, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("ambiente", $dados->ambiente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("percadicional", $dados->percadicional, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valoradicional", $dados->valoradicional, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("api", $dados->api, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtransportadoraloja", $dados->codtransportadoraloja);

        $this->update($this->getPreparedUpdateStatement());

        // $obQuery = new QueryManager();
        // $obQuery->commitTransaction(__METHOD__);

    }

    public function deletarDadosAMF(TransportadorasLojasVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("transportadoraslojas")}
								WHERE codtransportadoraloja = {$dados->codtransportadoraloja}
								AND codloja = {$dados->codloja} ");

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(TransportadorasLojasVO $dados)
    {
        if (empty($dados->codtransportadoraloja)) {
            $dados->codtransportadoraloja = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codtransportadoraloja", "codloja", "api"));

        $this->alterarDadosAMF($dados);

        return $dados->codtransportadoraloja;

    }
    public function excluir(TransportadorasLojasVO $dados)
    {
        $dados->mandatoryProp(array("codtransportadoraloja"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("transportadoraslojas")}
									WHERE codtransportadoraloja = {$dados->codtransportadoraloja} ");
        //return $obQuery->getObjetoDados();
    }

}
