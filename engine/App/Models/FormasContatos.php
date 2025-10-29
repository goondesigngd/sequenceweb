<?php

class FormasContatos extends ADAO
{

    /**
     * 1 = Comercial
     * 2 = Particular
     * 3 = Recado
     */
    const TIPO_CONTATO_COMERCIAL = 1;
    const TIPO_CONTATO_PARTICULAR = 2;
    const TIPO_CONTATO_RECADO = 3;

    public function listarDadosAMF(FormasContatosVO $dados)
    {
        $dados->mandatoryProp(array("codcadastro"));

        $this->sql = "SELECT * FROM {$this->getSchema("formascontatos")}
								WHERE reciclar = false
								AND codcadastro = {$dados->codcadastro}";

        if (!empty($dados->codformacontato)) {
            $this->sql .= " AND codformacontato = {$dados->codformacontato} ";
        }

        $this->sql .= " ORDER BY email ASC  ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listarDadosApi(FormasContatosVO $dados)
    {
        $dados->mandatoryProp(array("codcadastro"));

        $this->sql = "SELECT
                        codformacontato,
                        tipocontato,
                        nome,
                        telefone,
                        celular,
                        fax,
                        email,
                        site,
                        cxpostal,
                        emailnfe
                        FROM {$this->getSchema("formascontatos")}
                        WHERE reciclar = false
                        AND codcadastro = {$dados->codcadastro}";

        if (!empty($dados->codformacontato)) {
            $this->sql .= " AND codformacontato = {$dados->codformacontato} ";
        }

        $this->sql .= " ORDER BY email ASC  ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * Lista dados para a Api
     */
    public function listToServices(FormasContatosVO $dados)
    {

        // determina os campos obrigatórios
        $dados->mandatoryProp(array("codcadastro"));

        $this->sql = " SELECT * FROM {$this->getSchema('formascontatos')} f
								WHERE f.reciclar = false ";

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND f.codcadastro = {$dados->codcadastro} ";
            $this->lock = false;
        }

        if (!empty($dados->codformacontato)) {
            $this->sql .= " AND f.codformacontato = {$dados->codformacontato} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND f.codformacontato = 0 ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * Lista dados para a Api
     */
    public function getMail(FormasContatosVO $dados)
    {

        // determina os campos obrigatórios
        $dados->mandatoryProp(array("codcadastro"));

        $this->sql = " SELECT max(email) AS email FROM {$this->getSchema('formascontatos')} f
								WHERE f.reciclar = false
                                AND f.codcadastro = {$dados->codcadastro} ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(FormasContatosVO $dados)
    {

        $dados->mandatoryProp(array("codcadastro"));

        $this->setTable($this->getSchema("formascontatos"));
        //$obQuery -> setFieldAndValue("codendereco", null, QueryManager::$tipo_number);
        $this->setFieldAndValue("codcadastro", $dados->codcadastro, QueryManager::$tipo_number);
        $this->setReturningFields(array("codformacontato"), array("proximocodigo"));

        return $this->getNewCodeByInsert();

    }

    public function alterarDadosAMF(FormasContatosVO $dados)
    {

        $this->setTable($this->getSchema("formascontatos"));

        $this->setFieldAndValue("tipocontato", $dados->tipocontato, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("telefone", $dados->telefone, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("celular", $dados->celular, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("fax", $dados->fax, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("email", $dados->email, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("emailnfe", $dados->emailnfe, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("site", $dados->site, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cxpostal", $dados->cxpostal, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("nome", $dados->nome, QueryManager::$tipo_char, $this->emptyRec);
        //$this -> setFieldAndValue("inativar", $dados -> inativar, QueryManager::$tipo_bool, $this -> emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codformacontato", $dados->codformacontato, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(FormasContatosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('formascontatos')}
								  WHERE codformacontato = {$dados->codformacontato}
								  AND codcadastro = {$dados->codcadastro} ");
        return $obQuery->getObjetoDados();

    }

    /**
     * Insert new document just if it does not exists, else update it
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewFormaContato(FormasContatosVO $dados)
    {

        $this->lastOperation = QueryManager::$update_op;

        if (empty($dados->codformacontato)) {

            $dados->codformacontato = $this->inserirDadosAMF($dados)->proximocodigo;
            $this->lastOperation = QueryManager::$insert_op;
        }

        /**
         * Mandatory field
         */
        $dados->mandatoryProp(array('codformacontato', 'tipocontato'));

        $this->emptyRec = false;
        $this->alterarDadosAMF($dados);

        // RESGATA O REGISTRO DO CADASTRO
        $formasContatosVO = new FormasContatosVO();
        $formasContatosVO->codcadastro = $dados->codcadastro;
        $formasContatosVO->codformacontato = $dados->codformacontato;

        return $this->listToServices($dados);

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(FormasContatosVO $dados)
    {

        if (empty($dados->codformacontato)) {

            $dados->mandatoryProp(array("tipocontato"));
            $dados->codformacontato = $this->inserirDadosAMF($dados)->codformacontato;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codformacontato", "codcadastro"));

        $this->alterarDadosAMF($dados);

        return $dados->codformacontato;

    }
    public function excluir(FormasContatosVO $dados)
    {
        $dados->mandatoryProp(array("codformacontato"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("formascontatos")}
									WHERE codformacontato = {$dados->codformacontato} ");
        //return $obQuery->getObjetoDados();
    }

    public function insertNewApi(FormasContatosVO $dados)
    {
        if (empty($dados->codformacontato)) {
            $dados->codformacontato = $this->inserirDadosAMF($dados)->codformacontato;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codformacontato", "codcadastro"));

        $this->forceFieldsEmpty(false);
        $this->alterarDadosAMF($dados);

        return $dados->codformacontato;
    }

}
