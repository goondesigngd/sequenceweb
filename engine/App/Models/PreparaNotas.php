<?php

////////////////////////////////////////////////////
// PreparaNotas - Classe de conversão de pedido de
// vendas ou compras em notas fiscais sejam nfe, nfse
//
// Copyright (C) Goon Design and Technology
//
////////////////////////////////////////////////////

/**
 * @package PreparaNotas
 * @author Rodrigo Werlin de Oliveira
 * @copyright 2016 - 2016 Rodrigo Werlin
 */

class PreparaNotas extends ADAO
{

    public function inserirDadosAMF(PreparaNotasVO $dados)
    {

        // try {

        $dados->finalidade = 1;

        // ***************************************************************************
        // ************** PRE VALIDACOES **************************
        // ***************************************************************************

        $this->mandatoryProp($dados, array('codserienota', 'proximanota', 'codloja', 'codcliente', 'finalidade', 'itenspedido'));

        //$seriesnotas = $this->row("seriesnotas", "codserienota", $dados->codserienota);

        if ($dados->finalidade == 1) {

            // ***************************************************************************
            // ************** PROCESSOS REALIZADOS NESTE METODO **************************
            // ***************************************************************************
            // AUTOR: RODRIGO WERLIN
            // DATA INICIO: 15/05/2016
            // PROCEDIMENTOS CONTIDOS NESTE MÉTODO
            // LISTA CLIENTE
            // LISTA PEDIDO
            // LISTA FATURAMENTO
            // LISTA ITENS DOS PEDIDO
            // LISTA PES DOS ITENS DOS PEDIDO
            // LISTA COPIAR ITENS DOS PEDIDOS PARA OS ITENS DO FATURAMENTO
            // LISTA MUNICIPIO DA PRESTAÇÃO DO SERVIÇO
            // VERIFICA SE É NOTA DE ENTRADA OU NOTA DE SAÍDA
            // EFETUAR CALCULO DE IMPOSTOS PARA APLICAR NOS ITENS DO FATURAMENTO (já virá pronto do pedido)
            // TROCA PROXIMO NUMERO DA SERIE
            // MOVIMENTO DE ESTOQUE
            // PREPARAR XML DE NOTAS PARA SPED
            // ***************************************************************************

            //********************************************
            //**** INICIA CONTROLE DE TRANSAÇÃO COM O BANCO
            //********************************************
            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            //********************************************
            //**** INICIA ENCAPSULAMENTO DOS VALORES DO FATURAMENTO
            //********************************************
            $faturamentosVO = new FaturamentosVO();
            $faturamentosVO->codserienota = $dados->codserienota;
            $faturamentosVO->numeronf = $dados->proximanota;
            $faturamentosVO->codcliente = $dados->codcliente;
            $faturamentosVO->codloja = $dados->codloja;
            $faturamentosVO->ambientenfe = $dados->ambiente;

            //********************************************
            //**** LISTA SERIE OBTEM O PROXIMO NUMERO
            //********************************************
            $seriesNotasVO = new SeriesNotasVO();
            $seriesNotasVO->codserienota = $faturamentosVO->codserienota;

            $pedidoVendasVO = new PedidoVendasVO();
            $pedidoVendasVO->codcliente = $faturamentosVO->codcliente;

            $seriesNotas = new SeriesNotas();
            $seriesNotas->listarDadosAMF($seriesNotasVO);

            $faturamentosVO->serie = $seriesNotas->get("numserie");
            $faturamentosVO->modelo = $seriesNotas->get("modelonf");

            $this->mandatoryProp($faturamentosVO, array('serie'), "Não foi informado série para gerar nota.");

            $loja = $this->queryManager->getRowByKey("lojas", "codloja", $dados->codloja);

            $arrTempItensNota = array();

            //*************************************************
            //****     INICIO TRATAMENTO LOOOP DE ITENS DO PEDIDO
            //*************************************************
            for ($i = 0; $i < getCounter($dados->itenspedido); $i++) {

                $produtosPedidoVendasVO = new ProdutosPedidoVendasVO();
                $produtosPedidoVendasVO->codprodutopedidovenda = $dados->itenspedido[$i];

                $produtosPedidoVendas = new ProdutosPedidoVendas();
                $produtosPedidoVendas->listarDadosAMF($produtosPedidoVendasVO);

                // valida informaçoes do pedido
                // se o cliente do pedido é o da tela de preparar notas

                $pedidoVendasVO->codpedidovenda = $produtosPedidoVendas->get("codpedidovenda");

                $pedidoVendas = new PedidoVendas();
                $pedidoVendas->listarDadosAMF($pedidoVendasVO);

                if (getCounter($pedidoVendas->result) == 0) {
                    throw new SequenceException("Sem pedido localizado");
                }

                if (getCounter($pedidoVendas->result[0]) > 0 && ($pedidoVendas->get("codcliente") != $faturamentosVO->codcliente)) {
                    throw new SequenceException("Cliente do pedido distingue do informado na tela de preparo");
                }

                //throw new SequenceException($pedidoVendas -> getItemNew("emissao"));

                //********************************************
                //**** INICIA ENCAPSULAMENTO DAS PROPRIEDADE DO
                //**** CABECALHO DA NOTA
                //********************************************
                /* pega endereco do ultimo item do pedido*/
                $faturamentosVO->codloja = $pedidoVendas->getItemNew("codloja");
                $faturamentosVO->codendereco = $pedidoVendas->getItemNew("codendereco");
                $faturamentosVO->dataemissao = $this->setQuotationMarkToDb($pedidoVendas->getItemNew("emissao"));
                $faturamentosVO->codtransportadora = $pedidoVendas->get("codtransportadora");
                $faturamentosVO->codestadotransportadora = $pedidoVendas->get("codestadotransportadora");
                $faturamentosVO->enderecotransportadora = $pedidoVendas->get("enderecotransportadora");
                $faturamentosVO->codcidadetransportadora = $pedidoVendas->get("codcidadetransportadora");
                $faturamentosVO->cnpjtransportadora = $pedidoVendas->get("cnpjtransportadora");
                $faturamentosVO->ietransportadora = $pedidoVendas->get("ietransportadora");
                $faturamentosVO->placatransporte = $pedidoVendas->get("placatransporte");
                $faturamentosVO->codestadotransporte = $pedidoVendas->get("codestadotransporte");
                $faturamentosVO->tipofrete = $pedidoVendas->get("tipofrete");
                $faturamentosVO->volumemercadoria = $pedidoVendas->get("volumemercadoria");
                $faturamentosVO->pesobrutomercadoria = $pedidoVendas->get("pesobrutomercadoria");
                $faturamentosVO->pesoliquidomercadoria = $pedidoVendas->get("pesoliquidomercadoria");
                $faturamentosVO->numeromercadoria = $pedidoVendas->get("numeromercadoria");
                $faturamentosVO->especiemercadoria = $pedidoVendas->get("especiemercadoria");
                $faturamentosVO->marcamercadoria = $pedidoVendas->get("marcamercadoria");
                $faturamentosVO->finalidadeemissao = $pedidoVendasVO->tipopedido;
                $faturamentosVO->codfinanceira = $pedidoVendas->get("codfinanceira");
                $faturamentosVO->codcondicaofinanceira = $pedidoVendas->get("codcondicaofinanceira");
                $faturamentosVO->codportador = $pedidoVendas->get("codportador");
                $faturamentosVO->parcela = $pedidoVendas->get("parcela");
                $faturamentosVO->valorentrada = $pedidoVendas->get("valorentrada");
                $faturamentosVO->codcolaborador = $pedidoVendas->get("codcolaborador");
                $faturamentosVO->fixaparcela = $pedidoVendas->get("fixaparcela");
                $faturamentosVO->primeirovencimento = $this->setQuotationMarkToDb($pedidoVendas->get("primeirovencimento"));
                $faturamentosVO->avista = $pedidoVendas->get("avista");
                //$faturamentosVO -> valortotalproduto = $pedidoVendas -> result[0] -> valortotal;
                //$faturamentosVO -> valortotalnota = $pedidoVendas -> result[0] -> valortotal;

                // informaçoes complementares da nota;
                $faturamentosVO->dadosadicionais = "";

                if ($loja->getItem("crt") == 1) {
                    //$faturamentosVO->dadosadicionais = "Documento emitido por me ou epp optante pelo simples nacional. Não gera direito a crédito fiscal de icms, de iss e de ipi. ";
                }

                $faturamentosVO->dadosadicionais .= $pedidoVendas->get("observacoes") . " ";
                $faturamentosVO->dadosadicionais .= $pedidoVendas->get("dadosadicionais") . " ";

                //throw new SequenceException($faturamentosVO->dadosadicionais);

                //**********************************************************
                //**** VERIFICAÇÃO DE IMPOSTOS DO ITEM
                //**********************************************************
                $pesVO = new PesVO();
                $pesVO->codpes = $produtosPedidoVendas->get("codpes");

                $pes = new Pes();
                $pes->getPesByCod($pesVO);

                if (getCounter($pes->result) == 0) {
                    throw new SequenceException("Nao houve retorno da PES ou nao foi informado PES nos itens.");
                }

                $faturamentosVO->naturezaoperacao = $pes->get("textopadrao");
                $faturamentosVO->dadosadicionais .= $this->validRetext($faturamentosVO->dadosadicionais, $pes->get("observacao"));

                //********************************************
                //**** INICIA ENCAPSULAMENTO ITENS DA NOTA
                //********************************************
                $produtosFaturamentosVO = new ProdutosFaturamentosVO();
                $produtosFaturamentosVO->codproduto = $produtosPedidoVendas->get("codproduto");
                $produtosFaturamentosVO->item = $produtosPedidoVendas->get("item");
                $produtosFaturamentosVO->codpedidovenda = $produtosPedidoVendas->get("codpedidovenda");
                $produtosFaturamentosVO->descricaoauxiliar = $produtosPedidoVendas->get("descricaoauxiliar");
                $produtosFaturamentosVO->descricaocomplementar = $produtosPedidoVendas->get("descricaocomplementar");
                $produtosFaturamentosVO->referencia = $produtosPedidoVendas->get("referencia");
                $produtosFaturamentosVO->codncm = $produtosPedidoVendas->get("codncm");
                // impostos e calculos do item da nota
                $produtosFaturamentosVO->codpes = $produtosPedidoVendas->get("codpes");
                $produtosFaturamentosVO->codcfop = $produtosPedidoVendas->get("codcfop");

                $produtosFaturamentosVO->quantidade = $produtosPedidoVendas->get("quantidade");
                $produtosFaturamentosVO->valorunitario = $produtosPedidoVendas->get("valorunitario");
                $produtosFaturamentosVO->valortotal = $produtosPedidoVendas->get("valortotal");

                // ICMS
                $produtosFaturamentosVO->baseicms = $produtosPedidoVendas->get("baseicms");
                $produtosFaturamentosVO->percicms = $produtosPedidoVendas->get("percicms");
                $produtosFaturamentosVO->valoricms = $produtosPedidoVendas->get("valoricms");

                // IPI
                $produtosFaturamentosVO->percipi = $produtosPedidoVendas->get("percipi");
                $produtosFaturamentosVO->vbcipi = $produtosPedidoVendas->get("baseipi");
                $produtosFaturamentosVO->valoripi = $produtosPedidoVendas->get("valoripi");

                // OUTROS
                $produtosFaturamentosVO->valorfrete = $produtosPedidoVendas->get("valorfrete");
                $produtosFaturamentosVO->percdesconto = $produtosPedidoVendas->get("percdesconto");
                $produtosFaturamentosVO->valordesconto = $produtosPedidoVendas->get("valordesconto");
                $produtosFaturamentosVO->valordespesa = $produtosPedidoVendas->get("valordespesa");
                $produtosFaturamentosVO->valorseguro = $produtosPedidoVendas->get("valorseguro");

                $produtosFaturamentosVO->valortotalfinal = $produtosPedidoVendas->get("valortotalfinal");
                $produtosFaturamentosVO->valortotalcomdesconto = $produtosPedidoVendas->get("valortotalcomdesconto");

                //dd($produtosFaturamentosVO);

                if (empty($produtosFaturamentosVO->quantidade)) {
                    throw new SequenceException("Item {$produtosFaturamentosVO->item} do pedido sem quantidade.");
                }

                if (empty($produtosFaturamentosVO->valorunitario)) {
                    throw new SequenceException("Item {$produtosFaturamentosVO->item} do pedido sem valor unitário.");
                }

                if (empty($produtosFaturamentosVO->valortotalfinal)) {
                    throw new SequenceException("Item {$produtosFaturamentosVO->item} do pedido sem valor total final.");
                }

                if (empty($produtosFaturamentosVO->valortotalcomdesconto)) {
                    throw new SequenceException("Item {$produtosFaturamentosVO->item} do pedido sem valor total com desconto.");
                }

                if (empty($produtosFaturamentosVO->valortotal)) {
                    throw new SequenceException("Item {$produtosFaturamentosVO->item} do pedido sem valor total.");
                }

                $produto = $this->queryManager->getRowByKey("produtos", "codproduto", $produtosFaturamentosVO->codproduto);

                // TRIBUTACOES
                if ($seriesNotas->get("tipo") == SeriesNotas::TIPO_NFE) {
                    $produtosFaturamentosVO->orig = $produto->getItem("origem", false);
                    $produtosFaturamentosVO->modbc = $produto->getItem("modbc", false);
                }

                $produtosFaturamentosVO->cst = (empty($produtosPedidoVendas->get("cst")) ? $loja->getItem("cst") : $produtosPedidoVendas->get("cst"));
                $produtosFaturamentosVO->cenq = $loja->getItem("celipi");
                $produtosFaturamentosVO->cstipi = $loja->getItem("cstipi");
                $produtosFaturamentosVO->cstpis = $loja->getItem("cstpis");
                $produtosFaturamentosVO->cstcofins = $loja->getItem("cstcofins");

                //**********************************************************
                //**** VALIDAÇÕES  DE ITENS QUE PODEM ENCERRAR O PROCESSO
                //**********************************************************
                if ($produtosFaturamentosVO->codpedidovenda == 0) {
                    throw new SequenceException("Código do pedido de vendas nao informado");
                }

                // preenche os totais da nota mediante a itens dos pedidos
                //$faturamentosVO -> valoricms += $produtosFaturamentosVO -> valoricms;
                //$faturamentosVO -> valortotalipi += $produtosFaturamentosVO -> valoripi;
                //$faturamentosVO -> valortotalnota += $produtosFaturamentosVO -> valortotal;
                //$faturamentosVO -> valorbasecalculoicms += $produtosFaturamentosVO -> baseicms;
                //$faturamentosVO -> valordesconto += $produtosFaturamentosVO -> valordesconto;
                //$faturamentosVO -> valorfrete += $produtosFaturamentosVO -> valorfrete;
                //$faturamentosVO -> valoricmssub += 0;
                array_push($arrTempItensNota, $produtosFaturamentosVO);

            }
            //********************************************
            //**** TRATAMENTO DOS DADOS DAS FATURAS
            //********************************************
            $arrTempTitulosNota = array();
            if ($this->getBoolean($dados->gerarcontasreceber)) {

                $parcelasOrcamentoVO = new ParcelasOrcamentoVO();
                $parcelasOrcamentoVO->codpedidovenda = $pedidoVendasVO->codpedidovenda;

                if (empty($parcelasOrcamentoVO->codpedidovenda)) {
                    throw new SequenceException("Não localizado a série para informar na fatura");
                }

                $parcelasOrcamento = new ParcelasOrcamento();
                $parcelasOrcamento->listaParcelaToFaturas($parcelasOrcamentoVO);

                for ($i = 0; $i < getCounter($parcelasOrcamento->result); $i++) {

                    $parcelasOrcamentoVO = new ParcelasOrcamentoVO();
                    $parcelasOrcamentoVO->codportador = $parcelasOrcamento->result[$i]->codportador;
                    //$parcelasOrcamentoVO -> codorcamento = $parcelasOrcamento -> result[$i] -> codorcamento;
                    $parcelasOrcamentoVO->numeroparcela = $parcelasOrcamento->result[$i]->numeroparcela;
                    $parcelasOrcamentoVO->vencimento = $this->setQuotationMarkToDb($parcelasOrcamento->result[$i]->vencimento);
                    $parcelasOrcamentoVO->descricao = $parcelasOrcamento->result[$i]->valorparcela;
                    $parcelasOrcamentoVO->valorparcela = $parcelasOrcamento->result[$i]->valorparcela;

                    array_push($arrTempTitulosNota, $parcelasOrcamentoVO);
                }
            }

            //throw new Exception(serialize($arrTempTitulosNota));

            //*************************************************
            //****  RESGATA DADOS DE CONTATO DO CLIENTE
            //*************************************************
            if (empty($faturamentosVO->emailenvio)) {

                $formasContatosVO = new FormasContatosVO();
                $formasContatosVO->codcadastro = $faturamentosVO->codcliente;

                $formasContatos = new FormasContatos();
                $formasContatos->listarDadosAMF($formasContatosVO);

                $faturamentosVO->emailenvio = "";

                // procura no nfe
                for ($iMail = 0; $iMail < $formasContatos->countResults; $iMail++) {

                    $email_contact = "";

                    if (!empty($formasContatos->getItem($iMail, "emailnfe"))) {
                        $email_contact = $formasContatos->getItem($iMail, "emailnfe");
                    }

                    if (!empty($email_contact)) {

                        if ($this->validaMailPadrao($email_contact)) {
                            //$faturamentosVO->emailenvio .= trim(strtolower($email_contact)) . ";";
                            $faturamentosVO->emailenvio = trim(strtolower($email_contact));
                            break;
                        }

                    }

                }

                if (empty($faturamentosVO->emailenvio)) {

                    // procura no contato se não houver email de nfe
                    for ($iMail = 0; $iMail < $formasContatos->countResults; $iMail++) {

                        $email_contact = "";

                        if (!empty($formasContatos->getItem($iMail, "email"))) {
                            $email_contact = $formasContatos->getItem($iMail, "email");
                        }

                        if (!empty($email_contact)) {

                            if ($this->validaMailPadrao($email_contact)) {
                                //$faturamentosVO->emailenvio .= trim(strtolower($email_contact)) . ";";
                                $faturamentosVO->emailenvio = trim(strtolower($email_contact));
                                break;
                            }

                        }

                    }
                }

                //$faturamentosVO->emailenvio = substr($faturamentosVO->emailenvio, 0, strlen($faturamentosVO->emailenvio) - 1);

            }

            //$faturamentosVO->ambientenfe = $this->getValParamForceFalse("ambientenfe", true);
            $faturamentosVO->tiponota = 2;
            $faturamentosVO->finalidadeemissao = 2;
            //********************************************
            //**** INSERE DADOS NO FATURAMENTO
            //********************************************
            $faturamentos = new Faturamentos();
            $faturamentos->insertNewNota($faturamentosVO, $arrTempItensNota, $arrTempTitulosNota);

            //********************************************
            //**** INTEGRAÇAO COM O MODULO SPED NFE
            //********************************************

            $spedNfeVO = new SpedNfeVO();
            $spedNfeVO->codfaturamento = $faturamentosVO->codfaturamento;
            $spedNfeVO->codloja = $faturamentosVO->codloja;
            $spedNfeVO->datacriacao = $this->setQuotationMarkToDb($this->getCurrentDate());
            $spedNfeVO->horacriacao = $this->setQuotationMarkToDb($this->getCurrentTime());
            $spedNfeVO->numeronf = $faturamentosVO->numeronf;
            $spedNfeVO->serie = $faturamentosVO->serie;
            $spedNfeVO->modelo = $faturamentosVO->modelo;
            $spedNfeVO->ambiente = $faturamentosVO->ambientenfe;
            $spedNfeVO->autorizatransmissao = $this->getBoolean($dados->transmitir);
            $spedNfeVO->emaildest = $faturamentosVO->emailenvio;

            //dd($spedNfeVO->autorizatransmissao);

            switch ($seriesNotas->get("tipo")) {
                case SeriesNotas::TIPO_NFE:
                    $spedNfeVO->operacaofiscal = SpedNfe::OPERACAO_FISCAL_NFE;
                    break;
                case SeriesNotas::TIPO_NFSE:
                    $spedNfeVO->operacaofiscal = SpedNfe::OPERACAO_FISCAL_NFSE;
                    break;
            }

            $spedNfe = new SpedNfe();
            $spedNfe->insertNewSped($spedNfeVO);

            //********************************************
            //**** CONFIRMA ALTERAÇÕES DOS DADOS NO BANCO
            //********************************************
            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            //********************************************
            //**** AUTOMATIZAÇÃO DO PROCESSO DE TRANSMISSÃO.
            //********************************************
            if ($spedNfeVO->autorizatransmissao) {

                //dd('transmite');
                // try {
                $recursosSpedNfe = new RecursosSpedNfe();
                $recursosSpedNfe->automatizarTransmissao();
                // } catch (SequenceException $e) {
                // ver ver erros nas mensagens do SPED
                //throw new Exception($e->getMessage());
                // }
            }

        }

        // havendo transmissão em runtime
        if ($spedNfeVO->autorizatransmissao) {

            // consulta tabela de mensagens de notas
            $mensagensSpedNfeVO = new MensagensSpedNfeVO();
            $mensagensSpedNfeVO->codspednfe = $spedNfe->codspednfe;

            $mensagensSpedNfe = new MensagensSpedNfe();
            $mensagensSpedNfe->listLastMsg($mensagensSpedNfeVO);

            if (getCounter($mensagensSpedNfe->result) > 0) {
                return "NF:" . $mensagensSpedNfe->get("numeronf") . " Série:" . $mensagensSpedNfe->get("serie") . " Mensagem:" . $mensagensSpedNfe->get("motivo");
            }
        }

        return "Retorno de transmissão não identificado, consulte as mensagens do SPED.";

    }

}
