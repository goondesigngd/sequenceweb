<?php

class Cupons extends ADAO
{

    const OPCAO_DESC_PERCENTUAL_PEDIDO = 1;
    const OPCAO_DESC_FIXO_PEDIDO = 2;
    const OPCAO_DESC_FIXO_ITEM = 3;

    public function listarDadosAMF(CuponsVO $dados = null)
    {

        $sql = " SELECT codcupom as id, * {$this->getFilter($dados)} ";
				 

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY descricao ASC";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();
    }

    

    /**
     * Filter SQL
     */
    public function getFilter(CuponsVO $dados = null)
    { 

        $sql = " FROM  {$this->getSchema('cupons')} WHERE reciclar = false ";

        if (!empty($dados->codcupom)) {
            $sql .= " AND codcupom = {$dados->codcupom} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        if (!empty($dados->cupom)) {
            $sql .= " AND cupom ILIKE '%{$dados->cupom}%' ";
        }

        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(descricao,'')||coalesce(cupom,'')||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->seek}'))||'%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = true ";
            } else {
                $sql .= " AND inativar = false ";
            }
        }

        return $sql;

    }


    public function countData(CuponsVO $dados = null)
    {

        parent::select("SELECT count(codcupom) {$this->getFilter($dados)} ");

        return parent::getObjetoDados();
    }

    public function listToServices(CuponsVO $dados)
    {

        $sql = " SELECT  *
						FROM {$this->getSchema("cupons")}
						WHERE inativar = false
						AND reciclar = false ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Check if cupom exist, and it is avaiabled to be used
     */
    public function validateCupom(CuponsVO $dados)
    {

        $dados->mandatoryProp(array("cupom"));

        $dados->cupom = trim($dados->cupom);

        $tmpstmp = $this->getCurrentDate().' '. $this->getCurrentTime();

        $sql = " SELECT *
						FROM {$this->getSchema("cupons")}
						WHERE inativar = false
						AND reciclar = false
						AND cupom = '{$dados->cupom}'
                        AND '{$tmpstmp}' 
                        BETWEEN datavalidadeinicio+horavalidadeinicio AND (datavalidadefim+horavalidadefim ) ";

        if (!empty($dados->codloja)) {
            $sql .= " AND (codloja = {$dados->codloja} OR codloja IS NULL)";
        }

        //throw new SequenceException($sql);
        

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(CuponsVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codcupom) AS proximocodigo
												FROM " . $obQuery->getSchema('cupons') . " a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('cupons') . "(
            									codcupom, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codcupom),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('cupons'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(CuponsVO $dados)
    {

        $obQuery = new QueryManager();

        if (empty($dados->cupom)) {
            $dados->cupom = $this->getSimpleID($dados->codcupom);
        }

        // torna todos os cupons maiusculos
        $dados->cupom = strtoupper($this->createSlug($dados->cupom));

        $this->setTable($obQuery->getSchema("cupons"));
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("cupom", $dados->cupom, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("opcaodesconto", $dados->opcaodesconto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valor", $dados->valor, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valorminimo", $dados->valorminimo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datavalidadeinicio", $dados->datavalidadeinicio, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horavalidadeinicio", $dados->horavalidadeinicio, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("datavalidadefim", $dados->datavalidadefim, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horavalidadefim", $dados->horavalidadefim, QueryManager::$tipo_time, $this->emptyRec);

        $this->setFieldAndValue("limiteporcliente", $dados->limiteporcliente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("limiteporcupom", $dados->limiteporcupom, QueryManager::$tipo_number, $this->emptyRec);

        $this->setFieldAndValue("inativar", $dados->inativar);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcupom", $dados->codcupom, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(CuponsVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $CuponsVO = new CuponsVO();
                $CuponsVO->codcupom = $dados->selects[$i];
                $this->deleteRow($CuponsVO);
            }
        } else {
            $this->deleteRow($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function deleteRow(CuponsVO $dados)
    {

        $dados->mandatoryProp(array("codcupom"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('cupons')}
									WHERE codcupom = {$dados->codcupom} ");

    }

    // Smart insert
    public function insertNew(CuponsVO $dados)
    {

        if (empty($dados->codcupom)) {
            $dados->codcupom = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao"));

        $this->alterarDadosAMF($dados);

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewCupons(CuponsVO $dados)
    {
        if (empty($dados->codcupom)) {
            $dados->codcupom = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        if (empty($dados->datavalidadeinicio)) {
            $dados->datavalidadeinicio = $this->getCurrentDate();
        }

        if (empty($dados->horavalidadeinicio)) {
            $dados->horavalidadeinicio = $this->getCurrentTime();
        }

        if (empty($dados->datavalidadefim)) {
            $dados->datavalidadefim = $this->getCurrentDate(+30);
        }

        if (empty($dados->horavalidadefim)) {
            $dados->horavalidadefim = $this->getCurrentTime();
        }

        $dados->mandatoryProp(array("descricao", "codcupom"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }
    public function excluir(CuponsVO $dados)
    {
        $dados->mandatoryProp(array("codcupom"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("cupons")}
									WHERE codcupom = {$dados->codcupom} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(CuponsVO $dados)
    {
        $dados->mandatoryProp(["codcupom", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("cupons"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcupom", $dados->codcupom, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }



}
