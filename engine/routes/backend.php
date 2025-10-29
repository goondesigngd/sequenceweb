<?php

// Rota de autenticação livre de headers
$app->post("/backend/login", "LoginController:login")->add(new SequenceCompatibleVersionMiddleware());
$app->post("/backend/recuperar-senha", "LoginController:recuperarSenha")->add(new SequenceCompatibleVersionMiddleware());

// Rotas administrativas com exigencia de HEADER por Middleware
$app->group('/backend', function () {

    $this->get("/test", function () {
        return "1";
    });

    $this->group("/alerts", function () {
        $this->get("/{lg}", "AlertsController:get");
    });

    $this->group("/cep", function () {
        $this->get("/{cep}", "EnderecosController:getCEPAddress");
    });

    $this->group('/subscribe-emails', function () {
        $this->get("/{lg}/{email}", "SubscribeEmailController:getEmailSubscribe");
        $this->post("/{lg}", "SubscribeEmailController:saveEmailSubscribe");
    });

    $this->group('/unsubscribe-emails', function () {
        $this->get("/{lg}/{email}", "SubscribeEmailController:getEmailUnsubscribe");
        $this->post("/{lg}", "SubscribeEmailController:saveEmailUnsubscribe");
    });

    $this->group('/dashboard', function () {
        $this->get("/{codusuario}", "DashboardController:getList");
    });

    $this->group('/emails', function () {
        $this->get("", "EmailsController:getList");
        $this->get("/fornewsletter", "EmailsController:getListForNewsletter");
        $this->get("/{id}", "EmailsController:getOne");
        $this->post("", "EmailsController:save");
        $this->put("/{id}", "EmailsController:save");
        $this->delete("/{id}", "EmailsController:remove");
        $this->post("/delete", "EmailsController:removeMulti");
        $this->patch("/ativar", "EmailsController:activateMulti");
        $this->patch("/desativar", "EmailsController:deactivateMulti");
        $this->post("/unsubscribe", "EmailsController:unsubscribe");
        $this->post("/subscribe", "EmailsController:subscribe");
    });

    $this->group('/gruposemails', function () {
        $this->get("", "GrupoEmailsController:getList");
        $this->get("/{id}", "GrupoEmailsController:getOne");
        $this->post("", "GrupoEmailsController:save");
        $this->put("/{id}", "GrupoEmailsController:save");
        $this->delete("/{id}", "GrupoEmailsController:remove");
        $this->post("/delete", "GrupoEmailsController:removeMulti");
        $this->patch("/ativar", "GrupoEmailsController:activateMulti");
        $this->patch("/desativar", "GrupoEmailsController:deactivateMulti");
    });

    $this->group('/motivosunsubscribe', function () {
        $this->get("", "EmailsController:getMotivosUnsubscribe");
    });

    $this->group('/paginas', function () {

        $this->get("", "PaginasController:getList");
        $this->get("/{id}", "PaginasController:getOne");
        $this->post("", "PaginasController:save");
        $this->put("/{id}", "PaginasController:save");
        $this->delete("/{id}", "PaginasController:remove");
        $this->post("/delete", "PaginasController:removeMulti");
        $this->patch("/ativar", "PaginasController:activateMulti");
        $this->patch("/desativar", "PaginasController:deactivateMulti");

    });

    $this->group('/lancamentos', function () {
        $this->get("", "LancamentosController:getList");
        $this->get("/{id}", "LancamentosController:getOne");
        $this->post("", "LancamentosController:save");
        $this->put("/{id}", "LancamentosController:save");
        $this->delete("/{id}", "LancamentosController:remove");
        $this->post("/delete", "LancamentosController:removeMulti");
        $this->patch("/ativar", "LancamentosController:activateMulti");
        $this->patch("/desativar", "LancamentosController:deactivateMulti");
    });

    $this->group('/planocontas', function () {

        $this->get("", "PlanoContasController:getList");
        $this->get("/{id}", "PlanoContasController:getOne");
        $this->post("", "PlanoContasController:save");
        $this->put("/{id}", "PlanoContasController:save");
        $this->delete("/{id}", "PlanoContasController:remove");
        $this->post("/delete", "PlanoContasController:removeMulti");
        $this->patch("/ativar", "PlanoContasController:activateMulti");
        $this->patch("/desativar", "PlanoContasController:deactivateMulti");

    });

    $this->group('/categoriaspublicacoes', function () {

        $this->get("", "CategoriasPublicacoesController:getList");
        $this->get("/{id}", "CategoriasPublicacoesController:getOne");
        $this->post("", "CategoriasPublicacoesController:save");
        $this->put("/{id}", "CategoriasPublicacoesController:save");
        $this->delete("/{id}", "CategoriasPublicacoesController:remove");
        $this->post("/delete", "CategoriasPublicacoesController:removeMulti");
        $this->patch("/ativar", "CategoriasPublicacoesController:activateMulti");
        $this->patch("/desativar", "CategoriasPublicacoesController:deactivateMulti");

    });

    $this->group('/publicacoes', function () {

        $this->get("", "PublicacoesController:getList");
        $this->get("/{id}", "PublicacoesController:getOne");
        $this->post("", "PublicacoesController:save");
        $this->put("/{id}", "PublicacoesController:save");
        $this->delete("/{id}", "PublicacoesController:remove");
        $this->post("/delete", "PublicacoesController:removeMulti");
        $this->patch("/ativar", "PublicacoesController:activateMulti");
        $this->patch("/desativar", "PublicacoesController:deactivateMulti");
        $this->post("/converter/newsletters", "PublicacoesController:convertToNewsletters");
        $this->post("/converter/notificacoes", "PublicacoesController:convertToNotifications");
        $this->post("/clonar", "PublicacoesController:clone");
        $this->post("/{id}/imagens", "PublicacoesController:insertImage");
        $this->patch("/{id}/imagens/{codfotocadastro}", "PublicacoesController:definirCapaImage");
        $this->put("/{id}/imagens/ordenacao", "PublicacoesController:orderImages");
        $this->put("/{id}/imagens/{codfotocadastro}", "PublicacoesController:updateImage");
        $this->delete("/{id}/imagens/{codfotocadastro}", "PublicacoesController:deleteImage");
        $this->post("/{id}/imagens/delete", "PublicacoesController:deleteMultiImage");
        $this->post("/{id}/arquivos", "PublicacoesController:insertFile");
        $this->delete("/{id}/arquivos/{codfile}", "PublicacoesController:deleteFile");
        $this->post("/{id}/arquivos/delete", "PublicacoesController:deleteMultiFile");

        // Tags
        $this->group('/tags/{codpublicacao}', function () {
            $this->get("", "PublicacoesController:getListTags");
            $this->get("/{codrelacaotag}", "PublicacoesController:getOneTags");
            $this->post("", "PublicacoesController:saveTags");
            $this->put("/{codrelacaotag}", "PublicacoesController:saveTags");
            $this->delete("/{codrelacaotag}", "PublicacoesController:removeTags");
            $this->post("/delete", "PublicacoesController:removeMultiTags");
        });

        // Tags
        $this->group('/modulos/{codpublicacao}', function () {
            $this->get("", "PublicacoesController:getListModulos");
            $this->get("/{codmodulopublicacao}", "PublicacoesController:getOneModulos");
            $this->post("", "PublicacoesController:saveModulos");
            $this->put("/{codmodulopublicacao}", "PublicacoesController:saveModulos");
            $this->delete("/{codmodulopublicacao}", "PublicacoesController:removeModulos");
            $this->post("/delete", "PublicacoesController:removeMultiModulos");
        });
    });

    $this->group('/idiomas', function () {
        $this->get("", "PublicacoesController:getListaIdiomas");
        $this->get("/{sigla}", "PublicacoesController:getItemIdioma");
    });

    $this->group('/lojas', function () {
        $this->get("", "LojasController:getList");
        $this->get("/{id}", "LojasController:getOne");
        $this->post("/check-disparos", "LojasController:checkDisparos");
        $this->post("", "LojasController:save");
        $this->put("/{id}", "LojasController:save");
        $this->delete("/{id}", "LojasController:remove");
        $this->post("/delete", "LojasController:removeMulti");
        $this->patch("/ativar", "LojasController:activateMulti");
        $this->patch("/desativar", "LojasController:deactivateMulti");
        $this->post("/{id}/imagens", "LojasController:insertImage");
        $this->put("/{id}/imagens/ordenacao", "LojasController:orderImages");
        $this->patch("/{id}/imagens/{codfotocadastro}", "LojasController:definirCapaImage");
        $this->put("/{id}/imagens/{codfotocadastro}", "LojasController:updateImage");
        $this->delete("/{id}/imagens/{codfotocadastro}", "LojasController:deleteImage");
        $this->post("/{id}/imagens/delete", "LojasController:deleteMultiImage");

        // Gateway Pagamento
        $this->group('/gatewayspagamento/{codloja}', function () {
            $this->get("", "LojasController:getListGatewayPagamento");
            $this->get("/{codgatewaypagamento}", "LojasController:getOneGatewayPagamento");
            $this->post("", "LojasController:saveGatewayPagamento");
            $this->put("/{codgatewaypagamento}", "LojasController:saveGatewayPagamento");
            $this->delete("/{codgatewaypagamento}", "LojasController:removeGatewayPagamento");
            $this->post("/check", "LojasController:checkGatewayPagamento");
            $this->post("/delete", "LojasController:removeMultiGatewayPagamento");
            $this->post("/{codgatewaypagamento}/webhooks", "LojasController:criarWebhooksGatewayPagamento");
            $this->delete("/{codgatewaypagamento}/webhooks/{codwebhook}", "LojasController:excluirWebhooksGatewayPagamento");
        });

        // Gateway SMS
        $this->group('/gatewayssms/{codloja}', function () {
            $this->get("", "LojasController:getListGatewaySMS");
            $this->get("/{codgatewaysms}", "LojasController:getOneGatewaySMS");
            $this->post("", "LojasController:saveGatewaySMS");
            $this->put("/{codgatewaysms}", "LojasController:saveGatewaySMS");
            $this->delete("/{codgatewaysms}", "LojasController:removeGatewaySMS");
            $this->post("/delete", "LojasController:removeMultiGatewaySMS");
        });

        // API Transportadora
        $this->group('/apistransportadora/{codloja}', function () {
            $this->get("", "LojasController:getListAPITransportadora");
            $this->get("/{codtransportadoraloja}", "LojasController:getOneAPITransportadora");
            $this->post("", "LojasController:saveAPITransportadora");
            $this->put("/{codtransportadoraloja}", "LojasController:saveAPITransportadora");
            $this->delete("/{codtransportadoraloja}", "LojasController:removeAPITransportadora");
            $this->post("/delete", "LojasController:removeMultiAPITransportadora");
        });

        // Marketplaces
        $this->group('/marketplaces/{codloja}', function () {
            $this->get("", "LojasController:getListGatewayMarketplaces");
            $this->get("/{codgatewaymarketplace}", "LojasController:getOneGatewayMarketplaces");
            $this->post("", "LojasController:saveGatewayMarketplaces");
            $this->put("/{codgatewaymarketplace}", "LojasController:saveGatewayMarketplaces");
            $this->delete("/{codgatewaymarketplace}", "LojasController:removeGatewayMarketplaces");
            $this->post("/delete", "LojasController:removeMultiGatewayMarketplaces");
            $this->post("/{codgatewaymarketplace}/replicar-produtos", "LojasController:replicarProdutosGatewayMarketplaces");
        });

        // Categorias Marketplaces
        $this->group('/categoriasmarketplaces/{codgatewaymarketplace}', function () {
            $this->get("", "LojasController:getListCategoriaMarketplace");
            $this->get("/{codcategoriamarketplace}", "LojasController:getOneCategoriaMarketplace");
        });

        // Regras Frete
        $this->group('/regrasfrete/{codloja}', function () {
            $this->get("", "LojasController:getListRegrasFrete");
            $this->get("/{codregrafreteloja}", "LojasController:getOneRegrasFrete");
            $this->post("", "LojasController:saveRegrasFrete");
            $this->put("/{codregrafreteloja}", "LojasController:saveRegrasFrete");
            $this->delete("/{codregrafreteloja}", "LojasController:removeRegrasFrete");
            $this->post("/delete", "LojasController:removeMultiRegrasFrete");
        });

        // API Clients
        $this->group('/apiclients/{codloja}', function () {
            $this->get("", "LojasController:getListApiClients");
            $this->get("/{codapiclient}", "LojasController:getOneApiClients");
            $this->post("", "LojasController:saveApiClients");
            $this->put("/{codapiclient}", "LojasController:saveApiClients");
            $this->delete("/{codapiclient}", "LojasController:removeApiClients");
            $this->post("/delete", "LojasController:removeMultiApiClients");
        });
    });

    $this->group('/monitorgatewaysmarketplaces', function () {
        $this->get("", "MonitorGatewaysMarketplacesController:getList");
        $this->post("/{id}/atribuir-produtos", "MonitorGatewaysMarketplacesController:atribuirProdutos");
        $this->post("/{id}/atribuir-produtos-especificos", "MonitorGatewaysMarketplacesController:atribuirProdutosEspecificos");
        $this->post("/{id}/resetar-falhas", "MonitorGatewaysMarketplacesController:resetarFalhas");
    });

    $this->group('/atualizadorprecoproduto', function () {
        $this->get("", "AtualizadorPrecoProdutosController:getList");
        $this->patch("", "AtualizadorPrecoProdutosController:atualizar");
    });

    $this->group('/usuarios', function () {
        $this->get("", "UsuariosController:getList");
        $this->get("/{id}", "UsuariosController:getOne");
        $this->get("/{id}/permissoes", "UsuariosController:getUserPermissions");
        $this->post("", "UsuariosController:save");
        $this->post("/clonar", "UsuariosController:clonar");
        $this->put("/{id}", "UsuariosController:save");
        $this->put("/{id}/alterar-senha", "UsuariosController:changePassword");
        $this->delete("/{id}", "UsuariosController:remove");
        $this->post("/delete", "UsuariosController:removeMulti");
        $this->patch("/ativar", "UsuariosController:activateMulti");
        $this->patch("/desativar", "UsuariosController:deactivateMulti");
        $this->patch("/{id}/darkmode/ativar", "UsuariosController:enableDarkMode");
        $this->patch("/{id}/darkmode/desativar", "UsuariosController:disableDarkMode");

        $this->group('/avatar/{id}', function () {
            $this->get("", "UsuariosController:getAvatar");
            $this->post("", "UsuariosController:insertAvatar");
            $this->delete("", "UsuariosController:removeAvatar");
        });

    });

    $this->group('/permissoes', function () {
        $this->get("", "UsuariosController:getPermissions");
        $this->get("/{id}", "UsuariosController:getPermission");
    });

    $this->group('/assinador-documentos', function () {
        $this->get("", "AssinadorDocumentosController:getList");
        $this->get("/{id}", "AssinadorDocumentosController:getOne");
        $this->post("", "AssinadorDocumentosController:save");
        $this->put("/{id}", "AssinadorDocumentosController:save");
        $this->delete("/{id}", "AssinadorDocumentosController:remove");
        $this->post("/delete", "AssinadorDocumentosController:removeMulti");
        $this->patch("/ativar", "AssinadorDocumentosController:activateMulti");
        $this->patch("/desativar", "AssinadorDocumentosController:deactivateMulti");
    });

    $this->group('/bairros', function () {

        $this->get("", "BairrosController:getList");
        $this->get("/{id}", "BairrosController:getOne");
        $this->post("", "BairrosController:save");
        $this->put("/{id}", "BairrosController:save");
        $this->delete("/{id}", "BairrosController:remove");
        $this->post("/delete", "BairrosController:removeMulti");
        $this->patch("/ativar", "BairrosController:activateMulti");
        $this->patch("/desativar", "BairrosController:deactivateMulti");

    });

    $this->group('/fluxosempresariais', function () {
        $this->get("", "FluxosEmpresariaisController:getList");
        $this->get("/{id}", "FluxosEmpresariaisController:getOne");
        $this->post("", "FluxosEmpresariaisController:save");
        $this->put("/{id}", "FluxosEmpresariaisController:save");
        $this->delete("/{id}", "FluxosEmpresariaisController:remove");
        $this->post("/delete", "FluxosEmpresariaisController:removeMulti");
        $this->patch("/ativar", "FluxosEmpresariaisController:activateMulti");
        $this->patch("/desativar", "FluxosEmpresariaisController:deactivateMulti");

        $this->group('/{codfluxoempresarial}/estagios', function () {
            $this->get("", "FluxosEmpresariaisController:getListEstagios");
            $this->get("/{id}", "FluxosEmpresariaisController:getOneEstagio");
            $this->post("", "FluxosEmpresariaisController:saveEstagio");
            $this->put("/{id}", "FluxosEmpresariaisController:saveEstagio");
            $this->delete("/{id}", "FluxosEmpresariaisController:removeEstagio");
            $this->post("/delete", "FluxosEmpresariaisController:removeMultiEstagios");
        });

        $this->group('/estagios/{codestagiofluxoempresarial}/etapas', function () {
            $this->get("", "FluxosEmpresariaisController:getListEtapaEstagios");
            $this->get("/{id}", "FluxosEmpresariaisController:getOneEtapaEstagio");
            $this->post("", "FluxosEmpresariaisController:saveEtapaEstagio");
            $this->put("/{id}", "FluxosEmpresariaisController:saveEtapaEstagio");
            $this->delete("/{id}", "FluxosEmpresariaisController:removeEtapaEstagio");
            $this->post("/delete", "FluxosEmpresariaisController:removeMultiEtapaEstagios");
        });

        $this->get("/pipe-line/{modulo}[/{codmodulo}]", "FluxosEmpresariaisController:getPipeLine");
        $this->get("/pipe-line/{modulo}/{codmodulo}/stage/{idestagio}", "FluxosEmpresariaisController:getPipeLineStage");
        $this->put("/pipe-line/{modulo}/{codmodulo}/stage/{idestagio}", "FluxosEmpresariaisController:setPipeLineStage");
        $this->put("/pipe-line/next/{modulo}/{codmodulo}/stage/{idestagio}", "FluxosEmpresariaisController:setPipeLineNexStage");
    });

    $this->group('/atividades', function () {
        $this->get("", "AtividadesController:getList");
        $this->get("/{id}", "AtividadesController:getOne");
        $this->post("", "AtividadesController:save");
        $this->put("/{id}", "AtividadesController:save");
        $this->delete("/{id}", "AtividadesController:remove");
        $this->post("/delete", "AtividadesController:removeMulti");

        $this->group('/module/{modulo}/{codmodulo}', function () {
            $this->get("", "AtividadesController:getListFromModule");
            $this->get("/{id}", "AtividadesController:getOneFromModule");
            $this->post("", "AtividadesController:saveFromModule");
            $this->put("/{id}", "AtividadesController:saveFromModule");
            $this->post("/delete", "AtividadesController:removeMultiFromModule");
            $this->put("/{id}/done", "AtividadesController:turnActDone");
            $this->put("/{id}/open", "AtividadesController:turnActOpen");
        });

    });

    $this->group('/interacoes/module/{modulo}/{codmodulo}', function () {
        $this->get("", "InteracoesController:getListFromModule");
        $this->get("/{id}", "InteracoesController:getOneFromModule");
        $this->post("", "InteracoesController:saveFromModule");
        $this->put("/{id}", "InteracoesController:saveFromModule");
        $this->post("/delete", "InteracoesController:removeMultiFromModule");
        $this->delete("/{id}", "InteracoesController:removeFromModule");
        $this->put("/{id}/read", "InteracoesController:turnRead");
    });

    $this->group('/tiposatividades', function () {
        $this->get("", "TiposAtividadesController:getList");
        $this->get("/{id}", "TiposAtividadesController:getOne");
        $this->post("", "TiposAtividadesController:save");
        $this->put("/{id}", "TiposAtividadesController:save");
        $this->delete("/{id}", "TiposAtividadesController:remove");
        $this->post("/delete", "TiposAtividadesController:removeMulti");
    });

    $this->group('/leads', function () {
        $this->get("", "LeadsController:getList");
        $this->get("/{id}", "LeadsController:getOne");
        $this->post("", "LeadsController:save");
        $this->put("/{id}", "LeadsController:save");
        $this->delete("/{id}", "LeadsController:remove");
        $this->post("/delete", "LeadsController:removeMulti");
        $this->patch("/ativar", "LeadsController:activateMulti");
        $this->patch("/desativar", "LeadsController:deactivateMulti");
        $this->put("/{id}/check-before", "LeadsController:checkBefore");
        $this->put("/{id}/qualify", "LeadsController:qualify");
        $this->post("/{id}/imagens", "LeadsController:insertImage");
        $this->put("/{id}/imagens/ordenacao", "LeadsController:orderImages");
        $this->patch("/{id}/imagens/{codfotocadastro}", "LeadsController:definirCapaImage");
        $this->put("/{id}/imagens/{codfotocadastro}", "LeadsController:updateImage");
        $this->delete("/{id}/imagens/{codfotocadastro}", "LeadsController:deleteImage");
        $this->post("/{id}/imagens/delete", "LeadsController:deleteMultiImage");
    });

    $this->group('/statusleads', function () {
        $this->get("", "StatusLeadsController:getList");
        $this->get("/{id}", "StatusLeadsController:getOne");
        $this->post("", "StatusLeadsController:save");
        $this->put("/{id}", "StatusLeadsController:save");
        $this->delete("/{id}", "StatusLeadsController:remove");
        $this->post("/delete", "StatusLeadsController:removeMulti");
        $this->patch("/ativar", "StatusLeadsController:activateMulti");
        $this->patch("/desativar", "StatusLeadsController:deactivateMulti");
    });

    $this->group('/origensleads', function () {
        $this->get("", "OrigensLeadsController:getList");
        $this->get("/{id}", "OrigensLeadsController:getOne");
        $this->post("", "OrigensLeadsController:save");
        $this->put("/{id}", "OrigensLeadsController:save");
        $this->delete("/{id}", "OrigensLeadsController:remove");
        $this->post("/delete", "OrigensLeadsController:removeMulti");
        $this->patch("/ativar", "OrigensLeadsController:activateMulti");
        $this->patch("/desativar", "OrigensLeadsController:deactivateMulti");
    });

    $this->group('/classificacoesleads', function () {
        $this->get("", "ClassificacoesLeadsController:getList");
        $this->get("/{id}", "ClassificacoesLeadsController:getOne");
        $this->post("", "ClassificacoesLeadsController:save");
        $this->put("/{id}", "ClassificacoesLeadsController:save");
        $this->delete("/{id}", "ClassificacoesLeadsController:remove");
        $this->post("/delete", "ClassificacoesLeadsController:removeMulti");
        $this->patch("/ativar", "ClassificacoesLeadsController:activateMulti");
        $this->patch("/desativar", "ClassificacoesLeadsController:deactivateMulti");
    });

    $this->group('/etapaspedidos', function () {

        $this->get("", "EtapasPedidosController:getList");
        $this->get("/{id}", "EtapasPedidosController:getOne");
        $this->post("", "EtapasPedidosController:save");
        $this->put("/{id}", "EtapasPedidosController:save");
        $this->delete("/{id}", "EtapasPedidosController:remove");
        $this->post("/delete", "EtapasPedidosController:removeMulti");
        $this->patch("/ativar", "EtapasPedidosController:activateMulti");
        $this->patch("/desativar", "EtapasPedidosController:deactivateMulti");

    });

    $this->group('/marcas', function () {

        $this->get("", "MarcasController:getList");
        $this->get("/{id}", "MarcasController:getOne");
        $this->post("", "MarcasController:save");
        $this->put("/{id}", "MarcasController:save");
        $this->delete("/{id}", "MarcasController:remove");
        $this->post("/delete", "MarcasController:removeMulti");
        $this->patch("/ativar", "MarcasController:activateMulti");
        $this->patch("/desativar", "MarcasController:deactivateMulti");

    });

    $this->group('/estagiosorcamentovendas', function () {

        $this->get("", "EstagiosOrcamentoVendasController:getList");
        $this->get("/{id}", "EstagiosOrcamentoVendasController:getOne");
        $this->post("", "EstagiosOrcamentoVendasController:save");
        $this->put("/{id}", "EstagiosOrcamentoVendasController:save");
        $this->delete("/{id}", "EstagiosOrcamentoVendasController:remove");
        $this->post("/delete", "EstagiosOrcamentoVendasController:removeMulti");
        $this->patch("/ativar", "EstagiosOrcamentoVendasController:activateMulti");
        $this->patch("/desativar", "EstagiosOrcamentoVendasController:deactivateMulti");

    });

    $this->group('/gruposcampostabelasgenericas', function () {

        $this->get("", "GruposCamposTabelasGenericasController:getList");
        $this->get("/{id}", "GruposCamposTabelasGenericasController:getOne");
        $this->post("", "GruposCamposTabelasGenericasController:save");
        $this->put("/{id}", "GruposCamposTabelasGenericasController:save");
        $this->delete("/{id}", "GruposCamposTabelasGenericasController:remove");
        $this->post("/delete", "GruposCamposTabelasGenericasController:removeMulti");
        $this->patch("/ativar", "GruposCamposTabelasGenericasController:activateMulti");
        $this->patch("/desativar", "GruposCamposTabelasGenericasController:deactivateMulti");

    });

    $this->group('/estagiosprodutosprojetos', function () {

        $this->get("", "EstagiosProdutosProjetosController:getList");
        $this->get("/{id}", "EstagiosProdutosProjetosController:getOne");
        $this->post("", "EstagiosProdutosProjetosController:save");
        $this->put("/{id}", "EstagiosProdutosProjetosController:save");
        $this->delete("/{id}", "EstagiosProdutosProjetosController:remove");
        $this->post("/delete", "EstagiosProdutosProjetosController:removeMulti");
        $this->patch("/ativar", "EstagiosProdutosProjetosController:activateMulti");
        $this->patch("/desativar", "EstagiosProdutosProjetosController:deactivateMulti");

    });

    $this->group('/telefones', function () {

        $this->get("", "TelefonesController:getList");
        $this->get("/{id}", "TelefonesController:getOne");
        $this->post("", "TelefonesController:save");
        $this->put("/{id}", "TelefonesController:save");
        $this->delete("/{id}", "TelefonesController:remove");
        $this->post("/delete", "TelefonesController:removeMulti");
        $this->patch("/ativar", "TelefonesController:activateMulti");
        $this->patch("/desativar", "TelefonesController:deactivateMulti");

    });

    $this->group('/grupostelefones', function () {

        $this->get("", "GrupoTelefonesController:getList");
        $this->get("/{id}", "GrupoTelefonesController:getOne");
        $this->post("", "GrupoTelefonesController:save");
        $this->put("/{id}", "GrupoTelefonesController:save");
        $this->delete("/{id}", "GrupoTelefonesController:remove");
        $this->post("/delete", "GrupoTelefonesController:removeMulti");
        $this->patch("/ativar", "GrupoTelefonesController:activateMulti");
        $this->patch("/desativar", "GrupoTelefonesController:deactivateMulti");

    });

    $this->group('/paises', function () {

        $this->get("", "PaisesController:getList");
        $this->get("/{id}", "PaisesController:getOne");
        $this->post("", "PaisesController:save");
        $this->put("/{id}", "PaisesController:save");
        $this->delete("/{id}", "PaisesController:remove");
        $this->post("/delete", "PaisesController:removeMulti");
        $this->patch("/ativar", "PaisesController:activateMulti");
        $this->patch("/desativar", "PaisesController:deactivateMulti");

    });

    $this->group('/fornecedores', function () {

        $this->get("", "FornecedoresController:getList");
        $this->get("/{id}", "FornecedoresController:getOne");
        $this->post("", "FornecedoresController:save");
        $this->put("/{id}", "FornecedoresController:save");
        $this->delete("/{id}", "FornecedoresController:remove");
        $this->post("/delete", "FornecedoresController:removeMulti");
        $this->patch("/ativar", "FornecedoresController:activateMulti");
        $this->patch("/desativar", "FornecedoresController:deactivateMulti");

        $this->post("/{id}/imagens", "FornecedoresController:insertImage");
        $this->put("/{id}/imagens/ordenacao", "FornecedoresController:orderImages");
        $this->patch("/{id}/imagens/{codfotocadastro}", "FornecedoresController:definirCapaImage");
        $this->put("/{id}/imagens/{codfotocadastro}", "FornecedoresController:updateImage");
        $this->delete("/{id}/imagens/{codfotocadastro}", "FornecedoresController:deleteImage");
        $this->post("/{id}/imagens/delete", "FornecedoresController:deleteMultiImage");

        // ProdutosColaboradores
        $this->group('/produtos/{codproduto}', function () {
            $this->get("", "FornecedoresController:getListProdutosColaboradores");
            $this->get("/{codfornecedor}", "FornecedoresController:getOneProdutosColaboradores");
        });

        // Condições Financeiras
        $this->group('/condicoesfinanceiras/{codfornecedor}', function () {
            $this->get("", "FornecedoresController:getListCondicoesFinanceirasFornecedores");
            $this->get("/{codcondicaofinanceirafornecedor}", "FornecedoresController:getOneCondicoesFinanceirasFornecedores");
            $this->post("", "FornecedoresController:saveCondicoesFinanceirasFornecedores");
            $this->put("/{codcondicaofinanceirafornecedor}", "FornecedoresController:saveCondicoesFinanceirasFornecedores");
            $this->delete("/{codcondicaofinanceirafornecedor}", "FornecedoresController:removeCondicoesFinanceirasFornecedores");
            $this->post("/delete", "FornecedoresController:removeMultiCondicoesFinanceirasFornecedores");
        });

        // Horários
        $this->group('/horarios/{codfornecedor}', function () {
            $this->get("", "FornecedoresController:getListHorarios");
            $this->get("/{codhorariofornecedor}", "FornecedoresController:getOneHorarios");
            $this->post("", "FornecedoresController:saveHorarios");
            $this->put("/{codhorariofornecedor}", "FornecedoresController:saveHorarios");
            $this->delete("/{codhorariofornecedor}", "FornecedoresController:removeHorarios");
            $this->post("/delete", "FornecedoresController:removeMultiHorarios");
        });

    });

    $this->group('/gruposprodutos1', function () {

        $this->get("", "GruposProdutos1Controller:getList");
        $this->get("/{id}", "GruposProdutos1Controller:getOne");
        $this->post("", "GruposProdutos1Controller:save");
        $this->put("/{id}", "GruposProdutos1Controller:save");
        $this->delete("/{id}", "GruposProdutos1Controller:remove");
        $this->post("/delete", "GruposProdutos1Controller:removeMulti");
        $this->patch("/ativar", "GruposProdutos1Controller:activateMulti");
        $this->patch("/desativar", "GruposProdutos1Controller:deactivateMulti");

    });

    $this->group('/gruposprodutos2', function () {

        $this->get("", "GruposProdutos2Controller:getList");
        $this->get("/{id}", "GruposProdutos2Controller:getOne");
        $this->post("", "GruposProdutos2Controller:save");
        $this->put("/{id}", "GruposProdutos2Controller:save");
        $this->delete("/{id}", "GruposProdutos2Controller:remove");
        $this->post("/delete", "GruposProdutos2Controller:removeMulti");
        $this->patch("/ativar", "GruposProdutos2Controller:activateMulti");
        $this->patch("/desativar", "GruposProdutos2Controller:deactivateMulti");

    });

    $this->group('/gruposprodutos3', function () {

        $this->get("", "GruposProdutos3Controller:getList");
        $this->get("/{id}", "GruposProdutos3Controller:getOne");
        $this->post("", "GruposProdutos3Controller:save");
        $this->put("/{id}", "GruposProdutos3Controller:save");
        $this->delete("/{id}", "GruposProdutos3Controller:remove");
        $this->post("/delete", "GruposProdutos3Controller:removeMulti");
        $this->patch("/ativar", "GruposProdutos3Controller:activateMulti");
        $this->patch("/desativar", "GruposProdutos3Controller:deactivateMulti");

    });

    $this->group('/gruposprodutos4', function () {

        $this->get("", "GruposProdutos4Controller:getList");
        $this->get("/{id}", "GruposProdutos4Controller:getOne");
        $this->post("", "GruposProdutos4Controller:save");
        $this->put("/{id}", "GruposProdutos4Controller:save");
        $this->delete("/{id}", "GruposProdutos4Controller:remove");
        $this->post("/delete", "GruposProdutos4Controller:removeMulti");
        $this->patch("/ativar", "GruposProdutos4Controller:activateMulti");
        $this->patch("/desativar", "GruposProdutos4Controller:deactivateMulti");

    });

    $this->group('/gruposcolaboradores', function () {

        $this->get("", "GrupoColaboradoresController:getList");
        $this->get("/{id}", "GrupoColaboradoresController:getOne");
        $this->post("", "GrupoColaboradoresController:save");
        $this->put("/{id}", "GrupoColaboradoresController:save");
        $this->delete("/{id}", "GrupoColaboradoresController:remove");
        $this->post("/delete", "GrupoColaboradoresController:removeMulti");
        $this->patch("/ativar", "GrupoColaboradoresController:activateMulti");
        $this->patch("/desativar", "GrupoColaboradoresController:deactivateMulti");

    });

    $this->group('/regioes', function () {

        $this->get("", "RegioesController:getList");
        $this->get("/{id}", "RegioesController:getOne");
        $this->post("", "RegioesController:save");
        $this->put("/{id}", "RegioesController:save");
        $this->delete("/{id}", "RegioesController:remove");
        $this->post("/delete", "RegioesController:removeMulti");
        $this->patch("/ativar", "RegioesController:activateMulti");
        $this->patch("/desativar", "RegioesController:deactivateMulti");

    });

    $this->group('/descontosprodutosclientes', function () {

        $this->get("", "DescontosProdutosClientesController:getList");
        $this->get("/{id}", "DescontosProdutosClientesController:getOne");
        $this->post("", "DescontosProdutosClientesController:save");
        $this->put("/{id}", "DescontosProdutosClientesController:save");
        $this->delete("/{id}", "DescontosProdutosClientesController:remove");
        $this->post("/delete", "DescontosProdutosClientesController:removeMulti");
        $this->patch("/ativar", "DescontosProdutosClientesController:activateMulti");
        $this->patch("/desativar", "DescontosProdutosClientesController:deactivateMulti");

    });

    $this->group('/categoriasprodutos', function () {

        $this->get("", "CategoriasProdutosController:getList");
        $this->get("/{id}", "CategoriasProdutosController:getOne");
        $this->post("", "CategoriasProdutosController:save");
        $this->put("/{id}", "CategoriasProdutosController:save");
        $this->delete("/{id}", "CategoriasProdutosController:remove");
        $this->post("/delete", "CategoriasProdutosController:removeMulti");
        $this->patch("/ativar", "CategoriasProdutosController:activateMulti");
        $this->patch("/desativar", "CategoriasProdutosController:deactivateMulti");

    });

    $this->group('/tipospedidovendas', function () {

        $this->get("", "TiposPedidoVendasController:getList");
        $this->get("/{id}", "TiposPedidoVendasController:getOne");
        $this->post("", "TiposPedidoVendasController:save");
        $this->put("/{id}", "TiposPedidoVendasController:save");
        $this->delete("/{id}", "TiposPedidoVendasController:remove");
        $this->post("/delete", "TiposPedidoVendasController:removeMulti");
        $this->patch("/ativar", "TiposPedidoVendasController:activateMulti");
        $this->patch("/desativar", "TiposPedidoVendasController:deactivateMulti");

    });

    $this->group('/cidades', function () {

        $this->get("", "CidadesController:getList");
        $this->get("/{id}", "CidadesController:getOne");
        $this->post("", "CidadesController:save");
        $this->put("/{id}", "CidadesController:save");
        $this->delete("/{id}", "CidadesController:remove");
        $this->post("/delete", "CidadesController:removeMulti");
        $this->patch("/ativar", "CidadesController:activateMulti");
        $this->patch("/desativar", "CidadesController:deactivateMulti");

    });

    $this->group('/estados', function () {

        $this->get("", "EstadosController:getList");
        $this->get("/sigla/{sigla}", "EstadosController:getOneBySigla");
        $this->get("/{id}", "EstadosController:getOne");
        $this->post("", "EstadosController:save");
        $this->put("/{id}", "EstadosController:save");
        $this->delete("/{id}", "EstadosController:remove");
        $this->post("/delete", "EstadosController:removeMulti");
        $this->patch("/ativar", "EstadosController:activateMulti");
        $this->patch("/desativar", "EstadosController:deactivateMulti");

    });

    $this->group('/cargos', function () {

        $this->get("", "CargosController:getList");
        $this->get("/{id}", "CargosController:getOne");
        $this->post("", "CargosController:save");
        $this->put("/{id}", "CargosController:save");
        $this->delete("/{id}", "CargosController:remove");
        $this->post("/delete", "CargosController:removeMulti");
        $this->patch("/ativar", "CargosController:activateMulti");
        $this->patch("/desativar", "CargosController:deactivateMulti");

    });


    $this->group('/auditoria', function () {

        $this->get("", "AuditoriaController:getList");
        $this->get("/{id}", "AuditoriaController:getOne");
        
    });

    $this->group('/tags', function () {

        $this->get("", "TagsController:getList");
        $this->get("/{id}", "TagsController:getOne");
        $this->post("", "TagsController:save");
        $this->put("/{id}", "TagsController:save");
        $this->delete("/{id}", "TagsController:remove");
        $this->post("/delete", "TagsController:removeMulti");
        $this->patch("/ativar", "TagsController:activateMulti");
        $this->patch("/desativar", "TagsController:deactivateMulti");

    });

    $this->group('/tagspedidovendas', function () {

        $this->get("", "TagsPedidoVendasController:getList");
        $this->get("/{id}", "TagsPedidoVendasController:getOne");
        $this->post("", "TagsPedidoVendasController:save");
        $this->put("/{id}", "TagsPedidoVendasController:save");
        $this->delete("/{id}", "TagsPedidoVendasController:remove");
        $this->post("/delete", "TagsPedidoVendasController:removeMulti");
        $this->patch("/ativar", "TagsPedidoVendasController:activateMulti");
        $this->patch("/desativar", "TagsPedidoVendasController:deactivateMulti");

    });

    $this->group('/tagspedidocompras', function () {

        $this->get("", "TagsPedidoComprasController:getList");
        $this->get("/{id}", "TagsPedidoComprasController:getOne");
        $this->post("", "TagsPedidoComprasController:save");
        $this->put("/{id}", "TagsPedidoComprasController:save");
        $this->delete("/{id}", "TagsPedidoComprasController:remove");
        $this->post("/delete", "TagsPedidoComprasController:removeMulti");
        $this->patch("/ativar", "TagsPedidoComprasController:activateMulti");
        $this->patch("/desativar", "TagsPedidoComprasController:deactivateMulti");

    });

    $this->group('/tagsorcamentovendas', function () {

        $this->get("", "TagsOrcamentoVendasController:getList");
        $this->get("/{id}", "TagsOrcamentoVendasController:getOne");
        $this->post("", "TagsOrcamentoVendasController:save");
        $this->put("/{id}", "TagsOrcamentoVendasController:save");
        $this->delete("/{id}", "TagsOrcamentoVendasController:remove");
        $this->post("/delete", "TagsOrcamentoVendasController:removeMulti");
        $this->patch("/ativar", "TagsOrcamentoVendasController:activateMulti");
        $this->patch("/desativar", "TagsOrcamentoVendasController:deactivateMulti");

    });

    $this->group('/tagsordemservicos', function () {

        $this->get("", "TagsOrdemServicosController:getList");
        $this->get("/{id}", "TagsOrdemServicosController:getOne");
        $this->post("", "TagsOrdemServicosController:save");
        $this->put("/{id}", "TagsOrdemServicosController:save");
        $this->delete("/{id}", "TagsOrdemServicosController:remove");
        $this->post("/delete", "TagsOrdemServicosController:removeMulti");
        $this->patch("/ativar", "TagsOrdemServicosController:activateMulti");
        $this->patch("/desativar", "TagsOrdemServicosController:deactivateMulti");

    });

    $this->group('/tagsordensproducao', function () {

        $this->get("", "TagsOrdensProducaoController:getList");
        $this->get("/{id}", "TagsOrdensProducaoController:getOne");
        $this->post("", "TagsOrdensProducaoController:save");
        $this->put("/{id}", "TagsOrdensProducaoController:save");
        $this->delete("/{id}", "TagsOrdensProducaoController:remove");
        $this->post("/delete", "TagsOrdensProducaoController:removeMulti");
        $this->patch("/ativar", "TagsOrdensProducaoController:activateMulti");
        $this->patch("/desativar", "TagsOrdensProducaoController:deactivateMulti");

    });

    $this->group('/tagsleads', function () {

        $this->get("", "TagsLeadsController:getList");
        $this->get("/{id}", "TagsLeadsController:getOne");
        $this->post("", "TagsLeadsController:save");
        $this->put("/{id}", "TagsLeadsController:save");
        $this->delete("/{id}", "TagsLeadsController:remove");
        $this->post("/delete", "TagsLeadsController:removeMulti");
        $this->patch("/ativar", "TagsLeadsController:activateMulti");
        $this->patch("/desativar", "TagsLeadsController:deactivateMulti");

    });

    $this->group('/tagscadastros', function () {

        $this->get("", "TagsCadastrosController:getList");
        $this->get("/{id}", "TagsCadastrosController:getOne");
        $this->post("", "TagsCadastrosController:save");
        $this->put("/{id}", "TagsCadastrosController:save");
        $this->delete("/{id}", "TagsCadastrosController:remove");
        $this->post("/delete", "TagsCadastrosController:removeMulti");
        $this->patch("/ativar", "TagsCadastrosController:activateMulti");
        $this->patch("/desativar", "TagsCadastrosController:deactivateMulti");

    });

    $this->group('/ordemservicos', function () {

        $this->get("", "OrdemServicosController:getList");
        $this->get("/{id}", "OrdemServicosController:getOne");
        $this->post("", "OrdemServicosController:save");
        $this->put("/{id}", "OrdemServicosController:save");
        $this->delete("/{id}", "OrdemServicosController:remove");
        $this->post("/delete", "OrdemServicosController:removeMulti");
        $this->patch("/ativar", "OrdemServicosController:activateMulti");
        $this->patch("/desativar", "OrdemServicosController:deactivateMulti");

        // Produtos
        $this->group('/produtos/{codordemservico}', function () {

            $this->get("", "OrdemServicosController:getListProdutosOrdemServicos");
            $this->get("/{id}", "OrdemServicosController:getOneProdutosOrdemServicos");
            $this->post("", "OrdemServicosController:saveProdutosOrdemServicos");
            $this->put("/{id}", "OrdemServicosController:saveProdutosOrdemServicos");
            $this->delete("/{id}", "OrdemServicosController:removeProdutosOrdemServicos");
            $this->post("/delete", "OrdemServicosController:removeMultiProdutosOrdemServicos");

        });

    });

    $this->group('/tagsprodutos', function () {

        $this->get("", "TagsProdutosController:getList");
        $this->get("/{id}", "TagsProdutosController:getOne");
        $this->post("", "TagsProdutosController:save");
        $this->put("/{id}", "TagsProdutosController:save");
        $this->delete("/{id}", "TagsProdutosController:remove");
        $this->post("/delete", "TagsProdutosController:removeMulti");
        $this->patch("/ativar", "TagsProdutosController:activateMulti");
        $this->patch("/desativar", "TagsProdutosController:deactivateMulti");

    });

    $this->group('/tagsticketsatendimento', function () {

        $this->get("", "TagsTicketsAtendimentoController:getList");
        $this->get("/{id}", "TagsTicketsAtendimentoController:getOne");
        $this->post("", "TagsTicketsAtendimentoController:save");
        $this->put("/{id}", "TagsTicketsAtendimentoController:save");
        $this->delete("/{id}", "TagsTicketsAtendimentoController:remove");
        $this->post("/delete", "TagsTicketsAtendimentoController:removeMulti");
        $this->patch("/ativar", "TagsTicketsAtendimentoController:activateMulti");
        $this->patch("/desativar", "TagsTicketsAtendimentoController:deactivateMulti");

    });

    $this->group('/comissoesordemservicos', function () {
        $this->get("", "ComissoesOrdemServicosController:getList");
        $this->post("", "ComissoesOrdemServicosController:gerar");
        $this->get("/geradas", "ComissoesOrdemServicosController:getListGeradas");
        $this->get("/geradas/{id}", "ComissoesOrdemServicosController:getOneGeradas");
        $this->patch("/geradas/{id}/aberto", "ComissoesOrdemServicosController:marcarComoAberto");
        $this->patch("/geradas/{id}/fechado", "ComissoesOrdemServicosController:marcarComoFechado");
        $this->post("/geradas/aberto", "ComissoesOrdemServicosController:marcarSelecionadosComoAberto");
        $this->post("/geradas/fechado", "ComissoesOrdemServicosController:marcarSelecionadosComoFechado");
        $this->delete("/geradas/{id}", "ComissoesOrdemServicosController:removeComissoesGeradas");
        $this->post("/geradas/delete", "ComissoesOrdemServicosController:removeMultiComissoesGeradas");
    });

    $this->group('/cadastros', function () {

        $this->get("", "CadastrosController:getList");
        $this->get("/aniversariantes", "CadastrosController:getListAniversariantes");
        $this->get("/{id}", "CadastrosController:getOne");
        $this->post("", "CadastrosController:save");
        $this->put("/{id}", "CadastrosController:save");
        $this->delete("/{id}", "CadastrosController:remove");
        $this->post("/delete", "CadastrosController:removeMulti");
        $this->patch("/ativar", "CadastrosController:activateMulti");
        $this->patch("/desativar", "CadastrosController:deactivateMulti");
        $this->post("/{id}/imagens", "CadastrosController:insertImage");
        $this->put("/{id}/imagens/ordenacao", "CadastrosController:orderImages");
        $this->patch("/{id}/imagens/{codfotocadastro}", "CadastrosController:definirCapaImage");
        $this->put("/{id}/imagens/{codfotocadastro}", "CadastrosController:updateImage");
        $this->delete("/{id}/imagens/{codfotocadastro}", "CadastrosController:deleteImage");
        $this->post("/{id}/imagens/delete", "CadastrosController:deleteMultiImage");
        $this->post("/{id}/send-notification-access", "CadastrosController:sendNotificationAccess");

        // Ficha do Atleta
        // movido para AtletasController
        //$this->get("/{id}/ficha", "CadastrosController:getFichaAtleta");

        // Endereços
        $this->group('/enderecos/{codcadastro}', function () {
            $this->get("", "CadastrosController:getListEnderecos");
            $this->get("/{codendereco}", "CadastrosController:getOneEnderecos");
            $this->post("", "CadastrosController:saveEnderecos");
            $this->put("/{codendereco}", "CadastrosController:saveEnderecos");
            $this->delete("/{codendereco}", "CadastrosController:removeEnderecos");
            $this->post("/delete", "CadastrosController:removeMultiEnderecos");
        });

        // Cadastros Relacionados
        $this->group('/relacionados/{codrelacionado}', function () {
            $this->get("", "CadastrosController:getListRelacionados");
            $this->get("/{codcadastrorelacionado:[0-9]+}", "CadastrosController:getOneRelacionados");
            $this->post("", "CadastrosController:saveRelacionados");
            $this->put("/{codcadastrorelacionado}", "CadastrosController:saveRelacionados");
            $this->delete("/{codcadastrorelacionado}", "CadastrosController:removeRelacionados");
            $this->post("/delete", "CadastrosController:removeMultiRelacionados");
        });

        // Documentos
        $this->group('/documentos/{codcadastro}', function () {
            $this->get("", "CadastrosController:getListDocumentos");
            $this->get("/{coddocumento}", "CadastrosController:getOneDocumentos");
            $this->post("", "CadastrosController:saveDocumentos");
            $this->put("/{coddocumento}", "CadastrosController:saveDocumentos");
            $this->delete("/{coddocumento}", "CadastrosController:removeDocumentos");
            $this->post("/delete", "CadastrosController:removeMultiDocumentos");
        });

        // Formas Contatos
        $this->group('/formascontatos/{codcadastro}', function () {
            $this->get("", "CadastrosController:getListFormasContatos");
            $this->get("/{codformacontato}", "CadastrosController:getOneFormasContatos");
            $this->post("", "CadastrosController:saveFormasContatos");
            $this->put("/{codformacontato}", "CadastrosController:saveFormasContatos");
            $this->delete("/{codformacontato}", "CadastrosController:removeFormasContatos");
            $this->post("/delete", "CadastrosController:removeMultiFormasContatos");
        });

        // Dados Bancários
        $this->group('/dadosbancarios/{codcadastro}', function () {
            $this->get("", "CadastrosController:getListDadosBancariosCadastros");
            $this->get("/{coddadobancariocadastro}", "CadastrosController:getOneDadosBancariosCadastros");
            $this->post("", "CadastrosController:saveDadosBancariosCadastros");
            $this->put("/{coddadobancariocadastro}", "CadastrosController:saveDadosBancariosCadastros");
            $this->delete("/{coddadobancariocadastro}", "CadastrosController:removeDadosBancariosCadastros");
            $this->post("/delete", "CadastrosController:removeMultiDadosBancariosCadastros");
        });
    });

    $this->group('/atletas', function () {

        $this->get("", "AtletasController:getList");
        $this->get("/{id}", "AtletasController:getOne");
        $this->post("", "AtletasController:save");
        $this->put("/{id}", "AtletasController:save");
        $this->delete("/{id}", "AtletasController:remove");
        $this->post("/delete", "AtletasController:removeMulti");
        $this->patch("/ativar", "AtletasController:activateMulti");
        $this->patch("/desativar", "AtletasController:deactivateMulti");
        $this->post("/{id}/imagens", "AtletasController:insertImage");
        $this->put("/{id}/imagens/ordenacao", "AtletasController:orderImages");
        $this->patch("/{id}/imagens/{codfotocadastro}", "AtletasController:definirCapaImage");
        $this->put("/{id}/imagens/{codfotocadastro}", "AtletasController:updateImage");
        $this->delete("/{id}/imagens/{codfotocadastro}", "AtletasController:deleteImage");
        $this->post("/{id}/imagens/delete", "AtletasController:deleteMultiImage");

        // Ficha do Atleta
        $this->get("/{id}/ficha", "AtletasController:getFichaAtleta");

        // Endereços
        $this->group('/enderecos/{codcadastro}', function () {
            $this->get("", "AtletasController:getListEnderecos");
            $this->get("/{codendereco}", "AtletasController:getOneEnderecos");
            $this->post("", "AtletasController:saveEnderecos");
            $this->put("/{codendereco}", "AtletasController:saveEnderecos");
            $this->delete("/{codendereco}", "AtletasController:removeEnderecos");
            $this->post("/delete", "AtletasController:removeMultiEnderecos");
        });

        // Documentos
        $this->group('/documentos/{codcadastro}', function () {
            $this->get("", "AtletasController:getListDocumentos");
            $this->get("/{coddocumento}", "AtletasController:getOneDocumentos");
            $this->post("", "AtletasController:saveDocumentos");
            $this->put("/{coddocumento}", "AtletasController:saveDocumentos");
            $this->delete("/{coddocumento}", "AtletasController:removeDocumentos");
            $this->post("/delete", "AtletasController:removeMultiDocumentos");
        });

        // Formas Contatos
        $this->group('/formascontatos/{codcadastro}', function () {
            $this->get("", "AtletasController:getListFormasContatos");
            $this->get("/{codformacontato}", "AtletasController:getOneFormasContatos");
            $this->post("", "AtletasController:saveFormasContatos");
            $this->put("/{codformacontato}", "AtletasController:saveFormasContatos");
            $this->delete("/{codformacontato}", "AtletasController:removeFormasContatos");
            $this->post("/delete", "AtletasController:removeMultiFormasContatos");
        });

        // // Dados Bancários
        // $this->group('/dadosbancarios/{codcadastro}', function () {
        //     $this->get("", "CadastrosController:getListDadosBancariosCadastros");
        //     $this->get("/{coddadobancariocadastro}", "CadastrosController:getOneDadosBancariosCadastros");
        //     $this->post("", "CadastrosController:saveDadosBancariosCadastros");
        //     $this->put("/{coddadobancariocadastro}", "CadastrosController:saveDadosBancariosCadastros");
        //     $this->delete("/{coddadobancariocadastro}", "CadastrosController:removeDadosBancariosCadastros");
        //     $this->post("/delete", "CadastrosController:removeMultiDadosBancariosCadastros");
        // });
    });

    $this->group('/pacientes', function () {

        $this->get("", "PacientesController:getList");
        $this->get("/{id}", "PacientesController:getOne");
        $this->post("", "PacientesController:save");
        $this->put("/{id}", "PacientesController:save");
        $this->delete("/{id}", "PacientesController:remove");
        $this->post("/delete", "PacientesController:removeMulti");
        $this->patch("/ativar", "PacientesController:activateMulti");
        $this->patch("/desativar", "PacientesController:deactivateMulti");
        $this->post("/{id}/imagens", "PacientesController:insertImage");
        $this->put("/{id}/imagens/ordenacao", "PacientesController:orderImages");
        $this->patch("/{id}/imagens/{codfotocadastro}", "PacientesController:definirCapaImage");
        $this->put("/{id}/imagens/{codfotocadastro}", "PacientesController:updateImage");
        $this->delete("/{id}/imagens/{codfotocadastro}", "PacientesController:deleteImage");
        $this->post("/{id}/imagens/delete", "PacientesController:deleteMultiImage");

        // Ficha do Atleta
        $this->get("/{id}/ficha", "PacientesController:getFichaPaciente");

        $this->group('/{id}/tratamento', function () {
            $this->get("", "PacientesController:getListTratamento");
            $this->post("", "PacientesController:saveTratamento");
        });

        // Endereços
        $this->group('/enderecos/{codcadastro}', function () {
            $this->get("", "PacientesController:getListEnderecos");
            $this->get("/{codendereco}", "PacientesController:getOneEnderecos");
            $this->post("", "PacientesController:saveEnderecos");
            $this->put("/{codendereco}", "PacientesController:saveEnderecos");
            $this->delete("/{codendereco}", "PacientesController:removeEnderecos");
            $this->post("/delete", "PacientesController:removeMultiEnderecos");
        });

        // Documentos
        $this->group('/documentos/{codcadastro}', function () {
            $this->get("", "PacientesController:getListDocumentos");
            $this->get("/{coddocumento}", "PacientesController:getOneDocumentos");
            $this->post("", "PacientesController:saveDocumentos");
            $this->put("/{coddocumento}", "PacientesController:saveDocumentos");
            $this->delete("/{coddocumento}", "PacientesController:removeDocumentos");
            $this->post("/delete", "PacientesController:removeMultiDocumentos");
        });

        // Formas Contatos
        $this->group('/formascontatos/{codcadastro}', function () {
            $this->get("", "PacientesController:getListFormasContatos");
            $this->get("/{codformacontato}", "PacientesController:getOneFormasContatos");
            $this->post("", "PacientesController:saveFormasContatos");
            $this->put("/{codformacontato}", "PacientesController:saveFormasContatos");
            $this->delete("/{codformacontato}", "PacientesController:removeFormasContatos");
            $this->post("/delete", "PacientesController:removeMultiFormasContatos");
        });

    });

    $this->group('/deficienciapacientes', function () {
        $this->get("", "DeficienciaPacientesController:getList");
        $this->get("/{id}", "DeficienciaPacientesController:getOne");
        $this->post("", "DeficienciaPacientesController:save");
        $this->put("/{id}", "DeficienciaPacientesController:save");
        $this->delete("/{id}", "DeficienciaPacientesController:remove");
        $this->post("/delete", "DeficienciaPacientesController:removeMulti");
        $this->patch("/ativar", "DeficienciaPacientesController:activateMulti");
        $this->patch("/desativar", "DeficienciaPacientesController:deactivateMulti");
    });

    $this->group('/produtos', function () {

        $this->get("", "ProdutosController:getList");
        $this->get("/{id}", "ProdutosController:getOne");
        $this->post("", "ProdutosController:save");
        $this->post("/skus", "ProdutosController:saveSkus");
        $this->put("/{id}", "ProdutosController:save");
        $this->delete("/{id}", "ProdutosController:remove");
        $this->post("/delete", "ProdutosController:removeMulti");
        $this->patch("/ativar", "ProdutosController:activateMulti");
        $this->patch("/desativar", "ProdutosController:deactivateMulti");

        $this->post("/imagens", "ProdutosController:insertMultipleImage");
        $this->post("/{id}/imagens", "ProdutosController:insertImage");
        $this->put("/{id}/imagens/ordenacao", "ProdutosController:orderImages");
        $this->patch("/{id}/imagens/{codfotocadastro}", "ProdutosController:definirCapaImage");
        $this->put("/{id}/imagens/{codfotocadastro}", "ProdutosController:updateImage");
        $this->delete("/{id}/imagens/{codfotocadastro}", "ProdutosController:deleteImage");
        $this->post("/{id}/imagens/delete", "ProdutosController:deleteMultiImage");

        $this->post("/{id}/arquivos", "ProdutosController:insertFile");
        $this->delete("/{id}/arquivos/{codfile}", "ProdutosController:deleteFile");
        $this->post("/{id}/arquivos/delete", "ProdutosController:deleteMultiFile");

        $this->post("/replicar-marketplaces", "ProdutosController:replicarToMarketplace");
        //$this->post("/replicar-selecionados-marketplaces", "ProdutosController:replicarSelecionadosToMarketplace");
        $this->post("/replicar-marketplaces-especificos", "ProdutosController:replicarSelecionadosToSpecificMarketplace");

        $this->post("/clonar", "ProdutosController:clone");
        $this->post("/import-plan", "ProdutosController:importPlan");

        $this->get("/disponibilidade/seek", "ProdutosController:getDisponibilidade");

        // Especificações Produtos
        $this->group('/especificacoesprodutos/{codproduto}', function () {
            $this->get("", "ProdutosController:getListEspecificacoesProduto");
            $this->get("/{codespecificacaoproduto}", "ProdutosController:getOneEspecificacoesProduto");
            $this->post("", "ProdutosController:saveEspecificacoesProduto");
            $this->put("/{codespecificacaoproduto}", "ProdutosController:saveEspecificacoesProduto");
            $this->delete("/{codespecificacaoproduto}", "ProdutosController:removeEspecificacoesProduto");
            $this->post("/delete", "ProdutosController:removeMultiEspecificacoesProduto");
        });

        // Produtos Colaboradores
        $this->group('/produtoscolaboradores/{codproduto}', function () {
            $this->get("", "ProdutosController:getListProdutosColaboradores");
            $this->get("/{codprodutocolaborador}", "ProdutosController:getOneProdutosColaboradores");
            $this->post("", "ProdutosController:saveProdutosColaboradores");
            $this->put("/{codprodutocolaborador}", "ProdutosController:saveProdutosColaboradores");
            $this->delete("/{codprodutocolaborador}", "ProdutosController:removeProdutosColaboradores");
            $this->post("/delete", "ProdutosController:removeMultiProdutosColaboradores");
        });

        // Produtos Agregados
        $this->group('/produtosagregados/{codproduto}', function () {
            $this->get("", "ProdutosController:getListProdutosAgregados");
            $this->get("/{codprodutoagregado}", "ProdutosController:getOneProdutosAgregados");
            $this->post("", "ProdutosController:saveProdutosAgregados");
            $this->put("/{codprodutoagregado}", "ProdutosController:saveProdutosAgregados");
            $this->delete("/{codprodutoagregado}", "ProdutosController:removeProdutosAgregados");
            $this->post("/delete", "ProdutosController:removeMultiProdutosAgregados");
        });

        // Produtos Kits
        $this->group('/produtoskits/{codproduto}', function () {
            $this->get("", "ProdutosController:getListProdutosKits");
            $this->get("/{codprodutokit}", "ProdutosController:getOneProdutosKits");
            $this->post("", "ProdutosController:saveProdutosKits");
            $this->put("/{codprodutokit}", "ProdutosController:saveProdutosKits");
            $this->delete("/{codprodutokit}", "ProdutosController:removeProdutosKits");
            $this->post("/delete", "ProdutosController:removeMultiProdutosKits");
        });

        // Caracteristicas Produtos
        $this->group('/caracteristicasprodutos/{codproduto}', function () {
            $this->get("", "ProdutosController:getListCaracteristicasProdutos");
            $this->get("/{codcaracteristicaproduto}", "ProdutosController:getOneCaracteristicasProdutos");
            $this->post("", "ProdutosController:saveCaracteristicasProdutos");
            $this->put("/{codcaracteristicaproduto}", "ProdutosController:saveCaracteristicasProdutos");
            $this->delete("/{codcaracteristicaproduto}", "ProdutosController:removeCaracteristicasProdutos");
            $this->post("/delete", "ProdutosController:removeMultiCaracteristicasProdutos");
        });

    });

    $this->group('/produtosmarketplaces', function () {

        $this->get("", "ProdutosMarketPlacesController:getList");
        $this->get("/{id}", "ProdutosMarketPlacesController:getOne");
        $this->post("", "ProdutosMarketPlacesController:save");
        $this->put("/{id}", "ProdutosMarketPlacesController:save");
        $this->delete("/{id}", "ProdutosMarketPlacesController:remove");
        $this->post("/delete", "ProdutosMarketPlacesController:removeMulti");
        $this->patch("/ativar", "ProdutosMarketPlacesController:activateMulti");
        $this->patch("/desativar", "ProdutosMarketPlacesController:deactivateMulti");
        $this->patch("/status/ativar", "ProdutosMarketPlacesController:statusActivateMulti");
        $this->patch("/status/desativar", "ProdutosMarketPlacesController:statusDeactivateMulti");
        $this->post("/synchronize/{id}", "ProdutosMarketPlacesController:synchronize");
        $this->post("/reset-selecionados", "ProdutosMarketPlacesController:resetToSendSelecteds");

    });

    // Tabela Especificações Produtos
    $this->group('/tabelaespecificacoesprodutos', function () {
        $this->get("", "EspecificacoesProdutosController:getListTabelaEspecificacoesProduto");
        $this->get("/{id}", "EspecificacoesProdutosController:getOneTabelaEspecificacoesProduto");
        $this->post("", "EspecificacoesProdutosController:saveTabelaEspecificacoesProduto");
        $this->put("/{codespecificacaoproduto}", "EspecificacoesProdutosController:saveTabelaEspecificacoesProduto");
        $this->delete("/{id}", "EspecificacoesProdutosController:remove");
        $this->post("/delete", "EspecificacoesProdutosController:removeMulti");
        $this->patch("/ativar", "EspecificacoesProdutosController:activateMulti");
        $this->patch("/desativar", "EspecificacoesProdutosController:deactivateMulti");
    });

    // Grade Especificações Produtos
    $this->group('/gradeprodutos', function () {
        $this->get("", "GradeProdutosController:getList");
        $this->get("/{id}", "GradeProdutosController:getOne");
        $this->post("", "GradeProdutosController:save");
        $this->put("/{codespecificacaoproduto}", "GradeProdutosController:save");
        $this->delete("/{id}", "GradeProdutosController:remove");
        $this->post("/delete", "GradeProdutosController:removeMulti");
        $this->patch("/ativar", "GradeProdutosController:activateMulti");
        $this->patch("/desativar", "GradeProdutosController:deactivateMulti");
    });

    $this->group('/bancos', function () {
        $this->get("", "BancosController:getList");
        $this->get("/{id}", "BancosController:getOne");
        $this->post("", "BancosController:save");
        $this->put("/{id}", "BancosController:save");
        $this->delete("/{id}", "BancosController:remove");
        $this->post("/delete", "BancosController:removeMulti");
        $this->patch("/ativar", "BancosController:activateMulti");
        $this->patch("/desativar", "BancosController:deactivateMulti");
    });

    $this->group('/indicacoes', function () {
        $this->get("", "IndicacoesController:getList");
        $this->get("/{id}", "IndicacoesController:getOne");
        $this->post("", "IndicacoesController:save");
        $this->put("/{id}", "IndicacoesController:save");
        $this->delete("/{id}", "IndicacoesController:remove");
        $this->post("/delete", "IndicacoesController:removeMulti");
        $this->patch("/ativar", "IndicacoesController:activateMulti");
        $this->patch("/desativar", "IndicacoesController:deactivateMulti");
    });

    $this->group('/profissoes', function () {
        $this->get("", "ProfissoesController:getList");
        $this->get("/{id}", "ProfissoesController:getOne");
        $this->post("", "ProfissoesController:save");
        $this->put("/{id}", "ProfissoesController:save");
        $this->delete("/{id}", "ProfissoesController:remove");
        $this->post("/delete", "ProfissoesController:removeMulti");
        $this->patch("/ativar", "ProfissoesController:activateMulti");
        $this->patch("/desativar", "ProfissoesController:deactivateMulti");
    });

    $this->group('/ncms', function () {
        $this->get("", "NcmController:getList");
        $this->get("/{id}", "NcmController:getOne");
        $this->post("", "NcmController:save");
        $this->put("/{id}", "NcmController:save");
        $this->delete("/{id}", "NcmController:remove");
        $this->post("/delete", "NcmController:removeMulti");
        $this->patch("/ativar", "NcmController:activateMulti");
        $this->patch("/desativar", "NcmController:deactivateMulti");
    });

    $this->group('/gruposcadastros', function () {
        $this->get("", "GrupoCadastrosController:getList");
        $this->get("/{id}", "GrupoCadastrosController:getOne");
        $this->post("", "GrupoCadastrosController:save");
        $this->put("/{id}", "GrupoCadastrosController:save");
        $this->delete("/{id}", "GrupoCadastrosController:remove");
        $this->post("/delete", "GrupoCadastrosController:removeMulti");
        $this->patch("/ativar", "GrupoCadastrosController:activateMulti");
        $this->patch("/desativar", "GrupoCadastrosController:deactivateMulti");
    });

    $this->group('/gruposespecificacoes', function () {
        $this->get("", "GrupoEspecificacoesController:getList");
        $this->get("/{id}", "GrupoEspecificacoesController:getOne");
        $this->post("", "GrupoEspecificacoesController:save");
        $this->put("/{id}", "GrupoEspecificacoesController:save");
        $this->delete("/{id}", "GrupoEspecificacoesController:remove");
        $this->post("/delete", "GrupoEspecificacoesController:removeMulti");
        $this->patch("/ativar", "GrupoEspecificacoesController:activateMulti");
        $this->patch("/desativar", "GrupoEspecificacoesController:deactivateMulti");
    });

    $this->group('/cfops', function () {
        $this->get("", "CfopsController:getList");
        $this->get("/{id}", "CfopsController:getOne");
        $this->post("", "CfopsController:save");
        $this->put("/{id}", "CfopsController:save");
        $this->delete("/{id}", "CfopsController:remove");
        $this->post("/delete", "CfopsController:removeMulti");
        $this->patch("/ativar", "CfopsController:activateMulti");
        $this->patch("/desativar", "CfopsController:deactivateMulti");
    });

    $this->group('/pes', function () {
        $this->get("", "PesController:getList");
        $this->get("/{id}", "PesController:getOne");
        $this->post("", "PesController:save");
        $this->put("/{id}", "PesController:save");
        $this->delete("/{id}", "PesController:remove");
        $this->post("/delete", "PesController:removeMulti");
        $this->patch("/ativar", "PesController:activateMulti");
        $this->patch("/desativar", "PesController:deactivateMulti");
    });

    $this->group('/depositos', function () {
        $this->get("", "DepositosController:getList");
        $this->get("/{id}", "DepositosController:getOne");
        $this->post("", "DepositosController:save");
        $this->put("/{id}", "DepositosController:save");
        $this->delete("/{id}", "DepositosController:remove");
        $this->post("/delete", "DepositosController:removeMulti");
        $this->patch("/ativar", "DepositosController:activateMulti");
        $this->patch("/desativar", "DepositosController:deactivateMulti");
    });

    $this->group('/portadores', function () {

        $this->get("", "PortadoresController:getList");
        $this->get("/{id}", "PortadoresController:getOne");
        $this->post("", "PortadoresController:save");
        $this->put("/{id}", "PortadoresController:save");
        $this->delete("/{id}", "PortadoresController:remove");
        $this->post("/delete", "PortadoresController:removeMulti");
        $this->patch("/ativar", "PortadoresController:activateMulti");
        $this->patch("/desativar", "PortadoresController:deactivateMulti");

    });

    $this->group('/financeiras', function () {

        $this->get("", "FinanceirasController:getList");
        $this->get("/{id}", "FinanceirasController:getOne");
        $this->post("", "FinanceirasController:save");
        $this->put("/{id}", "FinanceirasController:save");
        $this->delete("/{id}", "FinanceirasController:remove");
        $this->post("/delete", "FinanceirasController:removeMulti");
        $this->patch("/ativar", "FinanceirasController:activateMulti");
        $this->patch("/desativar", "FinanceirasController:deactivateMulti");

    });

    $this->group('/condicoesfinanceiras', function () {

        $this->get("", "CondicoesFinanceiraController:getList");
        $this->get("/{id}", "CondicoesFinanceiraController:getOne");
        $this->post("", "CondicoesFinanceiraController:save");
        $this->put("/{id}", "CondicoesFinanceiraController:save");
        $this->delete("/{id}", "CondicoesFinanceiraController:remove");
        $this->post("/delete", "CondicoesFinanceiraController:removeMulti");
        $this->patch("/ativar", "CondicoesFinanceiraController:activateMulti");
        $this->patch("/desativar", "CondicoesFinanceiraController:deactivateMulti");

    });

    $this->group('/pedidovendas', function () {

        $this->get("/importar/{codgatewaymarketplace}", "PedidoVendasController:importSalesOrderFromMarketplace");
        $this->post("/exportar/{codgatewaymarketplace}", "PedidoVendasController:exportSelectedToMarketplace");
        //
        // Exportar Marketplace
        $this->post("/exportar/{codgatewaymarketplace}/{codpedidovenda}", "PedidoVendasController:exportToMarketplace");

        $this->get("/itens", "PedidoVendasController:getListItensMultiplosPedidos");
        $this->post("/itens/faturar", "PedidoVendasController:saveFaturamentosPedidosItens");

        $this->get("/preview/{codgatewaymarketplace}", "PedidoVendasController:getPreview");
        $this->post("/preview/{codgatewaymarketplace}", "PedidoVendasController:saveFromPreview");

        $this->get("", "PedidoVendasController:getList");
        $this->get("/{id}", "PedidoVendasController:getOne");
        //$this->get("/{id}/imprimir", "PedidoVendasController:print");
        //$this->get("/{id}/imprimir-produtos-imagens", "PedidoVendasController:printProductsImg");
        $this->post("", "PedidoVendasController:save");
        $this->put("/{id}", "PedidoVendasController:save");
        $this->delete("/{id}", "PedidoVendasController:remove");
        $this->post("/delete", "PedidoVendasController:removeMulti");
        $this->patch("/ativar", "PedidoVendasController:activateMulti");
        $this->patch("/desativar", "PedidoVendasController:deactivateMulti");
        $this->post("/{id}/arquivos", "PedidoVendasController:insertFile");
        $this->post("/{id}/arquivos/{codfile}/assinar", "PedidoVendasController:signDocument");
        $this->delete("/{id}/arquivos/{codfile}", "PedidoVendasController:deleteFile");
        $this->post("/{id}/arquivos/delete", "PedidoVendasController:deleteMultiFile");
        $this->post("/{id}/desmembrar", "PedidoVendasController:desmembrarPedidoVendaParaPedidoCompra");
        $this->post("/add-multi-etapas/{codetapapedido}", "PedidoVendasController:addMultiEtapas");
        $this->post("/preparar-producao", "PedidoVendasController:prepararProducao");

        // Itens
        $this->group('/itens/{codpedidovenda}', function () {
            $this->get("", "PedidoVendasController:getListItens");
            $this->get("/{codprodutopedidovenda}", "PedidoVendasController:getOneItens");
            $this->post("", "PedidoVendasController:saveItens");
            $this->put("/{codprodutopedidovenda}", "PedidoVendasController:saveItens");
            $this->delete("/{codprodutopedidovenda}", "PedidoVendasController:removeItens");
            $this->post("/delete", "PedidoVendasController:removeMultiItens");

            $this->post("/{id}/arquivos", "PedidoVendasController:insertFileProducts");
            $this->put("/{id}/arquivos/{codfile}", "PedidoVendasController:updateFileProducts");
            $this->delete("/{id}/arquivos/{codfile}", "PedidoVendasController:deleteFileProducts");
        });

        // Etapas
        $this->group('/etapas/{codpedidovenda}', function () {
            $this->get("", "PedidoVendasController:getListEtapas");
            $this->get("/{codrelacaoetapapedido}", "PedidoVendasController:getOneEtapas");
            $this->post("", "PedidoVendasController:saveEtapas");
            $this->put("/{codrelacaoetapapedido}", "PedidoVendasController:saveEtapas");
            $this->delete("/{codrelacaoetapapedido}", "PedidoVendasController:removeEtapas");
            $this->post("/delete", "PedidoVendasController:removeMultiEtapas");
        });

        // Parcelas
        $this->group('/parcelas/{codpedidovenda}', function () {
            $this->get("", "PedidoVendasController:getListParcelas");
            $this->get("/{codparcelaorcamento}", "PedidoVendasController:getOneParcelas");
            $this->post("", "PedidoVendasController:saveParcelas");
            $this->put("/{codparcelaorcamento}", "PedidoVendasController:saveParcelas");
            $this->delete("/{codparcelaorcamento}", "PedidoVendasController:removeParcelas");
            $this->post("/delete", "PedidoVendasController:removeMultiParcelas");
        });

        // Cheques
        $this->group('/cheques/{codparcelaorcamento}', function () {
            $this->get("", "PedidoVendasController:getListCheques");
            $this->get("/{codchequeparcelaorcamento}", "PedidoVendasController:getOneCheques");
            $this->post("", "PedidoVendasController:saveCheques");
            $this->put("/{codchequeparcelaorcamento}", "PedidoVendasController:saveCheques");
            $this->delete("/{codchequeparcelaorcamento}", "PedidoVendasController:removeCheques");
            $this->post("/delete", "PedidoVendasController:removeMultiCheques");
        });
    });

    $this->group('/diretivasconversoes', function () {
        $this->get("", "DiretivasConversoesController:getList");
        $this->get("/{id}", "DiretivasConversoesController:getOne");
        $this->post("", "DiretivasConversoesController:save");
        $this->put("/{id}", "DiretivasConversoesController:save");
        $this->delete("/{id}", "DiretivasConversoesController:remove");
        $this->post("/delete", "DiretivasConversoesController:removeMulti");
        $this->patch("/ativar", "DiretivasConversoesController:activateMulti");
        $this->patch("/desativar", "DiretivasConversoesController:deactivateMulti");
        $this->post("/{id}/imagens", "DiretivasConversoesController:insertImage");
        $this->put("/{id}/imagens/ordenacao", "DiretivasConversoesController:orderImages");
        $this->patch("/{id}/imagens/{codfotocadastro}", "DiretivasConversoesController:definirCapaImage");
        $this->put("/{id}/imagens/{codfotocadastro}", "DiretivasConversoesController:updateImage");
        $this->delete("/{id}/imagens/{codfotocadastro}", "DiretivasConversoesController:deleteImage");
        $this->post("/{id}/imagens/delete", "DiretivasConversoesController:deleteMultiImage");
    });

    $this->group('/pushsubscriptions', function () {
        $this->get("", "PushSubscriptionsController:getList");
        $this->get("/{id}", "PushSubscriptionsController:getOne");
        $this->post("", "PushSubscriptionsController:save");
        $this->put("/{id}", "PushSubscriptionsController:save");
        $this->delete("/{id}", "PushSubscriptionsController:remove");
        $this->post("/delete", "PushSubscriptionsController:removeMulti");
        $this->patch("/ativar", "PushSubscriptionsController:activateMulti");
        $this->patch("/desativar", "PushSubscriptionsController:deactivateMulti");
    });

    $this->group('/notificacoes', function () {
        $this->get("", "NotificacoesController:getList");
        $this->get("/nao-lidas", "NotificacoesController:getListUnread");
        $this->get("/{id}", "NotificacoesController:getOne");
        $this->get("/{id}/telefones", "NotificacoesController:getNotificationPhones");
        $this->post("", "NotificacoesController:save");
        $this->put("/{id}", "NotificacoesController:save");
        $this->delete("/{id}", "NotificacoesController:remove");
        $this->post("/delete", "NotificacoesController:removeMulti");
        $this->patch("/marcar-como-lidas", "NotificacoesController:markAllAsRead");
        $this->patch("/ativar", "NotificacoesController:activateMulti");
        $this->patch("/desativar", "NotificacoesController:deactivateMulti");
        $this->patch("/{id}", "NotificacoesController:markAsRead");
        $this->post("/{id}/imagens", "NotificacoesController:insertImage");
        $this->put("/{id}/imagens/ordenacao", "NotificacoesController:orderImages");
        $this->patch("/{id}/imagens/{codfotocadastro}", "NotificacoesController:definirCapaImage");
        $this->put("/{id}/imagens/{codfotocadastro}", "NotificacoesController:updateImage");
        $this->delete("/{id}/imagens/{codfotocadastro}", "NotificacoesController:deleteImage");
        $this->post("/{id}/imagens/delete", "NotificacoesController:deleteMultiImage");
        $this->post("/{id}/arquivos", "NotificacoesController:insertFile");
        $this->delete("/{id}/arquivos/{codfile}", "NotificacoesController:deleteFile");
        $this->post("/{id}/arquivos/delete", "NotificacoesController:deleteMultiFile");
        $this->post("/{id}/force-send", "NotificacoesController:forceSend");
    });

    $this->group('/newsletters', function () {
        $this->get("", "NewslettersController:getList");
        $this->get("/{id}", "NewslettersController:getOne");
        $this->get("/{id}/emails", "NewslettersController:getNewsletterEmails");
        $this->get("/atualizadadados/{id}", "NewslettersController:atualizarDados");
        $this->post("", "NewslettersController:save");
        $this->put("/{id}", "NewslettersController:save");
        $this->delete("/{id}", "NewslettersController:remove");
        $this->post("/delete", "NewslettersController:removeMulti");
        $this->patch("/ativar", "NewslettersController:activateMulti");
        $this->patch("/desativar", "NewslettersController:deactivateMulti");
        $this->post("/{id}/imagens", "NewslettersController:insertImage");
        $this->post("/{id}/emails", "NewslettersController:addEmails");
        $this->post("/{id}/emails/delete", "NewslettersController:removeEmailMulti");
        $this->post("/{id}/emails/limpa", "NewslettersController:limparLista");
        $this->delete("/emails/{id}/{codemailnewsletter}", "NewslettersController:removeEmail");
        $this->put("/{id}/imagens/ordenacao", "NewslettersController:orderImages");
        $this->patch("/{id}/imagens/{codfotocadastro}", "NewslettersController:definirCapaImage");
        $this->put("/{id}/imagens/{codfotocadastro}", "NewslettersController:updateImage");
        $this->delete("/{id}/imagens/{codfotocadastro}", "NewslettersController:deleteImage");
        $this->post("/{id}/imagens/delete", "NewslettersController:deleteMultiImage");
    });

    $this->group('/parametros', function () {

        $this->get("", "ParametrosController:getList");
        $this->get("/{id}", "ParametrosController:getOne");
        $this->get("/busca/{nome}", "ParametrosController:getOneByName");
        $this->get("/chave/{chave}", "ParametrosController:getOneByChave");
        $this->post("", "ParametrosController:save");
        $this->put("/{id}", "ParametrosController:save");
        $this->delete("/{id}", "ParametrosController:remove");
        $this->post("/delete", "ParametrosController:removeMulti");
        $this->patch("/ativar", "ParametrosController:activateMulti");
        $this->patch("/desativar", "ParametrosController:deactivateMulti");

    });

    $this->group('/contasreceber', function () {

        $this->get("", "ContasReceberController:getList");
        $this->get("/{id}", "ContasReceberController:getOne");
        $this->get("/{id}/boletos", "ContasReceberController:getBoletos");
        $this->post("", "ContasReceberController:save");
        $this->put("/{id}", "ContasReceberController:save");
        $this->delete("/{id}", "ContasReceberController:remove");
        $this->post("/delete", "ContasReceberController:removeMulti");
        $this->patch("/ativar", "ContasReceberController:activateMulti");
        $this->patch("/desativar", "ContasReceberController:deactivateMulti");
        $this->post("/{id}/duplicar", "ContasReceberController:duplicate");
        //$this->get("/export-plan/{codloja}", "ContasReceberController:exportPlan");

        // Itens
        $this->group('/lancamentos/{codmodulo}', function () {
            $this->get("", "ContasReceberController:getListLancamentos");
            //$this->get("/{id}", "ContasReceberController:getOneItens");
            $this->post("", "ContasReceberController:saveLancamentos");
            //$this->put("/{id}", "ContasReceberController:saveLancamentos");
            //$this->delete("/{id}", "ContasReceberController:removeItens");
            //$this->post("/delete", "ContasReceberController:removeMultiLancamentos");
        });

    });

    $this->group('/contaspagar', function () {

        $this->get("", "ContasPagarController:getList");
        $this->get("/{id}", "ContasPagarController:getOne");
        $this->post("", "ContasPagarController:save");
        $this->put("/{id}", "ContasPagarController:save");
        $this->delete("/{id}", "ContasPagarController:remove");
        $this->post("/delete", "ContasPagarController:removeMulti");
        $this->patch("/ativar", "ContasPagarController:activateMulti");
        $this->patch("/desativar", "ContasPagarController:deactivateMulti");
        $this->post("/{id}/duplicar", "ContasPagarController:duplicate");

        // Itens
        $this->group('/lancamentos/{codmodulo}', function () {
            $this->get("", "ContasPagarController:getListLancamentos");
            $this->post("", "ContasPagarController:saveLancamentos");
        });

    });

    $this->group('/classificacoesprojetos', function () {

        $this->get("", "ClassificacoesProjetosController:getList");
        $this->get("/{id}", "ClassificacoesProjetosController:getOne");
        $this->post("", "ClassificacoesProjetosController:save");
        $this->put("/{id}", "ClassificacoesProjetosController:save");
        $this->delete("/{id}", "ClassificacoesProjetosController:remove");
        $this->post("/delete", "ClassificacoesProjetosController:removeMulti");
        $this->patch("/ativar", "ClassificacoesProjetosController:activateMulti");
        $this->patch("/desativar", "ClassificacoesProjetosController:deactivateMulti");

    });

    $this->group('/icones', function () {
        $this->get("", "IconesController:getList");
        $this->get("/{name}", "IconesController:getOne");
    });

    $this->group('/eventos', function () {

        $this->get("", "EventosController:getList");
        $this->get("/{id}", "EventosController:getOne");
        $this->post("", "EventosController:save");
        $this->put("/{id}", "EventosController:save");
        $this->delete("/{id}", "EventosController:remove");
        $this->post("/delete", "EventosController:removeMulti");
        $this->patch("/ativar", "EventosController:activateMulti");
        $this->patch("/desativar", "EventosController:deactivateMulti");
        $this->post("/{id}/imagens", "EventosController:insertImage");
        $this->put("/{id}/imagens/ordenacao", "EventosController:orderImages");
        $this->patch("/{id}/imagens/{codfotocadastro}", "EventosController:definirCapaImage");
        $this->put("/{id}/imagens/{codfotocadastro}", "EventosController:updateImage");
        $this->delete("/{id}/imagens/{codfotocadastro}", "EventosController:deleteImage");
        $this->post("/{id}/imagens/delete", "EventosController:deleteMultiImage");

        $this->group('/fluxos-eventos/{id}', function () {
            $this->get("", "EventosController:getListFluxosEventos");
            $this->get("/{codfluxoevento}", "EventosController:getOneFluxosEventos");
            $this->post("", "EventosController:saveFluxosEventos");
            $this->put("/{codfluxoevento}", "EventosController:saveFluxosEventos");
            $this->delete("/{codfluxoevento}", "EventosController:removeFluxosEventos");
            $this->post("/delete", "EventosController:removeMultiFluxosEventos");
        });

    });

    $this->group('/tabelasgenericas', function () {

        $this->get("", "TabelasGenericasController:getList");
        $this->get("/{id}", "TabelasGenericasController:getOne");
        $this->post("", "TabelasGenericasController:saveTabela");
        $this->put("/{id}", "TabelasGenericasController:saveTabela");
        $this->delete("/{id}", "TabelasGenericasController:remove");
        $this->post("/delete", "TabelasGenericasController:removeMulti");
        $this->patch("/ativar", "TabelasGenericasController:activateMulti");
        $this->patch("/desativar", "TabelasGenericasController:deactivateMulti");
        $this->post("/executar", "TabelasGenericasController:execute");

        // Campos Tabela Genérica
        $this->group('/campos/{codtabelagenerica}', function () {
            $this->get("", "TabelasGenericasController:getListCampos");
            $this->get("/{codcampotabelagenerica}", "TabelasGenericasController:getOneCampos");
            $this->post("", "TabelasGenericasController:saveCampos");
            $this->put("/{codcampotabelagenerica}", "TabelasGenericasController:saveCampos");
            $this->delete("/{codcampotabelagenerica}", "TabelasGenericasController:removeCampos");
            $this->post("/delete", "TabelasGenericasController:removeMultiCampos");
        });

        $this->group('/acoes/{codtabelagenerica}', function () {
            $this->get("", "TabelasGenericasController:getListAcoes");
            $this->get("/{codacaotabelagenerica}", "TabelasGenericasController:getOneAcoes");
            $this->post("", "TabelasGenericasController:saveAcoes");
            $this->put("/{codacaotabelagenerica}", "TabelasGenericasController:saveAcoes");
            $this->delete("/{codacaotabelagenerica}", "TabelasGenericasController:removeAcoes");
            $this->post("/delete", "TabelasGenericasController:removeMultiAcoes");
        });

    });

    $this->group('/motivosunsubscribeemails', function () {
        $this->get("", "MotivosUnsubscribeEmailController:getList");
        $this->get("/{id}", "MotivosUnsubscribeEmailController:getOne");
        $this->post("", "MotivosUnsubscribeEmailController:save");
        $this->put("/{id}", "MotivosUnsubscribeEmailController:save");
        $this->delete("/{id}", "MotivosUnsubscribeEmailController:remove");
        $this->post("/delete", "MotivosUnsubscribeEmailController:removeMulti");
        $this->patch("/ativar", "MotivosUnsubscribeEmailController:activateMulti");
        $this->patch("/desativar", "MotivosUnsubscribeEmailController:deactivateMulti");
    });

    $this->group('/cupons', function () {
        $this->get("", "CuponsController:getList");
        $this->get("/{id}", "CuponsController:getOne");
        $this->post("", "CuponsController:save");
        $this->put("/{id}", "CuponsController:save");
        $this->delete("/{id}", "CuponsController:remove");
        $this->post("/delete", "CuponsController:removeMulti");
        $this->patch("/ativar", "CuponsController:activateMulti");
        $this->patch("/desativar", "CuponsController:deactivateMulti");
    });

    $this->group('/edificios', function () {
        $this->get("", "EdificiosController:getList");
        $this->get("/{id}", "EdificiosController:getOne");
        $this->post("", "EdificiosController:save");
        $this->put("/{id}", "EdificiosController:save");
        $this->delete("/{id}", "EdificiosController:remove");
        $this->post("/delete", "EdificiosController:removeMulti");
        $this->patch("/ativar", "EdificiosController:activateMulti");
        $this->patch("/desativar", "EdificiosController:deactivateMulti");
    });

    $this->group('/avaliacoesprodutos', function () {
        $this->get("", "AvaliacoesProdutosController:getList");
        $this->get("/{id}", "AvaliacoesProdutosController:getOne");
        $this->post("", "AvaliacoesProdutosController:save");
        $this->put("/{id}", "AvaliacoesProdutosController:save");
        $this->delete("/{id}", "AvaliacoesProdutosController:remove");
        $this->post("/delete", "AvaliacoesProdutosController:removeMulti");
        $this->patch("/ativar", "AvaliacoesProdutosController:activateMulti");
        $this->patch("/desativar", "AvaliacoesProdutosController:deactivateMulti");
    });

    $this->group('/opcoesgerais', function () {
        $this->get("", "OpcoesGeraisController:getList");
        $this->get("/{id}", "OpcoesGeraisController:getOne");
        $this->post("", "OpcoesGeraisController:save");
        $this->put("/{id}", "OpcoesGeraisController:save");
        $this->delete("/{id}", "OpcoesGeraisController:remove");
        $this->post("/delete", "OpcoesGeraisController:removeMulti");
        $this->patch("/ativar", "OpcoesGeraisController:activateMulti");
        $this->patch("/desativar", "OpcoesGeraisController:deactivateMulti");
    });

    $this->group('/estoques', function () {
        $this->get("", "EstoquesController:getList");
        $this->get("/importar/{codgatewaymarketplace}", "EstoquesController:importStockFromMarketplace");
        $this->get("/{id}", "EstoquesController:getOne");
        $this->post("", "EstoquesController:save");
    });

    $this->group('/dadosbancarios', function () {
        $this->get("", "DadosBancariosController:getList");
        $this->get("/{id}", "DadosBancariosController:getOne");
        $this->post("", "DadosBancariosController:save");
        $this->put("/{id}", "DadosBancariosController:save");
        $this->delete("/{id}", "DadosBancariosController:remove");
        $this->post("/delete", "DadosBancariosController:removeMulti");
    });

    $this->group('/setores', function () {
        $this->get("", "SetoresController:getList");
        $this->get("/{id}", "SetoresController:getOne");
        $this->post("", "SetoresController:save");
        $this->put("/{id}", "SetoresController:save");
        $this->delete("/{id}", "SetoresController:remove");
        $this->post("/delete", "SetoresController:removeMulti");
        $this->patch("/ativar", "SetoresController:activateMulti");
        $this->patch("/desativar", "SetoresController:deactivateMulti");
    });

    $this->group('/funcoes', function () {
        $this->get("", "FuncoesController:getList");
        $this->get("/{id}", "FuncoesController:getOne");
        $this->get("/{id}/produtos", "FuncoesController:getFuncaoProdutos");
        $this->post("", "FuncoesController:save");
        $this->put("/{id}", "FuncoesController:save");
        $this->delete("/{id}", "FuncoesController:remove");
        $this->post("/delete", "FuncoesController:removeMulti");
        $this->patch("/ativar", "FuncoesController:activateMulti");
        $this->patch("/desativar", "FuncoesController:deactivateMulti");
        $this->post("/{id}/duplicar", "FuncoesController:duplicate");
    });

    $this->group('/funcionarios', function () {
        $this->get("", "FuncionariosController:getList");
        $this->get("/{id}", "FuncionariosController:getOne");
        $this->post("", "FuncionariosController:save");
        $this->put("/{id}", "FuncionariosController:save");
        $this->delete("/{id}", "FuncionariosController:remove");
        $this->post("/delete", "FuncionariosController:removeMulti");
        $this->patch("/ativar", "FuncionariosController:activateMulti");
        $this->patch("/desativar", "FuncionariosController:deactivateMulti");
    });

    $this->group('/motivosmovimentoepi', function () {
        $this->get("", "MotivosMovimentoEpiController:getList");
        $this->get("/{id}", "MotivosMovimentoEpiController:getOne");
        $this->post("", "MotivosMovimentoEpiController:save");
        $this->put("/{id}", "MotivosMovimentoEpiController:save");
        $this->delete("/{id}", "MotivosMovimentoEpiController:remove");
        $this->post("/delete", "MotivosMovimentoEpiController:removeMulti");
        $this->patch("/ativar", "MotivosMovimentoEpiController:activateMulti");
        $this->patch("/desativar", "MotivosMovimentoEpiController:deactivateMulti");
    });

    $this->group('/produtoscliente', function () {
        $this->get("", "ProdutosClienteController:getList");
        $this->get("/{id}", "ProdutosClienteController:getOne");
        $this->post("", "ProdutosClienteController:save");
        $this->put("/{id}", "ProdutosClienteController:save");
        $this->delete("/{id}", "ProdutosClienteController:remove");
        $this->post("/delete", "ProdutosClienteController:removeMulti");
        $this->patch("/ativar", "ProdutosClienteController:activateMulti");
        $this->patch("/desativar", "ProdutosClienteController:deactivateMulti");
    });

    $this->group('/movimentosepi', function () {
        $this->get("", "MovimentosEpiController:getList");
        $this->get("/comprovantes", "MovimentosEpiController:getComprovantes");
        $this->get("/{id}", "MovimentosEpiController:getOne");
        $this->get("/{id}/recibo", "MovimentosEpiController:getRecibo");
        $this->post("", "MovimentosEpiController:save");
        $this->put("/{id}", "MovimentosEpiController:save");
        $this->patch("/{id}", "MovimentosEpiController:efetivarEntrega");
        $this->delete("/{id}", "MovimentosEpiController:remove");
        $this->post("/delete", "MovimentosEpiController:removeMulti");
        // $this->patch("/ativar", "MovimentosEpiController:activateMulti");
        // $this->patch("/desativar", "MovimentosEpiController:deactivateMulti");
        $this->post("/{id}/arquivos", "MovimentosEpiController:insertFile");
        $this->delete("/{id}/arquivos/{codfile}", "MovimentosEpiController:deleteFile");

        // Itens
        $this->group('/itens/{codmovimentoepi}', function () {
            $this->get("", "MovimentosEpiController:getListItens");
            $this->get("/{codprodutomovimentoepi}", "MovimentosEpiController:getOneItens");
            $this->post("", "MovimentosEpiController:saveItens");
            $this->put("/{codprodutomovimentoepi}", "MovimentosEpiController:saveItens");
            $this->delete("/{codprodutomovimentoepi}", "MovimentosEpiController:removeItens");
            $this->post("/delete", "MovimentosEpiController:removeMultiItens");
        });
    });

    $this->group('/estoquesepi', function () {
        $this->get("", "EstoquesEpiController:getList");
        $this->get("/{id}", "EstoquesEpiController:getOne");
        $this->post("", "EstoquesEpiController:save");
    });

    $this->group('/permissoessistema', function () {
        $this->get("", "PermissoesSistemaController:getList");
        $this->get("/{id}", "PermissoesSistemaController:getOne");
        $this->post("", "PermissoesSistemaController:save");
        $this->put("/{id}", "PermissoesSistemaController:save");
        $this->delete("/{id}", "PermissoesSistemaController:remove");
        $this->post("/delete", "PermissoesSistemaController:removeMulti");
        $this->patch("/ativar", "PermissoesSistemaController:activateMulti");
        $this->patch("/desativar", "PermissoesSistemaController:deactivateMulti");
    });

    $this->group('/pacotes', function () {
        $this->get("", "PacotesController:getList");
        $this->get("/{id}", "PacotesController:getOne");
        $this->post("", "PacotesController:save");
        $this->put("/{id}", "PacotesController:save");
        $this->delete("/{id}", "PacotesController:remove");
        $this->post("/delete", "PacotesController:removeMulti");
        $this->patch("/ativar", "PacotesController:activateMulti");
        $this->patch("/desativar", "PacotesController:deactivateMulti");
    });

    $this->group('/periodicidades', function () {
        $this->get("", "PeriodicidadesController:getList");
        $this->get("/{id}", "PeriodicidadesController:getOne");
        $this->post("", "PeriodicidadesController:save");
        $this->put("/{id}", "PeriodicidadesController:save");
        $this->delete("/{id}", "PeriodicidadesController:remove");
        $this->post("/delete", "PeriodicidadesController:removeMulti");
        $this->patch("/ativar", "PeriodicidadesController:activateMulti");
        $this->patch("/desativar", "PeriodicidadesController:deactivateMulti");
    });

    $this->group('/planos', function () {
        $this->get("", "PlanosController:getList");
        $this->get("/{id}", "PlanosController:getOne");
        $this->post("", "PlanosController:save");
        $this->put("/{id}", "PlanosController:save");
        $this->delete("/{id}", "PlanosController:remove");
        $this->post("/delete", "PlanosController:removeMulti");
        $this->patch("/ativar", "PlanosController:activateMulti");
        $this->patch("/desativar", "PlanosController:deactivateMulti");
    });

    $this->group('/dashboards', function () {
        $this->get("", "DashboardsController:getList");
        $this->get("/{id}", "DashboardsController:getOne");
        $this->post("", "DashboardsController:save");
        $this->put("/{id}", "DashboardsController:save");
        $this->delete("/{id}", "DashboardsController:remove");
        $this->post("/delete", "DashboardsController:removeMulti");
        $this->patch("/ativar", "DashboardsController:activateMulti");
        $this->patch("/desativar", "DashboardsController:deactivateMulti");

        // Relação com os Dados
        $this->group('/dados/{coddashboard}', function () {
            $this->get("", "DashboardsController:getListDados");
            $this->get("/{codrelacaodashboarddado}", "DashboardsController:getOneDados");
            $this->post("", "DashboardsController:saveDados");
            $this->put("/{codrelacaodashboarddado}", "DashboardsController:saveDados");
            $this->delete("/{codrelacaodashboarddado}", "DashboardsController:removeDados");
            $this->post("/delete", "DashboardsController:removeMultiDados");
        });
    });

    $this->group('/dadosdashboard', function () {
        $this->get("", "DadosDashboardController:getList");
        $this->get("/{id}", "DadosDashboardController:getOne");
        $this->post("", "DadosDashboardController:save");
        $this->put("/{id}", "DadosDashboardController:save");
        $this->delete("/{id}", "DadosDashboardController:remove");
        $this->post("/delete", "DadosDashboardController:removeMulti");
        $this->patch("/ativar", "DadosDashboardController:activateMulti");
        $this->patch("/desativar", "DadosDashboardController:deactivateMulti");
    });

    $this->group('/dashboardmetodos', function () {
        $this->get("", "DashboardMetodosController:getList");
        $this->get("/{name}", "DashboardMetodosController:getOne");
    });

    $this->group('/query-execute', function () {
        $this->get("", "QueryExecuteController:getList");
    });

    $this->group('/orcamentovendas', function () {

        $this->get("", "OrcamentoVendasController:getList");
        $this->get("/{id}", "OrcamentoVendasController:getOne");
        //$this->get("/{id}/imprimir", "OrcamentoVendasController:print");
        $this->post("", "OrcamentoVendasController:save");
        $this->post("/{id}/efetivar-pedido", "OrcamentoVendasController:efetivarPedido");
        $this->post("/{id}/converter-pedido", "OrcamentoVendasController:converterPedido");
        $this->post("/{id}/pedido", "OrcamentoVendasController:efetivarPedido");
        $this->put("/{id}", "OrcamentoVendasController:save");
        $this->delete("/{id}", "OrcamentoVendasController:remove");
        $this->post("/delete", "OrcamentoVendasController:removeMulti");
        $this->patch("/ativar", "OrcamentoVendasController:activateMulti");
        $this->patch("/desativar", "OrcamentoVendasController:deactivateMulti");
        $this->post("/{id}/arquivos", "OrcamentoVendasController:insertFile");
        $this->delete("/{id}/arquivos/{codfile}", "OrcamentoVendasController:deleteFile");
        $this->post("/add-multi-estagios/{codestagio}", "OrcamentoVendasController:addMultiEstagios");

        $this->post("/{id}/autorizar-desconto", "OrcamentoVendasController:autorizarDesconto");
        $this->get("/{id}/descontos-autorizados", "OrcamentoVendasController:descontoAutorizados");
        $this->delete("/{id}/desconto-autorizado/{iddesconto}", "OrcamentoVendasController:removerDescontoAutorizado");

        $this->post("/{id}/incluir-comissionado", "OrcamentoVendasController:incluirComissionado");
        $this->get("/{id}/comissionados", "OrcamentoVendasController:listComissionados");
        $this->delete("/{id}/comissionado/{idcomissao}", "OrcamentoVendasController:removerComissionado");

        $this->get("/{id}/simulacao-rentabilidade", "OrcamentoVendasController:simulacaoRentabilidade");

        // Itens
        $this->group('/itens/{codorcamentovenda}', function () {
            $this->get("", "OrcamentoVendasController:getListItens");
            $this->get("/{codprodutoorcamentovenda}", "OrcamentoVendasController:getOneItens");
            $this->post("", "OrcamentoVendasController:saveItens");
            $this->put("/{codprodutoorcamentovenda}", "OrcamentoVendasController:saveItens");
            $this->delete("/{codprodutoorcamentovenda}", "OrcamentoVendasController:removeItens");
            $this->post("/delete", "OrcamentoVendasController:removeMultiItens");
        });

        // Projects
        $this->group('/projects/{codorcamentovenda}', function () {
            $this->get("", "OrcamentoVendasController:getListProjects");
            $this->get("/{codprojeto:[0-9]+}", "OrcamentoVendasController:getOneProjects");
            $this->post("", "OrcamentoVendasController:saveProjects");
            $this->put("/{codprojeto}", "OrcamentoVendasController:saveProjects");
            $this->delete("/{codprojeto}", "OrcamentoVendasController:removeProjects");
            $this->post("/delete", "OrcamentoVendasController:removeMultiProjects");

            $this->get("/itens", "OrcamentoVendasController:getListItensProjects");
        });
    });

    $this->group('/projetos', function () {

        $this->get("", "ProjetosController:getList");
        $this->get("/{id}", "ProjetosController:getOne");
        //$this->get("/{id}/imprimir", "ProjetosController:print");
        $this->post("", "ProjetosController:save");
        $this->put("/{id}", "ProjetosController:save");
        $this->delete("/{id}", "ProjetosController:remove");
        $this->post("/delete", "ProjetosController:removeMulti");
        $this->patch("/ativar", "ProjetosController:activateMulti");
        $this->patch("/desativar", "ProjetosController:deactivateMulti");
        $this->post("/{id}/arquivos", "ProjetosController:insertFile");
        $this->delete("/{id}/arquivos/{codfile}", "ProjetosController:deleteFile");

        // $this->post("/{id}/autorizar-desconto", "ProjetosController:autorizarDesconto");
        // $this->get("/{id}/descontos-autorizados", "ProjetosController:descontoAutorizados");
        // $this->delete("/{id}/desconto-autorizado/{iddesconto}", "ProjetosController:removerDescontoAutorizado");

        // $this->post("/{id}/incluir-comissionado", "ProjetosController:incluirComissionado");
        // $this->get("/{id}/comissionados", "ProjetosController:listComissionados");
        // $this->delete("/{id}/comissionado/{idcomissao}", "ProjetosController:removerComissionado");

        // $this->get("/{id}/simulacao-rentabilidade", "ProjetosController:simulacaoRentabilidade");

        // Itens
        $this->group('/produtos/{codprojeto}', function () {
            $this->get("", "ProjetosController:getListProducts");
            $this->get("/{codprodutoprojeto}", "ProjetosController:getOneProducts");
            $this->post("", "ProjetosController:saveProducts");
            $this->put("/{codprodutoprojeto}", "ProjetosController:saveProducts");
            $this->delete("/{codprodutoprojeto}", "ProjetosController:removeProducts");
            $this->post("/delete", "ProjetosController:removeMultiProducts");
            $this->post("/{id}/arquivos", "ProjetosController:insertFileProducts");
            $this->put("/{id}/arquivos/{codfile}", "ProjetosController:updateFileProducts");
            $this->delete("/{id}/arquivos/{codfile}", "ProjetosController:deleteFileProducts");
        });

    });

    $this->group('/projetoprodutivo', function () {
        $this->get("", "ProjetoProdutivoController:getList");
        $this->get("/{codprodutoprojeto}", "ProjetoProdutivoController:getOne");
        $this->post("", "ProjetoProdutivoController:save");
        $this->put("/{codprodutoprojeto}", "ProjetoProdutivoController:save");
        $this->delete("/{codprodutoprojeto}", "ProjetoProdutivoController:remove");
        $this->post("/delete", "ProjetoProdutivoController:removeMulti");
        $this->post("/{id}/arquivos", "ProjetoProdutivoController:insertFile");
        $this->put("/{id}/arquivos/{codfile}", "ProjetoProdutivoController:updateFile");
        $this->delete("/{id}/arquivos/{codfile}", "ProjetoProdutivoController:deleteFile");
        $this->put("/filestransfer/{codprojeto}/{idorigem}", "ProjetoProdutivoController:filesTransfer");
        $this->put("/filescopy/{codprojeto}/{idorigem}", "ProjetoProdutivoController:filesCopy");
        $this->post("/add-multi-estagios/{codestagio}", "ProjetoProdutivoController:addMultiEstagios");
    });

    $this->group('/posicoesaatleta', function () {
        $this->get("", "PosicoesAtletaController:getList");
        $this->get("/{id}", "PosicoesAtletaController:getOne");
        $this->post("", "PosicoesAtletaController:save");
        $this->put("/{id}", "PosicoesAtletaController:save");
        $this->delete("/{id}", "PosicoesAtletaController:remove");
        $this->post("/delete", "PosicoesAtletaController:removeMulti");
        $this->patch("/ativar", "PosicoesAtletaController:activateMulti");
        $this->patch("/desativar", "PosicoesAtletaController:deactivateMulti");
    });

    $this->group('/categoriasaatleta', function () {
        $this->get("", "CategoriasAtletaController:getList");
        $this->get("/{id}", "CategoriasAtletaController:getOne");
        $this->post("", "CategoriasAtletaController:save");
        $this->put("/{id}", "CategoriasAtletaController:save");
        $this->delete("/{id}", "CategoriasAtletaController:remove");
        $this->post("/delete", "CategoriasAtletaController:removeMulti");
        $this->patch("/ativar", "CategoriasAtletaController:activateMulti");
        $this->patch("/desativar", "CategoriasAtletaController:deactivateMulti");
    });

    $this->group('/turmasaatleta', function () {
        $this->get("", "TurmasAtletaController:getList");
        $this->get("/{id}", "TurmasAtletaController:getOne");
        $this->post("", "TurmasAtletaController:save");
        $this->put("/{id}", "TurmasAtletaController:save");
        $this->delete("/{id}", "TurmasAtletaController:remove");
        $this->post("/delete", "TurmasAtletaController:removeMulti");
        $this->patch("/ativar", "TurmasAtletaController:activateMulti");
        $this->patch("/desativar", "TurmasAtletaController:deactivateMulti");
    });

    $this->group('/locaisavaliacao', function () {
        $this->get("", "LocaisAvaliacaoController:getList");
        $this->get("/{id}", "LocaisAvaliacaoController:getOne");
        $this->post("", "LocaisAvaliacaoController:save");
        $this->put("/{id}", "LocaisAvaliacaoController:save");
        $this->delete("/{id}", "LocaisAvaliacaoController:remove");
        $this->post("/delete", "LocaisAvaliacaoController:removeMulti");
        $this->patch("/ativar", "LocaisAvaliacaoController:activateMulti");
        $this->patch("/desativar", "LocaisAvaliacaoController:deactivateMulti");
    });

    $this->group('/finalidadesavaliacaocoletiva', function () {
        $this->get("", "FinalidadesAvaliacaoColetivaController:getList");
        $this->get("/{id}", "FinalidadesAvaliacaoColetivaController:getOne");
        $this->post("", "FinalidadesAvaliacaoColetivaController:save");
        $this->put("/{id}", "FinalidadesAvaliacaoColetivaController:save");
        $this->delete("/{id}", "FinalidadesAvaliacaoColetivaController:remove");
        $this->post("/delete", "FinalidadesAvaliacaoColetivaController:removeMulti");
        $this->patch("/ativar", "FinalidadesAvaliacaoColetivaController:activateMulti");
        $this->patch("/desativar", "FinalidadesAvaliacaoColetivaController:deactivateMulti");
    });

    $this->group('/objetivosavaliacaoindividual', function () {
        $this->get("", "ObjetivosAvaliacaoIndividualController:getList");
        $this->get("/{id}", "ObjetivosAvaliacaoIndividualController:getOne");
        $this->post("", "ObjetivosAvaliacaoIndividualController:save");
        $this->put("/{id}", "ObjetivosAvaliacaoIndividualController:save");
        $this->delete("/{id}", "ObjetivosAvaliacaoIndividualController:remove");
        $this->post("/delete", "ObjetivosAvaliacaoIndividualController:removeMulti");
        $this->patch("/ativar", "ObjetivosAvaliacaoIndividualController:activateMulti");
        $this->patch("/desativar", "ObjetivosAvaliacaoIndividualController:deactivateMulti");
    });

    $this->group('/finalidadesatendimentoclinico', function () {
        $this->get("", "FinalidadesAtendimentoClinicoController:getList");
        $this->get("/{id}", "FinalidadesAtendimentoClinicoController:getOne");
        $this->post("", "FinalidadesAtendimentoClinicoController:save");
        $this->put("/{id}", "FinalidadesAtendimentoClinicoController:save");
        $this->delete("/{id}", "FinalidadesAtendimentoClinicoController:remove");
        $this->post("/delete", "FinalidadesAtendimentoClinicoController:removeMulti");
        $this->patch("/ativar", "FinalidadesAtendimentoClinicoController:activateMulti");
        $this->patch("/desativar", "FinalidadesAtendimentoClinicoController:deactivateMulti");
    });

    $this->group('/aditivosimuladorrentabilidade', function () {
        $this->get("", "AditivoSimuladorRentabilidadeController:getList");
        $this->get("/{id}", "AditivoSimuladorRentabilidadeController:getOne");
        $this->post("", "AditivoSimuladorRentabilidadeController:save");
        $this->put("/{id}", "AditivoSimuladorRentabilidadeController:save");
        $this->delete("/{id}", "AditivoSimuladorRentabilidadeController:remove");
        $this->post("/delete", "AditivoSimuladorRentabilidadeController:removeMulti");
        $this->patch("/ativar", "AditivoSimuladorRentabilidadeController:activateMulti");
        $this->patch("/desativar", "AditivoSimuladorRentabilidadeController:deactivateMulti");
    });

    $this->group('/pesquisas', function () {
        $this->get("", "PesquisasController:getList");
        $this->get("/{id}", "PesquisasController:getOne");
        $this->post("", "PesquisasController:save");
        $this->put("/{id}", "PesquisasController:save");
        $this->delete("/{id}", "PesquisasController:remove");
        $this->post("/delete", "PesquisasController:removeMulti");
        $this->patch("/ativar", "PesquisasController:activateMulti");
        $this->patch("/desativar", "PesquisasController:deactivateMulti");

        // Perguntas
        $this->group('/perguntas/{codpesquisa}', function () {
            $this->get("", "PesquisasController:getListPerguntas");
            $this->get("/{codperguntapesquisa}", "PesquisasController:getOnePerguntas");
            $this->post("", "PesquisasController:savePerguntas");
            $this->put("/{codperguntapesquisa}", "PesquisasController:savePerguntas");
            $this->delete("/{codperguntapesquisa}", "PesquisasController:removePerguntas");
            $this->post("/delete", "PesquisasController:removeMultiPerguntas");
        });

        // Opções Respostas
        $this->group('/opcoesresposta/{codperguntapesquisa}', function () {
            $this->get("", "PesquisasController:getListOpcoesResposta");
            $this->get("/{codopcaorespostapesquisa}", "PesquisasController:getOneOpcoesResposta");
            $this->post("", "PesquisasController:saveOpcoesResposta");
            $this->put("/{codopcaorespostapesquisa}", "PesquisasController:saveOpcoesResposta");
            $this->delete("/{codopcaorespostapesquisa}", "PesquisasController:removeOpcoesResposta");
            $this->post("/delete", "PesquisasController:removeMultiOpcoesResposta");
        });
    });

    $this->group('/avaliacoescoletivas', function () {
        $this->get("", "AvaliacoesColetivasController:getList");
        $this->get("/{id}", "AvaliacoesColetivasController:getOne");
        $this->get("/{id}/atletas", "AvaliacoesColetivasController:getAvaliacaoAtletas");
        //$this->get("/{id}/imprimir-scout", "AvaliacoesColetivasController:printScout");
        $this->get("/{id}/pesquisas/{codpesquisa}", "PesquisasController:getPesquisaAvaliacaoColetiva");
        $this->post("", "AvaliacoesColetivasController:save");
        $this->post("/{id}/avaliacaoindividual/{codobjetivoavaliacaoindividual}", "AvaliacoesColetivasController:gerarAvaliacaoIndividual");
        $this->put("/{id}", "AvaliacoesColetivasController:save");
        $this->delete("/{id}", "AvaliacoesColetivasController:remove");
        $this->post("/delete", "AvaliacoesColetivasController:removeMulti");
        $this->patch("/ativar", "AvaliacoesColetivasController:activateMulti");
        $this->patch("/desativar", "AvaliacoesColetivasController:deactivateMulti");
        $this->post("/{id}/arquivos", "AvaliacoesColetivasController:insertFile");
        $this->delete("/{id}/arquivos/{codfile}", "AvaliacoesColetivasController:deleteFile");
    });

    $this->group('/avaliacoesindividuais', function () {
        $this->get("", "AvaliacoesIndividuaisController:getList");
        $this->get("/{id}", "AvaliacoesIndividuaisController:getOne");
        $this->get("/{id}/pesquisas/{codpesquisa}", "PesquisasController:getPesquisaAvaliacaoIndividual");
        $this->post("", "AvaliacoesIndividuaisController:save");
        $this->put("/{id}", "AvaliacoesIndividuaisController:save");
        $this->delete("/{id}", "AvaliacoesIndividuaisController:remove");
        $this->post("/delete", "AvaliacoesIndividuaisController:removeMulti");
        $this->patch("/ativar", "AvaliacoesIndividuaisController:activateMulti");
        $this->patch("/desativar", "AvaliacoesIndividuaisController:deactivateMulti");
        $this->post("/{id}/arquivos", "AvaliacoesIndividuaisController:insertFile");
        $this->delete("/{id}/arquivos/{codfile}", "AvaliacoesIndividuaisController:deleteFile");
    });

    $this->group('/atendimentosclinicos', function () {
        $this->get("", "AtendimentosClinicosController:getList");
        $this->get("/{id}", "AtendimentosClinicosController:getOne");
        $this->get("/anamnese/{codpaciente}/{codfinalidade}", "AtendimentosClinicosController:getAnamnese");
        $this->get("/{id}/pesquisas/{codpesquisa}", "PesquisasController:getPesquisaAtendimentoClinico");
        $this->post("", "AtendimentosClinicosController:save");
        $this->post("/{id}/iniciar-tratamento", "AtendimentosClinicosController:startCare");
        $this->put("/{id}", "AtendimentosClinicosController:save");
        $this->delete("/{id}", "AtendimentosClinicosController:remove");
        $this->post("/delete", "AtendimentosClinicosController:removeMulti");
        $this->patch("/ativar", "AtendimentosClinicosController:activateMulti");
        $this->patch("/desativar", "AtendimentosClinicosController:deactivateMulti");
        $this->post("/{id}/arquivos", "AtendimentosClinicosController:insertFile");
        $this->delete("/{id}/arquivos/{codfile}", "AtendimentosClinicosController:deleteFile");
        $this->post("/{id}/alta", "AtendimentosClinicosController:saveAlta");
    });

    $this->group('/etapaspedidoscompras', function () {
        $this->get("", "EtapasPedidosCompraController:getList");
        $this->get("/{id}", "EtapasPedidosCompraController:getOne");
        $this->post("", "EtapasPedidosCompraController:save");
        $this->put("/{id}", "EtapasPedidosCompraController:save");
        $this->delete("/{id}", "EtapasPedidosCompraController:remove");
        $this->post("/delete", "EtapasPedidosCompraController:removeMulti");
        $this->patch("/ativar", "EtapasPedidosCompraController:activateMulti");
        $this->patch("/desativar", "EtapasPedidosCompraController:deactivateMulti");
    });

    $this->group('/pedidocompras', function () {

        $this->post("/exportar/{codgatewaymarketplace}", "PedidoComprasController:exportSelectedToMarketplace");
        $this->post("/exportar/{codgatewaymarketplace}/{codpedidocompra}", "PedidoComprasController:exportOneToMarketplace");
        $this->post("/exportar-pedido-venda/{codgatewaymarketplace}", "PedidoComprasController:exportSelectedToMarketplaceSaleOrder");
        $this->post("/exportar-pedido-venda/{codgatewaymarketplace}/{codpedidocompra}", "PedidoComprasController:exportOneToMarketplaceSaleOrder");
        $this->patch("/sincronizar-status/{codgatewaymarketplace}", "PedidoComprasController:syncStatusSelectedToMarketplace");
        $this->patch("/sincronizar-status/{codgatewaymarketplace}/{codpedidocompra}", "PedidoComprasController:syncStatusOneToMarketplace");

        $this->get("", "PedidoComprasController:getList");
        $this->get("/{id}", "PedidoComprasController:getOne");
        //$this->get("/{id}/imprimir", "PedidoComprasController:print");
        $this->post("", "PedidoComprasController:save");
        $this->put("/{id}", "PedidoComprasController:save");
        $this->delete("/{id}", "PedidoComprasController:remove");
        $this->post("/delete", "PedidoComprasController:removeMulti");
        $this->patch("/ativar", "PedidoComprasController:activateMulti");
        $this->patch("/desativar", "PedidoComprasController:deactivateMulti");

        // Itens
        $this->group('/itens/{codpedidocompra}', function () {
            $this->get("", "PedidoComprasController:getListItens");
            $this->get("/{codprodutopedidocompra}", "PedidoComprasController:getOneItens");
            $this->post("", "PedidoComprasController:saveItens");
            $this->put("/{codprodutopedidocompra}", "PedidoComprasController:saveItens");
            $this->delete("/{codprodutopedidocompra}", "PedidoComprasController:removeItens");
            $this->post("/delete", "PedidoComprasController:removeMultiItens");
        });

        // Etapas
        $this->group('/etapas/{codpedidocompra}', function () {
            $this->get("", "PedidoComprasController:getListEtapas");
            $this->get("/{codrelacaoetapapedidocompra}", "PedidoComprasController:getOneEtapas");
            $this->post("", "PedidoComprasController:saveEtapas");
            $this->put("/{codrelacaoetapapedidocompra}", "PedidoComprasController:saveEtapas");
            $this->delete("/{codrelacaoetapapedidocompra}", "PedidoComprasController:removeEtapas");
            $this->post("/delete", "PedidoComprasController:removeMultiEtapas");
        });
    });

    $this->group('/funcoesusuario', function () {
        $this->get("", "FuncoesUsuarioController:getList");
        $this->get("/{id}", "FuncoesUsuarioController:getOne");
        $this->post("", "FuncoesUsuarioController:save");
        $this->put("/{id}", "FuncoesUsuarioController:save");
        $this->delete("/{id}", "FuncoesUsuarioController:remove");
        $this->post("/delete", "FuncoesUsuarioController:removeMulti");
        $this->patch("/ativar", "FuncoesUsuarioController:activateMulti");
        $this->patch("/desativar", "FuncoesUsuarioController:deactivateMulti");
    });

    $this->group('/idioma', function () {
        $this->get("", "IdiomasController:getList");
        $this->get("/{id}", "IdiomasController:getOne");
        $this->post("", "IdiomasController:save");
        $this->put("/{id}", "IdiomasController:save");
        $this->delete("/{id}", "IdiomasController:remove");
        $this->post("/delete", "IdiomasController:removeMulti");
        $this->patch("/ativar", "IdiomasController:activateMulti");
        $this->patch("/desativar", "IdiomasController:deactivateMulti");
    });

    $this->group('/recursosinterface', function () {
        $this->get("", "RecursosInterfaceController:getList");
        $this->get("/{id}", "RecursosInterfaceController:getOne");
        $this->post("", "RecursosInterfaceController:save");
        $this->put("/{id}", "RecursosInterfaceController:save");
        $this->delete("/{id}", "RecursosInterfaceController:remove");
        $this->post("/delete", "RecursosInterfaceController:removeMulti");
        $this->patch("/ativar", "RecursosInterfaceController:activateMulti");
        $this->patch("/desativar", "RecursosInterfaceController:deactivateMulti");
        $this->post("/action/{id}", "RecursosInterfaceController:actionExecute");
        $this->get("/actions/{nomerota}", "RecursosInterfaceController:getActions");

    });

    $this->group('/itensopencart', function () {
        $this->get("", "ItensOpenCartController:getList");
        $this->get("/{id}", "ItensOpenCartController:getOne");
        $this->delete("/{id}", "ItensOpenCartController:remove");
        $this->post("/delete", "ItensOpenCartController:removeMulti");
        $this->patch("/ativar", "ItensOpenCartController:activateMulti");
        $this->patch("/desativar", "ItensOpenCartController:deactivateMulti");
    });

    $this->group('/permissoesapi', function () {
        $this->get("", "PermissoesApiController:getList");
        $this->get("/{id}", "PermissoesApiController:getOne");
        $this->post("", "PermissoesApiController:save");
        $this->put("/{id}", "PermissoesApiController:save");
        $this->delete("/{id}", "PermissoesApiController:remove");
        $this->post("/delete", "PermissoesApiController:removeMulti");
        $this->patch("/ativar", "PermissoesApiController:activateMulti");
        $this->patch("/desativar", "PermissoesApiController:deactivateMulti");
    });

    $this->group('/faturamentos', function () {
        $this->post("/exportar/{codgatewaymarketplace}", "FaturamentosController:exportSelectedToMarketplace");
        $this->post("/exportar/{codgatewaymarketplace}/{codfaturamento}", "FaturamentosController:exportOneToMarketplace");

        $this->get("/preview/{codgatewaymarketplace}", "FaturamentosController:getPreview");
        $this->post("/preview/{codgatewaymarketplace}", "FaturamentosController:saveFromPreview");

        $this->get("", "FaturamentosController:getList");
        $this->get("/{id}", "FaturamentosController:getOne");
        $this->get("/importar/{codgatewaymarketplace}", "FaturamentosController:importInvoicesFromMarketplace");
        $this->post("", "FaturamentosController:save");
        $this->put("/{id}", "FaturamentosController:save");
        $this->delete("/{id}", "FaturamentosController:remove");
        $this->post("/delete", "FaturamentosController:removeMulti");
        $this->patch("/ativar", "FaturamentosController:activateMulti");
        $this->patch("/desativar", "FaturamentosController:deactivateMulti");

        // Itens
        $this->group('/itens/{codfaturamento}', function () {
            $this->get("", "FaturamentosController:getListItens");
            $this->get("/{codprodutofaturamento}", "FaturamentosController:getOneItens");
            $this->post("", "FaturamentosController:saveItens");
            $this->put("/{codprodutofaturamento}", "FaturamentosController:saveItens");
            $this->delete("/{codprodutofaturamento}", "FaturamentosController:removeItens");
            $this->post("/delete", "FaturamentosController:removeMultiItens");
        });
    });

    $this->group('/departamentosusuario', function () {
        $this->get("", "DepartamentosUsuarioController:getList");
        $this->get("/{id}", "DepartamentosUsuarioController:getOne");
        $this->post("", "DepartamentosUsuarioController:save");
        $this->put("/{id}", "DepartamentosUsuarioController:save");
        $this->delete("/{id}", "DepartamentosUsuarioController:remove");
        $this->post("/delete", "DepartamentosUsuarioController:removeMulti");
        $this->patch("/ativar", "DepartamentosUsuarioController:activateMulti");
        $this->patch("/desativar", "DepartamentosUsuarioController:deactivateMulti");
    });

    $this->group('/gruposusuario', function () {
        $this->get("", "GruposUsuariosController:getList");
        $this->get("/{id}", "GruposUsuariosController:getOne");
        $this->get("/{id}/permissoes", "GruposUsuariosController:getGroupPermissions");
        $this->post("", "GruposUsuariosController:save");
        $this->put("/{id}", "GruposUsuariosController:save");
        $this->delete("/{id}", "GruposUsuariosController:remove");
        $this->post("/delete", "GruposUsuariosController:removeMulti");
        $this->patch("/ativar", "GruposUsuariosController:activateMulti");
        $this->patch("/desativar", "GruposUsuariosController:deactivateMulti");

    });

    $this->group('/departamentosticketatendimento', function () {
        $this->get("", "DepartamentosTicketAtendimentoController:getList");
        $this->get("/{id}", "DepartamentosTicketAtendimentoController:getOne");
        $this->post("", "DepartamentosTicketAtendimentoController:save");
        $this->put("/{id}", "DepartamentosTicketAtendimentoController:save");
        $this->delete("/{id}", "DepartamentosTicketAtendimentoController:remove");
        $this->post("/delete", "DepartamentosTicketAtendimentoController:removeMulti");
        $this->patch("/ativar", "DepartamentosTicketAtendimentoController:activateMulti");
        $this->patch("/desativar", "DepartamentosTicketAtendimentoController:deactivateMulti");
    });

    $this->group('/statusticketatendimento', function () {
        $this->get("", "StatusTicketAtendimentoController:getList");
        $this->get("/{id}", "StatusTicketAtendimentoController:getOne");
        $this->post("", "StatusTicketAtendimentoController:save");
        $this->put("/{id}", "StatusTicketAtendimentoController:save");
        $this->delete("/{id}", "StatusTicketAtendimentoController:remove");
        $this->post("/delete", "StatusTicketAtendimentoController:removeMulti");
        $this->patch("/ativar", "StatusTicketAtendimentoController:activateMulti");
        $this->patch("/desativar", "StatusTicketAtendimentoController:deactivateMulti");
    });

    $this->group('/ticketsatendimento', function () {
        $this->get("", "TicketsAtendimentoController:getList");
        $this->get("/{id}", "TicketsAtendimentoController:getOne");
        $this->post("", "TicketsAtendimentoController:save");
        $this->put("/{id}", "TicketsAtendimentoController:save");
        $this->delete("/{id}", "TicketsAtendimentoController:remove");
        $this->post("/delete", "TicketsAtendimentoController:removeMulti");
        $this->patch("/ativar", "TicketsAtendimentoController:activateMulti");
        $this->patch("/desativar", "TicketsAtendimentoController:deactivateMulti");
        $this->post("/{id}/arquivos", "TicketsAtendimentoController:insertFile");
        $this->post("/{id}/arquivos/{codfile}/assinar", "TicketsAtendimentoController:signDocument");
        $this->delete("/{id}/arquivos/{codfile}", "TicketsAtendimentoController:deleteFile");

        // Interações
        $this->group('/interacoes/{codticketatendimento}', function () {
            $this->get("", "TicketsAtendimentoController:getListInteracoes");
            $this->get("/{codinteracaoticketsatendimento}", "TicketsAtendimentoController:getOneInteracoes");
            $this->post("", "TicketsAtendimentoController:saveInteracoes");
            $this->put("/{codinteracaoticketsatendimento}", "TicketsAtendimentoController:saveInteracoes");
            $this->delete("/{codinteracaoticketsatendimento}", "TicketsAtendimentoController:removeInteracoes");
            $this->post("/delete", "TicketsAtendimentoController:removeMultiInteracoes");
        });
    });

    $this->group('/motivosticketsatendimento', function () {

        $this->get("", "MotivosTicketsAtendimentoController:getList");
        $this->get("/{id}", "MotivosTicketsAtendimentoController:getOne");
        $this->post("", "MotivosTicketsAtendimentoController:save");
        $this->put("/{id}", "MotivosTicketsAtendimentoController:save");
        $this->delete("/{id}", "MotivosTicketsAtendimentoController:remove");
        $this->post("/delete", "MotivosTicketsAtendimentoController:removeMulti");
        $this->patch("/ativar", "MotivosTicketsAtendimentoController:activateMulti");
        $this->patch("/desativar", "MotivosTicketsAtendimentoController:deactivateMulti");

        $this->group('/etapas/{id}', function () {
            $this->get("", "MotivosTicketsAtendimentoController:getListEtapas");
            $this->get("/{codetapa}", "MotivosTicketsAtendimentoController:getOneEtapas");
            $this->post("", "MotivosTicketsAtendimentoController:saveEtapas");
            $this->put("/{codetapa}", "MotivosTicketsAtendimentoController:saveEtapas");
            $this->delete("/{codetapa}", "MotivosTicketsAtendimentoController:removeEtapas");
            $this->post("/delete", "MotivosTicketsAtendimentoController:removeMultiEtapas");
        });

    });

    $this->group('/etapasmotivosticketsatendimentos', function () {

        $this->get("", "EtapasMotivosTicketsAtendimentosController:getList");
    });

    $this->group('/bi', function () {
        $this->get("/avaliacoes-individuais", "BiController:avaliacoesIndividuais");
        $this->get("/avaliacoes-individuais/exportar", "BiController:avaliacoesIndividuaisExport");
        $this->get("/avaliacoes-coletivas", "BiController:avaliacoesColetivas");
        $this->get("/avaliacoes-coletivas/exportar", "BiController:avaliacoesColetivasExport");
    });

    $this->group('/permissoesmarketplace', function () {
        $this->get("", "PermissoesMarketplaceController:getList");
        $this->get("/{id}", "PermissoesMarketplaceController:getOne");
        $this->post("", "PermissoesMarketplaceController:save");
        $this->put("/{id}", "PermissoesMarketplaceController:save");
        $this->delete("/{id}", "PermissoesMarketplaceController:remove");
        $this->post("/delete", "PermissoesMarketplaceController:removeMulti");
        $this->patch("/ativar", "PermissoesMarketplaceController:activateMulti");
        $this->patch("/desativar", "PermissoesMarketplaceController:deactivateMulti");
    });

    $this->group('/seriesnotas', function () {
        $this->get("", "SeriesNotasController:getList");
        $this->get("/{id}", "SeriesNotasController:getOne");
        $this->post("", "SeriesNotasController:save");
        $this->put("/{id}", "SeriesNotasController:save");
        $this->delete("/{id}", "SeriesNotasController:remove");
        $this->post("/delete", "SeriesNotasController:removeMulti");
        $this->patch("/ativar", "SeriesNotasController:activateMulti");
        $this->patch("/desativar", "SeriesNotasController:deactivateMulti");
    });

    $this->group('/spednfe', function () {
        $this->get("", "SpedNfeController:getList");
        $this->get("/{id}", "SpedNfeController:getOne");

        // Mensagens
        $this->group('/mensagens/{codspednfe}', function () {
            $this->get("", "SpedNfeController:getListMensagens");
            $this->get("/{codmensagenspednfe}", "SpedNfeController:getOneMensagens");
        });
    });

    $this->group('/certificados', function () {
        $this->get("", "CertificadosController:getList");
        $this->get("/{id}", "CertificadosController:getOne");
        $this->post("", "CertificadosController:save");
        $this->put("/{id}", "CertificadosController:save");
        $this->delete("/{id}", "CertificadosController:remove");
        $this->post("/delete", "CertificadosController:removeMulti");
        $this->patch("/ativar", "CertificadosController:activateMulti");
        $this->patch("/desativar", "CertificadosController:deactivateMulti");
    });

    $this->group('/boletos', function () {
        $this->get("", "BoletosController:getList");
        $this->get("/{id}", "BoletosController:getOne");
        $this->get("/{id}/pdf", "BoletosController:download");
        $this->post("", "BoletosController:save");
        $this->put("/{id}", "BoletosController:save");
        $this->delete("/{id}", "BoletosController:remove");
        $this->post("/delete", "BoletosController:removeMulti");
        $this->patch("/ativar", "BoletosController:activateMulti");
        $this->patch("/desativar", "BoletosController:deactivateMulti");
        $this->post("/{id}", "BoletosController:enviarParaBanco");
    });

    $this->group('/borderos', function () {
        $this->get("", "BorderosController:getList");
        $this->get("/{id}", "BorderosController:getOne");
        $this->post("", "BorderosController:save");
        $this->put("/{id}", "BorderosController:save");
        $this->delete("/{id}", "BorderosController:remove");
        $this->post("/delete", "BorderosController:removeMulti");
        $this->patch("/ativar", "BorderosController:activateMulti");
        $this->patch("/desativar", "BorderosController:deactivateMulti");
    });

    $this->group('/orcamentospaineisenergia', function () {
        $this->get("", "OrcamentosPaineisEnergiaController:getList");
        $this->get("/kit/{potencianecessaria}/{tipopadrao}", "OrcamentosPaineisEnergiaController:getKit");
        $this->get("/{id}", "OrcamentosPaineisEnergiaController:getOne");
        //$this->get("/{id}/imprimir", "OrcamentosPaineisEnergiaController:print");
        $this->post("", "OrcamentosPaineisEnergiaController:save");
        $this->put("/{id}", "OrcamentosPaineisEnergiaController:save");
        $this->delete("/{id}", "OrcamentosPaineisEnergiaController:remove");
        $this->post("/delete", "OrcamentosPaineisEnergiaController:removeMulti");
        $this->patch("/ativar", "OrcamentosPaineisEnergiaController:activateMulti");
        $this->patch("/desativar", "OrcamentosPaineisEnergiaController:deactivateMulti");
    });

    $this->group('/tipospacote', function () {
        $this->get("", "TiposPacoteController:getList");
        $this->get("/{id}", "TiposPacoteController:getOne");
        $this->post("", "TiposPacoteController:save");
        $this->put("/{id}", "TiposPacoteController:save");
        $this->delete("/{id}", "TiposPacoteController:remove");
        $this->post("/delete", "TiposPacoteController:removeMulti");
        $this->patch("/ativar", "TiposPacoteController:activateMulti");
        $this->patch("/desativar", "TiposPacoteController:deactivateMulti");
    });

    $this->group('/etapaspedidosgatewaymarketplace', function () {
        $this->get("", "EtapasPedidosGatewayMarketplaceController:getList");
        $this->get("/{id}", "EtapasPedidosGatewayMarketplaceController:getOne");
        $this->post("", "EtapasPedidosGatewayMarketplaceController:save");
        $this->put("/{id}", "EtapasPedidosGatewayMarketplaceController:save");
        $this->delete("/{id}", "EtapasPedidosGatewayMarketplaceController:remove");
        $this->post("/delete", "EtapasPedidosGatewayMarketplaceController:removeMulti");
        $this->patch("/ativar", "EtapasPedidosGatewayMarketplaceController:activateMulti");
        $this->patch("/desativar", "EtapasPedidosGatewayMarketplaceController:deactivateMulti");
    });

    $this->group('/statusenvioapi', function () {
        $this->get("", "StatusEnvioApiController:get");
    });

    $this->group('/nucleosesportivos', function () {
        $this->get("", "NucleosEsportivosController:getList");
        $this->get("/{id}", "NucleosEsportivosController:getOne");
        $this->post("", "NucleosEsportivosController:save");
        $this->put("/{id}", "NucleosEsportivosController:save");
        $this->delete("/{id}", "NucleosEsportivosController:remove");
        $this->post("/delete", "NucleosEsportivosController:removeMulti");
        $this->patch("/ativar", "NucleosEsportivosController:activateMulti");
        $this->patch("/desativar", "NucleosEsportivosController:deactivateMulti");
    });

    $this->group('/escalas-esportivas', function () {
        $this->get("/competicao", "EscalasEsportivasController:printCompeticao");
    });

    $this->group('/instanciasworkers', function () {
        $this->get("", "InstanciasWorkersController:getList");
        $this->get("/{id}", "InstanciasWorkersController:getOne");
        $this->post("", "InstanciasWorkersController:save");
        $this->put("/{id}", "InstanciasWorkersController:save");
        $this->delete("/{id}", "InstanciasWorkersController:remove");
        $this->post("/delete", "InstanciasWorkersController:removeMulti");
        $this->patch("/ativar", "InstanciasWorkersController:activateMulti");
        $this->patch("/desativar", "InstanciasWorkersController:deactivateMulti");
    });

    $this->group('/workerprodutosmarketplaces', function () {
        $this->get("", "WorkerProdutosMarketPlacesController:getList");
        $this->get("/{id}", "WorkerProdutosMarketPlacesController:getOne");
        $this->delete("/{id}", "WorkerProdutosMarketPlacesController:remove");
        $this->post("/delete", "WorkerProdutosMarketPlacesController:removeMulti");
    });

    $this->group('/diretoriosged', function () {
        $this->get("", "DiretoriosGedController:getList");
        $this->get("/arvore", "DiretoriosGedController:getArvore");
        $this->get("/{id}", "DiretoriosGedController:getOne");
        $this->post("", "DiretoriosGedController:save");
        $this->put("/{id}", "DiretoriosGedController:save");
        $this->delete("/{id}", "DiretoriosGedController:remove");
        $this->post("/delete", "DiretoriosGedController:removeMulti");
        $this->patch("/ativar", "DiretoriosGedController:activateMulti");
        $this->patch("/desativar", "DiretoriosGedController:deactivateMulti");
    });

    $this->group('/arquivosged', function () {
        $this->get("", "ArquivosGedController:getList");
        $this->get("/{id}", "ArquivosGedController:getOne");
        $this->post("", "ArquivosGedController:save");
        $this->put("/{id}", "ArquivosGedController:save");
        $this->delete("/{id}", "ArquivosGedController:remove");
        $this->post("/delete", "ArquivosGedController:removeMulti");
        $this->patch("/ativar", "ArquivosGedController:activateMulti");
        $this->patch("/desativar", "ArquivosGedController:deactivateMulti");
        $this->post("/{id}/arquivos", "ArquivosGedController:insertFile");
        $this->delete("/{id}/arquivos/{codfile}", "ArquivosGedController:deleteFile");
    });

    $this->group('/agendamentos', function () {
        $this->get("", "AgendamentosController:getList");
        $this->get("/{id}", "AgendamentosController:getOne");
        $this->post("", "AgendamentosController:save");
        $this->put("/{id}", "AgendamentosController:save");
        $this->delete("/{id}", "AgendamentosController:remove");
        $this->post("/delete", "AgendamentosController:removeMulti");
    });

    $this->group('/checkinmercadorias', function () {
        $this->get("", "CheckinMercadoriasController:getList");
        $this->get("/{id}", "CheckinMercadoriasController:getOne");
        $this->post("", "CheckinMercadoriasController:save");
        $this->put("/{id}", "CheckinMercadoriasController:save");
        $this->delete("/{id}", "CheckinMercadoriasController:remove");
        $this->post("/delete", "CheckinMercadoriasController:removeMulti");
        $this->post("/{id}/imagens", "CheckinMercadoriasController:insertImage");
        $this->put("/{id}/imagens/ordenacao", "CheckinMercadoriasController:orderImages");
        $this->patch("/{id}/imagens/{codfotocadastro}", "CheckinMercadoriasController:definirCapaImage");
        $this->put("/{id}/imagens/{codfotocadastro}", "CheckinMercadoriasController:updateImage");
        $this->delete("/{id}/imagens/{codfotocadastro}", "CheckinMercadoriasController:deleteImage");
        $this->post("/{id}/imagens/delete", "CheckinMercadoriasController:deleteMultiImage");
    });

    $this->group('/movimentacoescreditocliente', function () {
        $this->get("", "MovimentacoesCreditoClienteController:getList");
        $this->get("/{id}", "MovimentacoesCreditoClienteController:getOne");
        $this->post("", "MovimentacoesCreditoClienteController:save");
    });

    $this->group('/tiposembalagem', function () {
        $this->get("", "TiposEmbalagemController:getList");
        $this->get("/{id}", "TiposEmbalagemController:getOne");
        $this->post("", "TiposEmbalagemController:save");
        $this->put("/{id}", "TiposEmbalagemController:save");
        $this->delete("/{id}", "TiposEmbalagemController:remove");
        $this->post("/delete", "TiposEmbalagemController:removeMulti");
        $this->patch("/ativar", "TiposEmbalagemController:activateMulti");
        $this->patch("/desativar", "TiposEmbalagemController:deactivateMulti");
    });

    $this->group('/solicitacoescompra', function () {
        $this->post("/pedido-compra", "SolicitacoesCompraController:createOrderMultiple");
        $this->post("/pedido-compra/{id}", "SolicitacoesCompraController:createOrder");

        $this->get("", "SolicitacoesCompraController:getList");
        $this->get("/{id}", "SolicitacoesCompraController:getOne");
        $this->post("", "SolicitacoesCompraController:save");
        $this->put("/{id}", "SolicitacoesCompraController:save");
        $this->delete("/{id}", "SolicitacoesCompraController:remove");
        $this->post("/delete", "SolicitacoesCompraController:removeMulti");
    });

    $this->group('/gatewayspagamento', function () {
        $this->get("", "GatewayPagamentoController:getList");
        $this->get("/{id}", "GatewayPagamentoController:getOne");
        $this->post("", "GatewayPagamentoController:save");
        $this->post("/check", "GatewayPagamentoController:check");
        $this->put("/{id}", "GatewayPagamentoController:save");
        $this->delete("/{id}", "GatewayPagamentoController:remove");
        $this->post("/delete", "GatewayPagamentoController:removeMulti");
        $this->patch("/ativar", "GatewayPagamentoController:activateMulti");
        $this->patch("/desativar", "GatewayPagamentoController:deactivateMulti");
        $this->post("/{id}/webhooks", "GatewayPagamentoController:criarWebhooks");
        $this->delete("/{id}/webhooks/{codwebhook}", "GatewayPagamentoController:excluirWebhooks");
        $this->post("/{id}/arquivos", "GatewayPagamentoController:insertFile");
        $this->delete("/{id}/arquivos/{codfile}", "GatewayPagamentoController:deleteFile");
    });

    $this->group('/filasatendimento', function () {
        $this->get("", "FilasAtendimentoController:getList");
        $this->get("/{id}", "FilasAtendimentoController:getOne");
        $this->post("", "FilasAtendimentoController:save");
        $this->put("/{id}", "FilasAtendimentoController:save");
        $this->delete("/{id}", "FilasAtendimentoController:remove");
        $this->post("/delete", "FilasAtendimentoController:removeMulti");
    });

    $this->group('/lotesproducao', function () {
        $this->get("", "LotesProducaoController:getList");
        $this->get("/{id}", "LotesProducaoController:getOne");
        $this->post("", "LotesProducaoController:save");
        $this->put("/{id}", "LotesProducaoController:save");
        $this->delete("/{id}", "LotesProducaoController:remove");
        $this->post("/delete", "LotesProducaoController:removeMulti");
    });

    $this->group('/etapasordemproducao', function () {
        $this->get("", "EtapasOrdemProducaoController:getList");
        $this->get("/{id}", "EtapasOrdemProducaoController:getOne");
        $this->post("", "EtapasOrdemProducaoController:save");
        $this->put("/{id}", "EtapasOrdemProducaoController:save");
        $this->delete("/{id}", "EtapasOrdemProducaoController:remove");
        $this->post("/delete", "EtapasOrdemProducaoController:removeMulti");
        $this->patch("/ativar", "EtapasOrdemProducaoController:activateMulti");
        $this->patch("/desativar", "EtapasOrdemProducaoController:deactivateMulti");
    });

    $this->group('/ordensproducao', function () {
        $this->get("", "OrdensProducaoController:getList");
        $this->get("/{id}", "OrdensProducaoController:getOne");
        $this->post("", "OrdensProducaoController:save");
        $this->put("/{id}", "OrdensProducaoController:save");
        $this->delete("/{id}", "OrdensProducaoController:remove");
        $this->post("/delete", "OrdensProducaoController:removeMulti");

        // Itens
        $this->group('/itens/{codordemproducao}', function () {
            $this->get("", "OrdensProducaoController:getListItens");
            $this->get("/{codprodutoordemproducao}", "OrdensProducaoController:getOneItens");
            $this->post("", "OrdensProducaoController:saveItens");
            $this->put("/{codprodutoordemproducao}", "OrdensProducaoController:saveItens");
            $this->delete("/{codprodutoordemproducao}", "OrdensProducaoController:removeItens");
            $this->post("/delete", "OrdensProducaoController:removeMultiItens");
        });

        $this->post("/{id}/arquivos", "OrdensProducaoController:insertFile");
        $this->delete("/{id}/arquivos/{codfile}", "OrdensProducaoController:deleteFile");
        $this->post("/{id}/arquivos/delete", "OrdensProducaoController:deleteMultiFile");
        $this->post("/add-multi-etapas/{codetapa}", "OrdensProducaoController:addMultiEtapas");

        // Etapas
        $this->group('/etapas/{codordemproducao}', function () {
            $this->get("", "OrdensProducaoController:getListEtapas");
            $this->get("/{codrelacaoetapa}", "OrdensProducaoController:getOneEtapas");
            $this->post("", "OrdensProducaoController:saveEtapas");
            $this->put("/{codrelacaoetapa}", "OrdensProducaoController:saveEtapas");
            $this->delete("/{codrelacaoetapa}", "OrdensProducaoController:removeEtapas");
            $this->post("/delete", "OrdensProducaoController:removeMultiEtapas");
        });
    });

    $this->group('/rich-text', function () {
        $this->post("", "ImagemController:uploadFromRichText");
    });

})->add(new SequenceAdminRoutesMiddleware())->add(new SequenceCompatibleVersionMiddleware());

// Outro crupo com o mesmo prefixo, mas sem o Middleware de verificação de versão
$app->group('/backend', function () {

    // $this->group('fotoscadastros', function () {
    //     $this->get("/get-image/{lg}/{id}", "ImagemController:img");
    // });

    $this->get("/get-image/rich-text/{name}", "ImagemController:getToRichText");
    $this->get("/get-image/{id}", "ImagemController:img");
    $this->get("/get-file/{id}", "FileController:fileReady");
    $this->get("/get-barcode/{codigoBarras}", "ProdutosController:gerarCodigoDeBarras");

    $this->group('/files', function () {
        $this->get("/{codfile}", "FileController:file");
        $this->get("/{codfile}/view", "FileController:fileView");
    });

    $this->group('/emails', function () {
        $this->post("/importar", "EmailsController:importPlan");
        $this->post("/importar-lista", "EmailsController:importByText");
        $this->get("/download/plan", "EmailsController:exportPlan");
    });

    // Regras Frete
    $this->group('/lojas', function () {
        $this->group('/regrasfrete/{codloja}', function () {
            $this->get("/baixar/plan", "LojasController:getPlanRegrasFrete");
            $this->post("/importar", "LojasController:setPlanRegrasFrete");
        });
    });

    $this->group('/cadastros', function () {
        $this->post("/import-plan", "CadastrosController:importPlan");
        $this->get("/export-plan/{codloja}", "CadastrosController:exportPlan");
    });
    //
    // Import & Export - Grupos de Usuarios - WP
    //
    $this->group('/gruposusuario', function () {
        $this->post("/{id}/import-plan", "GruposUsuariosController:importPlan");
        $this->get("/export-plan/{id}", "GruposUsuariosController:exportPlan");
    });

    $this->group('/estoques', function () {
        $this->post("/import-plan", "EstoquesController:importPlan");
    });

    $this->group('/gradeprodutos', function () {
        $this->post("/import-plan", "GradeProdutosController:importPlan");
        $this->get("/export-plan/{codloja}", "GradeProdutosController:exportPlan");
    });

    $this->group('/tabelaespecificacoesprodutos', function () {
        $this->post("/import-plan", "EspecificacoesProdutosController:importPlan");
        $this->get("/export-plan/{codloja}", "EspecificacoesProdutosController:exportPlan");
    });

    $this->group('/produtos', function () {
        //$this->get("/catalogo", "ReportsController:catalog");

        $this->get("/export-plan/{codloja}", "ProdutosController:exportPlan");
    });

    $this->group('/contasreceber', function () {
        $this->get("/export-plan/{codloja}", "ContasReceberController:exportPlan");
    });

    $this->group('/contaspagar', function () {
        $this->get("/export-plan/{codloja}", "ContasPagarController:exportPlan");
    });

    $this->group('/orcamentospaineisenergia', function () {
        $this->get("/{id}/imprimir", "OrcamentosPaineisEnergiaController:print");
    });

    $this->group('/avaliacoescoletivas', function () {
        $this->get("/{id}/imprimir-scout", "AvaliacoesColetivasController:printScout");
    });

    $this->group('/ordemservicos', function () {
        $this->get("/{id}/imprimir", "OrdemServicosController:print");
    });

    // estas rotas deverão voltar a passar pelo SequenceCompatibleVersionMiddleware assim que for incluido o componente
    // de visualização de relatorio no angular;
    $this->group('/orcamentovendas', function () {
        $this->get("/{id}/imprimir", "OrcamentoVendasController:print");
        $this->get("/projects/{id}/{codprojeto}/imprimir", "OrcamentoVendasController:printProject");
    });

    $this->group('/pedidocompras', function () {
        $this->get("/{id}/imprimir", "PedidoComprasController:print");
    });

    $this->group('/pedidovendas', function () {
        $this->get("/{id}/imprimir", "PedidoVendasController:print");
        $this->get("/{id}/imprimir-produtos-imagens", "PedidoVendasController:printProductsImg");
        $this->get("/{id}/arquivos/download", "PedidoVendasController:downloadMultiFile");
    });

    $this->group('/ordensproducao', function () {
        $this->get("/{id}/imprimir", "OrdensProducaoController:print");
        $this->get("/{id}/arquivos/download", "OrdensProducaoController:downloadMultiFile");
    });

    $this->group('/atendimentosclinicos', function () {
        $this->get("/{id}/imprimir", "AtendimentosClinicosController:print");
    });

    $this->group('/relatorios', function () {

        $this->get("/produtos", "ReportsController:products");
        $this->get("/inventario-produtos", "ReportsController:inventarioEstoqueProduto");
        $this->get("/produtos-empresa", "ReportsController:produtosEmpresa");

        $this->get("/epis", "ReportsController:epis");
        $this->get("/epis-cliente", "ReportsController:episCliente");
        $this->get("/epis-proximos-expiracao-uso", "ReportsController:episProximosExpiracaoUso");
        $this->get("/pedidos-venda", "ReportsController:pedidosDeVenda");
        $this->get("/abc-pedidos-venda", "ReportsController:abcPedidosDeVenda");
        $this->get("/epi-funcionario", "ReportsController:episFuncionario");
        $this->get("/entrega-epis", "ReportsController:entregaEpis");
        $this->get("/comprovantes-entrega", "ReportsController:comprovantesEntregaEpi");
        $this->get("/avaliacoes-individuais", "ReportsController:avaliacoesIndividuais");
        $this->get("/avaliacoes-coletivas", "ReportsController:avaliacoesColetivas");

        $this->get("/atletas", "ReportsController:atletas");

        $this->get("/comissoes-geradas", "ReportsController:commissionsGeneratedServiceOrders");

        $this->get("/contas-pagar", "ReportsController:billsPay");
        $this->get("/contas-receber", "ReportsController:billsReceive");
        $this->get("/livro-caixa", "ReportsController:cashBook");
        $this->get("/fluxo-caixa", "ReportsController:cashFlow");
        $this->get("/fluxo-caixa-horizontal", "ReportsController:horizontalCashFlow");
        $this->get("/fluxo-caixa-horizontal-fornecedor", "ReportsController:horizontalCashFlowSupplier");

        $this->get("/dre", "ReportsController:dre");
        $this->get("/dre-horizontal", "ReportsController:dreHorizontal");

        $this->get("/clientes", "ReportsController:customer");
        $this->get("/cadastros-enderecos", "ReportsController:cadastrosEnderecos");
        $this->get("/clientes-indicacao", "ReportsController:customerIndications");
        $this->get("/clientes-aniversariantes", "ReportsController:customerBirthday");
        $this->get("/clientes-profissoes", "ReportsController:customerOccupations");

        $this->get("/agendamentos", "ReportsController:schedule");
        $this->get("/projetos", "ReportsController:projects");

        $this->get("/catalogo", "ReportsController:catalog");
        $this->get("/catalogo/{lg}/{codloja}", "ReportsController:catalog");
        $this->get("/catalogo-produtos", "ReportsController:catalog");
        $this->get("/plano-contas", "ReportsController:accountPlanning");

        $this->get("/comissoes-geradas-os", "ReportsController:commissionsGeneratedServiceOrders");
        $this->get("/total-produtos-por-marketplace", "ReportsController:totalProdutosPorMarketplace");

        $this->get("/arquivosged", "ReportsController:arquivosGed");
        $this->get("/pedidos-compra", "ReportsController:pedidosDeCompra");
        
        $this->get("/ordens-servico", "ReportsController:serviceOrders");
        
        $this->get("/ordens-producao", "ReportsController:productionOrders");

        $this->get("/customer-services", "ReportsController:customerServices");
        

        $this->get("/lista-boletos", "ReportsController:listaBoletos");

        $this->get("/atendimento-clinico", "ReportsController:atendimentoClinico");

    });

})->add(new SequenceAdminRoutesMiddleware());
