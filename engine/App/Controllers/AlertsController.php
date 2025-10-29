<?php

use Slim\Http\Request;
use Slim\Http\Response;

class AlertsController extends Controller
{

    public function get(Request $request, Response $response, $args = null)
    {

        $path = __DIR__ . "/../../alerts.txt";

        if (file_exists($path)) {
            return $response->withJson(["result" => explode("\n", file_get_contents($path))], 200);
        }

        return $response->withJson(["result" => ""], 200);

    }

}
