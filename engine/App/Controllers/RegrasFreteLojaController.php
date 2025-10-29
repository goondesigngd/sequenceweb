<?php

use EscapeWork\Frete\Correios\Data;
use Slim\Http\Request;
use Slim\Http\Response;

class RegrasFreteLojaController extends Controller
{

    /**
     * Lista de produtos para API
     */
    public function getPlan(Request $request, Response $response, array $args = null)
    {

        try {

            /**
             * Abre conexao mediante autorizacao de loja
             */

            $this->authStore($this->getVal($args, 'lg'), true);

            /**
             * Atribuindo valores ao aobjeto VO
             */
            $regrasFreteLojasVO = new RegrasFreteLojasVO();
            $regrasFreteLojasVO->codloja = $this->getVal($args, 'id');
            //$regrasFreteLojasVO->codtransportadora = $this->getVal($args, 'trans');

            $regrasFreteLojas = new RegrasFreteLojas();
            $regrasFreteLojas->listToDownloadPlan($regrasFreteLojasVO);

            if ($regrasFreteLojas->countResults == 0) {
                throw new SequenceException("Não há registros de regra de frete para esta loja.");
            }

            return $this->getExcel($regrasFreteLojas->result, "regras-frete.xls", "Regras de frete", "Regras do frete X");

        } catch (SequenceException $e) {
            $this->data = $this->getDataResponseClient($this->data, $e->getMessage(), false);

        }

        return $response->withJson($this->data, 200);

    }

    // Upload de emails separados por ponto e vírgula
    public function setPlan(Request $request, Response $response)
    {

        $this->initApiValidations($request, $response);

        $this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'), true);

        $file = $request->getUploadedFiles();

        if ($file["xmlFile"]->getClientMediaType() == "application/octet-stream") {

            //$file = file_get_contents($file["file"]->file);
            $import = new ExcelImportClass($file["xmlFile"]->file, 1);

            $arrayExcel = $import->getRows();

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $codloja = $this->getObjectElementByProperty($this->json_parsed, 'id');

            // Excluir resgistros da tranportadora
            $regrasFreteLojasVO = new RegrasFreteLojasVO();
            $regrasFreteLojasVO->codloja = $codloja;

            $regrasFreteLoja = new RegrasFreteLojas();
            $regrasFreteLoja->limparRegrasTransportadora($regrasFreteLojasVO);

            for ($i = 0; $i < (getCounter($arrayExcel) + 1); $i++) {

                /**
                 * Inicia do indice 1 pois o ZERO é o cabeçalho
                 */
                if ($i > 1) {

                    $regrasFreteLojasVO = new RegrasFreteLojasVO();
                    //$regrasFreteLojasVO->codregrafreteloja = $arrayExcel[$i][1];
                    $regrasFreteLojasVO->codloja = $codloja;

                    $regrasFreteLoja = new RegrasFreteLojas();
                    $regrasFreteLojasVO->codregrafreteloja = $regrasFreteLoja->inserirDadosAMF($regrasFreteLojasVO)->proximocodigo;

                    $regrasFreteLojasVO->descricao = TrataCaracteres::EncodingUTF8($arrayExcel[$i][1]);
                    $regrasFreteLojasVO->cepinicial = $arrayExcel[$i][2];
                    $regrasFreteLojasVO->cepfinal = $arrayExcel[$i][3];
                    $regrasFreteLojasVO->prazo = $arrayExcel[$i][4];
                    $regrasFreteLojasVO->peso = $arrayExcel[$i][5];
                    $regrasFreteLojasVO->valor = $arrayExcel[$i][6];
                    $regrasFreteLojasVO->ignorarprazoadicional = "false";
                    $regrasFreteLojasVO->opcaounica = "false";
                    $regrasFreteLojasVO->entregasabado = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $arrayExcel[$i][7], "true", "false"));
                    $regrasFreteLojasVO->codtransportadora = $arrayExcel[$i][8];
                    $regrasFreteLojasVO->valorminimo = $arrayExcel[$i][9];
                    $regrasFreteLojasVO->ofertacondicionada = $arrayExcel[$i][10];
                    $regrasFreteLojasVO->mensagem = TrataCaracteres::EncodingUTF8($arrayExcel[$i][11]);

                    if (!empty($arrayExcel[$i][12])) {
                        $regrasFreteLojasVO->codestado = $this->row("estados", "sigla", $arrayExcel[$i][12])->get("codestado");
                    }

                    $regrasFreteLojasVO->inativar = ($this->getSearchedOptions("yes-1-s-S-t-true-sim", $arrayExcel[$i][13], "true", "false"));

                    if (empty($regrasFreteLojasVO->descricao)) {
                        throw new SequenceException($arrayExcel[0][1] . " não pode estar vazia(o) na linha {$i} coluna 2 ");
                    }

                    if (empty($regrasFreteLojasVO->codestado)) {
                        throw new SequenceException($arrayExcel[0][12] . " não pode estar vazia(o) na linha {$i} ");
                    }

                    $regrasFreteLoja->forceFieldsEmpty();
                    $regrasFreteLoja->alterarDadosAMF($regrasFreteLojasVO);
                    // $produtosVO->referencia = $arrayExcel[$i][0];
                    // $produtosVO->un = (int) $arrayExcel[$i][9];
                    // $produtosVO->custo = floatval($arrayExcel[$i][3]);
                    // $produtosVO->venda = floatval($arrayExcel[$i][5]);
                    // $produtosVO->reffabricante = $arrayExcel[$i][1];
                    // $produtosVO->tipo = 1;
                    // $produtosVO->controlaestq = $this->getSimNao($arrayExcel[$i][11]);

                    // $this->controlaAtualizacaoProdutos($produtos, $produtosVO);
                }
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

        }

        return array();
    }

}
