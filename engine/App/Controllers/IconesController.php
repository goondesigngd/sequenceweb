<?php

use Slim\Http\Request;
use Slim\Http\Response;

class IconesController extends Controller {

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $model = new Icones();

        $icones = $model->listarDadosAMF();

        if (!is_null($request->getParam("name"))) {
            $icones = $this->filterBusca($request->getParam("name"), $icones);
        }

        if (!is_null($request->getParam("pag"))) {
            $result = array_chunk($icones, 10);
            $pages = getCounter($result);
            $result = $result[($request->getParam("pag") - 1)];
        } else {
            $result = $icones;
            $pages = 1;
        }

        return $response->withJson(["result" => $result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null) {
        $model = new Icones();

        $icones = $model->listarDadosAMF();

        foreach($icones as $icone) {
            if($icone->name == $this->getVal($args,'name')) {
                return $response->withJson($icone, 200);
            }
        }

        return $response->withJson(["result" => null], 404);
    }

    private function filterBusca($name, $icones) {
        $arr = [];

        foreach($icones as $icone) {
            if(strstr($icone->name, $name)) {
                array_push($arr, $icone);
            }
        }

        return $arr;
    }

}
