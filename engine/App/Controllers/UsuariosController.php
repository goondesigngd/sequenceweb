<?php

use Slim\Http\Request;
use Slim\Http\Response;

class UsuariosController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new Usuarios();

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
        $vo = new UsuariosVO();
        $vo->codusuario = $this->getVal($args, 'id');

        $model = new Usuarios();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $vo = $this->prepareVO($body, new UsuariosVO);

            // Define se irá fazer o boot das permissões por grupo (apenas no insert)
            $bootByGrupo = empty($vo->codusuario);

            $model = new Usuarios();
            $vo->codusuario = $model->insertNewUsers($vo);

            if ($bootByGrupo) {
                $model->updateUserPermissionsByGroup($vo);
            } else {
                // Se não for insert, atualiza com as permissões selecionadas
                $permissoesVO = new PermissoesVO();
                $permissoesVO->codusuario = $vo->codusuario;
                $permissoesModel = new Permissoes();
                $permissoesModel->excluirPorUsuario($permissoesVO);
                // $permissoesModel->deletarDadosAMF($permissoesVO);

                foreach ($body["permissoes"] as $idPermissao) {
                    $permissoesVO = new PermissoesVO();
                    $permissoesVO->codusuario = $vo->codusuario;
                    $permissoesVO->permissao = $idPermissao;
                    $permissoesVO->modulo = null;

                    $permissoesModel = new Permissoes();
                    $permissoesModel->insertUserPermissions($permissoesVO);
                }
            }

            $data = array('success' => true, 'msg' => "Usuários cadastrado com sucesso.", 'id' => $vo->codusuario);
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

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new UsuariosVO();
                $vo->codusuario = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Usuarios();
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

                $vo = new UsuariosVO();
                $vo->codusuario = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Usuarios();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function clonar(Request $request, Response $response)
    {

        $body = $request->getParsedBody();

        try {
            $vo = new UsuariosVO();
            $vo->codusuario = $this->getVal($body, 'codusuario');

            $model = new Usuarios();
            $model->clonar($vo);

            $data = array('success' => true, 'msg' => "Usuário clonado com sucesso.");
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function getUserPermissions(Request $request, Response $response, $args)
    {
        $vo = new PermissoesVO();
        $vo->codusuario = $this->getVal($args, 'id');

        $model = new Permissoes();
        $model->listarDadosAMF($vo);

        return $response->withJson(["result" => $model->result], 200);
    }

    public function getPermissions(Request $request, Response $response)
    {
        $model = new PermissoesSistema();
        $model->listarDadosAMF(new PermissoesSistemaVO());
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getPermission(Request $request, Response $response, $args)
    {
        $vo = new PermissoesSistemaVO();
        $vo->codpermissaosistema = $this->getVal($args, 'id');

        $model = new PermissoesSistema();
        $model->listarDadosAMF($vo);

        return $response->withJson(["result" => $model->result], 200);
    }

    private function removeItem($id)
    {
        $vo = new UsuariosVO();
        $vo->codusuario = $id;

        $model = new Usuarios();
        $model->excluir($vo);
    }

    public function createVO($request, $limit = null)
    {
        $vo = new UsuariosVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "nome", "usuario", "ultimoacesso"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("id");
        }

        if (!is_null($request->getParam("typeorder")) && in_array($request->getParam("typeorder"), ["asc", "desc"])) {
            $vo->typeorder = $request->getParam("typeorder");
        } else {
            $vo->typeorder = "asc";
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codusuario = $request->getParam("id");
        }

        if (!is_null($request->getParam("nome"))) {
            $vo->nome = $request->getParam("nome");
        }

        if (!is_null($request->getParam("usuario"))) {
            $vo->usuario = $request->getParam("usuario");
        }

        if (!is_null($request->getParam("coddepartamentousuario"))) {
            $vo->coddepartamentousuario = $request->getParam("coddepartamentousuario");
        }

        if (!is_null($request->getParam("codgrupousuario"))) {
            $vo->codgrupousuario = $request->getParam("codgrupousuario");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }

        return $vo;
    }

    public function changePassword(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new Usuarios();
            $id = $model->insertNewUsers($this->prepareVO($body, new UsuariosVO));
            $data = array('success' => true, 'msg' => "Usuários cadastrado com sucesso.", 'id' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    /* metodo antigo para uso do site */
    public function checkValidation(Request $request, Response $response)
    {

        try {

            $this->initApiValidations($request, $response);

            /**
             * Abre conexao mediante autorizacao de loja
             */
            $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

            $usuariosVO = new UsuariosVO();
            $usuariosVO->usuario = $this->getObjectElementByProperty($this->json_parsed->filter_params, "usuario");
            $usuariosVO->senha = $this->getObjectElementByProperty($this->json_parsed->filter_params, "senha");

            if (empty($usuariosVO->usuario)) {
                throw new SequenceException("O usuário não informado.");
            }

            if (empty($usuariosVO->senha)) {
                throw new SequenceException("O senha não inforada.");
            }

            $usuariosVO->senha = $this->encrypt($usuariosVO->senha);

            /* USADO PARA BUSCA AVANÇADA */
            $model = new Usuarios();
            $model->validateAccess($usuariosVO);

            if (empty($model->result)) {
                throw new SequenceException("Usuário não identificado.");
            }

            $this->data = $this->paginations($model->result);
            $this->data = $this->getDataResponseClient($this->data);

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);
        }

        return $response->withJson($this->data, 200);

    }

    public function getAvatar(Request $request, Response $response, $args)
    {

        $fotosCadastrosVO = new FotosCadastrosVO();
        $fotosCadastrosVO->codusuario = (int) $this->getVal($args, 'id');
        $fotosCadastros = new FotosCadastros();
        $fotosCadastros->listToServices($fotosCadastrosVO);

        if (getCounter($fotosCadastros->result) > 0) {
            if (!empty($fotosCadastros->result[0]->fotogd)) {
                $arr = explode(".", $fotosCadastros->result[0]->fotogd);
                $fotosCadastros->result[0]->extension = $arr[getCounter($arr) - 1];
                return $response->withJson($fotosCadastros->result[0], 200);
            }
        }

        return $response->withJson(array(), 200);

    }

    public function removeAvatar(Request $request, Response $response, $args)
    {
        try {

            $vo = new FotosCadastrosVO();
            $vo->codusuario = $this->getVal($args, 'id');

            (new FotosCadastros())->excluirFotosPorGrupo($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function insertAvatar(Request $request, Response $response, $args)
    {
        try {
            $body = $request->getParsedBody();

            $usuariosVO = new UsuariosVO();
            $usuariosVO->codusuario = $this->getVal($args, 'id');

            // Ajusta o Array de Imagens Upadas
            $arrFiles = [];
            for ($i = 0; $i < getCounter($_FILES['avatarInput']["tmp_name"]); $i++) {
                $arrFiles[$i]["tmp_name"] = $_FILES['avatarInput']["tmp_name"][$i];
                $arrFiles[$i]["name"] = $_FILES['avatarInput']["name"][$i];
                $arrFiles[$i]["size"] = $_FILES['avatarInput']["size"][$i];
                $arrFiles[$i]["error"] = $_FILES['avatarInput']["error"][$i];
            }

            // Percorre o Array
            foreach ($arrFiles as $file) {
                $_FILES['avatarInput'] = $file;

                $obFotoCadastrosVO = new FotosCadastrosVO();
                $obFotoCadastrosVO->codusuario = $this->getVal($args, 'id');

                $obFotosCadastros = new FotosCadastros();
                $obImag = new Imagens('avatarInput', null, 95);

                $obImag->carregaImagem(200, '_pq_' . $obFotoCadastrosVO->codusuario, DIRFOTOS, ConexaoPadrao::getSchema());
                $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                $obImag->carregaImagem(600, '_gd_' . $obFotoCadastrosVO->codusuario, DIRFOTOS, ConexaoPadrao::getSchema());
                $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                $obFotoCadastrosVO->nome = $obImag->getName();
                $obFotoCadastrosVO->title = $obImag->getTitle();
                $obFotosCadastros->cadastraImgAvatar($obFotoCadastrosVO);

                break;
            }

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (Exception $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function enableDarkMode(Request $request, Response $response, $args = null)
    {
        try {

            $vo = new UsuariosVO();
            $vo->codusuario = $this->getVal($args, "id");
            $vo->darkmode = "t";

            $model = new Usuarios();
            $model->forceFieldsEmpty();
            $model->toggleDarkMode($vo);

        } catch (SequenceException $e) {
            return $response->withJson(['msg' => $e->getMessage()], 400);
        }

        return $response->withJson(['msg' => "Dark mode ativado com sucesso."], 200);
    }

    public function disableDarkMode(Request $request, Response $response, $args = null)
    {
        try {

            $vo = new UsuariosVO();
            $vo->codusuario = $this->getVal($args, "id");
            $vo->darkmode = "f";

            $model = new Usuarios();
            $model->forceFieldsEmpty();
            $model->toggleDarkMode($vo);

        } catch (SequenceException $e) {
            return $response->withJson(['msg' => $e->getMessage()], 400);
        }

        return $response->withJson(['msg' => "Dark mode inativado com sucesso."], 200);
    }
}
