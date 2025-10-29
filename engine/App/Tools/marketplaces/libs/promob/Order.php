<?php

namespace Marketplaces\libs\Promob;

class Order
{

    // const STATUS_ABERTO = 1;
    // const STATUS_CANCELADO = 2;
    // const STATUS_RECEBIDO = 3;
    // const STATUS_NOTA_AUTORIZADA = 4;

    private $request;

    public function __construct($token, $apiKey)
    {
        $this->request = new Request($token, $apiKey);
    }

    public function get($id)
    {
        return $this->request->execute("SalesOrders/" . $id, "GET");
    }

    public function sendOrder($body)
    {
        return $this->request->execute("SalesOrders", "POST", $body);
    }

    public function sendFile($id, $name, $xml)
    {
        $body = new \GuzzleHttp\Psr7\MultipartStream([
            [
                'name' => 'File',
                'filename' => $id . '.xml',
                'contents' => $xml,
            ],
            [
                'name' => 'Name',
                'contents' => $name,
            ],
        ]);

        return $this->request->executeMultipart("SalesOrders/" . $id . "/file", "POST", $body);
    }

    public function sendInvoice($id, $body)
    {
        return $this->request->execute("SalesOrders/" . $id . "/invoices/customer", "PUT", $body);
    }

}
