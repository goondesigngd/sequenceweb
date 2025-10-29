<?php

class EtapasPedidosCompra extends ADAO
{

    public function listarDadosAMF(EtapasPedidosCompraVO $dados = null)
    {

        $this->sql = " SELECT codetapapedidocompra AS id, * FROM  {$this->getSchema('etapaspedidoscompra')} WHERE 1=1 ";

        if (!empty($dados->codetapapedidocompra)) {
            $this->sql .= " AND codetapapedidocompra = {$dados->codetapapedidocompra} ";
        }

        if (!empty($dados->statusexterno)) {
            $this->sql .= " AND statusexterno = '{$dados->statusexterno}' ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND inativar = true ";
            } else {
                $this->sql .= " AND inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY sequencia ASC";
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

    public function inserirDadosAMF(EtapasPedidosCompraVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codetapapedidocompra) AS proximocodigo
												FROM " . $obQuery->getSchema('etapaspedidoscompra') . " a
												WHERE a.descricao is null ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('etapaspedidoscompra') . "(
            codetapapedidocompra, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codetapapedidocompra),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('etapaspedidoscompra'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(EtapasPedidosCompraVO $dados)
    {

        $dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($this->getSchema("etapaspedidoscompra"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("titulo", $dados->titulo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("sequencia", $dados->sequencia, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("instrucao", $dados->instrucao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("color", $dados->color, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("enviaemailcliped", $dados->enviaemailcliped, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("enviaemaillojped", $dados->enviaemaillojped, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("enviaemailfornped", $dados->enviaemailfornped, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("enviaanexopedido", $dados->enviaanexopedido, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("permitemensagem", $dados->permitemensagem, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("statusexterno", $dados->statusexterno, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("fluxoestoque", $dados->fluxoestoque, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codetapapedidocompra", $dados->codetapapedidocompra, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function toggleInativar(EtapasPedidosCompraVO $dados)
    {
        $dados->mandatoryProp(["codetapapedidocompra", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("etapaspedidoscompra"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codetapapedidocompra", $dados->codetapapedidocompra, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(EtapasPedidosCompraVO $dados = null)
    {
        $this->sql = " SELECT count(codetapapedidocompra) FROM  {$this->getSchema('etapaspedidoscompra')} WHERE 1=1 ";

        if (!empty($dados->codetapapedidocompra)) {
            $this->sql .= " AND codetapapedidocompra = {$dados->codetapapedidocompra} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND inativar = true ";
            } else {
                $this->sql .= " AND inativar = false ";
            }
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function excluir(EtapasPedidosCompraVO $dados)
    {
        $dados->mandatoryProp(array("codetapapedidocompra"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('etapaspedidoscompra')} WHERE codetapapedidocompra = {$dados->codetapapedidocompra} ");

    }

    public function insertNew(EtapasPedidosCompraVO $dados)
    {
        $model = new EtapasPedidosCompra();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codetapapedidocompra)) {
            $model->lastOperation = QueryManager::$insert_op;
            $dados->codetapapedidocompra = $model->inserirDadosAMF($dados)->proximocodigo;
        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);
    }

    public function getFirstSequence()
    {

        $sql = " SELECT * FROM {$this->getSchema('etapaspedidoscompra')}
                    WHERE inativar = false
                    ORDER BY sequencia ASC
                    LIMIT 1 ";

        parent::select($sql);
        return parent::getObjetoDados();

    }

    public function getSecondSequence()
    {
        $sql = " SELECT * FROM {$this->getSchema('etapaspedidoscompra')}
								WHERE inativar = false
								ORDER BY sequencia ASC
								LIMIT 1 OFFSET 1";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listarDadosToApi(EtapasPedidosCompraVO $dados = null)
    {
        $this->sql = " SELECT codetapapedidocompra AS id, codloja, descricao, titulo, sequencia, inativar
                        FROM {$this->getSchema('etapaspedidoscompra')}
                        WHERE inativar = false
                        ORDER BY sequencia ASC ";

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset}";
        }

        parent::select($this->sql);
        return parent::getObjetoDados();
    }

    public function countDataToApi(EtapasPedidosCompraVO $dados = null)
    {
        $this->sql = " SELECT count(codetapapedidocompra) FROM {$this->getSchema('etapaspedidoscompra')} WHERE inativar = false ";
        parent::select($this->sql);
        return parent::getObjetoDados();
    }

}
