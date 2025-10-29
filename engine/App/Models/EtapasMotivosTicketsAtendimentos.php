<?php

class EtapasMotivosTicketsAtendimentos extends ADAO
{

    public function listarDadosAMF(EtapasMotivosTicketsAtendimentosVO $dados = null)
    {

        $sql = " SELECT
                 p.codetapamotivoticketatendimento AS id,
				 p.*
				 FROM  {$this->getSchema('etapasmotivosticketsatendimentos')} p
				 WHERE p.reciclar = false ";

        if (!empty($dados->codetapamotivoticketatendimento)) {
            $sql .= " AND p.codetapamotivoticketatendimento = {$dados->codetapamotivoticketatendimento} ";
        }

        if (!empty($dados->descricao)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";

        }

        $sql .= " ORDER BY p.descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(EtapasMotivosTicketsAtendimentosVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("etapasmotivosticketsatendimentos")} m
						WHERE inativar = false
						AND reciclar = false ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    /**
     * Lista somente as etapasmotivosticketsatendimentos vinculada a produtos
     */
    public function listFormProducts(EtapasMotivosTicketsAtendimentosVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("etapasmotivosticketsatendimentos")} m
						WHERE inativar = false
                        AND reciclar = false ";

        // somente carrega grupo1 se houve produtos relacionados a este grupo
        $this->sql .= " AND ((select count(p.codproduto) FROM {$this->getSchema("produtos")}  p
                        WHERE p.codetapamotivoticketatendimento = m.codetapamotivoticketatendimento
                        AND p.inativar = false
                        AND p.reciclar = false
                        AND p.codloja = {$dados->codloja}
                        LIMIT 1) > 0 ) ";

        if (!empty($dados->codloja)) {
            // grupo não podem trazer grupo nulos ao determinar uma loja
            //$this -> sql .= " AND (gp1.codloja = {$dados->codloja} OR gp1.codloja IS NULL)";
            //$this->sql .= " AND p.codloja = {$dados->codloja} ";
            //$this->lock = false;
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(EtapasMotivosTicketsAtendimentosVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codetapamotivoticketatendimento) AS proximocodigo
												FROM " . $obQuery->getSchema('etapasmotivosticketsatendimentos') . " a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('etapasmotivosticketsatendimentos') . "(
            									codetapamotivoticketatendimento, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codetapamotivoticketatendimento),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('etapasmotivosticketsatendimentos'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(EtapasMotivosTicketsAtendimentosVO $dados)
    {

        //$dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($this->getSchema("etapasmotivosticketsatendimentos"));
        $this->setFieldAndValue("codmotivoticketatendimento", $dados->codmotivoticketatendimento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("duracao", $dados->duracao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codetapamotivoticketatendimento", $dados->codetapamotivoticketatendimento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(EtapasMotivosTicketsAtendimentosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $EtapasMotivosTicketsAtendimentosVO = new EtapasMotivosTicketsAtendimentosVO();
                $EtapasMotivosTicketsAtendimentosVO->codetapamotivoticketatendimento = $dados->selects[$i];
                $this->excluir($EtapasMotivosTicketsAtendimentosVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(EtapasMotivosTicketsAtendimentosVO $dados)
    {

        $dados->mandatoryProp(array("codetapamotivoticketatendimento"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('etapasmotivosticketsatendimentos')}
									WHERE codetapamotivoticketatendimento = {$dados->codetapamotivoticketatendimento} ");

    }

    /**
     * Load all records
     */
    public function getAll(EtapasMotivosTicketsAtendimentosVO $dados = null)
    {

        $sql = " SELECT
                codetapamotivoticketatendimento as id,
                * " . $this->getFilter($dados);

        if (getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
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

    public function toggleInativar(EtapasMotivosTicketsAtendimentosVO $dados)
    {
        $dados->mandatoryProp(["codetapamotivoticketatendimento", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("etapasmotivosticketsatendimentos"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codetapamotivoticketatendimento", $dados->codetapamotivoticketatendimento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(EtapasMotivosTicketsAtendimentosVO $dados = null)
    {

        $sql = " SELECT count(codetapamotivoticketatendimento) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(EtapasMotivosTicketsAtendimentosVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('etapasmotivosticketsatendimentos')}
	            WHERE reciclar = false ";

        if (!empty($dados->codetapamotivoticketatendimento)) {
            $sql .= " AND codetapamotivoticketatendimento = {$dados->codetapamotivoticketatendimento} ";
        }

        if (!empty($dados->codmotivoticketatendimento)) {
            $sql .= " AND codmotivoticketatendimento = {$dados->codmotivoticketatendimento} ";
        }

        if (!empty($dados->descricao)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";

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

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewBlock(EtapasMotivosTicketsAtendimentosVO $dados)
    {

        $model = new EtapasMotivosTicketsAtendimentos();
        $model->lastOperation = QueryManager::$update_op;

        if (!empty($dados->id)) {
            $dados->codetapamotivoticketatendimento = $dados->id;
        }

        if (empty($dados->codetapamotivoticketatendimento)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codetapamotivoticketatendimento = $model->inserirDadosAMF()->proximocodigo;

        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;
    }

    public function getAllToApi(EtapasMotivosTicketsAtendimentosFilterVO $dados = null)
    {
        $this->sql = " SELECT codetapamotivoticketatendimento AS id, descricao " . $this->filterToApi($dados);

        if (!empty($dados->codcategoriaproduto)) {
            $this->sql .= " AND codetapamotivoticketatendimento = {$dados->codetapamotivoticketatendimento} ";
        }

        $this->sql .= " ORDER BY descricao ASC ";

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function countDataToApi(EtapasMotivosTicketsAtendimentosFilterVO $dados = null)
    {
        $this->sql = " SELECT count(codetapamotivoticketatendimento) " . $this->filterToApi($dados);

        if (!empty($dados->codetapamotivoticketatendimento)) {
            $sql .= " AND codetapamotivoticketatendimento = {$dados->codetapamotivoticketatendimento} ";
        }

        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    public function filterToApi(EtapasMotivosTicketsAtendimentosFilterVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('etapasmotivosticketsatendimentos')} WHERE reciclar = false ";

        if (!empty($dados->codetapamotivoticketatendimento)) {
            $sql .= " AND codetapamotivoticketatendimento = {$dados->codetapamotivoticketatendimento} ";
        }

        if (!empty($dados->descricao)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
                    ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";

        }

        return $sql;
    }

    public function getFirstFromMotive(EtapasMotivosTicketsAtendimentosVO $dados)
    {

        $dados->mandatoryProp(array("codmotivoticketatendimento"));

        $sql = " SELECT * FROM {$this->getSchema('etapasmotivosticketsatendimentos')}
                 WHERE inativar=false
                 AND codmotivoticketatendimento={$dados->codmotivoticketatendimento}
                 ORDER BY codetapamotivoticketatendimento ASC
                 LIMIT 1 ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

}
