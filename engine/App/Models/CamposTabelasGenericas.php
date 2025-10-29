<?php

class CamposTabelasGenericas extends ADAO
{

    const FORMAT_FIELD_TEXTO = 1;
    const FORMAT_FIELD_CPF = 2;
    const FORMAT_FIELD_CNPJ = 3;
    const FORMAT_FIELD_EMAIL = 4;
    const FORMAT_FIELD_DATE = 5;
    const FORMAT_FIELD_UF = 6;
    const FORMAT_FIELD_UPLOAD = 7;
    const FORMAT_FIELD_FONE = 8;
    const FORMAT_FIELD_MONETARIO_REAL = 9;
    const FORMAT_FIELD_MONETARIO_DOLLAR = 10;
    const FORMAT_FIELD_HORA = 11;
    const FORMAT_FIELD_RELACIONAL = 12;
    const FORMAT_FIELD_MAPEAMENTO = 13;

    const TYPE_FIELD_INTEGER = 1;
    const TYPE_FIELD_DOUBLE = 2;
    const TYPE_FIELD_TEXT = 3;
    const TYPE_FIELD_CHARACTER = 4;
    const TYPE_FIELD_DATE = 5;
    const TYPE_FIELD_BOOLEAN = 6;
    const TYPE_FIELD_TIME = 7;

    public function listarDadosAMF(CamposTabelasGenericasVO $dados = null)
    {

        $sql = " SELECT
				 p.codcampotabelagenerica as id,
                 (SELECT descricao FROM {$this->getSchema('gruposcampostabelasgenericas')} g WHERE g.codgrupocampotabelagenerica = p.codgrupocampotabelagenerica ) as grupocampo,
				 p.*
				 FROM  {$this->getSchema('campostabelasgenericas')} p
				 WHERE reciclar = false ";

        if (!empty($dados->codtabelagenerica)) {
            $sql .= " AND p.codtabelagenerica = {$dados->codtabelagenerica} ";
        }

        if (!empty($dados->codcampotabelagenerica)) {
            $sql .= " AND p.codcampotabelagenerica = {$dados->codcampotabelagenerica} ";
        }

        $sql .= " ORDER BY ordem ASC, codcampotabelagenerica ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(CamposTabelasGenericasVO $dados)
    {

        $dados->mandatoryProp(array("codtabelagenerica"));

        $sql = " SELECT
                (SELECT descricao FROM {$this->getSchema('gruposcampostabelasgenericas')} g WHERE g.codgrupocampotabelagenerica = p.codgrupocampotabelagenerica ) as grupocampo,
				 p.*
				 FROM  {$this->getSchema('campostabelasgenericas')} p
				 WHERE reciclar = false
                 AND inativar = false";

        $sql .= " AND p.codtabelagenerica = {$dados->codtabelagenerica} ";

        if (!empty($dados->codcampotabelagenerica)) {
            $sql .= " AND p.codcampotabelagenerica = {$dados->codcampotabelagenerica} ";
        }

        if (!empty($dados->nome)) {
            $sql .= " AND p.nome = '{$dados->nome}'";
        }

        if (!empty($dados->ocultar)) {
            $sql .= " AND p.ocultar = '{$dados->ocultar}'";
        }

        if (!empty($dados->in)) {
            $sql .= " AND p.nome " . $this->queryManager->getPreparedIn($dados->in);
        }

        if (!empty($dados->ordem)) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY ordem ASC ";

        }

        //echo $sql;

        parent::select($sql);

        return parent::getObjetoDados();
    }

    //Get campo controle referencia
    // public function getControlField(CamposTabelasGenericasVO $dados) {
    //
    // $dados -> mandatoryProp(array("codtabelagenerica"));
    //
    // $sql = " SELECT
    // p.*
    // FROM  {$this -> getSchema('campostabelasgenericas')} p
    // WHERE p.reciclar = false ";
    //
    // //if (!empty($dados -> codcampotabelagenerica)) {
    // $sql .= " AND p.codtabelagenerica = {$dados->codtabelagenerica} ";
    // //}
    //
    // //$sql .= " LIMIT 0";
    //
    // //$sql .= " ORDER BY codcampotabelagenerica ASC ";
    //
    // parent::select($sql);
    //
    // return parent::getObjetoDados();
    //
    // }

    //utilizado na inclusao de registro dos forms de eventos
    public function getFieldIfExists(CamposTabelasGenericasVO $dados)
    {

        $dados->mandatoryProp(array("codtabelagenerica", "nome"));

        $sql = " SELECT
                 p.*
                 FROM  {$this->getSchema('campostabelasgenericas')} p
                 WHERE p.reciclar = false ";

        //if (!empty($dados -> codcampotabelagenerica)) {
        $sql .= " AND p.codtabelagenerica = {$dados->codtabelagenerica} ";
        //}

        $sql .= " AND p.nome = '{$dados->nome}'";

        //$sql .= " ORDER BY codcampotabelagenerica ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(CamposTabelasGenericasVO $dados = null)
    {

        $dados->mandatoryProp(array('codtabelagenerica'));

        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codcampotabelagenerica) AS codcampotabelagenerica
                                                FROM {$obQuery->getSchema("campostabelasgenericas")} p
                                                WHERE p.nome is null
                                                AND p.reciclar = true ");

        $obQuery->setTable($obQuery->getSchema("campostabelasgenericas"));
        $obQuery->setFieldAndValue("nome", null);
        $obQuery->setFieldAndValue("codtabelagenerica", $dados->codtabelagenerica, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("descricao", null);
        $obQuery->setReturningFields(array("codcampotabelagenerica"), array("codcampotabelagenerica"));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());

    }

    /**
     * Retorna último campo da tabela generica.
     */
    public function getNextFieldOrder(CamposTabelasGenericasVO $dados)
    {

        $dados->mandatoryProp(array('codtabelagenerica'));

        $sql = " SELECT
                COALESCE(MAX(ordem),0)+1 AS ordem
                 FROM  {$this->getSchema('campostabelasgenericas')} p
				 WHERE p.reciclar = false
				 AND p.codtabelagenerica = {$dados->codtabelagenerica} ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    // Checa a existência de nome duplicado
    public function checkExistentName(CamposTabelasGenericasVO $dados)
    {

        $dados->mandatoryProp(array('nome', 'codtabelagenerica'));

        $arr = $this->select("SELECT nome FROM {$this->getSchema('campostabelasgenericas')}
                                WHERE nome = '{$dados->nome}'
								AND codtabelagenerica = {$dados->codtabelagenerica}
								AND codcampotabelagenerica != {$dados->codcampotabelagenerica} ");

        return (getCounter($arr) > 0);

    }

    public function alterarDadosAMF(CamposTabelasGenericasVO $dados)
    {

        if ($this->getBoolean($dados->referenciaapi) && $this->checkRefereceExists($dados)) {
            throw new SequenceException("Já existe outro campo selecionado como referencia para esta tabela");
        }

        if (empty($dados->ordem)) {
            $dados->ordem = $this->getNextFieldOrder($dados)[0]->ordem;
        }

        if (!empty($dados->nome) && $this->checkExistentName($dados)) {
            throw new SequenceException("Este nome já está em uso em outro campo desta tabela.");
        }

        //$dados->nome = strtolower(trim(TrataCaracteres::caracteresParaBanco($dados->nome)));
        //$dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $dados->nome = strtolower(trim($dados->nome));
        $dados->descricao = trim($dados->descricao);

        //$dados->dataalteracao = $this->getCurrentDate();

        $this->setTable($this->getSchema("campostabelasgenericas"));
        $this->setFieldAndValue("codtabelagenerica", $dados->codtabelagenerica, QueryManager::$tipo_number);
        $this->setFieldAndValue("tipo", $dados->tipo, QueryManager::$tipo_number);
        $this->setFieldAndValue("formatacao", $dados->formatacao, QueryManager::$tipo_number);
        $this->setFieldAndValue("titulo", $dados->titulo);
        $this->setFieldAndValue("nome", $dados->nome);
        $this->setFieldAndValue("descricao", $dados->descricao);
        $this->setFieldAndValue("valorpadrao", $dados->valorpadrao);
        $this->setFieldAndValue("opcoes", $dados->opcoes);
        $this->setFieldAndValue("ordem", $dados->ordem, QueryManager::$tipo_number);
        $this->setFieldAndValue("pertence", $dados->pertence, QueryManager::$tipo_number);
        $this->setFieldAndValue("dataalteracao", $this->getCurrentDate(), QueryManager::$tipo_data);
        $this->setFieldAndValue("ocultar", $dados->ocultar, QueryManager::$tipo_bool, $this->emptyRec, true);
        $this->setFieldAndValue("obrigatorio", $dados->obrigatorio, QueryManager::$tipo_bool, $this->emptyRec, true);
        $this->setFieldAndValue("editavel", $dados->editavel, QueryManager::$tipo_bool, $this->emptyRec, true);
        $this->setFieldAndValue("referenciaapi", $dados->referenciaapi, QueryManager::$tipo_bool, $this->emptyRec, true);
        $this->setFieldAndValue("codtabelarelacional", $dados->codtabelarelacional, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcamporelacional", $dados->codcamporelacional, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codgrupocampotabelagenerica", $dados->codgrupocampotabelagenerica, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcampotabelagenerica", $dados->codcampotabelagenerica, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        // Reordenacao de campos
        $this->executeSql("select {$this->getSchema()}.ordena_campostabelasgenericas({$dados->codtabelagenerica},{$dados->codcampotabelagenerica},{$dados->ordem})");

        return $this->getObjetoDados();
    }

    public function deletarDadosAMF(CamposTabelasGenericasVO $dados = null)
    {

        $this->delete("DELETE FROM  {$this->getSchema('campostabelasgenericas')}
									WHERE codcampotabelagenerica = {$dados->codcampotabelagenerica}
									AND codtabelagenerica = {$dados->codtabelagenerica}
									AND pertence = 2 ");
        return $this->getObjetoDados();

    }

    /**
     * Check if there's another field into especific
     * tabela that use some field like reference
     */
    public function checkRefereceExists(CamposTabelasGenericasVO $dados)
    {

        $dados->mandatoryProp(array("codtabelagenerica", "codcampotabelagenerica"));

        $sql = " SELECT
				 p.*
				 FROM  {$this->getSchema('campostabelasgenericas')} p
				 WHERE reciclar = false ";

        $sql .= " AND codtabelagenerica = {$dados->codtabelagenerica} ";

        $sql .= " AND codcampotabelagenerica != {$dados->codcampotabelagenerica} ";

        $sql .= " AND referenciaapi = true ";

        return count(parent::select($sql)) > 0;

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(CamposTabelasGenericasVO $dados)
    {
        if (empty($dados->codcampotabelagenerica)) {
            $dados->codcampotabelagenerica = $this->inserirDadosAMF($dados)->codcampotabelagenerica;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        if ($dados->formatacao == CamposTabelasGenericas::FORMAT_FIELD_RELACIONAL) {

            if (empty($dados->codtabelarelacional)) {
                throw new SequenceException("Campos com formatação de relacionamento, precisam tem tabela relacional indicada.");

            }

            $tabelaPortadora = $this->row('tabelasgenericas', 'codtabelagenerica', $dados->codtabelagenerica);
            $tabelaRelacional = $this->row('tabelasgenericas', 'codtabelagenerica', $dados->codtabelarelacional);
            $dados->nome = $tabelaPortadora->get("nome") . "_" . COMP_TAB_GEN . $tabelaRelacional->get("nome");

        }

        if ($dados->formatacao == CamposTabelasGenericas::FORMAT_FIELD_MAPEAMENTO) {

            if (empty($dados->codtabelarelacional)) {
                throw new SequenceException("Campos com formatação de mapeamento, precisam ter tabela relacional indicada.");
            }

            if (empty($dados->codcamporelacional)) {
                throw new SequenceException("Campos com formatação de mapeamento, precisam ter um campo relacional indicado.");
            }

            $campo = $this->row('campostabelasgenericas', 'codcampotabelagenerica', $dados->codcamporelacional);
            $dados->tipo = $campo->get("tipo");

        }

        $dados->mandatoryProp(array("nome", "pertence", "titulo", "tipo", "formatacao", "codtabelagenerica", "codcampotabelagenerica"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }
    public function excluir(CamposTabelasGenericasVO $dados)
    {
        $dados->mandatoryProp(array("codcampotabelagenerica"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("campostabelasgenericas")}
									WHERE codcampotabelagenerica = {$dados->codcampotabelagenerica} ");
        //return $obQuery->getObjetoDados();
    }

}
