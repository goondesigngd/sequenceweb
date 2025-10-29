<?php

class ItensFavoritos extends ADAO
{

    public function listarDadosAMF(ItensFavoritosVO $dados = null)
    {

        $this->sql = " SELECT
				p.descricao AS descproduto,
				p.referencia,
				pp.*
				FROM {$this->getSchema("itensfavoritos")} pp
				LEFT JOIN {$this->getSchema("produtos")} p ON p.codproduto = pp.codproduto
				WHERE pp.reciclar = false
				AND p.reciclar = false ";

        if (!empty($dados->codpedidovenda)) {
            $this->sql .= " AND pp.codpedidovenda = {$dados->codpedidovenda} ";
            $this->lock = false;
        }

        if (!empty($dados->codprodutopedidovenda)) {
            $this->sql .= " AND pp.codprodutopedidovenda = {$dados->codprodutopedidovenda} ";
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND pp.codprodutopedidovenda = 0";
        }

        $this->sql .= " ORDER BY codprodutopedidovenda ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listToServices(ItensFavoritosVO $dados)
    {

        $this->sql = " SELECT
		        i.coditenfavorito,
		        i.identifiernumber,
		        p.*,
		        gp1.descricao AS descgrupo1,
				gp2.descricao AS descgrupo2
		        FROM {$this->getSchema("itensfavoritos")} i
		        INNER JOIN {$this->getSchema("produtos")} p ON p.codproduto = i.codproduto
		        LEFT JOIN {$this->getSchema("grupoprodutos1")} gp1 ON gp1.codgrupo1 = p.codgrupo1
				LEFT JOIN {$this->getSchema("grupoprodutos2")} gp2 ON gp2.codgrupo2 = p.codgrupo2
				WHERE p.reciclar = false
				AND p.visivelsite = true
				AND p.inativar = false
				AND gp1.reciclar = false
				AND gp2.reciclar = false ";

        if (!empty($dados->codloja)) {
            $this->sql .= " AND ( p.codloja = {$dados->codloja} OR p.codloja IS null) ";
            $this->lock = false;
        }

        if (!empty($dados->identifiernumber)) {
            $this->sql .= " AND i.identifiernumber = '{$dados->identifiernumber}' ";
            $this->lock = false;
        }

        // you could entrace with any sql conditions, in not, =, or, !=, ...
        if ($dados->sqlcondition) {
            $this->sql .= $this->queryManager->getPreparedSqlCondition($dados->sqlcondition);
            $this->lock = false;
        }

        if ($this->lock) {
            $this->sql .= " AND i.coditenfavorito = 0 ";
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

    public function inserirDadosAMF(ItensFavoritosVO $dados)
    {

        $dados->mandatoryProp(array("identifiernumber"));

        $this->setTable($this->getSchema("itensfavoritos"));
        //$obQuery -> setFieldAndValue("codendereco", null, QueryManager::$tipo_number);
        $this->setFieldAndValue("identifiernumber", $dados->identifiernumber, QueryManager::$tipo_char);
        $this->setReturningFields(array("coditenfavorito"), array("proximocodigo"));

        return $this->getNewCodeByInsert();

        // $obQuery = new QueryManager();
        //
        // $obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(coditenfavorito) AS proximocodigo
        // FROM {$obQuery->getSchema('itensfavoritos')}  a
        // WHERE a.quantidade is null
        // AND a.identifiernumber = '{$dados->identifiernumber}'
        // AND a.reciclar = true ");
        //
        // $obQuery -> setSqlGeraProximoCodigo("     INSERT INTO {$obQuery->getSchema('itensfavoritos')} (
        // coditenfavorito, identifiernumber)
        // VALUES (null,'{$dados->identifiernumber}') ");
        //
        // $obQuery -> setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(coditenfavorito),0)) AS proximocodigo
        // FROM {$obQuery->getSchema('itensfavoritos')}
        // where identifiernumber = '{$dados->identifiernumber}'");
        //
        // return $obQuery -> getCodigoRegistro();
    }

    public function alterarDadosAMF(ItensFavoritosVO $dados)
    {

        $obQuery = new QueryManager();

        $dados->descricao = TrataCaracteres::caracteresParaBanco($dados->descricao);

        //$dados -> codproduto = TrataCaracteres::controleValorZerado($dados -> codproduto);
        //    $dados -> codfornecedor = TrataCaracteres::controleValorZerado($dados -> codfornecedor);

        $this->setTable($this->getSchema("itensfavoritos"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("ip", $dados->ip, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("identifiernumber", $dados->identifiernumber, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("referencia", $dados->referencia, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("datainclusao", $dados->datainclusao, QueryManager::$tipo_data, $this->emptyRec);
        $this->setFieldAndValue("horainclusao", $dados->horainclusao, QueryManager::$tipo_time, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("coditenfavorito", $dados->coditenfavorito, QueryManager::$tipo_number);

        //        echo $this -> getPreparedUpdateStatement();
        //        exit();

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function deletarDadosAMF(ItensFavoritosVO $dados)
    {

        $dados->mandatoryProp(array("coditenfavorito", "identifiernumber"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("itensfavoritos")}
									WHERE coditenfavorito = {$dados->coditenfavorito}
									AND identifiernumber = '{$dados->identifiernumber}' ");

        $this->lastOperation = QueryManager::$delete_op;

        return $obQuery->getObjetoDados();
    }

    /**
     * Check if there's any other row
     * with the same codproduto to the same identifier
     * on this table
     */
    public function checkUniqueProductExists(ItensFavoritosVO $dados)
    {

        $sql = " SELECT * FROM {$this->getSchema('itensfavoritos')} i WHERE i.reciclar = false AND i.identifiernumber = '{$dados->identifiernumber}' AND i.codproduto = {$dados->codproduto}";

        parent::select($sql);

        return getCounter($this->result) > 0;
    }

    /**
     * Insert new produtc just if it does not exists, else update it
     * @param Variable type of ItensFavoritosVO
     */
    public function insertNewItens(ItensFavoritosVO $dados)
    {

        //$dados -> coditenfavorito = 90;

        $this->lastOperation = QueryManager::$update_op;

        if (empty($dados->coditenfavorito)) {
            $dados->coditenfavorito = $this->inserirDadosAMF($dados)->proximocodigo;
            $this->lastOperation = QueryManager::$insert_op;
        }

        if ($dados->quantidade <= 0) {
            $dados->quantidade = 1;
        }

        /**
         * Mandatory field
         */
        $this->utils->getValueFromArray((array) $dados, "codproduto", true);
        $this->utils->getValueFromArray((array) $dados, "coditenfavorito", true);
        $this->utils->getValueFromArray((array) $dados, "identifiernumber", true);
        $this->utils->getValueFromArray((array) $dados, "quantidade", true);

        if (!$this->checkUniqueProductExists($dados)) {
            //throw new SequenceException("Este produto já existe na lista");

            $produtosVO = new ProdutosVO();
            $produtosVO->codproduto = $dados->codproduto;

            $modelProdutos = new Produtos();
            $modelProdutos->listarDadosAMF($produtosVO);

            if (getCounter($modelProdutos->result) == 0) {
                throw new SequenceException("Produto {$dados->codproduto} nao pode ser localizado ");
            }

            $dados->referencia = $modelProdutos->get("referencia");
            $dados->descricao = $modelProdutos->get("descricao");

            $this->utils->getValueFromArray((array) $dados, "descricao", true);
            $this->utils->getValueFromArray((array) $dados, "referencia", true);

            //echo $dados -> codproduto;
            $this->emptyRec = false;
            $this->alterarDadosAMF($dados);

        }

    }

}
