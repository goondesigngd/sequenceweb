<?php

use Slim\Http\Request;
use Slim\Http\Response;

class ProjetoProdutivoController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new ProjetoProdutivo();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $totalData = $model->countData($this->setVOForCount($request, new ProdutosProjetosVO))[0];
        $total = $totalData->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id"];

        $model->getAll($this->setVO($request, new ProdutosProjetosVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
            "valorfinaltotal" => $totalData->valortotalcomdesconto,
        ]], 200);
    }

    public function getOne(Request $request, Response $response, $args)
    {
        $vo = new ProdutosProjetosVO();
        $vo->codprojeto = $this->getVal($args, 'codprojeto');
        $vo->codprodutoprojeto = $this->getVal($args, 'codprodutoprojeto');

        $model = new ProjetoProdutivo();
        $model->listarDadosAMF($vo);

        $especVO = new EspecProdProjetosVO();
        $especVO->codprodutoprojeto = $this->getVal($args, 'codprodutoprojeto');
        $espec = new EspecProdProjetos();
        $espec->listarDadosAMF($especVO);

        $model->result[0]->filtrosespecificacoes = $this->getFiltrosGruposEspecificacoes($espec->result);
        $model->result[0]->especificacoes = $espec->result;

        // Arquivos
        $filesVO = new FilesVO();
        $filesVO->codprodutoprojeto = $vo->codprodutoprojeto;
        $filesVO->addOrder('codfile', 'DESC');

        $files = new Files();
        $files->listToServices($filesVO);

        $model->result[0]->files = $files->result;
        $model->result[0]->countfiles = $files->getCount();

        return $response->withJson($model->result[0], 200);
    }

    public function save(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new ProdutosProjetosVO);

            $this->validator->addField($vo->quantidade, "Quantidade")->required();
            //$this->validator->addField($vo->valorunitario, "Valor Unitário")->required();
            //$this->validator->addField($vo->valortotal, "Valor Total")->required();
            $this->validator->addField($vo->codestagioprodutoprojeto, "Estágio")->required();
            $this->validator->validateAll();

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $model = new ProjetoProdutivo();
            $vo = $model->insertNew($vo);

            //$this->calculaTotaisItem($vo->codprojeto);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'id' => $vo->codprodutoprojeto);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function filesTransfer(Request $request, Response $response, $args)
    {
        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new ProjetoProdutivoVO);
            $vo->codprojeto = (int) $this->getVal($args, 'codprojeto');
            $vo->codprodutoprojetoorigem = (int) $this->getVal($args, 'idorigem');

            if (empty($vo->codprojeto)) {
                throw new SequenceException("Projeto não foi informado.");
            }

            if (getCounter($vo->files) == 0) {
                throw new SequenceException("Não foi informado arquivos para transferência.");
            }

            $this->validator->addField($vo->codprojeto, "codprojeto")->required();
            $this->validator->addField($vo->codprodutoprojetoorigem, "codprodutoprojetoorigem")->required();
            $this->validator->validateAll();

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $projeto = (new Projetos())->row("projetos", "codprojeto", $vo->codprojeto);

            /**
             * Não havendo produto destino informado.
             * cria-se um novo produto e transfere o arquivo.
             */
            if (empty($vo->codprodutoprojeto)) {

                $produtosprojetos = (new ProdutosProjetos())->row("produtosprojetos", "codprodutoprojeto", $vo->codprodutoprojetoorigem)->getArray()[0];
                $newProdutosProjetosVO = $this->prepareVO($produtosprojetos, new ProdutosProjetosVO);
                $newProdutosProjetosVO->codprojeto = $vo->codprojeto;
                $newProdutosProjetosVO->codprodutoprojeto = null;
                $newProdutosProjetosVO->item = null;

                $newProdutosProjetosVO = (new ProdutosProjetos())->insertNew($newProdutosProjetosVO);

                $vo->codprodutoprojeto = $newProdutosProjetosVO->codprodutoprojeto;

            }

            foreach ($vo->files as $key => $value) {

                $value = (object) $value;

                $filesVO = new FilesVO();
                $filesVO->codfile = (int) $value->codfile;
                $filesVO->genericid = (int) $vo->codprodutoprojeto;
                $filesVO->genericfield = "codprodutoprojeto";

                (new Files())->transfer($filesVO);

            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $data = array('success' => true, 'msg' => "Arquivo transferido para o produto {$vo->codprodutoprojeto} do projeto {$projeto->get('codprojeto')} - {$projeto->get('titulo')}.", 'id' => $vo->codprodutoprojeto);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function filesCopy(Request $request, Response $response, $args)
    {
        $body = $request->getParsedBody();

        try {

            $vo = $this->prepareVO($body, new ProjetoProdutivoVO);
            $vo->codprojeto = (int) $this->getVal($args, 'codprojeto');
            $vo->codprodutoprojetoorigem = (int) $this->getVal($args, 'idorigem');

            if (empty($vo->codprojeto)) {
                throw new SequenceException("Projeto não foi informado.");
            }

            if (getCounter($vo->files) == 0) {
                throw new SequenceException("Não foi informado arquivos para copia.");
            }

            $this->validator->addField($vo->codprojeto, "codprojeto")->required();
            $this->validator->addField($vo->codprodutoprojetoorigem, "codprodutoprojetoorigem")->required();
            $this->validator->validateAll();

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $projeto = (new Projetos())->row("projetos", "codprojeto", $vo->codprojeto);

            /**
             * Não havendo produto destino informado.
             * cria-se um novo produto e transfere o arquivo.
             */
            if (empty($vo->codprodutoprojeto)) {

                $produtosprojetos = (new ProdutosProjetos())->row("produtosprojetos", "codprodutoprojeto", $vo->codprodutoprojetoorigem)->getArray()[0];

                $produtosProjetosVO = $this->prepareVO($produtosprojetos, new ProdutosProjetosVO);
                $produtosProjetosVO->codprojeto = $vo->codprojeto;
                $produtosProjetosVO->codprodutoprojeto = null;
                $produtosProjetosVO->item = null;

                $produtosProjetosVO = (new ProdutosProjetos())->insertNew($produtosProjetosVO);

                $vo->codprodutoprojeto = $produtosProjetosVO->codprodutoprojeto;

            }

            foreach ($vo->files as $key => $value) {

                $value = (object) $value;

                // copia dos arquivos por publicacao
                $filesVO = new FilesVO();
                $filesVO->codfile = (int) $value->codfile;

                $files = new Files();
                $files->listToServices($filesVO);

                $filesVO = new FilesVO();
                $filesVO->codprodutoprojeto = $vo->codprodutoprojeto;
                $filesVO->tipo = $files->getItemNew("tipo");
                $filesVO->nome = $files->getItemNew("nome");
                $filesVO->tamanho = $files->getItemNew("tamanho");
                $filesVO->link = $files->copiaArquivoFisico($files->getItemNew("link"));

                $files->inserirDadosAMF($filesVO);

            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $data = array('success' => true, 'msg' => "Arquivo transferido para o produto {$vo->codprodutoprojeto} do projeto {$projeto->get('codprojeto')} - {$projeto->get('titulo')}.", 'id' => $vo->codprodutoprojeto);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function remove(Request $request, Response $response, $args)
    {
        try {
            $this->removeItem($this->getVal($args, 'id'));
            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMulti(Request $request, Response $response, $args)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {
            try {
                $this->removeItem($item['id']);
            } catch (SequenceException $e) {
                return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('success' => true, 'msg' => "Registros excluídos com sucesso."), 200);
    }

    private function removeItem($id)
    {
        $vo = new ProdutosProjetosVO();
        $vo->codprojeto = $id;

        $model = new ProjetoProdutivo();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new ProdutosProjetosVO();
                $vo->codprojeto = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new ProjetoProdutivo();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros ativados com sucesso."), 200);
    }

    public function deactivateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new ProdutosProjetosVO();
                $vo->codprojeto = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new ProjetoProdutivo();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function insertFile(Request $request, Response $response, $args)
    {

        try {
            // Ajusta o Array de Imagens Upadas
            $arrFiles = [];

            for ($i = 0; $i < getCounter($_FILES['filesInput']["tmp_name"]); $i++) {
                $arrFiles[$i]["tmp_name"] = $_FILES['filesInput']["tmp_name"][$i];
                $arrFiles[$i]["name"] = $_FILES['filesInput']["name"][$i];
                $arrFiles[$i]["size"] = $_FILES['filesInput']["size"][$i];
                $arrFiles[$i]["error"] = $_FILES['filesInput']["error"][$i];
            }

            // Percorre o Array
            foreach ($arrFiles as $file) {

                $_FILES['filesInput'] = $file;

                $filesVO = new FilesVO();
                $filesVO->codprodutoprojeto = $this->getVal($args, 'id');

                $obImag = new Imagens('filesInput');
                $obImag->carregaFiles('_fl_' . $filesVO->codprodutoprojeto, DIRFILES, ConexaoPadrao::getSchema());

                $filesVO->link = $obImag->getNovoNome();
                $filesVO->nome = $obImag->getName();
                $filesVO->tamanho = $obImag->getTamanho();
                $filesVO->tipo = $obImag->getMime();

                $model = new Files();
                $model->inserirDadosAMF($filesVO);
            }

            return $response->withJson(array('success' => true, 'msg' => "Arquivo anexado com sucesso"), 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    public function deleteFile(Request $request, Response $response, $args)
    {
        try {

            $vo = new FilesVO();
            $vo->codfile = $this->getVal($args, 'codfile');

            $model = new Files();
            $model->deletarDadosAMF($vo);

            return $response->withJson(array('success' => true, 'msg' => "Arquivo removido com sucesso"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    public function updateFile(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        try {

            $vo = new FilesVO();
            $vo->codfile = $this->getVal($args, 'codfile');
            $vo->descricao = $this->getVal($body, 'descricao');

            $model = new Files();
            $model->alterarDescricao($vo);

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function addMultiEstagios(Request $request, Response $response, $args)
    {
        $this->initControllers($request, $response);

        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            foreach ($this->body as $item) {

                $produtosProjetosVO = new ProdutosProjetosVO();
                $produtosProjetosVO->codprojeto = $this->getVal($item, 'codprojeto');
                $produtosProjetosVO->codprodutoprojeto = $this->getVal($item, 'codprodutoprojeto');
                $produtosProjetosVO->codestagioprodutoprojeto = $this->getVal($args, 'codestagio');

                if (empty($produtosProjetosVO->codestagioprodutoprojeto)) {
                    throw new SequenceException("Informe o código da etapa.");
                }

                $produtosProjetos = new ProdutosProjetos();
                $produtosProjetos->forceFieldsEmpty();
                $produtosProjetos->alterarDadosAMF($produtosProjetosVO);

            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson(array('msg' => "Etapa(s) incluída(s) com sucesso."), 200);

        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }

    }

    private function calculaTotaisItem($codprojeto)
    {

        $vo = new ProdutosProjetosVO();
        $vo->codprojeto = $codprojeto;

        $model = new ProjetoProdutivo();
        $model->listarDadosAMF($vo);

        $projetoVO = new ProdutosProjetosVO();
        $projetoVO->codprojeto = $codprojeto;

        $projetoModel = new ProjetoProdutivo();
        $projetoModel->listarDadosAMF($projetoVO);

        $projeto = $projetoModel->result[0];

        $projeto->valortotal = 0;
        $projeto->valorseguro = 0;
        $projeto->valorfrete = 0;
        //$projeto->valordespesa = 0;
        $projeto->valordesconto = 0;
        $projeto->valorfinal = 0;

        foreach ($model->result as $item) {
            $projeto->valortotal += $item->valortotal;
            $projeto->valorseguro += $item->valorseguro;
            $projeto->valorfrete += $item->valorfrete;
            //$projeto->valordespesa += $item->valordespesa;
            $projeto->valordesconto += $item->valordesconto;
            //$projeto->valorfinal += $item->valortotalcomdesconto;

            $projeto->valorfinal += $item->valortotalfinal;
        }

        $projetoModel->insertNew($this->prepareVO($projeto, new ProdutosProjetosVO));
    }

    /// Comissoes do orçamento

    private function getFiltrosGruposEspecificacoes($especificacoes)
    {
        $arrFiltros = [];
        $arrRetorno = [];

        // Percorre as especificações do orçamento
        foreach ($especificacoes as $especificacao) {
            // Apenas indexa no array de filtros se existir uma relação
            if (!empty($especificacao->relacaoespecificacao)) {
                // Cria um objeto com as informações do item do filtro (grupo de especificação no caso)
                $filtro = new \stdClass();
                $filtro->codgrupoespecificacaoproduto = $especificacao->codgrupo;
                $filtro->descricao = $especificacao->grupo;
                // Joga no array de filtros
                $arrFiltros[$especificacao->relacaoespecificacao][] = $filtro;
            }
        }

        // Percorre o array de filtros para criar os objetos referentes ao filtro (grupo de grupo de filtros)
        foreach ($arrFiltros as $relacao => $filtros) {
            // Cria o objeto com as informações do filtro
            $grupo = new \stdClass();
            $grupo->relacao = $relacao;
            $grupo->grupos = $filtros;
            // Joga no array para retornar
            array_push($arrRetorno, $grupo);
        }

        return $arrRetorno;
    }

    public function print(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosProjetosVO();
        $vo->codprojeto = $this->getVal($args, 'id');

        $model = new ProjetoProdutivo();
        $model->listarDadosAMF($vo);

        $vo->codloja = $model->get("codloja");

        return $this->printReport($response, (new ProjetoProdutivo())->printPreOrder($vo)->renderizar());
    }

}
