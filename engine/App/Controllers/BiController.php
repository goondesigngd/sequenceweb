<?php

use Slim\Http\Request;
use Slim\Http\Response;

class BiController extends Controller {

    public function avaliacoesIndividuais(Request $request, Response $response, $args = null) {
        $this->initApiValidations($request, $response);

        $vo = new AvaliacoesIndividuaisVO();
        $vo->id = $this->getObjectElementByProperty($this->json_parsed, "id");
        $vo->dataaberturainicial = $this->getObjectElementByProperty($this->json_parsed, "dataaberturainicial");
        $vo->dataaberturafinal = $this->getObjectElementByProperty($this->json_parsed, "dataaberturafinal");
        $vo->notadescritiva = $this->getObjectElementByProperty($this->json_parsed, "notadescritiva");
        $vo->perguntas = $this->getObjectElementByProperty($this->json_parsed, "perguntas");
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed, "codloja");
        $vo->codfornecedor = $this->getObjectElementByProperty($this->json_parsed, "codfornecedor");
        $vo->codatleta = $this->getObjectElementByProperty($this->json_parsed, "codatleta");
        $vo->codobjetivoavaliacaoindividual = $this->getObjectElementByProperty($this->json_parsed, "codobjetivoavaliacaoindividual");

        $model = new AvaliacoesIndividuais();
        $model->listToBi($vo);

        return $response->withJson([
            "dados" => $model->result
        ], 200);
    }

    public function avaliacoesColetivas(Request $request, Response $response, $args = null) {
        $this->initApiValidations($request, $response);

        $vo = new AvaliacoesColetivasVO();
        $vo->id = $this->getObjectElementByProperty($this->json_parsed, "id");
        $vo->dataaberturainicial = $this->getObjectElementByProperty($this->json_parsed, "dataaberturainicial");
        $vo->dataaberturafinal = $this->getObjectElementByProperty($this->json_parsed, "dataaberturafinal");
        $vo->notadescritiva = $this->getObjectElementByProperty($this->json_parsed, "notadescritiva");
        $vo->perguntas = $this->getObjectElementByProperty($this->json_parsed, "perguntas");
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed, "codloja");
        $vo->codfornecedor = $this->getObjectElementByProperty($this->json_parsed, "codfornecedor");
        $vo->codfinalidadeavaliacaocoletiva = $this->getObjectElementByProperty($this->json_parsed, "codfinalidadeavaliacaocoletiva");
        $vo->codcategoriaatleta = $this->getObjectElementByProperty($this->json_parsed, "codcategoriaatleta");
        $vo->codturmaatleta = $this->getObjectElementByProperty($this->json_parsed, "codturmaatleta");
        $vo->codlocalavaliacao = $this->getObjectElementByProperty($this->json_parsed, "codlocalavaliacao");
        $vo->codatleta = $this->getObjectElementByProperty($this->json_parsed, "codatleta");

        $model = new AvaliacoesColetivas();
        $model->listToBi($vo);

        return $response->withJson([
            "dados" => $model->result
        ], 200);
    }

    public function avaliacoesIndividuaisExport(Request $request, Response $response, $args = null) {
        try {
            $this->initApiValidations($request, $response);

            $vo = new AvaliacoesIndividuaisVO();
            $vo->id = $this->getObjectElementByProperty($this->json_parsed, "id");
            $vo->dataaberturainicial = $this->getObjectElementByProperty($this->json_parsed, "dataaberturainicial");
            $vo->dataaberturafinal = $this->getObjectElementByProperty($this->json_parsed, "dataaberturafinal");
            $vo->notadescritiva = $this->getObjectElementByProperty($this->json_parsed, "notadescritiva");
            $vo->perguntas = $this->getObjectElementByProperty($this->json_parsed, "perguntas");
            $vo->codloja = $this->getObjectElementByProperty($this->json_parsed, "codloja");
            $vo->codfornecedor = $this->getObjectElementByProperty($this->json_parsed, "codfornecedor");
            $vo->codatleta = $this->getObjectElementByProperty($this->json_parsed, "codatleta");
            $vo->codobjetivoavaliacaoindividual = $this->getObjectElementByProperty($this->json_parsed, "codobjetivoavaliacaoindividual");
    
            $model = new AvaliacoesIndividuais();
            $model->listToBi($vo);

            if ($model->countResults == 0) {
                throw new SequenceException("Não há registros para exportar.");
            }

            return $this->getExcel($model->result, "avaliacoes-individuais-sequenceweb-emp-{$this->lojaMain()}-loja-{$vo->codloja}.xls", "Av. Individuais Sequence Web", "Av. Individuais Sequence Web");

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);
        }

        return $response->withJson($this->data, 200);
    }

    public function avaliacoesColetivasExport(Request $request, Response $response, $args = null) {
        try {
            $this->initApiValidations($request, $response);

            $vo = new AvaliacoesColetivasVO();
            $vo->id = $this->getObjectElementByProperty($this->json_parsed, "id");
            $vo->dataaberturainicial = $this->getObjectElementByProperty($this->json_parsed, "dataaberturainicial");
            $vo->dataaberturafinal = $this->getObjectElementByProperty($this->json_parsed, "dataaberturafinal");
            $vo->notadescritiva = $this->getObjectElementByProperty($this->json_parsed, "notadescritiva");
            $vo->perguntas = $this->getObjectElementByProperty($this->json_parsed, "perguntas");
            $vo->codloja = $this->getObjectElementByProperty($this->json_parsed, "codloja");
            $vo->codfornecedor = $this->getObjectElementByProperty($this->json_parsed, "codfornecedor");
            $vo->codfinalidadeavaliacaocoletiva = $this->getObjectElementByProperty($this->json_parsed, "codfinalidadeavaliacaocoletiva");
            $vo->codcategoriaatleta = $this->getObjectElementByProperty($this->json_parsed, "codcategoriaatleta");
            $vo->codturmaatleta = $this->getObjectElementByProperty($this->json_parsed, "codturmaatleta");
            $vo->codlocalavaliacao = $this->getObjectElementByProperty($this->json_parsed, "codlocalavaliacao");
            $vo->codatleta = $this->getObjectElementByProperty($this->json_parsed, "codatleta");
    
            $model = new AvaliacoesColetivas();
            $model->listToBi($vo);
            
            if ($model->countResults == 0) {
                throw new SequenceException("Não há registros para exportar.");
            }

            return $this->getExcel($model->result, "avaliacoes-coletivas-sequenceweb-emp-{$this->lojaMain()}-loja-{$vo->codloja}.xls", "Av. Coletivas Sequence Web", "Av. Coletivas Sequence Web");

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);
        }

        return $response->withJson($this->data, 200);
    }

}
