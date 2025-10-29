<?php

class TokenSenhas extends ADAO
{

    public function listarDadosAMF(TokenSenhasVO $dados = null)
    {

        $obQuery = new QueryManager();

        $obQuery->selectDados(" SELECT *FROM {$obQuery->getSchema('tokensenhas')} d
								WHERE d.codcadastro = {$dados->codcadastro}
								AND d.reciclar = false ");

        return $obQuery->getObjetoDados();
    }

    public function listToServices(TokenSenhasVO $dados)
    {

        //$dados -> mandatoryProp(array("codcadastro"));

        $this->sql = " SELECT * FROM {$this->getSchema('tokensenhas')}
						 WHERE reciclar = false AND inativar = false ";

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND codcadastro = {$dados->codcadastro} ";
            $this->lock = false;
        }

        if (!empty($dados->codtokensenha)) {
            $this->sql .= " AND codtokensenha = {$dados->codtokensenha} ";
            $this->lock = false;
        }

        if (!empty($dados->token)) {
            $this->sql .= " AND token = '{$dados->token}' ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND codtokensenha = 0 ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function checkToken(TokenSenhasVO $dados)
    {

        $dados->mandatoryProp(array("token"));

        $sql = " SELECT * FROM {$this->getSchema('tokensenhas')}
						 WHERE reciclar = false AND inativar = false ";

        if (!empty($dados->codcadastro)) {
            $sql .= " AND codcadastro = {$dados->codcadastro} ";
            $this->lock = false;
        }

        if (!empty($dados->token)) {
            $sql .= " AND token = '{$dados->token}' ";
            $this->lock = false;
        }

        if ($this->lock) {
            $sql .= " AND codtokensenha = 0 ";
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function inserirDadosAMF(TokenSenhasVO $dados)
    {

        $dados->mandatoryProp(array("codcadastro"));

        $this->setTable($this->getSchema("tokensenhas"));
        $this->setFieldAndValue("codcadastro", $dados->codcadastro, QueryManager::$tipo_number);
        $this->setReturningFields(array("codtokensenha"));

        return $this->getNewCodeByInsert();

    }

    public function alterarDadosAMF(TokenSenhasVO $dados)
    {

        $this->setTable($this->getSchema("tokensenhas"));

        $this->setFieldAndValue("token", $dados->token, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("datacriacao", $dados->datacriacao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horacriacao", $dados->horacriacao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtokensenha", $dados->codtokensenha, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(TokenSenhasVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('tokensenhas')}
									WHERE codtokensenha = {$dados->codtokensenha} ");

    }

    public function inativeCustomersToken(TokenSenhasVO $dados)
    {

        $dados->mandatoryProp(array('codcadastro'));

        $obQuery = new QueryManager();
        $obQuery->executeSql("UPDATE {$obQuery->getSchema('tokensenhas')} SET inativar=true WHERE codcadastro = {$dados->codcadastro} ");

    }

    /**
     * Insert new document just if it does not exists, else update it
     * @param Variable type of ItensOpenCartVO
     */
    public function newRegister(TokenSenhasVO $dados)
    {

        $dados->mandatoryProp(array("codcadastro"));

        $this->lastOperation = QueryManager::$update_op;

        if (empty($dados->codtokensenha)) {

            $dados->codtokensenha = $this->inserirDadosAMF($dados)->codtokensenha;
            $this->lastOperation = QueryManager::$insert_op;
        }

        if (empty($dados->datacriacao)) {
            $dados->datacriacao = $this->getCurrentDate();
        }

        if (empty($dados->horacriacao)) {
            $dados->horacriacao = $this->getCurrentTime();
        }

        if (empty($dados->token)) {
            $dados->token = $this->getHash($dados->codtokensenha);
        }

        /**
         * Mandatory field
         */
        $dados->mandatoryProp(array('codtokensenha', 'token'));

        //echo $dados -> codproduto;
        $this->emptyRec = false;
        $this->alterarDadosAMF($dados);

        // RESGATA O REGISTRO DO CADASTRO

        //$TokenSenhasVO = new TokenSenhasVO();
        //$TokenSenhasVO -> codcadastro = $dados -> codcadastro;
        //$TokenSenhasVO -> codtokensenha = $dados -> codtokensenha;

        //$this -> listToServices($TokenSenhasVO);

        return $dados;

    }

}
