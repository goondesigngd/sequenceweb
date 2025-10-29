<?php

use Slim\Http\Request;
use Slim\Http\Response;

class LoginController extends Controller
{

    /* acesso a tela de login do sistema */
    public function form(Request $request, Response $response)
    {

        $this->addMeta("title", "Login Sequence web");

        $meta = $this->getMeta();

        if (get_session_login()) {

            return $response->withHeader('Location', url_redirect("admin/dashboard"));

        }

        return view('login', array("meta" => $this->getMeta()));

    }

    /**
     * Validacao do acesso do usuario
     */
    public function auth($request, $response)
    {

        $body = $request->getParsedBody();

        /**
         * Atribuindo valores ao aobjeto VO
         */

        try {

            $this->authStore($this->getVal($body, 'store'));

            $loginVO = new LoginVO();
            $loginVO->codlojamain = $this->getVal($body, 'store');
            $loginVO->usuario = $this->getVal($body, 'user');
            //$loginVO->senha = $this->getVal($body, 'password');
            $loginVO->senha = $this->encrypt($this->getVal($body, 'password'));
            $loginVO->remember = !empty($this->getVal($body, 'remember'));

            $login = new Login();

            if ($login->validateAccess($loginVO)) {
                $this->data = $this->getDataResponseClient($this->data, "Bem vindo ao Sequence Web");
            } else {
                throw new SequenceException("Não foi possível acessar o Sequence");
            }

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    /* logout sistema*/
    public function logout($request, $response)
    {

        $this->dropSessionLogin();

        return $response->withHeader('Location', url_redirect("login"));

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function login($request, $response)
    {

        $this->initControllers($request, $response);

        try {

            $loginVO = new LoginVO();
            $loginVO->codlojamain = $this->getVal($this->body, 'store');
            $loginVO->usuario = $this->getVal($this->body, 'user');
            $loginVO->senha = ($this->getVal($this->body, 'password'));
            $loginVO->senha = $this->encrypt($loginVO->senha);

            //throw new SequenceException($loginVO->senha);

            $login = new Login();
            $user = $login->validateAccess($loginVO);

            if ($user) {
                $data = new \stdClass();

                foreach ($user as $u) {

                    $data->razao = $u->razao;
                    $data->usuario = $u->usuario;
                    $data->ultimoacesso = $u->ultimoacesso;
                    $data->codlojamain = $u->codlojamain;
                    $data->codlojausuario = $u->codlojausuario;
                    $data->codusuario = $u->codusuario;
                    $data->codcliente = $u->codcadastro;
                    $data->cliente = $u->cliente;
                    $data->codcolaboradorpadrao = $u->codcolaboradorpadrao;
                    $data->codfornecedor = $u->codfornecedor;
                    $data->codfuncionario = $u->codfuncionario;
                    $data->codtransportadora = $u->codtransportadora;
                    $data->fornecedor = $u->fornecedor;
                    $data->darkmode = $u->darkmode;
                    $data->lg = base64_encode($u->codlojamain);
                    $data->schema = $u->schemabd;
                    $data->email = $u->email;
                    $data->uploadmaxfilesize = $this->return_bytes(ini_get("upload_max_filesize"));

                    if ((int) $u->totalpermissoes == 0) {
                        throw new SequenceException("Usuário sem permissão suficiente para acesso.");
                    }

                    //dd($data);
                    //$data->token = '123456';

                    /* Dados do banco */
                    //$data->servidorbd =    $u -> servidorbd;
                    //$data -> banco = $u-> banco;
                    //$data -> usuariobd = $u -> usuariobd;
                    //$data -> senhabd = $u -> senha;
                    //$data -> schemabd = $u-> schemabd;
                    //$data -> portabd = $u -> portabd;
                    //$data -> currentip = $u->currentip;

                }

                return $response->withJson(["success" => true, "data" => $data], 200);

            } else {
                return $response->withJson(["success" => false, "message" => "Não foi possível fazer a autenticação", "msg" => "Não foi possível fazer a autenticação"], 403);
            }

        } catch (SequenceException $e) {
            switch ($e->getMessage()) {
                case "Usuário não localizado no banco da loja":
                    return $response->withJson(["success" => false, "message" => "Login ou senha incorretos", "msg" => "Login ou senha incorretos"], 403);
                default:
                    return $response->withJson(["success" => false, "message" => $e->getMessage(), "msg" => $e->getMessage()], 500);

            }
        }

        return $response->withJson(["success" => false, "message" => "Erro desconhecido", "msg" => "Erro desconhecido"], 500);
    }
    //
    // Recuperar Senha - WP
    //
    public function recuperarSenha($request, $response)
    {
        $this->initControllers($request, $response);

        try {

            $usuariosVO = new RecoverUserPasswordVO();
            $usuariosVO->codlojamain = $this->getVal($this->body, 'store');
            $usuariosVO->usuario = $this->getVal($this->body, 'user');
            $result = new RecoverUserPassword();

            if ($result->listarDadosAMF($usuariosVO)) {
                return $response->withJson(["success" => true, "message" => "Solicitação enviada!", "msg" => "Solicitação enviada!"], 200);
            }

        } catch (SequenceException $e) {
            switch ($e->getMessage()) {
                case "Usuário não localizado no banco da loja":
                    return $response->withJson(["success" => false, "message" => "Login ou senha incorretos", "msg" => "Login ou senha incorretos"], 403);
                default:
                    return $response->withJson(["success" => false, "message" => $e->getMessage(), "msg" => $e->getMessage()], 500);

            }
        }
    }

}
