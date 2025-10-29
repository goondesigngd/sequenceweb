<?php

namespace Marketplaces\libs\Blingv3;

class Contact
{

    private $request;

    public function __construct($token)
    {
        $this->request = new Request($token);
    }

    public function getOne($id)
    {
        return $this->request->execute("contatos/" . $id, "GET");
    }

    public function getAll($search)
    {
        return $this->request->execute("contatos?criterio=1&pesquisa=" . $search, "GET");
    }

    public function save($order)
    {
        return $this->request->execute("contatos", "POST", $order);
    }

    public function checkErrorsAPI(\stdClass $retorno, $additional_text = null)
    {
        //return $this->request->checkErrorsAPI($retorno, $additional_text);
    }

}
