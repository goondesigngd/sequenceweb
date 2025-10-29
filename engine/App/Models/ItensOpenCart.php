<?php

class ItensOpenCart extends ADAO
{

    public function listarDadosAMF(ItensOpenCartVO $dados = null)
    {
        $this->sql = " SELECT p.descricao AS descproduto, p.referencia, pp.*, pp.coditenopencart AS id,
                        coalesce((SELECT nome FROM {$this->getSchema('cadastros')} WHERE codcadastro = pp.codcliente AND reciclar = false LIMIT 1),'Anônimo') AS cliente
                        FROM {$this->getSchema("itensopencart")} pp
                        LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = pp.codproduto
                        WHERE pp.reciclar = false
                        AND p.reciclar = false ";

        if (!empty($dados->id)) {
            $this->sql .= " AND pp.coditenopencart = {$dados->id} ";
        }

        if (!empty($dados->coditenopencart)) {
            $this->sql .= " AND pp.coditenopencart = {$dados->coditenopencart} ";
        }

        if (!empty($dados->codpedidovenda)) {
            $this->sql .= " AND pp.codpedidovenda = {$dados->codpedidovenda} ";
        }

        if (!empty($dados->codprodutopedidovenda)) {
            $this->sql .= " AND pp.codprodutopedidovenda = {$dados->codprodutopedidovenda} ";
        }

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND pp.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND pp.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->opencartnumber)) {
            $this->sql .= " AND pp.opencartnumber ILIKE '%{$dados->opencartnumber}%' ";
        }

        if (!empty($dados->datainclusaoinicial)) {
            $this->sql .= " AND pp.datainclusao >= '{$dados->datainclusaoinicial}' ";
        }

        if (!empty($dados->datainclusaofinal)) {
            $this->sql .= " AND pp.datainclusao <= '{$dados->datainclusaofinal}' ";
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY coditenopencart ASC";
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

    public function listToServices(ItensOpenCartVO $dados)
    {

        $dados->mandatoryProp(array("opencartnumber"));

        $this->sql = "
        SELECT
        i.*,
        p.descricao as descprod,
		p.venda ,
		p.tipo ,
		p.codsuperior ,
        p.referencia,
        p.infoproduto,
        p.sku,
        p.fretegratis
        FROM {$this->getSchema("itensopencart")} i
        INNER JOIN {$this->getSchema("produtos")} p ON p.codproduto = i.codproduto
        WHERE p.reciclar = false AND p.inativar = false";

        if (!empty($dados->opencartnumber)) {
            $this->sql .= " AND i.opencartnumber = '{$dados->opencartnumber}' ";
            $this->lock = false;
        }

        if (!empty($dados->codloja)) {
            $this->sql .= " AND i.codloja = {$dados->codloja} ";
            $this->lock = false;
        }

        if (!empty($dados->estagio)) {
            $this->sql .= " AND i.estagio = {$dados->estagio} ";
            $this->lock = false;
        }

        // you could entrace with any sql conditions, in not, =, or, !=, ...
        if ($dados->sqlcondition) {
            $this->sql .= $this->queryManager->getPreparedSqlCondition($dados->sqlcondition);
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND i.coditenopencart = 0 ";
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

    public function getListToDashboard(ItensOpenCartVO $dados = null)
    {

        $sql = " SELECT
        i.*
        FROM {$this->getSchema("itensopencart")} i
        WHERE i.reciclar = false ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    /**
     *
     */
    public function countToItens(ItensOpenCartVO $dados)
    {
        $dados->mandatoryProp(array("opencartnumber", "codproduto"));

        $sql = "SELECT
                sum(i.quantidade) AS quantidade
                FROM {$this->getSchema("itensopencart")} i
                WHERE i.reciclar = false
                AND i.opencartnumber = '{$dados->opencartnumber}'
                AND i.codloja = {$dados->codloja}
                AND i.codproduto = {$dados->codproduto} ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    // list to calc frete
    public function listToCalcFrete(ItensOpenCartVO $dados)
    {

        $dados->mandatoryProp(array("opencartnumber"));

        $this->sql = "

        SELECT * FROM (SELECT
        i.codproduto,
        MAX(case when p.fretegratis = true then 1 ELSE 2 END) AS fretegratis,
        SUM(i.quantidade) AS quantidade
        FROM {$this->getSchema("itensopencart")} i
        INNER JOIN {$this->getSchema("produtos")} p ON p.codproduto = i.codproduto
        WHERE opencartnumber = '{$dados->opencartnumber}'
        AND p.infoproduto = false
        GROUP BY i.codproduto) AS itens
        ORDER BY fretegratis ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    /*** funcao usada para troca o estagio de todos os itens do opencart ***/
    public function changeStatusItensOpenCart(ItensOpenCartVO $dados)
    {

        $dados->mandatoryProp(array("opencartnumber", "estagio"));

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("itensopencart"));
        $obQuery->setFieldAndValue("estagio", $dados->estagio, QueryManager::$tipo_number);
        $obQuery->setFieldAndValueWhereCondition("opencartnumber", $dados->opencartnumber, QueryManager::$tipo_char);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        return $obQuery->getObjetoDados();
    }

    /*** funcao usada para troca o estagio de todos os itens do opencart ***/
    public function setCepItensOpenCart(ItensOpenCartVO $dados)
    {

        $dados->mandatoryProp(array("opencartnumber", "cep"));

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("itensopencart"));
        $obQuery->setFieldAndValue("cep", $dados->cep, QueryManager::$tipo_char);
        $obQuery->setFieldAndValueWhereCondition("opencartnumber", $dados->opencartnumber, QueryManager::$tipo_char);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        return $obQuery->getObjetoDados();
    }

    public function inserirDadosAMF(ItensOpenCartVO $dados)
    {

        $dados->mandatoryProp(array("opencartnumber"));

        $this->setTable($this->getSchema("itensopencart"));

        $this->setFieldAndValue("opencartnumber", $dados->opencartnumber, QueryManager::$tipo_char);
        $this->setReturningFields(array("coditenopencart"), array("proximocodigo"));

        return $this->getNewCodeByInsert();

    }

    public function alterarDadosAMF(ItensOpenCartVO $dados)
    {

        $obQuery = new QueryManager();

        $dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);

        $this->setTable($this->getSchema("itensopencart"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("ip", $dados->ip, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("cep", $dados->cep, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("opencartnumber", $dados->opencartnumber, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codloja", $dados->codloja, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codcliente", $dados->codcliente, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("referencia", $dados->referencia, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datainclusao", $dados->datainclusao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horainclusao", $dados->horainclusao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("coditenopencart", $dados->coditenopencart, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(ItensOpenCartVO $dados)
    {

        $dados->mandatoryProp(array("coditenopencart", "opencartnumber"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("itensopencart")}
									WHERE coditenopencart = {$dados->coditenopencart}
									AND opencartnumber = '{$dados->opencartnumber}' ");

        $this->lastOperation = QueryManager::$delete_op;

        return $obQuery->getObjetoDados();
    }

    /**
     * Insert new produtc just if it does not exists, else update it
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewItens(ItensOpenCartVO $dados)
    {

        $dados->mandatoryProp(array("codloja", "codproduto", "opencartnumber"));

        $this->lastOperation = QueryManager::$update_op;

        $produtosVO = new ProdutosVO();
        $produtosVO->codproduto = $dados->codproduto;

        $modelProdutos = new Produtos();
        $modelProdutos->listarDadosAMF($produtosVO);

        if (getCounter($modelProdutos->result) == 0) {
            throw new SequenceException("Produto {$dados->codproduto} não pode ser localizado.");
        }

        // se info produto, força quantidade sempre 1
        if ($this->getBoolean($modelProdutos->get("infoproduto"))) {
            $dados->quantidade = 1;
        }

        // Insert
        if (empty($dados->coditenopencart)) {

            if ($dados->quantidade <= 0) {
                $dados->quantidade = 1;
            }

            $dados->referencia = $modelProdutos->get("referencia");
            $dados->descricao = $modelProdutos->get("descricao");

            $dados->mandatoryProp(array("descricao", "referencia", "quantidade"));

            $dados->coditenopencart = $this->inserirDadosAMF($dados)->proximocodigo;
            $this->lastOperation = QueryManager::$insert_op;
        }

        /**
         * Check disponibilidade de estoque
         */
        if ($this->getBoolean($modelProdutos->get("controlaestq")) && !$this->getBoolean($modelProdutos->get("permitestqneg")) && $modelProdutos->get("saldoestoquevirtual") < $dados->quantidade) {

            throw new SequenceException("O Produto {$modelProdutos->get('descricao')} possui {$modelProdutos->get("saldoestoquevirtual")} em estoque.");

        }

        /**
         * Check quantidade máxima permitida do produto
         */
        if (($modelProdutos->get("qtdmaxped") > 0) && ($dados->quantidade > 0)) {

            $checkItensOpenCartVO = new ItensOpenCartVO();
            $checkItensOpenCartVO->opencartnumber = $dados->opencartnumber;
            $checkItensOpenCartVO->codproduto = $dados->codproduto;
            $checkItensOpenCartVO->codloja = $dados->codloja;

            $checkQtdItensOpenCart = new ItensOpenCart();
            $checkQtdItensOpenCart->countToItens($checkItensOpenCartVO);

            if (($dados->quantidade > $modelProdutos->get("qtdmaxped")) || ($checkQtdItensOpenCart->get("quantidade") > $modelProdutos->get("qtdmaxped"))) {
                throw new SequenceException("O produto {$modelProdutos->get('descricao')} tem o limite máximo de {$modelProdutos->get("qtdmaxped")} por pedido.");
            }
        }

        /**
         * Mandatory field
         */

        $this->utils->getValueFromArray((array) $dados, "coditenopencart", true);
        $this->utils->getValueFromArray((array) $dados, "quantidade", true);

        $this->emptyRec = false;
        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function excluir(ItensOpenCartVO $dados)
    {
        $dados->mandatoryProp(array("coditenopencart"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("itensopencart")} WHERE coditenopencart = {$dados->coditenopencart} ");
    }

    public function toggleInativar(ItensOpenCartVO $dados)
    {
        $dados->mandatoryProp(["coditenopencart", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("itensopencart"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("coditenopencart", $dados->coditenopencart, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(ItensOpenCartVO $dados = null)
    {
        $this->sql = "SELECT count(coditenopencart) FROM {$this->getSchema("itensopencart")} pp WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND pp.coditenopencart = {$dados->id} ";
        }

        if (!empty($dados->coditenopencart)) {
            $this->sql .= " AND pp.coditenopencart = {$dados->coditenopencart} ";
        }

        if (!empty($dados->codpedidovenda)) {
            $this->sql .= " AND pp.codpedidovenda = {$dados->codpedidovenda} ";
        }

        if (!empty($dados->codprodutopedidovenda)) {
            $this->sql .= " AND pp.codprodutopedidovenda = {$dados->codprodutopedidovenda} ";
        }

        if (!empty($dados->codproduto)) {
            $this->sql .= " AND pp.codproduto = {$dados->codproduto} ";
        }

        if (!empty($dados->codcliente)) {
            $this->sql .= " AND pp.codcliente = {$dados->codcliente} ";
        }

        if (!empty($dados->opencartnumber)) {
            $this->sql .= " AND pp.opencartnumber ILIKE '%{$dados->opencartnumber}%' ";
        }

        if (!empty($dados->datainclusaoinicial)) {
            $this->sql .= " AND pp.datainclusao >= '{$dados->datainclusaoinicial}' ";
        }

        if (!empty($dados->datainclusaofinal)) {
            $this->sql .= " AND pp.datainclusao <= '{$dados->datainclusaofinal}' ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}
