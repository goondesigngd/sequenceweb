<?php

use Slim\Http\Request;
use Slim\Http\Response;

class NewslettersController extends Controller
{

    public function viewTest(Request $request, Response $response, $args)
    {

        try {

            //$this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getVal($args, 'lg'), true);

            // CARREGA DOS DADOS DA NEWSLETTER
            //********************************************
            $emailsNewslettersVO = new EmailsNewslettersVO();
            $emailsNewslettersVO->codnewsletter = $this->getVal($args, 'id');
            $emailsNewslettersVO->limite = 1;

            $emailsNewsletters = new EmailsNewsletters();
            $emailsNewsletters->listToServices($emailsNewslettersVO);

            if (getCounter($emailsNewsletters->result) == 0) {
                throw new SequenceException("Informação não está disponível.");
            }

            $args['hash'] = $emailsNewsletters->get('hash');
            $args['codemailnewsletter'] = $emailsNewsletters->get('codemailnewsletter');

            return $this->view($request, $response, $args);

        } catch (SequenceException $e) {
            return $e->getMessage();
        }

    }

    /**
     * Lista de produtos para API
     */
    public function view(Request $request, Response $response, $args)
    {

        try {

            //$this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getVal($args, 'lg'), true);

            /**
             * Atribuindo valores ao aobjeto VO
             */

            // CARREGA DOS DADOS DA NEWSLETTER
            //********************************************
            $emailsNewslettersVO = new EmailsNewslettersVO();

            if (!empty($this->getVal($args, 'hash'))) {
                $emailsNewslettersVO->hash = $this->getVal($args, 'hash');
            } else {
                $emailsNewslettersVO->codemailnewsletter = $this->getVal($args, 'codemailnewsletter');
            }

            $emailsNewsletters = new EmailsNewsletters();
            $emailsNewsletters->listToServices($emailsNewslettersVO);

            if (getCounter($emailsNewsletters->result) == 0) {
                throw new SequenceException("Informação não está disponível");
            }

            $emailsNewslettersVO->codemail = (int) $emailsNewsletters->getItemNew("codemail");
            $emailsNewslettersVO->codnewsletter = (int) $emailsNewsletters->getItemNew("codnewsletter");

            /**
             * Marca data de interação no email para mapear o comportamento de acesso
             */
            $emailsVO = new EmailsVO();
            $emailsVO->codemail = $emailsNewsletters->get('codemail');
            $emailsVO->datainteracao = $this->getCurrentDate();
            $emailsVO->horainteracao = $this->getCurrentTime();

            $emails = new Emails();
            $emails->forceFieldsEmpty(false);
            $emails->alterarDadosAMF($emailsVO);

            // CARREGA OS DADOS DA LOJA
            //********************************************
            $lojasVO = new LojasVO();
            $lojasVO->codloja = $emailsNewsletters->getItemNew("codloja");

            $lojas = new Lojas();
            $lojas->listarDadosSendMail($lojasVO);

            $dir_home = DIRHOME;
            $dir_base = DIRBASE;

            // check secundary route
            if (!empty($lojas->getItemNew("rotanewsletters"))) {
                $dir_home = $lojas->getItemNew("rotanewsletters");
                $dir_base = "";
            }

            // se for do tipo HTML
            $mailManagerVO = new MailManagerVO();
            $mailManagerVO->setSubject($emailsNewsletters->getItemNew("assunto"));
            $mailManagerVO->setMailTo($emailsNewsletters->getItemNew("email"));
            $mailManagerVO->setMailFrom($lojas->getItemNew("emailremetente"));
            $mailManagerVO->setFrom($emailsNewsletters->getItemNew("nomeremetente"));

            $setlinkremote = $this->getValParameter("linkemailvisto", "S");

            $reativar = $this->getResourceMailSubscribeForRoute($dir_home, $dir_base, "emails/subscribe", ConexaoPadrao::getCodigoLojaUso(), $emailsNewsletters->getItemNew("email"));
            $descadastre = $this->getResourceMailSubscribeForRoute($dir_home, $dir_base, "emails/unsubscribe", ConexaoPadrao::getCodigoLojaUso(), $emailsNewsletters->getItemNew("email"));

            $analize_visto = $this->getResourceMailMonitorForRoute($dir_home, $dir_base, "newsletters/monitor", ConexaoPadrao::getCodigoLojaUso(), $emailsNewsletters->getItemNew("hash"));

            $check_link = $this->getResourceMailMonitorForRoute($dir_home, $dir_base, "newsletters/check-link", ConexaoPadrao::getCodigoLojaUso(), $emailsNewsletters->getItemNew("hash"));

            $conteudo = view("newsletters/header-newsletter", array('emailsNewsletters' => $emailsNewsletters, "mailManagerVO" => $mailManagerVO));

            if ($emailsNewsletters->getItemNew("tipo") == Newsletters::TIPO_TEXTO) {

                $fotosCadastrosVO = new FotosCadastrosVO();
                $fotosCadastrosVO->codnewsletter = $emailsNewslettersVO->codnewsletter;

                $fotosCadastros = new FotosCadastros();
                $fotosCadastros->listarDadosAMF($fotosCadastrosVO);

                // Se nao encontrar http://
                if (!strpos($emailsNewsletters->getItemNew("linkimagem"), DOMAINPROTOCOL)) {
                    $emailsNewsletters->result[0]->linkimagem = (DOMAINPROTOCOL . $emailsNewsletters->getItemNew("linkimagem"));
                }

                $conteudo .= '<div style="color: #696969; text-align:left;">';

                for ($i = 0; $i < getCounter($fotosCadastros->getCount()); $i++) {

                    $source = $this->getImgResourceMailForRoute($dir_home, $dir_base, "newsletters/get-image", ConexaoPadrao::getCodigoLojaUso(), $fotosCadastros->getItemNew("codfotocadastro", $i), "gd");

                    $conteudo .= <<<EOT
					<a href="{$emailsNewsletters->getItemNew('linkimagem')}" title="{$emailsNewsletters->getItemNew('assunto')}">
					<img src="{$source}" alt="{$emailsNewsletters->getItemNew('assunto')}" title="{$emailsNewsletters->getItemNew('assunto')}"/>
					</a><br/>
EOT;
                }

                $conteudo .= "</center>";
                $conteudo .= "<center>";
                $conteudo .= '<div style="color: #696969; text-align:left;">';
                $conteudo .= "<p>" . nl2br(strip_tags($emailsNewsletters->getItemNew('texto'))) . "</p>";
                $conteudo .= "</div>";
                $conteudo .= "</center>";

            }

            /* SE FOR HTML TRATA DIFERENTE
             *
             */
            if ($emailsNewsletters->getItemNew('tipo') == Newsletters::TIPO_HTML) {

                $fotosCadastrosVO = new FotosCadastrosVO();
                $fotosCadastrosVO->codnewsletter = $emailsNewslettersVO->codnewsletter;

                // LISTA AS IMAGENS DA NEWSLETTERS
                $fotosCadastros = new FotosCadastros();
                $fotosCadastros->listarDadosAMF($fotosCadastrosVO);

                $conteudo .= $this->newsCheckLink($emailsNewsletters->getItemNew("texto"), $check_link);

                //dd($conteudo);

                //$conteudo .= $emailsNewsletters->getItemNew("texto");
                $img_tag = "";

                for ($i = 0; $i < $fotosCadastros->getCount(); $i++) {

                    $source = $this->getImgResourceMailForRoute($dir_home, $dir_base, "newsletters/get-image", ConexaoPadrao::getCodigoLojaUso(), $fotosCadastros->getItemNew("codfotocadastro", $i), "gd");
                    $source_pq = $this->getImgResourceMailForRoute($dir_home, $dir_base, "newsletters/get-image", ConexaoPadrao::getCodigoLojaUso(), $fotosCadastros->getItemNew("codfotocadastro", $i), "pq");

                    $alt_img = " alt='{$emailsNewsletters->getItemNew('assunto')}' ";

                    $img_tag = "<img src='{$source}' {$alt_img} title='{$emailsNewsletters->getItemNew('assunto')}' />";
                    //$img_tag = $source;

                    // contem a tag img com o link
                    $var_rep = "[publicacao:img" . ($i + 1) . "]";
                    $conteudo = str_replace(array($var_rep), $img_tag, $conteudo);

                    /*************************************
                     * trata a substituiçao das tags linkimg
                     *************************************/
                    // contem apenas o link da img
                    $var_rep = "[publicacao:linkimg" . ($i + 1) . "]";

                    // acrescentando alt nas img que usar somente :linkimg
                    $conteudo = $this->pastStrAfterOf($conteudo, 'src="' . $var_rep . '"', $alt_img);

                    $conteudo = str_replace(array($var_rep), $source, $conteudo);

                    /*************************************
                     * Trata substituicao de valriaveis
                     *************************************/
                    // contem apenas o link da img
                    $var_rep = "[news:linkimg" . ($i + 1) . "]";
                    $conteudo = str_replace(array($var_rep), $source, $conteudo);

                    /*************************************
                     * Trata substituicao de varíaveis
                     *************************************/
                    // contem apenas o link da img
                    $var_rep = "[news:linkimgpq" . ($i + 1) . "]";
                    $conteudo = str_replace(array($var_rep), $source_pq, $conteudo);

                }

            }

            // Replace palavras do conteudo do email
            $conteudo = $emailsNewsletters->replaceVariablesEmail($conteudo, $emailsNewsletters, $lojas);

            /**
             * Dados da loja que dispara a newsletter
             * Estes dados são apresentados no rodapé
             * da newsletter
             */

            $store_data = view("newsletters/data-store-footer-newsletter", array('lojas' => $lojas, "emailsNewsletters" => $emailsNewsletters));

            /**
             * Remove os dados da empresa do rodapé da newsletter
             */

            if ($this->getValParameter("removerdadoslojanewsletter", "S")) {
                $store_data = "";
            }

            $conteudo .= view("newsletters/footer-newsletter", array('lojas' => $lojas, 'emailsNewsletters' => $emailsNewsletters, 'analize_visto' => $analize_visto, "store_data" => $store_data, "descadastre" => $descadastre, "reativar" => $reativar, "setlinkremote" => $setlinkremote, "icons_social" => $this->checkMidias($lojas)));
            //include_once "resources/footer-newsletter.php";

            return $this->getCompressedText($conteudo);

        } catch (SequenceException $e) {
            return $e->getMessage();
        }
    }

    /**
     * Monitor e-mail read
     */
    public function mailRead(Request $request, Response $response, $args)
    {

        try {
            // $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */

            $this->authStore($this->getVal($args, 'lg'), true);

            /**
             * Atribuindo valores ao aobjeto VO
             */

            // CARREGA DOS DADOS DA NEWSLETTER
            //********************************************
            $emailsNewslettersVO = new EmailsNewslettersVO();
            $emailsNewslettersVO->hash = $this->getVal($args, 'hash');

            $emailsNewsletters = new EmailsNewsletters();
            $emailsNewsletters->listToServices($emailsNewslettersVO);

            if ($emailsNewsletters->getCount() > 0) {

                // Código antigo
                $emailsNewslettersVO = new EmailsNewslettersVO();
                $emailsNewslettersVO->codemailnewsletter = $emailsNewsletters->get('codemailnewsletter');
                $emailsNewslettersVO->confirmacao = true;
                $emailsNewslettersVO->dataconfirmacao = $this->setQuotationMarkToDb($this->getCurrentDate());
                $emailsNewslettersVO->horaconfirmacao = $this->getCurrentTime();

                $emailsNewsletters = new EmailsNewsletters();
                $emailsNewsletters->emptyRec = false;
                $emailsNewsletters->alterarDadosAMF($emailsNewslettersVO);
            }

            $link = DIRFILES . DIRECTORY_SEPARATOR . "img.gif";

            $arr_img = @getimagesize($link);

            if (!$arr_img) {
                throw new SequenceException("Imagem não localizada no diretório.");
            }

            $response->write(file_get_contents($link));
            return $response->withHeader('Content-Type', $arr_img['mime']);

        } catch (SequenceException $e) {
            return $e->getMessage();
        }
    }

/**
 * Monitor e-mail read
 */
    public function checkAccessLink(Request $request, Response $response, $args)
    {

        try {

            /**
             * Abre conexao mediante autorizacao de loja
             */

            $this->authStore($this->getVal($args, 'lg'), true);

            // CARREGA DOS DADOS DA NEWSLETTER
            //********************************************
            $emailsNewslettersVO = new EmailsNewslettersVO();
            $emailsNewslettersVO->hash = $this->getVal($args, 'hash');

            $emailsNewsletters = new EmailsNewsletters();
            $emailsNewsletters->checkedAccessLinkMailNews($emailsNewslettersVO);

            if ($emailsNewsletters->getCount() > 0) {

                $obQuery = new QueryManager();
                $obQuery->strartTransaction(__METHOD__);

                /**
                 * Marca data de acesso ao link
                 */
                $emailsNewslettersVO = new EmailsNewslettersVO();
                $emailsNewslettersVO->codemailnewsletter = $emailsNewsletters->get('codemailnewsletter');
                $emailsNewslettersVO->dataacessolink = $this->getCurrentDate();
                $emailsNewslettersVO->horaacessolink = $this->getCurrentTime();

                $emailsNewslettersAlter = new EmailsNewsletters();
                $emailsNewslettersAlter->forceFieldsEmpty(false);
                $emailsNewslettersAlter->alterarDadosAMF($emailsNewslettersVO);

                /**
                 * Marca data de interação no email para mapear o comportamento de acesso
                 */
                $emailsVO = new EmailsVO();
                $emailsVO->codemail = $emailsNewsletters->get('codemail');
                $emailsVO->datainteracao = $this->getCurrentDate();
                $emailsVO->horainteracao = $this->getCurrentTime();

                $emails = new Emails();
                $emails->forceFieldsEmpty(false);
                $emails->alterarDadosAMF($emailsVO);

                /**
                 * Atualização dos status da news
                 */
                $newslettersVO = new NewslettersVO();
                $newslettersVO->codnewsletter = $emailsNewsletters->get('codnewsletter');

                $newsletters = new Newsletters();
                $newsletters->atualizarDados($newslettersVO);

                $obQuery = new QueryManager();
                $obQuery->commitTransaction(__METHOD__);
            }

            return $response->withHeader('Location', $request->getParam("forward"));

        } catch (SequenceException $e) {
            return $e->getMessage();
        }
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new Newsletters();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->listarDadosAMF($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function atualizarDados(Request $request, Response $response, $args)
    {
        $vo = new NewslettersVO();
        $vo->codnewsletter = $this->getVal($args, 'id');

        $model = new Newsletters();
        $model->atualizarDados($vo);

        return $response->withJson(array('success' => true, 'msg' => "Estatística gerada com sucesso."), 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new NewslettersVO();
        $vo->codnewsletter = $this->getVal($args, 'id');

        $model = new Newsletters();
        $model->listarDadosAMF($vo);

        $model->result[0]->countimgs = 0;

        $fotosCadastrosVO = new FotosCadastrosVO();
        $fotosCadastrosVO->codnewsletter = (int) $model->getItem(0, "codnewsletter");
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
        $filesVO->codnewsletter = (int) $model->getItem(0, "codnewsletter");

        $files = new Files();
        $files->listToServices($filesVO);

        $model->result[0]->countfiles = $files->countResults;
        $model->result[0]->files = $files->result;

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new Newsletters();
            $vo = $model->insertNewBlock($this->prepareVO($body, new NewslettersVO));
            $data = array('success' => true, 'msg' => "Registro cadastrado com sucesso.", 'id' => $vo->codnewsletter);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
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

    private function removeItem($id)
    {
        $vo = new NewslettersVO();
        $vo->codnewsletter = $id;

        $model = new Newsletters();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new NewslettersVO();
                $vo->codnewsletter = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Newsletters();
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

                $vo = new NewslettersVO();
                $vo->codnewsletter = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Newsletters();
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
        $vo = new NewslettersVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "assunto", "nomeremetente", "datacriacao"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("datacriacao", 'DESC');
            $vo->addOrder("datatermino", 'DESC');
            $vo->addOrder("codnewsletter", 'ASC');
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codnewsletter = $request->getParam("id");
        }

        if (!is_null($request->getParam("assunto"))) {
            $vo->assunto = $request->getParam("assunto");
        }

        if (!is_null($request->getParam("nomeremetente"))) {
            $vo->nomeremetente = $request->getParam("nomeremetente");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }

        return $vo;
    }

    public function insertImage(Request $request, Response $response, $args = null)
    {
        try {
            $body = $request->getParsedBody();

            $newslettersVO = new NewslettersVO();
            $newslettersVO->codnewsletter = $this->getVal($args, 'id');

            $model = new Newsletters();
            $model->listarDadosAMF($newslettersVO);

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
                $obFotoCadastrosVO->codnewsletter = $this->getVal($args, 'id');

                $obFotosCadastros = new FotosCadastros();
                $obImag = new Imagens('imagesInput', null, $paginasVO->qualidadeimg);

                if ($paginasVO->tipodimensaopq == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaopq == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoCadastrosVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaopq == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoCadastrosVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                if ($paginasVO->tipodimensaogd == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaogd == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoCadastrosVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaogd == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoCadastrosVO->codnewsletter, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                $obFotoCadastrosVO->nome = $obImag->getName();
                $obFotoCadastrosVO->title = $obImag->getTitle();
                // dd($obFotoCadastrosVO);
                $obFotosCadastros->cadastraImgNewsletters($obFotoCadastrosVO);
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
            $fotosCadastroVO->codnewsletter = $this->getVal($args, 'id');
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

    public function getNewsletterEmails(Request $request, Response $response, $args = null)
    {
        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $emailsNewslettersFilterVO = $this->setVOForCount($request, new EmailsNewslettersFilterVO);
        $emailsNewslettersFilterVO->codnewsletter = $this->getVal($args, 'id');

        $model = new EmailsNewsletters();

        $total = $model->countData($emailsNewslettersFilterVO)[0]->count;
        $pages = ceil($total / $this->total_rows);

        $vo = $this->setVO($request, new EmailsNewslettersFilterVO, ["descricao"], $this->total_rows);
        $vo->codnewsletter = $this->getVal($args, 'id');

        $model->listarDadosAMF($vo);

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function addEmails(Request $request, Response $response, $args)
    {

        try {

            $body = $request->getParsedBody();

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            if (empty($body)) {
                throw new SequenceException("Não foi informado e-mail para ser adicionado.");
            }

            $vo = new NewslettersVO();
            $vo->codnewsletter = $this->getVal($args, "id");

            $emailsNewslettersVO = new EmailsNewslettersVO();
            $emailsNewslettersVO->codnewsletter = $vo->codnewsletter;
            $emailsNewslettersVO->emails = (array) $body;

            $emailsNewsletters = new EmailsNewsletters();
            $emailsNewsletters->inserirDadosAMF($emailsNewslettersVO);

            $model = new Newsletters();
            $model->atualizarDados($vo);

            $data = ['success' => true, 'msg' => "E-mails adicionados com sucesso."];

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($data, 200);

        } catch (SequenceException $e) {
            return $response->withJson(['success' => false, 'msg' => $e->getMessage()], 400);
        }

    }

    public function removeEmail(Request $request, Response $response, $args = null)
    {
        try {
            $this->removeEmailItem($this->getVal($args, 'codemailnewsletter'));

            $newslettersVO = new NewslettersVO();
            $newslettersVO->codnewsletter = $this->getVal($args, 'id');

            $newsletters = new Newsletters();
            $newsletters->atualizarDados($newslettersVO);

            return $response->withJson(['msg' => "Registo excluído com sucesso."], 200);
        } catch (SequenceException $e) {
            return $response->withJson(['msg' => $e->getMessage()], 400);
        }
    }

    public function removeEmailMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body as $item) {
            try {
                $this->removeEmailItem($this->getVal($item, "codemailnewsletter"));
            } catch (SequenceException $e) {
                return $response->withJson(['msg' => $e->getMessage()], 400);
            }
        }

        $newslettersVO = new NewslettersVO();
        $newslettersVO->codnewsletter = $this->getVal($args, 'id');

        $newsletters = new Newsletters();
        $newsletters->atualizarDados($newslettersVO);

        return $response->withJson(['msg' => "Registros excluídos com sucesso."], 200);
    }

    public function limparLista(Request $request, Response $response, $args)
    {
        //$body = $request->getParsedBody();

        $vo = new EmailsNewslettersVO();
        $vo->codnewsletter = $this->getVal($args, 'id');

        $model = new EmailsNewsletters();
        $model->deleteByCodnewsletter($vo);

        return $response->withJson(['msg' => "Registros excluídos com sucesso."], 200);
    }

    private function removeEmailItem($id)
    {
        $vo = new EmailsNewslettersVO();
        $vo->codemailnewsletter = $id;

        $model = new EmailsNewsletters();
        $model->excluir($vo);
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
