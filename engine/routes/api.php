<?php

/***************************************************
 ***************************************************
 * ROTAS DA API 1.0
 * Todas os serviços externos que trazem dados ou
 * resgatam dados, devem passar por aqui.
 ***************************************************/
$app->group('/api/v1.0', function () {

    // Rota de autenticação para gestão de EPI sem Midleware
    // por motivos de autenticacao de usuario para APPs
    //$this->post("/gestao-epi/login", "LoginController:login");

    // Group protegido por Middleware de token de acesso
    $this->group("", function () {

        // Rotas de notificações para todos os módulos do sistema
        $this->get("/notificacoes-app", "NotificacoesController:getNotificacoesApp");

        // API GED
        $this->group("/ged", function () {

            $this->group("/diretorios", function () {
                $this->get("", "DiretoriosGedController:getArvoreToApi");
                $this->get("/{id}/arquivos", "ArquivosGedController:getAllFromDirectoryToApi");
            });
            
            $this->group("/arquivos", function () {
                $this->get("", "ArquivosGedController:getAllToApi");
                $this->get("/{id}", "ArquivosGedController:getOneToApi");
                $this->get("/{id}/compacted", "ArquivosGedController:downloadComapctedFilesToApi");
            });
        });

        // Rota de Dashboard
        $this->get("/dashboard/{codcliente}", "DashboardController:getAllToApi");

        // Rota de busca de CEP
        $this->get("/busca-cep/{cep}", "EnderecosController:getByCepToApi");

        // API de Check-in de mercadorias
        $this->group("/checkin-mercadorias", function () {
            $this->get("", "CheckinMercadoriasController:getAllToApi");
            $this->get("/{id}", "CheckinMercadoriasController:getOneToApi");
        });

        // API de Embalagens
        $this->group("/tipos-embalagem", function () {
            $this->get("", "TiposEmbalagemController:getAllToApi");
        });

        // API dos Pedidos de Compra
        $this->group("/pedidos-compra", function () {
            $this->get("", "PedidoComprasController:getAllToApi");
            $this->post("", "PedidoComprasController:saveToApi");
            $this->get("/etapas", "EtapasPedidosCompraController:getAllToApi");

            $this->group("/{id}", function () {
                $this->get("", "PedidoComprasController:getOneToApi");
                $this->put("", "PedidoComprasController:saveToApi");
                $this->patch("/atualiza-etapa", "PedidoComprasController:atualizaEtapaPedidoCompraDeFornecedor");
            });
        });

        // API dos Produtos Marketplaces
        $this->group("/produtos-marketplace", function () {
            $this->get("", "ProdutosMarketPlacesController:getAllToApi");
            $this->get("/{id}", "ProdutosMarketPlacesController:getOneToApi");
            $this->put("/anuncio/{idanuncio}", "ProdutosMarketPlacesController:saveByAnuncioToApi");
            $this->put("/receber-de-workers", "ProdutosMarketPlacesController:receiverFromWorkers");

            // retorna a lista de produtos do gateway filtrados por virgula.
            $this->get("/check-skus-gateway/{idgateway}", "ProdutosMarketPlacesController:getProdBySkuToApi");
            $this->put("/depurar-produtos", "ProdutosMarketPlacesController:depurarProdutosToApi");

        });

        // API dos Workers Produtos Marketplaces
        $this->group("/worker-produtos-marketplace", function () {

            // Recursos para grandes volumas de dados
            // a serem enviados ao marketplaces
            $this->post("/receber-lote", "WorkerProdutosMarketPlacesController:receberLoteApi");

        });

        // API dos Cadastros
        $this->group("/cadastros", function () {

            $this->get("", "CadastrosController:getAllToApi");
            $this->post("", "CadastrosController:saveToApi");
            $this->post("/login", "CadastrosController:loginApi");
            $this->post("/login/new-token", "TokenSenhasController:generateToApi");
            $this->get("/login/check-token/{token}", "TokenSenhasController:checkTokenToApi");
            $this->put("/ativacao/{hash}", "CadastrosController:activateToApi");

            $this->group("/{id}", function () {
                $this->get("", "CadastrosController:getOneToApi");
                $this->put("", "CadastrosController:saveToApi");
                $this->put("/senha", "CadastrosController:changePasswordApi");

                $this->group("/enderecos", function () {
                    $this->get("", "EnderecosController:getAllToApi");
                    $this->get("/{idendereco}", "EnderecosController:getOneToApi");
                    $this->post("", "EnderecosController:saveToApi");
                    $this->put("/{idendereco}", "EnderecosController:saveToApi");
                    $this->delete("/{idendereco}", "EnderecosController:removeToApi");
                });
            });
        });

        // API de Notas Fiscais
        $this->group("/faturamentos", function () {
            $this->get("", "FaturamentosController:getListToApi");
            $this->get("/{id}", "FaturamentosController:getOneToApi");
            $this->get("/referencia/{referencia}", "FaturamentosController:getOneByReferenceToApi");
        });

        // API de Solicitações de Compra
        $this->group("/solicitacoes-compra", function () {
            $this->get("", "SolicitacoesCompraController:getAllToApi");
            $this->post("", "SolicitacoesCompraController:saveToApi");

            $this->group("/{id}", function () {
                $this->get("", "SolicitacoesCompraController:getOneToApi");
                $this->put("", "SolicitacoesCompraController:saveToApi");
                $this->delete("", "SolicitacoesCompraController:removeToApi");
            });
        });

        // API de Lojas
        $this->group("/lojas", function () {
            $this->get("", "LojasController:getAllToApi");

            $this->group("/{id}", function () {
                $this->get("", "LojasController:getOneToApi");

                $this->group("/gateways", function () {
                    $this->get("", "GatewayMarketplaceController:getAllToApi");
                    $this->get("/{codgatewaymarketplace}", "GatewayMarketplaceController:getOneToApi");
                });

                $this->group("/gateways-pagamento", function () {
                    $this->get("", "GatewayPagamentoController:getAllToApi");

                    $this->group("/{codgatewaypagamento}", function () {
                        $this->get("", "GatewayPagamentoController:getOneToApi");
                        $this->post("/pedidos-venda/{codpedidovenda}", "GatewayPagamentoController:processaPagamentoPedidoVenda");
                        $this->post("/pedidos-compra/{codpedidocompra}", "GatewayPagamentoController:processaPagamentoPedidoCompra");
                    });
                });

                $this->group("/regras-frete", function () {
                    $this->get("", "LojasController:getAllRegraFreteToApi");
                    $this->get("/{codregrafrete}", "LojasController:getOneRegraFreteToApi");
                });

            });

        });

        // API dos Pedidos de Venda
        $this->group("/pedidos-venda", function () {

            $this->get("", "PedidoVendasController:getAllToApi");
            $this->post("", "PedidoVendasController:saveToApi");

            $this->group("/etapas", function () {
                $this->get("", "EtapasPedidosController:getAllToApi");
                $this->get("/{id}", "EtapasPedidosController:getOneToApi");
            });

            $this->get("/{id}", "PedidoVendasController:getOneToApi");
            $this->put("/{id}", "PedidoVendasController:saveToApi");
            $this->patch("/{id}/atualizar-etapa", "PedidoVendasController:atualizaEtapaPedidoVenda");
        });

        // API de Fornecedores
        $this->group("/fornecedores", function () {
            $this->get("", "FornecedoresController:getAllToApi");
            $this->post("", "FornecedoresController:saveToApi");

            $this->group("/{id}", function () {
                $this->get("", "FornecedoresController:getOneToApi");
                $this->put("", "FornecedoresController:saveToApi");
            });

        });

        // API de Fornecedores
        $this->group("/marcas", function () {
            $this->get("", "MarcasController:getAllToApi");
            $this->group("/{id}", function () {
                $this->get("", "MarcasController:getOneToApi");
            });
        });

        // API de Fornecedores
        $this->group("/categorias-produtos", function () {
            $this->get("", "CategoriasProdutosController:getAllToApi");

            $this->group("/{id}", function () {
                $this->get("", "CategoriasProdutosController:getOneToApi");
            });
        });

        $this->group("/descontosprodutosclientes", function () {
            $this->get("", "DescontosProdutosClientesController:getAllToApi");

            $this->group("/{id}", function () {
                $this->get("", "DescontosProdutosClientesController:getOneToApi");
            });
        });

        // API de Produtos
        $this->group("/produtos", function () {
            $this->get("", "ProdutosController:getAllToApi");
            $this->post("", "ProdutosController:saveToApi");

            $this->get("/disponibilidade/seek", "ProdutosController:getAllToApi");

            $this->get("/marcas-relacionadas", "ProdutosController:getMarcasRelacionadasToApi");

            $this->group("/grupos", function () {
                $this->get("", "GruposProdutos1Controller:getAllToApi");
                $this->post("", "GruposProdutos1Controller:saveToApi");

                $this->group("/{id}", function () {
                    $this->get("", "GruposProdutos1Controller:getOneToApi");
                    $this->put("", "GruposProdutos1Controller:saveToApi");
                });
            });

            $this->group("/categorias", function () {
                $this->get("", "CategoriasProdutosController:getAllToApi");
                $this->post("", "CategoriasProdutosController:saveToApi");

                $this->group("/{id}", function () {
                    $this->get("", "CategoriasProdutosController:getOneToApi");
                    $this->put("", "CategoriasProdutosController:saveToApi");
                });
            });

            $this->group("/estoque", function () {
                $this->put("/id", "EstoquesController:saveToApi");
                $this->put("/sku/{sku}", "EstoquesController:saveSkuToApi");
            });

            $this->group("/sku", function () {
                $this->group("/{sku}", function () {
                    $this->post("", "ProdutosController:saveSkuToApi");
                    $this->put("", "ProdutosController:saveSkuToApi");
                });
            });

            $this->group("/{id}", function () {
                $this->get("", "ProdutosController:getOneToApi");
                $this->put("", "ProdutosController:saveToApi");

                $this->group("/imagens", function () {
                    $this->post("", "ProdutosController:insertImageToApi");
                });

                $this->group("/grade", function () {
                    $this->get("", "GradeProdutosController:getAllToApi");
                    $this->post("", "GradeProdutosController:saveToApi");
                    $this->patch("", "GradeProdutosController:excluirToApi");
                    $this->post("/redefinir", "GradeProdutosController:redefineToApi");

                    $this->group("/{codgradeproduto}", function () {
                        $this->get("", "GradeProdutosController:getOneToApi");
                        $this->put("", "GradeProdutosController:saveToApi");
                        $this->patch("/ativar", "GradeProdutosController:ativarToApi");
                        $this->patch("/inativar", "GradeProdutosController:inativarToApi");
                    });
                });
            });
        });

        // API de Grupos/Especificações
        $this->group("/grupos-especificacoes", function () {
            $this->get("", "GrupoEspecificacoesController:getAllToApi");
            $this->post("", "GrupoEspecificacoesController:saveToApi");

            $this->group("/{id}", function () {
                $this->get("", "GrupoEspecificacoesController:getOneToApi");
                $this->put("", "GrupoEspecificacoesController:saveToApi");

                $this->group("/especificacoes", function () {
                    $this->get("", "EspecificacoesProdutosController:getAllToApi");
                    $this->post("", "EspecificacoesProdutosController:saveToApi");

                    $this->group("/{codespecificacaoproduto}", function () {
                        $this->get("", "EspecificacoesProdutosController:getOneToApi");
                        $this->put("", "EspecificacoesProdutosController:saveToApi");
                    });
                });
            });
        });

        // API de movimentações de crédito
        $this->group("/movimentacoes-credito-cliente", function () {
            $this->get("", "MovimentacoesCreditoClienteController:getAllToApi");
        });

        // API de Publicações
        $this->group("/publicacoes", function () {
            $this->get("", "PublicacoesController:getAllToApi");
            $this->get("/categorias", "CategoriasPublicacoesController:getAllToApi");
        });

        // API de Imagens
        $this->group("/imagens", function () {
            $this->get("/{id}", "ImagemController:img");
        });

        // API de Files
        $this->group("/files", function () {
            $this->get("/{id}", "FileController:fileReady");
            $this->get("/link/{link}", "FileController:getFileInJson");
        });

        // API de Tickets
        $this->group("/tickets", function () {

            $this->get("", "TicketsAtendimentoController:getAllToApi");
            $this->post("", "TicketsAtendimentoController:saveToApi");

            $this->get("/status", "StatusTicketAtendimentoController:getAllToApi");
            $this->get("/departamentos", "DepartamentosTicketAtendimentoController:getAllToApi");
            $this->get("/motivos", "MotivosTicketsAtendimentoController:getAllToApi");
            $this->get("/motivo/{codmotivo}", "MotivosTicketsAtendimentoController:getOneToApi");

            $this->group("/{id}", function () {

                $this->get("", "TicketsAtendimentoController:getOneToApi");

                $this->group("/interacoes", function () {
                    $this->post("", "TicketsAtendimentoController:saveInteracoesToApi");
                });

            });
        });

        $this->get("/estados", "EstadosController:getAllToApi");


        // API dos Pedidos de Venda
        $this->group("/sequence-custom-api", function () {

            $this->get("/{funcname}", "SequenceCustomApiController:getToApi");
            $this->post("/{funcname}", "SequenceCustomApiController:postToApi");
            //$this->delete("/{funcname}", "SequenceCustomApiController:deleteToApi");
            //$this->patch("/{funcname}", "SequenceCustomApiController:updateToApi");
       
        });

        // API da Gestão de EPIs
        $this->group("/gestao-epi", function () {

            $this->post("/login", "LoginController:login");

            $this->get("/notificacoes-app", "NotificacoesController:getNotificacoesApp");

            $this->get("/epis", "ProdutosController:getListEpis");

            $this->group("/motivos", function () {
                $this->get("", "MotivosMovimentoEpiController:getListAll");
                $this->get("/entrada", "MotivosMovimentoEpiController:getListEntrada");
                $this->get("/saida", "MotivosMovimentoEpiController:getListSaida");
            });

            $this->group("/empresas", function () {

                $this->get("", "CadastrosController:getListAll");

                $this->group("/{id}", function () {
                    $this->get("", "CadastrosController:getOne");
                    $this->get("/funcionarios", "FuncionariosController:getListCliente");
                    $this->get("/movimentos", "MovimentosEpiController:getListCliente");
                    $this->get("/movimentos/pendentes", "MovimentosEpiController:getListClientePendentes");
                    $this->get("/movimentos/finalizados", "MovimentosEpiController:getListClienteFinalizados");
                });
            });

            $this->group("/movimentos", function () {
                $this->get("", "MovimentosEpiController:getListAll");
                $this->get("/pendentes", "MovimentosEpiController:getListPendentes");
                $this->get("/finalizados", "MovimentosEpiController:getListFinalizados");
                $this->post("", "MovimentosEpiController:save");

                $this->group("/{id}", function () {
                    $this->get("", "MovimentosEpiController:getOne");
                    $this->put("", "MovimentosEpiController:save");
                    $this->delete("", "MovimentosEpiController:remove");

                    $this->group("/itens", function () {
                        $this->get("", "MovimentosEpiController:getListItens");
                        $this->get("/{codprodutomovimentoepi}", "MovimentosEpiController:getOneItens");
                        $this->post("", "MovimentosEpiController:saveItens");
                        $this->put("/{codprodutomovimentoepi}", "MovimentosEpiController:saveItens");
                        $this->delete("/{codprodutomovimentoepi}", "MovimentosEpiController:removeItens");
                    });
                    $this->get("/recibo", "MovimentosEpiController:getRecibo");
                    $this->group("/comprovante", function () {
                        $this->get("", "MovimentosEpiController:getComprovante");
                        $this->post("", "MovimentosEpiController:insertFile");
                    });
                });
            });
        });

        $this->group("/tabelasgenericas", function () {
            $this->get("", "TabelasGenericasController:getAllToApi");
        });

    })->add(new SequenceAPIMiddleware());

    // Obtem a imagem que retorna
    $this->post("/get-validate-users", "UsuariosController:checkValidation");

    // Lista produtos para googleshooping
    $this->get("/get-products/{lg}/{id}/{api}", "ProdutosMarketPlacesController:feed");

    // Obtem a imagem que retorna arquivo mimed (para o sequence)
    $this->get("/get-image/{lg}/{id}[/{dm}/{tm}]", "ImagemController:img");

    // Obtem a imagem que retorna base64
    $this->post("/get-image", "ImagemController:getImg");

    // Obtem arquivo mimed
    $this->get("/get-file/{lg}/{id}", "FileController:fileReady");

    // Obtem arquivo que retorna base64
    $this->post("/get-file", "FileController:getFile");

    // Insere arquivo que retorna base64
    $this->post("/set-files-base64", "FileController:setFilesBase64");

    // Obtem dados de publicações
    $this->post("/get-publishes", "PublicacoesController:lista");

    // Obtem
    $this->post("/get-publishes-categories", "PublicacoesController:listPublishesCategories");

    // Obtem
    $this->post("/get-publishes-periods", "PublicacoesController:listaPeriods");

    // Obtem
    $this->post("/get-publishes-entire-periods", "PublicacoesController:listaEntirePeriods");

    // Obtem produtos
    $this->post("/set-products", "ProdutosController:add");

    // Obtem produtos
    $this->post("/get-products", "ProdutosController:lista");

    // Obtem grupo de produtos
    $this->post("/get-recursive-group-products", "ProdutosController:listaGrupoRecursivos");

    // Obtem grupo de produtos
    $this->post("/get-smart-grid-menu", "GradeProdutosController:listSmartGrid");

    $this->post("/get-group-products-2", "GruposProdutos2Controller:lista");

    $this->post("/get-brands", "MarcasController:lista");

    // Obtem valores de frete
    $this->post("/get-calcfrete", "FreteController:calcular");

    // Obtem valores de frete
    $this->post("/get-frete-por-peso", "FreteController:getBySize");

    // Obtem itens do carrinho
    $this->post("/get-itensopencart", "ItensOpenCartController:lista");

    // insert ou update itens do carrinho
    $this->post("/set-itensopencart", "ItensOpenCartController:add");

    // insert ou update itens do carrinho
    $this->post("/set-duplicateopencart", "ItensOpenCartController:duplicateOpenCart");

    // Obtem avaliacoes do produto
    $this->post("/get-evaluation", "AvaliacoesProdutosController:lista");

    // insert ou update avaliacoes de produtos
    $this->post("/set-evaluation", "AvaliacoesProdutosController:add");

    // Obtem avaliacoes da publciacao
    $this->post("/get-evaluation-publishes", "AvaliacoesPublicacoesController:lista");

    // insert ou update avaliacoes de produtos
    $this->post("/set-evaluation-publishes", "AvaliacoesPublicacoesController:add");

    // change all status from itensopencart
    $this->post("/set-check-itensopencart", "ItensOpenCartController:checkItens");

    // Obtem registro dos itens favoritos
    $this->post("/get-itensfavoritos", "ItensFavoritosController:lista");

    // insert ou update itens dos favoritos
    $this->post("/set-itensfavoritos", "ItensFavoritosController:add");

    // Obtem lojas
    $this->post("/get-stores", "LojasController:lista");

    // Obtem tags (todas)
    $this->post("/get-tags", "TagsController:lista");

    // Obtem tags (todas relacionadas a publicacoes)
    $this->post("/get-relacoestags", "RelacoesTagsController:lista");

    // gera novo token para recuperaçao de senha
    $this->post("/get-tokensenhas", "TokenSenhasController:lista");

    // Obtem tokens
    $this->post("/set-tokensenhas", "TokenSenhasController:add");

    // Obtem cadastros (clientes)
    $this->post("/get-customers", "CadastrosController:lista");

    // Add cadastros (clientes)
    $this->post("/set-customers", "CadastrosController:add");

    // Add stages (etapas pedidos vendas)
    $this->post("/get-stagessalesorder", "RelacaoEtapasPedidosController:lista");

    // Add stages (etapas pedidos vendas)
    $this->post("/set-stagessalesorder", "RelacaoEtapasPedidosController:add");

    // Obtem enderecos (enderecos)
    $this->post("/get-addresses", "EnderecosController:lista");

    // Add address (address)
    $this->post("/set-addresses", "EnderecosController:add");

    // Add pedido vendas
    $this->post("/set-salesorder", "PedidoVendasController:add");

    // Add pedido from marketplace
    //$this->post("/set-salesorder", "PedidoVendasController:add");

    // get pedido vendas
    $this->post("/get-salesorder", "PedidoVendasController:lista");

    // Obtem estados brasileiros
    $this->post("/get-states", "EstadosController:lista");

    // get cupons
    $this->post("/get-cupom", "CuponsController:checkCupom");

    // Obtem lojas
    $this->post("/get-paymentconditions", "CondicoesFinanceiraController:lista");

    $this->post("/get-paymentfreeconditions", "CondicoesFinanceiraController:freeConditions");

    // insert push notificatin credentiais
    $this->post("/set-subscribe-to-web-push-notification[/{lg}/{cl}/{cu}]", "NotificacoesController:subscribe");

    // insert new credentiais to mail marketing
    $this->post("/set-newsletters", "EmailsController:signWebSite");

    // Obtem emails
    $this->post("/get-newsletters", "EmailsController:lista");

    // Obtem dados rápidos das tabelas genericas
    //$this -> get("get-tabelasgenericas/{lg}/{nome}/{campo}[/{value}]", "TabelasGenericasController:get");

    // Obtem tabelas genericas
    $this->post("/get-tabelasgenericas", "TabelasGenericasController:lista");

    // insert generic datas into table
    $this->post("/set-tabelasgenericas", "TabelasGenericasController:addGenericData");

    // Obtem lista de emaisl em excel
    $this->get("/get-excel-email/{lg}[/{codgrupoemail}]", "EmailsController:downloadExcel");

    // obtem o endereço pelo cep
    $this->post("/get-address-cep", "EnderecosController:getAddressByCep");

    // Obtem boleto
    $this->post("/get-boleto", "BoletosController:getBoleto");

    // Obtem dados de publicações
    $this->post("/get-pacotes", "PacotesController:listToApi");

    // get test acesso
    $this->get("/test", function () {
        return "acessando get";
    });

    // get test acesso
    $this->post("/test", function () {
        return "acessando post";
    });

    // Group protegido por Middleware de lg
    $this->group("/{lg}", function () {

        $this->group("/webhooks", function () {
            
            $this->group("/gateways-marketplace", function () {
                $this->group("/{id}", function () {
                    $this->post("/status-pedido-venda", "GatewayMarketplaceController:webhookStatusPedidoVendas");
                    $this->post("/estoque", "GatewayMarketplaceController:webhookEstoque");
                });
            });

            $this->group("/gateways-pagamento", function () {
                $this->group("/{id}", function () {
                    $this->post("", "GatewayPagamentoController:webhookProcessamento");
                });
            });

            $this->group("/bling", function () {
                $this->get("/auth/{id}", "GatewayMarketplaceController:webhookBlingAuth");
            });

            $this->group("/sequence-custom-api", function () {
                $this->get("/{funcname}", "SequenceCustomApiController:getWebhookToApi");
            });

            $this->group("/assinador", function () {
                $this->group("/{api}", function () {
                    $this->post("", "AssinadorDocumentosController:webhookProcessamento")->setName("webhookAssinador");
                });
            });

        });
    })->add(new SequenceCheckLgMiddleware());

});
// temporariamente comentado, pois precisa ser melhor analisado
//}) -> add(new RestrictRoute());
