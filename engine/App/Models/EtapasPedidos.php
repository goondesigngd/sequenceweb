<?php

class EtapasPedidos extends ADAO
{

    /**
     * Tipocontrole para filtro nos pedidos
     * 1 = Interno (utilizados somente pelo usuário do sistema)
     * 2 = Externo (utilizados por APIs)
     * 3 = Ambos (utilizado pelos dois)
     */
    const TIPO_CONTROLE_INTERNO = 1;
    const TIPO_CONTROLE_EXTERNO = 2;
    const TIPO_CONTROLE_AMBOS = 3;

    const FLUXO_ESTOQUE_ENTRADA = 1;
    const FLUXO_ESTOQUE_SAIDA = 2;
    const FLUXO_ESTOQUE_AMBOS = 3;

    const TIPO_ESTOQUE_FISICO = Estoques::TIPOESTOQUE_FISICO;
    const TIPO_ESTOQUE_VIRTUAL = Estoques::TIPOESTOQUE_VIRTUAL;

    const ACAO_ORCAMENTO_VENDA_NADA = 1;
    const ACAO_ORCAMENTO_VENDA_BLOQUEIA = 2;
    const ACAO_ORCAMENTO_VENDA_LIBERA = 3;

    const TIPO_MOVIMENTO_CHECKIN_MERCADORIA_NENHUM = 1;
    const TIPO_MOVIMENTO_CHECKIN_MERCADORIA_ENTRADA = 2;
    const TIPO_MOVIMENTO_CHECKIN_MERCADORIA_SAIDA = 3;

    public function listarDadosAMF(EtapasPedidosVO $dados = null)
    {

        $sql = " SELECT
				 *
				 FROM  {$this->getSchema('etapaspedidos')}
				 WHERE reciclar = false ";

        if (!empty($dados->sequencia)) {
            $sql .= " AND sequencia = {$dados->sequencia} ";
        }

        if (!empty($dados->tipocontrole)) {
            $sql .= " AND tipocontrole = {$dados->tipocontrole} ";
        }

        $sql .= " ORDER BY sequencia ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Lista etapas do pedido, não havendo parametros,
     * não trás registros.
     * @return array();
     */
    public function listToServices(EtapasPedidosVO $dados)
    {

        $this->sql = " SELECT * FROM {$this->getSchema('etapaspedidos')}
								WHERE reciclar = false ";

        if (!empty($dados->codetapapedido)) {
            $this->sql .= " AND codetapapedido = {$dados->codetapapedido} ";
            $this->lock = false;
        }

        if (!empty($dados->sequencia)) {
            $this->sql .= " AND sequencia = {$dados->sequencia} ";
            $this->lock = false;
        }

        if (!empty($dados->statusexterno)) {
            $this->sql .= " AND statusexterno = '{$dados->statusexterno}' ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND codetapapedido = 0 ";
        }

        if (getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset} ";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    /**
     * Get the first register where the sequence field has the value like 1
     * @return array();
     */
    public function getFirstSequence()
    {

        $sql = " SELECT * FROM {$this->getSchema('etapaspedidos')}
								WHERE reciclar = false
                                AND inativar = false
								ORDER BY sequencia ASC
								LIMIT 1 ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function getSecondSequence()
    {
        $sql = " SELECT * FROM {$this->getSchema('etapaspedidos')}
								WHERE reciclar = false
                                AND inativar = false
								ORDER BY sequencia ASC
								LIMIT 1 OFFSET 1";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(EtapasPedidosVO $dados = null)
    {

        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codetapapedido) AS proximocodigo
												FROM " . $obQuery->getSchema('etapaspedidos') . " a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('etapaspedidos') . "(
            									codetapapedido, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codetapapedido),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('etapaspedidos'));

        return $obQuery->getCodigoRegistro();
    }

    /**
     * Alteração de etapas do pedido de vendas
     */
    public function alterarDadosAMF(EtapasPedidosVO $dados)
    {

        //$dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($this->getSchema("etapaspedidos"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("titulo", $dados->titulo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("sequencia", $dados->sequencia, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("statusexterno", $dados->statusexterno, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("diasprazo", $dados->diasprazo, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipocontrole", $dados->tipocontrole, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipoestoque", $dados->tipoestoque, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("modeloemail", $dados->modeloemail, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("instrucao", $dados->instrucao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("envialinkboleto", $dados->envialinkboleto, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("enviaemailcliped", $dados->enviaemailcliped, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("enviaemailvendped", $dados->enviaemailvendped, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("enviaemaillojped", $dados->enviaemaillojped, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("enviaanexopedido", $dados->enviaanexopedido, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("listarprodutos", $dados->listarprodutos, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("informapostagem", $dados->informapostagem, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("color", $dados->color, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("permitemensagemcomprador", $dados->permitemensagemcomprador, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("fluxoestoque", $dados->fluxoestoque, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("acaoorcamentovenda", $dados->acaoorcamentovenda, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipomovimentocheckinmercadoria", $dados->tipomovimentocheckinmercadoria, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codetapapedido", $dados->codetapapedido, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(EtapasPedidosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new EtapasPedidosVO();
                $vo->codetapapedido = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(EtapasPedidosVO $dados)
    {

        $dados->mandatoryProp(array("codetapapedido"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('etapaspedidos')}
								  WHERE codetapapedido = {$dados->codetapapedido} ");

    }

    /**
     * Load all records
     */
    public function getAll(EtapasPedidosVO $dados = null)
    {

        $sql = " SELECT
                codetapapedido as id,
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

    public function toggleInativar(EtapasPedidosVO $dados)
    {
        $dados->mandatoryProp(["codetapapedido", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("etapaspedidos"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codetapapedido", $dados->codetapapedido, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(EtapasPedidosVO $dados = null)
    {

        $sql = " SELECT count(codetapapedido) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(EtapasPedidosVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('etapaspedidos')}
	            WHERE reciclar = false ";

        if (!empty($dados->codetapapedido)) {
            $sql .= " AND codetapapedido = {$dados->codetapapedido} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->seek)) {
            $sql .= " AND {$this->getSchema('remove_pontuacoes')}({$this->getSchema('remove_acentuacao')}(' '||coalesce(descricao,'')||coalesce(titulo,'')||' '))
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

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewBlock(EtapasPedidosVO $dados)
    {

        $model = new EtapasPedidos();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codetapapedido)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codetapapedido = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

    public function getListToDashboard($codfornecedor = null)
    {
        $dataemissao = date("Y-m-01");

        $subSQL = " SELECT count(p.codpedidovenda)
                        FROM {$this->getSchema("pedidovendas")} p
                        WHERE p.codetapapedido = e.codetapapedido
                        AND p.emissao >= '{$dataemissao}' ";

        if ($codfornecedor) {
            $subSQL .= " AND p.codfornecedor = {$codfornecedor} ";
        }

        $sql = " SELECT
                    ( {$subSQL} ) AS qtditens,
                    e.descricao AS descricao
                    FROM {$this->getSchema('etapaspedidos')} e
                    ORDER BY qtditens DESC, descricao ASC ";

        parent::select($sql);
        return parent::getObjetoDados();
    }

    public function listarDadosToApi(EtapasPedidosVO $dados = null)
    {
        $this->sql = " SELECT codetapapedido as id, descricao, titulo, sequencia FROM {$this->getSchema('etapaspedidos')} WHERE reciclar = false AND inativar = false ";

        if (!empty($dados->codetapapedido)) {
            $this->sql .= " AND codetapapedido = {$dados->codetapapedido} ";
        }

        if (!empty($dados->sequencia)) {
            $this->sql .= " AND sequencia = {$dados->sequencia} ";
        }

        if (!empty($dados->tipocontrole)) {
            $this->sql .= " AND tipocontrole = {$dados->tipocontrole} ";
        }

        $this->sql .= " ORDER BY sequencia ASC ";

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function countDataToApi(EtapasPedidosVO $dados = null)
    {
        $this->sql = " SELECT count(codetapapedido) FROM {$this->getSchema('etapaspedidos')} WHERE reciclar = false AND inativar = false ";

        if (!empty($dados->codetapapedido)) {
            $this->sql .= " AND codetapapedido = {$dados->codetapapedido} ";
        }

        if (!empty($dados->sequencia)) {
            $this->sql .= " AND sequencia = {$dados->sequencia} ";
        }

        if (!empty($dados->tipocontrole)) {
            $this->sql .= " AND tipocontrole = {$dados->tipocontrole} ";
        }

        parent::select($this->sql);
        return parent::getObjetoDados();
    }

}
