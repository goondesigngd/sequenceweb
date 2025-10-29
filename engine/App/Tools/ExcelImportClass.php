<?php
// Test CVS

class ExcelImportClass
{

    private $excelReader;
    private $arrayExcel;
    private $codtabela;

    public function __construct($fileExcel, $codtabela)
    {

        if ($fileExcel == '') {
            die('aquivo nao carregado');
            //exit();
        }

        if ($codtabela == '') {
            die("nao foi informado tabela");
        }

        $this->codtabela = $codtabela;
        $this->excelReader = new Spreadsheet_Excel_Reader();
        $this->excelReader->setOutputEncoding("CP1251");
        $this->excelReader->read($fileExcel);
        error_reporting(E_ALL ^ E_NOTICE);

        $this->loaderExcelFile();
    }

    private function loaderExcelFile()
    {

        $this->arrayExcel = array();

        for ($i = 1; $i <= $this->excelReader->sheets[0]['numRows']; $i++) {

            for ($j = 1; $j <= $this->excelReader->sheets[0]['numCols']; $j++) {

                $this->arrayExcel[$i][$j] = trim($this->excelReader->sheets[0]['cells'][$i][$j]);

            }
        }

        //        print_r($this -> excelReader -> sheets[0]);
        //      exit();
    }

    public function getRows()
    {
        return $this->arrayExcel;
    }

    public function cadastraCondicoes()
    {

        $condicoesFinanceira = new CondicoesFinanceira();

        $objCondicaoVO = new CondicoesFinanceirasVO();
        $objCondicaoVO->codfinanceira = $this->codtabela;

        $arraTemp = array();
        $arraTemp = $condicoesFinanceira->verificaTabelaUsadaOrcamento($objCondicaoVO);
        if ($arraTemp[0]->codfinanceira > 0) {
            $condicoesFinanceira->verificaTabelaUsadaOrcamento($objCondicaoVO);
            die("Esta tabela esta sendo usado em um ou mais propostas de projetos, escolha outra tabela ou crie uma tabela nova.");
        }

        $condicoesFinanceira->deletarTodasCondicoesTabela($objCondicaoVO);

        for ($i = 0; $i < getCounter($this->arrayExcel); $i++) {
            if ($i > 1) {
                $objCondicaoVO = new CondicoesFinanceirasVO();
                $objCondicaoVO->codfinanceira = $this->codtabela;
                $objCondicaoVO->parcela = $this->arrayExcel[$i][0];
                $objCondicaoVO->prazo = $this->arrayExcel[$i][1];
                $objCondicaoVO->coeficiente = $this->arrayExcel[$i][2];
                $objCondicaoVO->percentual = $this->arrayExcel[$i][3];
                $objCondicaoVO->retencao = $this->arrayExcel[$i][4];
                $objCondicaoVO->tipopercentual = 1;
                $objCondicaoVO->inativar = 'false';

                $objCondicaoVO->codcondicaofinanceira = $condicoesFinanceira->inserirDadosAMF()->proximocodigo;
                $condicoesFinanceira->alterarDadosAMF($objCondicaoVO);

            }
        }
    }

    // para importacao dos produtos;
    public function cadastraProdutos()
    {

        $produtos = new Produtos();
        $i = 2;
        for ($i = 0; $i < (getCounter($this->arrayExcel) + 1); $i++) {
            if ($i > 1) { // o index ZERO � o cabe�alho.

                $produtosVO = new ProdutosVO();
                $produtosVO->codfornecedor = (int) $this->codtabela;
                $produtosVO->descricao = utf8_encode($this->arrayExcel[$i][2]);
                //A
                $produtosVO->referencia = $this->arrayExcel[$i][0];
                $produtosVO->un = (int) $this->arrayExcel[$i][9];
                $produtosVO->custo = floatval($this->arrayExcel[$i][3]);
                $produtosVO->venda = floatval($this->arrayExcel[$i][5]);
                $produtosVO->reffabricante = $this->arrayExcel[$i][1];
                $produtosVO->tipo = 1;
                $produtosVO->controlaestq = $this->getSimNao($this->arrayExcel[$i][11]);
                $produtosVO->permitestqneg = $this->getSimNao($this->arrayExcel[$i][12]);
                $produtosVO->margem = floatval($this->arrayExcel[$i][4]);
                $produtosVO->ipi = floatval($this->arrayExcel[$i][6]);
                $produtosVO->codncm = $this->arrayExcel[$i][7];
                $produtosVO->cst = (int) $this->arrayExcel[$i][8];
                $produtosVO->estqminimo = floatval($this->arrayExcel[$i][10]);
                $produtosVO->ean = $this->arrayExcel[$i][13];
                $produtosVO->origem = (int) $this->arrayExcel[$i][14];
                $produtosVO->icms = floatval($this->arrayExcel[$i][15]);
                $produtosVO->regime = (int) $this->arrayExcel[$i][16];
                $produtosVO->inativar = 'false';

                if (empty($produtosVO->referencia)) {
                    die("Nao foi informado REFERENCIA  para o produto na linha " . $i . " da planilha.");
                }

                if (empty($produtosVO->descricao)) {
                    die("Nao foi informado NOME para o produto na linha " . $i . " da planilha.");
                }

                if (empty($produtosVO->codfornecedor)) {
                    die("Nao foi informado FORNECEDOR para o produto na linha " . $i . " da planilha.");
                }

                if (!in_array($produtosVO->un, array(1, 2))) {
                    die("Nao foi informado UNIDADE DE MEDIDA correta para o produto na linha " . $i . " da planilha.\r\rInforrme 1 ou 2.");
                }

                $this->controlaAtualizacaoProdutos($produtos, $produtosVO);
            }
        }
    }

    // para importacao dos produtos;
    public function importTabelasGenericas($tabela)
    {

        $tabelasGenericasVO = new TabelasGenericasVO();
        $tabelasGenericasVO->nome = $tabela;

        $tabelasGenericas = new TabelasGenericas();
        $tabelasGenericas->listarDadosAMF($tabelasGenericasVO);

        if (getCounter($tabelasGenericas->result) > 0) {
            // se existe a tabela

            $camposTabelasGenericasVO = new CamposTabelasGenericasVO();
            $camposTabelasGenericasVO->codtabelagenerica = $tabelasGenericas->result[0]->codtabelagenerica;

            $camposTabelasGenericas = new CamposTabelasGenericas();
            $camposTabelasGenericas->listarDadosAMF($camposTabelasGenericasVO);

            //print_r($camposTabelasGenericas -> result);
            //print_r($this -> arrayExcel);
            //exit ;

            // VALIDA ORDEM E EXISTENCIAS DAS COLUNAS
            for ($i = 0; $i < getCounter($camposTabelasGenericas->result); $i++) {
                if (strtolower(trim($this->arrayExcel[1][$i + 1])) != strtolower(trim($camposTabelasGenericas->result[$i]->nome))) {
                    die("existe campos errados de " . $this->arrayExcel[1][$i + 1] . " para:" . $camposTabelasGenericas->result[$i]->nome);
                }
            }

            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            // TRUNCA TABELA LIMPANDO TODOS OS REGISTROS
            $obQuery->executeSql("TRUNCATE TABLE " . $obQuery->getSchema(COMP_TAB_GEN . $tabelasGenericasVO->nome));

            $obQuery = new QueryManager();
            $obQuery->setTable($obQuery->getSchema(COMP_TAB_GEN . $tabelasGenericasVO->nome));

            // loop dos registros
            for ($iLin = 1; $iLin < getCounter($this->arrayExcel); $iLin++) {

                //echo $iLin;

                // print_r($this -> arrayExcel[$iLin + 1]);

                // Loop das colunas

                for ($iCol = 0; $iCol < getCounter($this->arrayExcel[$iLin + 1]); $iCol++) {
                    //echo strlen(ltrim($this -> arrayExcel[$iLin + 1][$iCol + 1]));

                    $obQuery->setFieldAndValue($camposTabelasGenericas->result[$iCol]->nome, \ForceUTF8\Encoding::toUTF8(trim(strip_tags($this->arrayExcel[$iLin + 1][$iCol + 1]))));
                }
                $obQuery->executeSql($obQuery->getPreparedInsertStatement());
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

        }

    }

    private function controlaAtualizacaoProdutos(Produtos $objProdutos, ProdutosVO $objProdutosVO)
    {

        $arrProdCadastrados = array();
        $arrProdCadastrados = $objProdutos->pesquisaParaImportacaoXml($objProdutosVO);

        if (empty($arrProdCadastrados[0]->codproduto)) {
            $objProdutosVO->codproduto = $objProdutos->inserirDadosAMF($objProdutosVO)->proximocodigo;
        } else {
            $objProdutosVO->codproduto = $arrProdCadastrados[0]->codproduto;
        }

        $objProdutos->alteraProdutosPorImportacao($objProdutosVO);
    }

    private function getSimNao($value)
    {
        if ("SIM" == strtoupper($value)) {
            return 'true';
        }
        return 'false';
    }

}
