<?php

class CategoriasMarketPlaces extends ADAO
{

    public function listarDadosAMF(CategoriasMarketPlacesVO $dados = null)
    {

        $dados->mandatoryProp(array("codgatewaymarketplace"));

        $sql = " SELECT
				 p.*,
                 p.id as idcategoria 
				 FROM  {$this->getSchema('categoriasmarketplaces')} p
                 WHERE reciclar = false
                 AND codgatewaymarketplace = {$dados->codgatewaymarketplace} ";

        if (!empty($dados->codcategoriamarketplace)) {
            $sql .= " AND codcategoriamarketplace = {$dados->codcategoriamarketplace} ";
        }

        //$sql .= " ORDER BY descricao ASC ";
        $sql .= " ORDER BY idsuperior ASC, id ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(CategoriasMarketPlacesVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("categoriasmarketplaces")} l
						WHERE inativar = false
						AND reciclar = false ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(CategoriasMarketPlacesVO $dados)
    {

        $dados->mandatoryProp(array("codgatewaymarketplace"));

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("categoriasmarketplaces"));
        $obQuery->setFieldAndValue("codcategoriamarketplace", null, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("codgatewaymarketplace", $dados->codgatewaymarketplace, QueryManager::$tipo_number);

        $obQuery->setReturningFields(array("codcategoriamarketplace"), array("proximocodigo"));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());

    }

    public function alterarDadosAMF(CategoriasMarketPlacesVO $dados)
    {

        //$dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($this->getSchema("categoriasmarketplaces"));
        $this->setFieldAndValue("id", $dados->id, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("idsuperior", $dados->idsuperior, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codcategoriamarketplace", $dados->codcategoriamarketplace, QueryManager::$tipo_number);

        //dd($this->getPreparedUpdateStatement());

        $this->update($this->getPreparedUpdateStatement());

        //return $this->getObjetoDados();
    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(CategoriasMarketPlacesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $CategoriasMarketPlacesVO = new CategoriasMarketPlacesVO();
                $CategoriasMarketPlacesVO->codcategoriamarketplace = $dados->selects[$i];
                $this->deleteRow($CategoriasMarketPlacesVO);
            }
        } else {
            $this->deleteRow($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function deleteRow(CategoriasMarketPlacesVO $dados)
    {

        $dados->mandatoryProp(array("codcategoriamarketplace", "codmarketplace"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('categoriasmarketplaces')}
                                    WHERE codcategoriamarketplace = {$dados->codcategoriamarketplace}
                                    AND codgatewaymarketplace = {$dados->codgatewaymarketplace} ");

    }

    /**
     * Check if exist ID
     */
    public function checkExist(CategoriasMarketPlacesVO $dados)
    {

        $dados->mandatoryProp(array("id", "codgatewaymarketplace"));

        $sql = " SELECT * FROM {$this->getSchema('categoriasmarketplaces')}
								WHERE id = '{$dados->id}'
								AND codgatewaymarketplace = {$dados->codgatewaymarketplace}
								AND reciclar = false ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    // Smart insert
    public function insertNew(CategoriasMarketPlacesVO $dados)
    {

        $dados->mandatoryProp(array("id", "descricao", "codgatewaymarketplace"));

        // $obQuery = new QueryManager();
        // $obQuery->strartTransaction(__METHOD__);

        // check if ID exists
        $CategoriasMarketPlaces = new CategoriasMarketPlaces();
        $CategoriasMarketPlaces->checkExist($dados);

        // captura o codcategoriamarketplace apartir do ID
        if ($CategoriasMarketPlaces->getCount() > 0) {
            $dados->codcategoriamarketplace = $CategoriasMarketPlaces->get("codcategoriamarketplace");
        }

        if (empty($dados->codcategoriamarketplace)) {
            $dados->codcategoriamarketplace = $this->inserirDadosAMF($dados)->proximocodigo;
        }

        $this->forceFieldsEmpty();
        $this->alterarDadosAMF($dados);

        // $obQuery = new QueryManager();
        // $obQuery->commitTransaction(__METHOD__);

    }

    // Smart insert
    public function loadCategories(CategoriasMarketPlacesVO $dados)
    {

        $dados->mandatoryProp(array("codgatewaymarketplace"));

        // Check marketplace data for autentication
        $gatewaymarketplace = $this->queryManager->getRowByKey("gatewaymarketplace", "codgatewaymarketplace", $dados->codgatewaymarketplace);

        //Autenticação
        $autenticacao = new Marketplaces\models\Autenticacao($gatewaymarketplace->get("token"), $gatewaymarketplace->get("identifier"), $gatewaymarketplace->get("secret"));

        $categorias = null;
        $autenticacaoAdapter = new Marketplaces\adapters\AutenticacaoAdapter();
        $categoriaAdapter = new Marketplaces\adapters\CategoriaAdapter();

        switch ($gatewaymarketplace->get("api")) {
            case GatewayMarketplace::api_viavarejo:

                //Obter Categorias CNOVA
                CNovaApiLojistaV2\client\Configuration::$apiKey['client_id'] = $autenticacao->getId();
                CNovaApiLojistaV2\client\Configuration::$apiKey['access_token'] = $autenticacao->getToken();
                $apiClient = new \CNovaApiLojistaV2\client\ApiClient('https://sandbox.cnova.com/api/v2');
                $categoriesAPI = new \CNovaApiLojistaV2\CategoriesApi($apiClient);

                dd($categoriesAPI->getCategories(0, 999));
                //dd($categoriesAPI->getCategories(0, 1));
                //$categorias = $categoriaAdapter->fromB2W($categoriesAPI->listAll());
                //dd($categoriesAPI);

                if (!is_null($categorias)) {
                    foreach ($categorias->getLista() as $item) {

                        $newCategoriasMarketPlacesVO = new CategoriasMarketPlacesVO();
                        $newCategoriasMarketPlacesVO->id = $item->getId();
                        $newCategoriasMarketPlacesVO->idsuperior = $item->getIdSuperior();
                        $newCategoriasMarketPlacesVO->descricao = $item->getNome();
                        $newCategoriasMarketPlacesVO->codgatewaymarketplace = $dados->codgatewaymarketplace;

                        $this->insertNew($newCategoriasMarketPlacesVO);

                    }
                }

                break;

            case GatewayMarketplace::api_b2w:

                $b2wCategorias = new Marketplaces\libs\b2w\Category($autenticacaoAdapter->toB2W($autenticacao));

                $grupoProdutos2VO = new GrupoProdutos2VO();
                $grupoProdutos2 = new GrupoProdutos2();
                $nivel2 = $grupoProdutos2->listarDadosAMF($grupoProdutos2VO);

                // Enviar categorias b2w
                foreach ($nivel2 as $categ) {
                    $categoriaAdapter = new Marketplaces\adapters\CategoriaAdapter();
                    $retorno = $b2wCategorias->create($categoriaAdapter->toB2W($categ));

                    if (!empty($retorno)) {
                        throw new SequenceException($retorno);
                    }
                }

                // Obter Categorias b2w
                $categorias = $categoriaAdapter->fromB2W($b2wCategorias->listAll());

                if (!is_null($categorias)) {

                    foreach ($categorias->getLista() as $item) {

                        $newCategoriasMarketPlacesVO = new CategoriasMarketPlacesVO();
                        $newCategoriasMarketPlacesVO->id = $item->getId();
                        $newCategoriasMarketPlacesVO->idsuperior = null;
                        $newCategoriasMarketPlacesVO->descricao = $item->getNome();
                        $newCategoriasMarketPlacesVO->codgatewaymarketplace = $dados->codgatewaymarketplace;

                        $this->insertNew($newCategoriasMarketPlacesVO);

                    }
                }
                break;

            case GatewayMarketplace::api_mercadolivre:

                //Obter Categorias Meli
                $meli = new Marketplaces\libs\Mercadolivre\meli\Meli($autenticacao->getId(), $autenticacao->getSecret());

                // Check if there is ID
                if (empty($dados->id)) {

                    // if there is not ID, bring root categories
                    $retorno = $meli->get("/sites/MLB/categories", array());

                } else {

                    // Or Bring specific category if dad is informed
                    $retorno = $meli->get("/categories/" . $dados->id, array());

                }

                $categorias = $categoriaAdapter->fromMercadoLivre($retorno);

                if (!is_null($categorias)) {
                    foreach ($categorias->getLista() as $item) {

                        $newCategoriasMarketPlacesVO = new CategoriasMarketPlacesVO();
                        $newCategoriasMarketPlacesVO->id = $item->getId();
                        $newCategoriasMarketPlacesVO->idsuperior = $item->getIdSuperior();
                        $newCategoriasMarketPlacesVO->descricao = $item->getNome();
                        $newCategoriasMarketPlacesVO->codgatewaymarketplace = $dados->codgatewaymarketplace;

                        $this->insertNew($newCategoriasMarketPlacesVO);

                    }
                }

                break;

                case GatewayMarketplace::api_merchant:

                    $categoriasProdutos = new CategoriasProdutos();
                    $categoriasProdutos->listarDadosAMF();

                    for ($i=0; $i < getCounter($categoriasProdutos->result) ; $i++) { 
                    
                        $newCategoriasMarketPlacesVO = new CategoriasMarketPlacesVO();
                        $newCategoriasMarketPlacesVO->id = $categoriasProdutos->getItemNew('codcategoriaproduto',$i);
                        $newCategoriasMarketPlacesVO->idsuperior = $categoriasProdutos->getItemNew('codcategoriaproduto',$i);
                        $newCategoriasMarketPlacesVO->descricao = $categoriasProdutos->getItemNew('descricao',$i);
                        $newCategoriasMarketPlacesVO->codgatewaymarketplace = $dados->codgatewaymarketplace;

                        $this->insertNew($newCategoriasMarketPlacesVO);

                    }
                    

                break;

                case GatewayMarketplace::api_tiny:

                    $categoriasProdutos = new CategoriasProdutos();
                    $categoriasProdutos->listarDadosAMF();

                    for ($i=0; $i < getCounter($categoriasProdutos->result) ; $i++) { 
                    
                        $newCategoriasMarketPlacesVO = new CategoriasMarketPlacesVO();
                        $newCategoriasMarketPlacesVO->id = $categoriasProdutos->getItemNew('codcategoriaproduto',$i);
                        $newCategoriasMarketPlacesVO->idsuperior = $categoriasProdutos->getItemNew('codcategoriaproduto',$i);
                        $newCategoriasMarketPlacesVO->descricao = $categoriasProdutos->getItemNew('descricao',$i);
                        $newCategoriasMarketPlacesVO->codgatewaymarketplace = $dados->codgatewaymarketplace;

                        $this->insertNew($newCategoriasMarketPlacesVO);

                    }
                    

                break;

            default:
                throw new SequenceException("Api não catalogada para atualização das categorias.");

                break;
        }

    }

}
