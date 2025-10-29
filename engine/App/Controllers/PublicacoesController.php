<?php

use Slim\Http\Request;
use Slim\Http\Response;

class PublicacoesController extends Controller
{

    /* descadastra o email da lista de mailing*/
    public function browser(Request $request, Response $response, $args = null)
    {

        /**
         * Listagem de publicacoes
         */
        $publicacoesVO = new PublicacoesVO();
        //$publicacoesVO -> codpublicacao = isset($this->getVal($args,'id')) ? this->getVal('id') : -1;

        $publicacoes = new Publicacoes();
        $publicacoes->listarDadosAMF($publicacoesVO);

        $this->addMeta("title", "Form Publicações");

        $meta = $this->getMeta();

        //dd($publicacoes -> result);

        return view("publicacoes", array("result" => $publicacoes->result, "meta" => $this->getMeta()));

    }

    /* descadastra o email da lista de mailing*/
    public function form(Request $request = null, Response $response = null, $args = null)
    {

        /**
         * Listagem de publicacoes
         */
        $publicacoesVO = new PublicacoesVO();
        $publicacoesVO->codpublicacao = $this->getVal($args,'id');

        $publicacoes = new Publicacoes();
        $publicacoes->listarDadosAMF($publicacoesVO);

        $paginas = new Paginas();
        $paginas->listarDadosAMF(new PaginasVO());

        $categoriasPublicacoes = new CategoriasPublicacoes();
        $categoriasPublicacoes->listarDadosAMF(new CategoriasPublicacoesVO());

        $this->addMeta("title", "Form Publicaçoes");

        return view("publicacoes-form", array("result" => $publicacoes->result, 'result_paginas' => $paginas->result, 'result_categorias' => $categoriasPublicacoes->result, 'result_finalidade' => $publicacoes->getFinalidadeOptions(), "meta" => $this->getMeta()));

    }

    /**
     * Recepciona dados do formulário para insert ou update para cliente INTERNO
     * */
    public function save(Request $request, Response $response)
    {

        $body = $request->getParsedBody();

        /**
         * Atribuindo valores ao aobjeto VO
         */
        try {

            $vo = $this->prepareVO($body, new PublicacoesVO);

            $this->validator->addField($vo->titulo, "Título")->required();
            $this->validator->addField($vo->codloja, "Loja")->required();
            $this->validator->validateAll();

            if (!empty($vo->codpagina)) {

                $publicacoes = new Publicacoes();
                $pagina = $publicacoes->row("paginas", "codpagina", $vo->codpagina);

                if ($this->getBoolean($pagina->get('atualizadatapublicacao'))) {
                    $vo->datapublicacao = $this->getCurrentDate();
                }

            }

            $publicacoes = new Publicacoes();
            $vo = $publicacoes->insertNewPublishes($vo);

            // Tags
            if (isset($vo->tags)) {

                $relacoesTagsVO = new RelacoesTagsVO();
                $relacoesTagsVO->codpublicacao = $vo->codpublicacao;
                $relacoesTags = new RelacoesTags();
                $relacoesTags->excluirPorPublicacao($relacoesTagsVO);

                foreach ($vo->tags as $tag) {

                    $relacoesTagsVO = new RelacoesTagsVO();
                    $relacoesTagsVO->codpublicacao = $vo->codpublicacao;
                    $relacoesTagsVO->codtag = $tag;
                    $relacoesTags->insertDados($relacoesTagsVO);

                }
            }

            $data = array('success' => true, 'msg' => "Publicaçao cadastrada com sucesso.", 'id' => $vo->codpublicacao);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);

    }

    /**
     * Recepciona dados do formulário para delete
     */
    public function delete(Request $request, Response $response)
    {

        $body = $request->getParsedBody();
        try {
            /**
             * Listagem de emails
             */
            $publicacoesVO = new PublicacoesVO();
            $publicacoesVO->codpublicacao = $this->getVal($body, 'id', true);

            $publicacoes = new Publicacoes();
            $publicacoes->excluir($publicacoesVO);

            $data = array('success' => true, 'msg' => "Registo excluído com sucesso.");

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
        }

        return $response->withJson($data, 200);

    }

    /* to API */
    public function lista(Request $request, Response $response)
    {

        $embaralhar = false;
        $just_count = false;

        try {
            $this->initApiValidations($request, $response);

            /**
             * Atribuindo valores ao aobjeto VO
             */

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            $publicacoesVO = new PublicacoesVO();

            /* USADO PARA BUSCA AVANÇADA */
            $publicacoesVO->seek = $this->getObjectElementByProperty($this->json_parsed->filter_params, "seek");
            $publicacoesVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
            $publicacoesVO->codpublicacao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpublicacao");
            $publicacoesVO->codpagina = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpagina");
            $publicacoesVO->titulo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "titulo");
            $publicacoesVO->texto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "texto");
            $publicacoesVO->codcategoriapublicacao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcategoriapublicacao");
            $publicacoesVO->codcadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcadastro");
            $publicacoesVO->inativar = $this->getObjectElementByProperty($this->json_parsed->filter_params, "inativar");
            $publicacoesVO->periodo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "periodo");
            $publicacoesVO->slug = $this->getObjectElementByProperty($this->json_parsed->filter_params, "slug");
            $publicacoesVO->siglaidioma = $this->getObjectElementByProperty($this->json_parsed->filter_params, "idioma");

            $publicacoesVO->sql_statement = $this->getObjectElementByProperty($this->json_parsed->filter_params, "sqlstatement");

            /**
             * Filtra publicacoes do(s) modulo(s)
             */
            $publicacoesVO->modulos = $this->getObjectElementByProperty($this->json_parsed->filter_params, "modulos");

            /**
             * Filtra publicacoes da(s) tags(s)
             */
            $publicacoesVO->tags = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tags");

            /**
             * Filtra publicacoes pela latitude e longitude
             */
            $publicacoesVO->latlong = $this->getObjectElementByProperty($this->json_parsed->filter_params, "latlong");

            /**
             * Check Data Publicações
             */

            if ($this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "datapublicacao"))) {
                $publicacoesVO->datapublicacao = $this->getCurrentDate();
            }

            /**
             * Check Data Retirada
             */

            if ($this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataretirada"))) {
                $publicacoesVO->dataretirada = $this->getCurrentDate();
            }

            /**
             * Check Hora Retirada
             */

            if ($this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "horaretirada"))) {
                $publicacoesVO->horaretirada = $this->getCurrentTime();
            }

            /**
             * Seek codpagina by page name
             */

            $pagename = $this->getObjectElementByProperty($this->json_parsed->filter_params, "pagename");

            //if (!empty($pagename) && empty($publicacoesVO->codpagina)) {
            if (!empty($pagename)) {

                $publicacoesVO->codpagina = $this->queryManager->getRowByKey("paginas", "pagename", $pagename, false)->get('codpagina');

                if (is_null($publicacoesVO->codpagina)) {
                    throw new SequenceException("pagename {$pagename} não foi encontrado na tabela de páginas.");
                }

            }

            if ($this->getObjectElementByProperty($this->json_parsed->filter_params, "embaralhar")) {
                $embaralhar = $this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "embaralhar"), true, false);
            }

            if ($this->getObjectElementByProperty($this->json_parsed->filter_params, "justcount")) {
                $just_count = $this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "justcount"), true, false);
            }

            if ($this->getObjectElementByProperty($this->json_parsed->filter_params, "justimg")) {
                $publicacoesVO->justimg = $this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "justimg"));
            }

            if ($this->getObjectElementByProperty($this->json_parsed->filter_params, "justfile")) {
                $publicacoesVO->justfile = $this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "justfile"));
            }

            // if ($this -> getObjectElementByProperty($this -> json_parsed -> filter_params, "hasmodules")) {
            //     $has_modules = $this -> getSearchedOptions("yes-1-s-t-true-sim", $this -> getObjectElementByProperty($this -> json_parsed -> filter_params, "hasmodules"), true, false);
            // }

            /**
             * Aplica NOT IN em notificacoes especificas
             */

            if (isset($this->json_parsed->filter_params->notcodpublicacao) && getCounter($this->json_parsed->filter_params->notcodpublicacao) > 0) {
                $publicacoesVO->sqlcondition[] = $this->queryManager->getInWithField($this->json_parsed->filter_params->notcodpublicacao, "codpublicacao", "NOT IN");
            }

            if (isset($this->json_parsed->filter_params->incodpagina) && getCounter($this->json_parsed->filter_params->incodpagina) > 0) {
                $publicacoesVO->sqlcondition[] = $this->queryManager->getInWithField($this->json_parsed->filter_params->incodpagina, "codpagina", "IN");
            }

            if (isset($this->json_parsed->filter_params->ordem)) {
                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $publicacoesVO->ordem[$key] = strip_tags($value);
                }
            }

            if (isset($this->json_parsed->filter_params->extract)) {
                foreach ($this->json_parsed->filter_params->extract as $key => $value) {
                    $publicacoesVO->extract[$key] = strip_tags($value);
                }
            }

            // Transação para os inserts do analyzer
            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            /*******************************************
             *
             * ANALIZER
             *
             * ****************************************/

            //$this->defaultAnalizer($this->json_parsed);

            // carrega todas as publicaoces para levantar a quantidade
            $publicacoes_count = new Publicacoes();
            $publicacoes_count->getCountRegistersToApi($publicacoesVO);

            /* se for solicitado apenas contagem, entao nao tem necessidade de rodar
             * todo os processos abaixo, somente trazer a contagem */
            if ($just_count) {

                $this->data = $this->paginations($publicacoes_count->result);

            } else {

                // carrega quantidade de registros sem limites,
                // será usado para tratar paginacao
                //$countWithOutLimit = $publicacoes_count -> countResults;

                // havendo filtro, busca uma proxima vez com o fitro
                $currentpage = $publicacoesVO->offset = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "offset");
                $publicacoesVO->limite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");

                // checagem configuracoes da pagina
                if (!empty($publicacoesVO->codpagina) && $publicacoesVO->limite === 0) {

                    $paginasVO = new PaginasVO();
                    $paginasVO->codpagina = $publicacoesVO->codpagina;

                    $paginas = new Paginas();
                    $paginas->getPaginaByCod($paginasVO);

                    $publicacoesVO->limite = $paginas->getItemNew('registrosporpagina');

                }

                //***** INÍCIO DO EMBARALHO DAS PÁGINAS (INDICES)
                if ($embaralhar) {
                    /* Tendo sido determinado uma quantidade de registro por pagina,
                     * entao e importante embaralhar as paginas
                     * Apos embaralhar as pagina havera o embaralhamento dos registro
                     * desta pagina, procedendo de forma justa com
                     * todos os registros do banco.
                     */

                    $numpages = ceil($publicacoes_count->countResults / ($publicacoesVO->limite < 1 ? 1 : $publicacoesVO->limite));

                    if ($numpages > 1) {
                        $arr_suffle = array();

                        for ($i = 0; $i < $numpages; $i++) {
                            array_push($arr_suffle, $i + 1);
                        }

                        shuffle($arr_suffle);

                        $publicacoesVO->offset = $arr_suffle[0];
                    }
                }

                $publicacoesVO->offset = $publicacoesVO->offset > 0 ? ($publicacoesVO->offset - 1) * $publicacoesVO->limite : 0;

                $publicacoes = new Publicacoes();

                // havendo latitude e longitude
                if (!empty($publicacoesVO->latlong)) {
                    // busca pela localização mais próxima
                    $publicacoes->getNearestList($publicacoesVO);
                } else {
                    $publicacoes->getPublishesToApi($publicacoesVO);
                }

                //***** INÍCIO DO EMBARALHO DOS REGISTRO DE DETERMINADO INDICE
                if ($embaralhar) {

                    /* Entao apos embaralhar os indices de paginacao, agora vamos embaralhar
                     * os resultados do indice
                     */
                    shuffle($publicacoes->result);
                }

                /**
                 * INSERIR IMAGENS E ARQUIVOS DENTRO DE CADA ROW DE PUBLICACAO (objetos relacionados)
                 */
                for ($i = 0; $i < getCounter($publicacoes->result); $i++) {

                    // Joga codpublicacao na VO
                    $publicacoesVO->codpublicacao = (int) $publicacoes->getItem($i, "codpublicacao");

                    /**
                     * LISTA DE IMAGENS PUBLICACAO
                     */

                    $imglimite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "imglimite");

                    //$publicacoes -> result[$i] -> countimgs = $imglimite;

                    $publicacoes->result[$i]->countimgs = 0;

                    if ($imglimite > 0) {

                        $fotosCadastrosVO = new FotosCadastrosVO();
                        $fotosCadastrosVO->codpublicacao = (int) $publicacoes->getItem($i, "codpublicacao");
                        $fotosCadastrosVO->limite = $imglimite;
                        $fotosCadastrosVO->offset = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "imgoffset");

                        // trata valor propriedade de foto capa
                        $fotosCadastrosVO->fotocapa = $this->getSearchedOptions("yes-1-S-t-true", $this->getObjectElementByProperty($this->json_parsed->filter_params, "fotocapa"), 1);

                        $fotosCadastros = new FotosCadastros();
                        $fotosCadastros->listToServices($fotosCadastrosVO);

                        $publicacoes->result[$i]->countimgs = $fotosCadastros->countResults;

                        for ($i2 = 0; $i2 < getCounter($fotosCadastros->result); $i2++) {

                            if (!empty($fotosCadastros->result[$i2]->fotogd)) {

                                $arr = explode(".", $fotosCadastros->result[$i2]->fotogd);
                                $fotosCadastros->result[$i2]->extension = $arr[getCounter($arr) - 1];

                            }
                            //$publicacoes -> result[$i] -> imgs[] = $fotosCadastros -> result[$i2];
                        }

                        $publicacoes->result[$i]->imgs = $fotosCadastros->result;
                    }

                    /**
                     * LISTA DE ARQUIVOS DA PUBLICACAO
                     */

                    $filelimite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "filelimite");

                    //$publicacoes -> result[$i] -> countfiles = $filelimite;

                    $publicacoes->result[$i]->countfiles = 0;

                    if ($filelimite > 0) {

                        $filesVO = new FilesVO();
                        $filesVO->codpublicacao = (int) $publicacoes->getItem($i, "codpublicacao");
                        $filesVO->limite = $filelimite;

                        $files = new Files();
                        $files->listToServices($filesVO);

                        $publicacoes->result[$i]->countfiles = $files->countResults;

                        $publicacoes->result[$i]->files = $files->result;
                    }

                    /**
                     * TAGS RELACIONADAS
                     */
                    $publicacoes->result[$i]->counttags = 0;

                    if (!empty($publicacoesVO->codpublicacao)) {

                        $relacoesTagsVO = new RelacoesTagsVO();
                        $relacoesTagsVO->codpublicacao = $publicacoesVO->codpublicacao;

                        $relacoesTags = new RelacoesTags();
                        $relacoesTags->listToApi($relacoesTagsVO);

                        $publicacoes->result[$i]->counttags = $relacoesTags->countResults;
                        $publicacoes->result[$i]->tags = $relacoesTags->result;

                    }

                    /**
                     * LISTA DE MODULOS DA PUBLICACAO
                     */

                    $module_limit = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "modulelimite");

                    $publicacoes->result[$i]->countmodules = 0;

                    if (($module_limit > 0) || (!empty($publicacoesVO->modulos))) {

                        $modulosPublicacoesVO = new ModulosPublicacoesVO();
                        $modulosPublicacoesVO->codpublicacao = (int) $publicacoes->getItem($i, "codpublicacao");
                        $modulosPublicacoesVO->limite = $module_limit;

                        $modulosPublicacoes = new ModulosPublicacoes();
                        $modulosPublicacoes->getModulesToApi($modulosPublicacoesVO);

                        $publicacoes->result[$i]->countmodules = $modulosPublicacoes->countResults;
                        $publicacoes->result[$i]->modulos = $modulosPublicacoes->result;
                    }

                    // incrementa recursos
                    $publicacoes->result[$i]->countwithoutlimit = $publicacoes_count->countResults;
                    $publicacoes->result[$i]->limit = $publicacoesVO->limite;
                    $publicacoes->result[$i]->offset = $publicacoesVO->offset;

                }

                $this->data = $this->paginations($publicacoes->result, $currentpage, $publicacoes_count->countResults, $publicacoesVO->limite, $publicacoesVO->offset);
            }

            $this->data = $this->getDataResponseClient($this->data);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    /* retorna view com lista de imagens para uma determinada area do sistema */
    public function imageList(Request $request, Response $response, $args)
    {
        //publicacoes-images-list

        $publicacoesVO = new PublicacoesVO();
        $publicacoesVO->codpublicacao = $this->getVal($args,'id');

        /**
         * LISTA DE IMAGENS PUBLICACAO
         */
        $fotosCadastrosVO = new FotosCadastrosVO();
        $fotosCadastrosVO->codpublicacao = (int) $publicacoesVO->codpublicacao;
        $fotosCadastrosVO->ordem = array("fotocapa" => "ASC", "codfotocadastro" => "DESC");

        $fotosCadastros = new FotosCadastros();
        $fotosCadastros->listToServices($fotosCadastrosVO);

        return view("publicacoes-images-list", array('result' => $fotosCadastros->result));

    }

    /* to API */
    public function listaPeriods(Request $request, Response $response)
    {

        try {
            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            $publicacoesVO = new PublicacoesVO();

            $publicacoesVO->codpublicacao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpublicacao");
            $publicacoesVO->codpagina = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpagina");
            $publicacoesVO->titulo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "titulo");
            $publicacoesVO->texto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "texto");
            $publicacoesVO->codcategoriapublicacao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcategoriapublicacao");
            $publicacoesVO->codcadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcadastro");
            $publicacoesVO->inativar = $this->getObjectElementByProperty($this->json_parsed->filter_params, "inativar");
            $publicacoesVO->offset = $this->getObjectElementByProperty($this->json_parsed->filter_params, "offset");
            $publicacoesVO->limite = $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");

            /**
             * Check Data Publicações
             */

            if ($this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "datapublicacao"))) {
                $publicacoesVO->datapublicacao = $this->getCurrentDate();
            }

            /**
             * Check Data Retirada
             */

            if ($this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataretirada"))) {
                $publicacoesVO->dataretirada = $this->getCurrentDate();
            }

            /**
             * Check Hora Retirada
             */

            if ($this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "horaretirada"))) {
                $publicacoesVO->horaretirada = $this->getCurrentTime();
            }

            if (isset($this->json_parsed->filter_params->ordem)) {
                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $publicacoesVO->ordem[$key] = strip_tags($value);
                }
            }

            if (isset($this->json_parsed->filter_params->extract)) {
                foreach ($this->json_parsed->filter_params->extract as $key => $value) {
                    $publicacoesVO->extract[$key] = strip_tags($value);
                }
            }

            if (isset($this->json_parsed->filter_params->conditions)) {
                foreach ($this->json_parsed->filter_params->conditions as $key => $value) {
                    $publicacoesVO->sqlcondition[] = strip_tags($value);
                }
            }

            $publicacoes = new Publicacoes();
            $publicacoes->getPublicByGroupDate($publicacoesVO);

            $this->data = $this->paginations($publicacoes->result);

            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    /**
     * Agrupa publicações por dia mes e ano
     * */
    public function listaEntirePeriods(Request $request, Response $response)
    {

        try {
            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            $publicacoesVO = new PublicacoesVO();

            $publicacoesVO->codpublicacao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpublicacao");
            $publicacoesVO->codpagina = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpagina");
            $publicacoesVO->titulo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "titulo");
            $publicacoesVO->texto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "texto");
            $publicacoesVO->codcategoriapublicacao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcategoriapublicacao");
            $publicacoesVO->codcadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcadastro");
            $publicacoesVO->inativar = $this->getObjectElementByProperty($this->json_parsed->filter_params, "inativar");
            $publicacoesVO->offset = $this->getObjectElementByProperty($this->json_parsed->filter_params, "offset");
            $publicacoesVO->limite = $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");

            /**
             * Check Data Publicações
             */

            if ($this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "datapublicacao"))) {
                $publicacoesVO->datapublicacao = $this->getCurrentDate();
            }

            /**
             * Check Data Retirada
             */

            if ($this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataretirada"))) {
                $publicacoesVO->dataretirada = $this->getCurrentDate();
            }

            /**
             * Check Hora Retirada
             */

            if ($this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "horaretirada"))) {
                $publicacoesVO->horaretirada = $this->getCurrentTime();
            }

            if (isset($this->json_parsed->filter_params->ordem)) {
                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $publicacoesVO->ordem[$key] = strip_tags($value);
                }
            }

            if (isset($this->json_parsed->filter_params->extract)) {
                foreach ($this->json_parsed->filter_params->extract as $key => $value) {
                    $publicacoesVO->extract[$key] = strip_tags($value);
                }
            }

            if (isset($this->json_parsed->filter_params->conditions)) {
                foreach ($this->json_parsed->filter_params->conditions as $key => $value) {
                    $publicacoesVO->sqlcondition[] = strip_tags($value);
                }
            }

            $publicacoes = new Publicacoes();
            $publicacoes->getPublicByGroupDateEntire($publicacoesVO);

            $this->data = $this->paginations($publicacoes->result);

            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    /* to API */
    public function listPublishesCategories(Request $request, Response $response)
    {

        try {
            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            $publicacoesVO = new PublicacoesVO();

            $publicacoesVO->codpublicacao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpublicacao");
            $publicacoesVO->codpagina = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpagina");
            $publicacoesVO->titulo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "titulo");
            $publicacoesVO->texto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "texto");
            $publicacoesVO->codcategoriapublicacao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcategoriapublicacao");
            $publicacoesVO->codcadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcadastro");
            $publicacoesVO->datapublicacao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datapublicacao");
            $publicacoesVO->dataretirada = $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataretirada");
            $publicacoesVO->horaretirada = $this->getObjectElementByProperty($this->json_parsed->filter_params, "horaretirada");
            $publicacoesVO->inativar = $this->getObjectElementByProperty($this->json_parsed->filter_params, "inativar");
            $publicacoesVO->offset = $this->getObjectElementByProperty($this->json_parsed->filter_params, "offset");
            $publicacoesVO->limite = $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");

            /**
             * Check Data Publicações
             */

            if ($this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "datapublicacao"))) {
                $publicacoesVO->datapublicacao = $this->getCurrentDate();
            }

            /**
             * Check Data Retirada
             */

            if ($this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataretirada"))) {
                $publicacoesVO->dataretirada = $this->getCurrentDate();
            }

            /**
             * Check Hora Retirada
             */

            if ($this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "horaretirada"))) {
                $publicacoesVO->horaretirada = $this->getCurrentTime();
            }

            if (isset($this->json_parsed->filter_params->ordem)) {
                foreach ($this->json_parsed->filter_params->ordem as $key => $value) {
                    $publicacoesVO->ordem[$key] = strip_tags($value);
                }
            }

            if (isset($this->json_parsed->filter_params->extract)) {
                foreach ($this->json_parsed->filter_params->extract as $key => $value) {
                    $publicacoesVO->extract[$key] = strip_tags($value);
                }
            }

            if (isset($this->json_parsed->filter_params->conditions)) {
                foreach ($this->json_parsed->filter_params->conditions as $key => $value) {
                    $publicacoesVO->sqlcondition[] = strip_tags($value);
                }
            }

            $publicacoes = new Publicacoes();
            $publicacoes->getCategoriesFromPubs($publicacoesVO);

            $this->data = $this->getDataResponseClient($this->paginations($publicacoes->result));

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new Publicacoes();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new PublicacoesVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "codpublicacao", "datapublicacao", "codpagina", "siglaidioma", "titulo"];

        $vo = new PublicacoesVO();
        $vo->addOrder('datapublicacao', 'DESC');
        $vo->addOrder('id', 'DESC');

        $model->listarDadosAMF($this->setVO($request, $vo, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {

        $vo = new PublicacoesVO();
        $vo->codpublicacao = $this->getVal($args, 'id');

        $model = new Publicacoes();
        $model->listarDadosAMF($vo);

        $publicacao = $model->result[0];

        // Imagens
        $fotosCadastrosVO = new FotosCadastrosVO();
        $fotosCadastrosVO->codpublicacao = $vo->codpublicacao;
        $fotosCadastros = new FotosCadastros();
        $fotosCadastros->listToServices($fotosCadastrosVO);
        $publicacao->imgs = $fotosCadastros->result;

        // Arquivos
        $filesVO = new FilesVO();
        $filesVO->codpublicacao = $vo->codpublicacao;
        $files = new Files();
        $files->listToServices($filesVO);
        $publicacao->files = $files->result;

        return $response->withJson($publicacao, 200);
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
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {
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

                $vo = new PublicacoesVO();
                $vo->codpublicacao = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Publicacoes();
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

                $vo = new PublicacoesVO();
                $vo->codpublicacao = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Publicacoes();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function getListaIdiomas(Request $request, Response $response, $args = null)
    {
        $model = new Idiomas();
        $model->listarDadosAMF($this->setVO($request, new IdiomasVO, ["id", "sigla", "descricao"], 10));
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getItemIdioma(Request $request, Response $response, $args = null)
    {
        $idiomasVO = new IdiomasVO();
        $idiomasVO->sigla = $this->getVal($args, 'sigla');

        $model = new Idiomas();
        $model->listarDadosAMF($idiomasVO);

        return $response->withJson($model->result[0], 200);
    }

    public function insertImage(Request $request, Response $response, $args = null)
    {
        try {
            $body = $request->getParsedBody();

            $publicacoesVO = new PublicacoesVO();
            $publicacoesVO->codpublicacao = $this->getVal($args, 'id');

            $model = new Publicacoes();
            $model->listarDadosAMF($publicacoesVO);

            $paginasVO = new PaginasVO();
            $paginasVO->codpagina = $this->getVal($body, 'codpagina');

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

            if (empty($paginasVO->tipodimensaopq)) {
                throw new SequenceException("Não foi definido o tipo de dimenssão para imagens pequenas em páginas.");
            }

            if (empty($paginasVO->tipodimensaogd)) {
                throw new SequenceException("Não foi definido o tipo de dimenssão para imagens grandes em páginas.");
            }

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
                $obFotoCadastrosVO->codpublicacao = $this->getVal($args, 'id');

                $obFotosCadastros = new FotosCadastros();
                $obImag = new Imagens('imagesInput', null, $paginasVO->qualidadeimg);

                if ($paginasVO->tipodimensaopq == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->codpublicacao, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaopq == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoCadastrosVO->codpublicacao, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->codpublicacao, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaopq == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoCadastrosVO->codpublicacao, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                if ($paginasVO->tipodimensaogd == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->codpublicacao, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaogd == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoCadastrosVO->codpublicacao, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->codpublicacao, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaogd == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoCadastrosVO->codpublicacao, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                $obFotoCadastrosVO->nome = $obImag->getName();
                $obFotoCadastrosVO->title = $obImag->getTitle();
                $obFotosCadastros->cadastraImgSites($obFotoCadastrosVO);
            }

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (Exception $e) {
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

    public function definirCapaImage(Request $request, Response $response, $args = null)
    {
        try {

            $fotosCadastroVO = new FotosCadastrosVO();
            $fotosCadastroVO->codpublicacao = $this->getVal($args, 'id');
            $fotosCadastroVO->codfotocadastro = $this->getVal($args, 'codfotocadastro');

            $model = new FotosCadastros();
            $model->definirImagemCapa($fotosCadastroVO);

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
                $vo->codpublicacao = $this->getVal($args, 'id');

                $obImag = new Imagens('filesInput');
                $obImag->carregaFiles('_fl_' . $vo->codpublicacao, DIRFILES, ConexaoPadrao::getSchema());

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

    private function removeItem($id)
    {

        $vo = new PublicacoesVO();
        $vo->codpublicacao = $id;

        $model = new Publicacoes();
        $model->excluir($vo);
    }

    // Tags
    public function getListTags(Request $request, Response $response, $args = null)
    {

        $pages = 1;

        $vo = new RelacoesTagsVO();
        $vo->codpublicacao = $this->getVal($args, 'codpublicacao');

        $model = new RelacoesTags();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOneTags(Request $request, Response $response, $args = null)
    {
        $vo = new RelacoesTagsVO();
        $vo->codpublicacao = $this->getVal($args, 'codpublicacao');
        $vo->codrelacaotag = $this->getVal($args, 'codrelacaotag');

        $model = new RelacoesTags();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveTags(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new RelacoesTags();
            $vo = $this->prepareVO($body, new RelacoesTagsVO);

            if (is_null($vo->codrelacaotag)) {
                $id = $model->insertDados($vo);
            } else {
                $id = $model->updateDados($vo);
            }

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codpublicacao' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeTags(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new RelacoesTagsVO();
            $vo->codrelacaotag = $this->getVal($args, 'codrelacaotag');

            $model = new RelacoesTags();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiTags(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new RelacoesTagsVO();
                $vo->codrelacaotag = $this->getVal($item, 'codrelacaotag');

                $model = new RelacoesTags();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // Módulos
    public function getListModulos(Request $request, Response $response, $args = null)
    {

        $pages = 1;

        $vo = new ModulosPublicacoesVO();
        $vo->codpublicacao = $this->getVal($args, 'codpublicacao');

        $model = new ModulosPublicacoes();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOneModulos(Request $request, Response $response, $args = null)
    {
        $vo = new ModulosPublicacoesVO();
        $vo->codpublicacao = $this->getVal($args, 'codpublicacao');
        $vo->codmodulopublicacao = $this->getVal($args, 'codmodulopublicacao');

        $model = new ModulosPublicacoes();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveModulos(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new ModulosPublicacoes();
            $id = $model->insertNew($this->prepareVO($body, new ModulosPublicacoesVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codpublicacao' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeModulos(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new ModulosPublicacoesVO();
            $vo->codmodulopublicacao = $this->getVal($args, 'codmodulopublicacao');

            $model = new ModulosPublicacoes();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiModulos(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new ModulosPublicacoesVO();
                $vo->codmodulopublicacao = $this->getVal($item, 'codmodulopublicacao');

                $model = new ModulosPublicacoes();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function convertToNewsletters(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $vo = new ConversorPublicacoesVO();
            $vo->tipoconversao = 1;
            $vo->codpagina = $this->getVal($body, 'codpagina');
            $pubs = $this->getVal($body, 'publications');

            $arrPubs = [];

            foreach ($pubs as $pub) {
                $obj = new \stdClass();
                $obj->codpublicacao = $pub["codpublicacao"];
                $obj->titulo = $pub["titulo"];
                $obj->subtitulo = $pub["subtitulo"];
                $obj->texto = $pub["texto"];
                $obj->titulolink = $pub["titulolink"];
                $obj->link = $pub["link"];

                array_push($arrPubs, $obj);
            }

            $vo->publications = $arrPubs;

            $model = new ConversorPublicacoes();
            $model->convert($vo);

            $data = array('success' => true, 'msg' => "Registros convertidos com sucesso.");
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function convertToNotifications(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $vo = new ConversorPublicacoesVO();
            $vo->tipoconversao = 2;
            $vo->codpagina = $this->getVal($body, 'codpagina');
            $pubs = $this->getVal($body, 'publications');

            $arrPubs = [];

            foreach ($pubs as $pub) {
                $obj = new \stdClass();
                $obj->codpublicacao = $pub["codpublicacao"];
                $obj->titulo = $pub["titulo"];
                $obj->subtitulo = $pub["subtitulo"];
                $obj->texto = $pub["texto"];
                $obj->titulolink = $pub["titulolink"];
                $obj->link = $pub["link"];

                array_push($arrPubs, $obj);
            }

            $vo->publications = $arrPubs;

            $model = new ConversorPublicacoes();
            $model->convert($vo);

            $data = array('success' => true, 'msg' => "Registros convertidos com sucesso.");
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    function clone (Request $request, Response $response) {
        $body = $request->getParsedBody();

        try {
            $vo = new RecursosPublicacoesVO();
            $vo->tipo = 1;
            $vo->codpublicacao = $this->getVal($body, 'codpublicacao');
            $vo->quantidade = $this->getVal($body, 'quantidade');

            $model = new RecursosPublicacoes();
            $model->inserirDadosAMF($vo);

            $data = array('success' => true, 'msg' => "Registro clonado com sucesso.");
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function getAllToApi(Request $request, Response $response, $args = null)
    {
        try {

            $currentPage = $this->getCurrentPageToApi($request->getParam("page"));
            $this->total_rows = $this->getLimitPaginationToApi($request->getParam("limit"));

            $model = new Publicacoes();
            $total = $model->countDataToApi($this->setVOForCountToApi($request, new PublicacoesVO))[0]->count;
            $pages = ceil($total / $this->total_rows);

            $vo = $this->setVOToApi($request, new PublicacoesVO, $currentPage);

            $model->listarDadosToApi($vo);

            foreach ($model->result as $i => $item) {
                if ($request->getParam("imglimite")) {
                    $fotosCadastrosVO = new FotosCadastrosVO();
                    $fotosCadastrosVO->codpublicacao = $item->codpublicacao;
                    $fotosCadastrosVO->limite = $request->getParam("imglimite");

                    $fotosCadastros = new FotosCadastros();
                    $fotosCadastros->listToServices($fotosCadastrosVO);

                    $model->result[$i]->imgs = $fotosCadastros->result;
                }

                if ($request->getParam("filelimite")) {
                    $filesVO = new FilesVO();
                    $filesVO->codpublicacao = $item->codpublicacao;
                    $filesVO->limite = $request->getParam("filelimite");

                    $files = new Files();
                    $files->listToServices($filesVO);

                    $model->result[$i]->files = $files->result;
                }
            }

            return $response->withJson($this->paginationsApi($this->prepareSuccessResponseToApi($model->result), $currentPage, $total, $vo->limite, $vo->offset), 200);

        } catch (SequenceException $e) {
            return $response->withJson($this->prepareErrorResponseToApi($e->getMessage()), 500);
        }
    }

    public function orderImages(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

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

}
