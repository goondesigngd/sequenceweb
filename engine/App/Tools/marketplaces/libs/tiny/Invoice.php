<?php

namespace Marketplaces\libs\Tiny;

class Invoice {

    private $request;

    public function __construct($token) {
        $this->request = new Request($token);
    }

    public function getAll() {
        return $this->request->execute("notas.fiscais.pesquisa.php", [
            "tipoNota" => "S",
            "situacao" => "7",
            "dataInicial" => date('d/m/Y', strtotime('-1 days')),
            "dataFinal" => date('d/m/Y', strtotime('-0 days'))
        ]);
    }

    public function getPreview($numero = null, $dataInicial = null, $dataFinal = null, $situacao = null, $pagina = null) {
        $arrParams = ["tipoNota" => "S"];
        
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

        return $this->request->execute("notas.fiscais.pesquisa.php", $arrParams);
    }

    public function getOne($id) {
        return $this->request->execute("nota.fiscal.obter.php", ["id" => $id]);
    }

    public function getXml($id) {
        return $this->request->executeXml("nota.fiscal.obter.xml.php", ["id" => $id]);
    }

    public function checkErrorsAPI(\stdClass $retorno){
        return $this->request->checkErrorsAPI($retorno);
    }

}
