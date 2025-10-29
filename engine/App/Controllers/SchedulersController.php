<?php

use Slim\Http\Request;
use Slim\Http\Response;

class SchedulersController extends Controller
{

    /**
     * Metodo responsavel pelo scheduler de transmitir nota
     */
    public function processaSpedNfe(Request $request, Response $response)
    {

        $this->addMeta("proc_name", "Sped NFE");
        $this->addMeta("title", "processa NFE");

        return $this->getView((new Schedulers())->processaSpedNfe());

    }

    /**
     * Metodo responsavel pelo scheduler de newsletters
     */
    public function processaNewsletters(Request $request, Response $response)
    {

        $this->addMeta("proc_name", "Executando envio de newsletters");
        return $this->getView((new Schedulers())->processaNewsletters());

    }

    /**
     * Metodo responsavel pelo scheduler de envio de notificacoes
     */
    public function processaNotifications(Request $request, Response $response)
    {
        $this->addMeta("proc_name", "Executando envio de Notificações.");
        return $this->getView((new Schedulers())->processaNotifications());

    }

    public function protocolarDocumentosAssinatura(Request $request, Response $response)
    {
        $this->addMeta("proc_name", "Protocolar Documentos para Assinatura.");
        return $this->getView((new Schedulers())->protocolarDocumentosAssinatura());

    }

    /**
     * Metodo responsavel pelo scheduler de coleta de dados
     */
    public function processaDados(Request $request, Response $response)
    {
        $this->addMeta("proc_name", "Executando processo de dados");
        return $this->getView((new Schedulers())->processaDados());

    }

    /**
     * Metodo responsavel por construír newsletters comerciais
     */
    public function diretivasConversoes(Request $request, Response $response)
    {
        $this->addMeta("proc_name", "Executando diretivas de conversão");

        return $this->getView((new Schedulers())->diretivasConversoes());

    }

    /**
     * Metodo responsavel pelo scheduler de backups do banco de dados
     */
    public function processaBackups(Request $request, Response $response)
    {

        $this->addMeta("proc_name", "Processando backup do sistema");
        return $this->getView((new Schedulers())->processaBackups());

    }

    /**
     * Metodo responsavel pelo scheduler de newsletters
     */
    public function processaProdMarketPlaces(Request $request, Response $response)
    {

        $this->addMeta("proc_name", "Executando sincronização dos produtos do Market Places");
        return $this->getView((new Schedulers())->synchronizeProdMarketPlaces());

    }

    /**
     *
     */
    public function processaProdMarketPlacesToWorkers(Request $request, Response $response)
    {

        $this->addMeta("proc_name", "Executando envios de produtos do Market Places para workers");
        return $this->getView((new Schedulers())->synchronizeProdMarketPlacesToWorkers());

    }

    /**
     *
     */
    public function processaWorkerProdMarketPlaces(Request $request, Response $response)
    {

        $this->addMeta("proc_name", "Executando processamento do lote dentro da worker");
        return $this->getView((new Schedulers())->synchronizeProdMarketPlacesInWorkers());

    }

    /**
     * Verifica o estoque mínimo dos produtos (nível secundário - empresa) e notifica os produtos com estoque abaixo ou igual ao estoque mínimo
     */
    public function verificaEstoqueMinimoProdutosCliente(Request $request, Response $response)
    {
        $this->addMeta("proc_name", "Executando verificação de estoque mínimo de produtos do cliente");

        return $this->getView((new Schedulers())->verificaEstoqueMinimoProdutosCliente());

    }

    /**
     * Metodo responsavel pelo scheduler de newsletters
     */
    public function importarEstoqueFromGateways(Request $request, Response $response)
    {

        $this->addMeta("proc_name", "Executando importação de gateways para pedido de vendas");
        return $this->getView((new Schedulers())->importarEstoqueFromGateways());

    }

    /**
     * Metodo responsavel pelo scheduler de newsletters
     */
    public function importarGatewaysPedidoVendas(Request $request, Response $response)
    {

        $this->addMeta("proc_name", "Executando importação de gateways para pedido de vendas");
        return $this->getView((new Schedulers())->importarGatewaysPedidoVendas());

    }

    /**
     * Metodo responsavel pelo scheduler de newsletters
     */
    public function importarGatewaysFaturamento(Request $request, Response $response)
    {

        $this->addMeta("proc_name", "Executando importação de gateways para faturamento");
        return $this->getView((new Schedulers())->importarGatewaysFaturamento());

    }

    /**
     * Metodo responsavel pelo scheduler de newsletters
     */
    public function demembrarPedidoVendas(Request $request, Response $response)
    {

        $this->addMeta("proc_name", "Executando importação de gateways para pedido de vendas");
        return $this->getView((new Schedulers())->demembrarPedidoVendas());

    }

    /**
     * Metodo responsavel pelo scheduler de newsletters
     */
    public function gerarBoletosAntecipados(Request $request, Response $response)
    {

        $this->addMeta("proc_name", "Executando geração de boletos antecipados.");
        return $this->getView((new Schedulers())->gerarBoletosAntecipados());

    }

    public function executarFuncaoUsuario(Request $request, Response $response, $args)
    {

        $this->addMeta("proc_name", "Executando funcão do usuário.");
        return $this->getView((new Schedulers())->executarFuncaoUsuario($request->getParam("funcname")));

    }

    public function getView($msg)
    {
        return view("schedulers-report", array("msg" => $msg, "meta" => $this->getMeta()));
    }

}
