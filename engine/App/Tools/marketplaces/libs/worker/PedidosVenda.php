<?php

namespace Marketplaces\libs\Worker;

class PedidosVenda
{

    private $request;

    public function __construct($url, $token, $lg, $codloja, $identificador = null)
    {
        $this->request = new Request($url, $token, $lg, $codloja, $identificador);
    }

    public function create($data)
    {
        return $this->request->execute("pedidos-venda", "POST", $data);
    }

    public function getPreview($seek = null, $dataInicial = null, $dataFinal = null, $pagina = null)
    {
        $arrParams = "?1=1";

        if (!is_null($seek)) {
            $arrParams .= "&seek=" . $seek;
        }

        if (!is_null($dataInicial)) {
            $arrParams .= "&emissaoInicial=" . date('Y/m/d', strtotime($dataInicial));
        }

        if (!is_null($dataFinal)) {
            $arrParams .= "&emissaoFinal=" . date('Y/m/d', strtotime($dataFinal));
        }

        if (!is_null($pagina)) {
            $arrParams .= "&page=" . $pagina;
        }

        if (!is_null($pagina)) {
            $arrParams .= "&limit=30";
        }
        //dd($arrParams);

        //dd("pedidos-venda?seek=" . $seek . "&page=" . $pagina . "&limit=30");

        return $this->request->execute("pedidos-venda" . $arrParams, 'GET');
    }

    public function checkErrorsAPI(\stdClass $retorno)
    {
        return $this->request->checkErrorsAPI($retorno);
    }

}
