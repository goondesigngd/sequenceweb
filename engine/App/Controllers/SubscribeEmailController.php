<?php

/**************************************************
 * ************************************************
 * ************************************************
 *     CONTROLES DE SUBSCRIBE E UNSUBCRIBE MAILS
 * ************************************************
 * ************************************************
 */

use Slim\Http\Request;
use Slim\Http\Response;

class SubscribeEmailController extends Controller
{

    /**
     * Apresenta formulário de inscriçao para cliente externo
     */
    public function subscribe(Request $request, Response $response, array $args = null)
    {

        $this->authStore($this->getVal($args, 'lg'), true);

        $lojas = new Lojas();

        $lojasVO = new LojasVO();
        $lojasVO->codlojafoca = $lojas->getCodEmpresa();

        $lojas = new Lojas();
        $lojas->listarDadosAMF($lojasVO);

        if ($lojas->get("coderecaptcha") == "") {
            return "Não foi informado recaptcha para este formulário";
        }

        $emailsVO = new EmailsVO();
        $emailsVO->email = $this->getBase64Decode($this->getVal($args, 'email'));

        if ($emailsVO->email == "") {
            $emailsVO->codemail = -1;
        }

        $emails = new Emails();
        $emails->listarDadosAMF($emailsVO);

        /* verifica se o email já se encontra ativado entao redireciona para endline */
        if ($emails->countResults > 0 && !$emails->get("descadastro", "b")) {
            return $response->withHeader('Location', Helpers::getRoute("endline"));
        }

        $this->addMeta("title", "Formulário de subscrição de e-mails");
        return view("emails-subscribe-form", array("row" => $emails->result, "result_loja" => $lojas->result, "meta" => $this->getMeta()));

    }

    /**
     * Resgata o email da lista e apresenta no formulário para confirmaçao de descadastramento
     */
    public function unsubcribe($request, $response, $args = null)
    {

        $this->authStore($this->getVal($args, 'lg'), true);

        $emailsVO = new EmailsVO();
        $emailsVO->email = $this->getBase64Decode($this->getVal($args, 'email'));

        $emails = new Emails();
        $emails->listarDadosAMF($emailsVO);

        /* verifica se o email já se encontra como descadastrado entao redireciona para endline */
        if ($emails->countResults > 0 && $emails->get("descadastro", "b")) {
            return $response->withHeader('Location', Helpers::getRoute("endline"));
        }

        $motivosUnsubscribeEmailVO = new MotivosUnsubscribeEmailVO();

        $motivosUnsubscribeEmail = new MotivosUnsubscribeEmail();
        $motivosUnsubscribeEmail->listarDadosAMF($motivosUnsubscribeEmailVO);

        $this->addMeta("title", "Formulário de descadastramento de e-mail.");

        return view("emails-unsubcribe-form", array("row" => $emails, "row_motivos" => $motivosUnsubscribeEmail, "meta" => $this->getMeta()));

    }

    /**
     * Recepciona dados do formulário para insert ou update
     * */
    public function saveSubscribe($request, $response)
    {

        $body = $request->getParsedBody();

        /**
         * Atribuindo valores ao aobjeto VO
         */

        $this->authStore($this->getVal($body, 'lg'), true);

        try {

            if ($this->getVal($body, 'g-recaptcha-response') == "") {
                throw new SequenceException("Favor, informa caixa 'Não sou um robô'");
            }

            $emailsVO = new EmailsVO();
            $emailsVO->codemail = $this->getVal($body, 'codemail');
            $emailsVO->descricao = $this->getVal($body, 'descricao');
            $emailsVO->email = $this->getVal($body, 'email');
            $emailsVO->codgrupoemail = $this->getVal($body, 'codgrupoemail');
            //$emailsVO -> inativar = 't';
            $emailsVO->codmotivounsubscribemail = null;
            $emailsVO->motivounsubscribe = null;
            $emailsVO->bounceheader = null;
            $emailsVO->bouncecode = null;
            $emailsVO->bouncedate = null;
            $emailsVO->bouncemsg = null;
            $emailsVO->bouncesubject = null;
            $emailsVO->descadastro = 'f';

            $emails = new Emails();
            $emails->insertNewItens($emailsVO);

            $data = array('success' => true, 'msg' => "E-mail cadastrado com sucesso.");

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            //return $e -> getMessage();
        }

        return $response->withJson($data, 200);

    }

    /**
     * Recepciona dados do formulário para insert ou update
     * Remove da lista todos os registros que contiver este email
     */
    public function saveUnsubscribe($request = null, $response = null)
    {

        $body = $request->getParsedBody();

        /**
         * Atribuindo valores ao aobjeto VO
         */

        $this->authStore($this->getVal($body, 'lg'), true);

        $emailsVO = new EmailsVO();
        $emailsVO->codemail = $this->getVal($body, 'codemail');
        $emailsVO->email = $this->getVal($body, 'email');

        $emailsVO->codmotivounsubscribemail = $this->getVal($body, 'codmotivounsubscribemail');
        $emailsVO->motivounsubscribe = $this->getVal($body, 'desc_motivo');

        //$emailsVO -> descricao = $this -> getVal($body, 'descricao');
        //$emailsVO -> email = $this -> getVal($body, 'email');
        //$emailsVO -> codgrupoemail = $this -> getVal($body, 'codgrupoemail');
        //$emailsVO -> inativar = 't';
        $emailsVO->descadastro = true;

        $emailsVO->arr_where_field = array("field" => "email", "type" => QueryManager::$tipo_char);

        try {
            $emails = new Emails();
            $emails->forceFieldsEmpty(false);
            $emails->alterarDadosAMF($emailsVO);

            /* notificaçao */
            $emailsVO->email = $emails->queryManager->getRowByKey("emails", "codemail", $emailsVO->codemail)->get("email");

            $emailsVO->motivounsubscribe = "";
            if ($emailsVO->codmotivounsubscribemail) {
                /* se houver motivo, á informe o motivo */
                $emailsVO->motivounsubscribe = ", motivo: " . $emails->queryManager->getRowByKey("motivosunsubscribeemail", "codmotivounsubscribemail", $emailsVO->codmotivounsubscribemail)->get("descricao");
            }

            $notificacoes = new Notificacoes();
            $notificacoes->newNotification("O email {$emailsVO->email} solicitou descadastramento{$emailsVO->motivounsubscribe}", "Descadastramento de e-mail");

            $data = array('success' => true, 'msg' => "Seu email {$emailsVO->email} foi removido da lista :(");

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            //return $e -> getMessage();
        }

        return $response->withJson($data, 200);
    }

    // MÉTODOS SEQUENCE ANGULAR

    public function getEmailSubscribe(Request $request, Response $response, array $args = null)
    {
        try {
            $this->authStore($this->getVal($args, 'lg'), true);

            $vo = new EmailsVO();
            $vo->email = $this->getBase64Decode($this->getVal($args, 'email'));

            if ($vo->email == "") {
                $vo->codemail = -1;
            }

            $model = new Emails();
            $model->listarDadosAMF($vo);

            if ($model->countResults <= 0) {
                return $response->withJson(array('success' => false, 'msg' => "E-mail não encontrado"), 404);
            }

            if ($model->countResults > 0 && !$model->get("descadastro", 'b')) {
                return $response->withJson(array('success' => false, 'msg' => "E-mail já está cadastrado"), 400);
            }

            return $response->withJson(array('success' => true, "data" => $model->result), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    public function getEmailUnsubscribe(Request $request, Response $response, array $args = null)
    {
        try {
            $this->authStore($this->getVal($args, 'lg'), true);

            $vo = new EmailsVO();
            $vo->email = $this->getBase64Decode($this->getVal($args, 'email'));

            $model = new Emails();
            $model->listarDadosAMF($vo);

            if ($model->countResults <= 0) {
                return $response->withJson(array('success' => false, 'msg' => "E-mail não encontrado"), 404);
            }

            if ($model->countResults > 0 && $model->get("descadastro", 'b')) {
                return $response->withJson(array('success' => false, 'msg' => "E-mail já está descadastrado"), 400);
            }

            // $motivosVO = new MotivosUnsubscribeEmailVO();

            // $motivosModel = new MotivosUnsubscribeEmail();
            // $motivosModel->listarDadosAMF($motivosVO);

            return $response->withJson(array('success' => true, "data" => $model->result), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    public function saveEmailSubscribe(Request $request, Response $response, array $args = null)
    {
        $body = $request->getParsedBody();

        $this->authStore($this->getVal($args, 'lg'), true);

        try {
            $vo = new EmailsVO();
            $vo->codemail = $this->getVal($body, 'codemail');
            $vo->descricao = $this->getVal($body, 'descricao');
            $vo->email = $this->getVal($body, 'email');
            $vo->codgrupoemail = $this->getVal($body, 'codgrupoemail');
            $vo->codmotivounsubscribemail = null;
            $vo->motivounsubscribe = null;
            $vo->bounceheader = null;
            $vo->bouncecode = null;
            $vo->bouncedate = null;
            $vo->bouncemsg = null;
            $vo->bouncesubject = null;
            $vo->descadastro = 'f';

            $model = new Emails();
            $model->insertNewItens($vo);

        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }

        return $response->withJson(array('success' => true, 'msg' => "E-mail cadastrado com sucesso."), 200);
    }

    public function saveEmailUnsubscribe(Request $request, Response $response, array $args = null)
    {
        $body = $request->getParsedBody();

        $this->authStore($this->getVal($args, 'lg'), true);

        $vo = new EmailsVO();
        $vo->codemail = $this->getVal($body, 'codemail');
        $vo->email = $this->getVal($body, 'email');
        $vo->codmotivounsubscribemail = $this->getVal($body, 'codmotivounsubscribemail');
        $vo->motivounsubscribe = $this->getVal($body, 'desc_motivo');
        $vo->descadastro = true;

        $vo->arr_where_field = array("field" => "email", "type" => QueryManager::$tipo_char);

        try {
            $model = new Emails();
            $model->forceFieldsEmpty(false);
            $model->alterarDadosAMF($vo);

            $vo->email = $model->queryManager->getRowByKey("emails", "codemail", $vo->codemail)->get("email");
            $vo->motivounsubscribe = "";

            if ($vo->codmotivounsubscribemail) {
                $vo->motivounsubscribe = ", motivo: " . $model->queryManager->getRowByKey("motivosunsubscribeemail", "codmotivounsubscribemail", $vo->codmotivounsubscribemail)->get("descricao");
            }

            $notificacoes = new Notificacoes();
            $notificacoes->newNotification("O email {$vo->email} solicitou descadastramento{$vo->motivounsubscribe}", "Descadastramento de e-mail");

        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }

        return $response->withJson(array('success' => true, 'msg' => "Seu email {$vo->email} foi removido da lista :("), 200);
    }

}
