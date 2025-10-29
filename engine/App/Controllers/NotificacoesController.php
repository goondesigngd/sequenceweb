<?php

use Slim\Http\Request;
use Slim\Http\Response;

class NotificacoesController extends Controller
{

    /* descadastra o email da lista de mailing*/
    public function lista($request, $response)
    {

    }

    /**
     * Recepciona dados do formulário para insert ou update
     * */
    public function subscribe($request, $response, $args = null)
    {

        try {

            $this->request = $request;
            $this->response = $response;

            /* get subscriptions*/
            $body = $this->getObjectElementByProperty($request->getParsedBody(), "dt");

            if (!empty($body)) {
                /* acesso by curl*/
                $body = json_decode($body);

                $this->json_parsed = new stdClass();
                $this->json_parsed->subscriptions = $this->getObjectElementByProperty($body, "subscriptions");
                $this->json_parsed->lg = $this->getObjectElementByProperty($body, 'lg');
                $this->json_parsed->codloja = $this->getObjectElementByProperty($body, "codloja");
            } else {
                /* acesso by javascript no sistema, promisse javascript */
                $this->json_parsed = new stdClass();
                $this->json_parsed->subscriptions = json_encode($request->getParsedBody());
                $this->json_parsed->lg = $this->getVal($args, 'lg');
                $this->json_parsed->codusuario = $this->getVal($args, 'cu');
                $this->json_parsed->codloja = $this->getVal($args, 'cl');
            }

            $this->authStore($this->json_parsed->lg);

            $pushSubscriptionVO = new PushSubscriptionVO();

            /* verify because when it´s comeing from JS fetch, then come from body like json ready  */
            if (isset($this->json_parsed->subscriptions) && !is_object($this->json_parsed->subscriptions)) {
                $this->json_parsed->subscriptions = json_decode($this->json_parsed->subscriptions);
            }

            $pushSubscriptionVO->codloja = $this->getObjectElementByProperty($this->json_parsed, "codloja");
            $pushSubscriptionVO->codusuario = $this->getObjectElementByProperty($this->json_parsed, "codusuario");
            $pushSubscriptionVO->endpoint = $this->getObjectElementByProperty($this->json_parsed->subscriptions, "endpoint");
            $pushSubscriptionVO->auth = $this->getObjectElementByProperty($this->json_parsed->subscriptions->keys, "auth");
            $pushSubscriptionVO->publickey = $this->getObjectElementByProperty($this->json_parsed->subscriptions->keys, "p256dh");

            $pushSubscription = new PushSubscription();

            $pushSubscription->insertNewPushSubscription($pushSubscriptionVO);

            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $model = new Notificacoes();

        $total = $model->countData($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->listarDadosAMF($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new NotificacoesFilterVO();
        $vo->codnotificacao = $this->getVal($args, 'id');

        $model = new Notificacoes();
        $model->listarDadosAMF($vo);

        $model->result[0]->countimgs = 0;

        $fotosCadastrosVO = new FotosCadastrosVO();
        $fotosCadastrosVO->codnotificacao = (int) $model->getItem(0, "codnotificacao");
        $fotosCadastros = new FotosCadastros();
        $fotosCadastros->listToServices($fotosCadastrosVO);

        $model->result[0]->countimgs = $fotosCadastros->countResults;

        $model->result[0]->countfiles = 0;

        $filesVO = new FilesVO();
        $filesVO->codnotificacao = (int) $model->getItem(0, "codnotificacao");

        $files = new Files();
        $files->listToServices($filesVO);

        $model->result[0]->countfiles = $files->countResults;
        $model->result[0]->files = $files->result;

        for ($i = 0; $i < getCounter($fotosCadastros->result); $i++) {
            if (!empty($fotosCadastros->result[$i]->fotogd)) {
                $arr = explode(".", $fotosCadastros->result[$i]->fotogd);
                $fotosCadastros->result[$i]->extension = $arr[getCounter($arr) - 1];
            }
        }

        $model->result[0]->imgs = $fotosCadastros->result;

        $model->result[0]->countfiles = 0;

        $filesVO = new FilesVO();
        $filesVO->codnotificacao = (int) $model->getItem(0, "codnotificacao");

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
            $model = new Notificacoes();
            $id = $model->insertNewBlock($this->prepareVO($body, new NotificacoesVO));
            $data = array('success' => true, 'msg' => "Registro cadastrado com sucesso.", 'id' => $id);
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
        $vo = new NotificacoesVO();
        $vo->codnotificacao = $id;

        $model = new Notificacoes();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new NotificacoesVO();
                $vo->codnotificacao = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Notificacoes();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros ativados com sucesso."), 200);
    }

    public function forceSend(Request $request, Response $response, $args = null)
    {

        $this->initControllers($request, $response);

        try {

            $vo = $this->prepareVO($this->body, new NotificacoesVO);

            $envNotificacoesVO = new NotificacoesVO();
            $envNotificacoesVO->codnotificacao = $vo->codnotificacao;

            (new Notificacoes())->sendNotifications($envNotificacoesVO);

            $this->arrMsgSuccess['msg'] = "Notificação enviada com sucesso!";

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);

        }

    }

    public function deactivateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new NotificacoesVO();
                $vo->codnotificacao = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Notificacoes();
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
        $vo = new NotificacoesFilterVO();
        $vo->limite = 10000;

        if (!is_null($request->getParam("pag")) && $request->getParam("pag") > 0) {
            if (!is_null($limit)) {
                $vo->limite = $limit;
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "titulo", "destino", "dataagenda", "dataenvio", "channel"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("id", "DESC");
        }

        if (!is_null($request->getParam("typeorder")) && in_array($request->getParam("typeorder"), ["asc", "desc"])) {
            $vo->typeorder = $request->getParam("typeorder");
        } else {
            $vo->typeorder = "asc";
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codnotificacao = $request->getParam("id");
        }

        if (!is_null($request->getParam("seek"))) {
            $vo->seek = $request->getParam("seek");
        }

        if (!is_null($request->getParam("destino"))) {
            $vo->destino = $request->getParam("destino");
        }

        if (!is_null($request->getParam("channel"))) {
            $vo->channel = $request->getParam("channel");
        }

        if (!is_null($request->getParam("emailnotificationto"))) {
            $vo->emailnotificationto = $request->getParam("emailnotificationto");
        }

        if (!is_null($request->getParam("dataagendainicial"))) {
            $vo->dataagendainicial = $request->getParam("dataagendainicial");
        }

        if (!is_null($request->getParam("dataagendafinal"))) {
            $vo->dataagendafinal = $request->getParam("dataagendafinal");
        }

        if (!is_null($request->getParam("dataenvioinicial"))) {
            $vo->dataenvioinicial = $request->getParam("dataenvioinicial");
        }

        if (!is_null($request->getParam("dataenviofinal"))) {
            $vo->dataenviofinal = $request->getParam("dataenviofinal");
        }

        if (!is_null($request->getParam("dataterminoinicial"))) {
            $vo->dataterminoinicial = $request->getParam("dataterminoinicial");
        }

        if (!is_null($request->getParam("dataterminofinal"))) {
            $vo->dataterminofinal = $request->getParam("dataterminofinal");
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

            $notificacoesVO = new NotificacoesFilterVO();
            $notificacoesVO->codnotificacao = $this->getVal($args, 'id');

            $model = new Notificacoes();
            $model->listarDadosAMF($notificacoesVO);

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
                $obFotoCadastrosVO->codnotificacao = $this->getVal($args, 'id');

                $obFotosCadastros = new FotosCadastros();
                $obImag = new Imagens('imagesInput', null, $paginasVO->qualidadeimg);

                if ($paginasVO->tipodimensaopq == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaopq == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoCadastrosVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaopq == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoCadastrosVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                if ($paginasVO->tipodimensaogd == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaogd == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoCadastrosVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaogd == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoCadastrosVO->codnotificacao, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                $obFotoCadastrosVO->nome = $obImag->getName();
                $obFotoCadastrosVO->title = $obImag->getTitle();
                // dd($obFotoCadastrosVO);
                $obFotosCadastros->cadastraImgNotificacoes($obFotoCadastrosVO);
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
            $fotosCadastroVO->codnotificacao = $this->getVal($args, 'id');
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
                $vo->codnotificacao = $this->getVal($args, 'id');

                $obImag = new Imagens('filesInput');
                $obImag->carregaFiles('_fl_' . $vo->codnotificacao, DIRFILES, ConexaoPadrao::getSchema());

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

    public function getNotificationPhones(Request $request, Response $response, $args = null)
    {
        $vo = new TelefonesNotificacoesVO();
        $vo->codnotificacao = $this->getVal($args, 'id');
        $vo->addOrder("id", "DESC");

        $model = new TelefonesNotificacoes();
        $model->listarDadosAMF($vo);

        return $response->withJson(["result" => $model->result], 200);
    }

    public function getNotificacoesApp(Request $request, Response $response, $args = null)
    {

        $vo = new NotificacoesFilterVO();
        //$vo->channel = Notificacoes::CHANNEL_APP;

        $vo->addOrder("id", "DESC");

        $model = new Notificacoes();
        $model->listarDadosAMF($vo);

        return $response->withJson(["result" => $model->result], 200);
    }

    public function getListUnread(Request $request, Response $response, $args = null)
    {
        $model = new Notificacoes();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->listarDadosUnread($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function markAsRead(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        try {

            $vo = new NotificacoesVO();
            $vo->codnotificacao = $this->getVal($args, "id");
            $vo->datatermino = $this->getCurrentDate();

            $model = new Notificacoes();
            $model->forceFieldsEmpty();
            $model->setDataTermino($vo);

            return $response->withJson(array('msg' => "Registros ativados com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function markAllAsRead(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new NotificacoesVO();
                $vo->codnotificacao = $this->getVal($item, "id");
                $vo->datatermino = $this->getCurrentDate();

                $model = new Notificacoes();
                $model->forceFieldsEmpty();
                $model->setDataTermino($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros ativados com sucesso."), 200);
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
