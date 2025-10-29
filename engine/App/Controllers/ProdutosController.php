<?php

use Slim\Http\Request;
use Slim\Http\Response;

class ProdutosController extends Controller
{

    /**
     * Lista de produtos para API
     */
    public function lista(Request $request, Response $response)
    {

        $embaralhar = false;
        $just_count = false;

        try {
            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            /**
             * Atribuindo valores ao aobjeto VO
             */
            $produtosVO = new ProdutosApiVO();

            /* USADO PARA BUSCA AVANÇADA */
            $produtosVO->seek = $this->getObjectElementByProperty($this->json_parsed->filter_params, "seek");
            $produtosVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
            $produtosVO->codproduto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codproduto");
            $produtosVO->codmarca = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codmarca");
            $produtosVO->codcategoriaproduto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcategoriaproduto");
            $produtosVO->descricao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "descricao");
            $produtosVO->referencia = $this->getObjectElementByProperty($this->json_parsed->filter_params, "referencia");
            $produtosVO->codigobarra = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codigobarra");
            $produtosVO->reffabricante = $this->getObjectElementByProperty($this->json_parsed->filter_params, "reffabricante");
            $produtosVO->codfornecedor = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfornecedor");
            $produtosVO->tipo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipo");
            $produtosVO->codgrupo1 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo1");
            $produtosVO->codgrupo2 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo2");
            $produtosVO->codgrupo3 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo3");
            $produtosVO->codgrupo4 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo4");
            $produtosVO->slug = $this->getObjectElementByProperty($this->json_parsed->filter_params, "slug");
            $produtosVO->marcas = $this->getObjectElementByProperty($this->json_parsed->filter_params, "marcas");
            $produtosVO->especificacoes = $this->getObjectElementByProperty($this->json_parsed->filter_params, "especificacoes");
            $produtosVO->sql_statement = $this->getObjectElementByProperty($this->json_parsed->filter_params, "sqlstatement");
            $produtosVO->produtoimg = $this->getSearchedOptions("yes-1-S-t-true", $this->getObjectElementByProperty($this->json_parsed->filter_params, "produtoimg"), 1);

            $usagrade = $this->getSearchedOptions("yes-1-S-t-true", $this->getObjectElementByProperty($this->json_parsed->filter_params, "usagrade"), true, false);

            $produtosVO->visivelsite = true;

            // Lista somente produtos com preço > zero
            //$produtosVO -> compreco = $this -> getSearchedOptions("yes-1-S-t-true", $this -> getObjectElementByProperty($this -> json_parsed -> filter_params, "compreco"), true, false);

            /**
             * Lojas vituais ou portal de cotação precisa ter o código da loja informado
             */
            if (!is_null($produtosVO->codloja)) {

                $loja = $this->queryManager->getRowByKey("lojas", "codloja", $produtosVO->codloja);

                // se vitrine / cotacao
                if ($loja->get('modalidadelojavirtual') == 1) {
                    $produtosVO->sempreco = true;
                }

                // se loja / com preco
                if ($loja->get('modalidadelojavirtual') == 2) {
                    $produtosVO->compreco = true;
                }

                // se loja / com preco
                if ($loja->get('modalidadelojavirtual') == 3) {
                    $produtosVO->compreco = true;
                }

            }

            $produtosVO->ocultadestaques = $this->getSearchedOptions("yes-1-S-t-true", $this->getObjectElementByProperty($this->json_parsed->filter_params, "ocultadestaques"), true, false);

            if ($this->getObjectElementByProperty($this->json_parsed->filter_params, "embaralhar")) {
                $embaralhar = $this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "embaralhar"), true, false);
            }

            if ($this->getObjectElementByProperty($this->json_parsed->filter_params, "justcount")) {
                $just_count = $this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "justcount"), true, false);
            }

            /**
             * Resgata produtos em destaque
             */
            $destaque = $this->getSearchedOptions("yes-1-S-t-true", $this->getObjectElementByProperty($this->json_parsed->filter_params, "destaque"), true, false);

            if ($destaque) {
                $produtosVO->destaqueinicial = $this->setQuotationMarkToDb($this->getCurrentDate());
                $produtosVO->destaquefinal = $this->setQuotationMarkToDb($this->getCurrentDate());
            }

            /**
             * Aplica NOT IN em notificacoes especificas
             */

            if (isset($this->json_parsed->filter_params->notcodproduto) && getCounter($this->json_parsed->filter_params->notcodproduto) > 0) {
                $produtosVO->sqlcondition[] = $this->queryManager->getInWithField($this->json_parsed->filter_params->notcodproduto, "codproduto", "NOT IN");
            }

            if (isset($this->json_parsed->filter_params->ordem)) {

                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $produtosVO->ordem[$key] = strip_tags($value);
                }

            }

            /*******************************************
             *
             * ANALIZER
             *
             * ****************************************/
            $this->defaultAnalizer($this->json_parsed);

            $produtos_count = new Produtos();
            $produtos_count->getCountRegistersToApi($produtosVO);

            /* analizador de seeks, busca por palavra chave*/
            $this->defaultAnalizerSeek(AnalizerSeeks::$SOURCE_PRODUCT, $produtos_count->countResults);

            /* se for solicitado apenas contagem, entao nao tem necessidade de rodar
             * todo os processos abaixo, somente trazer a contagem */
            if ($just_count) {

                $this->data = $this->paginations($produtos_count->result);

            } else {
                // carrega quantidade de registros sem limites,
                // será usado para tratar paginacao
                //$countWithOutLimit = $produtos_count -> countResults;

                // havendo filtro, busca uma proxima vez com o fitro
                $produtosVO->limite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");
                $currentpage = $produtosVO->offset = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "offset");

                // checagem configuracoes da pagina
                if (!empty($produtosVO->codpagina) && $produtosVO->limite === 0) {

                    $paginasVO = new PaginasVO();
                    $paginasVO->codpagina = $produtosVO->codpagina;

                    $paginas = new Paginas();
                    $paginas->getPaginaByCod($paginasVO);

                    $produtosVO->limite = $paginas->getItemNew('registrosporpagina');

                }

                //***** AQUI EMBARALHA OS RESULTADOS DO ARRAY DE RETORNO DA CONSULTA.
                if ($embaralhar) {
                    /* Tendo sido determinado uma quantidade de registro por pagina,
                     * entao e importante embaralhar as paginas
                     * Apos embaralhar as pagina havera o embaralhamento dos registro
                     * desta pagina, procedendo de forma justa com
                     * todos os registros do banco.
                     */
                    $arr_suffle = array();
                    $numpages = ceil($produtos_count->countResults / ($produtosVO->limite < 1 ? 1 : $produtosVO->limite));
                    for ($i = 0; $i < $numpages; $i++) {
                        array_push($arr_suffle, $i + 1);
                    }
                    shuffle($arr_suffle);
                    $produtosVO->offset = $arr_suffle[0];
                }

                $produtosVO->offset = $produtosVO->offset > 0 ? ($produtosVO->offset - 1) * $produtosVO->limite : 0;

                $produtos = new Produtos();
                $produtos->getProductsToApi($produtosVO);

                if ($embaralhar) {
                    /* Entao apos embaralhar os indices de paginacao, agora vamos embaralhar
                     * os resultados do indice
                     */
                    shuffle($produtos->result);
                }

                //***** INSERIR IMAGENS E ARQUIVOS DENTRO DE CADA PRODUTO
                for ($i = 0; $i < getCounter($produtos->result); $i++) {

                    //$produtos -> result[$i] -> descricao = utf8_encode($produtos -> result[$i] -> descricao);
                    //$produtos -> result[$i] -> observacao = utf8_encode($produtos -> result[$i] -> observacao);
                    //$produtos -> result[$i] -> fichatecnica = utf8_encode($produtos -> result[$i] -> fichatecnica);

                    /**
                     * Fotos dos produtos especificos
                     * trás imagens, somente se o limite de imagens forem maiores que ZERO
                     */
                    $produtos->result[$i]->countimgs = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "imglimite");

                    /**
                     * Check produto esgotado
                     */
                    $produtos->result[$i]->soldout = ($this->getBoolean($produtos->result[$i]->controlaestq) && !$this->getBoolean($produtos->result[$i]->permitestqneg) && $produtos->result[$i]->saldoestoquevirtual <= 0);

                    $produtos->result[$i]->imgs = array();

                    if ($produtos->result[$i]->countimgs > 0) {

                        $fotosCadastrosVO = new FotosCadastrosVO();
                        $fotosCadastrosVO->codproduto = (int) $produtos->getItem($i, 'codproduto');

                        // trata valor propriedade de foto capa
                        $fotosCadastrosVO->fotocapa = $this->getSearchedOptions("yes-1-S-t-true", $this->getObjectElementByProperty($this->json_parsed->filter_params, "fotocapa"), 1);
                        $fotosCadastrosVO->limite = $this->getObjectElementByProperty($this->json_parsed->filter_params, "imglimite");

                        $fotosCadastros = new FotosCadastros();
                        $fotosCadastros->listToServices($fotosCadastrosVO);

                        $produtos->result[$i]->countimgs = $fotosCadastros->countResults;

                        for ($i2 = 0; $i2 < getCounter($fotosCadastros->result); $i2++) {

                            if (!empty($fotosCadastros->result[$i2]->fotogd)) {

                                $arr = explode(".", $fotosCadastros->result[$i2]->fotogd);
                                $fotosCadastros->result[$i2]->extension = $arr[getCounter($arr) - 1];

                            }
                            //$publicacoes -> result[$i] -> imgs[] = $fotosCadastros -> result[$i2];
                        }

                        $produtos->result[$i]->imgs = $fotosCadastros->result;

                    }

                    /**
                     * Files dos produtos especificos para registro unitários
                     * Só carrega se for chamado produto especifico para não sobrecarregar a busca
                     */

                    if (!empty($produtosVO->codproduto)) {

                        $filesVO = new FilesVO();
                        $filesVO->codproduto = (int) $produtos->getItem($i, 'codproduto');
                        $filesVO->codfile = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfile");
                        $filesVO->limite = $this->getObjectElementByProperty($this->json_parsed->filter_params, "filelimite");

                        $modelFiles = new Files();
                        $modelFiles->listToServices($filesVO);

                        $produtos->result[$i]->countfiles = $modelFiles->countResults;
                        $produtos->result[$i]->files = $modelFiles->result;

                        /**
                         * Lista da especficaçães do produto
                         *
                         * Só carrega se for chamado produto especifico para não sobrecarregar a busca
                         * Se o tipo for igual 4 (produto com especificação)
                         */

                        if ($produtos->getItem($i, 'tipo') == Produtos::TIPO_COMPOSTO) {

                            $especificacoesProdutoVO = new EspecificacoesProdutoVO();
                            $especificacoesProdutoVO->codproduto = (int) $produtos->getItem($i, 'codproduto');

                            $especificacoesProduto = new EspecificacoesProduto();
                            $especificacoesProduto->listUsedGroups($especificacoesProdutoVO);

                            // Retorno dos Grupos
                            $produtos->result[$i]->especificacoes['grupos'] = $especificacoesProduto->result;

                            $especificacoesProduto = new EspecificacoesProduto();
                            $especificacoesProduto->listToServices($especificacoesProdutoVO);

                            // Retorno das opçoes
                            $produtos->result[$i]->especificacoes['opcoes'] = $especificacoesProduto->result;

                        }

                        /**
                         * Lista da avaliações do produto
                         *
                         */

                        $avaliacoesProdutosVO = new AvaliacoesProdutosVO();
                        $avaliacoesProdutosVO->codproduto = (int) $produtos->getItem($i, 'codproduto');
                        $avaliacoesProdutosVO->limite = 10;
                        $avaliacoesProdutosVO->situacao = AvaliacoesProdutos::SITUACAO_APROVADO;

                        $avaliacoesProdutos = new AvaliacoesProdutos();
                        $avaliacoesProdutos->listToServices($avaliacoesProdutosVO);

                        // Retorno das avaliacoes
                        $produtos->result[$i]->avaliacoes = $avaliacoesProdutos->result;

                        /**
                         * Lista da avaliações do produto
                         */

                        $caracteristicasProdutosVO = new CaracteristicasProdutosVO();
                        $caracteristicasProdutosVO->codproduto = (int) $produtos->getItem($i, 'codproduto');

                        $caracteristicasProdutos = new CaracteristicasProdutos();
                        $caracteristicasProdutos->listToServices($caracteristicasProdutosVO);

                        $produtos->result[$i]->caracteristicas = [];

                        // Retorno das avaliacoes
                        foreach ($caracteristicasProdutos->result as $key => $value) {

                            # code...

                            /// arquivos das publicacoes de caracteristicas do produto
                            $filesVO = new FilesVO();
                            $filesVO->codpublicacao = (int) $caracteristicasProdutos->getItem($key, 'codpublicacao');

                            $modelFiles = new Files();
                            $modelFiles->listToServices($filesVO);

                            $caracteristicasProdutos->result[$key]->countfiles = $modelFiles->countResults;
                            $caracteristicasProdutos->result[$key]->files = $modelFiles->result;

                            //$produtos->result[$i]->caracteristicas = $caracteristicasProdutos->result[$key];

                            /// imagens das publicacoes de caracteristicas do produto
                            $fotosCadastrosVO = new FotosCadastrosVO();
                            $fotosCadastrosVO->codpublicacao = (int) $caracteristicasProdutos->getItem($key, 'codpublicacao');

                            $fotosCadastros = new FotosCadastros();
                            $fotosCadastros->listToServices($fotosCadastrosVO);

                            $caracteristicasProdutos->result[$key]->countimgs = $modelFiles->countResults;
                            $caracteristicasProdutos->result[$key]->imgs = $modelFiles->result;

                            $produtos->result[$i]->caracteristicas[] = $caracteristicasProdutos->result[$key];

                        }

                    }

                }

                $this->data = $this->paginations($produtos->result, $currentpage, $produtos_count->countResults, $produtosVO->limite, $produtosVO->offset);
                $this->data = $this->getDataResponseClient($this->data);

                if ($usagrade) {
                    // disponibiliza opções de menu com base na grade dos produtos;
                    $produtosGrid = new Produtos();
                    $produtosGrid->listGridFromProductsSeek($produtosVO);
                    $this->data->grade = $produtosGrid->result;

                    // disponibiliza opções de menu com base na grade dos produtos;
                    $produtosGrid = new Produtos();
                    $produtosGrid->listBrandsFromProductsSeek($produtosVO);
                    $this->data->marcas = $produtosGrid->result;
                }

            }

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    /**
     * Lista de grupos de produtos para API
     */
    public function listaGrupoRecursivos(Request $request, Response $response)
    {

        try {
            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            /**
             * Atribuindo valores ao aobjeto VO
             */
            $grupoProdutos1VO = new GrupoProdutos1VO();
            $grupoProdutos1VO->codloja = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
            $grupoProdutos1VO->codgrupo1 = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo1");
            $grupoProdutos1VO->descricao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "descricao");
            $grupoProdutos1VO->limite = $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");

            if (isset($this->json_parsed->filter_params->ordem)) {

                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $grupoProdutos1VO->ordem[$key] = strip_tags($value);
                }

            }

            if (isset($this->json_parsed->filter_params->conditions)) {

                foreach ($this->json_parsed->filter_params->conditions as $key => $value) {
                    $grupoProdutos1VO->sqlcondition[] = strip_tags($value);
                }

            }

            $grupoProdutos1 = new GrupoProdutos1();
            $grupoProdutos1->getGroupToApi($grupoProdutos1VO);

            //print_r($grupoProdutos1 -> result);

            //***** BUSCA OS REGISTROS DOS PRIMEIROS GRUPOS
            for ($i = 0; $i < getCounter($grupoProdutos1->result); $i++) {

                //***** BUSCA OS REGISTROS DOS SEGUNDOS GRUPOS
                $grupoProdutos2VO = new GrupoProdutos2VO();
                $grupoProdutos2VO->codgrupo2 = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo2");
                $grupoProdutos2VO->codgruposuperior = (int) $grupoProdutos1->result[$i]->codgrupo1;
                // gerenciamento de ordem para o segundo grupo

                if (isset($this->json_parsed->filter_params->ordem2)) {

                    foreach ($this->json_parsed->filter_params->ordem2 as $key => $value) {
                        $grupoProdutos2VO->ordem[$key] = strip_tags($value);
                    }

                }

                $grupoProdutos2 = new GrupoProdutos2();
                $grupoProdutos2->getGroupToApi($grupoProdutos2VO);

                $grupoProdutos1->result[$i]->subgrupo = $grupoProdutos2->result;

                for ($i2 = 0; $i2 < getCounter($grupoProdutos2->result); $i2++) {

                    //***** BUSCA OS REGISTROS DOS TERCEIROS GRUPOS
                    $grupoProdutos3VO = new GrupoProdutos3VO();
                    $grupoProdutos3VO->codgruposuperior = $grupoProdutos2->result[$i2]->codgrupo2;
                    //$grupoProdutos3VO -> ordem = $grupoProdutos1VO -> ordem;

                    if (isset($this->json_parsed->filter_params->ordem3)) {
                        foreach ($this->json_parsed->filter_params->ordem3 as $key => $value) {
                            $grupoProdutos3VO->ordem[$key] = strip_tags($value);
                        }
                    }

                    $grupoProdutos3 = new GrupoProdutos3();
                    $grupoProdutos3->getGroupToApi($grupoProdutos3VO);
                    $grupoProdutos2->result[$i2]->subgrupo = $grupoProdutos3->result;

                    for ($i3 = 0; $i3 < getCounter($grupoProdutos3->result); $i3++) {

                        //***** BUSCA OS REGISTROS DOS QUARTOS GRUPOS
                        $grupoProdutos4VO = new GrupoProdutos4VO();
                        $grupoProdutos4VO->codgruposuperior = $grupoProdutos3->result[$i3]->codgrupo3;
                        //$grupoProdutos4VO -> ordem = $grupoProdutos1VO -> ordem;

                        $grupoProdutos4 = new GrupoProdutos4();
                        $grupoProdutos4->getGroupToApi($grupoProdutos4VO);
                        //for ($i4 = 0; $i4 < getCounter($grupoProdutos4 -> result); $i4++) {
                        $grupoProdutos3->result[$i3]->subgrupo = $grupoProdutos4->result;
                        //}

                    }

                }

            }

            if (getCounter($grupoProdutos1->result) > 0) {

                $marcasVO = new MarcasVO();
                $marcasVO->codloja = $grupoProdutos1VO->codloja;

                $marcas = new Marcas();
                $marcas->listFormProducts($marcasVO);
                $grupoProdutos1->result[0]->marcas = $marcas->result;
            }

            $this->data = $this->paginations($grupoProdutos1->result);

            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    // Função para gerar código de barras
    public function gerarCodigoDeBarras(Request $request, Response $response)
    {
        try {
            $generator = new \Picqer\Barcode\BarcodeGeneratorJPG();

            // Escreve na resposta a imagem
            $response->write($generator->getBarcode($request->getAttribute('codigoBarras'), $generator::TYPE_EAN_13));

            // Retorna em formato PNG
            return $response->withHeader("Content-Type", "image/jpeg");
        } catch (\Picqer\Barcode\Exceptions\InvalidCheckDigitException $exp) {
            // Retorna false caso o Código seja inválido
            return false;
        }
    }

    /**
     * Recepciona dados do formulário para insert ou update para cliente INTERNO
     * */
    public function save(Request $request, Response $response)
    {

        $this->initControllers($request, $response);

        /**
         * Atribuindo valores ao aobjeto VO
         */
        try {

            $produtosVO = $this->prepareVO($this->body, new ProdutosVO);

            if (empty($produtosVO->sku)) {
                // $produtosVO->sku = $produtosVO->referencia;
                // if (empty($produtosVO->sku)) {
                $produtosVO->sku = $produtosVO->codproduto;
                //}
            }

            $this->validator->validateAllByConfig($produtosVO, "produtos", (empty($produtosVO->codproduto) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            $model = new Produtos();
            $dados = $model->insertNew($produtosVO);

            $this->arrMsgSuccess['id'] = $dados->codproduto;

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);

        }

    }

    /**
     * Lista de produtos para API
     */
    public function getPlan(Request $request, Response $response, array $args = null)
    {

        try {

            /**
             * Abre conexao mediante autorizacao de loja
             */

            // $this->authStore($this->getVal($args, 'lg'), true);

            /**
             * Atribuindo valores ao aobjeto VO
             */
            $produtosVO = new ProdutosVO();
            $produtosVO->codloja = $this->getVal($args, 'id');

            if (isset($produtosVO->inativar)) {
                $produtosVO->inativar = $this->getSearchedOptions("true-1-t", $produtosVO->inativar, 'true', 'false');
            }

            $produtos = new Produtos();
            $produtos->listToDownloadPlan($produtosVO);

            if ($produtos->countResults == 0) {
                throw new SequenceException("Não há registros de produtos para esta loja.");
            }

            return $this->getExcel($produtos->result, "products-sequenceweb-emp-{$this->getLg()}-loja-{$produtosVO->codloja}.xls", "Produtos Sequence Web", "Produtos Sequence Web");

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    // Upload de emails separados por ponto e vírgula
    // public function setPlan(Request $request, Response $response)
    // {

    //     try {

    //         $this->initApiValidations($request, $response);

    //         $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'), true);

    //         $file = $request->getUploadedFiles();

    //         if ($file["xmlFile"]->getClientMediaType() == "application/octet-stream") {

    //             //$file = file_get_contents($file["file"]->file);
    //             $import = new ExcelImportClass($file["xmlFile"]->file, 1);

    //             $arrayExcel = $import->getRows();

    //             $obQuery = new QueryManager();
    //             $obQuery->strartTransaction(__METHOD__);

    //             for ($i = 0; $i < (getCounter($arrayExcel) + 1); $i++) {

    //                 /**
    //                  * Inicia do indice 1 pois o ZERO é o cabeçalho
    //                  */
    //                 if ($i > 1) {

    //                     $produtosVO = new ProdutosVO();

    //                     foreach ($arrayExcel[1] as $key => $value) {

    //                         if (!empty($value)) {
    //                             $produtosVO->$value = $arrayExcel[$i][$key];
    //                         }

    //                     }

    //                     if (empty($produtosVO->descricao)) {
    //                         throw new SequenceException("Coluna 'descrição' não informada na linha {$i} da planilha. ");
    //                     }

    //                     if (empty($produtosVO->codloja)) {
    //                         throw new SequenceException("Coluna 'codloja' não informada para produto {$produtosVO->descricao} na linha {$i} da planilha. ");
    //                     }

    //                     if (empty($produtosVO->tipo)) {
    //                         throw new SequenceException("Coluna 'tipo' não informada para produto {$produtosVO->descricao} na linha {$i} da planilha. ");
    //                     }

    //                     $produtosVO->descricao = TrataCaracteres::EncodingUTF8($produtosVO->descricao);
    //                     $produtosVO->observacao = TrataCaracteres::EncodingUTF8($produtosVO->observacao);
    //                     $produtosVO->fichatecnica = TrataCaracteres::EncodingUTF8($produtosVO->fichatecnica);
    //                     $produtosVO->fretegratis = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $produtosVO->fretegratis, "true", "false"));
    //                     $produtosVO->infoproduto = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $produtosVO->infoproduto, "true", "false"));
    //                     $produtosVO->visivelsite = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $produtosVO->visivelsite, "true", "false"));
    //                     $produtosVO->controlaestq = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $produtosVO->controlaestq, "true", "false"));
    //                     $produtosVO->permitestqneg = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $produtosVO->permitestqneg, "true", "false"));
    //                     $produtosVO->inativar = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $produtosVO->inativar, "true", "false"));

    //                     if (empty($produtosVO->slug)) {
    //                         $produtosVO->slug = $this->createSlug($produtosVO->descricao);
    //                     }

    //                     $produtos = new Produtos();
    //                     $produtos->insertNewBlock($produtosVO);

    //                 }
    //             }

    //             $obQuery = new QueryManager();
    //             $obQuery->commitTransaction(__METHOD__);

    //         }

    //     } catch (SequenceException $e) {

    //         return $response->write($e->getMessage(), 400);

    //     }

    //     return $response->write("Importação concluída com êxito.", 200);

    // }

    // Upload de emails separados por ponto e vírgula
    public function importPlan(Request $request, Response $response)
    {

        try {

            $file = $request->getUploadedFiles();

            if (in_array($file["filesInput"][0]->getClientMediaType(), ["application/octet-stream", "application/vnd.ms-excel"])) {

                $obQuery = new QueryManager();
                $obQuery->strartTransaction(__METHOD__);

                $arrayExcel = (new ExcelImportClass($file["filesInput"][0]->file, 1))->getRows();

                for ($i = 0; $i < (getCounter($arrayExcel) + 1); $i++) {

                    /**
                     * Inicia do indice 1 pois o ZERO é o cabeçalho
                     */
                    if ($i > 1) {

                        // Preenchimento do Objeto
                        $produtosVO = new ProdutosImportacaoVO();
                        $replicate_mp = null;

                        foreach ($arrayExcel[1] as $key => $value) {

                            if (!empty($value)) {

                                if ($value == 'replicatemp') {
                                    // Ativa a replicação de produtos do marketplace
                                    $replicate_mp = $arrayExcel[$i][$key];
                                } else {
                                    $produtosVO->$value = TrataCaracteres::EncodingUTF8($arrayExcel[$i][$key]);
                                }
                            }
                        }

                        if (empty($produtosVO->descricao . $produtosVO->codproduto . $produtosVO->referencia)) {
                            continue;
                        }

                        if (empty($produtosVO->codloja)) {
                            throw new SequenceException("Coluna 'codloja' não informada para produto {$produtosVO->descricao} na linha {$i} da planilha. ");
                        }

                        $loja = (new Lojas())->row("lojas", "codloja", (int) $produtosVO->codloja, false);

                        if (empty($loja->get("codloja"))) {
                            throw new SequenceException("Código de loja não encontrado na linha {$i} da planilha.");
                        }

                        if (empty($produtosVO->codfornecedor)) {
                            throw new SequenceException("Coluna 'codfornecedor' não informada para produto {$produtosVO->descricao} na linha {$i} da planilha. ");
                        }

                        $fornecedor = (new Fornecedores())->row("fornecedores", "codfornecedor", (int) $produtosVO->codfornecedor, false);

                        if (empty($fornecedor->get("codfornecedor"))) {
                            throw new SequenceException("Código de fornecedor não encontrado na linha {$i} da planilha.");
                        }

                        if (empty($produtosVO->tipo)) {
                            throw new SequenceException("Coluna 'tipo' não informada para produto {$produtosVO->descricao} na linha {$i} da planilha. ");
                        }

                        if (empty($produtosVO->un)) {
                            throw new SequenceException("Coluna 'UN' não informada para produto {$produtosVO->descricao} na linha {$i} da planilha. ");
                        }

                        if (!empty($produtosVO->marca)) {

                            $marcasVO = new MarcasVO();
                            $marcasVO->descricao = $produtosVO->marca;

                            $marcas = new Marcas();
                            $marcas->listarDadosAMF($marcasVO);

                            if (getCounter($marcas->result) > 0) {
                                $marcasVO->codmarca = $marcas->get("codmarca");
                            } else {
                                $marcas->forceFieldsEmpty(false);
                                $marcasVO = $marcas->insertNewBlock($marcasVO);
                            }

                            $produtosVO->codmarca = $marcasVO->codmarca;

                        }

                        if (!empty($produtosVO->categoriaproduto)) {

                            $categoriasProdutosVO = new CategoriasProdutosVO();
                            $categoriasProdutosVO->descricao = $produtosVO->categoriaproduto;

                            $categoriasProdutos = new CategoriasProdutos();
                            $categoriasProdutos->listarDadosAMF($categoriasProdutosVO);

                            if (getCounter($categoriasProdutos->result) > 0) {
                                //throw new SequenceException("Não localizada a categoria {$produtosVO->categoriaproduto} na linha {$i} da planilha. ");
                                $categoriasProdutosVO->codcategoriaproduto = $categoriasProdutos->get("codcategoriaproduto");
                            } else {
                                $categoriasProdutos->forceFieldsEmpty(false);
                                $categoriasProdutosVO = $categoriasProdutos->insertNewBlock($categoriasProdutosVO);
                            }

                            $produtosVO->codcategoriaproduto = $categoriasProdutosVO->codcategoriaproduto;

                        }

                        if (!empty($produtosVO->ncm)) {

                            $ncmsVO = new NcmsVO();
                            $ncmsVO->ncm = trim($produtosVO->ncm);

                            $ncms = new Ncms();
                            $ncms->listarDadosAMF($ncmsVO);

                            if (getCounter($ncms->result) > 0) {
                                $ncmsVO->codncm = $ncms->get("codncm");
                            } else {
                                $ncms->forceFieldsEmpty(false);
                                $ncmsVO = $ncms->insertNewBlock($ncmsVO);
                            }

                            $produtosVO->codncm = $ncmsVO->codncm;

                        }

                        if (empty($produtosVO->codproduto) && empty($produtosVO->sku) && !empty($produtosVO->referencia)) {
                            $produtosVO->sku = $produtosVO->referencia;
                        }

                        // havendo SKU, o sistema passará a usar o SKU ao invés do ID
                        if (isset($produtosVO->sku) && !empty($produtosVO->sku) && empty($produtosVO->codproduto)) {

                            $skuVO = new ProdutosVO();
                            $skuVO->sku = trim($produtosVO->sku);
                            $skuVO->codloja = $produtosVO->codloja;
                            //$skuVO->codfornecedor = $produtosVO->codfornecedor;

                            $skuModel = new Produtos();
                            $skuModel->pesquisaParaImportacaoXml($skuVO);

                            if (getCounter($skuModel->result) > 0) {
                                $produtosVO->codproduto = $skuModel->get("codproduto");
                            }
                        }

                        if (!empty($produtosVO->grupos)) {

                            $grupos = explode(">", $produtosVO->grupos);

                            foreach ($grupos as $key => $value) {

                                # code...
                                $value = trim($value);

                                if (empty($value)) {
                                    break;
                                }

                                // grupo 1
                                if ($key == 0) {

                                    // identifica e captura o codigo do grupo 1
                                    $grupoProdutos1VO = new GrupoProdutos1VO();
                                    $grupoProdutos1VO->codloja = $produtosVO->codloja;
                                    $grupoProdutos1VO->descricao = $value;
                                    $grupoProdutos1VO->ocultarapi = 'false';

                                    $grupoProdutos1 = new GrupoProdutos1();
                                    $grupoProdutos1->listToImport($grupoProdutos1VO);

                                    if (getCounter($grupoProdutos1->result) > 0) {
                                        $grupoProdutos1VO->codgrupo1 = $grupoProdutos1->get("codgrupo1");
                                    } else {

                                        $grupoProdutos1 = new GrupoProdutos1();
                                        $grupoProdutos1->forceFieldsEmpty(false);
                                        $grupoProdutos1VO = $grupoProdutos1->insertNewGrupos($grupoProdutos1VO);
                                    }

                                    $produtosVO->codgrupo1 = $grupoProdutos1VO->codgrupo1;

                                }

                                // grupo 2
                                if ($key == 1) {

                                    // identifica e captura o codigo do grupo 2
                                    $grupoProdutos2VO = new GrupoProdutos2VO();
                                    $grupoProdutos2VO->codgruposuperior = $produtosVO->codgrupo1;
                                    $grupoProdutos2VO->descricao = $value;
                                    $grupoProdutos2VO->ocultarapi = 'false';

                                    $grupoProdutos2 = new GrupoProdutos2();
                                    $grupoProdutos2->listToImport($grupoProdutos2VO);

                                    if (getCounter($grupoProdutos2->result) > 0) {
                                        $grupoProdutos2VO->codgrupo2 = $grupoProdutos2->get("codgrupo2");
                                    } else {
                                        $grupoProdutos2 = new GrupoProdutos2();
                                        $grupoProdutos2->forceFieldsEmpty(false);
                                        $grupoProdutos2VO = $grupoProdutos2->insertNewGrupos($grupoProdutos2VO);
                                    }

                                    $produtosVO->codgrupo2 = $grupoProdutos2VO->codgrupo2;

                                }

                                // grupo 3
                                if ($key == 2) {

                                    // identifica e captura o codigo do grupo 3
                                    $grupoProdutos3VO = new GrupoProdutos3VO();
                                    $grupoProdutos3VO->codgruposuperior = $produtosVO->codgrupo2;
                                    $grupoProdutos3VO->descricao = $value;
                                    $grupoProdutos3VO->ocultarapi = 'false';

                                    $grupoProdutos3 = new GrupoProdutos3();
                                    $grupoProdutos3->listToImport($grupoProdutos3VO);

                                    if (getCounter($grupoProdutos3->result) > 0) {
                                        //throw new SequenceException("Não localizado terceiro grupo {$value} na linha {$i} da planilha. ");
                                        $grupoProdutos3VO->codgrupo3 = $grupoProdutos3->get("codgrupo3");
                                    } else {
                                        $grupoProdutos3 = new GrupoProdutos3();
                                        $grupoProdutos3->forceFieldsEmpty(false);
                                        $grupoProdutos3VO = $grupoProdutos3->insertNewGrupos($grupoProdutos3VO);
                                    }

                                    $produtosVO->codgrupo3 = $grupoProdutos3VO->codgrupo3;

                                }

                                // grupo 4
                                if ($key == 3) {

                                    // identifica e captura o codigo do grupo 4
                                    $grupoProdutos4VO = new GrupoProdutos4VO();
                                    $grupoProdutos4VO->codgruposuperior = $produtosVO->codgrupo3;
                                    $grupoProdutos4VO->descricao = $value;
                                    $grupoProdutos4VO->ocultarapi = 'false';

                                    $grupoProdutos4 = new GrupoProdutos4();
                                    $grupoProdutos4->listToImport($grupoProdutos4VO);

                                    if (getCounter($grupoProdutos4->result) > 0) {
                                        //throw new SequenceException("Não localizado quarto grupo {$value} na linha {$i} da planilha. ");
                                        $grupoProdutos4VO->codgrupo4 = $grupoProdutos4->get("codgrupo4");
                                    } else {
                                        $grupoProdutos4 = new GrupoProdutos4();
                                        $grupoProdutos4->forceFieldsEmpty(false);
                                        $grupoProdutos4VO = $grupoProdutos4->insertNewGrupos($grupoProdutos4VO);
                                    }

                                    $produtosVO->codgrupo4 = $grupoProdutos4VO->codgrupo4;

                                }

                                if ($key > 3) {
                                    break;
                                }

                            }

                        }

                        $produtosVO->fretegratis = !empty($produtosVO->fretegratis) ? ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $produtosVO->fretegratis, true, false)) : null;
                        $produtosVO->infoproduto = !empty($produtosVO->infoproduto) ? ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $produtosVO->infoproduto, true, false)) : null;
                        $produtosVO->visivelsite = !empty($produtosVO->visivelsite) ? ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $produtosVO->visivelsite, true, false)) : null;
                        $produtosVO->controlaestq = !empty($produtosVO->controlaestq) ? ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $produtosVO->controlaestq, true, false)) : null;
                        $produtosVO->permitestqneg = !empty($produtosVO->permitestqneg) ? ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $produtosVO->permitestqneg, true, false)) : null;
                        $produtosVO->inativar = !empty($produtosVO->inativar) ? ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $produtosVO->inativar, true, false)) : null;

                        if (empty($produtosVO->slug)) {
                            $produtosVO->slug = $this->createSlug($produtosVO->descricao);
                        }

                        // // atribui SKU para referencia, caso referencia esteja vazia
                        // if (empty($produtosVO->referencia) && !empty($produtosVO->sku)) {
                        //     $produtosVO->referencia = $produtosVO->sku;
                        // }

                        $this->validator->validateAllByConfig($produtosVO, "produtos", (empty($produtosVO->codproduto) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

                        $produtos = new Produtos();
                        $produtosVO->codproduto = $produtos->insertNewBlock($produtosVO)->codproduto;

                        if (!empty($produtosVO->especificacoes)) {

                            $new_arr_epecificacoes = [];
                            // grupo:valor, grupo:valor, grupo:valor
                            $arr_grupos_espec = explode("|", trim($produtosVO->especificacoes));

                            foreach ($arr_grupos_espec as $key => $grupo_espec) {

                                $grupo_espec = trim($grupo_espec);

                                if (empty($grupo_espec) || ord($grupo_espec) == 13 || ord($grupo_espec) == 10) {
                                    continue;
                                }

                                $arr_item = explode(":", trim($grupo_espec));

                                if (getCounter($arr_item) != 2) {
                                    throw new SequenceException("Especificação divergente da estrutura (grupo:descricao) na linha {$i} da planilha. ");
                                }

                                $arr_item[0] = trim($arr_item[0]);

                                if (empty($arr_item[0]) || ord($arr_item[0]) == 13 || ord($arr_item[0]) == 10) {
                                    continue;
                                }

                                // Criação do grupo de especificações
                                $grupoEspecificacoesProdutoVO = new GrupoEspecificacoesProdutoVO();
                                $grupoEspecificacoesProdutoVO->descricao = $arr_item[0];

                                $grupoEspecificacoesProduto = new GrupoEspecificacoesProduto();
                                $grupoEspecificacoesProduto->listToImports($grupoEspecificacoesProdutoVO);

                                if (getCounter($grupoEspecificacoesProduto->result) > 0) {
                                    $grupoEspecificacoesProdutoVO->codgrupoespecificacaoproduto = $grupoEspecificacoesProduto->get("codgrupoespecificacaoproduto");
                                } else {
                                    $grupoEspecificacoesProdutoVO = $grupoEspecificacoesProduto->insertNewGrupoEspecificacoesProduto($grupoEspecificacoesProdutoVO);
                                }

                                $arr_espec = explode(",", trim($arr_item[1]));


                                // | Variacao1:CAVA RETA MANGA CURTA(001), CAVA RETA MANGA LONGA(002),  CAVA RETA MEIA MANGA(003),  CAVA RETA SEM MANGA(004),  
                                // | Variacao2:GOLA REDONDA SEM CORDÃO(01), GOLA REDONDA COM CORDÃO(02),  GOLA V SEM CORDÃO(03),  GOLA V COM CORDÃO(04),  
                                // | Variacao3:Padrão Barra da manga normal sem lateral separada(001), Padrão Barra da manga normal com lateral separada(002),  Somente Barra da manga separada sem detalhe(003),  
                                // | Variacao4:COMPRIMENTO CORPO PADRÃO(0M), MAIS 3 CM DE COMPRIMENTO NO CORPO(3M),  
                                // | Variacao5:COMPRIMENTO MANGA PADRÃO(0M), MAIS 3 CM DE COMPRIMENTO NO MANGA(2M), 

                                foreach ($arr_espec as $key_espec => $espect) {

                                    $espect = trim($espect);

                                    if (empty($espect) || ord($espect) == 32 || ord($espect) == 13 || ord($espect) == 10) {
                                        continue;
                                    }

                                    // Criação das especificações e vinculo com o grupo
                                    $especificacoesProdutoVO = new EspecificacoesProdutoVO();
                                    $especificacoesProdutoVO->descricao = $espect;
                                    $especificacoesProdutoVO->sku = "";

                                    if (strpos($espect, "(") !== false) {

                                        $attribute_value = explode("(", $espect);

                                        $especificacoesProdutoVO->descricao = trim($attribute_value[0]);

                                        if (strpos($attribute_value[1], ")") === false) {
                                            throw new SequenceException("Especificação divergente da estrutura, tag de fechamento de valor não foi identificado para {$espect} na linha {$i} da planilha. ");
                                        }

                                        $attribute_value = explode(")", $attribute_value[1])[0];

                                        $especificacoesProdutoVO->sku = trim($attribute_value);

                                    }
                                    

                                    // havendo atributo de valor ou percentual
                                    $obj_grade = new stdClass();
                                    $obj_grade->tipo = 0;
                                    $obj_grade->valor = null;

                                    if (strpos($espect, "[") !== false) {

                                        $attribute_value = explode("[", $espect);

                                        $especificacoesProdutoVO->descricao = trim($attribute_value[0]);

                                        if (strpos($attribute_value[1], "]") === false) {
                                            throw new SequenceException("Especificação divergente da estrutura, tag de fechamento de valor não foi identificado para {$espect} na linha {$i} da planilha. ");
                                        }

                                        $attribute_value = explode("]", $attribute_value[1])[0];

                                        if (strpos($attribute_value, "R$") !== false) {
                                            $attribute_value = (float) explode("R$", $attribute_value)[1];
                                            $obj_grade->tipo = 1;
                                        }

                                        if (strpos($attribute_value, "%") !== false) {
                                            $attribute_value = (float) explode("%", $attribute_value)[1];
                                            $obj_grade->tipo = 2;
                                        }

                                        if ($obj_grade->tipo < 0) {
                                            throw new SequenceException("Especificação divergente da estrutura, não definido tipo de adicional R$ ou % para {$espect} na linha {$i} da planilha.");
                                        }

                                        $obj_grade->valor = $attribute_value;

                                    }

                                    
                                     
                                    $especificacoesProdutoVO->codgrupoespecificacao = $grupoEspecificacoesProdutoVO->codgrupoespecificacaoproduto;

                                    // if(!empty($especificacoesProdutoVO->sku)){
                                    // dd($especificacoesProdutoVO->sku);
                                    // }

                                    $especificacoesProduto = new EspecificacoesProduto();
                                    $especificacoesProduto->checkDescription($especificacoesProdutoVO);

                                    if (getCounter($especificacoesProduto->result) > 0) {
                                        $especificacoesProdutoVO->codespecificacaoproduto = $especificacoesProduto->get("codespecificacaoproduto");
                                        $especificacoesProdutoVO = $especificacoesProduto->insertNewBlock($especificacoesProdutoVO);
                                    } else {
                                        $especificacoesProdutoVO = $especificacoesProduto->insertNewBlock($especificacoesProdutoVO);
                                    }



                                    $obj_grade->codespecificacaoproduto = $especificacoesProdutoVO->codespecificacaoproduto;

                                    $new_arr_epecificacoes[] = $obj_grade;
                                }

                            }

                            //dd($new_arr_epecificacoes);

                            $gradeProdutosVO = new GradeProdutosVO();
                            $gradeProdutosVO->codproduto = $produtosVO->codproduto;
                            (new GradeProdutos())->excluirGradeProduto($gradeProdutosVO);

                            foreach ($new_arr_epecificacoes as $key_espec => $obj_grade) {
                                // Criação das grades e vinculo com a especificacao
                                $gradeProdutosVO = new GradeProdutosVO();
                                $gradeProdutosVO->codproduto = $produtosVO->codproduto;
                                $gradeProdutosVO->codespecificacaoproduto = $obj_grade->codespecificacaoproduto;
                                $gradeProdutosVO->tipoadicional = $obj_grade->tipo;
                                $gradeProdutosVO->valoradicional = $obj_grade->valor;

                                $gradeProdutos = new GradeProdutos();
                                $gradeProdutos->listToImport($gradeProdutosVO);

                                if (getCounter($gradeProdutos->result) > 0) {
                                    $gradeProdutosVO->codgradeproduto = $gradeProdutos->get("codgradeproduto");
                                }

                                $gradeProdutos->insertNew($gradeProdutosVO);
                            }

                        }

                        // Verificar a importação de estoque fisico
                        if ($produtosVO->controlaestq === true && !is_null($produtosVO->saldoestoque)) {

                            (new Produtos())->movimentarEstoqueFisicoBalanco(
                                $produtosVO->codproduto,
                                (float) $produtosVO->saldoestoque,
                                Estoques::ORIGEM_ACERTO_ESTOQUE,
                                "Movimento de estoque do produto por importação de planilha de produtos. ",
                                $produtosVO->codloja,
                                $produtosVO->codfornecedor
                            );
                        }

                        // Verificar a importação de estoque virtual
                        if ($produtosVO->controlaestq === true && !is_null($produtosVO->saldoestoquevirtual)) {

                            (new Produtos())->movimentarEstoqueVirtualBalanco(
                                $produtosVO->codproduto,
                                (float) $produtosVO->saldoestoquevirtual,
                                Estoques::ORIGEM_ACERTO_ESTOQUE,
                                "Movimento de estoque do produto por importação de planilha de produtos. ",
                                $produtosVO->codloja,
                                $produtosVO->codfornecedor
                            );
                        }

                        // Replicaçao para ao MP
                        if ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $replicate_mp, true, false)) {

                            $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();
                            $produtosMarketPlacesVO->codloja = $produtosVO->codloja;
                            $produtosMarketPlacesVO->codproduto = $produtosVO->codproduto;

                            (new ProdutosMarketPlaces())->replicateProdutoctToAllGatewys($produtosMarketPlacesVO);
                        }

                    }
                } // End-loop

                $obQuery = new QueryManager();
                $obQuery->commitTransaction(__METHOD__);

                return $response->withJson(array('msg' => "OK"), 200);

            }

            throw new SequenceException("Arquivo incompativel.");

        } catch (Exception $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

    }

    // // Upload de emails separados por ponto e vírgula
    // public function importPlanBySku(Request $request, Response $response)
    // {

    //     try {

    //         $file = $request->getUploadedFiles();

    //         if (in_array($file["filesInput"][0]->getClientMediaType(),["application/octet-stream","application/vnd.ms-excel"])) {

    //             $obQuery = new QueryManager();
    //             $obQuery->strartTransaction(__METHOD__);

    //             $arrayExcel = (new ExcelImportClass($file["filesInput"][0]->file, 1))->getRows();

    //             for ($i = 0; $i < (getCounter($arrayExcel) + 1); $i++) {

    //                 /**
    //                  * Inicia do indice 1 pois o ZERO é o cabeçalho
    //                 */
    //                 if ($i > 1) {

    //                     // Preenchimento do Objeto
    //                     $produtosVO = new ProdutosVO();

    //                     foreach ($arrayExcel[1] as $key => $value) {

    //                         if (!empty($value)) {
    //                             $produtosVO->$value = $arrayExcel[$i][$key];
    //                         }

    //                     }

    //                     if (empty($produtosVO->descricao)) {
    //                         continue;
    //                         //throw new SequenceException("Coluna 'descrição' não informada na linha {$i} da planilha. ");
    //                     }

    //                     if (empty($produtosVO->codloja)) {
    //                         throw new SequenceException("Coluna 'codloja' não informada para produto {$produtosVO->descricao} na linha {$i} da planilha. ");
    //                     }

    //                     if (empty($produtosVO->codfornecedor)) {
    //                         throw new SequenceException("Coluna 'codfornecedor' não informada para produto {$produtosVO->descricao} na linha {$i} da planilha. ");
    //                     }

    //                     if (empty($produtosVO->tipo)) {
    //                         throw new SequenceException("Coluna 'tipo' não informada para produto {$produtosVO->descricao} na linha {$i} da planilha. ");
    //                     }

    //                     if (empty($produtosVO->un)) {
    //                         throw new SequenceException("Coluna 'UN' não informada para produto {$produtosVO->descricao} na linha {$i} da planilha. ");
    //                     }

    //                     if (empty($produtosVO->sku)) {
    //                         throw new SequenceException("Coluna 'SKU' não informada para produto {$produtosVO->descricao} na linha {$i} da planilha. ");
    //                     }

    //                     $skuVO = new ProdutosVO();
    //                     $skuVO -> sku = $produtosVO->sku;
    //                     $skuVO -> codloja = $produtosVO->codloja;
    //                     $skuVO -> codfornecedor = $produtosVO->codfornecedor;

    //                     $skuModel = new Produtos();
    //                     $skuModel->pesquisaParaImportacaoXml($skuVO);

    //                     if (getCounter($skuModel->result) > 0) {
    //                         $produtosVO->codproduto = $skuModel->get("codproduto");
    //                     }

    //                     $produtosVO->descricao = TrataCaracteres::EncodingUTF8($produtosVO->descricao);
    //                     $produtosVO->observacao = TrataCaracteres::EncodingUTF8($produtosVO->observacao);
    //                     $produtosVO->fichatecnica = TrataCaracteres::EncodingUTF8($produtosVO->fichatecnica);
    //                     $produtosVO->fretegratis = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $produtosVO->fretegratis, "true", "false"));
    //                     $produtosVO->infoproduto = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $produtosVO->infoproduto, "true", "false"));
    //                     $produtosVO->visivelsite = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $produtosVO->visivelsite, "true", "false"));
    //                     $produtosVO->controlaestq = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $produtosVO->controlaestq, "true", "false"));
    //                     $produtosVO->permitestqneg = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $produtosVO->permitestqneg, "true", "false"));
    //                     $produtosVO->inativar = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $produtosVO->inativar, "true", "false"));

    //                     if (empty($produtosVO->slug)) {
    //                         $produtosVO->slug = $this->createSlug($produtosVO->descricao);
    //                     }

    //                     $produtos = new Produtos();
    //                     $produtos->insertNewBlock($produtosVO);

    //                 }
    //             }

    //             $obQuery = new QueryManager();
    //             $obQuery->commitTransaction(__METHOD__);

    //             return $response->withJson(array('msg' => "OK"), 200);

    //         }

    //         throw new SequenceException("Arquivo incompativel.");

    //     } catch (Exception $e) {
    //         return $response->withJson(array('msg' => $e->getMessage()), 400);
    //     }

    // }

    /**
     * Lista de produtos para API Angular
     */
    public function exportPlan(Request $request, Response $response, array $args = null)
    {

        try {

            $this->initApiValidations($request, $response, false);

            $vo = $this->prepareVO($this->json_parsed->filter_params, new ProdutosVO);
            //$vo->codloja = (int) $this->getVal($args, 'codloja');

            if (isset($vo->inativar)) {
                $vo->inativar = $this->getSearchedOptions("true-1-t", $vo->inativar, 'true', 'false');
            }

            $produtos = new Produtos();
            $produtos->listToDownloadPlan($vo);

            if ($produtos->countResults == 0) {
                throw new SequenceException("Não há registros de produtos para esta loja.");
            }

            return $this->getExcel($produtos->result, "products-sequenceweb-emp-{$this->lojaMain()}-loja-{$vo->codloja}.xls", "Produtos Sequence Web", "Produtos Sequence Web");

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new Produtos();

        $this->total_rows = 50;

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $totalData = $model->countData($this->createVO($request))[0];
        $total = $totalData->count;
        $pages = ceil($total / $this->total_rows);

        $model->getAll($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
            "vendatotal" => $totalData->vendatotal,
        ]], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosVO();
        $vo->codproduto = $this->getVal($args, 'id');

        $model = new Produtos();
        $model->getAll($vo);

        $model->result[0]->countimgs = 0;

        $fotosCadastrosVO = new FotosCadastrosVO();
        $fotosCadastrosVO->codproduto = (int) $model->getItem(0, "codproduto");
        $fotosCadastros = new FotosCadastros();
        $fotosCadastros->listToServices($fotosCadastrosVO);

        $model->result[0]->countimgs = $fotosCadastros->countResults;

        for ($i = 0; $i < getCounter($fotosCadastros->result); $i++) {
            if (!empty($fotosCadastros->result[$i]->fotogd)) {
                $arr = explode(".", $fotosCadastros->result[$i]->fotogd);
                $fotosCadastros->result[$i]->extension = $arr[getCounter($arr) - 1];
            }
        }

        $model->result[0]->imgs = $fotosCadastros->result;
        $model->result[0]->countfiles = 0;

        $filesVO = new FilesVO();
        $filesVO->codproduto = (int) $model->getItem(0, "codproduto");

        $files = new Files();
        $files->listToServices($filesVO);

        $model->result[0]->countfiles = $files->countResults;
        $model->result[0]->files = $files->result;

        // Lista especifições somente mediante a produtos compostos
        if ($model->getItem(0, "tipo") == Produtos::TIPO_COMPOSTO) {

            $especVO = new EspecificacoesProdutoVO();
            $especVO->codproduto = (int) $model->getItem(0, "codproduto");

            $espec = new EspecificacoesProduto();
            $especificacoes = $grupos = $espec->listarEspecificacoesPorGrupo($especVO);
            $grupos = $espec->listarEspecificacoesPorGrupo($especVO);

            //dd($especificacoes);

            $model->result[0]->filtrosespecificacoes = $this->getFiltrosGruposEspecificacoes($grupos);
            $model->result[0]->especificacoes = $especificacoes;
        }

        // Dados do Painel
        $dadosPaineisVO = new DadosPaineisEnergiaVO();
        $dadosPaineisVO->codproduto = (int) $model->getItem(0, "codproduto");
        $dadosPaineis = new DadosPaineisEnergia();
        $dadosPaineis->listarDadosAMF($dadosPaineisVO);

        if (getCounter($dadosPaineis->result) > 0) {
            $model->result[0]->dadopainelenergia = $dadosPaineis->result[0];
        }

        return $response->withJson($model->result[0], 200);
    }

    public function remove(Request $request, Response $response, $args = null)
    {
        try {
            $this->removeItem($this->getVal($args, 'id'));
            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMulti(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $this->removeItem($item['id']);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new ProdutosVO();
                $vo->codproduto = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Produtos();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros ativados com sucesso."), 200);
    }

    public function deactivateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new ProdutosVO();
                $vo->codproduto = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Produtos();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function createVO($request, $limit = null)
    {
        $vo = new ProdutosFilterVO();
        $vo->limite = 1000;

        if (!is_null($request->getParam("pag"))) {

            if (!is_null($limit)) {
                $vo->limite = $limit;
            }

            $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "id", "descricao", "referencia", "sku"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("descricao");
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codproduto = $request->getParam("id");
        }

        if (!is_null($request->getParam("codproduto"))) {
            $vo->codproduto = $request->getParam("codproduto");
        }

        if (!is_null($request->getParam("tagsprodutos"))) {
            $vo->tagsprodutos = $request->getParam("tagsprodutos");
        }

        if (!is_null($request->getParam("ca"))) {
            $vo->ca = $request->getParam("ca");
        }

        if (!is_null($request->getParam("descricao"))) {
            $vo->descricao = $request->getParam("descricao");
        }

        if (!is_null($request->getParam("seek"))) {
            $vo->seek = $request->getParam("seek");
        }

        if (!is_null($request->getParam("referencia"))) {
            $vo->referencia = $request->getParam("referencia");
        }

        if (!is_null($request->getParam("reffabricante"))) {
            $vo->reffabricante = $request->getParam("reffabricante");
        }

        if (!is_null($request->getParam("sku"))) {
            $vo->sku = $request->getParam("sku");
        }

        if (!is_null($request->getParam("tipo"))) {
            $vo->tipo = $request->getParam("tipo");
        }

        if (!is_null($request->getParam("codfornecedor"))) {
            $vo->codfornecedor = $request->getParam("codfornecedor");
        }

        if (!is_null($request->getParam("codgrupo1"))) {
            $vo->codgrupo1 = $request->getParam("codgrupo1");
        }

        if (!is_null($request->getParam("codgrupo2"))) {
            $vo->codgrupo2 = $request->getParam("codgrupo2");
        }

        if (!is_null($request->getParam("codgrupo3"))) {
            $vo->codgrupo3 = $request->getParam("codgrupo3");
        }

        if (!is_null($request->getParam("codgrupo4"))) {
            $vo->codgrupo4 = $request->getParam("codgrupo4");
        }

        if (!is_null($request->getParam("codsuperior"))) {
            $vo->codsuperior = $request->getParam("codsuperior");
        }

        if (!is_null($request->getParam("codloja"))) {
            $vo->codloja = $request->getParam("codloja");
        }

        if (!is_null($request->getParam("codmarca"))) {
            $vo->codmarca = $request->getParam("codmarca");
        }

        if (!is_null($request->getParam("filtroimagem"))) {
            $vo->filtroimagem = $request->getParam("filtroimagem");
        }

        if (!is_null($request->getParam("codcategoriaproduto"))) {
            $vo->codcategoriaproduto = $request->getParam("codcategoriaproduto");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }

        return $vo;
    }

    private function removeItem($id)
    {
        $vo = new ProdutosVO();
        $vo->codproduto = $id;

        $modal = new Produtos();
        $modal->excluir($vo);
    }

    // Especificações Produtos
    public function getListEspecificacoesProduto(Request $request, Response $response, $args = null)
    {
        $vo = new EspecificacoesProdutoVO();
        $vo->codproduto = $this->getVal($args, 'codproduto');

        $model = new EspecificacoesProduto();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneEspecificacoesProduto(Request $request, Response $response, $args = null)
    {
        $vo = new EspecificacoesProdutoVO();
        $vo->codproduto = $this->getVal($args, 'codproduto');
        $vo->codespecificacaoproduto = $this->getVal($args, 'codespecificacaoproduto');

        $model = new EspecificacoesProduto();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveEspecificacoesProduto(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new EspecificacoesProdutoVO);

            $this->validator->addField($vo->codproduto, "Produto")->required();
            $this->validator->validateAll();

            $model = new EspecificacoesProduto();
            $id = $model->insertNew($this->prepareVO($body, new EspecificacoesProdutoVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codproduto' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeEspecificacoesProduto(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new EspecificacoesProdutoVO();
            $vo->codespecificacaoproduto = $this->getVal($args, 'codespecificacaoproduto');

            $model = new EspecificacoesProduto();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiEspecificacoesProduto(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new EspecificacoesProdutoVO();
                $vo->codespecificacaoproduto = $this->getVal($item, 'codespecificacaoproduto');

                $model = new EspecificacoesProduto();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // Produtos Colaboradores
    public function getListProdutosColaboradores(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosColaboradoresVO();
        $vo->codproduto = $this->getVal($args, 'codproduto');

        $model = new ProdutosColaboradores();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneProdutosColaboradores(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosColaboradoresVO();
        $vo->codproduto = $this->getVal($args, 'codproduto');
        $vo->codprodutocolaborador = $this->getVal($args, 'codprodutocolaborador');

        $model = new ProdutosColaboradores();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveProdutosColaboradores(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new ProdutosColaboradores();
            $id = $model->insertNew($this->prepareVO($body, new ProdutosColaboradoresVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codproduto' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeProdutosColaboradores(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new ProdutosColaboradoresVO();
            $vo->codprodutocolaborador = $this->getVal($args, 'codprodutocolaborador');

            $model = new ProdutosColaboradores();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiProdutosColaboradores(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new ProdutosColaboradoresVO();
                $vo->codprodutocolaborador = $this->getVal($item, 'codprodutocolaborador');

                $model = new ProdutosColaboradores();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // Produtos Kits
    public function getListProdutosKits(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosKitsVO();
        $vo->codproduto = $this->getVal($args, 'codproduto');

        $model = new ProdutosKits();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneProdutosKits(Request $request, Response $response, $args)
    {
        $vo = new ProdutosKitsVO();
        $vo->codproduto = $this->getVal($args, 'codproduto');
        $vo->codprodutokit = $this->getVal($args, 'codprodutokit');

        $vo->mandatoryProp(array("codprodutokit"));

        $model = new ProdutosKits();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveProdutosKits(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new ProdutosKits();
            $id = $model->insertNew($this->prepareVO($body, new ProdutosKitsVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codproduto' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeProdutosKits(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new ProdutosKitsVO();
            $vo->codprodutokit = $this->getVal($args, 'codprodutokit');

            $model = new ProdutosKits();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiProdutosKits(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new ProdutosKitsVO();
                $vo->codprodutokit = $this->getVal($item, 'codprodutokit');

                $model = new ProdutosKits();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // Caracteristicas Produtos
    public function getListCaracteristicasProdutos(Request $request, Response $response, $args = null)
    {
        $vo = new CaracteristicasProdutosVO();
        $vo->codproduto = $this->getVal($args, 'codproduto');

        $model = new CaracteristicasProdutos();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneCaracteristicasProdutos(Request $request, Response $response, $args)
    {
        $vo = new CaracteristicasProdutosVO();
        $vo->codproduto = $this->getVal($args, 'codproduto');
        $vo->codcaracteristicaproduto = $this->getVal($args, 'codcaracteristicaproduto');

        $vo->mandatoryProp(array("codcaracteristicaproduto"));

        $model = new CaracteristicasProdutos();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveCaracteristicasProdutos(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new CaracteristicasProdutos();
            $id = $model->insertNew($this->prepareVO($body, new CaracteristicasProdutosVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codproduto' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeCaracteristicasProdutos(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new CaracteristicasProdutosVO();
            $vo->codcaracteristicaproduto = $this->getVal($args, 'codcaracteristicaproduto');

            $model = new CaracteristicasProdutos();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiCaracteristicasProdutos(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new CaracteristicasProdutosVO();
                $vo->codcaracteristicaproduto = $this->getVal($item, 'codcaracteristicaproduto');

                $model = new CaracteristicasProdutos();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // Produtos Agregados
    public function getListProdutosAgregados(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosAgregadosVO();
        $vo->codproduto = $this->getVal($args, 'codproduto');

        $model = new ProdutosAgregados();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneProdutosAgregados(Request $request, Response $response, $args)
    {
        $vo = new ProdutosAgregadosVO();
        $vo->codproduto = $this->getVal($args, 'codproduto');
        $vo->codprodutoagregado = $this->getVal($args, 'codprodutoagregado');

        $vo->mandatoryProp(array("codprodutoagregado"));

        $model = new ProdutosAgregados();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveProdutosAgregados(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new ProdutosAgregados();
            $id = $model->insertNew($this->prepareVO($body, new ProdutosAgregadosVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codproduto' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeProdutosAgregados(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new ProdutosAgregadosVO();
            $vo->codprodutoagregado = $this->getVal($args, 'codprodutoagregado');

            $model = new ProdutosAgregados();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiProdutosAgregados(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new ProdutosAgregadosVO();
                $vo->codprodutoagregado = $this->getVal($item, 'codprodutoagregado');

                $model = new ProdutosAgregados();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function insertMultipleImage(Request $request, Response $response, $args = null)
    {
        try {
            $this->initControllers($request, $response);

            $paginasVO = new PaginasVO();
            $paginasVO->codpagina = $this->getValParamForceFalse("codpaginapadraoprodutos");

            // Se não encontra o parâmetro, retorna erro
            if ($paginasVO->codpagina === false) {
                return $response->withJson(array('msg' => 'O parâmetro codpaginapadraoprodutos não existe ou não possui valor definido'), 400);
            }

            $paginas = new Paginas();
            $paginas->listarDadosAMF($paginasVO);

            $paginasVO = $this->prepareVO($paginas->result[0], new PaginasVO);
            $paginasVO->qualidadeimg = (int) $paginas->result[0]->qualidadeimg;
            $paginasVO->qualidadeimg = ($paginasVO->qualidadeimg == 0 ? null : $paginasVO->qualidadeimg);

            // Ajusta o Array de Imagens Upadas
            $arrFiles = [];
            for ($i = 0; $i < getCounter($_FILES['filesImagesInput']["tmp_name"]); $i++) {
                $arrFiles[$i]["tmp_name"] = $_FILES['filesImagesInput']["tmp_name"][$i];
                $arrFiles[$i]["name"] = $_FILES['filesImagesInput']["name"][$i];
                $arrFiles[$i]["size"] = $_FILES['filesImagesInput']["size"][$i];
                $arrFiles[$i]["error"] = $_FILES['filesImagesInput']["error"][$i];
            }

            // Percorre o Array
            foreach ($arrFiles as $file) {
                $_FILES['filesImagesInput'] = $file;

                $nameWithoutExtension = explode(".", $file["name"])[0];
                $idRegistro = filter_var(explode("_", $nameWithoutExtension)[0], FILTER_VALIDATE_INT);

                // Se o id for false, é por que não é um inteiro válido, ou seja, pula este arquivo
                if ($idRegistro === false) {
                    continue;
                }

                $produtosVO = new ProdutosVO();
                $produtosVO->codproduto = $idRegistro;

                $model = new Produtos();
                $model->listarDadosAMF($produtosVO);

                // Se não tem registro na tabela, pula
                if (getCounter($model->result) == 0) {
                    continue;
                }

                $obFotoCadastrosVO = new FotosCadastrosVO();
                $obFotoCadastrosVO->codproduto = $idRegistro;

                $obFotosCadastros = new FotosCadastros();
                $obImag = new Imagens('filesImagesInput', null, $paginasVO->qualidadeimg);

                if ($paginasVO->tipodimensaopq == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaopq == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaopq == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                if ($paginasVO->tipodimensaogd == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaogd == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaogd == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                $obFotoCadastrosVO->nome = $obImag->getName();
                $obFotoCadastrosVO->title = $obImag->getTitle();

                $obFotosCadastros->cadastraImgProdutos($obFotoCadastrosVO);
            }

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (Exception $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function insertImage(Request $request, Response $response, $args = null)
    {
        try {
            $this->initControllers($request, $response);

            $produtosVO = new ProdutosVO();
            $produtosVO->codproduto = $this->getVal($args, 'id');

            $model = new Produtos();
            $model->listarDadosAMF($produtosVO);

            $paginasVO = new PaginasVO();
            $paginasVO->codpagina = $this->getVal($this->body, 'codpagina');

            $paginas = new Paginas();
            $paginas->listarDadosAMF($paginasVO);

            $paginasVO->tipodimensaopq = $paginas->result[0]->tipodimensaopq;
            $paginasVO->tipodimensaogd = $paginas->result[0]->tipodimensaogd;
            $paginasVO->dimensaofixapq = $paginas->result[0]->dimensaofixapq;
            $paginasVO->dimensaofixagd = $paginas->result[0]->dimensaofixagd;
            $paginasVO->alturafixapq = $paginas->result[0]->alturafixapq;
            $paginasVO->largurafixapq = $paginas->result[0]->largurafixapq;
            $paginasVO->alturafixagd = $paginas->result[0]->alturafixagd;
            $paginasVO->largurafixagd = $paginas->result[0]->largurafixagd;
            $paginasVO->qualidadeimg = (int) $paginas->result[0]->qualidadeimg;
            $paginasVO->qualidadeimg = ($paginasVO->qualidadeimg == 0 ? null : $paginasVO->qualidadeimg);

            // Ajusta o Array de Imagens Upadas
            $arrFiles = [];
            for ($i = 0; $i < getCounter($_FILES['imagesInput']["tmp_name"]); $i++) {
                $arrFiles[$i]["tmp_name"] = $_FILES['imagesInput']["tmp_name"][$i];
                $arrFiles[$i]["name"] = $_FILES['imagesInput']["name"][$i];
                $arrFiles[$i]["size"] = $_FILES['imagesInput']["size"][$i];
                $arrFiles[$i]["error"] = $_FILES['imagesInput']["error"][$i];
            }

            // Percorre o Array
            foreach ($arrFiles as $file) {
                $_FILES['imagesInput'] = $file;

                $obFotoCadastrosVO = new FotosCadastrosVO();
                $obFotoCadastrosVO->codproduto = $this->getVal($args, 'id');

                $obFotosCadastros = new FotosCadastros();
                $obImag = new Imagens('imagesInput', null, $paginasVO->qualidadeimg);

                if ($paginasVO->tipodimensaopq == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaopq == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaopq == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                if ($paginasVO->tipodimensaogd == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaogd == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaogd == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                $obFotoCadastrosVO->nome = $obImag->getName();
                $obFotoCadastrosVO->title = $obImag->getTitle();

                $obFotosCadastros->cadastraImgProdutos($obFotoCadastrosVO);
            }

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (Exception $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function definirCapaImage(Request $request, Response $response, $args = null)
    {
        try {

            $fotosCadastroVO = new FotosCadastrosVO();
            $fotosCadastroVO->codproduto = $this->getVal($args, 'id');
            $fotosCadastroVO->codfotocadastro = $this->getVal($args, 'codfotocadastro');

            $model = new FotosCadastros();
            $model->definirImagemCapa($fotosCadastroVO);

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function updateImage(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        try {

            $fotosCadastroVO = new FotosCadastrosVO();
            $fotosCadastroVO->codfotocadastro = $this->getVal($args, 'codfotocadastro');
            $fotosCadastroVO->title = $this->getVal($body, 'title');

            $model = new FotosCadastros();
            $model->alterarDescricao($fotosCadastroVO);

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function deleteImage(Request $request, Response $response, $args = null)
    {
        try {

            $vo = new FotosCadastrosVO();
            $vo->codfotocadastro = $this->getVal($args, 'codfotocadastro');

            $model = new FotosCadastros();
            $model->deletarDadosAMF($vo);

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function deleteMultiImage(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {
            try {
                $vo = new FotosCadastrosVO();
                $vo->codfotocadastro = $this->getVal($item, 'codfotocadastro');

                $model = new FotosCadastros();
                $model->deletarDadosAMF($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function insertFile(Request $request, Response $response, $args = null)
    {
        try {

            // Ajusta o Array de Imagens Upadas

            $arrFiles = [];

            for ($i = 0; $i < getCounter($_FILES['filesInput']["tmp_name"]); $i++) {
                $arrFiles[$i]["tmp_name"] = $_FILES['filesInput']["tmp_name"][$i];
                $arrFiles[$i]["name"] = $_FILES['filesInput']["name"][$i];
                $arrFiles[$i]["size"] = $_FILES['filesInput']["size"][$i];
                $arrFiles[$i]["error"] = $_FILES['filesInput']["error"][$i];
            }

            // Percorre o Array
            foreach ($arrFiles as $file) {

                $_FILES['filesInput'] = $file;

                $vo = new FilesVO();
                $vo->codproduto = $this->getVal($args, 'id');

                $obImag = new Imagens('filesInput');
                $obImag->carregaFiles('_fl_' . $vo->codproduto, DIRFILES, ConexaoPadrao::getSchema());

                $vo->link = $obImag->getNovoNome();
                $vo->nome = $obImag->getName();
                $vo->tamanho = $obImag->getTamanho();
                $vo->tipo = $obImag->getMime();

                $model = new Files();
                $model->inserirDadosAMF($vo);
            }

            return $response->withJson(array('msg' => "OK"), 200);

        } catch (Exception $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function deleteFile(Request $request, Response $response, $args = null)
    {
        try {

            $vo = new FilesVO();
            $vo->codfile = $this->getVal($args, 'codfile');

            $model = new Files();
            $model->deletarDadosAMF($vo);

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function deleteMultiFile(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {
            try {
                $vo = new FilesVO();
                $vo->codfile = $this->getVal($item, 'codfile');

                $model = new Files();
                $model->deletarDadosAMF($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    /**
     * Lista de grupos de produtos para API
     */
    public function add(Request $request, Response $response)
    {

        $arrInf = array();
        $arrInf[QueryManager::$insert_op] = 0;
        $arrInf[QueryManager::$update_op] = 0;

        try {

            // dd($request);

            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'), true);

            /**
             * Atribuindo valores ao aobjeto VO
             */
            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            for ($i = 0; $i < getCounter($this->json_parsed->products); $i++) {

                $produtosVO = new ProdutosVO();
                $produtosVO->codproduto = $this->getObjectElementByProperty($this->json_parsed->products[$i], "codproduto");
                $produtosVO->descricao = $this->getObjectElementByProperty($this->json_parsed->products[$i], "descricao");
                $produtosVO->observacao = $this->getObjectElementByProperty($this->json_parsed->products[$i], "observacao");
                $produtosVO->fichatecnica = $this->getObjectElementByProperty($this->json_parsed->products[$i], "fichatecnica");
                $produtosVO->referencia = $this->getObjectElementByProperty($this->json_parsed->products[$i], "referencia");
                $produtosVO->codigobarra = $this->getObjectElementByProperty($this->json_parsed->products[$i], "codigobarra");
                $produtosVO->venda = $this->getObjectElementByProperty($this->json_parsed->products[$i], "venda");
                $produtosVO->reffabricante = $this->getObjectElementByProperty($this->json_parsed->products[$i], "reffabricante");
                $produtosVO->codfornecedor = $this->getObjectElementByProperty($this->json_parsed->products[$i], "codfornecedor");
                $produtosVO->codmarca = $this->getObjectElementByProperty($this->json_parsed->products[$i], "codmarca");
                $produtosVO->codcategoriaproduto = $this->getObjectElementByProperty($this->json_parsed->products[$i], "codcategoriaproduto");
                $produtosVO->tipo = $this->getObjectElementByProperty($this->json_parsed->products[$i], "tipo");
                $produtosVO->codgrupo1 = $this->getObjectElementByProperty($this->json_parsed->products[$i], "codgrupo1");
                $produtosVO->codgrupo2 = $this->getObjectElementByProperty($this->json_parsed->products[$i], "codgrupo2");
                $produtosVO->codgrupo3 = $this->getObjectElementByProperty($this->json_parsed->products[$i], "codgrupo3");
                $produtosVO->codgrupo4 = $this->getObjectElementByProperty($this->json_parsed->products[$i], "codgrupo4");
                $produtosVO->maxparcelas = $this->getObjectElementByProperty($this->json_parsed->products[$i], "maxparcelas");
                //$produtosVO->importado = $this->getObjectElementByProperty($this->json_parsed->products[$i], "importado");
                $produtosVO->un = $this->getObjectElementByProperty($this->json_parsed->products[$i], "un");
                // $produtosVO->datacadastro = $this->getObjectElementByProperty($this->json_parsed->products[$i], "datacadastro");
                // $produtosVO->dataalteracao = $this->getObjectElementByProperty($this->json_parsed->products[$i], "dataalteracao");

                $this->validateNumberException($produtosVO, 'venda');

                if (strlen($this->getObjectElementByProperty($this->json_parsed->products[$i], "inativar")) > 0) {
                    $produtosVO->inativar = $this->getSearchedOptions("yes-1-S-t-true", $this->getObjectElementByProperty($this->json_parsed->products[$i], "inativar"), 't', 'f');
                }

                if ($this->getObjectElementByProperty($this->json_parsed->products[$i], "visivelsite")) {
                    $produtosVO->visivelsite = $this->getSearchedOptions("yes-1-S-t-true", $this->getObjectElementByProperty($this->json_parsed->products[$i], "visivelsite"), 't', 'f');
                }

                //exit();
                $produtosVO->keep_last_inative = $this->getObjectElementByProperty($this->json_parsed, "keep_last_inative");

                if ($produtosVO->keep_last_inative == 'true') {
                    $produtosVO->inativar = null;
                }

                $produtos = new Produtos();
                $produtos->insertNewProduct($produtosVO);

                if (!isset($arrInf[$produtos->lastOperation])) {
                    $arrInf[$produtos->lastOperation] = 0;
                }

                if (!isset($arrInf[$produtos->lastOperation])) {
                    $arrInf[$produtos->lastOperation] = 0;
                }
                $arrInf[$produtos->lastOperation]++;

            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            //$this->data = $this->paginations($arrInf);
            $this->data = $this->getDataResponseClient($arrInf);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);
        }

        return $response->withJson($this->data, 200);

    }

    public function getListEpis(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosVO();
        $vo->tipo = 5;
        $model = new Produtos();
        $model->getAll($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    private function getFiltrosGruposEspecificacoes($especificacoes)
    {
        $arrFiltros = [];
        $arrRetorno = [];

        // Percorre as especificações do orçamento
        foreach ($especificacoes as $especificacao) {
            // Apenas indexa no array de filtros se existir uma relação
            if (!empty($especificacao["relacaoespecificacao"])) {
                // Cria um objeto com as informações do item do filtro (grupo de especificação no caso)
                $filtro = new \stdClass();
                $filtro->codgrupoespecificacaoproduto = $especificacao["codgrupoespecificacao"];
                $filtro->descricao = $especificacao["grupo"];
                // Joga no array de filtros
                $arrFiltros[$especificacao["relacaoespecificacao"]][] = $filtro;
            }
        }

        // Percorre o array de filtros para criar os objetos referentes ao filtro (grupo de grupo de filtros)
        foreach ($arrFiltros as $relacao => $filtros) {
            // Cria o objeto com as informações do filtro
            $grupo = new \stdClass();
            $grupo->relacao = $relacao;
            $grupo->grupos = $filtros;
            // Joga no array para retornar
            array_push($arrRetorno, $grupo);
        }

        return $arrRetorno;
    }

    /**
     *
     * */
    public function replicarToMarketplace(Request $request, Response $response)
    {

        $this->initControllers($request, $response);

        /**
         * Atribuindo valores ao aobjeto VO
         */
        try {

            $vo = new ProdutosVO();
            $vo = $this->prepareVO($this->body, new ProdutosVO);

            $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();
            $produtosMarketPlacesVO->codproduto = $vo->codproduto;
            $produtosMarketPlacesVO->codloja = $vo->codloja;
            //$produtosMarketPlacesVO->codfornecedor = $vo->codfornecedor;

            (new ProdutosMarketPlaces())->replicateProdutoctToAllGatewys($produtosMarketPlacesVO);

            return $response->withJson(array('msg' => "OK"), 200);

        } catch (SequenceException $e) {

            return $response->withJson(array('msg' => $e->getMessage()), 400);

        }

    }

    /**
     * Recepciona dados do formulário para insert ou update para cliente INTERNO
     * */
    // public function replicarSelecionadosToMarketplace(Request $request, Response $response)
    // {

    //     $this->initControllers($request, $response);

    //     /**
    //      * Atribuindo valores ao aobjeto VO
    //      */

    //     foreach ($this->body["items"] as $item) {

    //         try {

    //             $vo = new ProdutosVO();
    //             $vo->codproduto = $item['id'];

    //             //(new Produtos())->replicateToMarketplace($vo);

    //         } catch (SequenceException $e) {
    //             return $response->withJson(array('msg' => $e->getMessage()), 400);
    //         }

    //     }

    //     return $response->withJson(array('msg' => "OK"), 200);

    // }

    public function clone (Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $vo = new RecursosProdutosVO();
            $vo->tipo = 1;
            $vo->codproduto = $this->getVal($body, 'codproduto');
            $vo->quantidade = $this->getVal($body, 'quantidade');

            $model = new RecursosProdutos();
            $model->inserirDadosAMF($vo);

            $data = array('success' => true, 'msg' => "Registro clonado com sucesso.");
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function getAllToApi(Request $request, Response $response)
    {
        try {

            $model = new Produtos();

            $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
            $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

            $sempreco = ($this->getValParameter("listaprodsemprecoapi") == 'S');

            $vo = $this->setVOForCountToApi($request, new ProdutosApiVO);

            $vo->semprecovenda = $sempreco;

            $total = $model->countDataToApi($vo)[0]->count;
            $pages = ceil($total / $this->total_rows);

            $vo = $this->setVOToApi($request, new ProdutosApiVO, $currentPage);
            $vo->semprecovenda = $sempreco;

            $model->listarDadosToApi($vo);

            return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function getOneToApi(Request $request, Response $response, $args)
    {
        try {
            $vo = new ProdutosApiVO();
            $vo->codproduto = (int) $this->getVal($args, 'id');

            $model = new Produtos();
            $model->listarDadosToApi($vo);

            // Imagens
            $fotosCadastrosVO = new FotosCadastrosVO();
            $fotosCadastrosVO->codproduto = $vo->codproduto;
            $fotosCadastros = new FotosCadastros();
            $fotosCadastros->listToServices($fotosCadastrosVO);

            $model->set("imgs", $fotosCadastros->result);
            $model->set("countimgs", $fotosCadastros->countResults);

            if (getCounter($model->result) == 0) {
                return $response->withJson($this->prepareErrorResponseToApi("Registro não encontrado"), 404);
            }

            return $response->withJson($this->prepareSuccessResponseToApi($model->result[0]), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }

    }

    public function saveSkus(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {

            $arrSkus = [];

            foreach ($this->body["selects"] as $item) {
                $especificacao = new EspecificacoesProdutoVO();
                $especificacao->codproduto = $item["codproduto"];
                $especificacao->codespecificacaoproduto = $item["codespecificacaoproduto"];
                array_push($arrSkus, $especificacao);
            }

            $vo = new SKUProdutosVO();
            $vo->selects = $arrSkus;

            $model = new SKUProdutos();
            $model->inserirDadosAMF($vo);

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();
            return $response->withJson($this->arrMsgSuccess, 400);

        }
    }

    public function replicarSelecionadosToSpecificMarketplace(Request $request, Response $response)
    {

        $this->initControllers($request, $response);

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            // loop de produtos
            foreach ($this->body["products"] as $product) {

                $produto = (new ProdutosMarketPlaces())->row("produtos", "codproduto", $product);

                // loop de gateways
                foreach ($this->body["marketplaces"] as $marketplace) {

                    $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();
                    $produtosMarketPlacesVO->codloja = $produto->get('codloja');
                    $produtosMarketPlacesVO->codproduto = $product;
                    $produtosMarketPlacesVO->codgatewaymarketplace = $marketplace;

                    (new ProdutosMarketPlaces())->replicateToMarketplace($produtosMarketPlacesVO);

                }

            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

        return $response->withJson(array('msg' => "OK"), 200);
    }

    public function saveToApi(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $model = new Produtos();
            $produtosVO = $this->prepareVO($this->body, new ProdutosApiVO);
            $produtosVO->codproduto = (int) $this->getVal($args, 'id');

            // Seta codfornecedor padrão caso necessário
            if (empty($produtosVO->codfornecedor)) {
                if ($this->getValParameter("forcefornpadraoimportpedvend") == 'S') {
                    $produtosVO->codfornecedor = $this->getValParameter("fornpadraoprod");
                }
            }

            // Lança erro se não tiver fornecedor
            // if (empty($produtosVO->codfornecedor)) {
            //     throw new SequenceException("O código do fornecedor não foi informado");
            // }

            if (!empty($produtosVO->marca)) {

                $marcasVO = new MarcasVO();
                $marcasVO->descricao = $produtosVO->marca;

                $marcas = new Marcas();
                $marcas->listarDadosAMF($marcasVO);

                if (getCounter($marcas->result) > 0) {
                    $marcasVO->codmarca = $marcas->get("codmarca");
                } else {
                    $marcas->forceFieldsEmpty(false);
                    $marcasVO = $marcas->insertNewBlock($marcasVO);
                }

                $produtosVO->codmarca = $marcasVO->codmarca;

            }

            if (!empty($produtosVO->categoriaproduto)) {

                $categoriasProdutosVO = new CategoriasProdutosVO();
                $categoriasProdutosVO->descricao = $produtosVO->categoriaproduto;

                $categoriasProdutos = new CategoriasProdutos();
                $categoriasProdutos->listarDadosAMF($categoriasProdutosVO);

                if (getCounter($categoriasProdutos->result) > 0) {
                    //throw new SequenceException("Não localizada a categoria {$produtosVO->categoriaproduto} na linha {$i} da planilha. ");
                    $categoriasProdutosVO->codcategoriaproduto = $categoriasProdutos->get("codcategoriaproduto");
                } else {
                    $categoriasProdutos->forceFieldsEmpty(false);
                    $categoriasProdutosVO = $categoriasProdutos->insertNewBlock($categoriasProdutosVO);
                }

                $produtosVO->codcategoriaproduto = $categoriasProdutosVO->codcategoriaproduto;

            }

            if (!empty($produtosVO->grupos)) {

                $grupos = explode(">", $produtosVO->grupos);

                foreach ($grupos as $key => $value) {

                    # code...
                    $value = trim($value);

                    if (empty($value)) {
                        break;
                    }

                    if (!empty($value)) {

                        // grupo 1
                        if ($key == 0) {

                            // identifica e captura o codigo do grupo 1
                            $grupoProdutos1VO = new GrupoProdutos1VO();
                            $grupoProdutos1VO->codloja = $produtosVO->codloja;
                            $grupoProdutos1VO->descricao = $value;

                            $grupoProdutos1 = new GrupoProdutos1();
                            $grupoProdutos1->listarDadosAMF($grupoProdutos1VO);

                            if (getCounter($grupoProdutos1->result) > 0) {
                                $grupoProdutos1VO->codgrupo1 = $grupoProdutos1->get("codgrupo1");
                            } else {
                                //throw new SequenceException("Não localizado primeiro grupo {$value} na linha {$i} da planilha. ");
                                $grupoProdutos1 = new GrupoProdutos1();
                                $grupoProdutos1->forceFieldsEmpty(false);
                                $grupoProdutos1VO = $grupoProdutos1->insertNewGrupos($grupoProdutos1VO);
                            }

                            $produtosVO->codgrupo1 = $grupoProdutos1VO->codgrupo1;

                        }

                        // grupo 2
                        if ($key == 1) {

                            // identifica e captura o codigo do grupo 2
                            $grupoProdutos2VO = new GrupoProdutos2VO();
                            $grupoProdutos2VO->codgruposuperior = $produtosVO->codgrupo1;
                            $grupoProdutos2VO->descricao = $value;

                            $grupoProdutos2 = new GrupoProdutos2();
                            $grupoProdutos2->listarDadosAMF($grupoProdutos2VO);

                            if (getCounter($grupoProdutos2->result) > 0) {
                                $grupoProdutos2VO->codgrupo2 = $grupoProdutos2->get("codgrupo2");
                            } else {
                                $grupoProdutos2 = new GrupoProdutos2();
                                $grupoProdutos2->forceFieldsEmpty(false);
                                $grupoProdutos2VO = $grupoProdutos2->insertNewGrupos($grupoProdutos2VO);
                            }

                            $produtosVO->codgrupo2 = $grupoProdutos2VO->codgrupo2;

                        }

                        // grupo 3
                        if ($key == 2) {

                            // identifica e captura o codigo do grupo 3
                            $grupoProdutos3VO = new GrupoProdutos3VO();
                            $grupoProdutos3VO->codgruposuperior = $produtosVO->codgrupo2;
                            $grupoProdutos3VO->descricao = $value;

                            $grupoProdutos3 = new GrupoProdutos3();
                            $grupoProdutos3->listarDadosAMF($grupoProdutos3VO);

                            if (getCounter($grupoProdutos3->result) > 0) {
                                //throw new SequenceException("Não localizado terceiro grupo {$value} na linha {$i} da planilha. ");
                                $grupoProdutos3VO->codgrupo3 = $grupoProdutos3->get("codgrupo3");
                            } else {
                                $grupoProdutos3 = new GrupoProdutos3();
                                $grupoProdutos3->forceFieldsEmpty(false);
                                $grupoProdutos3VO = $grupoProdutos3->insertNewGrupos($grupoProdutos3VO);
                            }

                            $produtosVO->codgrupo3 = $grupoProdutos3VO->codgrupo3;

                        }

                        // grupo 4
                        if ($key == 3) {

                            // identifica e captura o codigo do grupo 4
                            $grupoProdutos4VO = new GrupoProdutos4VO();
                            $grupoProdutos4VO->codgruposuperior = $produtosVO->codgrupo3;
                            $grupoProdutos4VO->descricao = $value;

                            $grupoProdutos4 = new GrupoProdutos4();
                            $grupoProdutos4->listarDadosAMF($grupoProdutos4VO);

                            if (getCounter($grupoProdutos4->result) > 0) {
                                //throw new SequenceException("Não localizado quarto grupo {$value} na linha {$i} da planilha. ");
                                $grupoProdutos4VO->codgrupo4 = $grupoProdutos4->get("codgrupo4");
                            } else {
                                $grupoProdutos4 = new GrupoProdutos4();
                                $grupoProdutos4->forceFieldsEmpty(false);
                                $grupoProdutos4VO = $grupoProdutos4->insertNewGrupos($grupoProdutos4VO);
                            }

                            $produtosVO->codgrupo4 = $grupoProdutos4VO->codgrupo4;

                        }

                        if ($key > 3) {
                            break;
                        }

                    }
                }

            }

            if (empty($produtosVO->codloja)) {
                $lojasModel = new Lojas();
                $lojasModel->listarDadosLojaPrincipal();
                $produtosVO->codloja = $lojasModel->get('codloja');
            }

            $usaMarkupLoja = $this->getValParameter("markuplojaintegracaoproduto");

            if ($usaMarkupLoja == 'S') {

                $lojas = (new ProdutosMarketPlaces())->row("lojas", "codloja", (int) $produtosVO->codloja);

                if (!empty($lojas->get("markup"))) {
                    $produtosVO->margem = $lojas->get("markup");
                    $produtosVO->custo = $produtosVO->venda;
                    $produtosVO->venda = (($produtosVO->custo * $produtosVO->margem) / 100) + $produtosVO->custo;
                }
            }

            //$dados = $model->insertNew($produtosVO);
            $dados = $model->insertNewBlock($produtosVO);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($this->prepareSuccessResponseToApi([], "Registro salvo com sucesso", $dados->codproduto), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 400);
        }

    }

    public function insertImageToApi(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {

            if (!isset($_FILES['image'])) {
                throw new SequenceException("Indice 'image' não informado.");
            }

            $codpaginaParam = $this->getValParameter("codpaginapadraoprodutos");

            $produtosVO = new ProdutosVO();
            $produtosVO->codproduto = $this->getVal($args, 'id');

            $model = new Produtos();
            $model->listarDadosAMF($produtosVO);

            if (getCounter($model->result) == 0) {
                throw new SequenceException("Codigo do produto não localizado");
            }

            $paginasVO = new PaginasVO();
            $paginasVO->codpagina = $this->getVal($this->body, 'codpagina');

            if (empty($paginasVO->codpagina)) {
                $paginasVO->codpagina = $codpaginaParam;
            }

            $paginas = new Paginas();
            $paginas->listarDadosAMF($paginasVO);

            $paginasVO = $this->prepareVO($paginas->result[0], new PaginasVO);

            $obFotoCadastrosVO = new FotosCadastrosVO();
            $obFotoCadastrosVO->codproduto = $this->getVal($args, 'id');

            $obFotosCadastros = new FotosCadastros();
            $obImag = new Imagens('image', null, $paginasVO->qualidadeimg);

            if ($paginasVO->tipodimensaopq == 1) {
                $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
            } elseif ($paginasVO->tipodimensaopq == 2) {
                $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
            } elseif ($paginasVO->tipodimensaopq == 3) {
                $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
            }

            $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

            if ($paginasVO->tipodimensaogd == 1) {
                $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
            } elseif ($paginasVO->tipodimensaogd == 2) {
                $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
            } elseif ($paginasVO->tipodimensaogd == 3) {
                $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoCadastrosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
            }

            $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

            $obFotoCadastrosVO->nome = $obImag->getName();
            $obFotoCadastrosVO->title = $obImag->getTitle();

            $obFotosCadastros->cadastraImgProdutos($obFotoCadastrosVO);

            return $response->withJson($this->prepareSuccessResponseToApi([], "Registro salvo com sucesso", $this->getVal($args, 'id')), 200);
        } catch (Exception $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function saveSkuToApi(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $produtosVO = new ProdutosVO();
            $produtosVO->sku = trim($this->getVal($args, 'sku'));

            $model = new Produtos();
            $model->listarDadosBySKU($produtosVO);

            $produtosVO = $this->prepareVO($this->body, new ProdutosApiVO);
            $produtosVO->codproduto = $model->get("codproduto");

            $produtosVO->inativar = $this->getBoolean($produtosVO->inativar) === true ? 'f' : 't';

            // Seta codfornecedor padrão caso necessário
            if (empty($produtosVO->codfornecedor)) {
                if ($this->getValParameter("forcefornpadraoimportpedvend") == 'S') {
                    $produtosVO->codfornecedor = $this->getValParameter("fornpadraoprod");
                }
            }

            // Lança erro se não tiver fornecedor
            if (empty($produtosVO->codfornecedor)) {
                throw new SequenceException("O código do fornecedor não foi informado");
            }

            if (!empty($produtosVO->marca)) {

                $marcasVO = new MarcasVO();
                $marcasVO->descricao = $produtosVO->marca;

                $marcas = new Marcas();
                $marcas->listarDadosAMF($marcasVO);

                if (getCounter($marcas->result) > 0) {
                    $marcasVO->codmarca = $marcas->get("codmarca");
                } else {
                    $marcas->forceFieldsEmpty(false);
                    $marcasVO = $marcas->insertNewBlock($marcasVO);
                }

                $produtosVO->codmarca = $marcasVO->codmarca;

            }

            if (!empty($produtosVO->categoriaproduto)) {

                $categoriasProdutosVO = new CategoriasProdutosVO();
                $categoriasProdutosVO->descricao = $produtosVO->categoriaproduto;

                $categoriasProdutos = new CategoriasProdutos();
                $categoriasProdutos->listarDadosAMF($categoriasProdutosVO);

                if (getCounter($categoriasProdutos->result) > 0) {
                    //throw new SequenceException("Não localizada a categoria {$produtosVO->categoriaproduto} na linha {$i} da planilha. ");
                    $categoriasProdutosVO->codcategoriaproduto = $categoriasProdutos->get("codcategoriaproduto");
                } else {
                    $categoriasProdutos->forceFieldsEmpty(false);
                    $categoriasProdutosVO = $categoriasProdutos->insertNewBlock($categoriasProdutosVO);
                }

                $produtosVO->codcategoriaproduto = $categoriasProdutosVO->codcategoriaproduto;

            }

            if (!empty($produtosVO->grupos)) {

                $grupos = explode(">", $produtosVO->grupos);

                foreach ($grupos as $key => $value) {

                    # code...
                    $value = trim($value);

                    if (empty($value)) {
                        break;
                    }

                    if (!empty($value)) {

                        // grupo 1
                        if ($key == 0) {

                            // identifica e captura o codigo do grupo 1
                            $grupoProdutos1VO = new GrupoProdutos1VO();
                            $grupoProdutos1VO->codloja = $produtosVO->codloja;
                            $grupoProdutos1VO->descricao = $value;

                            $grupoProdutos1 = new GrupoProdutos1();
                            $grupoProdutos1->listarDadosAMF($grupoProdutos1VO);

                            if (getCounter($grupoProdutos1->result) > 0) {
                                $grupoProdutos1VO->codgrupo1 = $grupoProdutos1->get("codgrupo1");
                            } else {
                                //throw new SequenceException("Não localizado primeiro grupo {$value} na linha {$i} da planilha. ");
                                $grupoProdutos1 = new GrupoProdutos1();
                                $grupoProdutos1->forceFieldsEmpty(false);
                                $grupoProdutos1VO = $grupoProdutos1->insertNewGrupos($grupoProdutos1VO);
                            }

                            $produtosVO->codgrupo1 = $grupoProdutos1VO->codgrupo1;

                        }

                        // grupo 2
                        if ($key == 1) {

                            // identifica e captura o codigo do grupo 2
                            $grupoProdutos2VO = new GrupoProdutos2VO();
                            $grupoProdutos2VO->codgruposuperior = $produtosVO->codgrupo1;
                            $grupoProdutos2VO->descricao = $value;

                            $grupoProdutos2 = new GrupoProdutos2();
                            $grupoProdutos2->listarDadosAMF($grupoProdutos2VO);

                            if (getCounter($grupoProdutos2->result) > 0) {
                                $grupoProdutos2VO->codgrupo2 = $grupoProdutos2->get("codgrupo2");
                            } else {
                                $grupoProdutos2 = new GrupoProdutos2();
                                $grupoProdutos2->forceFieldsEmpty(false);
                                $grupoProdutos2VO = $grupoProdutos2->insertNewGrupos($grupoProdutos2VO);
                            }

                            $produtosVO->codgrupo2 = $grupoProdutos2VO->codgrupo2;

                        }

                        // grupo 3
                        if ($key == 2) {

                            // identifica e captura o codigo do grupo 3
                            $grupoProdutos3VO = new GrupoProdutos3VO();
                            $grupoProdutos3VO->codgruposuperior = $produtosVO->codgrupo2;
                            $grupoProdutos3VO->descricao = $value;

                            $grupoProdutos3 = new GrupoProdutos3();
                            $grupoProdutos3->listarDadosAMF($grupoProdutos3VO);

                            if (getCounter($grupoProdutos3->result) > 0) {
                                //throw new SequenceException("Não localizado terceiro grupo {$value} na linha {$i} da planilha. ");
                                $grupoProdutos3VO->codgrupo3 = $grupoProdutos3->get("codgrupo3");
                            } else {
                                $grupoProdutos3 = new GrupoProdutos3();
                                $grupoProdutos3->forceFieldsEmpty(false);
                                $grupoProdutos3VO = $grupoProdutos3->insertNewGrupos($grupoProdutos3VO);
                            }

                            $produtosVO->codgrupo3 = $grupoProdutos3VO->codgrupo3;

                        }

                        // grupo 4
                        if ($key == 3) {

                            // identifica e captura o codigo do grupo 4
                            $grupoProdutos4VO = new GrupoProdutos4VO();
                            $grupoProdutos4VO->codgruposuperior = $produtosVO->codgrupo3;
                            $grupoProdutos4VO->descricao = $value;

                            $grupoProdutos4 = new GrupoProdutos4();
                            $grupoProdutos4->listarDadosAMF($grupoProdutos4VO);

                            if (getCounter($grupoProdutos4->result) > 0) {
                                //throw new SequenceException("Não localizado quarto grupo {$value} na linha {$i} da planilha. ");
                                $grupoProdutos4VO->codgrupo4 = $grupoProdutos4->get("codgrupo4");
                            } else {
                                $grupoProdutos4 = new GrupoProdutos4();
                                $grupoProdutos4->forceFieldsEmpty(false);
                                $grupoProdutos4VO = $grupoProdutos4->insertNewGrupos($grupoProdutos4VO);
                            }

                            $produtosVO->codgrupo4 = $grupoProdutos4VO->codgrupo4;

                        }

                        if ($key > 3) {
                            break;
                        }

                    }
                }

            }

            if (empty($produtosVO->codloja)) {
                $lojasModel = new Lojas();
                $lojasModel->listarDadosLojaPrincipal();
                $produtosVO->codloja = $lojasModel->get('codloja');
            }

            $usaMarkupLoja = $this->getValParameter("markuplojaintegracaoproduto");

            //throw new SequenceException($produtosVO->venda);

            if ($usaMarkupLoja == 'S') {

                $lojas = (new ProdutosMarketPlaces())->row("lojas", "codloja", (int) $produtosVO->codloja);

                if (!empty($lojas->get("markup"))) {
                    $produtosVO->margem = $lojas->get("markup");
                    $produtosVO->custo = $produtosVO->venda;
                    $produtosVO->venda = (($produtosVO->custo * $produtosVO->margem) / 100) + $produtosVO->custo;
                }
            }

            $dados = $model->insertNew($produtosVO);

            // // Verificar a importação de estoque fisico
            // if ($vo->controlaestq == true && !is_null($vo->saldoestoque)) {

            //     (new Produtos())->movimentarEstoqueFisicoBalanco(
            //         $vo->codproduto,
            //         (float) $vo->saldoestoque,
            //         Estoques::ORIGEM_ACERTO_ESTOQUE,
            //         "Movimento de estoque do produto por cadsatro de produtos via API. ",
            //         $vo->codloja,
            //         $vo->codfornecedor
            //     );
            // }

            // // Verificar a importação de estoque virtual
            // if ($vo->controlaestq == true && !is_null($vo->saldoestoquevirtual)) {

            //     (new Produtos())->movimentarEstoqueVirtualBalanco(
            //         $vo->codproduto,
            //         (float) $vo->saldoestoquevirtual,
            //         Estoques::ORIGEM_ACERTO_ESTOQUE,
            //         "Movimento de estoque do produto por cadsatro de produtos via API. ",
            //         $vo->codloja,
            //         $vo->codfornecedor
            //     );
            // }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($this->prepareSuccessResponseToApi([], "Registro salvo com sucesso", $dados->codproduto), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 400);
        }

    }

    public function orderImages(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            //dd($body);

            foreach ($body as $i => $item) {
                $fotosCadastrosVO = new FotosCadastrosVO();
                $fotosCadastrosVO->codfotocadastro = $this->getVal($this->getVal($item, 'item'), 'codfotocadastro');
                $fotosCadastrosVO->ordem = $i + 1;

                $fotosCadastros = new FotosCadastros();
                $fotosCadastros->orderItem($fotosCadastrosVO);
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $data = array('success' => true, 'msg' => "Ordenação realizada com sucesso.");
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function getDisponibilidade(Request $request, Response $response, $args = null)
    {

        try {

            $vo = new ProdutosFilterVO();
            $vo->seek = $request->getParam("seek");
            $vo->codgatewaymarketplace = $request->getParam("codgatewaymarketplace");
            $vo->offset = $request->getParam("offset");

//            throw new SequenceException($vo->seek);

            $model = new Produtos();
            $data = $model->getDisponibilidade($vo);

            return $response->withJson($data, 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    public function getMarcasRelacionadasToApi(Request $request, Response $response)
    {
        try {

            $vo = $this->setVOToApi($request, new ProdutosApiVO);

            $model = new Produtos();
            $model->listMarcaRelacionadasToApi($vo);

            return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result)), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

}
