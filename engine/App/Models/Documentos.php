<?php

class Documentos extends ADAO
{

    /** Type of documents accepteds
     *
     * 1 = CPF (Cadastro de Pessoa Física) (Physical Person's Registers)
     * 2 = CNPJ (Cadastro Nascional de Pessoa Jurídica) ()
     * 3 = RG (Registro Geral)
     * 4 = IE (Inscrição Estadual)
     * 5 = CNH (Carteira Nascional de Habilitação)
     * 6 = Titulo Eleitor
     * 7 = Passport
     * 8 = IM (Inscrição Municipal)
     */
    const TIPO_DOCUMENTO_CPF = 1;
    const TIPO_DOCUMENTO_CNPJ = 2;
    const TIPO_DOCUMENTO_RG = 3;
    const TIPO_DOCUMENTO_IE = 4;
    const TIPO_DOCUMENTO_CNH = 5;
    const TIPO_DOCUMENTO_TE = 6;
    const TIPO_DOCUMENTO_PP = 7;
    const TIPO_DOCUMENTO_IM = 8;

    public function listarDadosAMF(DocumentosVO $dados = null)
    {
        $dados->mandatoryProp(array("codcadastro"));

        $this->sql = "SELECT * FROM {$this->getSchema("documentos")}
								WHERE reciclar = false
								AND codcadastro = {$dados->codcadastro}";

        if (!empty($dados->coddocumento)) {
            $this->sql .= " AND coddocumento = {$dados->coddocumento} ";
        }

        if (!empty($dados->tipodocumento)) {
            $this->sql .= " AND tipodocumento = {$dados->tipodocumento} ";
        }

        $this->sql .= " ORDER BY tipodocumento ASC  ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listToServices(DocumentosVO $dados)
    {

        $dados->mandatoryProp(array("codcadastro"));

        $this->sql = " SELECT * FROM {$this->getSchema('documentos')} d
								WHERE d.codcadastro = {$dados->codcadastro}
								AND d.reciclar = false ";

        if (!empty($dados->codcadastro)) {
            $this->sql .= " AND d.codcadastro = {$dados->codcadastro} ";
            $this->lock = false;
        }

        if (!empty($dados->coddocumento)) {
            $this->sql .= " AND d.coddocumento = {$dados->coddocumento} ";
            $this->lock = false;
        }

        if (!empty($dados->numerodocumento)) {
            $this->sql .= " AND d.numerodocumento = '{$dados->numerodocumento}' ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND d.coddocumento = 0 ";

        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function listarPorNumerDocumento(DocumentosVO $dados = null)
    {
        $dados->mandatoryProp(array("numerodocumento"));

        $this->sql = "SELECT * FROM {$this->getSchema("documentos")}
								WHERE reciclar = false
								AND numerodocumento ilike '{$dados->numerodocumento}'";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * Verifica se o usuário cadastrador é único na loja
     * @param CadastrosVO $dados
     * @return type
     *
     */
    public function checkExistentDocument(DocumentosVO $dados)
    {

        $dados->mandatoryProp(array('coddocumento', 'numerodocumento', 'tipodocumento'));

        $sql = " SELECT coddocumento FROM {$this->getSchema('documentos')} d
                 WHERE d.coddocumento != {$dados->coddocumento}
                 AND lower(d.numerodocumento) = lower('{$dados->numerodocumento}')
                 AND d.tipodocumento = {$dados->tipodocumento} ";

        $this->select($sql);

        return ($this->countResults > 0);

    }

    public function inserirDadosAMF(DocumentosVO $dados)
    {

        $dados->mandatoryProp(array("codcadastro"));

        $this->setTable($this->getSchema("documentos"));
        //$obQuery -> setFieldAndValue("codendereco", null, QueryManager::$tipo_number);
        $this->setFieldAndValue("codcadastro", $dados->codcadastro, QueryManager::$tipo_number);
        $this->setReturningFields(array("coddocumento"));

        return $this->getNewCodeByInsert();

    }

    public function alterarDadosAMF(DocumentosVO $dados)
    {

        $this->setTable($this->getSchema("documentos"));

        // Checa a existencia do mesmo documento em outro cadastro
        if (in_array($dados->tipodocumento, array(self::TIPO_DOCUMENTO_RG, self::TIPO_DOCUMENTO_IE)) && strtolower($dados->numerodocumento) == "isento") {
            // se for isento não valida
        } else {
            if ($this->checkExistentDocument($dados)) {
                // somente para CPF/CNPJ
                throw new SequenceException("O documento \"{$dados->numerodocumento}\" já existe.");
            }
        }

        //throw new SequenceException("Não achou.");

        $this->setFieldAndValue("tipodocumento", $dados->tipodocumento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("numerodocumento", $dados->numerodocumento, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("orgaoemissor", $dados->orgaoemissor, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dataemissao", $dados->dataemissao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("datavalidade", $dados->datavalidade, QueryManager::$tipo_data, $this->emptyRec);
        //$this -> setFieldAndValue("inativar", $dados -> inativar, QueryManager::$tipo_bool, $this -> emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("coddocumento", $dados->coddocumento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(DocumentosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('documentos')}
									WHERE coddocumento = {$dados->coddocumento}
									AND codcadastro = {$dados->codcadastro} ");

    }

    public function deleteFromCodCadastro(DocumentosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('documentos')} WHERE codcadastro = {$dados->codcadastro} ");

    }

    /**
     * Insert new document just if it does not exists, else update it
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewDocumento(DocumentosVO $dados)
    {

        //$dados -> codcadastro = 1;

        $this->lastOperation = QueryManager::$update_op;

        if (empty($dados->coddocumento)) {

            $dados->coddocumento = $this->inserirDadosAMF($dados)->coddocumento;
            $this->lastOperation = QueryManager::$insert_op;
        }

        /**
         * Mandatory field
         */
        $dados->mandatoryProp(array('coddocumento', 'codcadastro', 'numerodocumento', 'tipodocumento'));

        // Make validation between CPF and CNPJ
        if (in_array($dados->tipodocumento, array(1, 2))) {

            // Checka CPF ou CNPJ se e valido
            $validaCpfCnpj = new \App\Tools\ValidaCpfCnpj($dados->numerodocumento);

            if ($validaCpfCnpj->valida() != true) {
                throw new SequenceException("Número de documento inválido {$dados->numerodocumento}, verifique os dados informados.");
            }

            if ($dados->tipodocumento == 1 && $validaCpfCnpj->getTipo() !== 'CPF') {
                throw new SequenceException("o Número {$dados->numerodocumento} informado não condiz com um CPF");
            }

            if ($dados->tipodocumento == 2 && $validaCpfCnpj->getTipo() !== 'CNPJ') {
                //&& $validaCpfCnpj->getTipo() !== 'CNPJ'
                throw new SequenceException("O Número {$dados->numerodocumento} informado não condiz com um CNPJ");
            }

            $dados->numerodocumento = $validaCpfCnpj->formata();

        }

        $dados->mandatoryProp(array('numerodocumento', 'tipodocumento'));

        //echo $dados -> codproduto;
        $this->emptyRec = false;
        $this->alterarDadosAMF($dados);

        // RESGATA O REGISTRO DO CADASTRO
        $documentosVO = new DocumentosVO();
        $documentosVO->codcadastro = $dados->codcadastro;
        $documentosVO->coddocumento = $dados->coddocumento;

        return $this->listToServices($documentosVO);

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(DocumentosVO $dados)
    {

        $dados->mandatoryProp(array("codcadastro"));

        if (empty($dados->coddocumento)) {
            $dados->coddocumento = $this->inserirDadosAMF($dados)->coddocumento;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("coddocumento", "codcadastro", "tipodocumento"));

        // Make validation between CPF and CNPJ
        if (in_array($dados->tipodocumento, array(1, 2))) {

            // Checka CPF ou CNPJ se e valido
            $validaCpfCnpj = new \App\Tools\ValidaCpfCnpj($dados->numerodocumento);

            if ($validaCpfCnpj->valida() != true) {
                throw new SequenceException("Número de documento inválido {$dados->numerodocumento}, verifique os dados informados.");
            }

            if ($dados->tipodocumento == self::TIPO_DOCUMENTO_CPF && $validaCpfCnpj->getTipo() !== 'CPF') {
                throw new SequenceException("O Número {$dados->numerodocumento} informado não condiz com um CPF");
            }

            if ($dados->tipodocumento == self::TIPO_DOCUMENTO_CNPJ && $validaCpfCnpj->getTipo() !== 'CNPJ') {
                //&& $validaCpfCnpj->getTipo() !== 'CNPJ'
                throw new SequenceException("O Número {$dados->numerodocumento} informado não condiz com um CNPJ");
            }

            $dados->numerodocumento = $validaCpfCnpj->formata();

        }

        $dados->mandatoryProp(array('numerodocumento'));

        $this->alterarDadosAMF($dados);

        //return $dados->coddocumento;
        return $dados;

    }

    public function excluir(DocumentosVO $dados)
    {
        $dados->mandatoryProp(array("coddocumento"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("documentos")}
									WHERE coddocumento = {$dados->coddocumento} ");
        //return $obQuery->getObjetoDados();
    }

    public function insertNewApi(DocumentosVO $dados)
    {
        if (empty($dados->coddocumento)) {
            $dados->coddocumento = $this->inserirDadosAMF($dados)->coddocumento;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("coddocumento", "codcadastro"));

        $this->forceFieldsEmpty(false);
        $this->alterarDadosAMF($dados);

        return $dados->coddocumento;
    }

}
