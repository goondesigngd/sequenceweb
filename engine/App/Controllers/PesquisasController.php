<?php

use Slim\Http\Request;
use Slim\Http\Response;

class PesquisasController extends Controller {

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $model = new Pesquisas();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->listarDadosAMF($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null) {
        $vo = new PesquisasVO();
        $vo->codpesquisa = $this->getVal($args, 'id');
        
        $model = new Pesquisas();
        $model->listarDadosAMF($vo);

        // Respostas (log)
        $respostasVO = new RespostasPerguntaPesquisaVO();
        $respostasVO->codpesquisa = $this->getVal($args, 'id');
        $respostasModel = new RespostaPerguntaPesquisa();
        $respostasModel->listarRespostas($respostasVO);

        $model->result[0]->respostas = $respostasModel->result;

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response) {
        $body = $request->getParsedBody();
        
        try {
            $model = new Pesquisas();
            $id = $model->insertNew($this->prepareVO($body, new PesquisasVO));
            $data = array('success' => true, 'msg' => "Pesquisa cadastrada com sucesso.", 'id' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function remove(Request $request, Response $response, $args = null) {
        try {
            $this->removeItem($this->getVal($args, 'id'));
            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {
            try {
                $this->removeItem($item['id']);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    private function removeItem($id) {
        $vo = new PesquisasVO();
        $vo->codpesquisa = $id;

        $model = new Pesquisas();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new PesquisasVO();
                $vo->codpesquisa = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Pesquisas();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros ativados com sucesso."), 200);
    }

    public function deactivateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new PesquisasVO();
                $vo->codpesquisa = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Pesquisas();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function createVO($request, $limit = null) {
        $vo = new PesquisasVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "titulo", "datainicio", "datatermino"])) {
            $vo->addOrder($this->checkIdTable($request->getParam("ordenacao"), "id"), $request->getParam("typeorder"));
        } else {
            $vo->addOrder("id");
        }

        if (!is_null($request->getParam("typeorder")) && in_array($request->getParam("typeorder"), ["asc", "desc"])) {
            $vo->typeorder = $request->getParam("typeorder");
        } else {
            $vo->typeorder = "asc";
        }

        if (!is_null($request->getParam("id"))) {
            $vo->codpesquisa = $request->getParam("id");
        }

        if (!is_null($request->getParam("codcliente"))) {
            $vo->codcliente = $request->getParam("codcliente");
        }

        if (!is_null($request->getParam("titulo"))) {
            $vo->titulo = $request->getParam("titulo");
        }

        if (!is_null($request->getParam("datainicioinicial"))) {
            $vo->datainicioinicial = $request->getParam("datainicioinicial");
        }

        if (!is_null($request->getParam("datainiciofinal"))) {
            $vo->datainiciofinal = $request->getParam("datainiciofinal");
        }

        if (!is_null($request->getParam("dataterminoinicial"))) {
            $vo->dataterminoinicial = $request->getParam("dataterminoinicial");
        }

        if (!is_null($request->getParam("dataterminofinal"))) {
            $vo->dataterminofinal = $request->getParam("dataterminofinal");
        }

        if (!is_null($request->getParam("inativar"))) {
            $vo->inativar = $request->getParam("inativar");
        }
        
        return $vo;
	}

    // Perguntas
    public function getListPerguntas(Request $request, Response $response, $args = null)
    {
        $vo = new PerguntasPesquisasVO();
        $vo->codpesquisa = $this->getVal($args, 'codpesquisa');

        $model = new PerguntasPesquisa();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOnePerguntas(Request $request, Response $response, $args = null)
    {
        $vo = new PerguntasPesquisasVO();
        $vo->codpesquisa = $this->getVal($args, 'codpesquisa');
        $vo->codperguntapesquisa = $this->getVal($args, 'codperguntapesquisa');

        $model = new PerguntasPesquisa();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function savePerguntas(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new PerguntasPesquisasVO);

            $this->validator->addField($vo->pergunta, "Pergunta")->required();
            $this->validator->addField($vo->tipo, "Tipo")->required();
            $this->validator->validateAll();

            $model = new PerguntasPesquisa();
            $id = $model->insertNew($vo);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codpesquisa' => $id);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removePerguntas(Request $request, Response $response, $args = null) {
        try {
            $vo = new PerguntasPesquisasVO();
            $vo->codperguntapesquisa = $this->getVal($args, 'codperguntapesquisa');
    
            $model = new PerguntasPesquisa();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiPerguntas(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new PerguntasPesquisasVO();
                $vo->codperguntapesquisa = $this->getVal($item, 'codperguntapesquisa');

                $model = new PerguntasPesquisa();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    // Opções Resposta
    public function getListOpcoesResposta(Request $request, Response $response, $args = null)
    {
        $vo = new OpcoesRespostaPesquisaVO();
        $vo->codperguntapesquisa = $this->getVal($args, 'codperguntapesquisa');

        $model = new OpcoesRespostaPesquisa();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneOpcoesResposta(Request $request, Response $response, $args = null)
    {
        $vo = new OpcoesRespostaPesquisaVO();
        $vo->codperguntapesquisa = $this->getVal($args, 'codperguntapesquisa');
        $vo->codopcaorespostapesquisa = $this->getVal($args, 'codopcaorespostapesquisa');

        $model = new OpcoesRespostaPesquisa();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveOpcoesResposta(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $model = new OpcoesRespostaPesquisa();
            $id = $model->insertNew($this->prepareVO($body, new OpcoesRespostaPesquisaVO));

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codpesquisa' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeOpcoesResposta(Request $request, Response $response, $args = null) {
        try {
            $vo = new OpcoesRespostaPesquisaVO();
            $vo->codopcaorespostapesquisa = $this->getVal($args, 'codopcaorespostapesquisa');
    
            $model = new OpcoesRespostaPesquisa();
            $model->excluir($vo);

            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiOpcoesResposta(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new OpcoesRespostaPesquisaVO();
                $vo->codopcaorespostapesquisa = $this->getVal($item, 'codopcaorespostapesquisa');

                $model = new OpcoesRespostaPesquisa();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function getPesquisaAvaliacaoColetiva(Request $request, Response $response, $args = null) {
        if(is_null($this->getVal($args, 'codpesquisa'))) {
            return $response->withJson(array('msg' => 'Pesquisa não localizada'), 404);
        }

        $model = $this->getModelPesquisaAvaliacao($this->getVal($args, 'codpesquisa'));
        $perguntasModel = $this->getModelPerguntasPesquisaAvaliacao($model->get("codpesquisa"));

        $arrPerguntas = [];
        $arrRespostas = $this->getArrayRespostasAvaliacaoColetiva($this->getVal($args, 'id'));
        
        foreach($perguntasModel->result as $pergunta) {
            if($pergunta->tipo == 2) {
                $pergunta->opcoes = $this->getArrayOpcoesRespostasPerguntaPesquisaAvaliacao($pergunta->codperguntapesquisa)->result;
            }

            $pergunta->resposta = $this->getRespostaPerguntaPesquisaAvaliacao($pergunta->codperguntapesquisa, $arrRespostas);
            array_push($arrPerguntas, $pergunta);
        }

        $model->result[0]->perguntas = $arrPerguntas;

        return $response->withJson($model->result[0], 200);
    }

    public function getPesquisaAvaliacaoIndividual(Request $request, Response $response, $args = null) {
        if(is_null($this->getVal($args, 'codpesquisa'))) {
            return $response->withJson(array('msg' => 'Pesquisa não localizada'), 404);
        }

        $model = $this->getModelPesquisaAvaliacao($this->getVal($args, 'codpesquisa'));
        $perguntasModel = $this->getModelPerguntasPesquisaAvaliacao($model->get("codpesquisa"));

        $arrPerguntas = [];
        $arrRespostas = $this->getArrayRespostasAvaliacaoIndividual($this->getVal($args, 'id'));
        
        foreach($perguntasModel->result as $pergunta) {
            if($pergunta->tipo == 2) {
                $pergunta->opcoes = $this->getArrayOpcoesRespostasPerguntaPesquisaAvaliacao($pergunta->codperguntapesquisa)->result;
            }

            $pergunta->resposta = $this->getRespostaPerguntaPesquisaAvaliacao($pergunta->codperguntapesquisa, $arrRespostas);
            array_push($arrPerguntas, $pergunta);
        }

        $model->result[0]->perguntas = $arrPerguntas;

        return $response->withJson($model->result[0], 200);
    }

    public function getPesquisaAtendimentoClinico(Request $request, Response $response, $args = null) {
        if(is_null($this->getVal($args, 'codpesquisa'))) {
            return $response->withJson(array('msg' => 'Pesquisa não localizada'), 404);
        }

        $model = $this->getModelPesquisaAvaliacao($this->getVal($args, 'codpesquisa'));
        $perguntasModel = $this->getModelPerguntasPesquisaAvaliacao($model->get("codpesquisa"));

        $arrPerguntas = [];
        $arrRespostas = $this->getArrayRespostasAvaliacaoIndividual($this->getVal($args, 'id'));
        
        foreach($perguntasModel->result as $pergunta) {
            if($pergunta->tipo == 2) {
                $pergunta->opcoes = $this->getArrayOpcoesRespostasPerguntaPesquisaAvaliacao($pergunta->codperguntapesquisa)->result;
            }

            $pergunta->resposta = $this->getRespostaPerguntaPesquisaAvaliacao($pergunta->codperguntapesquisa, $arrRespostas);
            array_push($arrPerguntas, $pergunta);
        }

        $model->result[0]->perguntas = $arrPerguntas;

        return $response->withJson($model->result[0], 200);
    }

    private function getModelPesquisaAvaliacao($codpesquisa) {
        $vo = new PesquisasVO();
        $vo->codpesquisa = $codpesquisa;
        $model = new Pesquisas();
        $model->listarDadosAMF($vo);

        return $model;
    }

    private function getModelPerguntasPesquisaAvaliacao($codpesquisa) {
        $vo = new PerguntasPesquisasVO();
        $vo->codpesquisa = $codpesquisa;
        $model = new PerguntasPesquisa();
        $model->listarDadosAMF($vo);

        return $model;
    }

    private function getArrayOpcoesRespostasPerguntaPesquisaAvaliacao($codperguntapesquisa) {
        $vo = new OpcoesRespostaPesquisaVO();
        $vo->codperguntapesquisa = $codperguntapesquisa;
        $model = new OpcoesRespostaPesquisa();
        $model->listarDadosAMF($vo);

        return $model;
    }

    private function getRespostaPerguntaPesquisaAvaliacao($codperguntapesquisa, $arrRespostas) {
        if(array_key_exists($codperguntapesquisa, $arrRespostas)) {
            return $arrRespostas[$codperguntapesquisa];
        } else {
            return "";
        }
    }

    private function getArrayRespostasAvaliacaoIndividual($codavaliacaoindividual) {
        $respostasVO = new RespostasPerguntaPesquisaVO();
        $respostasVO->codavaliacaoindividual = $codavaliacaoindividual;
        $respostasModel = new RespostaPerguntaPesquisa();
        $respostasModel->listarRespostaPorAvaliacaoIndividual($respostasVO);

        $arrRespostas = [];

        foreach($respostasModel->result as $resposta) {
            $arrRespostas[$resposta->codperguntapesquisa] = $resposta->resposta;
        }

        return $arrRespostas;
    }

    private function getArrayRespostasAvaliacaoColetiva($codavaliacaocoletiva) {
        $respostasVO = new RespostasPerguntaPesquisaVO();
        $respostasVO->codavaliacaocoletiva = $codavaliacaocoletiva;
        $respostasModel = new RespostaPerguntaPesquisa();
        $respostasModel->listarRespostaPorAvaliacaoColetiva($respostasVO);

        $arrRespostas = [];

        foreach($respostasModel->result as $resposta) {
            $arrRespostas[$resposta->codperguntapesquisa] = $resposta->resposta;
        }

        return $arrRespostas;
    }

}
