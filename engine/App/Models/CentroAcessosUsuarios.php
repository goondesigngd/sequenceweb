<?php

class CentroAcessosUsuarios extends ADAO
{

    public function listarDadosAMF(CentroAcessosUsuariosVO $dados = null)
    {

        $obQuery = new QueryManager();

        $obQuery->selectDados(" SELECT *FROM {$obQuery->getSchema('centroacessosusuarios')} d
								WHERE d.codusuario = {$dados->codusuario} ");

        return $obQuery->getObjetoDados();
    }

    public function listToServices(CentroAcessosUsuariosVO $dados)
    {

        //$dados -> mandatoryProp(array("codusuario"));

        $this->sql = " SELECT * FROM {$this->getSchema('centroacessosusuarios')}
						 WHERE inativar = false ";

        if (!empty($dados->codusuario)) {
            $this->sql .= " AND codusuario = {$dados->codusuario} ";
            $this->lock = false;
        }

        if (!empty($dados->codcentroacessousuario)) {
            $this->sql .= " AND codcentroacessousuario = {$dados->codcentroacessousuario} ";
            $this->lock = false;
        }

        if (!empty($dados->hash)) {
            $this->sql .= " AND hash = '{$dados->hash}' ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND codcentroacessousuario = 0 ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function validateHash(CentroAcessosUsuariosVO $dados)
    {

        $sql = " SELECT * FROM {$this->getSchema('centroacessosusuarios')}
						 WHERE inativar = false
                         AND codusuario = {$dados->codusuario}
                         AND dispositivo = '{$dados->dispositivo}'
                         AND ipacesso = '{$dados->ipacesso}' ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function verifyHash(CentroAcessosUsuariosVO $dados)
    {

        $dados->mandatoryProp(array("dispositivo", "hash"));

        $sql = " SELECT * FROM {$this->getSchema('centroacessosusuarios')}
						 WHERE inativar = false
                         AND dispositivo = '{$dados->dispositivo}'
                         AND ipacesso = '{$dados->ipacesso}'
                         AND hash = '{$dados->hash}' ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function inserirDadosAMF(CentroAcessosUsuariosVO $dados)
    {

        $dados->mandatoryProp(["codusuario", "ipacesso", "hash", "dispositivo"]);

        $this->setTable($this->getSchema("centroacessosusuarios"));
        $this->setFieldAndValue("codusuario", $dados->codusuario, QueryManager::$tipo_number);
        $this->setFieldAndValue("hash", $dados->hash, QueryManager::$tipo_char);
        $this->setFieldAndValue("dataacesso", $this->getCurrentDate(), QueryManager::$tipo_data);
        $this->setFieldAndValue("horaacesso", $this->getCurrentTime(), QueryManager::$tipo_time);
        $this->setFieldAndValue("ipacesso", $dados->ipacesso, QueryManager::$tipo_char);
        $this->setFieldAndValue("dispositivo", $dados->dispositivo, QueryManager::$tipo_char);
        $this->setReturningFields(array("codcentroacessousuario"));

        return $this->getNewCodeByInsert();

    }

    public function alterarDadosAMF(CentroAcessosUsuariosVO $dados)
    {

        $dados->mandatoryProp(array("codcentroacessousuario"));

        $this->setTable($this->getSchema("centroacessosusuarios"));
        $this->setFieldAndValue("hash", $dados->hash, QueryManager::$tipo_char);
        $this->setFieldAndValue("dataacesso", $this->getCurrentDate(), QueryManager::$tipo_data);
        $this->setFieldAndValue("horaacesso", $this->getCurrentTime(), QueryManager::$tipo_time);
        $this->setFieldAndValue("ipacesso", $dados->ipacesso, QueryManager::$tipo_char);
        $this->setFieldAndValue("dispositivo", $dados->dispositivo, QueryManager::$tipo_char);

        $this->setFieldAndValueWhereCondition("codcentroacessousuario", $dados->codcentroacessousuario, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(CentroAcessosUsuariosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('centroacessosusuarios')}
								WHERE codcentroacessousuario = {$dados->codcentroacessousuario} ");

    }

    public function inativeHash(CentroAcessosUsuariosVO $dados)
    {

        $dados->mandatoryProp(array('codusuario'));

        $obQuery = new QueryManager();
        $obQuery->executeSql("UPDATE {$obQuery->getSchema('centroacessosusuarios')} SET inativar=true WHERE codusuario = {$dados->codusuario} ");

    }

    /**
     * Insert new document just if it does not exists, else update it
     * @param Variable type of ItensOpenCartVO
     */
    public function newRegister(CentroAcessosUsuariosVO $dados)
    {

        $dados->mandatoryProp(array("codusuario", "dispositivo", "ipacesso"));

        //$dados->codcentroacessousuario = ()->get("codcentroacessousuario");

        if (empty($dados->hash)) {
            $dados->hash = $this->getHash($this->getCurrentTime());
        }

        $model = new CentroAcessosUsuarios();
        $model->validateHash($dados);

        if (getCounter($model->result) == 0) {
            $dados->codcentroacessousuario = $this->inserirDadosAMF($dados)->codcentroacessousuario;
        } else {

            $dados->codcentroacessousuario = $model->get("codcentroacessousuario");

            /**
             * Mandatory field
             */
            $dados->mandatoryProp(array('codcentroacessousuario', 'hash'));

            //echo $dados -> codproduto;
            $this->emptyRec = false;
            $this->alterarDadosAMF($dados);

        }

        return $dados;

    }

}
