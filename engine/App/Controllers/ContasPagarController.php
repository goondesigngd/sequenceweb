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

class ContasPagarController extends Controller
{

    /**
     * Recepciona dados do formulário para insert ou update para fornecedor INTERNO
     * */
    public function save(Request $request, Response $response)
    {

        $this->initControllers($request, $response);

        /**
         * Atribuindo valores ao aobjeto VO
         */
        try {

            $model = new ContasPagar();

            $model->insertNewBlock($this->prepareVO($this->body, new ContasPagarVO));

            return $response->withJson($this->arrMsgSuccess);

        } catch (SequenceException $e) {

            $this->arrMsgSuccess['success'] = false;
            $this->arrMsgSuccess['msg'] = $e->getMessage();

            return $response->withJson($this->arrMsgSuccess, 400);

        }

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $model = new ContasPagar();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $totalData = $model->countData($this->createVO($request))[0];
        $total = $totalData->count;
        $pages = ceil($total / $this->total_rows);

        $model->getAll($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
            "valorcontatotal" => $totalData->valorcontatotal,
            "valorpagototal" => $totalData->valorpagototal,
            "valorsaldototal" => $totalData->valorsaldototal
        ]], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $vo = new ContasPagarFilterVO();
        $vo->codcontapagar = $this->getVal($args, 'id');

        $model = new ContasPagar();
        $model->getAll($vo);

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

                $vo = new ContasPagarVO();
                $vo->codcontapagar = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new ContasPagar();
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

                $vo = new ContasPagarVO();
                $vo->codcontapagar = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new ContasPagar();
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
        $vo = new ContasPagarFilterVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "numero", "parcela"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("cp.posicao");
            $vo->addOrder("cp.vencimento");
        }

        if (!is_null($request->getParam("documento"))) {
            $vo->documento = $request->getParam("documento");
        }

        if (!is_null($request->getParam("parcela"))) {
            $vo->parcela = $request->getParam("parcela");
        }

        if (!is_null($request->getParam("posicao"))) {
            $vo->posicao = $request->getParam("posicao");
        }

        if (!is_null($request->getParam("codloja"))) {
            $vo->codloja = $request->getParam("codloja");
        }

        if (!is_null($request->getParam("codplanoconta"))) {
            $vo->codplanoconta = $request->getParam("codplanoconta");
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codcontapagar = $request->getParam("id");
        }

        if (!is_null($request->getParam("codfornecedor"))) {
            $vo->codfornecedor = $request->getParam("codfornecedor");
        }

        if (!is_null($request->getParam("emissaoinicial"))) {
            $vo->emissaoinicial = $request->getParam("emissaoinicial");
        }

        if (!is_null($request->getParam("emissaofinal"))) {
            $vo->emissaofinal = $request->getParam("emissaofinal");
        }

        if (!is_null($request->getParam("vencimentoinicial"))) {
            $vo->vencimentoinicial = $request->getParam("vencimentoinicial");
        }

        if (!is_null($request->getParam("vencimentofinal"))) {
            $vo->vencimentofinal = $request->getParam("vencimentofinal");
        }

        if (!is_null($request->getParam("pagamentoinicial"))) {
            $vo->pagamentoinicial = $request->getParam("pagamentoinicial");
        }

        if (!is_null($request->getParam("pagamentofinal"))) {
            $vo->pagamentofinal = $request->getParam("pagamentofinal");
        }

        if (!is_null($request->getParam("seek"))) {
            $vo->seek = $request->getParam("seek");
        }

        return $vo;
    }

    private function removeItem($id)
    {
        $vo = new ContasPagarVO();
        $vo->codcontapagar = $id;

        $modal = new ContasPagar();
        $modal->excluir($vo);
    }

    // Itens
    public function getListLancamentos(Request $request, Response $response, $args)
    {
        $vo = new LancamentosVO();
        $vo->codmodulo = $this->getVal($args, 'codmodulo');
        $vo->modulo = Lancamentos::MODULO_CONTAS_PAGAR;

        $model = new Lancamentos();
        $model->listToContas($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function saveLancamentos(Request $request, Response $response)
    {

        try {

            $vo = $this->prepareVO($request->getParsedBody(), new LancamentosVO);
            $vo->modulo = Lancamentos::MODULO_CONTAS_PAGAR;
            $vo->lote = Lancamentos::LOTE_AUTOMATICO;

            $model = new Lancamentos();
            $model->insertNewBlock($vo);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.");
            return $response->withJson($data, 200);

        } catch (SequenceException $e) {

            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

    }

    public function duplicate(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        try {
            $duplicaContaVO = $this->prepareVO($this->body, new DuplicaContaVO);

            $vo = new ContasPagarFilterVO();
            $vo->codcontapagar = $this->getVal($args,'id');

            $model = new ContasPagar();
            $model->getAll($vo);

            $duplicaContaVO->contaVO = $this->prepareVO($model->result[0], new ContasPagarVO);

            $modelDuplicaConta = new DuplicaConta();
            $modelDuplicaConta->inserirDadosAMF($duplicaContaVO);

            $data = array('success' => true, 'msg' => "Conta duplicada com sucesso.");
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    /**
     * Lista de produtos para API Angular
     */
    public function exportPlan(Request $request, Response $response, array $args = null)
    {

        try {

            $this->initApiValidations($request, $response, false);

            $vo = $this->prepareVO($this->json_parsed->filter_params, new ContasPagarFilterVO);

            $model = new ContasPagar();
            $model->listToDownloadPlan($vo);

            if ($model->countResults == 0) {
                throw new SequenceException("Não há registros para esta loja.");
            }

            return $this->getExcel($model->result, "contas-pagar-sequenceweb-emp-{$this->lojaMain()}-loja-{$vo->codloja}.xls", "Contas Pagar Sequence Web", "Contas Pagar Sequence Web");

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);
        }

        return $response->withJson($this->data, 200);

    }

}
