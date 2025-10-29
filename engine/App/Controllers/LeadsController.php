<?php

use Slim\Http\Request;
use Slim\Http\Response;

class LeadsController extends Controller
{

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null)
    {
        $model = new Leads();

        if (!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $totalData = $model->countData($this->setVOForCount($request, new LeadsVO))[0];
        $total = $totalData->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "assunto"];
        $model->getAll($this->setVO($request, new LeadsVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages, "totals" => [
            "count" => $total,
            "valorestimado" => $totalData->valorestimado,
        ]], 200);
    }

    public function getOne(Request $request, Response $response, $args = null)
    {
        try {

            $vo = new LeadsVO();
            $vo->codlead = $this->getVal($args, 'id');
            $vo->codproprietariolead = $request->getParam("codproprietariolead");

            $model = new Leads();
            $model->getAll($vo);

            if (getCounter($model->result) > 0) {

                // Imagens
                $fotosCadastrosVO = new FotosCadastrosVO();
                $fotosCadastrosVO->codlead = (int) $vo->codlead;
                $fotosCadastros = new FotosCadastros();
                $fotosCadastros->listToServices($fotosCadastrosVO);

                $model->set("imgs", $fotosCadastros->result);

                return $response->withJson($model->result[0], 200);
            }

            throw new SequenceException("Registro não encontrado");

        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }
    }

    public function save(Request $request, Response $response)
    {
        $this->initControllers($request, $response);

        try {
            $vo = $this->prepareVO($this->body, new LeadsVO);

            $this->validator->addField($vo->assunto, "Assunto")->required();
            //$this->validator->addField($vo->codorigemlead, "Origem")->required();
            $this->validator->validateAll();

            $this->validator->validateAllByConfig($vo, "leads", (empty($vo->codlead) ? Validator::ACTION_INSERT : Validator::ACTION_UPDATE));

            $model = new Leads();
            $vo = $model->insertNew($vo);
            $data = array('success' => true, 'msg' => "Registro cadastrado com sucesso.", 'id' => $vo->id);
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

    public function remove(Request $request, Response $response, $args = null)
    {
        try {
            $this->removeItem($this->getVal($args, 'id'));
            return $response->withJson(array('msg' => "Registo excluído com sucesso."), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function removeMulti(Request $request, Response $response, $args = null)
    {
        $this->initControllers($request, $response);

        foreach ($this->body["items"] as $item) {
            try {
                $this->removeItem($item['id']);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    private function removeItem($id)
    {
        $vo = new LeadsVO();
        $vo->codlead = $id;

        $model = new Leads();
        $model->excluir($vo);
    }

    public function activateMulti(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {

            try {

                $vo = new LeadsVO();
                $vo->codlead = $this->getVal($item, "id");
                $vo->inativar = "f";

                $model = new Leads();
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

                $vo = new LeadsVO();
                $vo->codlead = $this->getVal($item, "id");
                $vo->inativar = "t";

                $model = new Leads();
                $model->forceFieldsEmpty();
                $model->toggleInativar($vo);

            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros inativados com sucesso."), 200);
    }

    public function checkBefore(Request $request, Response $response, $args)
    {

        $this->initControllers($request, $response);

        try {

            $vo = $this->prepareVO($this->body, new LeadsVO);
            $vo->codlead = $this->getVal($args, 'id');

            /**
             * verificação de duplicidade
             */

            $lead = (new Leads())->row('leads', 'codlead', $vo->codlead);

            $cadastrosVO = new CadastrosFilterVO();
            $cadastrosVO->codloja = (int) $lead->get('codloja');
            $cadastrosVO->nome = trim($lead->get('nomecontato'));
            $cadastrosVO->codcadastro = null;

            if (!empty($lead->get('nomeinstituicao'))) {
                $cadastrosVO->nome = trim($lead->get('nomeinstituicao'));
            }

            if (empty($cadastrosVO->nome)) {
                throw new SequenceException("Favor, informe um nome de contato ou instituição para qualificar este lead.");
            }

            $data = array('success' => true, 'result' => null);

            $cadastros = new Cadastros();
            $cadastros->getAll($cadastrosVO);

            if (getCounter($cadastros->result) > 0) {
                $data = array('result' => $cadastros->result[0]);
            }

            return $response->withJson($data, 200);

        } catch (SequenceException $e) {

            return $response->withJson(['msg' => $e->getMessage()], 400);
        }

    }

    public function qualify(Request $request, Response $response, $args)
    {

        $this->initControllers($request, $response);

        try {

            $vo = $this->prepareVO($this->body, new LeadsVO);
            $vo->codlead = $this->getVal($args, 'id');

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            /**
             * qualificação de Lead
             */

            $lead = (new Leads())->row('leads', 'codlead', $vo->codlead);

            $cadastrosVO = new CadastrosVO();
            $cadastrosVO->codcadastro = $vo->idqualificado;

            if (empty($cadastrosVO->codcadastro)) {

                $cadastrosVO->nome = trim($lead->get('nomecontato'));

                if (!empty($lead->get('nomeinstituicao'))) {
                    $cadastrosVO->nome = trim($lead->get('nomeinstituicao'));
                }

                $cadastrosVO->codcargo = $lead->get('codcargo');
                $cadastrosVO->codloja = $lead->get('codloja');
                $cadastrosVO->origem = Cadastros::ORIGEM_SEQUENCE;
                $cadastrosVO->tipocadastro = Cadastros::TIPO_CADASTRO_PROSPEC;
                $cadastrosVO->codrelacaocadastro = $lead->get('codcadastro');

                if (!empty($lead->get('nomeinstituicao'))) {

                    $cadastrosVO->tipopessoa = Cadastros::TIPO_PESSOA_JURIDICA;

                    if (!empty($lead->get('cnpj'))) {

                        $documentosVO = new DocumentosVO();
                        $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_CNPJ;
                        $documentosVO->numerodocumento = $lead->get('cnpj');

                        $cadastrosVO->documentos[] = $documentosVO;

                    }

                } else {

                    $cadastrosVO->tipopessoa = Cadastros::TIPO_PESSOA_FISICA;

                    if (!empty($lead->get('cpf'))) {

                        $documentosVO = new DocumentosVO();
                        $documentosVO->tipodocumento = Documentos::TIPO_DOCUMENTO_CPF;
                        $documentosVO->numerodocumento = $lead->get('cpf');

                        $cadastrosVO->documentos[] = $documentosVO;

                    }
                }

                if (!empty($lead->get('endereco'))) {

                    $enderecosVO = new EnderecosVO();
                    $enderecosVO->endereco = $lead->get('endereco');
                    $enderecosVO->numero = $lead->get('numero');
                    $enderecosVO->complemento = $lead->get('complemento');
                    $enderecosVO->adicional2 = $lead->get('bairro');
                    $enderecosVO->codregiao = $lead->get('codregiao');
                    $enderecosVO->codestado = $lead->get('codestado');
                    $enderecosVO->codcidade = $lead->get('codcidade');
                    $enderecosVO->codpais = $lead->get('codpais');
                    $enderecosVO->cep = $lead->get('cep');

                    $cadastrosVO->enderecos[] = $enderecosVO;
                }

                if (!empty($lead->get('telefone')) || !empty($lead->get('celular')) || !empty($lead->get('email'))) {

                    $formasContatosVO = new FormasContatosVO();
                    $formasContatosVO->tipocontato = FormasContatos::TIPO_CONTATO_COMERCIAL;
                    $formasContatosVO->nome = $lead->get('nomecontato');
                    $formasContatosVO->celular = $lead->get('celular');
                    $formasContatosVO->telefone = $lead->get('telefone');
                    $formasContatosVO->email = $lead->get('email');

                    $cadastrosVO->formacontatos[] = $formasContatosVO;

                }

                if (!empty($lead->get('codcadastro'))) {

                    $cadastrosRelacionadosVO = new CadastrosRelacionadosVO();
                    $cadastrosRelacionadosVO->codrelacionado = $lead->get('codcadastro');

                    $cadastrosVO->relacionados[] = $cadastrosRelacionadosVO;
                }

                $cadastros = new Cadastros();
                $cadastrosVO = $cadastros->insertNewBlock($cadastrosVO);

            }

            $data = array('msg' => "Muito bom!!! \r\rO lead foi qualificado e agora falta pouco para você converter uma venda.", 'id' => 0);

            $convert_lead = $this->getValParameter("converteleadorcamentovenda");

            if ($convert_lead == 'S') {

                $orcamentoVendasVO = new OrcamentoVendasVO();
                $orcamentoVendasVO->codloja = $lead->get('codloja');
                $orcamentoVendasVO->codcliente = $cadastrosVO->codcadastro;
                $orcamentoVendasVO->codfornecedor = $lead->get('codproprietariolead');
                $orcamentoVendasVO->observacoes = $lead->get('assunto') . "\n";
                $orcamentoVendasVO->observacoes = $orcamentoVendasVO->observacoes . $lead->get('observacoes') . "\n";

                if (!empty($lead->get('codcadastro'))) {
                    $relacionado = (new Cadastros())->row('cadastros', 'codcadastro', $lead->get('codcadastro'));
                    $orcamentoVendasVO->observacoes = $orcamentoVendasVO->observacoes . $relacionado->get('nome') . "\n";
                }

                $orcamentoVenda = (new OrcamentoVendas())->insertNew($orcamentoVendasVO);

                (new Leads())->newFlowStageForIdForm(1, 2, 'orcamentovendas', $orcamentoVenda->codorcamentovenda, 'leads', $vo->codlead);

                $data['id'] = $orcamentoVenda->codorcamentovenda;

            }

            $leadsVO = new LeadsVO();
            $leadsVO->codlead = $vo->codlead;
            $leadsVO->codstatuslead = 3;

            $leads = new Leads();
            $leads->forceFieldsEmpty(false);
            $leads->alterarDadosAMF($leadsVO);

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $response->withJson($data, 200);

        } catch (SequenceException $e) {

            return $response->withJson(['success' => false, 'msg' => $e->getMessage(), 'duplicate' => $duplicate], 400);
        }

    }

    public function insertImage(Request $request, Response $response, $args = null)
    {
        try {
            $body = $request->getParsedBody();

            $vo = new LeadsVO();
            $vo->codlead = $this->getVal($args, 'id');

            $model = new Leads();
            $model->listarDadosAMF($vo);

            $paginasVO = new PaginasVO();
            $paginasVO->codpagina = $this->getVal($body, 'codpagina');

            $paginas = new Paginas();
            $paginas->listarDadosAMF($paginasVO);

            if (getCounter($paginas->result) == 0) {
                throw new SequenceException("Página código {$paginasVO->codpagina} não encontrada.");
            }

            $paginasVO->tipodimensaopq = $paginas->result[0]->tipodimensaopq;
            $paginasVO->tipodimensaogd = $paginas->result[0]->tipodimensaogd;
            $paginasVO->dimensaofixapq = $paginas->result[0]->dimensaofixapq;
            $paginasVO->dimensaofixagd = $paginas->result[0]->dimensaofixagd;
            $paginasVO->alturafixapq = $paginas->result[0]->alturafixapq;
            $paginasVO->largurafixapq = $paginas->result[0]->largurafixapq;
            $paginasVO->alturafixagd = $paginas->result[0]->alturafixagd;
            $paginasVO->largurafixagd = $paginas->result[0]->largurafixagd;
            $paginasVO->qualidadeimg = (int) $paginas->result[0]->qualidadeimg;
            $paginasVO->qualidadeimg = ($paginasVO->qualidadeimg == 0 ? null : $paginasVO->qualidadeimg);

            // Ajusta o Array de Imagens Upadas
            $arrFiles = [];
            for ($i = 0; $i < getCounter($_FILES['imagesInput']["tmp_name"]); $i++) {
                $arrFiles[$i]["tmp_name"] = $_FILES['imagesInput']["tmp_name"][$i];
                $arrFiles[$i]["name"] = $_FILES['imagesInput']["name"][$i];
                $arrFiles[$i]["size"] = $_FILES['imagesInput']["size"][$i];
                $arrFiles[$i]["error"] = $_FILES['imagesInput']["error"][$i];
            }

            // Percorre o Array
            foreach ($arrFiles as $file) {
                $_FILES['imagesInput'] = $file;

                $obFotoCadastrosVO = new FotosCadastrosVO();
                $obFotoCadastrosVO->codlead = $this->getVal($args, 'id');

                $obImag = new Imagens('imagesInput', null, $paginasVO->qualidadeimg);

                if ($paginasVO->tipodimensaopq == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixapq, '_pq_' . $obFotoCadastrosVO->codlead, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaopq == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixapq, '_pq_' . $obFotoCadastrosVO->codlead, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixapq, $paginasVO->alturafixapq, '_pq_' . $obFotoCadastrosVO->codlead, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaopq == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_pq_' . $obFotoCadastrosVO->codlead, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotopq = $obImag->getNovoNome();

                if ($paginasVO->tipodimensaogd == 1) {
                    $obImag->carregaImagem($paginasVO->dimensaofixagd, '_gd_' . $obFotoCadastrosVO->codlead, DIRFOTOS, ConexaoPadrao::getSchema());
                } elseif ($paginasVO->tipodimensaogd == 2) {
                    $obImag->carregaImagem($paginasVO->largurafixagd, '_gd_' . $obFotoCadastrosVO->codlead, DIRFOTOS, ConexaoPadrao::getSchema());
                    $obImag->carregaImagemTamanhoFixo($paginasVO->largurafixagd, $paginasVO->alturafixagd, '_gd_' . $obFotoCadastrosVO->codlead, DIRFOTOS, ConexaoPadrao::getSchema(), $obImag->getDirBaseColagem());
                } elseif ($paginasVO->tipodimensaogd == 3) {
                    $obImag->carregaImagemTamanhoOriginal('_gd_' . $obFotoCadastrosVO->codlead, DIRFOTOS, ConexaoPadrao::getSchema());
                }

                $obFotoCadastrosVO->fotogd = $obImag->getNovoNome();

                $obFotoCadastrosVO->nome = $obImag->getName();
                $obFotoCadastrosVO->title = $obImag->getTitle();

                (new FotosCadastros())->cadastraImgLead($obFotoCadastrosVO);
            }

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (Exception $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function updateImage(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        try {
            $fotosCadastroVO = new FotosCadastrosVO();
            $fotosCadastroVO->codfotocadastro = $this->getVal($args, 'codfotocadastro');
            $fotosCadastroVO->title = $this->getVal($body, 'title');

            $model = new FotosCadastros();
            $model->alterarDescricao($fotosCadastroVO);

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function definirCapaImage(Request $request, Response $response, $args = null)
    {
        try {
            $fotosCadastroVO = new FotosCadastrosVO();
            $fotosCadastroVO->codlead = $this->getVal($args, 'id');
            $fotosCadastroVO->codfotocadastro = $this->getVal($args, 'codfotocadastro');

            $model = new FotosCadastros();
            $model->definirImagemCapa($fotosCadastroVO);

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function deleteImage(Request $request, Response $response, $args = null)
    {
        try {

            $vo = new FotosCadastrosVO();
            $vo->codfotocadastro = $this->getVal($args, 'codfotocadastro');

            $model = new FotosCadastros();
            $model->deletarDadosAMF($vo);

            return $response->withJson(array('msg' => "OK"), 200);
        } catch (SequenceException $e) {
            return $response->withJson(array('msg' => $e->getMessage()), 400);
        }
    }

    public function deleteMultiImage(Request $request, Response $response, $args = null)
    {
        $body = $request->getParsedBody();

        foreach ($body["items"] as $item) {
            try {
                $vo = new FotosCadastrosVO();
                $vo->codfotocadastro = $this->getVal($item, 'codfotocadastro');

                $model = new FotosCadastros();
                $model->deletarDadosAMF($vo);
            } catch (SequenceException $e) {
                return $response->withJson(array('msg' => $e->getMessage()), 400);
            }
        }

        return $response->withJson(array('msg' => "Registros excluídos com sucesso."), 200);
    }

    public function orderImages(Request $request, Response $response)
    {
        $body = $request->getParsedBody();

        try {
            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            //dd($body);

            foreach ($body as $i => $item) {
                $fotosCadastrosVO = new FotosCadastrosVO();
                $fotosCadastrosVO->codfotocadastro = $this->getVal($this->getVal($item, 'item'), 'codfotocadastro');
                $fotosCadastrosVO->ordem = $i + 1;

                $fotosCadastros = new FotosCadastros();
                $fotosCadastros->orderItem($fotosCadastrosVO);
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            $data = array('success' => true, 'msg' => "Ordenação realizada com sucesso.");
        } catch (SequenceException $e) {
            $data = array('success' => false, 'msg' => $e->getMessage());
            return $response->withJson($data, 400);
        }

        return $response->withJson($data, 200);
    }

}
