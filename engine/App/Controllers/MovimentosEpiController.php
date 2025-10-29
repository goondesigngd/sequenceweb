<?php

use App\Tools\ZipManager;
use Slim\Http\Request;
use Slim\Http\Response;

class MovimentosEpiController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new MovimentosEpi();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->createVO($request))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $model->listarDadosAMF($this->createVO($request, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        $movimento = $this->getMovimento($this->getVal($args,'id'));

        if (empty($movimento)) {
            $data = array('success' => false, 'msg' => 'Movimento não encontrado');
            return $response->withJson($data, 404);
        }

        $movimento->countfiles = 0;

        $filesVO = new FilesVO();
        $filesVO->codmovimentoepi = $movimento->codmovimentoepi;

        $files = new Files();
        $files->listToServices($filesVO);

        $movimento->countfiles = $files->countResults;
        $movimento->files = $files->result;

        return $response->withJson($movimento, 200);
    }

    public function save(Request $request, Response $response, $args = [])
    {
        $body = $request->getParsedBody();

        try {
            $vo = $this->prepareVO($body, new MovimentosEpiVO);

            // Varíavel para indicar se é uma inserção ou edição - por padrão, estamos inserindo um dado
            $isInsert = true;

            if (!empty($this->getVal($args, 'id'))) {
                $vo->codmovimentoepi = $this->getVal($args, 'id');

                // Se passamos o ID pela URL, estamos editando, então atualizamos a variável
                $isInsert = false;
            }

            $this->validator->addField($vo->codcliente, "Empresa")->required();
            $this->validator->addField($vo->tipomovimento, "Tipo")->required();
            $this->validator->validateAll();

            // Verifica se é a primeira movimentação do funcionário
            // $model = new MovimentosEpi();
            // $buscaVO = new MovimentosEpiVO();
            // $buscaVO->codfuncionario = $vo->codfuncionario;
            // $model->listarDadosAMF($buscaVO);

            // $primeiraMovimentacao = (getCounter($model->result) == 0);

            // Obtém as informações do Movimento
            $mov = $this->getMovimento($this->getVal($args, 'id'));

            if (empty($mov)) {
                $data = array('success' => false, 'msg' => 'Movimento não localizado');
                return $response->withJson($data, 404);
            }

            $model = new MovimentosEpi();
            $id = $model->insertNew($vo);

            if (!empty($vo->codfuncionario)) {
                // Faz o boot apenas no insert
                if ($isInsert) {
                    //if($primeiraMovimentacao) {
                    $this->bootItens($id, $vo->codfuncionario);
                    //}
                }
            }

            $data = array('success' => true, 'msg' => "Movimento salvo com sucesso.", 'id' => $id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function remove(Request $request, Response $response, $args = null)
    {
        try {
            // Obtém as informações do Movimento
            $mov = $this->getMovimento($this->getVal($args, 'id'));

            if (empty($mov)) {
                $data = array('success' => false, 'msg' => 'Movimento não localizado');
                return $response->withJson($data, 404);
            }

            if (!is_null($mov->datacomprovante)) {
                $data = array('success' => false, 'msg' => 'Não é possível excluir o item do movimento, pois o movimento já possui um comprovante anexado.');
                return $response->withJson($data, 400);
            }

            $this->removeItem($this->getVal($args, 'id'));
            return $response->withJson(array('success' => true, 'msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    public function removeMulti(Request $request, Response $response, $args = null)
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
        $vo = new MovimentosEpiVO();
        $vo->codmovimentoepi = $id;

        $model = new MovimentosEpi();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null) {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new MovimentosEpiVO();
                $vo->codmovimentoepi = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new MovimentosEpi();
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

                $vo = new MovimentosEpiVO();
                $vo->codmovimentoepi = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new MovimentosEpi();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function createVO($request, $limit = null)
    {
        $vo = new MovimentosEpiVO();
        $vo->limite = 50;

        if (!is_null($limit)) {
            $vo->limite = $limit;

            if (!is_null($request->getParam("pag"))) {
                $vo->offset = ($request->getParam("pag") - 1) * $vo->limite;
            } else {
                $vo->offset = 0;
            }
        }

        if (!is_null($request->getParam("ordenacao")) && in_array($request->getParam("ordenacao"), ["id", "funcionario", "cliente", "tipomovimento", "datamovimento", "datarecibo", "datacomprovante", "dataentrega"])) {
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
            $vo->codmovimentoepi = $request->getParam("id");
        }

        if (!is_null($request->getParam("codcliente"))) {
            $vo->codcliente = $request->getParam("codcliente");
        }

        if (!is_null($request->getParam("codfuncionario"))) {
            $vo->codfuncionario = $request->getParam("codfuncionario");
        }

        if (!is_null($request->getParam("tipomovimento"))) {
            $vo->tipomovimento = $request->getParam("tipomovimento");
        }

        if (!is_null($request->getParam("datamovimentoinicial"))) {
            $vo->datamovimentoinicial = $request->getParam("datamovimentoinicial");
        }

        if (!is_null($request->getParam("datamovimentofinal"))) {
            $vo->datamovimentofinal = $request->getParam("datamovimentofinal");
        }

        if (!is_null($request->getParam("datareciboinicial"))) {
            $vo->datareciboinicial = $request->getParam("datareciboinicial");
        }

        if (!is_null($request->getParam("datarecibofinal"))) {
            $vo->datarecibofinal = $request->getParam("datarecibofinal");
        }

        if (!is_null($request->getParam("datacomprovanteinicial"))) {
            $vo->datacomprovanteinicial = $request->getParam("datacomprovanteinicial");
        }

        if (!is_null($request->getParam("datacomprovantefinal"))) {
            $vo->datacomprovantefinal = $request->getParam("datacomprovantefinal");
        }

        if (!is_null($request->getParam("dataentregainicial"))) {
            $vo->dataentregainicial = $request->getParam("dataentregainicial");
        }

        if (!is_null($request->getParam("dataentregafinal"))) {
            $vo->dataentregafinal = $request->getParam("dataentregafinal");
        }

        return $vo;
    }

    private function getMovimento($id)
    {
        $movimentoEpiVO = new MovimentosEpiVO();
        $movimentoEpiVO->codmovimentoepi = $id;
        $movimentoEpi = new MovimentosEpi();
        $movimentoEpi->listarDadosAMF($movimentoEpiVO);
        return $movimentoEpi->result[0];
    }

    // Itens
    public function getListItens(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosMovimentoEpiVO();
        $vo->codmovimentoepi = $this->getVal($args, 'id');

        if (empty($vo->codmovimentoepi)) {
            $vo->codmovimentoepi = $this->getVal($args, 'codmovimentoepi');
        }

        $model = new ProdutosMovimentoEpi();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getOneItens(Request $request, Response $response, $args = null)
    {
        $vo = new ProdutosMovimentoEpiVO();
        $vo->codmovimentoepi = $this->getVal($args, 'codmovimentoepi');
        $vo->codprodutomovimentoepi = $this->getVal($args, 'codprodutomovimentoepi');

        $model = new ProdutosMovimentoEpi();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    public function saveItens(Request $request, Response $response, $args = [])
    {
        $body = $request->getParsedBody();

        try {
            $model = new ProdutosMovimentoEpi();
            $vo = $this->prepareVO($body, new ProdutosMovimentoEpiVO);

            if (!empty($this->getVal($args, 'id'))) {
                $vo->codmovimentoepi = $this->getVal($args, 'id');
            }

            if (!empty($this->getVal($args, 'codprodutomovimentoepi'))) {
                $vo->codprodutomovimentoepi = $this->getVal($args, 'codprodutomovimentoepi');
            }

            $this->validator->addField($vo->codproduto, "Produto")->required();
            $this->validator->addField($vo->codmotivomovimentoepi, "Motivo de Entrega")->required();
            $this->validator->validateAll();

            // Obtém as informações do Movimento
            $mov = $this->getMovimento($vo->codmovimentoepi);

            if (empty($mov)) {
                $data = array('success' => false, 'msg' => 'Falha ao verificar o estoque do item');
                return $response->withJson($data, 400);
            }

            if (!is_null($mov->dataentrega)) {
                $data = array('success' => false, 'msg' => 'Não é possível salvar o item do movimento, pois o movimento já realizou lançamento de estoque.');
                return $response->withJson($data, 400);
            }

            // Verifica se não existe estoque para movimentação e retorna o erro
            if (!($this->verificaEstoqueParaMovimentacao($vo, $mov->tipomovimento) && $this->verificaEstoqueEpiParaMovimentacao($vo, $mov->tipomovimento))) {
                $data = array('success' => false, 'msg' => 'Não existe estoque disponível para a movimentação deste item');
                return $response->withJson($data, 400);
            }

            $id = $model->insertNew($vo);

            $data = array('success' => true, 'msg' => "Registro salvo com sucesso.", 'codprodutomovimentoepi' => $id);

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function removeItens(Request $request, Response $response, $args = null)
    {
        try {
            // Obtém as informações do Movimento
            $produtoMovimentoEpiVO = new ProdutosMovimentoEpiVO();
            $produtoMovimentoEpiVO->codprodutomovimentoepi = $this->getVal($args, 'codprodutomovimentoepi');
            $produtoMovimentoEpi = new ProdutosMovimentoEpi();
            $produtoMovimentoEpi->listarDadosAMF($produtoMovimentoEpiVO);
            $prod = $produtoMovimentoEpi->result[0];

            if (empty($prod)) {
                $data = array('success' => false, 'msg' => 'Item não localizado');
                return $response->withJson($data, 404);
            }

            $mov = $this->getMovimento($prod->codmovimentoepi);

            if (empty($mov)) {
                $data = array('success' => false, 'msg' => 'Movimento não localizado');
                return $response->withJson($data, 404);
            }

            if (!is_null($mov->dataentrega)) {
                $data = array('success' => false, 'msg' => 'Não é possível excluir o item do movimento, pois o movimento já realizou movimentação de estoque.');
                return $response->withJson($data, 400);
            }

            $vo = new ProdutosMovimentoEpiVO();
            $vo->codprodutomovimentoepi = $this->getVal($args, 'codprodutomovimentoepi');

            $model = new ProdutosMovimentoEpi();
            $model->excluir($vo);

            return $response->withJson(array('success' => true, 'msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    public function removeMultiItens(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $vo = new ProdutosMovimentoEpiVO();
                $vo->codprodutomovimentoepi = $this->getVal($item, 'codprodutomovimentoepi');

                $model = new ProdutosMovimentoEpi();
                $model->excluir($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('success' => true, 'msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('success' => false, 'msg' => "Registros excluídos com sucesso."), 200);
    }

    private function bootItens($codmovimentoepi, $codfuncionario)
    {
        $funcionariosVO = new FuncionariosVO();
        $funcionariosVO->codfuncionario = $codfuncionario;

        $funcionarios = new Funcionarios();
        $funcionarios->listarDadosAMF($funcionariosVO);

        // Obtém as informações do Movimento
        $mov = $this->getMovimento($codmovimentoepi);

        if (empty($mov)) {
            return;
        }

        if (getCounter($funcionarios->result) > 0) {
            $funcionario = $funcionarios->result[0];

            if (!is_null($funcionario->codfuncao)) {
                $produtosFuncaoVO = new ProdutosFuncaoVO();
                $produtosFuncaoVO->codfuncao = $funcionario->codfuncao;

                $produtosFuncao = new ProdutosFuncao();
                $produtosFuncao->listarDadosAMF($produtosFuncaoVO);

                foreach ($produtosFuncao->result as $produtoFuncao) {
                    $vo = new ProdutosMovimentoEpiVO();
                    $vo->codmovimentoepi = $codmovimentoepi;
                    $vo->codmotivomovimentoepi = $this->getValParamForceFalse("motivomovimentoentradainicial");
                    $vo->codproduto = $produtoFuncao->codproduto;
                    $vo->quantidade = 1;
                    $vo->ca = $produtoFuncao->ca;
                    $vo->prazoutilizacao = $produtoFuncao->periodicidadetroca;

                    if ($vo->prazoutilizacao > 0) {
                        $vo->datalimiteutilizacao = $this->getDate("Y-m-d", strtotime("+ " . $vo->prazoutilizacao . "days"));
                    }

                    // Verifica se tem estoque disponível
                    if ($this->verificaEstoqueParaMovimentacao($vo, $mov->tipomovimento) && $this->verificaEstoqueEpiParaMovimentacao($vo, $mov->tipomovimento)) {
                        $model = new ProdutosMovimentoEpi();
                        $id = $model->insertNew($vo);
                    }
                }
            }

        }

    }

    public function getRecibo(Request $request, Response $response, $args = null)
    {

        $vo = new MovimentosEpiVO();
        $vo->codmovimentoepi = $this->getVal($args, 'id');

        if (empty($vo->codmovimentoepi)) {
            $vo->codmovimentoepi = $this->getVal($args, 'codmovimentoepi');
        }

        // Busca as informações da movimentação
        $model = new MovimentosEpi();
        $model->listarDadosAMF($vo);

        if (getCounter($model->result) <= 0) {
            return $response->withJson(array('success' => false, 'msg' => 'Movimento não encontrado no sistema'), 404);
        }

        $movimento = $model->result[0];

        if (!is_null($movimento->dataentrega)) {
            return $response->withJson(array('success' => false, 'msg' => 'Não é possível gerar o recibo, pois o movimento já possui lançamento de estoque'), 400);
        }

        $logo = get_logo($this->codloja);

        // Atualiza a Data do Recibo
        $this->atualizaDataRecibo($movimento);

        // Busca os itens
        $itensVO = new ProdutosMovimentoEpiVO();
        $itensVO->codmovimentoepi = $vo->codmovimentoepi;
        $itensModel = new ProdutosMovimentoEpi();
        $itensModel->listarDadosAMF($itensVO);

        if ($movimento->funcionario) {
            $fotosVO = new FotosCadastrosVO();
            $fotosVO->codcadastro = $movimento->codcliente;
            $fotosVO->fotocapa = 1;

            $fotos = new FotosCadastros();
            $fotos->listarDadosAMF($fotosVO);

            if ($fotos->result) {
                $logo = DIRFOTOS . ConexaoPadrao::getSchema() . '/' . $fotos->result[0]->fotogd;
            }
        }

        $dados = array(
            "logo" => $logo,
            "movimento" => $movimento,
            "itens" => $itensModel->result,
        );

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(20);
        $conf->setMargemInferior(10);

        $pdf = new GeradorDePdf("recibo_epi");
        $pdf->escreverPagina(view("reports.epi", $dados), null, "<p style='text-align: center;'>EPI Legal</p>", $conf);
        $pdf->renderizar();

        return $this->printReport($response, $pdf->renderizar());

    }

    public function getComprovante(Request $request, Response $response, $args = null)
    {
        try {
            // Obtém os dados do movimento
            $movimentosEpiVO = new MovimentosEpiVO();
            $movimentosEpiVO->codmovimentoepi = $this->getVal($args,'id');
            $movimentosEpi = new MovimentosEpi();
            $movimentosEpi->listarDadosAMF($movimentosEpiVO);

            if (getCounter($movimentosEpi->result) > 0) {
                $movimento = $movimentosEpi->result[0];
                // Verifica se possui data do comprovante setada
                if ($movimento->datacomprovante) {
                    // Obtém os arquivos (comprovantes) do movimento
                    $filesVO = new FilesVO();
                    $filesVO->codmovimentoepi = $movimento->codmovimentoepi;
                    $files = new Files();
                    $files->listToServices($filesVO);

                    $link = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $files->result[0]->link;

                    if (!file_exists($link)) {
                        throw new SequenceException("Arquivo não localizado no diretório");
                    }

                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $files->result[0]->mime_type = finfo_file($finfo, $link);
                    finfo_close($finfo);

                    $response->write(file_get_contents($link));

                    return $response->withHeader('Content-Type', $files->get('mime_type'));
                } else {
                    return $response->withJson(array('success' => false, 'msg' => 'Comprovante não localizado'), 404);
                }
            } else {
                return $response->withJson(array('success' => false, 'msg' => 'Movimento não localizado'), 404);
            }
        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    public function getComprovantes(Request $request, Response $response, $args = null)
    {
        $listaArquivosZip = [];

        if (empty($request->getParam("ids"))) {
            return $response->withJson(array('success' => false, 'msg' => 'Nenhum movimento foi selecionado'), 400);
        }

        $items = explode(",", $request->getParam("ids"));

        try {
            foreach ($items as $item) {
                // Obtém os dados do movimento
                $movimentosEpiVO = new MovimentosEpiVO();
                $movimentosEpiVO->codmovimentoepi = $item;
                $movimentosEpi = new MovimentosEpi();
                $movimentosEpi->listarDadosAMF($movimentosEpiVO);

                if (getCounter($movimentosEpi->result) > 0) {
                    $movimento = $movimentosEpi->result[0];
                    // Verifica se possui data do comprovante setada
                    if (!is_null($movimento->datacomprovante)) {
                        // Obtém os arquivos (comprovantes) do movimento
                        $filesVO = new FilesVO();
                        $filesVO->codmovimentoepi = $movimento->codmovimentoepi;
                        $files = new Files();
                        $files->listToServices($filesVO);

                        foreach ($files->result as $file) {
                            $link = DIRFILES . ConexaoPadrao::getSchema() . DIRECTORY_SEPARATOR . $file->link;
                            $name = $movimento->codmovimentoepi . "-" . $movimento->cliente . "-" . $movimento->funcionario . "." . $file->tipo;

                            if (!file_exists($link)) {
                                throw new SequenceException("Arquivo não localizado no diretório");
                            }

                            $listaArquivosZip[$name] = $link;
                        }
                    } else {
                        return $response->withJson(array('success' => false, 'msg' => 'Comprovante não localizado'), 404);
                    }
                } else {
                    return $response->withJson(array('success' => false, 'msg' => 'Movimento não localizado'), 404);
                }
            }

            ZipManager::downloadAndDeleteZip(date('Ymd-his'), DIRENDPOINT . "temp", $listaArquivosZip);
        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }

        return $response->withJson(array('success' => true, 'msg' => "Arquivo ZIP com os comprovantes criado com sucesso."), 200);
    }

    private function atualizaDataRecibo($movimento)
    {
        $vo = $this->prepareVO($movimento, new MovimentosEpiVO);
        $vo->datarecibo = $this->getCurrentDate();
        $vo->horarecibo = $this->getCurrentTime();

        $model = new MovimentosEpi();
        $id = $model->insertNew($vo);

        return $id;
    }

    private function atualizaDataComprovanteEntrega($movimento)
    {

        $vo = $this->prepareVO($movimento, new MovimentosEpiVO);
        $vo->datacomprovante = $this->getCurrentDate();
        $vo->horacomprovante = $this->getCurrentTime();
        $vo->dataentrega = $this->getCurrentDate();
        $vo->horaentrega = $this->getCurrentTime();

        $model = new MovimentosEpi();
        $id = $model->insertNew($vo);

        return $vo;
    }

    // Retorna se existe estoque (primário) suficiente para executar a movimentação
    private function verificaEstoqueParaMovimentacao(ProdutosMovimentoEpiVO $vo, $tipomovimento)
    {
        // Verifica apenas se for uma operação de saída
        if ($tipomovimento == 2) {
            // Seleciona o saldo do produto no estoque (primário)
            $produtosVO = new ProdutosVO();
            $produtosVO->codproduto = $vo->codproduto;
            $produtos = new Produtos();
            $produtos->getAll($produtosVO);

            if (!empty($produtos->result)) {

                if ($produtos->result[0]->controlaestq != "f") {
                    $saldoAtualDoProduto = $produtos->result[0]->saldoestoque;

                    // Retorna se o saldo atual do produto for suficiente para a movimentação
                    return ($saldoAtualDoProduto >= $vo->quantidade);
                }
            }
        }

        return true;
    }

    // Retorna se existe estoque suficiente para executar a movimentação
    private function verificaEstoqueEpiParaMovimentacao(ProdutosMovimentoEpiVO $vo, $tipomovimento)
    {
        // Verifica apenas se for uma operação de saída e se tiver funcionário
        if ($tipomovimento == 2 && !empty($vo->codfuncionario)) {
            // Seleciona o saldo do produto no estoque (primário)
            $produtosClienteVO = new ProdutosClienteVO();
            $produtosClienteVO->codproduto = $vo->codproduto;
            $produtosClienteVO->codcliente = $vo->codcliente;
            $produtosCliente = new ProdutosCliente();
            $produtosCliente->getAll($produtosClienteVO);

            if (!empty($produtosCliente->result)) {
                $saldoAtualDoProduto = $produtosCliente->result[0]->saldoatual;
                // Retorna se o saldo atual do produto for suficiente para a movimentação
                return ($saldoAtualDoProduto >= $vo->quantidade);
            }
        }

        return true;
    }

    private function movimentaEstoque($movimento)
    {

        $movimentoEpiVO = $this->prepareVO($movimento, new MovimentosEpiVO);

        //throw new SequenceException($movimentoEpiVO->dataentrega);

        // Obtem os itens
        $produtosMovimentoEpiVO = new ProdutosMovimentoEpiVO();
        $produtosMovimentoEpiVO->codmovimentoepi = $movimentoEpiVO->codmovimentoepi;

        $produtosMovimentoEpi = new ProdutosMovimentoEpi();
        $produtosMovimentoEpi->listarDadosAMF($produtosMovimentoEpiVO);

        foreach ($produtosMovimentoEpi->result as $item) {

            if ($movimentoEpiVO->codfuncionario) {

                // Possui codfuncionario
                // Movimenta apenas estoque epi (secundário)

                // Alimenta o VO com as informações do movimento
                $estoquesEpiVO = new EstoquesEpiVO();
                $estoquesEpiVO->tipomovimento = $movimentoEpiVO->tipomovimento; // Mesmo tipo do movimento
                $estoquesEpiVO->datamovimento = $movimentoEpiVO->dataentrega;
                $estoquesEpiVO->codcliente = $movimentoEpiVO->codcliente;
                $estoquesEpiVO->codfuncionario = $movimentoEpiVO->codfuncionario;

                // Alimenta o VO com as informações do item
                $estoquesEpiVO->codproduto = $item->codproduto;
                $estoquesEpiVO->quantidade = $item->quantidade;

                // Chama a model para executar a ação
                $estoquesEpi = new EstoquesEpi();
                $estoquesEpi->insertNewEstoquesEpi($estoquesEpiVO);

            } else {

                // Não possui codfuncionario
                // Faz "transferência" entre estoques - movimenta estoque (primário) e estoque epi (secundário)

                // Movimentação no estoque principal

                // Alimenta o VO com as informações do movimento
                $estoquesVO = new EstoquesVO();
                $estoquesVO->datamovimento = $movimentoEpiVO->dataentrega;
                $estoquesVO->codloja = $movimentoEpiVO->codloja;
                $estoquesVO->origem = Estoques::ORIGEM_MOVIMENTO_EPI;
                $estoquesVO->tipoestoque = Estoques::TIPOESTOQUE_FISICO;
                $estoquesVO->observacao = "Movimentação de EPI";

                // Alimenta o VO com as informações do item
                $estoquesVO->codproduto = $item->codproduto;
                $estoquesVO->quantidade = $item->quantidade;
                $estoquesVO->codfornecedor = $item->codfornecedor;

                // Moivmentação no estoque secundário

                // Alimenta o VO com as informações do movimento
                $estoquesEpiVO = new EstoquesEpiVO();
                $estoquesEpiVO->datamovimento = $movimentoEpiVO->dataentrega;
                $estoquesEpiVO->codcliente = $movimentoEpiVO->codcliente;
                $estoquesEpiVO->codfuncionario = $movimentoEpiVO->codfuncionario;

                // Alimenta o VO com as informações do item
                $estoquesEpiVO->codproduto = $item->codproduto;
                $estoquesEpiVO->quantidade = $item->quantidade;

                // Define o tipo de movimento dos estoques

                if ($movimentoEpiVO->tipomovimento == EstoquesEpi::MOVIMENTO_ENTRADA) {

                    // Se o tipomovimento for de entrada,
                    // o tipomovimentodo estoque será de entrada
                    // e o tipomovimento do estoque epi será de saída
                    $estoquesVO->tipomovimento = Estoques::MOVIMENTO_ENTRADA;
                    $estoquesEpiVO->tipomovimento = EstoquesEpi::MOVIMENTO_SAIDA;

                } else {

                    // Se o tipomovimento for de saída,
                    // o tipomovimentodo estoque será de saída
                    // e o tipomovimento do estoque epi será de entrada
                    $estoquesVO->tipomovimento = Estoques::MOVIMENTO_SAIDA;
                    $estoquesEpiVO->tipomovimento = EstoquesEpi::MOVIMENTO_ENTRADA;

                }

                // Verifica a existência do produto na tabela produtoscliente
                $this->checkProdutoCliente([
                    "tipomovimento" => $movimentoEpiVO->tipomovimento,
                    "codfuncionario" => $movimentoEpiVO->codfuncionario,
                    "codloja" => $movimentoEpiVO->codloja,
                    "codproduto" => $item->codproduto,
                    "codfornecedor" => $item->codfornecedor,
                    "codcliente" => $movimentoEpiVO->codcliente,
                ]);

                // Chama as models para executar as ações
                $estoques = new Estoques();
                $estoques->insertNewEstoques($estoquesVO);

                $estoquesEpi = new EstoquesEpi();
                $estoquesEpi->insertNewEstoquesEpi($estoquesEpiVO);

            }
        }
    }

    // Verifica se existe o registro do item na tabela produtoscliente, se não existe, cria
    private function checkProdutoCliente($dados)
    {
        // Verifica se é uma operação de saída sem funcionário (assessoria->empresa)
        if ($dados["tipomovimento"] == EstoquesEpi::MOVIMENTO_SAIDA && !(isset($dados["codfuncionario"]))) {

            // Verifica se existe na tabela produtoscliente algum produto igual para aquele cliente
            $produtoClienteModel = new ProdutosCliente();
            $produtoClienteVO = new ProdutosClienteVO();
            $produtoClienteVO->codproduto = $dados["codproduto"];
            $produtoClienteVO->codcliente = $dados["codcliente"];
            $produtoClienteModel->listarDadosAMF($produtoClienteVO);

            $precisaCriarRegistro = (getCounter($produtoClienteModel->result) == 0);

            // Só cria o registro na tabela se não existir nenhum registro daquele produto para aquele cliente
            if ($precisaCriarRegistro) {
                // Cria o VO da tabela produtoscliente
                $vo = new ProdutosClienteVO();
                $vo->codloja = $dados["codloja"];
                $vo->codproduto = $dados["codproduto"];
                $vo->codfornecedor = $dados["codfornecedor"];
                $vo->codcliente = $dados["codcliente"];
                $vo->saldoatual = 0;
                $vo->estoqueminimo = 0;

                // Insere o registro
                $model = new ProdutosCliente();
                $id = $model->insertNew($vo);
            }
        }

    }

    public function insertFile(Request $request, Response $response, $args = null)
    {
        try {

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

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

                if (empty($file['size'])) {
                    throw new SequenceException("Arquivo não recebido para incluir na movimentação.");
                }

                $vo = new FilesVO();
                $vo->codmovimentoepi = $this->getVal($args, 'id');

                $obImag = new Imagens('filesInput');
                $obImag->carregaFiles('_fl_' . $vo->codmovimentoepi, DIRFILES, ConexaoPadrao::getSchema());

                $vo->link = $obImag->getNovoNome();
                $vo->nome = $obImag->getName();
                $vo->tamanho = $obImag->getTamanho();
                $vo->tipo = $obImag->getMime();

                $model = new Files();
                $model->inserirDadosAMF($vo);
            }

            $vo = new MovimentosEpiVO();
            $vo->codmovimentoepi = $this->getVal($args, 'id');
            $model = new MovimentosEpi();
            $model->listarDadosAMF($vo);

            if (getCounter($model->result) <= 0) {
                throw new SequenceException("Movimento não localizado.");
            }

            $movimento = $model->result[0];

            if (!is_null($movimento->dataentrega)) {
                throw new SequenceException("Não é possível anexar o comprovante, pois este movimento já possui um lançamento de estoque.", 1);
            }

            $vo = new MovimentosEpiVO();
            $vo->codmovimentoepi = $this->getVal($args, 'id');
            $model = new MovimentosEpi();
            $model->listarDadosAMF($vo);
            $movimento = $model->result[0];

            // Atualiza a Data do Comprovante
            $movimentoVO = $this->atualizaDataComprovanteEntrega($movimento);
            $this->movimentaEstoque($movimentoVO);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson(array('success' => true, 'msg' => "Comprovante anexado com sucesso"), 200);

        } catch (SequenceException $e) {

            if ($e->getCode() == 1) {
                return $response->withJson(array('success' => false, 'msg' => $e->getMessage(), 'finalizado' => true), 400);
            }

            return $response->withJson(array('success' => false, 'msg' => $e->getMessage(), 'finalizado' => false), 400);

        }
    }

    public function deleteFile(Request $request, Response $response, $args = null)
    {
        try {

            $vo = new FilesVO();
            $vo->codfile = $this->getVal($args, 'codfile');

            $model = new Files();
            $model->deletarDadosAMF($vo);

            return $response->withJson(array('success' => true, 'msg' => "Comrpovante removido com sucesso"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('success' => false, 'msg' => $e->getMessage()), 400);
        }
    }

    public function getListCliente(Request $request, Response $response, $args = null)
    {

        $vo = new MovimentosEpiVO();
        $vo->codcliente = $this->getVal($args, 'id');
        $vo->addOrder("id", "DESC");

        $model = new MovimentosEpi();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result], 200);
    }

    public function getListAll(Request $request, Response $response, $args = null)
    {

        $this->total_rows = 50;

        $movimentosEpiVO = new MovimentosEpiVO();

        $movimentosEpiVO->offset = $request->getQueryParam('offset');

        if (empty($movimentosEpiVO->offset)) {
            $movimentosEpiVO->offset = 1;
        }

        $movimentosEpiVO->limite = $request->getQueryParam('limit');

        if (empty($movimentosEpiVO->limite) || ($movimentosEpiVO->limite > $this->total_rows)) {
            $movimentosEpiVO->limite = $this->total_rows;
        }

        $movimentosEpiVO->addOrder("id", "DESC");

        $modelCount = new MovimentosEpi();
        $modelCount->getCountRegistersToApi($movimentosEpiVO);

        $model = new MovimentosEpi();
        $model->listToApi($movimentosEpiVO);

        $this->data = $this->paginations($model->result, $movimentosEpiVO->offset, $modelCount->countResults, $movimentosEpiVO->limite, $movimentosEpiVO->offset);

        $this->data = $this->getDataResponseClient($this->data);

        return $response->withJson($this->data, 200);

    }

    public function getListFinalizados(Request $request, Response $response, $args = null)
    {

        $modelCount = new MovimentosEpi();
        $modelCount->countFinalizados();

        $movimentosEpiVO = new MovimentosEpiVO();
        $movimentosEpiVO->limite = $this->total_rows;
        $movimentosEpiVO->offset = 0;

        if (!empty($request->getParam("pag"))) {
            $movimentosEpiVO->offset = ($request->getParam("pag") - 1) * $movimentosEpiVO->limite;
        }

        $model = new MovimentosEpi();
        $model->listarFinalizados($movimentosEpiVO);

        $this->data = $this->paginations($model->result, $movimentosEpiVO->offset, $modelCount->countResults, $movimentosEpiVO->limite, $movimentosEpiVO->offset);
        $this->data = $this->getDataResponseClient($this->data);

        return $response->withJson($this->data, 200);
    }

    public function getListPendentes(Request $request, Response $response, $args = null)
    {

        $modelCount = new MovimentosEpi();
        $modelCount->countPendentes();

        $movimentosEpiVO = new MovimentosEpiVO();
        $movimentosEpiVO->limite = $this->total_rows;
        $movimentosEpiVO->offset = 0;

        if (!empty($request->getParam("pag"))) {
            $movimentosEpiVO->offset = ($request->getParam("pag") - 1) * $movimentosEpiVO->limite;
        }

        $model = new MovimentosEpi();
        $model->listarPendentes($movimentosEpiVO);

        $this->data = $this->paginations($model->result, $movimentosEpiVO->offset, $modelCount->countResults, $movimentosEpiVO->limite, $movimentosEpiVO->offset);
        $this->data = $this->getDataResponseClient($this->data);

        return $response->withJson($this->data, 200);
    }

    public function getListClienteFinalizados(Request $request, Response $response, $args = null)
    {

        $movimentosEpiVO = new MovimentosEpiVO();
        $movimentosEpiVO->codcliente = $this->getVal($args, 'id');

        if ($movimentosEpiVO->codcliente < 1) {
            throw new SequenceException("Obrigatório informar o cliente.");
        }

        $modelCount = new MovimentosEpi();
        $modelCount->countFinalizados($movimentosEpiVO);

        $movimentosEpiVO->limite = $this->total_rows;
        $movimentosEpiVO->offset = 0;

        if (!empty($request->getParam("pag"))) {
            $movimentosEpiVO->offset = ($request->getParam("pag") - 1) * $movimentosEpiVO->limite;
        }

        $model = new MovimentosEpi();
        $model->listarFinalizados($movimentosEpiVO);

        $this->data = $this->paginations($model->result, $movimentosEpiVO->offset, $modelCount->countResults, $movimentosEpiVO->limite, $movimentosEpiVO->offset);
        $this->data = $this->getDataResponseClient($this->data);

        return $response->withJson($this->data, 200);
    }

    public function getListClientePendentes(Request $request, Response $response, $args = null)
    {

        $movimentosEpiVO = new MovimentosEpiVO();
        $movimentosEpiVO->codcliente = $this->getVal($args, 'id');

        if ($movimentosEpiVO->codcliente < 1) {
            throw new SequenceException("Obrigatório informar o cliente.");
        }

        $modelCount = new MovimentosEpi();
        $modelCount->countPendentes($movimentosEpiVO);

        $movimentosEpiVO->limite = $this->total_rows;
        $movimentosEpiVO->offset = 0;

        if (!empty($request->getParam("pag"))) {
            $movimentosEpiVO->offset = ($request->getParam("pag") - 1) * $movimentosEpiVO->limite;
        }

        $model = new MovimentosEpi();
        $model->listarPendentes($movimentosEpiVO);

        $this->data = $this->paginations($model->result, $movimentosEpiVO->offset, $modelCount->countResults, $movimentosEpiVO->limite, $movimentosEpiVO->offset);
        $this->data = $this->getDataResponseClient($this->data);

        return $response->withJson($this->data, 200);
    }

    public function efetivarEntrega(Request $request, Response $response, $args = [])
    {

        $movimento = $this->getMovimento($this->getVal($args, 'id'));

        if (empty($movimento)) {
            $data = array('success' => false, 'msg' => 'Movimento não encontrado');
            return $response->withJson($data, 404);
        }

        $movimento->dataentrega = $this->getCurrentDate();
        $movimento->horaentrega = $this->getCurrentTime();

        $model = new MovimentosEpi();
        $id = $model->insertNew($this->prepareVO($movimento, new MovimentosEpiVO));

        $this->movimentaEstoque($movimento);

        $data = array('success' => true, 'msg' => "Efetivação realizada com sucesso.", 'id' => $id);
        return $response->withJson($data, 200);
    }

}
