<?php

/**
 * Lista de rotas para todos os servicos utilizados
 * Ex: https://www.slimframework.com/
 */

/**
 * Rota inicial, login
 */

$app->get("/test", function () {
    return "Hello Word";
})->setName("test-name");

// Exemplo de Utilização de Rotas Nomeadas
// $app -> get("/test/{name}/{idade}", function($request, $response, $args) {
//     return "Hello World - " . $args["name"] . " - " . $args["idade"];
// })->setName("test-name");
// Chamada na View: get_route('test-name', ['name' => 'Eduardo', 'idade' => 22])

$app->get("/", function () use ($app) {

    //return $app->getContainer()->get('router')->pathFor("test-name");
    return view('wellcome', array("meta" => array("title" => "Sequence")));
});

$app->get("/login", "LoginController:form");
$app->get("/logout", "LoginController:logout")->setName("logout");
$app->post("/authentication", "LoginController:auth");

$app->get("/endline", function () {
    return view("end-line", array("meta" => array("title" => "Sequence")));
})->setName("endline");

$app->get("/gerar-codigo-barras[/{codigoBarras}]", "ProdutosController:gerarCodigoDeBarras");

// Endpoint Marketplace Notification
$app->post("/marketplaces/{lg}/{codloja}/{codgatewaymarketplace}", "PedidoVendasController:marketplaceNotification")->setName("notifyMP");

// autenticação market place (mercado livre)
$app->get("/mp-auth/{lg}/{codloja}", "GatewayMarketplaceController:authMP")->setName("authMP");

$app->get("/get-image/{lg}/{id}[/{name}]", "ImagemController:img")->setName("publicImage");

// Obtem a files que retorna arquivo mimed (para o sequence)
$app->get("/get-file/{lg}/{id}", "FileController:fileReady");

$app->group('/sped/{lg}/{operacaofiscal}', function () {

    $this->get("/print/{chave}", "SpedNfeController:printNf")->setName("printNf");
    $this->get("/xml/{chave}", "SpedNfeController:getXml")->setName("xmlNf");

});

//Teste Reports
$app->group('/reports/', function () {

    /** Temporário para o sequence */
    $this->any("RelClientes", "ReportsController:customer");
    $this->any("RelClientesIndicacao", "ReportsController:customerIndications");
    $this->any("RelAniversariantes", "ReportsController:customerBirthday");
    $this->any("RelClientesProfissao", "ReportsController:customerOccupations");
    $this->any("RelContasPagar", "ReportsController:billsPay");
    $this->any("RelContasReceber", "ReportsController:billsReceive");
    $this->any("RelFluxoCaixa", "ReportsController:cashFlow");
    $this->any("RelFluxoCaixaHorizontal", "ReportsController:horizontalCashFlow");
    $this->any("RelFluxoCaixaHorizontalFornec", "ReportsController:horizontalCashFlowSupplier");
    $this->any("RelAgendamentosProjetos", "ReportsController:schedule");
    $this->any("RelItensAmbienteProjeto", "ReportsController:projects");
    $this->any("RelLivroCaixa", "ReportsController:cashBook");
    $this->any("RelGrupoProdutos1", "ReportsController:productsGroup1");
    $this->any("RelGruposRelacionados", "ReportsController:relatedProductsGroup");
    $this->any("RelCatalogoProdutos", "ReportsController:catalog");
    $this->any("RelPlanoContas", "ReportsController:accountPlanning");
    $this->any("RelProdutos", "ReportsController:products");
    $this->any("RelComissoesGeradasOS", "ReportsController:commissionsGeneratedServiceOrders");
    $this->any("RelEtiquetaExpedicaoPV", "ReportsController:printShippingLabel");
    $this->any("RelPedidoVendas", "ReportsController:salesOrder");
    $this->any("RelImprimePedidoVenda", "ReportsController:printSalesOrder");
    $this->any("RelImprimeCartaoAgradecimento", "ReportsController:printSalesOrderThanks");

    $this->any("clientes", "ReportsController:customer");
    $this->any("clientes-indicacao", "ReportsController:customerIndications");
    $this->any("clientes-aniversariantes", "ReportsController:customerBirthday");
    $this->any("clientes-profissoes", "ReportsController:customerOccupations");
    $this->any("contas-pagar", "ReportsController:billsPay");
    $this->any("contas-receber", "ReportsController:billsReceive");
    $this->any("fluxo-caixa", "ReportsController:cashFlow");
    $this->any("fluxo-caixa-horizontal", "ReportsController:horizontalCashFlow");
    $this->any("fluxo-caixa-horizontal-fornecedor", "ReportsController:horizontalCashFlowSupplier");
    $this->any("dre", "ReportsController:dre");
    $this->any("agendamentos", "ReportsController:schedule");
    $this->any("projetos", "ReportsController:projects");
    $this->any("livro-caixa", "ReportsController:cashBook");
    $this->any("catalogo", "ReportsController:catalog");

    $this->get("catalogo/{lg}/{codloja}", "ReportsController:catalog");
    $this->any("plano-contas", "ReportsController:accountPlanning");

});

/***************************************************
 ***************************************************
 * ROTAS PARA USO DO SEQUENCE FLASH/SWF
 ***************************************************/
$app->group('/swf/', function () {

    // upload de imagens
    $this->post("image-upload", "ImagemController:upload");

    // Obtem a imagem que retorna arquivo mimed (para o sequence)
    $this->get("get-image/{lg}/{id}[/{dm}/{tm}]", "ImagemController:img");

    // Upload de files
    $this->post("file-upload", "FileController:upload");

    // Obtem a files que retorna arquivo mimed (para o sequence)
    $this->get("get-file/{lg}/{id}", "FileController:fileReady");

    // obtem backup do sistema
    $this->get("get-backup/{lg}/{backup}", "BackupManagerController:download");

    $this->post("upload-emails", "EmailsController:uploadEmailFile");

    // Obtem a files que retorna arquivo mimed (para o sequence)
    $this->get("get-icons/{lg}/{icon}", "FileController:iconReady");

    // Obtem o excel de regras de frete
    $this->get("get-regras-frete/{lg}/{id}", "RegrasFreteLojaController:getPlan");

    $this->post("upload-regras-frete", "RegrasFreteLojaController:setPlan");

    // Obtem produto especifico
    $this->get("get-products/{lg}/{id}", "ProdutosController:getPlan");

    $this->post("upload-products", "ProdutosController:setPlan");

});

/***************************************************
 ***************************************************
 * ROTAS ADMIN USO INTERNO
 * Todas os serviços de admin
 * que passam pelo middleware admin
 ***************************************************/

$app->group('/admin/', function () {

    $this->get("", function () {
        return view('dashboard', array("meta" => array("title" => "Sequence")));
    });

    $this->get("dashboard", function () {
        return view('dashboard', array("meta" => array("title" => "Sequence")));
    });

    /**
     * Resources
     */

    // $this->get("logout", "LoginController:logout");

    /** >>>>>>>>>>>>>>>>>>>>>
     * CONTROLE DE LOJAS
     * <<<<<<<<<<<<<<<<<<<<<<
     */

    $this->post("lojas-data", "LojasController:data");

    /** >>>>>>>>>>>>>>>>>>>>>
     * CONTROLE DE EVENTOS
     * <<<<<<<<<<<<<<<<<<<<<<
     */

    $this->get("eventos", "EventosController:browser");
    $this->get("eventos-form[/{id}]", "EventosController:form");

    /** >>>>>>>>>>>>>>>>>>>>>
     * CONTROLE DE TABELAS GENERICAS
     * <<<<<<<<<<<<<<<<<<<<<<
     */

    $this->get("tabelasgenericas", "TabelasGenericasController:browser");
    $this->get("tabelasgenericas-form[/{id}]", "TabelasGenericasController:form");
    $this->get("tabelasgenericas-tabela/{id}[/{id_evento}]", "TabelasGenericasController:tabelabrowser");
    $this->get("tabelasgenericas-tabela-form/{tab_id}[/{id}]", "TabelasGenericasController:tabelaform");
    $this->post("tabelasgenericas-tabela-action", "TabelasGenericasController:tabelasave");
    $this->post("tabelasgenericas-tabela-trash/{tab_id}", "TabelasGenericasController:tabeladelete");
    $this->get("tabelasgenericas-excel/{tab_id}", "TabelasGenericasController:downloadExcel");
    $this->get("tabelasgenericas-acoes/{tab_id}/action/{act_id}", "TabelasGenericasController:action");
    $this->get("tabelasgenericas-acoes/{tab_id}/action/{act_id}/form/{form_id}", "TabelasGenericasController:action");
    $this->post("tabelasgenericas-data", "TabelasGenericasController:data");
    $this->get("send-checkout/{tab_id}/{tbg_id}", "TabelasGenericasController:sendCheckout");

    /** >>>>>>>>>>>>>>>>>>>>>
     * CONTROLLERS DE CAMPOS DAS TABELAS GENERICAS
     * <<<<<<<<<<<<<<<<<<<<<<
     */
    $this->post("campostabelasgenericas-data", "CamposTabelasGenericasController:data");

    /** >>>>>>>>>>>>>>>>>>>>>
     * CONTROLLERS DE PAGINAS
     * <<<<<<<<<<<<<<<<<<<<<<
     */
    $this->post("paginas-data", "PaginasController:data");

    /** >>>>>>>>>>>>>>>>>>>>>
     * CONTROLE DE PUBLICACOES
     * <<<<<<<<<<<<<<<<<<<<<<
     */

    $this->get("publicacoes", "PublicacoesController:browser");
    $this->get("publicacoes-form[/{id}]", "PublicacoesController:form");
    $this->post("publicacoes-action", "PublicacoesController:save");
    $this->post("publicacoes-trash", "PublicacoesController:delete");
    $this->get("publicacoes-images/{id}", "PublicacoesController:imageList");

    $this->get("categoriaspublicacoes", "CategoriasPublicacoesController:browser");
    $this->get("categoriaspublicacoes-form[/{id}]", "CategoriasPublicacoesController:form");
    $this->post("categoriaspublicacoes-action", "CategoriasPublicacoesController:save");
    $this->post("categoriaspublicacoes-trash", "CategoriasPublicacoesController:delete");

    //$this -> get("mail-json-list", "EmailsController:fetch");
    $this->get("emails", "EmailsController:browser");
    $this->get("emails-form[/{id}]", "EmailsController:form");
    $this->post("emails-action", "EmailsController:save");
    $this->post("emails-trash", "EmailsController:delete");

    //id da imagem e dimenssao a ser trabalhada
    $this->get("image/{id}[/{dm}]", "ImagemController:img");

    // Imagens a serem buscadas por nome de arquivo, ex: rrtyutyi678t6t.jpg
    // Normalmente usado para tabelas genéricas
    $this->get("image-full/{name}[/{dm}]", "ImagemController:imgfull");

    $this->get("image-capa/{id}", "ImagemController:defineCapa");
    $this->get("image-delete/{id}", "ImagemController:delete");
    $this->post("image-upload", "ImagemController:upload");

    /**
     * Rota Foca Interno (apenas com autenticacao)
     */
    $this->get("foca/", "InternalFocaController:browser");

    $this->get("foca/form[/{lg}]", "InternalFocaController:form");

    $this->post("foca/action", "InternalFocaController:save");

})->add(new AuthMiddleware());

/**
 * EMAILS CONTROLLERS
 */
$app->group('/emails', function () {

    $this->get("/subscribe/{lg}[/{email}]", "SubscribeEmailController:subscribe");
    $this->get("/unsubscribe/{lg}/{email}", "SubscribeEmailController:unsubcribe");
    $this->post("/send-subscribe", "SubscribeEmailController:saveSubscribe")->setName("post-mail-subcribe");
    $this->post("/send-unsubscribe", "SubscribeEmailController:saveUnsubscribe")->setName("post-mail-unsubcribe");
    $this->get("/download/{lg}[/{codgrupoemail}]", "EmailsController:downloadExcel");
    //$this -> get("/get-excel-email/{lg}[/{codgrupoemail}]", "EmailsController:downloadExcel");
});

/**
 * EMAILS CONTROLLERS
 */
$app->group('/bounce', function () {

    //https://sequence.sequenceweb.com.br/engine/bounce/check/{ codigo da loja principal}
    $this->post("/check/{lg}", "EmailsController:bounce");

});

$app->group('/forms', function () {

    $this->get("", "SubscribeFormsController:verify");
    $this->get("/", "SubscribeFormsController:verify");
    //$this -> get("checkin/{lg}/{event}", "SubscribeFormsController:verify");
    $this->get("/checkin", "SubscribeFormsController:verify");
    $this->post("/subscribe", "SubscribeFormsController:form");
    $this->get("/subscribe/flow", "SubscribeFormsController:formFlow");
    $this->post("/subscribe/flow/delete/{codtab}", "SubscribeFormsController:removeRelationedRow");
    $this->get("/subscribe/end", "SubscribeFormsController:subscribeEnd");
    $this->post("/send-subscribe", "SubscribeFormsController:saveSubscribe");
    $this->post("/send-subscribe-flow", "SubscribeFormsController:saveSubscribeFlow");
    $this->get("/checkout", "SubscribeFormsController:checkout");
    $this->get("/voucher", "SubscribeFormsController:printVoucher");

    // recepciona notificacoes dos gateways de pagamentos para cadastros
    $this->get("/events-notifications", "SubscribeFormsController:eventNotifications");

    // Normalmente usado para tabelas genéricas
    $this->get("/image-full/{lg}/{name}[/{dm}]", "ImagemController:imgFullPublic")->setName("formImg");

});

/**
 * SERVICOS DO SISTEMA
 */
$app->group("/services", function (\App\Tools\Routes $app) {

    $app->get("/payment-bill/{lg}/{hash}", "ContasReceberController:paymentForm")->setName("paymentForm");

    $app->post("/session-id", "ContasReceberController:getCheckoutSession")->setName("checkoutSession");

    $app->post("/confirm-payment", "ContasReceberController:confirmPayment")->setName("confirmPayment");

//    $app->get("/paymentDone/{lg}/{hash}", "ContasReceberController:paymentDone")->setName("paymentDone");

});

/**
 * Acesso ao cadastro do foca qunado não hovuer arquivo de session
 */
$app->group('/foca', function () {

    $this->get("", "ExternalFocaController:browser");

    $this->get("/generate", "ExternalFocaController:generate");

    $this->get("/form[/{lg}]", "ExternalFocaController:form");

    $this->post("/action", "ExternalFocaController:save");

})->add(new FocaCheckMiddleware());

// Rota newsletters
$app->group('/newsletters', function () {

    // Teste de vizualização de email pelo administrador
    $this->get("/view-test/{lg}/{id}", "NewslettersController:viewTest");

    // Acesso de produção
    $this->get("/view/{lg}/{hash}", "NewslettersController:view");

    // monitoring read mails
    $this->get("/monitor/{lg}/{hash}", "NewslettersController:mailRead");

    // Obtem a imagem que retorna arquivo mimed (para o sequence)
    $this->get("/get-image/{lg}/{id}/{tm}", "ImagemController:img")->setName("publicImageNews");

    $this->get("/check-link/{lg}/{hash}", "NewslettersController:checkAccessLink")->setName("newsCheckLink");

});

/***************************************************
 ***************************************************
 * ROTAS DE SCHEDULERS
 * Todos os serviços vinculados a CRON Tab do cpanel,
 * devem ser inseridos aqui.
 ***************************************************/
$app->group('/schedulers', function () {

    // como usar o crontab com segundos
    //https://rafaelbiriba.com/2010/08/01/crontab-rodando-um-script-a-cada-15-segundos.html

    $this->get("/proc-sped", "SchedulersController:processaSpedNfe");
    $this->get("/proc-newsletters", "SchedulersController:processaNewsletters");
    $this->get("/proc-notifications", "SchedulersController:processaNotifications");
    $this->get("/proc-data", "SchedulersController:processaDados");
    $this->get("/proc-backups", "SchedulersController:processaBackups");
    $this->get("/proc-prod-marketplaces", "SchedulersController:processaProdMarketPlaces");

    // Envia o lote para os workers
    $this->get("/proc-prod-marketplaces-to-workers", "SchedulersController:processaProdMarketPlacesToWorkers");

    // Processsa os registros contidos no worker da instancia (Eduardo OK)
    $this->get("/proc-worker-prod-marketplaces", "SchedulersController:processaWorkerProdMarketPlaces");

    // Criar nova newsletter de produtos, publicacoes, clientes, etc..
    $this->get("/proc-diretivas-conversoes", "SchedulersController:diretivasConversoes");
    $this->get("/proc-verifica-estoque-minimo-produtos-cliente", "SchedulersController:verificaEstoqueMinimoProdutosCliente");

    $this->get("/proc-importa-gateway-pedido-vendas", "SchedulersController:importarGatewaysPedidoVendas");
    $this->get("/proc-importa-gateway-faturamento", "SchedulersController:importarGatewaysFaturamento");
    $this->get("/proc-importa-gateway-estoque", "SchedulersController:importarEstoqueFromGateways");

    $this->get("/proc-desmembra-pedido-vendas", "SchedulersController:demembrarPedidoVendas");
    $this->get("/proc-geracao-boletos-antecipados", "SchedulersController:gerarBoletosAntecipados");

    $this->get("/proc-protocolar-documentos-assinatura", "SchedulersController:protocolarDocumentosAssinatura");
    $this->get("/proc-executa-funcao-usuario", "SchedulersController:executarFuncaoUsuario");

});
