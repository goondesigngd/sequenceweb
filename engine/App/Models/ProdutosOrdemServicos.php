<?php

class ProdutosOrdemServicos extends ADAO
{

    public function listarDadosAMF(ProdutosOrdemServicosVO $dados = null)
    {

        $lock = true;

        $sql = " SELECT
				pp.codprodutoordemservico AS id,
				p.descricao AS descproduto,
				p.descricao AS produto,
				p.*,
				pp.*,
				(SELECT razao FROM {$this->getSchema("fornecedores")} WHERE codfornecedor = pp.codcolaborador) AS colaborador
				FROM {$this->getSchema("produtosordemservicos")} pp
				LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = pp.codproduto
				WHERE pp.reciclar = false
				AND p.reciclar = false ";

        if (!empty($dados->codordemservico)) {
            $sql .= " AND pp.codordemservico = {$dados->codordemservico} ";
            $lock = false;
        }

        if (!empty($dados->codprodutoordemservico)) {
            $sql .= " AND pp.codprodutoordemservico = {$dados->codprodutoordemservico} ";
            $lock = false;
        }

        if ($lock) {
            $sql .= " AND pp.codprodutoordemservico = 0";
        }

        $sql .= " ORDER BY codordemservico,codprodutoordemservico, item ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Request new sequential item number
     */
    public function generateNewItem(ProdutosOrdemServicosVO $dados)
    {

        $dados->mandatoryProp(array("codordemservico"));

        $this->sql = " SELECT
				COALESCE(MAX(pp.item),0)+1 AS item
				FROM {$this->getSchema("produtosordemservicos")} pp
				WHERE pp.reciclar = false 
                AND pp.codordemservico = {$dados->codordemservico} ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(ProdutosOrdemServicosVO $dados)
    {

        $dados->mandatoryProp(array("codordemservico"));

        $obQuery = new QueryManager();

        /**
         * Check item empty, end no let it go if there isn't value
         */
        if (empty($dados->item)) {
            $this->generateNewItem($dados);
            $dados->item = $this->getItemNew("item");
        }

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codprodutoordemservico) AS proximocodigo
												FROM {$obQuery->getSchema('produtosordemservicos')}  a
												WHERE a.descricaoauxiliar is null
												AND a.codprodutoordemservico is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema('produtosordemservicos')} (
            									codprodutoordemservico,codordemservico, item, descricaoauxiliar)
    											VALUES (null, {$dados->codordemservico}, {$dados->item}, null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codprodutoordemservico),0)) AS proximocodigo
												FROM {$obQuery->getSchema('produtosordemservicos')}  ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(ProdutosOrdemServicosVO $dados)
    {


        /**
         * Check item empty, end no let it go if there isn't value
         */
        if (empty($dados->item)) {
            $this->generateNewItem($dados);
            $dados->item = $this->getItemNew("item");
        }


        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("produtosordemservicos"));
        //$obQuery->setFieldAndValue("codordemservico", $dados->codordemservico, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("item", $dados -> item, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codcolaborador", $dados->codcolaborador, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("percdesconto", $dados->percdesconto, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("valorunitario", $dados->valorunitario, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("valortotal", $dados->valortotal, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("valordesconto", $dados->valordesconto, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("valortotalcomdesconto", $dados->valortotalcomdesconto, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("descricaoauxiliar", $dados->descricaoauxiliar, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("descricaocomplementar", $dados->descricaocomplementar, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("reciclar", 'false');

        $obQuery->setFieldAndValueWhereCondition("codprodutoordemservico", $dados->codprodutoordemservico, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        $this->insertProdutosAgregados($dados);

        //return $obQuery->getObjetoDados();
    }

    private function insertProdutosAgregados(ProdutosOrdemServicosVO $dados)
    {

        $dados->mandatoryProp(array('codproduto'));

        $produtosAgregadosVO = new ProdutosAgregadosVO();
        $produtosAgregadosVO->codproduto = $dados->codproduto;

        $produtosAgregados = new ProdutosAgregados();
        $produtosAgregados->listToServices($produtosAgregadosVO);

        for ($i = 0; $i < $produtosAgregados->countResults; $i++) {

            // se for um item do tipo agregado
            if ($produtosAgregados->getItem($i, 'tipo') == 3) {

                $produtosOrdemServicosVO = new ProdutosOrdemServicosVO();

                $produtosOrdemServicosVO->codprodutoordemservico = $this->inserirDadosAMF($dados)->proximocodigo;

                $produtosOrdemServicosVO->codproduto = $produtosAgregados->getItem($i, 'codagregado');
                $produtosOrdemServicosVO->descricaoauxiliar = $produtosAgregados->getItem($i, 'descricao');
                $produtosOrdemServicosVO->codordemservico = $dados->codordemservico;
                $produtosOrdemServicosVO->quantidade = 1;
                $produtosOrdemServicosVO->percdesconto = 0;
                $produtosOrdemServicosVO->valorunitario = $produtosAgregados->getItem($i, 'venda');
                $produtosOrdemServicosVO->valortotal = $produtosAgregados->getItem($i, 'venda');
                $produtosOrdemServicosVO->valortotalcomdesconto = $produtosAgregados->getItem($i, 'venda');
                $produtosOrdemServicosVO->codcolaborador = $dados->codcolaborador;

                /**
                 * Busca colaborador do produto
                 */

                $arr_colaboradores = $this->queryManager->getAllRowByKey("produtoscolaboradores", "codproduto", $produtosOrdemServicosVO->codproduto, false);

                /**
                 * OK Centro estéticao solicitou que quando houver mais que um colaborador vinculado do produtos
                 * que os campos venham em branco.
                 */
                if ($arr_colaboradores->getCount() == 0) {
                    $produtosOrdemServicosVO->codcolaborador = null;
                }

                if ($arr_colaboradores->getCount() == 1) {
                    $produtosOrdemServicosVO->codcolaborador = $arr_colaboradores->get("codfornecedor");
                }

                /**
                 * Check item empty, end no let it go if there isn't value
                 */
                if (empty($produtosOrdemServicosVO -> item)) {
                    $itemNew = new ProdutosOrdemServicos();
                    $itemNew -> generateNewItem($produtosOrdemServicosVO);
                    $produtosOrdemServicosVO -> item = $itemNew -> getItemNew("item");
                }

                $produtosOrdemServicosVO -> mandatoryProp(array("item"));

                $obQuery = new QueryManager();
                $obQuery->setTable($obQuery->getSchema("produtosordemservicos"));
                $obQuery->setFieldAndValue("codordemservico", $produtosOrdemServicosVO->codordemservico, QueryManager::$tipo_number);
                $obQuery->setFieldAndValue("item", $produtosOrdemServicosVO -> item, QueryManager::$tipo_number);
                $obQuery->setFieldAndValue("codproduto", $produtosOrdemServicosVO->codproduto, QueryManager::$tipo_number);
                $obQuery->setFieldAndValue("codcolaborador", $produtosOrdemServicosVO->codcolaborador, QueryManager::$tipo_number);
                $obQuery->setFieldAndValue("quantidade", $produtosOrdemServicosVO->quantidade, QueryManager::$tipo_number);
                $obQuery->setFieldAndValue("percdesconto", $produtosOrdemServicosVO->percdesconto, QueryManager::$tipo_number);
                $obQuery->setFieldAndValue("valorunitario", $produtosOrdemServicosVO->valorunitario, QueryManager::$tipo_number);
                $obQuery->setFieldAndValue("valortotal", $produtosOrdemServicosVO->valortotal, QueryManager::$tipo_number);
                $obQuery->setFieldAndValue("valordesconto", $produtosOrdemServicosVO->valordesconto, QueryManager::$tipo_number);
                $obQuery->setFieldAndValue("valortotalcomdesconto", $produtosOrdemServicosVO->valortotalcomdesconto, QueryManager::$tipo_number);
                $obQuery->setFieldAndValue("descricaoauxiliar", $produtosOrdemServicosVO->descricaoauxiliar, QueryManager::$tipo_char);
                // /$obQuery -> setFieldAndValue("descricaocomplementar", $produtosOrdemServicosVO -> descricaocomplementar, QueryManager::$tipo_char);
                $obQuery->setFieldAndValue("reciclar", 'false');

                $obQuery->setFieldAndValueWhereCondition("codprodutoordemservico", $produtosOrdemServicosVO->codprodutoordemservico, QueryManager::$tipo_number);

                $obQuery->updateDados($obQuery->getPreparedUpdateStatement());
            }

        }

    }

    public function deletarDadosAMF(ProdutosOrdemServicosVO $dados)
    {

        for ($i = 0; $i < getCounter($dados->selects); $i++) {

            $dados->codprodutoordemservico = $dados->selects[$i];

            $obQuery = new QueryManager();
            $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("produtosordemservicos")}
									WHERE codprodutoordemservico = {$dados->codprodutoordemservico} ");

        }

    }

/**
     * Listagem de dados para API
     */
    public function listToServices(ProdutosOrdemServicosVO $dados)
    {

        $dados->mandatoryProp(array("codordemservico"));

        $this->sql = " SELECT
				p.descricao AS descproduto,
				p.referencia,
                p.infoproduto,
                p.sku,
				pp.*
				FROM {$this->getSchema("produtosordemservicos")} pp
				LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = pp.codproduto
				WHERE pp.reciclar = false
				AND p.reciclar = false ";

        if (!empty($dados->codordemservico)) {
            $this->sql .= " AND pp.codordemservico = {$dados->codordemservico} ";
            $this->lock = false;
        }

        if (!empty($dados->codprodutoordemservico)) {
            $this->sql .= " AND pp.codprodutoordemservico = {$dados->codprodutoordemservico} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND pp.codprodutoordemservico = 0";
        }

        $this->sql .= " ORDER BY codordemservico, item ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

/**
 * Load all records
 */
    public function getAll(ProdutosOrdemServicosVO $dados = null)
    {

        $sql = " SELECT
                codprodutoordemservico as id,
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

    /**
     * Load record just to count
     */
    public function countData(ProdutosOrdemServicosVO $dados = null)
    {

        $sql = " SELECT count(os.codprodutoordemservico) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(ProdutosOrdemServicosVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('produtosordemservicos')} os
	            WHERE os.reciclar = false ";

        if (!empty($dados->codordemservico)) {
            $sql .= " AND os.codordemservico = {$dados->codordemservico} ";
        }

        if (!empty($dados->codprodutoordemservico)) {
            $sql .= " AND os.codprodutoordemservico = {$dados->codprodutoordemservico} ";
        }

        return $sql;

    }

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNew(ProdutosOrdemServicosVO $dados)
    {

        $dados->mandatoryProp(array("codordemservico"));

        $model = new ProdutosOrdemServicos();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codprodutoordemservico)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codprodutoordemservico = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

        return $dados;

    }

    public function excluir(ProdutosOrdemServicosVO $dados)
    {
        $dados->mandatoryProp(array("codprodutoordemservico"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("produtosordemservicos")}
									WHERE codprodutoordemservico = {$dados->codprodutoordemservico} ");

    }

}
