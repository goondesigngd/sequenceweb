<?php

namespace Marketplaces\libs\Bling;

class Product
{

    private $request;

    public function __construct($token)
    {
        $this->request = new Request($token);
    }

    public function getOne()
    {
        return $this->request->execute("https://bling.com.br/Api/v2/produto/" . $id . "/json", "GET", ["estoque" => "S"]);
    }

    public function save($id, $xml)
    {
        return $this->request->execute("https://bling.com.br/Api/v2/produto/" . $id . "/json", "POST", ["xml" => $xml]);
    }

    public function checkErrorsAPI(\stdClass $retorno, $additional_text = null)
    {
        return $this->request->checkErrorsAPI($retorno, $additional_text);
    }

    public function checkIfInativeProd($retorno)
    {
        if (isset($retorno->erros)) {

            // Registro
            // 99    Sistema em manutenção
            // 35    Ocorreu um erro inesperado, tente novamente mais tarde
            // 6    API bloqueada momentaneamente - muitos acessos no último minuto
            // 8    Empresa Bloqueada
            // 5    API bloqueada ou sem acesso
            foreach ($retorno->erros as $key => $erro) {
                return (in_array($key, array(42)));
            }
        }
    }

}
