<?php

use Slim\Http\Request;
use Slim\Http\Response;

class SequenceCustomApiController extends Controller
{

    public function getToApi(Request $request, Response $response, $args)
    {

        $this->initControllers($request, $response);
        
        try {


            $func = (new FuncoesUsuario())->getUserFunction($this->getVal($args,'funcname'));

            if (empty($func)) {
                throw new SequenceException("Funcão não encontrada para get");
            }

            $data = [];
            $resp = null;

            eval("{$func};");

            return $resp;
        
        } catch (SequenceException $e) {            
            return $response->withJson(['msg' => $e->getMessage()], 400);
        }
    }


    public function postToApi(Request $request, Response $response, $args)
    {
        
        $this->initControllers($request, $response);

        try {


            $func = (new FuncoesUsuario())->getUserFunction($this->getVal($args,'funcname'));
            
            if (empty($func)) {
                throw new SequenceException("Funcão não encontrada para post");
            }

            $data = [];
            $resp = null;
    
            eval("{$func};");

            return $resp;

        } catch (SequenceException $e) {            
            return $response->withJson($e->getMessage(), 400);
        }

    }


    public function getWebhookToApi(Request $request, Response $response, $args)
    {

        $this->initControllers($request, $response);
        
        try {

            $func = (new FuncoesUsuario())->getUserFunction($this->getVal($args,'funcname'));

            if (empty($func)) {
                throw new SequenceException("Funcão não encontrada para webhook");
            }

            $data = [];
            $resp = null;

            eval("{$func};");

            return $resp;
        
        } catch (SequenceException $e) {            
            return $response->withJson(['msg' => $e->getMessage()], 400);
        }
    }

    public function postWebhookToApi(Request $request, Response $response, $args)
    {

        $this->initControllers($request, $response);
        
        try {

            $func = (new FuncoesUsuario())->getUserFunction($this->getVal($args,'funcname'));

            if (empty($func)) {
                throw new SequenceException("Funcão não encontrada para webhook");
            }

            $data = [];
            $resp = null;

            eval("{$func};");

            return $resp;
        
        } catch (SequenceException $e) {            
            return $response->withJson(['msg' => $e->getMessage()], 400);
        }
    }


}
