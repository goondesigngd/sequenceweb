<?php

use Slim\Http\Request;
use Slim\Http\Response;

class EmailsController extends Controller
{

    /* Lista emails para API */
    public function lista(Request $request, Response $response)
    {

        //$embaralhar = false;
        //$just_count = false;

        try {
            $this->initApiValidations($request, $response);

            /**
             * Atribuindo valores ao aobjeto VO
             */

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            $emailsVO = new EmailsVO();

            $emailsVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
            $emailsVO->email = $this->getObjectElementByProperty($this->json_parsed->filter_params, "email");
            $emailsVO->descricao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "descricao");
            $emailsVO->codgrupo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo");

            //     inicia tratamento de cache para os servicos

            // havendo filtro, busca uma proxima vez com o fitro
            $emailsVO->limite = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "limite");
            $currentpage = $emailsVO->offset = (int) $this->getObjectElementByProperty($this->json_parsed->filter_params, "offset");
            //$currentpage = $emailsVO -> offset;
            $emailsVO->offset = $emailsVO->offset > 0 ? ($emailsVO->offset - 1) * $emailsVO->limite : 0;

            $modelEmails = new Emails();
            $modelEmails->listToServices($emailsVO);

            $this->data = $this->paginations($modelEmails->result);

            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    /* descadastra o email da lista de mailing*/
    public function browser(Request $request, Response $response, $args = null)
    {

        $emailsVO = new EmailsVO();
        //$emailsVO -> email = $this->getVal($args,'email');
        //$emailsVO -> codemail = 22101;
        $emailsVO->limite = 100;

        $emails = new Emails();
        $emails->listarDadosAMF($emailsVO);

        $this->addMeta("title", "Lista de e-mails");

        return view("emails", array("result" => $emails->result, "meta" => $this->getMeta()));

    }

    /* descadastra o email da lista de mailing*/
    public function form(Request $request, Response $response, $args = null)
    {

        /**
         * Listagem de emails
         */
        $emailsVO = new EmailsVO();
        $emailsVO->codemail = $this->getVal($args,'id');

        $emails = new Emails();
        $emails->listarDadosAMF($emailsVO);

        /**
         * Listagem de Grupos de e-mails
         */
        $grupoEmails = new GrupoEmails();
        $grupoEmails->listarDadosAMF(new GrupoEmailsVO());

        $this->addMeta("title", "Form e-mail");

        $meta = $this->getMeta();

        return view("emails-form", array("row" => $emails, "row_grupomail" => $grupoEmails->result, "meta" => $this->getMeta()));

    }

    public function fetch(Request $request, Response $response, $args = null)
    {

        $emailsVO = new EmailsVO();
        //$emailsVO -> email = $this->getVal($args,'email');
        $emailsVO->codemail = 99;

        $emails = new Emails();
        $emails->listarDadosAMF($emailsVO);

        $result["draw"] = 1;
        $result["recordsTotal"] = $emails->countResults;
        $result["recordsFiltered"] = $emails->countResults;
        $result["data"][] = array("Nome", "apelido");
        $result["data"][] = array("Nome", "apelido");
        $result["data"][] = array("Nome", "apelido");

        return $response->withJson($result, 200);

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
            // $emailsVO = new EmailsVO();
            // $emailsVO -> codemail = $this -> getVal($body, 'codemail');
            // $emailsVO -> descricao = $this -> getVal($body, 'descricao');
            // $emailsVO -> email = $this -> getVal($body, 'email');
            // $emailsVO -> codgrupoemail = $this -> getVal($body, 'codgrupoemail', true);
            // $emailsVO -> inativar = $this -> getVal($body, 'inativar');

            //throw new SequenceException($this -> getVal($body, 'email') . " -- ");

            $emails = new Emails();

            $emails->insertNewEmail($this->prepareVO($body, new EmailsVO));

            return $response->withJson(array('success' => true, 'msg' => "E-mail cadastrado com sucesso."), 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
            // return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 200);

        }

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
            $emailsVO = new EmailsVO();
            $emailsVO->codemail = $this->getVal($body, 'id', true);

            $emails = new Emails();
            $emails->excluir($emailsVO);

            $data = array('success' => true, 'msg' => "Registo excluído com sucesso.");

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
        }

        return $response->withJson($data, 200);

    }

    /**
     * Recepciona dados do formulário para insert ou update
     * */
    public function signWebSite(Request $request, Response $response)
    {

        $arr_returns = array();

        try {

            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            if (!isset($this->json_parsed->itens)) {
                throw new SequenceException("Propriedade itens não informada");
            }

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            for ($i = 0; $i < getCounter($this->json_parsed->itens); $i++) {

                $emailsVO = new EmailsVO();
                $emailsVO->codloja = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "codloja");
                $emailsVO->email = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "email");
                $emailsVO->descricao = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "nome");
                $emailsVO->codgrupoemail = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "codgrupo");
                $emailsVO->observacoes = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "observacoes");

                // operacao de inclusao
                $modelEmails = new Emails();
                $emailsVO = $modelEmails->insertNewItens($emailsVO);

                // Caso precise de um e-mail de resposta personalizado
                $paginalayout = $this->getObjectElementByProperty($this->json_parsed->itens[$i], "paginalayout");

                if (empty($paginalayout)) {
                    $paginalayout = $this->getValParamForceFalse("modelonovosemails");
                }

                if ($paginalayout > 0) {
                    // Em caso de novo email, criará newsletters de boas vindas que será enviado ao cadastro
                    // se o parâmetro estiver habilitado
                    $this->immediateNewsWithDestination(array($emailsVO), $emailsVO->codloja, $paginalayout);
                }

                //$arr_returns[] = $modelEmails->result[0];

                $arr_returns[] = $emailsVO;

            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $this->data = $this->paginations($arr_returns);
            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    public function downloadExcel(Request $request, Response $response, $args)
    {

        $this->initApiValidations($request, $response);

        /**
         * Atribuindo valores ao aobjeto VO
         */

        //    $this -> authStore($this -> getVal($body, 'lg'), true);
        $this->authStore($this->getVal($args, 'lg'), true);

        $emailsVO = new EmailsVO();
        $emailsVO->codgrupoemail = $this->getVal($args, 'codgrupoemail');

        $model = new Emails();
        $model->listarDadosAMF($emailsVO);

        if ($model->countResults == 0) {
            throw new SequenceException("Nao foi encontrado tabela");
        }

        // Create new PHPExcel object
        $objPHPExcel = new PHPExcel();

        // Set document properties
        $objPHPExcel->getProperties()->setCreator("Sequence web")->setTitle($model->get('nome'))->setSubject($model->get('descricao'))->setDescription($model->get('descricao'))->setKeywords($model->get('descricao'))->setCategory($model->get('descricao'));

        $row = 0;
        // loop linha titulo
        for ($iRow = 0; $iRow < 1; $iRow++) {

            $row += 1;

            // loop colunas

            //for ($iCol = 0; $iCol < getCounter($model -> result[$iRow]); $iCol++) {
            $iCol = 0;
            foreach ($model->result[$iRow] as $key => $value) {

                $objPHPExcel->setActiveSheetIndex(0)->setCellValue($this->getLetter($iCol) . $row, $key);
                $iCol++;
            }

        }

        // loop linhas conteudo
        for ($iRow = 0; $iRow < getCounter($model->result); $iRow++) {

            $row += 1;

            // loop colunas
            $iCol = 0;
            foreach ($model->result[$iRow] as $key => $value) {

                $value = $model->getItemNew($key, $iRow, false);

                $objPHPExcel->setActiveSheetIndex(0)->setCellValue($this->getLetter($iCol) . $row, $value);
                $iCol++;
            }

            set_time_limit(120);

        }

        // Add some data

        // Miscellaneous glyphs, UTF-8
        //$objPHPExcel -> setActiveSheetIndex(0) -> setCellValue('A4', 'Miscellaneous glyphs') -> setCellValue('A5', 'éàèùâêîôûëïüÿäöüç');
        // Rename worksheet
        $objPHPExcel->getActiveSheet()->setTitle("excel");
        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $objPHPExcel->setActiveSheetIndex(0);
        // Redirect output to a client’s web browser (Excel5)
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . 'emails.xls"');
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
        return $objWriter->save('php://output');

    }

    // Upload de emails separados por ponto e vírgula
    public function uploadEmailFile(Request $request, Response $response)
    {

        $this->initApiValidations($request, $response);

        $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $codgrupoemail = $this->getVal($this->body, 'codgrupoemail', true);

        $file = $request->getUploadedFiles();

        if ($file["email"]->getClientMediaType() == "text/plain") {
            $emails = file_get_contents($file["email"]->file);

            $importaEmailsVO = new ImportaEmailsVO();
            $importaEmailsVO->codgrupoemail = $codgrupoemail;
            $importaEmailsVO->emails = $emails;
            $importaEmailsVO->origemimportacao = 1;

            $importaEmails = new ImportaEmails();
            $importaEmails->import($importaEmailsVO);
        }

        return array();
    }

    /**
     * Receive data from bounce server
     */
    public function bounce(Request $request, Response $response, $args)
    {

        /*
        bounce_description=[bounce_description]    Tipo do erro
        bounce_code=[bounce_code]    Código do erro
        sender=[sender]    Remetente
        to=[to]    Destinatário
        subject=[subject]    Assunto da mensagem
        x-smtplw=[x-smtplw]    Cabeçalho da mensagem
         */

        try {

            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */

            $this->authStore($this->getVal($args, 'lg'), true);

            // remove os emailas das quarentenas
            $emails = new Emails();
            $emails->setReativeBouncedEmails();

            // Get errors
            $arrErrors = $this->bounceInoffensiveErrors();
            $arrFatalErros = $this->bounceFatalErrors();

            $emailsVO = new EmailsVO();
            $emailsVO->email = trim($this->getObjectElementByProperty($this->json_parsed, 'to', true));
            $emailsVO->bouncecode = (string) $this->getObjectElementByProperty($this->json_parsed, 'bounce_code', true);
            $emailsVO->bouncemsg = $this->getObjectElementByProperty($this->json_parsed, 'bounce_description', true);
            $emailsVO->bouncedate = $this->setQuotationMarkToDb($this->getCurrentDate());
            $emailsVO->bouncefrom = $this->getObjectElementByProperty($this->json_parsed, 'sender', true);
            $emailsVO->bouncesubject = $this->getObjectElementByProperty($this->json_parsed, 'subject', true);
            $emailsVO->bounceheader = $this->getObjectElementByProperty($this->json_parsed, 'x-smtplw');
            $emailsVO->descadastro = true;
            $emailsVO->prazosuspensao = $this->setQuotationMarkToDb($this->getCurrentDate("+40"));

            // grava todos os eventos de bounce que ocorrer
            // se o bounce for mau, então descadastra o email
            if (in_array($emailsVO->bouncecode, $arrErrors)) {

                $emails = new Emails();
                $emails->listarEmailsToBounce($emailsVO);

                if (getCounter($emails->result) > 0) {

                    // setting data de suspensao, caso o codigo permita
                    if (in_array($emailsVO->bouncecode, $arrFatalErros)) {
                        $emailsVO->prazosuspensao = null;
                    }

                    // Altera status do emails por bounce
                    $emails = new Emails();
                    $emails->emptyRec = false;
                    $emails->alterarDadosByBouce($emailsVO);
                }

                //$obQuery->commitTransaction(__METHOD__);

                throw new SequenceException("Loja: " . $this->getLg() . " - Bounce registrado para: " . $emailsVO->email);
            }

            throw new SequenceException("Loja: " . $this->getLg() . " - Erro não catálogado.");

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {

        $model = new Emails();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new EmailsVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["descricao", "email", "grupoemail"];
        $model->listarDadosAMF($this->setVO($request, new EmailsVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new EmailsVO();
        $vo->codemail = $this->getVal($args, 'id');

        $model = new Emails();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function remove(Request $request, Response $response, $args = null)
    {
        try {
            $this->removeItem($this->getVal($args,'id'));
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

    // MÉTODOS SEQUENCE ANGULAR
    public function getListForNewsletter(Request $request, Response $response)
    {
        $model = new Emails();

        // if (!is_null($request->getParam("limit"))) {
        //     $this->total_rows = $request->getParam("limit");
        // }

        // $total = $model->countDataAppropriateMails($this->setVOForCount($request, new EmailsVO))[0]->count;
        // $pages = ceil($total / $this->total_rows);

        $model->appropriateMails($this->setVO($request, new EmailsVO, []));

        return $response->withJson(["result" => $model->result], 200);
    }

    public function getListGroup(Request $request, Response $response, $args = null)
    {
        $model = new GrupoEmails();
        $model->listarDadosAMF(new GrupoEmailsVO());
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getGroupItem(Request $request, Response $response, $args = null)
    {
        $vo = new GrupoEmailsVO();
        $vo->codgrupoemail = $this->getVal($args,'id');

        $model = new GrupoEmails();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function getMotivosUnsubscribe(Request $request, Response $response, $args = null)
    {
        $model = new MotivosUnsubscribeEmail();
        $model->listarDadosAMF(new MotivosUnsubscribeEmailVO());
        return $response->withJson(["result" => $model->result], 200);
    }

    public function exportPlan(Request $request, Response $response, $args)
    {

        try {

            $this->initApiValidations($request, $response, false);

            $vo = $this->prepareVO($this->json_parsed->filter_params, new EmailsVO);

            $model = new Emails();
            $model->listarDadosAMF($vo);

            if ($model->countResults == 0) {
                throw new SequenceException("Não há registros de produtos para esta loja.");
            }

            return $this->getExcel($model->result, "emails-sequenceweb-emp-{$this->lojaMain()}-loja-{$vo->codloja}.xls", "E-mails Sequence Web", "E-mails Sequence Web");

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);
        }

        return $response->withJson($this->data, 200);

    }
    public function importPlan(Request $request, Response $response)
    {

        try {
            $file = $request->getUploadedFiles();

            if (in_array($file["filesInput"][0]->getClientMediaType(), ["application/octet-stream", "application/vnd.ms-excel"])) {
                $obQuery = new QueryManager();
                $obQuery->strartTransaction(__METHOD__);

                $arrayExcel = (new ExcelImportClass($file["filesInput"][0]->file, 1))->getRows();

                for ($i = 0; $i < (getCounter($arrayExcel) + 1); $i++) {
                    // Inicia do indice 1 pois o ZERO é o cabeçalho
                    if ($i > 1) {
                        $emailsVO = new EmailsVO();

                        foreach ($arrayExcel[1] as $key => $value) {
                            if (!empty($value)) {
                                $emailsVO->$value = $arrayExcel[$i][$key];
                            }
                        }

                        if (empty($emailsVO->email)) {
                            throw new SequenceException("Coluna 'email' não informada na linha {$i} da planilha. ");
                        }

                        $emailsVO->email = TrataCaracteres::EncodingUTF8($emailsVO->email);
                        $emailsVO->descricao = TrataCaracteres::EncodingUTF8($emailsVO->descricao);
                        $emailsVO->observacoes = TrataCaracteres::EncodingUTF8($emailsVO->observacoes);
                        $emailsVO->inativar = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $emailsVO->inativar, "true", "false"));
                        $emailsVO->reciclar = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $emailsVO->reciclar, "true", "false"));

                        $emails = new Emails();
                        $emails->insertNewBlock($emailsVO);
                    }
                }

                $obQuery = new QueryManager();
                $obQuery->commitTransaction(__METHOD__);

                return $response->withJson(array('msg' => "OK"), 200);
            }

            throw new SequenceException("Arquivo incompativel.");

        } catch (Exception $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function importByText(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {
            $importaEmailsVO = new ImportaEmailsVO();
            $importaEmailsVO->codloja = $this->getVal($this->body, 'codloja', true);
            $importaEmailsVO->codgrupoemail = $this->getVal($this->body, 'codgrupoemail', true);
            $importaEmailsVO->emails = $this->getVal($this->body, 'emails', true);
            $importaEmailsVO->origemimportacao = 1;

            $importaEmails = new ImportaEmails();
            $importaEmails->import($importaEmailsVO);

            $data = array('success' => true, 'msg' => "E-mails importados com sucesso.");
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function unsubscribe(Request $request, Response $response, $args)
    {
        $body = $request->getParsedBody();

        // $this->authStore($this->getVal($body, 'lg'), true);

        $vo = new EmailsVO();
        $vo->codemail = $this->getVal($body, 'id');
        $vo->email = $this->getVal($body, 'email');
        $vo->codmotivounsubscribemail = $this->getVal($body, 'codmotivounsubscribemail');
        $vo->motivounsubscribe = $this->getVal($body, 'motivounsubscribe');
        $vo->descadastro = 'true';
        $vo->arr_where_field = array("field" => "email", "type" => QueryManager::$tipo_char);

        try {
            $model = new Emails();
            $model->forceFieldsEmpty(false);
            $model->alterarDadosAMF($vo);
            $data = array('success' => true, 'msg' => "E-mail removido da lista!");
        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }

        return $response->withJson($data, 200);
    }

    public function subscribe(Request $request, Response $response, $args)
    {
        $body = $request->getParsedBody();

        // $this->authStore($this->getVal($body, 'lg'), true);

        try {
            $vo = new EmailsVO();
            $vo->codemail = $this->getVal($body, 'id');
            $vo->descricao = $this->getVal($body, 'descricao');
            $vo->email = $this->getVal($body, 'email');
            $vo->codgrupoemail = $this->getVal($body, 'codgrupoemail');
            $vo->descadastro = 'false';
            $vo->arr_where_field = array("field" => "email", "type" => QueryManager::$tipo_char);

            $model = new Emails();
            $model->forceFieldsEmpty(false);
            $model->alterarDadosAMF($vo);

            $data = array('success' => true, 'msg' => "E-mail cadastrado com sucesso.");
        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }

        return $response->withJson($data, 200);
    }

    /**
     *  COMENTADO POR RODRIGO -  05/05/2022
     */
    // public function createVO($request, $limit = null)
    // {
    //     $vo = new EmailsVO();
    //     // $vo->limite = 1000;

    //     if (!is_null($request->getParam("pag"))) {

    //         if (!is_null($limit)) {
    //             $vo->limite = $limit;
    //         }

    //         $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
    //     }

    //     if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["descricao", "email", "grupoemail"])) {

    //         $typeorder = "asc";

    //         if (!is_null($request->getParam("typeorder")) && in_array($request->getParam("typeorder"), ["asc", "desc"])) {
    //             $typeorder = $request->getParam("typeorder");
    //         }

    //         $vo->addOrder($request->getParam("ordenacao"), $typeorder);
    //     }

    //     if (!is_null($request->getParam("descricao"))) {
    //         $vo->descricao = $request->getParam("descricao");
    //     }

    //     if (!is_null($request->getParam("email"))) {
    //         $vo->email = $request->getParam("email");
    //     }

    //     if (!is_null($request->getParam("codgrupoemail"))) {
    //         $vo->codgrupoemail = $request->getParam("codgrupoemail");
    //     }

    //     if (!is_null($request->getParam("codloja"))) {
    //         $vo->codloja = $request->getParam("codloja");
    //     }

    //     if (!is_null($request->getParam("inativar"))) {
    //         $vo->inativar = $request->getParam("inativar");
    //     }

    //     return $vo;
    // }

    private function removeItem($id)
    {
        $vo = new EmailsVO();
        $vo->codemail = $id;

        $model = new Emails();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new EmailsVO();
                $vo->codemail = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Emails();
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

                $vo = new EmailsVO();
                $vo->codemail = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Emails();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

}
