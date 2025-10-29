<?php

use Slim\Http\Request;
use Slim\Http\Response;

class QueryExecuteController extends Controller {

    public function getList(Request $request, Response $response, $args = null) {
        $vo = new QueryExecuteVO();
        $vo->query = $request->getParam("query");
        
        $model = new QueryExecute();
        $model->listarDadosAMF($vo);

        return $response->withJson(["result" => $model->result], 200);
    }
    
}
