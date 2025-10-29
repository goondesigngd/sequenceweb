<?php

use Slim\Http\Request;
use Slim\Http\Response;

class EtapasMotivosTicketsAtendimentosController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {

        $model = new EtapasMotivosTicketsAtendimentos();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $vo = $this->prepareVO($request, new EtapasMotivosTicketsAtendimentosVO);
        //$vo->codmotivoticketatendimento = $this->getVal($args, 'id');
        //$vo->mandatoryProp(["codmotivoticketatendimento"]);

        $total = $model->countData($vo)[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->getAll($vo, $this->total_rows);

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

}
