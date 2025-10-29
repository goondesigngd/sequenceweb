<?php

namespace Marketplaces\libs\Tiny;

class Order {

    private $request;

    public function __construct($token) {
        $this->request = new Request($token);
    }

    public function getAll($situacao = null) {
        $arrParams = [
            "dataInicial" => date('d/m/Y', strtotime('-1 days')),
            "dataFinal" => date('d/m/Y', strtotime('-0 days'))
        ];

        if(!is_null($situacao)) {
            $arrParams["situacao"] = $situacao;
        }

        return $this->request->execute("pedidos.pesquisa.php", $arrParams);
    }

    public function getOne($id) {
        return $this->request->execute("pedido.obter.php", [
            "id" => $id
        ]);
    }

    public function getPreview($numero = null, $dataInicial = null, $dataFinal = null, $situacao = null, $pagina = null) {
        $arrParams = [];
        
        if(!is_null($numero)) {
            $arrParams["numero"] = $numero;
        }
        
        if(!is_null($dataInicial)) {
            $arrParams["dataInicial"] = date('d/m/Y', strtotime($dataInicial));
        }

        if(!is_null($dataFinal)) {
            $arrParams["dataFinal"] = date('d/m/Y', strtotime($dataFinal));
        }

        if(!is_null($situacao)) {
            $arrParams["situacao"] = $situacao;
        }

        if(!is_null($pagina)) {
            $arrParams["pagina"] = $pagina;
        }

        return $this->request->execute("pedidos.pesquisa.php", $arrParams);
    } 

    public function checkErrorsAPI(\stdClass $retorno){
        return $this->request->checkErrorsAPI($retorno);
    }
    public function sendOrderToTiny($data){ //wp - Tiny Implementação
        return $this->request->execute("pedido.incluir.php",$data, "POST" );
    }

}
