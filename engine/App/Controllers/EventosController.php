<?php

use Slim\Http\Request;
use Slim\Http\Response;

class EventosController extends Controller
{

    public function browser($request, $response, $args = null)
    {

        /**
         * Listagem de dados
         */
        $modelVO = new EventosVO();

        $model = new Eventos();
        $model->listarDadosAMF($modelVO);

        //dd($publicacoes -> result);

        return view("eventos", array("result" => $model->result, "meta" => $this->getMeta()));

    }

    /* descadastra o email da lista de mailing*/
    public function form($request, $response, $args = null)
    {

        /**
         * Listagem de publicacoes
         */
        $modelVO = new EventosVO();
        $modelVO->codevento = empty($this->getVal($args, 'id')) ? -1 : $this->getVal($args, 'id');

        $model = new Eventos();
        $model->listToServices($modelVO);

        $modelLojas = new Lojas();
        $modelLojas->listarDadosAMF(new LojasVO());

        $modelPaginas = new Paginas();
        $modelPaginas->listarDadosAMF(new PaginasVO());

        $modelTabelasGenericas = new TabelasGenericas();
        $modelTabelasGenericas->listarDadosAMF(new TabelasGenericasVO());

        $modelCamposTabelasGenericas = new CamposTabelasGenericas();
        $modelCamposTabelasGenericas->listToServices((new CamposTabelasGenericasVO())->setProp("codtabelagenerica", 1));

        return view("eventos-form", array("result" => $model->result, 'result_paginas' => $modelPaginas->result, 'result_tabelasgenericas' => $modelTabelasGenericas->result, 'result_campostabelasgenericas' => $modelCamposTabelasGenericas->result, 'result_lojas' => $modelLojas->result, "meta" => $this->getMeta()));

    }

    /**
     * Recepciona dados do formulário para insert ou update para cliente INTERNO
     * */
    public function save($request, $response)
    {

        $body = $request->getParsedBody();

        /**
         * Atribuindo valores ao aobjeto VO
         */
        try {

            $model = new Eventos();

            $id = $model->insertNew($this->prepareVO($body, new EventosVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'id' => $id);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);

        }

        return $response->withJson($data, 200);

    }

    /**
     * Recepciona dados do formulário para delete
     */
    public function delete($request, $response)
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
    public function lista($request, $response)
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

            $publicacoesVO->codpublicacao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpublicacao");
            $publicacoesVO->codpagina = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpagina");
            $publicacoesVO->titulo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "titulo");
            $publicacoesVO->texto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "texto");
            $publicacoesVO->codcategoriapublicacao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcategoriapublicacao");
            $publicacoesVO->datapublicacao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datapublicacao");
            $publicacoesVO->dataretirada = $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataretirada");
            $publicacoesVO->horaretirada = $this->getObjectElementByProperty($this->json_parsed->filter_params, "horaretirada");
            $publicacoesVO->inativar = $this->getObjectElementByProperty($this->json_parsed->filter_params, "inativar");
            $publicacoesVO->periodo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "periodo");

            if ($this->getObjectElementByProperty($this->json_parsed->filter_params, "embaralhar")) {
                $embaralhar = $this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "embaralhar"), true, false);
            }

            if ($this->getObjectElementByProperty($this->json_parsed->filter_params, "justcount")) {
                $just_count = $this->getSearchedOptions("yes-1-s-t-true-sim", $this->getObjectElementByProperty($this->json_parsed->filter_params, "justcount"), true, false);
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

            /*******************************************
             *
             * ANALIZER
             *
             * ****************************************/
            $this->defaultAnalizer($this->json_parsed);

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

                //***** AQUI EMBARALHA OS RESULTADOS DO ARRAY DE RETORNO DA CONSULTA.
                if ($embaralhar) {
                    /* Tendo sido determinado uma quantidade de registro por pagina,
                     * entao e importante embaralhar as paginas
                     * Apos embaralhar as pagina havera o embaralhamento dos registro
                     * desta pagina, procedendo de forma justa com
                     * todos os registros do banco.
                     */$arr_suffle = array();
                    $numpages = ceil($publicacoes_count->countResults / ($publicacoesVO->limite < 1 ? 1 : $publicacoesVO->limite));
                    for ($i = 0; $i < $numpages; $i++) {
                        array_push($arr_suffle, $i + 1);
                    }shuffle($arr_suffle);
                    $publicacoesVO->offset = $arr_suffle[0];
                }

                $publicacoesVO->offset = $publicacoesVO->offset > 0 ? ($publicacoesVO->offset - 1) * $publicacoesVO->limite : 0;

                $publicacoes = new Publicacoes();
                $publicacoes->getPublishesToApi($publicacoesVO);

                if ($embaralhar) {
                    /* Entao apos embaralhar os indices de paginacao, agora vamos embaralhar
                     * os resultados do indice
                     */
                    shuffle($publicacoes->result);
                }

                //***** INSERIR IMAGENS E ARQUIVOS DENTRO DE CADA ROW DE PUBLICACAO (objetos relacionados)
                for ($i = 0; $i < getCounter($publicacoes->result); $i++) {

                    /**
                     * LISTA DE IMAGENS PUBLICACAO
                     */
                    $fotosCadastrosVO = new FotosCadastrosVO();
                    $fotosCadastrosVO->codpublicacao = (int) $publicacoes->getItem($i, "codpublicacao");
                    $fotosCadastrosVO->limite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "imglimite");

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
                        $publicacoes->result[$i]->imgs[] = $fotosCadastros->result[$i2];
                    }

                    /**
                     * LISTA DE ARQUIVOS DA PUBLICACAO
                     */
                    $filesVO = new FilesVO();
                    $filesVO->codpublicacao = (int) $publicacoes->getItem($i, "codpublicacao");
                    $filesVO->limite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "filelimite");

                    $files = new Files();
                    $files->listToServices($filesVO);

                    $publicacoes->result[$i]->countfiles = $files->countResults;

                    for ($i3 = 0; $i3 < getCounter($files->result); $i3++) {
                        $publicacoes->result[$i]->files[] = $files->result[$i3];
                    }

                    /**
                     * LISTA DE MODULOS DA PUBLICACAO
                     */
                    $modulosPublicacoesVO = new ModulosPublicacoesVO();
                    $modulosPublicacoesVO->codpublicacao = (int) $publicacoes->getItem($i, "codpublicacao");
                    $modulosPublicacoesVO->limite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "modulelimite");

                    $modulosPublicacoes = new ModulosPublicacoes();
                    $modulosPublicacoes->getModulesToApi($modulosPublicacoesVO);

                    $publicacoes->result[$i]->countmodules = $modulosPublicacoes->countResults;

                    for ($i4 = 0; $i4 < getCounter($modulosPublicacoes->result); $i4++) {
                        $publicacoes->result[$i]->modulos[] = $modulosPublicacoes->result[$i4];
                    }

                    // incrementa recursos
                    $publicacoes->result[$i]->countwithoutlimit = $publicacoes_count->countResults;
                    $publicacoes->result[$i]->limit = $publicacoesVO->limite;
                    $publicacoes->result[$i]->offset = $publicacoesVO->offset;

                }

                $this->data = $this->paginations($publicacoes->result, $currentpage, $publicacoes_count->countResults, $publicacoesVO->limite, $publicacoesVO->offset);
            }

            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    public function tabelabrowser($request, $response, $args = null)
    {

        /**
         * Listagem de dados
         */
        $modelVO = new TabelasGenericasVO();
        $modelVO->codtabelagenerica = $this->getVal($args, 'id');

        $model = new TabelasGenericas();
        $model->listarDadosAMF($modelVO);

        $tabelasGenericasVO = new TabelasGenericasVO();
        $tabelasGenericasVO->nome = $model->get('nome');

        // lista os campos da tabela de dados

        $camposTabelaGenericasVO = new CamposTabelaGenericasVO();
        $camposTabelaGenericasVO->codtabelagenerica = $model->get("codtabelagenerica");

        $camposTabelasGenericas = new CamposTabelasGenericas();
        $camposTabelasGenericas->listToServices($camposTabelaGenericasVO);

        //dd($camposTabelasGenericas -> result);

        // Lista dados da tabela generica especifica
        $modelData = new TabelasGenericas();
        $modelData->getData($tabelasGenericasVO);

        return view("tabelasgenericas-tabela", array("result_tabela" => $model->result, "result_campos" => $camposTabelasGenericas->result, "result" => $modelData->result, "meta" => $this->getMeta()));

    }

    public function tabelaform($request, $response, $args)
    {

        /**
         * Listagem de publicacoes
         */

        $modelVO = new TabelasGenericasVO();
        $modelVO->codtabelagenerica = $this->getVal($args, 'tab_id');

        $id = $this->getVal($args, 'id');

        $model = new TabelasGenericas();
        $model->listarDadosAMF($modelVO);

        /**
         * Validaçao do campos chave de pesquisa
         */
        // check dos campos da tabela generica
        $camposTabelaGenericasVO = new CamposTabelaGenericasVO();
        $camposTabelaGenericasVO->codtabelagenerica = $modelVO->codtabelagenerica;
        $camposTabelaGenericasVO->addOrder("ordem");

        $camposTabelasGenericas = new CamposTabelasGenericas();
        $camposTabelasGenericas->listToServices($camposTabelaGenericasVO);

        $tabelasGenericasVO = new TabelasGenericasVO();
        $tabelasGenericasVO->codtabelagenerica = $modelVO->codtabelagenerica;

        // // verifica se ja possui cadastro
        $modelTabelasGenericas = new TabelasGenericas();
        $modelTabelasGenericas->getData($tabelasGenericasVO, $id);

        $arr_values = array();

        // Entra no laco para concentra os valores do ultimo evento deste participante e aproveitar os dados
        for ($i = 0; $i < getCounter($camposTabelasGenericas->result); $i++) {

            $field = $camposTabelasGenericas->getItemNew('nome', $i);

            $arr_values[$field] = $modelTabelasGenericas->getItemNew($field);

        };

        return view("tabelasgenericas-tabela-form", array("result_tabela" => $model->result, "result" => $modelTabelasGenericas->result, "result_campos" => $camposTabelasGenericas->result, 'arr_values' => $arr_values, "meta" => $this->getMeta()));

    }

    /**
     * Recepciona dados do formulário para insert ou update para cliente INTERNO
     * */
    public function tabelasave($request, $response)
    {

        $body = $request->getParsedBody();

        /**
         * Insert or update
         */
        try {

            $tabelasGenericasVO = new TabelasGenericasVO();
            $tabelasGenericasVO->codtabelagenerica = $this->getVal($body, 'codtabelagenerica', true);

            $modal = new TabelasGenericas();
            $modal->insertData($tabelasGenericasVO, $body);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.");

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
        }

        return $response->withJson($data, 200);

    }

    /**
     * Recepciona dados do formulário para insert ou update para cliente INTERNO
     * */
    public function tabeladelete($request, $response, $args)
    {

        $body = $request->getParsedBody();

        /**
         * Insert or update
         */
        try {

            $tabelasGenericasVO = new TabelasGenericasVO();
            $tabelasGenericasVO->codtabelagenerica = $this->getVal($args, 'tab_id', true);

            $modal = new TabelasGenericas();
            $modal->deleteData($tabelasGenericasVO, $this->getVal($body, 'id', true));

            $data = array('success' => true, 'msg' => "Registro excluído com sucesso.");

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());

        }

        return $response->withJson($data, 200);

    }

    public function downloadExcel()
    {

        // Create new PHPExcel object
        $objPHPExcel = new PHPExcel();

        // Set document properties
        $objPHPExcel->getProperties()->setCreator("Maarten Balliauw")->setLastModifiedBy("Maarten Balliauw")->setTitle("Office 2007 XLSX Test Document")->setSubject("Office 2007 XLSX Test Document")->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.")->setKeywords("office 2007 openxml php")->setCategory("Test result file");
        // Add some data
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A1', 'Hello')->setCellValue('B2', 'world!')->setCellValue('C1', 'Hello')->setCellValue('D2', 'world!');
        // Miscellaneous glyphs, UTF-8
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A4', 'Miscellaneous glyphs')->setCellValue('A5', 'éàèùâêîôûëïüÿäöüç');
        // Rename worksheet
        $objPHPExcel->getActiveSheet()->setTitle('Simple');
        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $objPHPExcel->setActiveSheetIndex(0);
        // Redirect output to a client’s web browser (Excel5)
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="01simple.xls"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');
        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
        // always modified
        header('Cache-Control: cache, must-revalidate');
        // HTTP/1.1
        header('Pragma: public');
        // HTTP/1.0
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');
        exit;

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new Eventos();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->listarDadosAMF($this->createVO($request, $this->total_rows));
        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new EventosVO();
        $vo->codevento = $this->getVal($args, 'id');

        $model = new Eventos();
        $model->listarDadosAMF($vo);

        $model->result[0]->countimgs = 0;

        $fotosCadastrosVO = new FotosCadastrosVO();
        $fotosCadastrosVO->codevento = (int) $model->getItem(0, "codevento");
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

                $vo = new EventosVO();
                $vo->codevento = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Eventos();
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

                $vo = new EventosVO();
                $vo->codevento = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Eventos();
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
        $vo = new EventosVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "codevento", "titulo", "datainicio", "datatermino"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("titulo");
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codevento = $request->getParam("id");
        }

        if (!is_null($request->getParam("codevento"))) {
            $vo->codevento = $request->getParam("codevento");
        }

        if (!is_null($request->getParam("titulo"))) {
            $vo->titulo = $request->getParam("titulo");
        }

        if (!is_null($request->getParam("datainicio"))) {
            $vo->datainicio = $request->getParam("datainicio");
        }

        if (!is_null($request->getParam("datatermino"))) {
            $vo->datatermino = $request->getParam("datatermino");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }

        return $vo;
    }

    private function removeItem($id)
    {
        $vo = new EventosVO();
        $vo->codevento = $id;

        $modal = new Eventos();
        $modal->excluir($vo);
    }

    public function insertImage(Request $request, Response $response, $args = null)
    {
        try {

            $body = $request->getParsedBody();

            $eventosVO = new EventosVO();
            $eventosVO->codevento = $this->getVal($args, 'id');

            $model = new Eventos();
            $model->listarDadosAMF($eventosVO);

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
                $obFotoCadastrosVO->codevento = $this->getVal($args, 'id');

                $obFotosCadastros = new FotosCadastros();
                $obImag = new Imagens('imagesInput', null, $paginasVO->qualidadeimg);

                if ($paginasVO->tipodimensaopq == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->codevento, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaopq == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoCadastrosVO->codevento, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->codevento, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaopq == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoCadastrosVO->codevento, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                if ($paginasVO->tipodimensaogd == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->codevento, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaogd == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoCadastrosVO->codevento, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->codevento, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaogd == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoCadastrosVO->codevento, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                $obFotoCadastrosVO->nome = $obImag->getName();
                $obFotoCadastrosVO->title = $obImag->getTitle();
                // dd($obFotoCadastrosVO);
                $obFotosCadastros->cadastraImgEventos($obFotoCadastrosVO);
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
            $fotosCadastroVO->codevento = $this->getVal($args, 'id');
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

    // Fluxos Eventos
    public function getListFluxosEventos(Request $request, Response $response, $args = null)
    {
        $vo = new FluxosEventosVO();
        $vo->codevento = $this->getVal($args, 'id');

        $model = new FluxosEventos();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneFluxosEventos(Request $request, Response $response, $args = null)
    {
        $vo = new FluxosEventosVO();
        $vo->codevento = $this->getVal($args, 'id');
        $vo->codfluxoevento = $this->getVal($args, 'codfluxoevento');

        $model = new FluxosEventos();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveFluxosEventos(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new FluxosEventos();
            $vo = $model->insertNew($this->prepareVO($body, new FluxosEventosVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codevento' => $vo->id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeFluxosEventos(Request $request, Response $response, $args = null)
    {
        try {
            $vo = new FluxosEventosVO();
            $vo->codfluxoevento = $this->getVal($args, 'codfluxoevento');

            $model = new FluxosEventos();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiFluxosEventos(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new FluxosEventosVO();
                $vo->codfluxoevento = $this->getVal($item, 'codfluxoevento');

                $model = new FluxosEventos();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

}
