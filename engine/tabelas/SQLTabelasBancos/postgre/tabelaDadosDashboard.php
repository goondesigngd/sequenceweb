<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'dadosdashboard';
$campoChave = 'coddadodashboard';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			nome		 	CHARACTER VARYING NULL,
			descricao	 	CHARACTER VARYING NULL,
			tipo			SMALLINT NULL,
			cor			 	CHARACTER VARYING NULL,
			icone		 	CHARACTER VARYING NULL,
			nomemetodo		CHARACTER VARYING NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN ordem INTEGER NOT NULL DEFAULT 0
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN link CHARACTER VARYING NULL
	");

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'Total de Pedidos (mês)', 'Soma do total de pedidos vendidos no mês', 1, 'primary', 'fas fa-dollar-sign fa-2x text-gray-300', 'getTotalPedidos', 1,'pedidoVendasLista'),
			(null, 'Qtd. Pedidos (mês)', 'Soma da quantidade de pedidos vendidos no mês', 1, 'success', 'fas fa-dollar-sign fa-2x text-gray-300', 'getQtdPedidos', 2,'pedidoVendasLista'),
			(null, 'Total Produtos Vendidos (mês)', 'Soma do total de produtos vendidos no mês', 1, 'danger', 'fas fa-dollar-sign fa-2x text-gray-300', 'getTotalProdutos', 3,''),
			(null, 'Qtd. Produtos Vendidos (mês)', 'Soma da quantidade de produtos vendidos no mês', 1, 'info', 'fas fa-dollar-sign fa-2x text-gray-300', 'getQtdProdutos', 4,''),
			(null, 'Novos Clientes (mês)', 'Cadastros realizados no mês', 1, 'info', 'fas fa-user-friends fa-2x text-gray-300', 'getTotalClientesMes', 5,''),
			(null, 'Total Avaliacoes (mês)', 'Avaliacoes realizados nos produtos da loja virtual', 1, 'warning', 'fas fa-star fa-2x text-gray-300', 'getTotalAvaliacoes', 6,''),
			(null, 'Carrinhos Estacionados', 'Carrinhos que aguardam conversao de vendas', 1, 'primary', 'fas fa-star fa-2x text-gray-300', 'getStopedCars', 7,'itensOpenCartLista'),
			(null, 'Qtd. E-mails Cadastrados', 'Soma de todos os e-mails cadastrados no banco', 1, 'success', 'fas fa-envelope fa-2x text-gray-300', 'getTotalEmails', 8,'emailsLista'),
			(null, 'Total de Funcionarios', 'Soma do total de funcionarios cadastrados', 1, 'primary', 'fas fa-star fa-2x text-gray-300', 'getTotalFuncionarios', 9,''),
			(null, 'Total de empresas', 'Soma do total de empresas cadastradas no sistema', 1, 'danger', 'fas fa-star fa-2x text-gray-300', 'getTotalEmpresas', 10,''),
			(null, 'Movimentos de EPI (ult. 30 dias)', 'Total de movimentos realizados nos ultimos 30 dias', 1, 'success', 'fas fa-star fa-2x text-gray-300', 'getTotalMovimentosEpi', 11,''),
			(null, 'Top 5 motivos de movimentacao de EPIs', 'Listagem com os 5 principais motivos de movimentacao de EPIs', 2, 'info', null, 'getPricipaisMotivosMovimentos', 12,''),
			(null, 'Top 5 motivos de movimentacao de EPIs', 'Listagem com os 5 principais motivos de movimentacao de EPIs', 3, 'success', null, 'getPricipaisMotivosMovimentos', 13,''),
			(null, 'Top 5 motivos de movimentacao de EPIs', 'Listagem com os 5 principais motivos de movimentacao de EPIs', 5, 'danger', null, 'getPricipaisMotivosMovimentos', 14,''),
			(null, 'Evolucao de Movimentos (6 meses)', 'Evolucao de Movimentos de EPI nos ultimos 6 meses', 4, 'info', null, 'getEvolucaoMovimentos6Meses', 15,''),
			(null, 'Fornecedores por Estado', 'Lista de Fornecedores por Estado', 6, 'success', null, 'getFornecedoresPorEstado', 16,'')
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getMediaPedidos' AND tipo=1 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem)
			VALUES
			(null, 'Ticket Médio (mês)', 'Ticket médio de pedidos de venda do mês', 1, 'danger', 'fas fa-dollar-sign fa-2x text-gray-300', 'getMediaPedidos', 17)
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getQtdPedidosPorEtapa' AND tipo=3 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem)
			VALUES
			(null, 'Pedidos por etapa (mês)', 'Total de pedidos por etapa', 3, 'primary', 'fas fa-dollar-sign fa-2x text-gray-300', 'getQtdPedidosPorEtapa', 18)
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getQtdPedidosPorFornecedor' AND tipo=3 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem)
			VALUES
			(null, 'Pedidos por Representante (mês)', 'Total de pedidos por representante', 3, 'primary', 'fas fa-dollar-sign fa-2x text-gray-300', 'getQtdPedidosPorFornecedor', 19)
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getRankingFornecedores' AND tipo=2 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem)
			VALUES
			(null, 'Ranking de Representantes', 'Ranking de Representantes', 2, 'primary', 'fas fa-dollar-sign fa-2x text-gray-300', 'getRankingFornecedores', 20)
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getTotalTreinosMes' AND tipo=1 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem)
			VALUES
			(null, 'Total de Treinos no Mês', 'Total de Treinos no Mês', 1, 'primary', 'fas fa-running fa-2x text-gray-300', 'getTotalTreinosMes', 21)
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getTotalAvaliacoesIndividuaisMes' AND tipo=1 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem)
			VALUES
			(null, 'Total de Avaliacoes Individuais no Mês', 'Total de Avaliacoes Individuais no Mês', 1, 'success', 'fas fa-running fa-2x text-gray-300', 'getTotalAvaliacoesIndividuaisMes', 22)
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getAtletasEnvolvidosMes' AND tipo=1 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem)
			VALUES
			(null, 'Total de Atletas Envolvidos no Mês', 'Total de Atletas Envolvidos no Mês', 1, 'success', 'fas fa-running fa-2x text-gray-300', 'getAtletasEnvolvidosMes', 23)
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getAtletasMaiorPresencaTreinos' AND tipo=2 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem)
			VALUES
			(null, 'Atletas com maior presenca em treinos', 'Atletas com maior presenca em treinos', 2, 'danger', 'fas fa-running fa-2x text-gray-300', 'getAtletasMaiorPresencaTreinos', 24)
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getPorcentagemEspacoOcupado' AND tipo=7 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem)
			VALUES
			(null, 'ALOCAÇÃO DE ESPAÇO', 'Quantidade de espaço total de disco ocupado pelo sistema.', 7, 'success', 'fas fa-running fa-2x text-gray-300', 'getPorcentagemEspacoOcupado', 25)
	");
}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getFilesSize' AND tipo=1 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem)
			VALUES
			(null, 'Total de Arquivos', 'Espaço total de disco ocupado por arquivos', 1, 'success', 'fas fa-archive fa-2x text-gray-300', 'getFilesSize', 25)
	");
}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getFotosSize' AND tipo=1 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem)
			VALUES
			(null, 'Total de Imagens', 'Espaço total de disco ocupado por imagens', 1, 'success', 'fas fa-photo-video fa-2x text-gray-300', 'getFotosSize', 25)
	");
}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getDbSchemaSize' AND tipo=1 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem)
			VALUES
			(null, 'Total de Banco de dados', 'Espaço total de disco ocupado por banco de dados', 1, 'success', 'fas fa-database fa-2x text-gray-300', 'getDbSchemaSize', 25)
	");
}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getTotalAniversariantes' AND tipo=1 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'Total de aniversariantes', 'Total de aniversariantes no dia de hoje', 1, 'success', 'fas fa-birthday-cake fa-2x text-gray-300', 'getTotalAniversariantes', 26, 'aniversariantesLista')
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getQuantidadePedidosCompraPorStatus' AND tipo=3 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'Total de pedidos de compra por etapa', 'Total de pedidos de compra por etapa', 3, 'success', 'fas fa-star fa-2x text-gray-300', 'getQuantidadePedidosCompraPorStatus', 27, '')
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getQuantidadePedidosCompra' AND tipo=1 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'Total de pedidos de compra', 'Total de pedidos de compra', 1, 'success', 'fas fa-star fa-2x text-gray-300', 'getQuantidadePedidosCompra', 28, '')
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getMediaPedidosCompra' AND tipo=1 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'Ticket médio dos pedidos de compra', 'Ticket médio dos pedidos de compra', 1, 'success', 'fas fa-dollar-sign fa-2x text-gray-300', 'getMediaPedidosCompra', 29, '')
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getMediaPedidosCompraPorFornecedor' AND tipo=2 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'Ticket médio dos pedidos de compra por fornecedor', 'Ticket médio dos pedidos de compra por fornecedor', 2, 'success', 'fas fa-dollar-sign fa-2x text-gray-300', 'getMediaPedidosCompraPorFornecedor', 30, '')
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getTotalTicketsPorStatus' AND tipo=3 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'Tickets por status (ultimos 30 dias)', 'Tickets por status (ultimos 30 dias)', 3, 'info', 'fas fa-star fa-2x text-gray-300', 'getTotalTicketsPorStatus', 31, '')
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getHistoricoTicketsPorStatus' AND tipo=2 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'Histórico de tickets por status', 'Historico de tickets por status', 2, 'info', 'fas fa-star fa-2x text-gray-300', 'getHistoricoTicketsPorStatus', 32, '')
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getTotalTickets' AND tipo=1 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'Total de Tickets', 'Total de Tickets', 1, 'info', 'fas fa-star fa-2x text-gray-300', 'getTotalTickets', 33, '')
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getTotalTicketsPorAtendente' AND tipo=5 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'Tickets por atendente', 'Tickets por atendente', 5, 'info', 'fas fa-star fa-2x text-gray-300', 'getTotalTicketsPorAtendente', 34, '')
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getTotalTicketsPorDepartamento' AND tipo=3 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'Tickets por departamento', 'Tickets por departamento', 3, 'info', 'fas fa-star fa-2x text-gray-300', 'getTotalTicketsPorDepartamento', 35, '')
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getQuantidadeProdutosCheckin' AND tipo=1 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'Produtos em estoque', 'Produtos em estoque no check-in de mercadorias', 1, 'success', 'fas fa-star fa-2x text-gray-300', 'getQuantidadeProdutosCheckin', 36, '')
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getTotalCreditoClientes' AND tipo=1 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'Crédito Clientes', 'Somatório do créditos de clientes', 1, 'success', 'fas fa-dollar-sign fa-2x text-gray-300', 'getTotalCreditoClientes', 37, '')
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getTotalPedidosPorcentagem' AND tipo=8 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'Faturamento de pedidos (mês)', 'Valor total dos pedidos faturados no mês', 8, 'success', 'fas fa-dollar-sign fa-2x text-gray-300', 'getTotalPedidosPorcentagem', 38, '')
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getTotalPedidosOrcadosRealizadosPorcentagem' AND tipo=9 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'Sellout (mês)', 'Meta de Sellout (orçado x realizado)', 9, 'success', 'fas fa-dollar-sign fa-2x text-gray-300', 'getTotalPedidosOrcadosRealizadosPorcentagem', 39, '')
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getRankingAnaliticoFornecedores' AND tipo=2 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'Ranking Analítico de Representantes', 'Ranking Analítico de Representantes', 2, 'primary', 'fas fa-dollar-sign fa-2x text-gray-300', 'getRankingAnaliticoFornecedores', 40, '')
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getRankingAnaliticoFornecedores' AND tipo=2 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'Ranking Analítico de Representantes', 'Ranking Analítico de Representantes', 2, 'primary', 'fas fa-dollar-sign fa-2x text-gray-300', 'getRankingAnaliticoFornecedores', 41, '')
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getTotalFalhaProdutosMarketplace' AND tipo=2 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'Falha de Sincronização', 'Total de falhas na sincronização dos produtos do marketpalce.', 2, 'danger', 'fas fa-exclamation-triangle fa-2x text-gray-300', 'getTotalFalhaProdutosMarketplace', 42, 'produtosMarketPlaceLista')
	");

}

if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getTotalProdutosMarketplaceAguardando' AND tipo=2 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'Fila de Sincronização', 'Total de Produtos Marsketplace aguardando sincronização.', 2, 'warning', 'fas fa-hourglass-start fa-2x text-gray-300', 'getTotalProdutosMarketplaceAguardando', 43, 'produtosMarketPlaceLista')
	");

}


if (count(sqlExecute("SELECT coddadodashboard FROM {$obQuery->getSchema($nomeTabela)} WHERE nomemetodo='getQtdProdutos' AND tipo=2 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (coddadodashboard, nome, descricao, tipo, cor, icone, nomemetodo, ordem, link)
			VALUES
			(null, 'SKUs Ativos', 'Total de SKUs ativos.', 2, 'warning', 'fas fa-boxes fa-2x text-gray-300', 'getQtdProdutos', 44, 'produtosLista')
	");

}


