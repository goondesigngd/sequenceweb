<?php

class ReportsController extends Controller
{

    public function customer($request, $response)
    {
        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $cadastrosVO = new CadastrosVO();
        $cadastrosVO->codcadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcadastro");
        $cadastrosVO->tipopessoa = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipopessoa");
        $cadastrosVO->tipocadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipocadastro");
        $cadastrosVO->estadocivil = $this->getObjectElementByProperty($this->json_parsed->filter_params, "estadocivil");
        $cadastrosVO->codrelacao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codrelacao");
        $cadastrosVO->sexo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "sexo");
        $cadastrosVO->codgrupo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo");
        $cadastrosVO->codcargo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcargo");
        $cadastrosVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $cadastrosVO->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";

        $modelCadastros = new Cadastros();
        $modelCadastros->listToReport($cadastrosVO);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("codcadastro", "Código", Coluna::$NUMERICO),
                new Coluna("nome", "Nome"),
                new Coluna("datacadastro", "Data Cadastro", Coluna::$DATA),
                new Coluna("telefone", "Telefone"),
                new Coluna("celular", "Celular"),
                new Coluna("email", "E-Mail"),
                new Coluna("profissao", "Profissão"),
                new Coluna("datanascimento", "Data Nascimento", Coluna::$DATA),
                new Coluna("usuario", "Usuário"),

            )
        );

        foreach ($modelCadastros->result as $i => $item) {

            $formasContatosVO = new FormasContatosVO();
            $formasContatosVO->codcadastro = $item->codcadastro;

            $formasContatos = new FormasContatos();
            $formasContatos->listToServices($formasContatosVO);

            $item->email = "";
            $item->telefone = "";
            $item->celular = "";

            foreach ($formasContatos->result as $key => $value) {

                if (!empty($value->email)) {
                    $item->email .= $value->email . ", ";
                }

                if (!empty($value->telefone)) {
                    $item->telefone .= $value->telefone . ", ";
                }

                if (!empty($value->celular)) {
                    $item->celular .= $value->celular . ", ";
                }
            }

            array_push($dados, array(
                new Celula("codcadastro", $item->codcadastro),
                new Celula("nome", $item->nome),
                new Celula("datacadastro", $item->datacadastro),
                new Celula("telefone", $item->telefone),
                new Celula("celular", $item->celular),
                new Celula("email", $item->email),
                new Celula("profissao", $item->profissao),
                new Celula("datanascimento", $item->datanascimento),
                new Celula("usuario", $item->usuario),
            ));
        }

        $totais = array();

        $gerador = new GeradorDeRelatorio("Relatório de Clientes", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Clientes", "relatório, clientes", $cadastrosVO->orientacao, $cadastrosVO->codloja);
        return $this->printReport($response, $gerador->gerar());

    }

    public function billsPay($request, $response)
    {
        $this->initApiValidations($request, $response);

        $contasPagarVO = new ContasPagarFilterVO();
        $contasPagarVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $contasPagarVO->emissaoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "emissaoInicial");
        $contasPagarVO->emissaofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "emissaoFinal");
        $contasPagarVO->vencimentoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "vencimentoinicial");
        $contasPagarVO->vencimentofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "vencimentofinal");
        $contasPagarVO->pagamentoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "pagamentoinicial");
        $contasPagarVO->pagamentofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "pagamentofinal");
        $contasPagarVO->codfornecedor = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfornecedor");
        $contasPagarVO->documento = $this->getObjectElementByProperty($this->json_parsed->filter_params, "documento");
        $contasPagarVO->posicao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "posicao");
        $contasPagarVO->parcelainicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "parcelainicial");
        $contasPagarVO->parcelafinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "parcelafinal");
        $contasPagarVO->codplanoconta = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codplanoconta");
        $contasPagarVO->codcontapagar = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcontapagar");
        $contasPagarVO->parcela = $this->getObjectElementByProperty($this->json_parsed->filter_params, "parcela");
        $contasPagarVO->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";

        $modelContasPagar = new ContasPagar();
        $modelContasPagar->listToReport($contasPagarVO);

        //dd($contasPagarVO);

        $dados = array();
        $totalValorConta = 0;
        $totalValorPago = 0;
        $totalValorSaldo = 0;

        $colunas = new ListaDeColunas(
            array(
                new Coluna("razao", "Razão"),
                new Coluna("documento", "Documento", Coluna::$NUMERICO),
                new Coluna("parcela", "Parcela", Coluna::$NUMERICO),
                new Coluna("emissao", "Emissão", Coluna::$DATA),
                new Coluna("vencimento", "Vencimento", Coluna::$DATA),
                new Coluna("pagamento", "Pagamento", Coluna::$DATA),
                new Coluna("valorconta", "Valor", Coluna::$MONETARIO),
                new Coluna("valorpago", "Pago", Coluna::$MONETARIO),
                new Coluna("valorsaldo", "Saldo", Coluna::$MONETARIO),
            )
        );

        foreach ($modelContasPagar->result as $i => $item) {
            $totalValorConta += $item->valorconta;
            $totalValorPago += $item->valorpago;
            $totalValorSaldo += $item->valorsaldo;

            array_push($dados, array(
                new Celula("razao", $item->razao),
                new Celula("documento", $item->documento),
                new Celula("parcela", $item->parcela),
                new Celula("emissao", $item->emissao),
                new Celula("vencimento", $item->vencimento),
                new Celula("pagamento", $item->pagamento),
                new Celula("valorconta", $item->valorconta),
                new Celula("valorpago", $item->valorpago),
                new Celula("valorsaldo", $item->valorsaldo),
            ));
        }

        $totais = array(
            new Celula("valorconta", $totalValorConta),
            new Celula("valorpago", $totalValorPago),
            new Celula("valorsaldo", $totalValorSaldo),
        );

        $gerador = new GeradorDeRelatorio("Relatório de Contas a Pagar", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Contas a Pagar", "relatório, contas a pagar, contas, pagar", $contasPagarVO->orientacao, $contasPagarVO->codloja);

        return $this->printReport($response, $gerador->gerar());
    }

    public function billsReceive($request, $response)
    {
        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $contasReceberVO = new ContasReceberFilterVO();
        $contasReceberVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $contasReceberVO->emissaoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "emissaoinicial");
        $contasReceberVO->emissaofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "emissaofinal");
        $contasReceberVO->vencimentoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "vencimentoinicial");
        $contasReceberVO->vencimentofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "vencimentofinal");
        $contasReceberVO->pagamentoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "pagamentoinicial");
        $contasReceberVO->pagamentofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "pagamentofinal");
        $contasReceberVO->codcliente = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcliente");
        $contasReceberVO->documento = $this->getObjectElementByProperty($this->json_parsed->filter_params, "documento");
        $contasReceberVO->posicao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "posicao");
        $contasReceberVO->parcelainicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "parcelainicial");
        $contasReceberVO->parcelafinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "parcelafinal");
        $contasReceberVO->codplanoconta = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codplanoconta");
        $contasReceberVO->codcontapagar = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcontapagar");
        $contasReceberVO->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";

        $modelContasReceber = new ContasReceber();
        $modelContasReceber->listToReport($contasReceberVO);

        $dados = array();
        $totalValorConta = 0;
        $totalValorPago = 0;
        $totalValorSaldo = 0;

        $colunas = new ListaDeColunas(
            array(
                new Coluna("nome", "Nome"),
                new Coluna("documento", "Documento", Coluna::$NUMERICO),
                new Coluna("parcela", "Parcela", Coluna::$NUMERICO),
                new Coluna("emissao", "Emissão", Coluna::$DATA),
                new Coluna("vencimento", "Vencimento", Coluna::$DATA),
                new Coluna("pagamento", "Pagamento", Coluna::$DATA),
                new Coluna("valorconta", "Valor", Coluna::$MONETARIO),
                new Coluna("valorpago", "Pago", Coluna::$MONETARIO),
                new Coluna("valorsaldo", "Saldo", Coluna::$MONETARIO),
            )
        );

        foreach ($modelContasReceber->result as $i => $item) {
            $totalValorConta += $item->valorconta;
            $totalValorPago += $item->valorpago;
            $totalValorSaldo += $item->valorsaldo;

            array_push($dados, array(
                new Celula("nome", $item->nome."<br>".$item->emailnfe),
                new Celula("documento", $item->documento),
                new Celula("parcela", $item->parcela),
                new Celula("emissao", $item->emissao),
                new Celula("vencimento", $item->vencimento),
                new Celula("pagamento", $item->pagamento),
                new Celula("valorconta", $item->valorconta),
                new Celula("valorpago", $item->valorpago),
                new Celula("valorsaldo", $item->valorsaldo),
            ));
        }

        $totais = array(
            new Celula("valorconta", $totalValorConta),
            new Celula("valorpago", $totalValorPago),
            new Celula("valorsaldo", $totalValorSaldo),
        );

        $gerador = new GeradorDeRelatorio("Relatório de Contas à Receber", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Contas à Receber", "relatório, relatório, contas a receber, contas, receber", $contasReceberVO->orientacao, $contasReceberVO->codloja);

        return $this->printReport($response, $gerador->gerar());
    }

    public function cashFlow($request, $response)
    {
        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $caixasVO = new ReportsVO();
        $caixasVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $caixasVO->tipoconta = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipoconta");
        $caixasVO->emissaoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "emissaoInicial");
        $caixasVO->emissaofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "emissaoFinal");
        $caixasVO->vencimentoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "vencimentoInicial");
        $caixasVO->vencimentofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "vencimentoFinal");
        $caixasVO->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";

        $modelCaixas = new Reports();
        $modelCaixas->listFluxoCaixaToReport($caixasVO);

        $dados = array();
        $totalEntradas = 0;
        $totalSaidas = 0;

        $caixas = new Reports();
        $caixas->saldoAnterior($caixasVO);
        $saldo = $saldoBase = $caixas->get("saldo");

        $colunas = new ListaDeColunas(
            array(
                new Coluna("codcontareceber", "Código", Coluna::$NUMERICO),
                new Coluna("pessoa", "Descrição"),
                new Coluna("planocontas", "Plano Conta"),
                new Coluna("vencimento", "Vencimento", Coluna::$DATA),
                new Coluna("documento", "Documento"),
                new Coluna("entradas", "Crédito", Coluna::$MONETARIO),
                new Coluna("saidas", "Débito", Coluna::$MONETARIO),
                new Coluna("saldo", "Saldo", Coluna::$MONETARIO),
            )
        );

        foreach ($modelCaixas->result as $i => $item) {
            $totalEntradas += $item->entradas;
            $totalSaidas += $item->saidas;

            $saldo += $item->entradas;
            $saldo += $item->saidas;

            array_push($dados, array(
                new Celula("codcontareceber", $item->codcontareceber),
                new Celula("pessoa", $item->pessoa),
                new Celula("planocontas", $item->planocontas),
                new Celula("vencimento", $item->vencimento),
                new Celula("documento", $item->documento),
                new Celula("entradas", $item->entradas),
                new Celula("saidas", $item->saidas),
                new Celula("saldo", $saldo),
            ));
        }

        $totais = array(
            new Celula("entradas", $totalEntradas),
            new Celula("saidas", $totalSaidas),
            new Celula("saldo", $saldo),
        );

        $gerador = new GeradorDeRelatorio("Relatório de Fluxo de Caixa", $dados, $colunas, $totais, "Todo", "Todos", "Período de {$this->formataDatas($caixasVO->vencimentoinicial)} até {$this->formataDatas($caixasVO->vencimentofinal)}  <br> Saldo anterior: {$this->getCurrencyPrefix()} {$this->getCurrencyFormat($saldoBase)} ", "relatório, fluxo de caixa, fluxo, caixa", $caixasVO->orientacao, $caixasVO->codloja);

        return $this->printReport($response, $gerador->gerar());
    }

    public function horizontalCashFlow($request, $response)
    {
        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $caixasVO = new ReportsVO();
        $caixasVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $caixasVO->mesinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "mesinicial");
        $caixasVO->anoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "anoinicial");
        $caixasVO->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";

        $modelCaixas = new Reports();
        $modelCaixas->listToReportHorizontal($caixasVO);

        $dados = array();
        $totalMes1 = 0;
        $totalMes2 = 0;
        $totalMes3 = 0;
        $totalMes4 = 0;
        $totalMes5 = 0;
        $totalMes6 = 0;
        $totalMes7 = 0;
        $totalMes8 = 0;
        $totalMes9 = 0;
        $totalMes10 = 0;
        $totalMes11 = 0;
        $totalMes12 = 0;
        $totalAcumulado = 0;

        $colunas = new ListaDeColunas(
            array(
                new Coluna("descricaoconta", "Descrição"),
                new Coluna("mes1", "1", Coluna::$MONETARIO),
                new Coluna("mes2", "2", Coluna::$MONETARIO),
                new Coluna("mes3", "3", Coluna::$MONETARIO),
                new Coluna("mes4", "4", Coluna::$MONETARIO),
                new Coluna("mes5", "5", Coluna::$MONETARIO),
                new Coluna("mes6", "6", Coluna::$MONETARIO),
                new Coluna("mes7", "7", Coluna::$MONETARIO),
                new Coluna("mes8", "8", Coluna::$MONETARIO),
                new Coluna("mes9", "9", Coluna::$MONETARIO),
                new Coluna("mes10", "10", Coluna::$MONETARIO),
                new Coluna("mes11", "11", Coluna::$MONETARIO),
                new Coluna("mes12", "12", Coluna::$MONETARIO),
                new Coluna("acumulado", "Acumulado", Coluna::$MONETARIO),
            )
        );

        foreach ($modelCaixas->result as $i => $item) {
            $totalMes1 += $item->mes1;
            $totalMes2 += $item->mes2;
            $totalMes3 += $item->mes3;
            $totalMes4 += $item->mes4;
            $totalMes5 += $item->mes5;
            $totalMes6 += $item->mes6;
            $totalMes7 += $item->mes7;
            $totalMes8 += $item->mes8;
            $totalMes9 += $item->mes9;
            $totalMes10 += $item->mes10;
            $totalMes11 += $item->mes11;
            $totalMes12 += $item->mes12;
            $totalAcumulado += $item->acumulado;

            array_push($dados, array(
                new Celula("descricaoconta", $item->descricaoconta),
                new Celula("mes1", $item->mes1),
                new Celula("mes2", $item->mes2),
                new Celula("mes3", $item->mes3),
                new Celula("mes4", $item->mes4),
                new Celula("mes5", $item->mes5),
                new Celula("mes6", $item->mes6),
                new Celula("mes7", $item->mes7),
                new Celula("mes8", $item->mes8),
                new Celula("mes9", $item->mes9),
                new Celula("mes10", $item->mes10),
                new Celula("mes11", $item->mes11),
                new Celula("mes12", $item->mes12),
                new Celula("acumulado", $item->acumulado),
            ));
        }

        $totais = array(
            new Celula("mes1", $totalMes1),
            new Celula("mes2", $totalMes2),
            new Celula("mes3", $totalMes3),
            new Celula("mes4", $totalMes4),
            new Celula("mes5", $totalMes5),
            new Celula("mes6", $totalMes6),
            new Celula("mes7", $totalMes7),
            new Celula("mes8", $totalMes8),
            new Celula("mes9", $totalMes9),
            new Celula("mes10", $totalMes10),
            new Celula("mes11", $totalMes11),
            new Celula("mes12", $totalMes12),
            new Celula("acumulado", $totalAcumulado),
        );

        $gerador = new GeradorDeRelatorio("Relatório de Fluxo de Caixa Horizontal", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Fluxo de Caixa Horizontal", "relatório, fluxo de caixa, fluxo de caixa horizontal, fluxo, caixa, horizontal", $caixasVO->orientacao, $caixasVO->codloja);
        return $this->printReport($response, $gerador->gerar());
    }

    public function horizontalCashFlowSupplier($request, $response)
    {
        $this->initApiValidations($request, $response);

        $caixasVO = new ReportsVO();
        $caixasVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $caixasVO->mesinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "mesinicial");
        $caixasVO->anoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "anoinicial");
        $caixasVO->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";

        // month label, controll

        $modelCaixas = new Reports();
        $modelCaixas->listToReportHorizontalFornec($caixasVO);

        //print_r($modelCaixas);
        //exit;

        $dados = array();
        $totalSaldo = 0;
        $totalMes1 = 0;
        $totalMes2 = 0;
        $totalMes3 = 0;
        $totalMes4 = 0;
        $totalMes5 = 0;
        $totalMes6 = 0;
        $totalMes7 = 0;
        $totalMes8 = 0;
        $totalMes9 = 0;
        $totalMes10 = 0;
        $totalMes11 = 0;
        $totalMes12 = 0;
        $totalAcumulado = 0;

        $coll_labels = array(
            new Coluna("descricaoforncli", "Descrição"),
            new Coluna("saldoanterior", "Saldo", Coluna::$MONETARIO),
        );

        for ($i = 0; $i < 12; $i++) {
            # code...
            array_push($coll_labels, new Coluna("mes" . ($i + 1), $this->getMonth($caixasVO->mesinicial - 1), Coluna::$MONETARIO));

            $caixasVO->mesinicial++;

            if ($caixasVO->mesinicial > 12) {
                $caixasVO->mesinicial = 1;
            }
        }

        array_push($coll_labels, new Coluna("acumulado", "Acumulado", Coluna::$MONETARIO));

        $colunas = new ListaDeColunas($coll_labels);

        foreach ($modelCaixas->result as $i => $item) {

            if ($item->descricaoforncli != "SALDOS") {

                $totalSaldo += $item->saldoanterior;
                $totalMes1 += $item->mes1;
                $totalMes2 += $item->mes2;
                $totalMes3 += $item->mes3;
                $totalMes4 += $item->mes4;
                $totalMes5 += $item->mes5;
                $totalMes6 += $item->mes6;
                $totalMes7 += $item->mes7;
                $totalMes8 += $item->mes8;
                $totalMes9 += $item->mes9;
                $totalMes10 += $item->mes10;
                $totalMes11 += $item->mes11;
                $totalMes12 += $item->mes12;
                $totalAcumulado += $item->acumulado;

                array_push($dados, array(
                    new Celula("descricaoforncli", $item->descricaoforncli),
                    new Celula("saldoanterior", $item->saldoanterior),
                    new Celula("mes1", $item->mes1),
                    new Celula("mes2", $item->mes2),
                    new Celula("mes3", $item->mes3),
                    new Celula("mes4", $item->mes4),
                    new Celula("mes5", $item->mes5),
                    new Celula("mes6", $item->mes6),
                    new Celula("mes7", $item->mes7),
                    new Celula("mes8", $item->mes8),
                    new Celula("mes9", $item->mes9),
                    new Celula("mes10", $item->mes10),
                    new Celula("mes11", $item->mes11),
                    new Celula("mes12", $item->mes12),
                    new Celula("acumulado", $item->acumulado),
                ));

            } else {

                $totais = array(
                    //new Celula("descricaoforncli", $item->descricaoforncli),
                    new Celula("saldoanterior", $item->saldoanterior),
                    new Celula("mes1", $item->mes1),
                    new Celula("mes2", $item->mes2),
                    new Celula("mes3", $item->mes3),
                    new Celula("mes4", $item->mes4),
                    new Celula("mes5", $item->mes5),
                    new Celula("mes6", $item->mes6),
                    new Celula("mes7", $item->mes7),
                    new Celula("mes8", $item->mes8),
                    new Celula("mes9", $item->mes9),
                    new Celula("mes10", $item->mes10),
                    new Celula("mes11", $item->mes11),
                    new Celula("mes12", $item->mes12),
                    new Celula("acumulado", $item->acumulado),
                );

            }

        }

        $gerador = new GeradorDeRelatorio("Relatório de Fluxo de Caixa Horizontal com Fornecedor", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Fluxo de Caixa Horizontal com Fornecedor", "relatório, fluxo de caixa, fluxo de caixa horizontal, fluxo de caixa horizontal fornecedor, fluxo, caixa, horizontal, fornecedor", $caixasVO->orientacao, $caixasVO->codloja);
        //
        return $this->printReport($response, $gerador->gerar());
    }

    public function dre($request, $response)
    {

        $this->initApiValidations($request, $response);

        $caixasVO = new ReportsVO();
        $caixasVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $caixasVO->emissaoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "emissaoInicial");
        $caixasVO->emissaofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "emissaoFinal");
        $caixasVO->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";

        $modelCaixas = new Reports();
        $modelCaixas->listDreToReport($caixasVO);

        $dados = array();
        $total = 0;

        $colunas = new ListaDeColunas(
            array(
                new Coluna("codigocontabil", "Código"),
                new Coluna("conta", "Conta"),
                new Coluna("valorconta", "Valor", Coluna::$MONETARIO),
            )
        );

        foreach ($modelCaixas->result as $i => $item) {
            $total += $item->valorconta;

            array_push($dados, array(
                new Celula("codigocontabil", $item->codigocontabil),
                new Celula("conta", $item->conta),
                new Celula("valorconta", $item->valorconta),
            ));
        }

        $totais = array(
            new Celula("valorconta", $total),
        );

        $gerador = new GeradorDeRelatorio("Relatório de DRE", $dados, $colunas, $totais, "Todo", "Todos", "Período de {$this->formataDatas($caixasVO->emissaoinicial)} até {$this->formataDatas($caixasVO->emissaofinal)}", "relatório, dre", $caixasVO->orientacao, $caixasVO->codloja);

        return $this->printReport($response, $gerador->gerar());
    }

    public function dreHorizontal($request, $response)
    {

        $this->initApiValidations($request, $response);

        $caixasVO = new ReportsVO();
        $caixasVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $caixasVO->mesinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "mesinicial");
        $caixasVO->anoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "anoinicial");
        $caixasVO->posicaoconta = $this->getObjectElementByProperty($this->json_parsed->filter_params, "posicaoconta");
        $caixasVO->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";

        $lojasVO = new LojasVO();
        $lojasVO->codloja = $caixasVO->codloja;

        $modelLoja = new Lojas();
        $modelLoja->listToReport($lojasVO);

        $arr_mes = [];

        for ($i = 0; $i < 12; $i++) {
            # code...

            $modelCaixas = new Reports();
            $modelCaixas->listDreHorizontalToReport($caixasVO);

            if (getCounter($modelCaixas->result) == 0) {
                $modelCaixas->result = array(new stdclass());
            }

            $modelCaixas->result[0]->mes = $this->getMonth($caixasVO->mesinicial - 1);
            $modelCaixas->result[0]->ano = $caixasVO->anoinicial;

            $arr_mes[$i] = $modelCaixas->result;

            $caixasVO->mesinicial++;

            if ($caixasVO->mesinicial > 12) {
                $caixasVO->mesinicial = 1;
                $caixasVO->anoinicial++;
            }
        }

        $arr_dados = array(
            "logo" => get_logo($caixasVO->codloja),
            "ob_meses" => $arr_mes,
            "ob_result" => $modelLoja->result[0],
        );

        return view("reports.dre-horizontal", $arr_dados);

    }

    public function customerIndications($request, $response)
    {
        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $cadastrosVO = new CadastrosVO();
        $cadastrosVO->codcadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcadastro");
        $cadastrosVO->tipopessoa = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipopessoa");
        $cadastrosVO->tipocadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipocadastro");
        $cadastrosVO->estadocivil = $this->getObjectElementByProperty($this->json_parsed->filter_params, "estadocivil");
        $cadastrosVO->codrelacao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codrelacao");
        $cadastrosVO->sexo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "sexo");
        $cadastrosVO->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";

        $modelCadastros = new Cadastros();
        $modelCadastros->listToReportIndicacoes($cadastrosVO);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("descricao", "Descrição"),
                new Coluna("clientes", "Clientes"),
            )
        );

        foreach ($modelCadastros->result as $i => $item) {
            array_push($dados, array(
                new Celula("descricao", $item->descricao),
                new Celula("clientes", $item->clientes),
            ));
        }

        $gerador = new GeradorDeRelatorio("Relatório de Clientes por Indicação", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Clientes por Indicação", "relatório, clientes, indicação, clientes por indicação", $cadastrosVO->orientacao);

        return $this->printReport($response, $gerador->gerar());
    }

    public function customerBirthday($request, $response)
    {
        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $cadastrosVO = new CadastrosVO();
        $cadastrosVO->codcadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcadastro");
        $cadastrosVO->tipopessoa = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipopessoa");
        $cadastrosVO->tipocadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipocadastro");
        $cadastrosVO->estadocivil = $this->getObjectElementByProperty($this->json_parsed->filter_params, "estadocivil");
        $cadastrosVO->codrelacao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codrelacao");
        $cadastrosVO->sexo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "sexo");
        $cadastrosVO->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";

        $modelCadastros = new Cadastros();
        $modelCadastros->listToReportAniversariantes($cadastrosVO);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("codcadastro", "Código", Coluna::$NUMERICO),
                new Coluna("nome", "Nome"),
                new Coluna("datacadastro", "Data Cadastro", Coluna::$DATA),
                new Coluna("telefone", "Telefone"),
                new Coluna("celular", "Celular"),
                new Coluna("email", "E-Mail"),
            )
        );

        foreach ($modelCadastros->result as $i => $item) {
            array_push($dados, array(
                new Celula("codcadastro", $item->codcadastro),
                new Celula("nome", $item->nome),
                new Celula("datacadastro", $item->datacadastro),
                new Celula("telefone", $item->telefone),
                new Celula("celular", $item->celular),
                new Celula("email", $item->email),
            ));
        }

        $gerador = new GeradorDeRelatorio("Relatório de Aniversariantes", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Aniversariantes", "relatório, aniversariantes", $cadastrosVO->orientacao);

        return $this->printReport($response, $gerador->gerar());
    }

    public function customerOccupations($request, $response)
    {
        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $cadastrosVO = new CadastrosVO();
        $cadastrosVO->codcadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcadastro");
        $cadastrosVO->tipopessoa = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipopessoa");
        $cadastrosVO->tipocadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipocadastro");
        $cadastrosVO->estadocivil = $this->getObjectElementByProperty($this->json_parsed->filter_params, "estadocivil");
        $cadastrosVO->codrelacao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codrelacao");
        $cadastrosVO->sexo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "sexo");
        $cadastrosVO->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";

        $modelCadastros = new Cadastros();
        $modelCadastros->listToReportProfissoes($cadastrosVO);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("descricao", "Descrição"),
                new Coluna("clientes", "Clientes"),
            )
        );

        foreach ($modelCadastros->result as $i => $item) {
            array_push($dados, array(
                new Celula("descricao", $item->descricao),
                new Celula("clientes", $item->clientes),
            ));
        }

        $gerador = new GeradorDeRelatorio("Relatório de Clientes por Profissão", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Clientes por Profissão", "relatório, clientes, profissão, clientes por profissão", $cadastrosVO->orientacao);

        return $this->printReport($response, $gerador->gerar());
    }

    public function projects($request, $response)
    {
        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $projetosVO = new ProjetosVO();
        $projetosVO->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";
        $modelProjetos = new Projetos();
        $modelProjetos->listToReport($projetosVO);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("codprojeto", "Cód. Projeto", Coluna::$NUMERICO),
                new Coluna("nome", "Nome"),
                new Coluna("datainclusao", "Data Inclusão", Coluna::$DATA),
            )
        );

        foreach ($modelProjetos->result as $i => $item) {
            array_push($dados, array(
                new Celula("codprojeto", $item->codprojeto),
                new Celula("nome", $item->nome),
                new Celula("datainclusao", $item->v),
            ));
        }

        $gerador = new GeradorDeRelatorio("Relatório de Projetos", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Projetos", "relatório, projetos", $projetosVO->orientacao);

        return $this->printReport($response, $gerador->gerar());
    }

    public function schedule($request, $response)
    {
        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $agendasVO = new AgendasFilterVO();
        $agendasVO->codcolaborador = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcolaborador");
        $agendasVO->tipoagenda = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipoagenda");
        $agendasVO->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";

        $modelAgendas = new Agendas();
        $modelAgendas->listToReport($agendasVO);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("codagenda", "Cód. Agenda", Coluna::$NUMERICO),
                new Coluna("codcolaborador", "Cód. Colaborador", Coluna::$NUMERICO),
                new Coluna("colaboradores", "Colaboradores"),
                new Coluna("cliente", "Cliente"),
                new Coluna("datacadastro", "Data Cadastro", Coluna::$DATA),
                new Coluna("dataagenda", "Data Agenda", Coluna::$DATA),
                new Coluna("descricao", "Descrição"),
            )
        );

        foreach ($modelAgendas->result as $i => $item) {
            array_push($dados, array(
                new Celula("codagenda", $item->codagenda),
                new Celula("codcolaborador", $item->codcolaborador),
                new Celula("colaboradores", $item->colaboradores),
                new Celula("cliente", $item->cliente),
                new Celula("datacadastro", $item->datacadastro),
                new Celula("dataagenda", $item->dataagenda),
                new Celula("descricao", $item->descricao),
            ));
        }

        $gerador = new GeradorDeRelatorio("Relatório de Agendamentos de Projetos", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Agendamentos de Projetos", "relatório, agendamentos, projetos, agendamentos de projetos", $agendasVO->orientacao);

        return $this->printReport($response, $gerador->gerar());
    }

    /**
     * Relatório de comissões geradas para as ordens de serviços
     */
    public function commissionsGeneratedServiceOrders($request, $response)
    {

        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $paramVO = new ComissoesGeradasOrdemServicosVO();
        $paramVO->codordemservico = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codordemservico");
        $paramVO->codcolaborador = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcolaborador");
        $paramVO->codproduto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codproduto");
        $paramVO->emissaoInicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "emissaoInicial");
        $paramVO->emissaoFinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "emissaoFinal");
        $paramVO->posicao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "posicao");
        $paramVO->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";

        $model = new ComissoesGeradasOrdemServicos();
        $model->listToReport($paramVO);

        $dados = array();
        $total = 0;

        $colunas = new ListaDeColunas(
            array(
                new Coluna("datageracao", "Geração", Coluna::$DATA),
                new Coluna("codordemservico", "O.S"),
                new Coluna("descricao", "Prod. / Serv."),
                new Coluna("colaborador", "Profissional"),
                new Coluna("posicao", "Posição"),
                new Coluna("valorcomissao", "Comissão", Coluna::$MONETARIO),
            )
        );

        foreach ($model->result as $i => $item) {

            $total += $item->valorcomissao;

            array_push($dados, array(
                new Celula("datageracao", $item->datageracao),
                new Celula("codordemservico", $item->codordemservico),
                new Celula("descricao", $item->descricao),
                new Celula("colaborador", $item->colaborador),
                new Celula("posicao", $model->posicao($item->posicao)),
                new Celula("valorcomissao", $item->valorcomissao),

            ));
        }

        $totais = array(
            new Celula("valorcomissao", $total),
        );

        $gerador = new GeradorDeRelatorio("Relatório de Comissões Geradas.", $dados, $colunas, $totais, "Todo", "Todos", "Comissões dos serviços que já foram calculadas.", "relatório, comissões", $paramVO->orientacao);
        return $this->printReport($response, $gerador->gerar());

    }

    /**
     * Impressão de etiqueta de expedição.
     */
    public function printShippingLabel($request, $response)
    {
        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $paramVO = new PedidoVendasVO();
        $paramVO->codpedidovenda = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpedidovenda");
        $paramVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");

        $model = new PedidoVendas();
        $model->listarDadosExpedicao($paramVO);

        //dd($model->result);
        $arr_dados = array(
            "logo" => get_logo($model->get("codloja")),
            "ob_result" => $model->result[0],
            // "nome_cliente" => $model->result[0]->nome_cliente,
            // "endereco_cliente" => $model->result[0]->endereco_cliente,
            // "numero_cliente" => $model->result[0]->numero_cliente,
            // "complemento_cliente" => $model->result[0]->complemento_cliente,
            // "cep_cliente" => $model->result[0]->cep_cliente,
            // "bairro_cliente" => !empty($model->result[0]->bairro_cliente) ? $model->result[0]->bairro_cliente : $model->result[0]->adicional2,
            // "cidade_cliente" => !empty($model->result[0]->cidade_cliente) ? $model->result[0]->cidade_cliente : $model->result[0]->adicional1,
            // "siglauf_cliente" => $model->result[0]->siglauf_cliente,
        );

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);

        $pdf = new GeradorDePdf("etiqueta expedicao");
        $pdf->escreverPagina(view("reports.view-shipping", $arr_dados), null, null, $conf);
        $pdf->renderizar();

        return $this->printReport($response, $pdf->renderizar());

    }

    /**
     * Relatório Livro Caixa
     */
    public function cashBook($request, $response)
    {

        ini_set('display_errors', 1);
        error_reporting(E_ALL);

        set_time_limit(0);

        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $lancamentosVO = new LancamentosVO();
        $lancamentosVO->codlancamento = $this->getObjectElementByProperty($this->json_parsed->filter_params, "id");
        $lancamentosVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $lancamentosVO->codplanocontadebito = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codplanocontadebito");
        $lancamentosVO->codplanocontacredito = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codplanocontacredito");
        $lancamentosVO->datalancamentoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datalancamentoinicial");
        $lancamentosVO->datalancamentofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datalancamentofinal");
        $lancamentosVO->historico = $this->getObjectElementByProperty($this->json_parsed->filter_params, "historico");
        $lancamentosVO->codmodulo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codmodulo");
        $lancamentosVO->modulo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "modulo");
        $lancamentosVO->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";

        $modelLancamentos = new Lancamentos();
        $modelLancamentos->listToReport($lancamentosVO);

        //dd($modelLancamentos->result);

        $dados = array();
        $total = 0;

        $colunas = new ListaDeColunas(
            array(
                new Coluna("codlancamento", "Código", Coluna::$NUMERICO),
                new Coluna("datalancamento", "Data", Coluna::$DATA),
                new Coluna("historico", "Histórico"),
                new Coluna("desccontadebito", "Conta Débito"),
                new Coluna("desccontacredito", "Conta Crédito"),
                new Coluna("valorsinal", "Valor", Coluna::$MONETARIO),
            )
        );

        // dd($modelLancamentos->result);

        foreach ($modelLancamentos->result as $i => $item) {

            $total += $item->valorsinal;

            array_push($dados, array(
                new Celula("codlancamento", $item->codlancamento),
                new Celula("datalancamento", $item->datalancamento),
                new Celula("historico", $item->historico),
                new Celula("desccontadebito", $item->desccontadebito),
                new Celula("desccontacredito", $item->desccontacredito),
                new Celula("valorsinal", $item->valorsinal),
            ));
        }

        $totais = array(
            new Celula("valorsinal", $total),
        );

        $gerador = new GeradorDeRelatorio("Relatório de Livro Caixa", $dados, $colunas, $totais, "Todo", "Todos", "Movimentos financeiros realizados entre contas do plano de contas.", "relatório, livro de caixa, livro, caixa", $lancamentosVO->orientacao);

        return $this->printReport($response, $gerador->gerar());

    }

    /**
     * Relatório de Grupo de produtos 1
     */
    public function productsGroup1($request, $response)
    {

        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $grupoProdutos1VO = new GrupoProdutos1VO();
        $grupoProdutos1VO->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";
        //$lancamentosVO->codlancamento = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codlancamento");

        $model = new GrupoProdutos1();
        $model->listarDadosAMF($grupoProdutos1VO);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("codgrupo1", "Código", Coluna::$NUMERICO),
                new Coluna("descricao", "Grupo"),
                new Coluna("stylemenu", "Estilo"),
                new Coluna("color", "Cor"),
                new Coluna("ordenacao", "Ordenação"),
                new Coluna("codloja", "Loja"),

            )
        );

        foreach ($model->result as $i => $item) {

            array_push($dados, array(
                new Celula("codgrupo1", $item->codgrupo1),
                new Celula("descricao", $item->descricao),
                new Celula("stylemenu", $item->stylemenu),
                new Celula("color", $item->color),
                new Celula("ordenacao", $item->ordenacao),
                new Celula("codloja", $item->codloja),
            ));
        }

        $totais = array();

        $gerador = new GeradorDeRelatorio("Relatórios de Grupo de Produtos 1", $dados, $colunas, $totais, "Todo", "Todos", "Grupos do primeiro nível que poderão estar vinculados à produtos do sistema.", "Grupo de Produtos", $grupoProdutos1VO->orientacao);

        return $this->printReport($response, $gerador->gerar());

    }

    /**
     * Relatório de Grupo de Produtos Relacionados
     */
    public function relatedProductsGroup($request, $response)
    {

        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $tabela = array();

        // GRUPO 1
        $grupoProdutos1VO = new GrupoProdutos1VO();
        $grupoProdutos1VO->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";

        $model = new GrupoProdutos1();
        $model->listarDadosAMF($grupoProdutos1VO);

        for ($i = 0; $i < getCounter($model->result); $i++) {

            $grupo = new stdClass();
            $grupo->codigo = $model->getItem($i, 'codgrupo1');
            $grupo->descricao = $model->getItem($i, 'descricao');
            $grupo->campo = "codgrupo1";
            $grupo->nivel = "1";

            $tabela[] = $grupo;

            // GRUPO 2
            $grupoProdutos2VO = new GrupoProdutos2VO();
            $grupoProdutos2VO->codgruposuperior = $model->getItem($i, 'codgrupo1');

            $model2 = new GrupoProdutos2();
            $model2->listarDadosAMF($grupoProdutos2VO);

            for ($i2 = 0; $i2 < getCounter($model2->result); $i2++) {

                $grupo = new stdClass();
                $grupo->codigo = $model2->getItem($i2, 'codgrupo2');
                $grupo->descricao = "...." . $model2->getItem($i2, 'descricao');
                $grupo->campo = "codgrupo2";
                $grupo->nivel = "2";

                $tabela[] = $grupo;

                // GRUPO 3
                $grupoProdutos3VO = new GrupoProdutos3VO();
                $grupoProdutos3VO->codgruposuperior = $model2->getItem($i2, 'codgrupo2');

                $model3 = new GrupoProdutos3();
                $model3->listarDadosAMF($grupoProdutos3VO);

                for ($i3 = 0; $i3 < getCounter($model3->result); $i3++) {

                    $grupo = new stdClass();
                    $grupo->codigo = $model3->getItem($i3, 'codgrupo3');
                    $grupo->descricao = "........" . $model3->getItem($i3, 'descricao');
                    $grupo->campo = "codgrupo3";
                    $grupo->nivel = "3";

                    $tabela[] = $grupo;

                    // GRUPO 4
                    $grupoProdutos4VO = new GrupoProdutos4VO();
                    $grupoProdutos4VO->codgruposuperior = $model3->getItem($i3, 'codgrupo3');

                    $model4 = new GrupoProdutos4();
                    $model4->listarDadosAMF($grupoProdutos4VO);

                    for ($i4 = 0; $i4 < getCounter($model4->result); $i4++) {

                        $grupo = new stdClass();
                        $grupo->codigo = $model4->getItem($i4, 'codgrupo4');
                        $grupo->descricao = "..........." . $model4->getItem($i4, 'descricao');
                        $grupo->campo = "codgrupo4";
                        $grupo->nivel = "4";

                        $tabela[] = $grupo;

                    }

                }

            }

        }

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("descricao", "Grupo"),
                new Coluna("codigo", "Código", Coluna::$NUMERICO),
                new Coluna("campo", "Campo"),
                new Coluna("nivel", "Nível"),
            )
        );

        foreach ($tabela as $i => $item) {

            array_push($dados, array(
                new Celula("descricao", $item->descricao),
                new Celula("codigo", $item->codigo),
                new Celula("campo", $item->campo),
                new Celula("nivel", $item->nivel),
            ));
        }

        $totais = array();

        $gerador = new GeradorDeRelatorio("Relatórios de Grupos Relacionados de Produtos", $dados, $colunas, $totais, "Todo", "Todos", "Relatório que exibe o relacionamento entre os grupos 1,2,3 e 4 de produtos.", "Grupo de Produtos", $grupoProdutos1VO->orientacao);

        return $this->printReport($response, $gerador->gerar());

    }

    /**
     * Impressão do catálogo de produtos
     */
    public function catalog($request, $response, $args)
    {

        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $produtosVO = new ProdutosVO();
        $produtosVO->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $produtosVO->codgrupo1 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo1");
        $produtosVO->codgrupo2 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo2");
        $produtosVO->codgrupo3 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo3");
        $produtosVO->codgrupo4 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo4");
        $produtosVO->descricao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "descricao");
        $produtosVO->codcategoriaproduto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcategoriaproduto");
        $produtosVO->codmarca = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codmarca");
        $produtosVO->codfornecedor = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfornecedor");
        $produtosVO->referencia = $this->getObjectElementByProperty($this->json_parsed->filter_params, "referencia");
        $produtosVO->reffabricante = $this->getObjectElementByProperty($this->json_parsed->filter_params, "reffabricante");
        $produtosVO->tipo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipo");
        $produtosVO->un = $this->getObjectElementByProperty($this->json_parsed->filter_params, "un");

        $model = new Produtos();
        $produtos = $model->listToReport($produtosVO);

        $lojasVO = new LojasVO();
        $lojasVO->codloja = $produtosVO->codloja;

        $modelLoja = new Lojas();
        $loja = $modelLoja->listToReport($lojasVO);
        $loja = $loja[0];

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);
        $conf->setOrientacao("L");

        $pdf = new GeradorDePdf("Catálogo");

        $arr_dados = array(
            "loja" => $loja,
        );

        $pdf->escreverPagina(view("reports.catalog-first-page", $arr_dados), null, null, $conf);

        foreach ($produtos as $produto) {
            if ($produto->qtdfoto <= 0) {
                continue;
            }

            $fotosCadastrosVO = new FotosCadastrosVO();
            $fotosCadastrosVO->codproduto = $produto->codproduto;

            $modelFotos = new FotosCadastros();
            $produto->fotos = $modelFotos->listToReport($fotosCadastrosVO);

            $arr_dados = array(
                "produto" => $produto,
                "loja" => $loja,
            );

            $pdf->escreverPagina(view("reports.catalog", $arr_dados), null, null, $conf);
        }

        // return view("reports.catalog", $arr_dados);
        //return $this->printReport($response, $pdf->baixar("catalogo-de-produtos-" . str_slug($loja->fantasia)));

        return $this->printReport($response, $pdf->renderizar());

    }

    /**
     * Imprime Plano de contas
     */

    public function accountPlanning($request, $response)
    {
        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $vo = new PlanoContasVO();
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->codigocontabil = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codigocontabil");
        $vo->codplanoconta = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codplanoconta");
        $vo->tipoconta = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipoconta");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";

        $modelPlanoContas = new PlanoContas();
        $modelPlanoContas->listToReport($vo);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("codplanoconta", "Código"),
                new Coluna("codigocontabil", "Estrutura"),
                new Coluna("descricao", "Descrição Conta"),
                new Coluna("identacao", "Estrutura Identada"),

            )
        );

        foreach ($modelPlanoContas->result as $i => $item) {
            // $totalValorConta += $item->valorconta;
            // $totalValorPago += $item->valorpago;
            // $totalValorSaldo += $item->valorsaldo;

            array_push($dados, array(
                new Celula("codplanoconta", $item->codplanoconta),
                new Celula("codigocontabil", $item->codigocontabil),
                new Celula("descricao", $item->descricao),
                new Celula("identacao", $item->identacao),
            ));
        }

        $totais = array();

        // Em situações onde a tabela não oferece loja, pdoe se utilizar a loja padrão do sistema
        $gerador = new GeradorDeRelatorio("Relatório de Planos de Contas", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Planos de Contas", "relatório, relatório, plano de contas, plano de contas", $vo->orientacao, $modelPlanoContas->getLojaMain()->get("codloja"));

        return $this->printReport($response, $gerador->gerar());
    }

    public function products($request, $response)
    {
        $this->initApiValidations($request, $response);

        $vo = new ProdutosVO();
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->codproduto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codproduto");
        $vo->referencia = $this->getObjectElementByProperty($this->json_parsed->filter_params, "referencia");
        $vo->reffabricante = $this->getObjectElementByProperty($this->json_parsed->filter_params, "reffabricante");
        $vo->codfornecedor = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfornecedor");
        $vo->codgrupo1 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo1");
        $vo->codgrupo2 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo2");
        $vo->codgrupo3 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo3");
        $vo->codgrupo4 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo4");
        $vo->tipo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipo");
        $vo->un = $this->getObjectElementByProperty($this->json_parsed->filter_params, "un");
        $vo->descricao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "descricao");
        $vo->sku = $this->getObjectElementByProperty($this->json_parsed->filter_params, "sku");
        $vo->inativar = $this->getObjectElementByProperty($this->json_parsed->filter_params, "inativar");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";

        $modelProdutos = new Produtos();
        $modelProdutos->listToReport($vo);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("codproduto", "Código"),
                new Coluna("descricao", "Descrição"),
                new Coluna("referencia", "Referência"),
                new Coluna("sku", "SKU"),
                new Coluna("custo", "Custo", Coluna::$MONETARIO),
                new Coluna("venda", "Valor", Coluna::$MONETARIO),
                new Coluna("marca", "Marca"),
                new Coluna("categoriaproduto", "Categoria"),
                new Coluna("grupo1", "Grupo 1"),
                new Coluna("grupo2", "Grupo 2"),

            )
        );

        $totalunidade = getCounter($modelProdutos->result);
        foreach ($modelProdutos->result as $i => $item) {

            // $totalValorPago += $item->valorpago;
            // $totalValorSaldo += $item->valorsaldo;

            array_push($dados, array(
                new Celula("codproduto", $item->codproduto),
                new Celula("descricao", $item->descricao),
                new Celula("referencia", $item->referencia),
                new Celula("sku", $item->sku),
                new Celula("custo", $item->custo),
                new Celula("venda", $item->venda),
                new Celula("marca", $item->marca),
                new Celula("categoriaproduto", $item->categoriaproduto),
                new Celula("grupo1", $item->grupo1),
                new Celula("grupo2", $item->grupo2),
            ));
        }

        $totais = array(
            new Celula("totalunidade", $totalunidade . " produtos"),
        );

        // Em situações onde a tabela não oferece loja, pdoe se utilizar a loja padrão do sistema
        $gerador = new GeradorDeRelatorio("Relatório de Produtos", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de produtos para simples conferência.", "relatório produtos", $vo->orientacao, $vo->codloja);

        return $this->printReport($response, $gerador->gerar());
    }

    public function inventarioEstoqueProduto($request, $response)
    {
        $this->initApiValidations($request, $response);

        $vo = new ProdutosVO();
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->codproduto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codproduto");
        $vo->referencia = $this->getObjectElementByProperty($this->json_parsed->filter_params, "referencia");
        $vo->reffabricante = $this->getObjectElementByProperty($this->json_parsed->filter_params, "reffabricante");
        $vo->codfornecedor = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfornecedor");
        $vo->codgrupo1 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo1");
        $vo->codgrupo2 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo2");
        $vo->codgrupo3 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo3");
        $vo->codgrupo4 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo4");
        $vo->tipo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipo");
        $vo->un = $this->getObjectElementByProperty($this->json_parsed->filter_params, "un");
        $vo->descricao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "descricao");
        $vo->sku = $this->getObjectElementByProperty($this->json_parsed->filter_params, "sku");
        $vo->inativar = $this->getObjectElementByProperty($this->json_parsed->filter_params, "inativar");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";

        $modelProdutos = new Produtos();
        $modelProdutos->listToReport($vo);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("codproduto", "Código"),
                new Coluna("referencia", "Referência"),
                new Coluna("sku", "SKU"),
                new Coluna("descricao", "Descrição"),
                new Coluna("custo", "Custo", Coluna::$MONETARIO),
                new Coluna("saldoestoquevirtual", "Saldo Virtual"),
                new Coluna("saldoestoque", "Saldo Físico"),
            )
        );

        //dd($modelProdutos->result);

        $totalunidade = getCounter($modelProdutos->result);
        $totalvirtual = 0;
        $totalfisico = 0;

        foreach ($modelProdutos->result as $i => $item) {

            $totalvirtual += $item->saldoestoquevirtual;
            $totalfisico += $item->saldoestoque;

            array_push($dados, array(
                new Celula("codproduto", $item->codproduto),
                new Celula("referencia", $item->referencia),
                new Celula("sku", $item->sku),
                new Celula("descricao", $item->descricao),
                new Celula("custo", $item->custo, Coluna::$MONETARIO),
                new Celula("saldoestoquevirtual", $item->saldoestoquevirtual),
                new Celula("saldoestoque", $item->saldoestoque),
            ));
        }

        $totais = array(
            new Celula("totalunidade", $totalunidade . " produtos"),
            new Celula("", ""),
            new Celula("totalvirtual", $totalvirtual . ""),
            new Celula("totalfisico", $totalfisico . ""),
        );

        // Em situações onde a tabela não oferece loja, pdoe se utilizar a loja padrão do sistema
        $gerador = new GeradorDeRelatorio("Relatório Inventário de Produtos", $dados, $colunas, $totais, "Todo", "Todos", "Relatório inventário de produtos para conferência de estoque.", "relatório produtos", $vo->orientacao, $vo->codloja);

        return $this->printReport($response, $gerador->gerar());
    }

    public function salesOrder($request, $response)
    {
        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $vo = new PedidoVendasFilterVO();
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->codpedidovenda = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpedidovenda");
        $vo->codetapapedido = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codetapapedido");
        $vo->codcliente = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcliente");
        $vo->referencia = $this->getObjectElementByProperty($this->json_parsed->filter_params, "referencia");
        $vo->codgatewaymarketplace = $this->getObjectElementByProperty($this->json_parsed->filter_params, "reffabricante");
        $vo->origem = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfornecedor");
        $vo->tipo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipo");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";

        $model = new PedidoVendas();
        $model->listToReport($vo);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("codpedidovenda", "Código"),
                new Coluna("referencia", "Referência"),
                new Coluna("cliente", "Cliente"),
                new Coluna("emissao", "Emissão", Coluna::$DATA),
                new Coluna("etapa", "Etapa"),
                new Coluna("valortotal", "V. Base", Coluna::$MONETARIO),
                new Coluna("valorfrete", "V. Frete", Coluna::$MONETARIO),
                new Coluna("valordesconto", "V. Desconto", Coluna::$MONETARIO),
                new Coluna("valorfinal", "V. Total", Coluna::$MONETARIO),
                new Coluna("transportadora", "Transp."),
                new Coluna("loja", "Loja"),

            )
        );

        foreach ($model->result as $i => $item) {
            // $totalValorConta += $item->valorconta;
            // $totalValorPago += $item->valorpago;
            // $totalValorSaldo += $item->valorsaldo;

            array_push($dados, array(
                new Celula("codpedidovenda", $item->codpedidovenda),
                new Celula("referencia", $item->referencia),
                new Celula("cliente", $item->cliente),
                new Celula("emissao", $item->emissao),
                new Celula("etapa", $item->etapa),
                new Celula("valortotal", $item->valortotal),
                new Celula("valorfrete", $item->valorfrete),
                new Celula("valordesconto", $item->valordesconto),
                new Celula("valorfinal", $item->valorfinal),
                new Celula("transportadora", $item->transportadora),
                new Celula("loja", $item->loja),
            ));
        }

        $totais = array();

        // Em situações onde a tabela não oferece loja, pdoe se utilizar a loja padrão do sistema
        $gerador = new GeradorDeRelatorio("Relatório de Pedidos de Vendas", $dados, $colunas, $totais, "Todo", "Todos", "Relatório pedidos de vendas para simples conferência.", "Relatório Pedidos de Vendas", $vo->orientacao, $vo->codloja);

        return $this->printReport($response, $gerador->gerar());
    }

    /**
     * Impressão do pedido de vendas.
     */
    public function printSalesOrder($request, $response)
    {
        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $vo = new PedidoVendasVO();
        $vo->codpedidovenda = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpedidovenda");
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");

        return $this->printReport($response, (new PedidoVendas())->printSalesOrder($vo)->renderizar());

    }

    /**
     * Impressão do cartão de agradecimento
     */
    public function printSalesOrderThanks($request, $response)
    {
        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $vo = new PedidoVendasVO();
        $vo->codpedidovenda = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpedidovenda");
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");

        $model = new PedidoVendas();
        $model->listarDadosExpedicao($vo);

        //dd($model->result);
        $arr_dados = array(
            "logo" => get_logo($model->get("codloja")),
            "ob_result" => $model->result[0],
        );

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);

        $pdf = new GeradorDePdf("Cartão de Agradecimento");
        $pdf->escreverPagina(view("reports.view-salesorder-thanks", $arr_dados), null, null, $conf);
        $pdf->renderizar();

        return $this->printReport($response, $pdf->renderizar());

    }



    public function serviceOrders($request, $response)
    {
        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $vo = new OrdemServicosFilterVO();
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->codordemservico = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codordemservico");
        $vo->codfornecedor = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfornecedor");
        $vo->codcliente = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcliente");
        $vo->aberturaInicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "aberturaInicial");
        $vo->aberturaFinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "aberturaFinal");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";

        $model = new OrdemServicos();
        $model->listToReport($vo);


        foreach ($model->result as $key => $item) {
            # code...

            $produtosOrdemServicosVO = new ProdutosOrdemServicosVO();
            $produtosOrdemServicosVO->codordemservico = $item->codordemservico;

            $model->result[$key]->itens = (new ProdutosOrdemServicos())->listarDadosAMF($produtosOrdemServicosVO);

        } 

        //dd($model->result);

        $arr_dados = array(
            "logo" => get_logo($model->get("codloja")),
            "ob_result" => $model->result,
        );

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);

        $pdf = new GeradorDePdf("Ordem de Serviço", null, null, null, "Todo", "Todos", "Relatório de Ordem de serviço.", "Relatório Ordem de serviço", $vo->orientacao, $vo->codloja);

        if ($this->getEnv("user_view_ordens_servico")) {
            $pdf->escreverPagina(view("view-ordens-servico", $arr_dados,
                $this->getUserPath("resources")), null, null, $conf);
        } else {
            $pdf->escreverPagina(view("reports.view-ordens-servico", $arr_dados),
                null, null, $conf);
        }

        return $this->printReport($response, $pdf->renderizar());
    }


    public function productionOrders($request, $response)
    {
        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $vo = new OrdensProducaoFilterVO();
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->codordemservico = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codordemservico");
        //$vo->codetapapedido = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codetapapedido");
        $vo->codcliente = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcliente");
        //$vo->referencia = $this->getObjectElementByProperty($this->json_parsed->filter_params, "referencia");
        //$vo->codgatewaymarketplace = $this->getObjectElementByProperty($this->json_parsed->filter_params, "reffabricante");
        //$vo->origem = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfornecedor");
        //$vo->tipo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipo");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";

        $model = new PedidoVendas();
        $model->listToReport($vo);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("codordemservico", "Código"),
                //new Coluna("referencia", "Referência"),
                new Coluna("cliente", "Cliente"),
                new Coluna("emissao", "Emissão", Coluna::$DATA),
                //new Coluna("etapa", "Etapa"),
                new Coluna("valortotal", "V. Base", Coluna::$MONETARIO),
                //new Coluna("valorfrete", "V. Frete", Coluna::$MONETARIO),
                //new Coluna("valordesconto", "V. Desconto", Coluna::$MONETARIO),
                //new Coluna("valorfinal", "V. Total", Coluna::$MONETARIO),
                //new Coluna("transportadora", "Transp."),
                new Coluna("loja", "Loja"),

            )
        );

        foreach ($model->result as $i => $item) {
            // $totalValorConta += $item->valorconta;
            // $totalValorPago += $item->valorpago;
            // $totalValorSaldo += $item->valorsaldo;

            array_push($dados, array(
                new Celula("codpedidovenda", $item->codpedidovenda),
                new Celula("referencia", $item->referencia),
                new Celula("cliente", $item->cliente),
                new Celula("emissao", $item->emissao),
                new Celula("etapa", $item->etapa),
                new Celula("valortotal", $item->valortotal),
                new Celula("valorfrete", $item->valorfrete),
                new Celula("valordesconto", $item->valordesconto),
                new Celula("valorfinal", $item->valorfinal),
                new Celula("transportadora", $item->transportadora),
                new Celula("loja", $item->loja),
            ));
        }

        $totais = array();

        // Em situações onde a tabela não oferece loja, pdoe se utilizar a loja padrão do sistema
        $gerador = new GeradorDeRelatorio("Relatório de Pedidos de Vendas", $dados, $colunas, $totais, "Todo", "Todos", "Relatório pedidos de vendas para simples conferência.", "Relatório Pedidos de Vendas", $vo->orientacao, $vo->codloja);

        return $this->printReport($response, $gerador->gerar());
    }

    // ticket de atendimento
    public function customerServices($request, $response)
    {
        $this->initApiValidations($request, $response);
        //$this->authStore($this->getObjectElementByProperty($this->json_parsed, 'lg'));

        $vo = new TicketsAtendimentoFilterVO();
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->codticketatendimento = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codticketatendimento");
        //$vo->codetapapedido = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codetapapedido");
        $vo->codcliente = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcliente");
        //$vo->referencia = $this->getObjectElementByProperty($this->json_parsed->filter_params, "referencia");
        //$vo->codgatewaymarketplace = $this->getObjectElementByProperty($this->json_parsed->filter_params, "reffabricante");
        $vo->coddepartamentoticketatendimento = $this->getObjectElementByProperty($this->json_parsed->filter_params, "coddepartamentoticketatendimento");
        $vo->codstatusticketatendimento = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codstatusticketatendimento");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";

        $model = new TicketsAtendimento();
        $model->listToReport($vo);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                //new Coluna("codticketatendimento", "Código"),
                new Coluna("numero", "Número"),
                new Coluna("cliente", "Cliente"),
                new Coluna("assunto", "Assunto"),
                new Coluna("departamentosticketatendimento", "Departamento"),
                new Coluna("dataabertura", "Abertura", Coluna::$DATA),
                new Coluna("datalimite", "Limite", Coluna::$DATA),
                new Coluna("motivoticketatendimento", "Motivo"),
                //new Coluna("valortotal", "V. Base", Coluna::$MONETARIO),
                //new Coluna("valorfrete", "V. Frete", Coluna::$MONETARIO),
                //new Coluna("valordesconto", "V. Desconto", Coluna::$MONETARIO),
                //new Coluna("valorfinal", "V. Total", Coluna::$MONETARIO),
                new Coluna("etapamotivo", "Etapa"),
                new Coluna("statusticketsatendimento", "Status"),
                //new Coluna("loja", "Loja"),

            )
        );

        foreach ($model->result as $i => $item) {
            
            // $totalValorConta += $item->valorconta;
            // $totalValorPago += $item->valorpago;
            // $totalValorSaldo += $item->valorsaldo;

            array_push($dados, array(
                //new Celula("codticketatendimento", $item->codticketatendimento),
                new Celula("numero", $item->numero),
                new Celula("cliente", $item->cliente),
                new Celula("assunto", $item->assunto),
                new Celula("departamentosticketatendimento", $item->departamentosticketatendimento),
                new Celula("dataabertura", $item->dataabertura),
                new Celula("datalimite", $item->datalimite),
                new Celula("motivoticketatendimento", $item->motivoticketatendimento),
                new Celula("etapamotivo", $item->etapamotivo),
                new Celula("statusticketsatendimento", $item->statusticketsatendimento),
            ));
        }

        $totais = array();

        // Em situações onde a tabela não oferece loja, pdoe se utilizar a loja padrão do sistema
        $gerador = new GeradorDeRelatorio("Relatório de Tickets de Atendimento", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Tickets de Atendimento.", "Relatório de Tickets de Atendimento", $vo->orientacao, $vo->codloja);

        return $this->printReport($response, $gerador->gerar());
    }

    public function produtosEmpresa($request, $response)
    {

        $this->initApiValidations($request, $response);

        $vo = new ProdutosClienteVO();
        $vo->codcliente = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcliente");
        $vo->codfornecedor = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfornecedor");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";

        $model = new ProdutosCliente();
        $model->listToReport($vo);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("codprodutocliente", "Cód. EPI", Coluna::$NUMERICO),
                new Coluna("fornecedor", "Fornecedor"),
                new Coluna("produto", "Produto"),
                new Coluna("ca", "CA"),
                new Coluna("periodicidadetroca", "Periodicidade de Troca (dias)", Coluna::$NUMERICO),
                new Coluna("estoqueminimo", "Estoque Mínimo", Coluna::$NUMERICO),
                new Coluna("saldoatual", "Saldo Atual", Coluna::$NUMERICO),
            )
        );

        foreach ($model->result as $i => $item) {
            array_push($dados, array(
                new Celula("codprodutocliente", $item->codproduto),
                new Celula("fornecedor", $item->fornecedor),
                new Celula("produto", $item->produto),
                new Celula("ca", $item->ca),
                new Celula("periodicidadetroca", $item->periodicidadetroca),
                new Celula("estoqueminimo", $item->estoqueminimo),
                new Celula("saldoatual", $item->saldoatual),
            ));
        }

        $totais = array();

        $gerador = new GeradorDeRelatorio("Relatório de EPIs da Empresa", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de EPIs da Empresa " . $item->cliente, "relatório, epis, empresa, cliente", $vo->orientacao);
        return $this->printReport($response, $gerador->gerar());

    }

    public function episFuncionario($request, $response)
    {

        $this->initApiValidations($request, $response);

        $vo = new ProdutosMovimentoEpiVO();
        $vo->codfuncionario = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfuncionario");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";

        $model = new ProdutosMovimentoEpi();
        $model->listToReport($vo);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("codproduto", "Cód. EPI", Coluna::$NUMERICO),
                new Coluna("produto", "EPI"),
                new Coluna("ca", "CA"),
                new Coluna("datamovimentacao", "Data", Coluna::$DATA),
                new Coluna("quantidade", "Quantidade", Coluna::$NUMERICO),
                new Coluna("prazoutilizacao", "Prazo Utilização (dias)", Coluna::$NUMERICO),
                new Coluna("datalimiteutilizacao", "Data Limite Utilização", Coluna::$DATA),
                new Coluna("codmovimentoepi", "Movimento", Coluna::$NUMERICO),
            )
        );

        foreach ($model->result as $i => $item) {
            array_push($dados, array(
                new Celula("codproduto", $item->codproduto),
                new Celula("produto", $item->produto),
                new Celula("ca", $item->ca),
                new Celula("datamovimentacao", $item->datamovimentacao),
                new Celula("quantidade", $item->quantidade),
                new Celula("prazoutilizacao", $item->prazoutilizacao),
                new Celula("datalimiteutilizacao", $item->datalimiteutilizacao),
                new Celula("codmovimentoepi", $item->codmovimentoepi),

            ));
        }

        $totais = array();

        $gerador = new GeradorDeRelatorio("Relatório de EPIs do Funcionário", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de EPIs do Funcionário <strong>" . $item->funcionario . "</strong>", "relatório, epis, funcionario", $vo->orientacao);
        return $this->printReport($response, $gerador->gerar());

    }

    public function epis($request, $response)
    {
        $this->initApiValidations($request, $response);

        $vo = new ProdutosVO();
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->codproduto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codproduto");
        $vo->referencia = $this->getObjectElementByProperty($this->json_parsed->filter_params, "referencia");
        $vo->reffabricante = $this->getObjectElementByProperty($this->json_parsed->filter_params, "reffabricante");
        $vo->codfornecedor = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfornecedor");
        $vo->codgrupo1 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo1");
        $vo->codgrupo2 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo2");
        $vo->codgrupo3 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo3");
        $vo->codgrupo4 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo4");
        $vo->tipo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipo");
        $vo->un = $this->getObjectElementByProperty($this->json_parsed->filter_params, "un");
        $vo->descricao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "descricao");
        $vo->sku = $this->getObjectElementByProperty($this->json_parsed->filter_params, "sku");
        $vo->inativar = $this->getObjectElementByProperty($this->json_parsed->filter_params, "inativar");
        $vo->validadecainicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "validadecainicial");
        $vo->validadecafinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "validadecafinal");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";

        $modelProdutos = new Produtos();
        $modelProdutos->listToReport($vo);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("ca", "CA"),
                new Coluna("descricao", "Descrição"),
                new Coluna("validadeca", "Validade CA", Coluna::$DATA),
                new Coluna("referencia", "Referência"),
                new Coluna("saldoestoque", "Saldo Estoque", Coluna::$NUMERICO),
                new Coluna("estqminimo", "Estoque Mínimo", Coluna::$NUMERICO),
            )
        );

        $total = getCounter($modelProdutos->result);

        foreach ($modelProdutos->result as $i => $item) {
            array_push($dados, array(
                new Celula("ca", $item->ca),
                new Celula("descricao", $item->descricao),
                new Celula("validadeca", $item->validadeca),
                new Celula("referencia", $item->referencia),
                new Celula("saldoestoque", $item->saldoestoque),
                new Celula("estqminimo", $item->estqminimo),
            ));
        }

        $totais = array(
            new Celula("Total de Itens", $total . " produtos"),
        );

        // Em situações onde a tabela não oferece loja, pdoe se utilizar a loja padrão do sistema
        $gerador = new GeradorDeRelatorio("Relatório de EPIs", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de EPIs.", "relatório EPI", $vo->orientacao, $vo->codloja);

        return $this->printReport($response, $gerador->gerar());
    }

    public function episCliente($request, $response)
    {
        try {

            $this->initApiValidations($request, $response);

            $vo = new ProdutosClienteVO();
            $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
            $vo->codproduto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codproduto");
            $vo->referencia = $this->getObjectElementByProperty($this->json_parsed->filter_params, "referencia");
            $vo->reffabricante = $this->getObjectElementByProperty($this->json_parsed->filter_params, "reffabricante");
            $vo->codcliente = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcliente");
            $vo->codfornecedor = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfornecedor");
            $vo->codgrupo1 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo1");
            $vo->codgrupo2 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo2");
            $vo->codgrupo3 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo3");
            $vo->codgrupo4 = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codgrupo4");
            $vo->tipo = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipo");
            $vo->un = $this->getObjectElementByProperty($this->json_parsed->filter_params, "un");
            $vo->descricao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "descricao");
            $vo->sku = $this->getObjectElementByProperty($this->json_parsed->filter_params, "sku");
            $vo->inativar = $this->getObjectElementByProperty($this->json_parsed->filter_params, "inativar");
            $vo->validadecainicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "validadecainicial");
            $vo->validadecafinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "validadecafinal");
            $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";

            $this->validator->addField($vo->codcliente, "Empresa")->required();
            $this->validator->validateAll();

            $modelProdutos = new ProdutosCliente();
            $modelProdutos->listToReportEpis($vo);

            $dados = array();

            $colunas = new ListaDeColunas(
                array(
                    new Coluna("ca", "CA"),
                    new Coluna("descricao", "Descrição"),
                    new Coluna("validadeca", "Validade CA", Coluna::$DATA),
                    new Coluna("cliente", "Cliente"),
                    new Coluna("referencia", "Referência"),
                    new Coluna("saldoatual", "Saldo Estoque", Coluna::$NUMERICO),
                    new Coluna("estoqueminimo", "Estoque Mínimo", Coluna::$NUMERICO),
                )
            );

            $total = getCounter($modelProdutos->result);

            foreach ($modelProdutos->result as $i => $item) {
                array_push($dados, array(
                    new Celula("ca", $item->ca),
                    new Celula("produto", $item->produto),
                    new Celula("validadeca", $item->validadeca),
                    new Celula("cliente", $item->cliente),
                    new Celula("referencia", $item->referencia),
                    new Celula("saldoatual", $item->saldoatual),
                    new Celula("estoqueminimo", $item->estoqueminimo),
                ));
            }

            $totais = array(
                new Celula("Total de Itens", $total . " produtos"),
            );

            // Em situações onde a tabela não oferece loja, pdoe se utilizar a loja padrão do sistema
            $gerador = new GeradorDeRelatorio("Relatório de EPIs do Cliente", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de EPIs.", "relatório EPI", $vo->orientacao, $vo->codloja);

            return $this->printReport($response, $gerador->gerar());

        } catch (SequenceException $e) {
            return $e->getMessage();
        }
    }

    public function pedidosDeVenda($request, $response)
    {
        $this->initApiValidations($request, $response);

        $vo = new PedidoVendasFilterVO();
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->tipopedido = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipopedido");
        $vo->codcliente = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcliente");
        $vo->origem = $this->getObjectElementByProperty($this->json_parsed->filter_params, "origem");
        $vo->codfornecedor = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfornecedor");
        $vo->codetapapedido = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codetapapedido");
        $vo->emissaoInicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "emissaoInicial");
        $vo->emissaoFinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "emissaoFinal");
        $vo->codfinanceira = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfinanceira");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";
        $vo->dataEtapaInicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataEtapaInicial");
        $vo->dataEtapaFinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataEtapaFinal");
        $vo->etapasignoradas = $this->getValParameter("etapasignoradasrelpedidovenda");

        $model = new PedidoVendas();
        $model->listToReport($vo);

        $dados = array();

        if($vo->orientacao == 'L'){

            $colunas = new ListaDeColunas(
                array(
                    new Coluna("codpedidovenda", "Código"),
                    new Coluna("referencia", "Referência"),
                    //new Coluna("loja", "Loja"),
                    new Coluna("cliente", "Cliente"),
                    new Coluna("titular", "Titular"),
                    new Coluna("etapa", "Etapa"),
                    new Coluna("fornecedor", "Vendedor"),
                    new Coluna("origem", "Origem"),
                    new Coluna("emissao", "Emissão", Coluna::$DATA),
                    new Coluna("valorfrete", "Frete {$this->getCurrencyPrefix()}", Coluna::$MONETARIO),
                    new Coluna("valorfinal", "Total {$this->getCurrencyPrefix()}", Coluna::$MONETARIO),
                )
            );

        }else{

            $colunas = new ListaDeColunas(
                array(
                    new Coluna("codpedidovenda", "Código"),
                    new Coluna("referencia", "Referência"),
                    //new Coluna("loja", "Loja"),
                    new Coluna("cliente", "Cliente"),
                    new Coluna("etapa", "Etapa"),
                    new Coluna("fornecedor", "Vendedor"),
                    new Coluna("origem", "Origem"),
                    new Coluna("emissao", "Emissão", Coluna::$DATA),
                    new Coluna("valorfrete", "Frete {$this->getCurrencyPrefix()}", Coluna::$MONETARIO),
                    new Coluna("valorfinal", "Total {$this->getCurrencyPrefix()}", Coluna::$MONETARIO),
                )
            );

        }


        $valorfinal = 0;
        foreach ($model->result as $i => $item) {

            $valorfinal += $item->valorfinal;

            switch ($item->origem) {
                case 1:
                    $origem = "Manual";
                    break;
                case 2:
                    $origem = "PDV";
                    break;
                case 3:
                    $origem = "Loja Virtual";
                    break;
                case 4:
                    $origem = "Marketplace";
                    break;
                case 5:
                    $origem = "Orçamento";
                    break;
                default:
                    $origem = "";
                    break;
            }


            if($vo->orientacao == 'L'){

                array_push($dados, array(
                    new Celula("codpedidovenda", $item->codpedidovenda),
                    new Celula("referencia", $item->referencia),
                    new Celula("cliente", $item->cliente),
                    new Celula("titular", $item->titular),
                    new Celula("etapa", $item->etapa . "\r\n" . $this->formataDatas($item->dataetapa)),
                    new Celula("fornecedor", $item->fornecedor),
                    new Celula("origem", $origem),
                    new Celula("emissao", $item->emissao),
                    new Celula("valorfrete", $item->valorfrete),
                    new Celula("valorfinal", $item->valorfinal),
                ));

            }else{

                array_push($dados, array(
                    new Celula("codpedidovenda", $item->codpedidovenda),
                    new Celula("referencia", $item->referencia),
                    new Celula("cliente", $item->cliente),
                    //new Celula("loja", $item->loja),
                    new Celula("etapa", $item->etapa . "\r\n" . $this->formataDatas($item->dataetapa)),
                    new Celula("fornecedor", $item->fornecedor),
                    new Celula("origem", $origem),
                    new Celula("emissao", $item->emissao),
                    new Celula("valorfrete", $item->valorfrete),
                    new Celula("valorfinal", $item->valorfinal),
                ));
            }
        }

        $totais = array(
            new Celula("Quantidade", "Qtd: " . getCounter($model->result)),
            new Celula("", ""),
            new Celula("Total", "R$" . $this->getCurrencyFormat($valorfinal)),
        );

        // Em situações onde a tabela não oferece loja, pdoe se utilizar a loja padrão do sistema
        $gerador = new GeradorDeRelatorio("Relatório de Pedidos de Venda", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Pedidos de Venda.", "relatório Pedidos", $vo->orientacao, $vo->codloja);

        return $this->printReport($response, $gerador->gerar());
    }

    public function abcPedidosDeVenda($request, $response)
    {
        $this->initApiValidations($request, $response);

        $vo = new PedidoVendasFilterVO();
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->tipopedido = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipopedido");
        $vo->codcliente = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcliente");
        $vo->origem = $this->getObjectElementByProperty($this->json_parsed->filter_params, "origem");
        $vo->codfornecedor = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfornecedor");
        $vo->codetapapedido = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codetapapedido");
        $vo->emissaoInicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "emissaoInicial");
        $vo->emissaoFinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "emissaoFinal");
        $vo->codfinanceira = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfinanceira");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";
        $vo->dataEtapaInicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataEtapaInicial");
        $vo->dataEtapaFinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataEtapaFinal");
        $vo->etapasignoradas = $this->getValParameter("etapasignoradasrelpedidovenda");

        $model = new PedidoVendas();
        $model->reportAbcPedidosVenda($vo);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("cliente", "Cliente"),
                new Coluna("valortotal", "Valor Total ({$this->getCurrencyPrefix()})", Coluna::$MONETARIO),
                new Coluna("quantidadetotal", "Quantidade Total", Coluna::$NUMERICO)
            )
        );

        $valorfinal = 0;
        $qtdfinal = 0;

        foreach ($model->result as $i => $item) {

            $valorfinal += $item->valortotal;
            $qtdfinal += $item->quantidadetotal;

            array_push($dados, array(
                new Celula("cliente", $item->cliente),
                new Celula("valortotal", $item->valortotal),
                new Celula("quantidadetotal", $item->quantidadetotal),
            ));

           
        }

        $totais = array(
            new Celula("Total", "R$" . $this->getCurrencyFormat($valorfinal)),
            new Celula("Quantidade",  $qtdfinal),
        );

        // Em situações onde a tabela não oferece loja, pdoe se utilizar a loja padrão do sistema
        $gerador = new GeradorDeRelatorio("Relatório ABC de Pedidos de Venda", $dados, $colunas, $totais, "Todo", "Todos", "Relatório ABC de Pedidos de Venda.", "relatório Pedidos", $vo->orientacao, $vo->codloja);

        return $this->printReport($response, $gerador->gerar());
    }

    //
    public function atendimentoClinico($request, $response)
    {
        $this->initApiValidations($request, $response);

        $vo = new AtendimentosClinicosFilterVO();
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->codpaciente = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codpaciente");
        $vo->codprofissional = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codprofissional");
        $vo->codfinalidadeatendimentoclinico = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfinalidadeatendimentoclinico");
        $vo->dataaberturainicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataaberturainicial");
        $vo->dataaberturafinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataaberturafinal");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";

        $model = new AtendimentosClinicos();
        $model->listToReport($vo);

        $arr_dados = array(
            "logo" => get_logo($model->get("codloja")),
            "ob_result" => $model->result,
        );

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);

        $pdf = new GeradorDePdf("Atendimentos Clínicos", null, null, null, "Todo", "Todos", "Relatório de Atendimentos Clínicos.", "Relatório Atendimentos Clínicos", $vo->orientacao, $vo->codloja);

        if ($this->getEnv("user_view_atendimentos_clinicos")) {
            $pdf->escreverPagina(view("view-atendimentos-clinicos", $arr_dados,
                $this->getUserPath("resources")), null, null, $conf);
        } else {
            $pdf->escreverPagina(view("reports.view-atendimentos-clinicos", $arr_dados),
                null, null, $conf);
        }

        $pdf->renderizar();

        return $this->printReport($response, $pdf->renderizar());

    }

    //
    // Relatório de Boletos

    public function listaBoletos($request, $response)
    {
        $this->initApiValidations($request, $response);

        $vo = new BoletosFilterVO();
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->codbanco = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codbanco");
        $vo->seunumero = $this->getObjectElementByProperty($this->json_parsed->filter_params, "seunumero");
        $vo->codcadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcadastro");
        $vo->valorboleto = $this->getObjectElementByProperty($this->json_parsed->filter_params, "valorboleto");

        $vo->datageracaoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datageracaoinicial");
        $vo->datageracaofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datageracaofinal");

        $vo->datavencimentoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datavencimentoinicial");
        $vo->datavencimentofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datavencimentofinal");

        $vo->datapagamentoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datapagamentoinicial");
        $vo->datapagamentofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datapagamentofinal");

        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";

        $model = new Boletos();
        $result = $model->listToReport($vo);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("codcadastro", "Cliente"),
                new Coluna("codbanco", "Banco"),
                new Coluna("seunumero", "Número"),

                new Coluna("datageracao", "Data Ger.", Coluna::$DATA),
                new Coluna("datavencimento", "Data Venc.", Coluna::$DATA),
                new Coluna("datapagamento", "Data Pgto.", Coluna::$DATA),

                new Coluna("valorboleto", "Valor {$this->getCurrencyPrefix()}", Coluna::$MONETARIO),
            )
        );

        $valorfinal = 0;
        foreach ($model->result as $i => $item) {

            $valorfinal += $item->valorboleto;

            array_push($dados, array(
                new Celula("codcadastro", $item->cadastro),
                new Celula("codbanco", $item->banco),
                new Celula("seunumero", $item->seunumero),

                new Celula("datageracao", $item->datageracao),
                new Celula("datavencimento", $item->datavencimento),
                new Celula("datapagamento", $item->datapagamento),

                new Celula("valorboleto", $item->valorboleto),
            ));
        }

        $totais = array(
            new Celula("Total", $this->getCurrencyFormat($valorfinal)),
        );

        $gerador = new GeradorDeRelatorio("Relatório de Boletos", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Boletos.", "Relatório Boletos", $vo->orientacao, $vo->codloja);

        return $this->printReport($response, $gerador->gerar());
    }

    public function entregaEpis($request, $response)
    {

        $this->initApiValidations($request, $response);

        $vo = new MovimentosEpiVO();
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->codcliente = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcliente");
        $vo->codfuncionario = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfuncionario");
        $vo->datamovimentoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datamovimentoinicial");
        $vo->datamovimentofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datamovimentofinal");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";

        $model = new MovimentosEpi();
        $model->listToReport($vo);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("codmovimentoepi", "Cód. Movimento EPI", Coluna::$NUMERICO),
                new Coluna("cliente", "Cliente"),
                new Coluna("codfuncionario", "Funcionário"),
                new Coluna("tipomovimento", "Tipo"),
                new Coluna("datamovimento", "Data Movimento", Coluna::$DATAHORA),
                new Coluna("datarecibo", "Data Recibo", Coluna::$DATAHORA),
                new Coluna("datacomprovante", "Data Comprovante", Coluna::$DATAHORA),
                new Coluna("dataentrega", "Data Entrega", Coluna::$DATAHORA),
            )
        );

        foreach ($model->result as $i => $item) {
            array_push($dados, array(
                new Celula("codmovimentoepi", $item->codmovimentoepi),
                new Celula("cliente", $item->cliente),
                new Celula("codfuncionario", $item->funcionario),
                new Celula("tipomovimento", ($item->tipomovimento == 1) ? "Entrada / Recebimento" : "Saída / Entrega"),
                new Celula("datamovimento", $item->datamovimento . " " . $item->horamovimento),
                new Celula("datarecibo", $item->datarecibo . " " . $item->horarecibo),
                new Celula("datacomprovante", $item->datacomprovante . " " . $item->horacomprovante),
                new Celula("dataentrega", $item->dataentrega . " " . $item->horaentrega),
            ));
        }

        $totais = array();

        $gerador = new GeradorDeRelatorio("Relatório de Entrega de EPIs", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Entrega de EPI", "relatório, epis, entrega", $vo->orientacao);
        return $this->printReport($response, $gerador->gerar());

    }

    public function comprovantesEntregaEpi($request, $response)
    {

        $this->initApiValidations($request, $response);

        $vo = new MovimentosEpiVO();
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->codcliente = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcliente");
        $vo->codfuncionario = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfuncionario");
        $vo->tipomovimento = $this->getObjectElementByProperty($this->json_parsed->filter_params, "tipomovimento");
        $vo->datamovimentoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datamovimentoinicial");
        $vo->datamovimentofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datamovimentofinal");
        $vo->datareciboinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datareciboinicial");
        $vo->datarecibofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datarecibofinal");
        $vo->datacomprovanteinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datacomprovanteinicial");
        $vo->datacomprovantefinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datacomprovantefinal");
        $vo->dataentregainicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataentregainicial");
        $vo->dataentregafinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataentregafinal");

        $model = new MovimentosEpi();
        $model->listFilesToReport($vo);

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);

        $pdf = new GeradorDePdf("Relatório Comprovantes de Entrega");

        $pdf->escreverPagina(view("reports.view-comprovante-entrega-epi", [
            "logo" => get_logo($model->get("codloja")),
            "ob_result" => $model->result,
        ]), null, null, $conf);

        return $this->printReport($response, $pdf->renderizar());

    }

    public function avaliacoesIndividuais($request, $response)
    {

        $this->initApiValidations($request, $response);

        $vo = new AvaliacoesIndividuaisFilterVO();
        $vo->dataaberturainicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataaberturainicial");
        $vo->dataaberturafinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataaberturafinal");
        $vo->codatleta = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codatleta");
        $vo->codobjetivoavaliacaoindividual = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codobjetivoavaliacaoindividual");
        $vo->codfornecedor = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfornecedor");
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";

        $model = new AvaliacoesIndividuais();
        $model->listToReport($vo);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("id", "Cód. Avaliação", Coluna::$NUMERICO),
                new Coluna("codatleta", "Cód. Atleta", Coluna::$NUMERICO),
                new Coluna("atleta", "Atleta"),
                new Coluna("fornecedor", "Fornecedor"),
                new Coluna("objetivo", "Objetivo"),
                new Coluna("dataabertura", "Data Abertura", Coluna::$DATAHORA),
            )
        );

        foreach ($model->result as $i => $item) {
            array_push($dados, array(
                new Celula("id", $item->id),
                new Celula("codatleta", $item->codatleta),
                new Celula("atleta", $item->atleta),
                new Celula("fornecedor", $item->fornecedor),
                new Celula("objetivo", $item->objetivo),
                new Celula("dataabertura", $item->dataabertura . " " . $item->horaabertura),
            ));
        }

        $totais = array();

        $gerador = new GeradorDeRelatorio("Relatório de Avaliações Individuais", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Avaliações Individuais", "relatório, avaliações, avaliações individuais, atletas", $vo->orientacao);
        return $this->printReport($response, $gerador->gerar());

    }

    public function avaliacoesColetivas($request, $response)
    {

        $this->initApiValidations($request, $response);

        $vo = new AvaliacoesColetivasFilterVO();
        $vo->dataaberturainicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataaberturainicial");
        $vo->dataaberturafinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataaberturafinal");
        $vo->codcategoriaatleta = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcategoriaatleta");
        $vo->codturmaatleta = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codturmaatleta");
        $vo->codfinalidadeavaliacaocoletiva = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfinalidadeavaliacaocoletiva");
        $vo->codlocalavaliacao = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codlocalavaliacao");
        $vo->codfornecedor = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfornecedor");
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";

        $model = new AvaliacoesColetivas();
        $model->listToReport($vo);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("id", "Cód. Avaliação", Coluna::$NUMERICO),
                new Coluna("categoria", "Categoria"),
                new Coluna("turma", "Turma"),
                new Coluna("finalidade", "Finalidade"),
                new Coluna("local", "Local"),
                new Coluna("fornecedor", "Fornecedor"),
                new Coluna("dataabertura", "Data Abertura", Coluna::$DATAHORA),
            )
        );

        foreach ($model->result as $i => $item) {
            array_push($dados, array(
                new Celula("id", $item->id),
                new Celula("categoria", $item->categoria),
                new Celula("turma", $item->turma),
                new Celula("finalidade", $item->finalidade),
                new Celula("local", $item->local),
                new Celula("fornecedor", $item->fornecedor),
                new Celula("dataabertura", $item->dataabertura . " " . $item->horaabertura),
            ));
        }

        $totais = array();

        $gerador = new GeradorDeRelatorio("Relatório de Avaliações Coletivas", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Avaliações Coletivas", "relatório, avaliações, avaliações coletivas, atletas", $vo->orientacao);
        return $this->printReport($response, $gerador->gerar());

    }

    public function atletas($request, $response)
    {

        $this->initApiValidations($request, $response);

        $vo = new DadosAtletaVO();
        $vo->codposicaoatleta = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codposicaoatleta");
        $vo->codturmaatleta = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codturmaatleta");
        $vo->codcategoriaatleta = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcategoriaatleta");
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";

        $model = new DadosAtleta();
        $model->listToReport($vo);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("codatleta", "Cód. Atleta", Coluna::$NUMERICO),
                new Coluna("nome", "Nome"),
                new Coluna("datanascimento", "Nascimento", Coluna::$DATA),
                new Coluna("categoria", "Categoria"),
                new Coluna("turma", "Turma"),
                new Coluna("posicao", "Posição"),
                new Coluna("altura", "Altura (m)", Coluna::$NUMERICO),
                new Coluna("peso", "Peso (kg)", Coluna::$NUMERICO),
            )
        );

        foreach ($model->result as $i => $item) {
            array_push($dados, array(
                new Celula("codatleta", $item->codcadastro),
                new Celula("nome", $item->nome),
                new Celula("datanascimento", $item->datanascimento),
                new Celula("categoria", $item->categoria),
                new Celula("turma", $item->turma),
                new Celula("posicao", $item->posicao),
                new Celula("altura", $this->getStrNumberFormat($item->altura)),
                new Celula("peso", $this->getStrNumberFormat($item->peso)),
            ));
        }

        $totais = array();

        $gerador = new GeradorDeRelatorio("Relatório de Atletas", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Atletas", "relatório, atletas", $vo->orientacao, $vo->codloja);
        return $this->printReport($response, $gerador->gerar());

    }

    public function episProximosExpiracaoUso($request, $response)
    {

        $this->initApiValidations($request, $response);

        $vo = new MovimentosEpiVO();
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->codcliente = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcliente");
        $vo->codfuncionario = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfuncionario");
        $vo->datalimiteutilizacaoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datalimiteutilizacaoinicial");
        $vo->datalimiteutilizacaofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datalimiteutilizacaofinal");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";

        $model = new MovimentosEpi();
        $model->listToReportExpiracao($vo);

        $dados = array();

        $colunas = new ListaDeColunas(
            array(
                new Coluna("empresa", "Empresa"),
                new Coluna("funcionario", "Funcionário"),
                new Coluna("codmovimentoepi", "Cód. Movimento EPI", Coluna::$NUMERICO),
                new Coluna("produto", "Produto"),
                new Coluna("ca", "CA"),
                new Coluna("datalimiteutilizacao", "Data Expiração", Coluna::$DATA),
            )
        );

        foreach ($model->result as $i => $item) {
            array_push($dados, array(
                new Celula("empresa", $item->empresa),
                new Celula("funcionario", $item->funcionario),
                new Celula("codmovimentoepi", $item->codmovimentoepi),
                new Celula("produto", $item->produto),
                new Celula("ca", $item->ca),
                new Celula("datalimiteutilizacao", $item->datalimiteutilizacao),
            ));
        }

        $totais = array();

        $gerador = new GeradorDeRelatorio("Relatório de EPIs próximos da Expiração por Uso", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de EPIs que irão expiração nos próximos dias.", "relatório, epis, expiracao, uso", $vo->orientacao);
        return $this->printReport($response, $gerador->gerar());

    }

    public function totalProdutosPorMarketplace($request, $response)
    {

        $this->initApiValidations($request, $response);

        $vo = new GatewayMarketplaceVO();
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->status = $this->getObjectElementByProperty($this->json_parsed->filter_params, "inativar");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 2) ? "L" : "P";

        $model = new GatewayMarketplace();
        $model->listToReport($vo);

        $dados = array();

        $colunas = new ListaDeColunas([
            new Coluna("codgatewaymarketplace", "Cód. Marketplace", Coluna::$NUMERICO),
            new Coluna("descricao", "Descrição MP"),
            new Coluna("quantidade", "Produtos", Coluna::$NUMERICO),
        ]);

        foreach ($model->result as $i => $item) {
            array_push($dados, [
                new Celula("codgatewaymarketplace", $item->codgatewaymarketplace),
                new Celula("descricao", $item->descricao),
                new Celula("quantidade", $item->quantidade),
            ]);
        }

        $totais = array();

        $gerador = new GeradorDeRelatorio("Relatório de Total de Produtos por Marketplace", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Total de Produtos por Marketplace", "relatório, total, produtos, marketplace, total de produtos, produtos do marketplace", $vo->orientacao);
        return $this->printReport($response, $gerador->gerar());

    }

    public function cadastrosEnderecos($request, $response)
    {

        $this->initApiValidations($request, $response);

        $vo = new EnderecosVO();
        $vo->codcadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcadastro");
        $vo->codcidade = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcidade");
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";

        $model = new Enderecos();
        $model->listToReportCadastrosEnderecos($vo);

        $dados = array();

        $colunas = new ListaDeColunas([
            new Coluna("codcadastro", "Código", Coluna::$NUMERICO),
            new Coluna("nome", "Nome"),
            new Coluna("nomepai", "Nome Pai"),
            new Coluna("nomemae", "Nome Mãe"),
            new Coluna("celular", "Celular"),
            new Coluna("cidade", "Cidade"),
            new Coluna("endereco", "Endereço"),
        ]);

        foreach ($model->result as $i => $item) {
            array_push($dados, [
                new Celula("codcadastro", $item->codcadastro),
                new Celula("nome", $item->nome . '<br>' . str_replace(',', '<br>', $item->finalidadeatendimentoclinico)),
                new Celula("nomepai", $item->nomepai),
                new Celula("nomemae", $item->nomemae),
                new Celula("celular", $item->celular),
                new Celula("cidade", $item->cidade),
                new Celula("endereco", $item->endereco),
            ]);
        }

        $totais = array();

        $gerador = new GeradorDeRelatorio("Relatório de Cadastros e Endereços", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Cadastros e Endereços", "Relatório de Cadastros e Endereços", $vo->orientacao, $vo->codloja);
        return $this->printReport($response, $gerador->gerar());

    }

    public function arquivosGed($request, $response)
    {

        $this->initApiValidations($request, $response);

        $vo = new ArquivosGedFilterVO();
        $vo->codcadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcadastro");
        $vo->codarquivoged = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codarquivoged");
        $vo->coddiretorioged = $this->getObjectElementByProperty($this->json_parsed->filter_params, "coddiretorioged");
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->seek = $this->getObjectElementByProperty($this->json_parsed->filter_params, "seek");
        $vo->datacadastroinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datacadastroinicial");
        $vo->datacadastrofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datacadastrofinal");
        $vo->datavencimentoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datavencimentoinicial");
        $vo->datavencimentofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "datavencimentofinal");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";

        $model = new ArquivosGed();
        $model->listToReportArquivosGed($vo);

        $dados = array();

        $colunas = new ListaDeColunas([
            new Coluna("proprietario", "Proprietário"),
            new Coluna("diretorioged", "Diretório"),
            new Coluna("titulo", "Título Arquivos"),
            new Coluna("codarquivoged", "Nº Arquivo", Coluna::$NUMERICO),
            new Coluna("datacadastro", "Cadastro"),
            new Coluna("datavencimento", "Vencimento"),
        ]);

        foreach ($model->result as $i => $item) {
            array_push($dados, [
                new Celula("proprietario", $item->proprietario),
                new Celula("diretorioged", $item->diretorioged),
                new Celula("titulo", $item->titulo),
                new Celula("codarquivoged", $item->codarquivoged),
                new Celula("datacadastro", $this->formataDatas($item->datacadastro)),
                new Celula("datavencimento", $this->formataDatas($item->datavencimento)),
            ]);
        }

        $totais = array();

        $gerador = new GeradorDeRelatorio("Relatório de Arquivos GED", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Arquivos GED", "Relatório de Arquivos GED", $vo->orientacao, $vo->codloja);
        return $this->printReport($response, $gerador->gerar());

    }

    public function pedidosDeCompra($request, $response)
    {
        $this->initApiValidations($request, $response);

        $vo = new PedidoComprasVO();
        $vo->codloja = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codloja");
        $vo->codfornecedor = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codfornecedor");
        $vo->codcadastro = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codcadastro");
        $vo->codetapapedidocompra = $this->getObjectElementByProperty($this->json_parsed->filter_params, "codetapapedidocompra");
        $vo->dataemissaoinicial = $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataemissaoinicial");
        $vo->dataemissaofinal = $this->getObjectElementByProperty($this->json_parsed->filter_params, "dataemissaofinal");
        $vo->orientacao = ($this->getObjectElementByProperty($this->json_parsed->filter_params, "orientacao") == 1) ? "P" : "L";

        $model = new PedidoCompras();
        $model->listToReport($vo);

        $dados = [];

        $colunas = new ListaDeColunas(
            [
                new Coluna("codpedidocompra", "Código"),
                new Coluna("referencia", "Referência"),
                new Coluna("cliente", "Cliente"),
                new Coluna("etapa", "Etapa"),
                new Coluna("fornecedor", "Fornecedor"),
                new Coluna("dataemissao", "Emissão", Coluna::$DATA),
                new Coluna("valorfinal", "Total {$this->getCurrencyPrefix()}", Coluna::$MONETARIO),
            ]
        );

        $valorfinal = 0;

        foreach ($model->result as $i => $item) {
            $valorfinal += $item->valorfinal;

            array_push($dados, array(
                new Celula("codpedidocompra", $item->codpedidocompra),
                new Celula("referencia", $item->referencia),
                new Celula("cliente", $item->cliente),
                new Celula("etapa", $item->etapa),
                new Celula("fornecedor", $item->fornecedor),
                new Celula("dataemissao", $item->dataemissao),
                new Celula("valorfinal", $item->valorfinal),
            ));
        }

        $totais = array(
            new Celula("Total", $this->getCurrencyFormat($valorfinal)),
        );

        $gerador = new GeradorDeRelatorio("Relatório de Pedidos de Compra", $dados, $colunas, $totais, "Todo", "Todos", "Relatório de Pedidos de Compra.", "relatório Pedidos", $vo->orientacao, $vo->codloja);

        return $this->printReport($response, $gerador->gerar());
    }

}
