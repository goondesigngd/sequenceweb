<?php

use Slim\Http\Request;
use Slim\Http\Response;

class SpedNfeController extends Controller
{

    public function printNf(Request $request, Response $response, $args)
    {

        $this->authStore($this->getVal($args, 'lg'), true);

        try {

            $spedNfeVO = new SpedNfeVO();
            $spedNfeVO->operacaofiscal = $this->getVal($args, 'operacaofiscal');
            $spedNfeVO->chavenfe = $this->getVal($args, 'chave');

            if (empty($spedNfeVO->chavenfe)) {
                throw new SequenceException("Chave do SPED não informado.");
            }

            $spedNfe = new SpedNfe();
            $spedNfe->getSimpleSped($spedNfeVO);

            if (getCounter($spedNfe->result) == 0) {
                throw new SequenceException("Registro não localizado");
            }

            /**
             * Procedimento NFE Federativa
             */
            if ($spedNfe->get("operacaofiscal") == SpedNfe::OPERACAO_FISCAL_NFE) {

                $xml = "";

                if (!empty($spedNfe->getItem(0, 'xmlremessa'))) {
                    $xml = $spedNfe->getItem(0, 'xmlremessa');
                }

                if (!empty($spedNfe->getItem(0, 'xmlassinado'))) {
                    $xml = $spedNfe->getItem(0, 'xmlassinado');
                }

                if (!empty($spedNfe->getItem(0, 'xmlautorizado'))) {
                    $xml = $spedNfe->getItem(0, 'xmlautorizado');
                }

                try {
                    $danfe = new Danfe($xml);
                    $danfe->debugMode(false);
                    $danfe->creditsIntegratorFooter(Helpers::getSystemName());
                    $danfe->monta($logo);
                    $pdf = $danfe->render();
                    //o pdf porde ser exibido como view no browser
                    //salvo em arquivo
                    //ou setado para download forçado no browser
                    //ou ainda gravado na base de dados
                    header('Content-Type: application/pdf');
                    echo $pdf;
                } catch (InvalidArgumentException $e) {
                    echo "Ocorreu um erro durante o processamento :" . $e->getMessage();
                }
            }

            /**
             * Procedimento para NFS-e Municipal
             */
            if ($spedNfe->get("operacaofiscal") == SpedNfe::OPERACAO_FISCAL_NFSE) {

                $loja = $this->row("lojas", "codloja", $spedNfe->get("codloja"));
                $cidade = $this->row("cidades", "codcidade", $loja->get("codcidade"));

                if (empty($cidade->get("codigomunicipio"))) {
                    throw new SequenceException("Não foi informado código de município.");
                }

                // Bento
                //  if ($cidade->get("codigomunicipio") == "8541") {
                return $response->withHeader('Location', $spedNfe->get("acessonf"));

                //}

            }

        } catch (SequenceException $e) {

            return $e->getMessage();

        }
    }

    public function getXml(Request $request, Response $response, $args)
    {

        $this->authStore($this->getVal($args, 'lg'), true);

        try {

            $spedNfeVO = new SpedNfeVO();
            $spedNfeVO->operacaofiscal = $this->getVal($args, 'operacaofiscal');
            $spedNfeVO->chavenfe = $this->getVal($args, 'chave');

            if (empty($spedNfeVO->chavenfe)) {
                throw new SequenceException("Chave do SPED não informado.");
            }

            $spedNfe = new SpedNfe();

            $xml = $spedNfe->getXml($spedNfeVO);

            $response->write($xml);

            return $response->withHeader('Content-Type', 'application/xml')
                ->withHeader('Content-Length', strlen($xml))
                ->withHeader('Content-Description', 'File Transfer')
                ->withHeader('Content-Transfer-Encoding', 'binary')
                ->withHeader('Content-Disposition', 'attachment; filename="' . $spedNfeVO->operacaofiscal . "-" . $spedNfeVO->chavenfe . '.xml"')
                ->withHeader('Expires', '0')
                ->withHeader('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
                ->withHeader('Pragma', 'public');

        } catch (SequenceException $e) {

            return $e->getMessage();

        }
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function getList(Request $request, Response $response, $args = null) {
        $model = new SpedNfe();

        if(!is_null($request->getParam("limit"))) {
            $this->total_rows = $request->getParam("limit");
        }

        $total = $model->countData($this->setVOForCount($request, new SpedNfeVO))[0]->count;
        $pages = ceil($total / $this->total_rows);

        $order = ["id", "codfaturamento", "numeronf", "serie", "datacriacao", "ambiente", "dataautorizado", "dataretorno"];
        $model->listarDadosAMF($this->setVO($request, new SpedNfeVO, $order, $this->total_rows));

        return $response->withJson(["result" => $model->result, "pages" => $pages], 200);
    }

    public function getOne(Request $request, Response $response, $args = null) {
        $vo = new SpedNfeVO();
        $vo->codspednfe = $this->getVal($args, 'id');
        
        $model = new SpedNfe();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

    // Mensagens
    public function getListMensagens(Request $request, Response $response, $args = null) {
        $vo = new MensagensSpedNfeVO();
        $vo->codspednfe = $this->getVal($args, 'codspednfe');

        $model = new MensagensSpedNfe();
        $model->listarDadosAMF($vo);
        return $response->withJson(["result" => $model->result, "pages" => 1], 200);
    }

    public function getOneMensagens(Request $request, Response $response, $args = null) {
        $vo = new MensagensSpedNfeVO();
        $vo->codspednfe = $this->getVal($args, 'codspednfe');
        $vo->codmensagenspednfe = $this->getVal($args, 'codmensagenspednfe');

        $model = new MensagensSpedNfe();
        $model->listarDadosAMF($vo);

        return $response->withJson($model->result[0], 200);
    }

}
