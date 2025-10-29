<?php

use Slim\Http\Request;
use Slim\Http\Response;

class DashboardMetodosController extends Controller {

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $metodos = $this->getArrayMetodos();

        if (!is_null($request->getParam("name"))) {
            $metodos = $this->filterBusca($request->getParam("name"), $metodos);
        }

        if (!is_null($request->getParam("pag"))) {
            $result = array_chunk($metodos, 10);
            $pages = getCounter($result);
            $result = $result[($request->getParam("pag") - 1)];
        } else {
            $result = $metodos;
            $pages = 1;
        }

        return $response->withJson(["result" => $result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null) {
        $metodos = $this->getArrayMetodos();

        foreach($metodos as $metodo) {
            if($metodo->name == $this->getVal($args,'name')) {
                return $response->withJson($metodo, 200);
            }
        }

        return $response->withJson(["result" => null], 404);
    }

    private function filterBusca($name, $metodos) {
        $arr = [];

        foreach($metodos as $metodo) {
            if(strstr($metodo->name, $name)) {
                array_push($arr, $metodo);
            }
        }

        return $arr;
    }

    private function getArrayMetodos() {
        $listaMetodos = get_class_methods("DashboardMetodos");
        $metodos = [];

        foreach($listaMetodos as $metodo) {
            $m = new stdClass();
            $m->name = $metodo;
            array_push($metodos, $m);
        }

        return $metodos;
    }

}
