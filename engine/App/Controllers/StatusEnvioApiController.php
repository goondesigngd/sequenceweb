<?php

use Slim\Http\Request;
use Slim\Http\Response;

class StatusEnvioApiController extends Controller {

    // MÉTODOS SEQUENCE ANGULAR
    public function get(Request $request, Response $response, $args = null) {
        $model = new StatusEnviosApi();
        $model->listarDadosAMF($this->setVO($request, new StatusEnviosApiVO));

        return $response->withJson(["result" => $model->result[0], "pages" => 0], 200);
    }

}
