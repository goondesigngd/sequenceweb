<?php

class EscalasEsportivasController extends Controller
{

    public function printCompeticao($request, $response) {
        $this->initApiValidations($request, $response);

        $atletasVO = new AtletasVO();
        $atletasVO->atletas = $this->getObjectElementByProperty($this->json_parsed->filter_params, "atletas");
        $atletasVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $atletas = new Atletas();
        $atletas->listarDadosEscalaEsportiva($atletasVO);

        $fornecedoresVO = new FornecedoresVO();
        $fornecedoresVO->fornecedores = $this->getObjectElementByProperty($this->json_parsed->filter_params, "profissionais");
        $fornecedores = new Fornecedores();
        $fornecedores->listarDadosEscalaEsportiva($fornecedoresVO);

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);

        $pdf = new GeradorDePdf("lista de competicao");

        $pdf->escreverPagina(view("reports.competition", [
            "logo" => get_logo($atletasVO->codloja),
            "atletas" => $atletas->result,
            "fornecedores" => $fornecedores->result
        ]), null, null, $conf);

        $pdf->renderizar();

        return $this->printReport($response, $pdf->renderizar());

    }

}
