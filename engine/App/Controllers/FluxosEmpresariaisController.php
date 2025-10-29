<?php

use Slim\Http\Request;
use Slim\Http\Response;

class FluxosEmpresariaisController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new FluxosEmpresariais();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $totalData = $model->countData($this->setVOForCount($request, new FluxosEmpresariaisVO))[0];
        $total = $totalData->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "descricao"];
        $model->getAll($this->setVO($request, new FluxosEmpresariaisVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
        ]], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new FluxosEmpresariaisVO();
        $vo->codfluxoempresarial = $this->getVal($args, 'id');

        $model = new FluxosEmpresariais();
        $model->getAll($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {
            $vo = $this->prepareVO($this->body, new FluxosEmpresariaisVO);

            $this->validator->addField($vo->descricao, "descricao")->required();
            $this->validator->validateAll();

            $this->validator->validateAllByConfig($vo, "fluxosempresariais", (empty($vo->codfluxoempresarial) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            $model = new FluxosEmpresariais();
            $vo = $model->insertNew($vo);
            $data = array('success' => true, 'msg' => "Registro cadastrado com sucesso.", 'id' => $vo->id);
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
        $vo = new FluxosEmpresariaisVO();
        $vo->codfluxoempresarial = $id;

        $model = new FluxosEmpresariais();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new FluxosEmpresariaisVO();
                $vo->codfluxoempresarial = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new FluxosEmpresariais();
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

                $vo = new FluxosEmpresariaisVO();
                $vo->codfluxoempresarial = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new FluxosEmpresariais();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function getPipeLine(Request $request, Response $response, $args)
    {

        $dadosEstagiosFluxosEmpresariaisVO = new DadosEstagiosFluxosEmpresariaisVO();
        $dadosEstagiosFluxosEmpresariaisVO->modulo = $this->getVal($args, 'modulo'); //lead
        $dadosEstagiosFluxosEmpresariaisVO->codmodulo = (int) $this->getVal($args, 'codmodulo'); //lead

        $dadosEstagiosFluxosEmpresariais = new DadosEstagiosFluxosEmpresariais();
        $dadosEstagiosFluxosEmpresariais->getListData($dadosEstagiosFluxosEmpresariaisVO);

        $fluxosEmpresariaisVO = new FluxosEmpresariaisVO();
        $fluxosEmpresariaisVO->codfluxoempresarial = $dadosEstagiosFluxosEmpresariais->get("codfluxoempresarial");

        $fluxosEmpresariais = new FluxosEmpresariais();
        $fluxosEmpresariais->listarDadosAMF($fluxosEmpresariaisVO);

        //dd($fluxosEmpresariais->result);

        $estagiosFluxosEmpresariaisVO = new EstagiosFluxosEmpresariaisVO();
        $estagiosFluxosEmpresariaisVO->codfluxoempresarial = $dadosEstagiosFluxosEmpresariais->get("codfluxoempresarial");

        $estagiosFluxosEmpresariais = new EstagiosFluxosEmpresariais();
        $estagiosFluxosEmpresariais->listarDadosAMF($estagiosFluxosEmpresariaisVO);

        if (getCounter($estagiosFluxosEmpresariais->result) == 0) {
            throw new SequenceException("Estágio do fluxo não encontrado.");
        }

        $iEstagio = 0;
        foreach ($estagiosFluxosEmpresariais->result as $key => $value) {

            if ($value->codestagiofluxoempresarial == $dadosEstagiosFluxosEmpresariais->get("codestagiofluxoempresarial")) {
                $iEstagio = $key;
            }

        }

        //dd($estagiosFluxosEmpresariais->result, $dadosEstagiosFluxosEmpresariais->get("codestagiofluxoempresarial"), $iEstagio);

        //$dadosEstagiosFluxosEmpresariaisVO->codestagiofluxoempresarial = $dadosEstagiosFluxosEmpresariais->get("codestagiofluxoempresarial");

        // construçao retroativa
        if (getCounter($dadosEstagiosFluxosEmpresariais->result) > 0) {

            $arr_prev = array();
            $i = 1;

            do {

                $dadosEstagiosFluxosEmpresariais = new DadosEstagiosFluxosEmpresariais();
                $dadosEstagiosFluxosEmpresariais->getListData($dadosEstagiosFluxosEmpresariaisVO);

                if (getCounter($dadosEstagiosFluxosEmpresariais->result) > 0) {

                    $arr_prev[$i] = $dadosEstagiosFluxosEmpresariais->result[0];
                    $arr_prev[$i]->ativo = true;
                    //$arr_prev[$i]->progresso = 45;

                    $dadosEstagiosFluxosEmpresariaisVO->modulo = $dadosEstagiosFluxosEmpresariais->get('moduloprev');
                    $dadosEstagiosFluxosEmpresariaisVO->codmodulo = $dadosEstagiosFluxosEmpresariais->get('codmoduloprev');
                    //$dadosEstagiosFluxosEmpresariaisVO->codestagiofluxoempresarial = $estagiosFluxosEmpresariais->getItemNew("codestagiofluxoempresarial", $iEstagio);

                    $a = true;
                    $i++;
                    $iEstagio--;
                    if (empty($dadosEstagiosFluxosEmpresariaisVO->modulo)) {
                        $a = false;
                    }

                } else {
                    $a = false;
                }

            } while ($a);

            //dd($arr_prev);

            krsort($arr_prev);

            $dadosEstagiosFluxosEmpresariaisVO = new DadosEstagiosFluxosEmpresariaisVO();
            $dadosEstagiosFluxosEmpresariaisVO->moduloprev = $this->getVal($args, 'modulo'); //lead
            $dadosEstagiosFluxosEmpresariaisVO->codmoduloprev = (int) $this->getVal($args, 'codmodulo'); //lead

            $arr_next = array();
            $i = 1;
            do {

                $dadosEstagiosFluxosEmpresariais = new DadosEstagiosFluxosEmpresariais();
                $dadosEstagiosFluxosEmpresariais->getListData($dadosEstagiosFluxosEmpresariaisVO);

                if (getCounter($dadosEstagiosFluxosEmpresariais->result) > 0) {

                    $arr_next[$i] = $dadosEstagiosFluxosEmpresariais->result[0];
                    $arr_next[$i]->ativo = true;
                    //$arr_next[$i]->progresso = 83;

                    $dadosEstagiosFluxosEmpresariaisVO->moduloprev = $dadosEstagiosFluxosEmpresariais->get('modulo');
                    $dadosEstagiosFluxosEmpresariaisVO->codmoduloprev = $dadosEstagiosFluxosEmpresariais->get('codmodulo');
                    $a = true;
                    $i++;
                    if (empty($dadosEstagiosFluxosEmpresariaisVO->moduloprev)) {
                        $a = false;
                    }

                } else {
                    $a = false;
                }

            } while ($a);

            $arr_stages = array_merge($arr_prev, $arr_next);

            // $estagiosFluxosEmpresariaisVO = new EstagiosFluxosEmpresariaisVO();
            // $estagiosFluxosEmpresariaisVO->codfluxoempresarial = $fluxosEmpresariaisVO->codfluxoempresarial;

            // $estagiosFluxosEmpresariais = new EstagiosFluxosEmpresariais();
            // $estagiosFluxosEmpresariais->listarDadosAMF($estagiosFluxosEmpresariaisVO);

            // construçao posterior
            for ($i = 0; $i < getCounter($estagiosFluxosEmpresariais->result); $i++) {
                # code...
                $check = false;
                foreach ($arr_stages as $key => $value) {
                    # code...
                    if ($value->codestagiofluxoempresarial == $estagiosFluxosEmpresariais->getItemNew('codestagiofluxoempresarial', $i)) {
                        $check = true;
                        break;
                    }

                }

                if ($check) {
                    continue;
                }

                $estagiosFluxosEmpresariais->result[$i]->codmodulo = 0;
                $estagiosFluxosEmpresariais->result[$i]->modulo = 0;
                $estagiosFluxosEmpresariais->result[$i]->codmoduloprev = 0;
                $estagiosFluxosEmpresariais->result[$i]->moduloprev = 0;
                $estagiosFluxosEmpresariais->result[$i]->ativo = false;
                $estagiosFluxosEmpresariais->result[$i]->progresso = 0;

                array_push($arr_stages, $estagiosFluxosEmpresariais->result[$i]);

            }

            //dd($estagiosFluxosEmpresariais->result);

            $fluxosEmpresariais->result[0]->estagiosfluxoempresarial = $arr_stages;
            return $response->withJson($fluxosEmpresariais->result[0], 200);

        } else {

            $fluxosEmpresariaisVO = new FluxosEmpresariaisVO();
            $fluxosEmpresariaisVO->modulo = $dadosEstagiosFluxosEmpresariaisVO->modulo;

            $fluxosEmpresariais = new FluxosEmpresariais();
            $fluxosEmpresariais->listarDadosAMF($fluxosEmpresariaisVO);

            if (getCounter($fluxosEmpresariais->result) > 0) {
                $fluxosEmpresariais->result[0]->estagiosfluxoempresarial = array();
                return $response->withJson($fluxosEmpresariais->result[0], 200);
            }

            return $response->withJson($fluxosEmpresariais->result, 200);
        }

    }

    public function getPipeLineStage(Request $request, Response $response, $args)
    {

        $estagiosFluxosEmpresariaisVO = new EstagiosFluxosEmpresariaisVO();
        $estagiosFluxosEmpresariaisVO->codestagiofluxoempresarial = (int) $this->getVal($args, 'idestagio'); //lead

        $estagiosFluxosEmpresariais = new EstagiosFluxosEmpresariais();
        $estagiosFluxosEmpresariais->listarDadosAMF($estagiosFluxosEmpresariaisVO);

        $etapasEstagiosFluxosEmpresariaisVO = new EtapasEstagiosFluxosEmpresariaisVO();
        $etapasEstagiosFluxosEmpresariaisVO->codestagiofluxoempresarial = (int) $this->getVal($args, 'idestagio'); //lead

        $etapasEstagiosFluxosEmpresariais = new EtapasEstagiosFluxosEmpresariais();
        $etapasEstagiosFluxosEmpresariais->listarDadosAMF($etapasEstagiosFluxosEmpresariaisVO);

        $dadosEtapasEstagiosFluxosEmpresariaisVO = new DadosEtapasEstagiosFluxosEmpresariaisVO();
        $dadosEtapasEstagiosFluxosEmpresariaisVO->modulo = $this->getVal($args, 'modulo'); //lead
        $dadosEtapasEstagiosFluxosEmpresariaisVO->codmodulo = (int) $this->getVal($args, 'codmodulo'); //lead
        $dadosEtapasEstagiosFluxosEmpresariaisVO->codestagiofluxoempresarial = (int) $this->getVal($args, 'idestagio'); //lead

        $dadosEtapasEstagiosFluxosEmpresariais = new DadosEtapasEstagiosFluxosEmpresariais();
        $dadosEtapasEstagiosFluxosEmpresariais->getListData($dadosEtapasEstagiosFluxosEmpresariaisVO);

        $estagiosFluxosEmpresariais->result[0]->etapasestagiofluxoempresarial = [];

        for ($i = 0; $i < getCounter($etapasEstagiosFluxosEmpresariais->result); $i++) {
            # code...

            $check = false;
            foreach ($dadosEtapasEstagiosFluxosEmpresariais->result as $key => $value) {
                # code...

                if ($etapasEstagiosFluxosEmpresariais->getItemNew('codetapaestagiofluxoempresarial', $i) == $value->codetapaestagiofluxoempresarial) {
                    //dd('achou'.$etapasEstagiosFluxosEmpresariais->getItemNew('codetapaestagiofluxoempresarial', $i).$value->codetapaestagiofluxoempresarial);
                    $check = true;
                    break;

                }
            }

            if ($check) {
                $estagiosFluxosEmpresariais->result[0]->etapasestagiofluxoempresarial[] = $dadosEtapasEstagiosFluxosEmpresariais->result[$i];
            } else {
                $dadosEtapasEstagiosFluxosEmpresariais->result[$i]->valor = false;
                $estagiosFluxosEmpresariais->result[0]->etapasestagiofluxoempresarial[] = $dadosEtapasEstagiosFluxosEmpresariais->result[$i];
            }

        }

        return $response->withJson($estagiosFluxosEmpresariais->result[0], 200);

    }

    public function setPipeLineStage(Request $request, Response $response, $args)
    {

        $this->initControllers($request, $response);

        //dd($this->body["etapasestagiofluxoempresarial"]);

        try {

            $vo = $this->prepareVO($this->body, new EtapasEstagiosFluxosEmpresariaisVO);

            //dd($this->body);

            $arr_etapasestagiofluxoempresarial = $this->body["etapasestagiofluxoempresarial"];

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $dadosEtapasEstagiosFluxosEmpresariaisVO = new DadosEtapasEstagiosFluxosEmpresariaisVO();
            $dadosEtapasEstagiosFluxosEmpresariaisVO->codestagiofluxoempresarial = $vo->codestagiofluxoempresarial;
            $dadosEtapasEstagiosFluxosEmpresariaisVO->codfluxoempresarial = $vo->codfluxoempresarial;
            $dadosEtapasEstagiosFluxosEmpresariaisVO->codmodulo = $this->getVal($this->body, 'codmodulo');
            $dadosEtapasEstagiosFluxosEmpresariaisVO->modulo = $this->getVal($this->body, 'modulo');

            $dadosEtapasEstagiosFluxosEmpresariais = new DadosEtapasEstagiosFluxosEmpresariais();
            $dadosEtapasEstagiosFluxosEmpresariais->removeAllData($dadosEtapasEstagiosFluxosEmpresariaisVO);

            foreach ($arr_etapasestagiofluxoempresarial as $key => $value) {

                $dadosEtapasEstagiosFluxosEmpresariaisVO = new DadosEtapasEstagiosFluxosEmpresariaisVO();
                $dadosEtapasEstagiosFluxosEmpresariaisVO->codfluxoempresarial = $vo->codfluxoempresarial;
                $dadosEtapasEstagiosFluxosEmpresariaisVO->codestagiofluxoempresarial = $this->getVal($value, 'codestagiofluxoempresarial');
                $dadosEtapasEstagiosFluxosEmpresariaisVO->codetapaestagiofluxoempresarial = $this->getVal($value, 'codetapaestagiofluxoempresarial');
                $dadosEtapasEstagiosFluxosEmpresariaisVO->codmodulo = $this->getVal($this->body, 'codmodulo');
                $dadosEtapasEstagiosFluxosEmpresariaisVO->modulo = $this->getVal($this->body, 'modulo');
                $dadosEtapasEstagiosFluxosEmpresariaisVO->valor = $this->getVal($value, 'valor');

                $dadosEtapasEstagiosFluxosEmpresariais = new DadosEtapasEstagiosFluxosEmpresariais();
                $dadosEtapasEstagiosFluxosEmpresariais->inserirDadosAMF($dadosEtapasEstagiosFluxosEmpresariaisVO);

            }

            // calcular progresso
            $dadosEtapasEstagiosFluxosEmpresariaisVO = new DadosEtapasEstagiosFluxosEmpresariaisVO();
            $dadosEtapasEstagiosFluxosEmpresariaisVO->codmodulo = $this->getVal($this->body, 'codmodulo');
            $dadosEtapasEstagiosFluxosEmpresariaisVO->modulo = $this->getVal($this->body, 'modulo');
            $dadosEtapasEstagiosFluxosEmpresariaisVO->codestagiofluxoempresarial = $this->getVal($value, 'codestagiofluxoempresarial');

            $dadosEtapasEstagiosFluxosEmpresariaisChecked = new DadosEtapasEstagiosFluxosEmpresariais();
            $dadosEtapasEstagiosFluxosEmpresariaisChecked->getCheckedToProgress($dadosEtapasEstagiosFluxosEmpresariaisVO);

            $dadosEtapasEstagiosFluxosEmpresariaisTotal = new DadosEtapasEstagiosFluxosEmpresariais();
            $dadosEtapasEstagiosFluxosEmpresariaisTotal->getTotalToProgress($dadosEtapasEstagiosFluxosEmpresariaisVO);

            $checked = getCounter($dadosEtapasEstagiosFluxosEmpresariaisChecked->result);
            $totals = getCounter($dadosEtapasEstagiosFluxosEmpresariaisTotal->result);

            $progress = (int) ceil((100 / $totals) * $checked);

            $dadosEstagiosFluxosEmpresariaisVO = new DadosEstagiosFluxosEmpresariaisVO();
            $dadosEstagiosFluxosEmpresariaisVO->progresso = $progress;
            $dadosEstagiosFluxosEmpresariaisVO->codmodulo = $this->getVal($this->body, 'codmodulo');
            $dadosEstagiosFluxosEmpresariaisVO->modulo = $this->getVal($this->body, 'modulo');
            $dadosEstagiosFluxosEmpresariaisVO->codestagiofluxoempresarial = $this->getVal($value, 'codestagiofluxoempresarial');
            $dadosEstagiosFluxosEmpresariaisVO->codfluxoempresarial = $vo->codfluxoempresarial;

            $dadosEstagiosFluxosEmpresariais = new DadosEstagiosFluxosEmpresariais();
            $dadosEstagiosFluxosEmpresariais->emptyRec = false;
            $dadosEstagiosFluxosEmpresariais->alterarDadosAMF($dadosEstagiosFluxosEmpresariaisVO);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $data = array('success' => true, 'msg' => "Registros Fixados com sucesso.", 'id' => 1);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);

    }

    public function setPipeLineNexStage(Request $request, Response $response, $args)
    {

        $this->initControllers($request, $response);

        //dd($this->body["etapasestagiofluxoempresarial"]);

        try {

            $vo = $this->prepareVO($this->body, new DadosEstagiosFluxosEmpresariaisVO);

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            if ($vo->modulo == 'orcamentovendas') {
                (new FluxosEmpresariais())->newFlowStageForIdForm(1, 3, 'orcamentovendas', $vo->codmodulo, $vo->modulo, $vo->codmodulo);
            }

            if ($vo->modulo == 'pedidovendas') {
                (new FluxosEmpresariais())->newFlowStageForIdForm(3, 12, 'pedidovendas', $vo->codmodulo, $vo->modulo, $vo->codmodulo);
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $data = array('success' => true, 'msg' => "Registros Fixados com sucesso.", 'id' => 1);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);

    }

    // Caracteristicas Produtos
    public function getListEstagios(Request $request, Response $response, $args)
    {
        $vo = new EstagiosFluxosEmpresariaisVO();
        $vo->codfluxoempresarial = $this->getVal($args, 'codfluxoempresarial');
        $vo->addOrder('codestagiofluxoempresarial', 'ASC');

        $model = new EstagiosFluxosEmpresariais();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneEstagio(Request $request, Response $response, $args)
    {
        $vo = new EstagiosFluxosEmpresariaisVO();
        $vo->codfluxoempresarial = $this->getVal($args, 'codfluxoempresarial');
        $vo->codestagiofluxoempresarial = $this->getVal($args, 'id');

        $vo->mandatoryProp(array("codestagiofluxoempresarial"));

        $model = new EstagiosFluxosEmpresariais();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveEstagio(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $estagiosFluxosEmpresariaisVO = $this->prepareVO($body, new EstagiosFluxosEmpresariaisVO);

            $model = new EstagiosFluxosEmpresariais();
            $vo = $model->insertNew($estagiosFluxosEmpresariaisVO);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'id' => $vo->id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeEstagio(Request $request, Response $response, $args)
    {
        try {
            $vo = new EstagiosFluxosEmpresariaisVO();
            $vo->codestagiofluxoempresarial = $this->getVal($args, 'id');

            $model = new EstagiosFluxosEmpresariais();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiEstagios(Request $request, Response $response, $args)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new EstagiosFluxosEmpresariaisVO();
                $vo->codestagiofluxoempresarial = $this->getVal($item, 'codestagiofluxoempresarial');

                $model = new EstagiosFluxosEmpresariais();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function getListEtapaEstagios(Request $request, Response $response, $args)
    {
        $vo = new EtapasEstagiosFluxosEmpresariaisVO();
        $vo->codestagiofluxoempresarial = $this->getVal($args, 'codestagiofluxoempresarial');
        $vo->addOrder('codetapaestagiofluxoempresarial', 'ASC');

        $model = new EtapasEstagiosFluxosEmpresariais();
        $model->getAll($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneEtapaEstagio(Request $request, Response $response, $args)
    {
        $vo = new EtapasEstagiosFluxosEmpresariaisVO();
        $vo->codestagiofluxoempresarial = $this->getVal($args, 'codestagiofluxoempresarial');
        $vo->codetapaestagiofluxoempresarial = $this->getVal($args, 'id');

        $vo->mandatoryProp(array("codetapaestagiofluxoempresarial"));

        $model = new EtapasEstagiosFluxosEmpresariais();
        $model->getAll($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveEtapaEstagio(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new EtapasEstagiosFluxosEmpresariais();
            $vo = $model->insertNew($this->prepareVO($body, new EtapasEstagiosFluxosEmpresariaisVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.");
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeEtapaEstagio(Request $request, Response $response, $args)
    {
        try {
            $vo = new EtapasEstagiosFluxosEmpresariaisVO();
            $vo->codetapaestagiofluxoempresarial = $this->getVal($args, 'id');

            $model = new EtapasEstagiosFluxosEmpresariais();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiEtapaEstagios(Request $request, Response $response, $args)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            
            try {
                $vo = new EtapasEstagiosFluxosEmpresariaisVO();
                $vo->codetapaestagiofluxoempresarial = $this->getVal($item, 'codetapaestagiofluxoempresarial');

                $model = new EtapasEstagiosFluxosEmpresariais();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

}
