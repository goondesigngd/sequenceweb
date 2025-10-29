<?php

class MotivosTicketsAtendimento extends ADAO
{

    public function listarDadosAMF(MotivosTicketsAtendimentoVO $dados = null)
    {

        $sql = " SELECT
                 m.codmotivoticketatendimento AS id,
                 (SELECT nome FROM {$this->getSchema('tabelasgenericas')} WHERE codtabelagenerica = m.codtabelagenerica ) as tabelagenerica,
				 m.*
				 FROM  {$this->getSchema('motivosticketsatendimento')} m
				 WHERE 1=1 ";

        if (!empty($dados->codmotivoticketatendimento)) {
            $sql .= " AND p.codmotivoticketatendimento = {$dados->codmotivoticketatendimento} ";
        }

        if (!empty($dados->descricao)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
            ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";

        }

        $sql .= " ORDER BY p.descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(MotivosTicketsAtendimentoVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("motivosticketsatendimento")} m
						WHERE inativar = false ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(MotivosTicketsAtendimentoVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codmotivoticketatendimento) AS proximocodigo
												FROM " . $obQuery->getSchema('motivosticketsatendimento') . " a
												WHERE a.descricao is null
												AND 1=1 ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('motivosticketsatendimento') . "(
            									codmotivoticketatendimento, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codmotivoticketatendimento),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('motivosticketsatendimento'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(MotivosTicketsAtendimentoVO $dados)
    {

        $dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($this->getSchema("motivosticketsatendimento"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codtabelagenerica", $dados->codtabelagenerica, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("coddepartamentoticketatendimento", $dados->coddepartamentoticketatendimento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codmotivoticketatendimento", $dados->codmotivoticketatendimento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(MotivosTicketsAtendimentoVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $motivosticketsatendimentoVO = new MotivosTicketsAtendimentoVO();
                $motivosticketsatendimentoVO->codmotivoticketatendimento = $dados->selects[$i];
                $this->excluir($motivosticketsatendimentoVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(MotivosTicketsAtendimentoVO $dados)
    {

        $dados->mandatoryProp(array("codmotivoticketatendimento"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('motivosticketsatendimento')}
									WHERE codmotivoticketatendimento = {$dados->codmotivoticketatendimento} ");

    }

    /**
     * Load all records
     */
    public function getAll(MotivosTicketsAtendimentoVO $dados = null)
    {

        $sql = " SELECT
                codmotivoticketatendimento as id,
                (SELECT nome FROM {$this->getSchema('tabelasgenericas')} WHERE codtabelagenerica = m.codtabelagenerica ) as tabelagenerica,
                (SELECT descricao FROM {$this->getSchema('departamentosticketatendimento')} WHERE coddepartamentoticketatendimento = m.coddepartamentoticketatendimento ) as departamento,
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

    public function toggleInativar(MotivosTicketsAtendimentoVO $dados)
    {
        $dados->mandatoryProp(["codmotivoticketatendimento", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("motivosticketsatendimento"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codmotivoticketatendimento", $dados->codmotivoticketatendimento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(MotivosTicketsAtendimentoVO $dados = null)
    {

        $sql = " SELECT count(codmotivoticketatendimento) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(MotivosTicketsAtendimentoVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('motivosticketsatendimento')} m
	            WHERE 1=1 ";

        if (!empty($dados->codmotivoticketatendimento)) {
            $sql .= " AND codmotivoticketatendimento = {$dados->codmotivoticketatendimento} ";
        }

        if (!empty($dados->codtabelagenerica)) {
            $sql .= " AND codtabelagenerica = {$dados->codtabelagenerica} ";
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
    public function insertNewBlock(MotivosTicketsAtendimentoVO $dados)
    {

        $model = new MotivosTicketsAtendimento();
        $model->lastOperation = QueryManager::$update_op;

        if (!empty($dados->id)) {
            $dados->codmotivoticketatendimento = $dados->id;
        }

        if (empty($dados->codmotivoticketatendimento)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codmotivoticketatendimento = $model->inserirDadosAMF()->proximocodigo;

        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;
    }

    public function getAllToApi(MotivosTicketsAtendimentoFilterVO $dados = null)
    {
        $this->sql = " SELECT
        codmotivoticketatendimento AS id,
        * " . $this->filterToApi($dados);

        if (!empty($dados->codcategoriaproduto)) {
            $this->sql .= " AND codmotivoticketatendimento = {$dados->codmotivoticketatendimento} ";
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

    public function countDataToApi(MotivosTicketsAtendimentoFilterVO $dados = null)
    {
        $this->sql = " SELECT count(codmotivoticketatendimento) " . $this->filterToApi($dados);

        if (!empty($dados->codmotivoticketatendimento)) {
            $sql .= " AND codmotivoticketatendimento = {$dados->codmotivoticketatendimento} ";
        }

        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    public function filterToApi(MotivosTicketsAtendimentoFilterVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('motivosticketsatendimento')} WHERE inativar=false ";

        if (!empty($dados->codmotivoticketatendimento)) {
            $sql .= " AND codmotivoticketatendimento = {$dados->codmotivoticketatendimento} ";
        }

        if (!empty($dados->descricao)) {

            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||descricao||' '))
                    ILIKE '%'||{$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}('{$dados->descricao}'))||'%' ";

        }

        return $sql;
    }

// Endereços
    public function getListEtapas(Request $request, Response $response, $args = null)
    {
        $vo = new EnderecosVO();
        $vo->codcadastro = $this->getVal($args, 'codmotivoticketatendimento');

        $model = new Etapas();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneEtapas(Request $request, Response $response, $args = null)
    {
        $vo = new EnderecosVO();
        $vo->codcadastro = $this->getVal($args, 'codmotivoticketatendimento');
        $vo->codendereco = $this->getVal($args, 'codendereco');

        $model = new Etapas();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveEtapas(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new EnderecosVO);

            //$this->validator->validateAllByConfig($vo, "enderecos", (empty($vo->codmotivoticketatendimento) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            $model = new Etapas();
            $id = $model->insertNew($vo);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codcadastro' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeEtapas(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new EnderecosVO();
            $vo->codendereco = $this->getVal($args, 'codmotivoticketatendimento');

            $model = new Etapas();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiEtapas(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new EnderecosVO();
                $vo->codmotivoticketatendimento = $this->getVal($item, 'codmotivoticketatendimento');

                $model = new Etapas();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

}
