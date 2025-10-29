<?php

use Slim\Http\Request;
use Slim\Http\Response;

class GruposUsuariosController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new GruposUsuarios();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new GruposUsuarioVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "descricao"];
        $model->listarDadosAMF($this->setVO($request, new GruposUsuarioVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new GruposUsuarioVO();
        $vo->codgrupousuario = $this->getVal($args, 'id');

        $model = new GruposUsuarios();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {
            $vo = $this->prepareVO($this->body, new GruposUsuarioVO);

            $this->validator->addField($vo->descricao, "Descrição")->required();
            $this->validator->validateAll();

            $model = new GruposUsuarios();
            $vo->codgrupousuario = $model->insertNew($vo);

            $concessoesVO = new ConcessoesPermissoesGrupoUsuarioVO();
            $concessoesVO->codgrupousuario = $vo->codgrupousuario;

            $concessoesModel = new ConcessoesPermissoesGrupoUsuario();
            $concessoesModel->excluirPorGrupoUsuario($concessoesVO);

            foreach ($this->body["permissoes"] as $idPermissao) {
                $concessoesVO = new ConcessoesPermissoesGrupoUsuarioVO();
                $concessoesVO->codgrupousuario = $vo->codgrupousuario;
                $concessoesVO->codpermissaosistema = $idPermissao;

                $concessoesModel = new ConcessoesPermissoesGrupoUsuario();
                $concessoesModel->insertGroupPermissions($concessoesVO);
            }

            if ($vo->updateuserpermissions) {
                $usuariosVO = new UsuariosVO();
                $usuariosVO->codgrupousuario = $vo->codgrupousuario;
                $usuariosModel = new Usuarios();
                $usuariosModel->listarDadosAMF($usuariosVO);

                foreach ($usuariosModel->result as $usuario) {
                    $usuariosVO = new UsuariosVO();
                    $usuariosVO->codgrupousuario = $vo->codgrupousuario;
                    $usuariosVO->codusuario = $usuario->codusuario;
                    $usuariosModel = new Usuarios();
                    $usuariosModel->updateUserPermissionsByGroup($usuariosVO);
                }
            }

            $data = array('success' => true, 'msg' => "Grupo cadastrado com sucesso.", 'id' => $vo->codgrupousuario);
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

    private function removeItem($id)
    {
        $vo = new GruposUsuarioVO();
        $vo->codgrupousuario = $id;

        $model = new GruposUsuarios();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new GruposUsuarioVO();
                $vo->codgrupousuario = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new GruposUsuarios();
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

                $vo = new GruposUsuarioVO();
                $vo->codgrupousuario = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new GruposUsuarios();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function getGroupPermissions(Request $request, Response $response, $args)
    {
        $vo = new ConcessoesPermissoesGrupoUsuarioVO();
        $vo->codgrupousuario = $this->getVal($args, 'id');

        $model = new ConcessoesPermissoesGrupoUsuario();
        $model->listarDadosAMF($vo);

        return $response->withJson(["result" => $model->result], 200);
    }
    //
    // Import Plan - WP
    //
    public function importPlan(Request $request, Response $response, $args)
    {
        try {

            $file = $request->getUploadedFiles();

            if (in_array($file["permissoesUploaderInput"][0]->getClientMediaType(), ["application/octet-stream", "application/vnd.ms-excel"])) {

                $arrayExcel = (new ExcelImportClass($file["permissoesUploaderInput"][0]->file, 1))->getRows();

                $obQuery = new QueryManager();
                $obQuery->strartTransaction(__METHOD__);

                $vo = new ConcessoesPermissoesGrupoUsuarioVO();
                $vo->codgrupousuario = $this->getVal($args, 'id');

                $model = new ConcessoesPermissoesGrupoUsuario();
                $model->excluirPorGrupoUsuario($vo);

                for ($i = 0; $i < (getCounter($arrayExcel) + 1); $i++) {

                    /**
                     * Inicia do indice 1 pois o ZERO é o cabeçalho
                     */
                    if ($i > 1) {

                        $vo = new ConcessoesPermissoesGrupoUsuarioVO();

                        foreach ($arrayExcel[1] as $key => $value) {

                            if (!empty($value)) {
                                $vo->$value = $arrayExcel[$i][$key];
                            }
                        }

                        $vo->codgrupousuario = $this->getVal($args, 'id');

                        if (empty($vo->codpermissaosistema)) {
                            continue;
                        }

                        if (empty($vo->codgrupousuario)) {
                            throw new SequenceException("Coluna 'codgrupousuario' não informada para linha {$i} da planilha. ");
                        }

                        if (empty($vo->codpermissaosistema)) {
                            throw new SequenceException("Coluna 'codpermissaosistema' não informada para linha {$i} da planilha. ");
                        }

                        //dd($vo);

                        //$vo->codconcessaopermissaogrupousuario = $model->insertDados($vo)->proximocodigo;

                        $model = new ConcessoesPermissoesGrupoUsuario();
                        $model->insertDados($vo);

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
    //
    // Export Planilha - WP
    //
    public function exportPlan(Request $request, Response $response, array $args = null)
    {
        try {

            $this->initApiValidations($request, $response, false);

            $vo = new ConcessoesPermissoesGrupoUsuarioVO();
            $vo->codgrupousuario = $this->getVal($args, 'id');

            $model = new ConcessoesPermissoesGrupoUsuario();
            $model->listarDadosAMF($vo);

            if ($model->countResults == 0) {
                $model->result = [
                    0 => ["codconcessaopermissaogrupousuario" => "", "codpermissaosistema" => "", "codgrupousuario" => "", "permissao" => ""],
                ];
            }

            return $this->getExcel($model->result, "Permissoes-Grupo-{$vo->codgrupousuario}.xls", "Permissoes Grupo Sequence Web", "Permissoes Grupo Sequence Web");

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);
        }

        return $response->withJson($this->data, 200);

    }

}
