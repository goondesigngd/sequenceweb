<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'permissoessistema';
$campoChave = 'codpermissaosistema';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			descricao	 	CHARACTER VARYING NULL,
			modulo	 		INTEGER NOT NULL,
			inativar		BOOLEAN NOT NULL DEFAULT false,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

// $sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
// $sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

dropIncrementTriggerPG("tr_codigo", $nomeTabela, $obQuery);
dropIncrementFunctionPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN labelmenu CHARACTER VARYING(50) NULL
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN routemenu CHARACTER VARYING(50) NULL
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN datamanutencao DATE NULL
	");

/**
 * DEFINIÇÃO DAS PERMISSÕES PADRÕES DO SISTEMA
 */

const MODULO_VENDAS = 1;
const MODULO_COMPRAS = 2;
const MODULO_PROJETO = 3;
const MODULO_FINANCEIRO = 4;
const MODULO_CMS = 5;
const MODULO_ECOMMERCE = 6;
const MODULO_FISCAL = 7;
const MODULO_FATURAMENTO = 8;
const MODULO_SERVICOS = 9;
const MODULO_RELATORIOS = 10;
const MODULO_ADMIN = 11;
const MODULO_EPI = 12;
const MODULO_ATLETAS = 13;
const MODULO_SUPORTE = 14;
const MODULO_BI = 15;
const MODULO_DROPSHIPPING = 16;
const MODULO_CLINICA = 17;
const MODULO_GED = 18;
const MODULO_CRM = 19;

// sqlExecute("DELETE FROM {$obQuery->getSchema('permissoessistema')} WHERE datamanutencao is null ");

if ($updtPermissoes === true) {

    setPermissions(1, 'Cadastro de Clientes', MODULO_VENDAS, 'Cadastros', 'cadastrosLista', $obQuery);
    setPermissions(2, 'Incluir Cliente', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(3, 'Excluir Cliente', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(4, 'Editar Cliente', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(5, 'Alterar Loja do Cliente', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(6, 'Ver projetos a partir do cliente', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(7, 'Criar projetos a partir de cliente', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(8, 'Excluir foto do cliente', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(9, 'Alterar foto do cliente', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(10, 'Incluir foto no cliente', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(11, 'Cadastro de Ambientes', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(12, 'Cadastro de Agendas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(13, 'Cadastro de Bairros', MODULO_VENDAS, 'Bairros', 'bairrosLista', $obQuery);
    setPermissions(14, 'Cadastro de Cidades', MODULO_VENDAS, 'Cidades', 'cidadesLista', $obQuery);
    setPermissions(15, 'Cadastro de Colaboradores', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(16, 'Cadastro de Edifícios', MODULO_VENDAS, 'Edifícios', 'edificiosLista', $obQuery);
    setPermissions(17, 'Cadastro de Estados', MODULO_VENDAS, 'Estados', 'estadosLista', $obQuery);
    setPermissions(18, 'Cadastro de Fornecedores', MODULO_COMPRAS, 'Fornecedores', 'fornecedoresLista', $obQuery);
    setPermissions(19, 'Cadastro de Países', MODULO_VENDAS, 'Paises', 'paisesLista', $obQuery);
    setPermissions(20, 'Cadastro de Lojas', MODULO_ADMIN, 'Lojas', 'lojasLista', $obQuery);
    setPermissions(21, 'Cadastro de Produtos', MODULO_VENDAS, 'Produtos', 'produtosLista', $obQuery);
    setPermissions(22, 'Cadastro de Usuários', MODULO_ADMIN, 'Usuários', 'usuariosLista', $obQuery);
    setPermissions(23, 'Cadastro de Projetos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(24, 'Cadastro de Indicações', MODULO_VENDAS, 'Indicações', 'indicacoesLista', $obQuery);
    setPermissions(25, 'Cadastro de Cargos', MODULO_VENDAS, 'Cargos', 'cargosLista', $obQuery);
    setPermissions(26, 'Cadastro de Grupo de Clientes', MODULO_VENDAS, 'Grupo de Clientes', 'gruposContatosLista', $obQuery);
    setPermissions(27, 'Cadastro de Contratos', MODULO_PROJETO, '', '', $obQuery);
    // setPermissions(28, 'Continuar Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(29, 'Excluir Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(30, 'Continuar Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(31, 'Excluir Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(32, 'Incluir ambientes em projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(33, 'Incluir seriados em projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(34, 'Alterar loja padrão do usuário no projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(35, 'Excluir ambiente em projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(36, 'Cadastro de Classificações do Projeto', MODULO_PROJETO, 'Classificações do projeto', 'classificacoesprojetosLista', $obQuery);
    setPermissions(37, 'Excluir seriados em projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(38, 'Editar seriados em projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(39, 'Editar ambientes projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(40, 'Incluir projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(41, 'Resumo do projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(42, 'Gerar Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(43, 'Incluir Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(44, 'Excluir Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(45, 'Alterar Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(46, 'Cadastro de grupos de ambientes', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(47, 'Cadastro de Profissões', MODULO_PROJETO, 'Profissões', 'profissoesLista', $obQuery);
    setPermissions(48, 'Cadastro de Grupo de Colaboradores', MODULO_PROJETO, 'Grupo de Colaboradores', 'gruposColaboradoresLista', $obQuery);
    setPermissions(49, 'Cadastro de Financeiras', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(50, 'Cadastro de Condições da Tabela Financeira', MODULO_PROJETO, 'Condições da Tabela Financeira', 'condicoesFinanceirasLista', $obQuery);
    setPermissions(51, 'Cadastro Regiões', MODULO_VENDAS, 'Regiões', 'regioesLista', $obQuery);
    setPermissions(52, 'Módulo de Estatísticas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(53, 'Cadastro de Bancos', MODULO_FINANCEIRO, 'Bancos', 'bancosLista', $obQuery);
    setPermissions(54, 'Cadastro de Plano de Contas', MODULO_FINANCEIRO, 'Plano de Contas', 'planoContasLista', $obQuery);
    setPermissions(55, 'Baixa de Contas à Receber', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(56, 'Baixa de Contas à Pagar', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(57, 'Contas à Receber', MODULO_FINANCEIRO, 'Contas à Receber', 'contasReceberLista', $obQuery);
    setPermissions(58, 'Contas à Pagar', MODULO_FINANCEIRO, 'Contas a Pagar', 'contasPagarLista', $obQuery);
    setPermissions(59, 'Alterar Contas à Receber', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(60, 'Alterar Contas à Pagar', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(61, 'Imprime Cupom Fiscal', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(62, 'Lançamentos de caixa', MODULO_FINANCEIRO, 'Lançamentos de Caixa', 'lancamentosLista', $obQuery);
    setPermissions(63, 'Cadastro de Impressoras', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(64, 'Cadastro Documentos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(65, 'Ficha de Medida', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(66, 'Consulta condições da tabela', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(67, 'Carrega agenda todos colaboradores', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(68, 'Acessa fora da Área limite', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(69, 'Excluir Conta a Receber', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(70, 'Excluir Conta a Pagar', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(71, 'Incluir Contas à Receber', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(72, 'Incluir Contas à Pagar', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(73, 'Aprovar Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(74, 'Cadastro de Depósitos', MODULO_VENDAS, 'Depósitos', 'depositosLista', $obQuery);
    setPermissions(75, 'Acerto de Estoque', MODULO_PROJETO, 'Acerto de Estoques', 'estoquesLista', $obQuery);
    setPermissions(76, 'Alterar Estoque', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(77, 'Pedido de Compras', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(78, 'Altera Pedido de Compras', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(79, 'Incluir Pedido de Compras', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(80, 'Excluir Pedido de Compras', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(81, 'Posição de Pedido de Compras', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(82, 'Incluir Posição de Pedido de Compras', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(83, 'Excluir Posição de Pedido de Compras', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(84, 'Alterar Posição de Pedido de Compras', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(85, 'Incluir item manual no ambiente do Pedido de Compras', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(86, 'Alterar item manual do ambiente do Pedido de Compras', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(87, 'Excluir item manual do ambiente do Pedido de Compras', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(88, 'Incluir Ambientes no pedido', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(89, 'Alterar Ambientes no pedido', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(90, 'Excluir Ambientes no pedido', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(91, 'Incluir Seriados no pedido', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(92, 'Alterar Seriados no pedido', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(93, 'Excluir Seriados no pedido', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(94, 'Faturamento', MODULO_FATURAMENTO, 'Faturamentos', 'faturamentosLista', $obQuery);
    setPermissions(95, 'Altera Faturamento', MODULO_FATURAMENTO, '', '', $obQuery);
    setPermissions(96, 'Incluir Faturamento', MODULO_FATURAMENTO, '', '', $obQuery);
    setPermissions(97, 'Excluir Faturamento', MODULO_FATURAMENTO, '', '', $obQuery);
    setPermissions(98, 'Cadastro de CFOP', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(99, 'Cadastro de NCM', MODULO_VENDAS, 'NCM', 'ncmLista', $obQuery);
    setPermissions(100, 'Relatório de Clientes', MODULO_RELATORIOS, 'Clientes', 'relatorioClientes', $obQuery);
    setPermissions(101, 'Relatório de Clientes por Indicação', MODULO_RELATORIOS, '', '', $obQuery);
    setPermissions(102, 'Relatório de Clientes por Profissão', MODULO_RELATORIOS, '', '', $obQuery);
    setPermissions(103, 'Relatório de Aniversariantes', MODULO_RELATORIOS, '', '', $obQuery);
    setPermissions(104, 'Relatório de Projetos', MODULO_RELATORIOS, '', '', $obQuery);
    setPermissions(105, 'Relatório de Panorama de Projetos', MODULO_RELATORIOS, '', '', $obQuery);
    setPermissions(106, 'Relatório de Agendamentos de Projetos', MODULO_RELATORIOS, '', '', $obQuery);
    setPermissions(107, 'Relatório de Projetos e Ambientes por Situação', MODULO_RELATORIOS, '', '', $obQuery);
    setPermissions(108, 'Relatório de Ambientes e Produtos do Projeto', MODULO_RELATORIOS, '', '', $obQuery);
    setPermissions(109, 'Impressão de Orçamento', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(110, 'Impressão de Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(111, 'Impressão de Recibo de Cheques', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(112, 'Impressão de Termo de responsabilidade', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(113, 'Impressão de Termo compra programanda', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(114, 'Relatório de Agendamentos', MODULO_RELATORIOS, '', '', $obQuery);
    setPermissions(115, 'Relatório de Contas à Pagar', MODULO_RELATORIOS, 'Contas à Pagar', 'relatorioContasPagar', $obQuery);
    setPermissions(116, 'Relatório de Contas à Receber', MODULO_RELATORIOS, 'Contas à Receber', 'relatorioContasReceber', $obQuery);
    setPermissions(117, 'Relatório de Produtos', MODULO_RELATORIOS, 'Produtos', 'relatorioProdutos', $obQuery);
    setPermissions(118, 'Impressão de Planilha de Orçamento', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(119, 'Cadastro de Eventos do Banco de Horas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(120, 'Cadastro de dados bancários', MODULO_PROJETO, 'Dados Bancários', 'dadosBancariosLista', $obQuery);
    setPermissions(121, 'Gerar Borderôs', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(122, 'Editar produtos do faturamento', MODULO_FATURAMENTO, '', '', $obQuery);
    setPermissions(123, 'Excluir produtos do faturamento', MODULO_FATURAMENTO, '', '', $obQuery);
    setPermissions(124, 'Estorno de Lançamentos', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(125, 'Cadastro de Publicações', MODULO_CMS, 'Publicações', 'publicacoesLista', $obQuery);
    setPermissions(126, 'Incluir Publicações', MODULO_CMS, '', '', $obQuery);
    setPermissions(127, 'Excluir Publicações', MODULO_CMS, '', '', $obQuery);
    setPermissions(128, 'Editar Publicações', MODULO_CMS, '', '', $obQuery);
    setPermissions(129, 'Cadastro de Páginas', MODULO_CMS, 'Páginas', 'paginasLista', $obQuery);
    setPermissions(130, 'Incluir Páginas', MODULO_CMS, '', '', $obQuery);
    setPermissions(131, 'Excluir Páginas', MODULO_CMS, '', '', $obQuery);
    setPermissions(132, 'Editar Páginas', MODULO_CMS, '', '', $obQuery);
    setPermissions(133, 'Incluir Produtos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(134, 'Excluir Produtos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(135, 'Editar Produtos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(136, 'Atribuir Permissões à Usuários', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(137, 'Cadastro de Publicações de Arquivos', MODULO_CMS, '', '', $obQuery);
    setPermissions(138, 'Incluir Publicações Arquivos', MODULO_CMS, '', '', $obQuery);
    setPermissions(139, 'Excluir Publicações Arquivos', MODULO_CMS, '', '', $obQuery);
    setPermissions(140, 'Editar Publicações Arquivos', MODULO_CMS, '', '', $obQuery);
    setPermissions(141, 'Visualizar Gráfico de Acessos por Data', MODULO_CMS, '', '', $obQuery);
    setPermissions(142, 'Visualizar Gráfico de Acessos por Pagina', MODULO_CMS, '', '', $obQuery);
    setPermissions(143, 'Cadastro Parâmetros', MODULO_ADMIN, 'Parâmetros', 'parametrosLista', $obQuery);
    setPermissions(144, 'Incluir Parâmetros', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(145, 'Excluir Parâmetros', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(146, 'Editar Parêmtros', MODULO_ADMIN, '', '', $obQuery);
    // setPermissions(147, 'Importação Carros na Serra', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(148, 'Cadastro de Grupo de e-mails', MODULO_CMS, 'Grupo de E-mails', 'gruposEmailsLista', $obQuery);
    setPermissions(149, 'Incluir Grupo de e-mails', MODULO_CMS, '', '', $obQuery);
    setPermissions(150, 'Excluir Grupo de e-mails', MODULO_CMS, '', '', $obQuery);
    setPermissions(151, 'Editar Grupo de e-mails', MODULO_CMS, '', '', $obQuery);
    setPermissions(152, 'Cadastro de Grupo de Produtos 1', MODULO_VENDAS, 'Grupo de Produtos 1', 'gruposProdutos1Lista', $obQuery);
    setPermissions(153, 'Incluir Grupo de Produtos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(154, 'Excluir Grupo de Produtos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(155, 'Editar Grupo de Produtos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(156, 'Cadastro de Newsletter', MODULO_CMS, 'Newsletters', 'newslettersLista', $obQuery);
    setPermissions(157, 'Cadastro de e-mails', MODULO_CMS, 'E-mails', 'emailsLista', $obQuery);
    setPermissions(158, 'Incluir e-mails', MODULO_CMS, '', '', $obQuery);
    setPermissions(159, 'Excluir e-mails', MODULO_CMS, '', '', $obQuery);
    setPermissions(160, 'Editar e-mails', MODULO_CMS, '', '', $obQuery);
    setPermissions(161, 'Importar e-mails', MODULO_CMS, '', '', $obQuery);
    setPermissions(162, 'Pedido de Vendas', MODULO_VENDAS, 'Pedido de Vendas', 'pedidoVendasLista', $obQuery);
    setPermissions(163, 'Incluir Pedido Vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(164, 'Excluir Pedido Vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(165, 'Editar Pedido Vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(166, 'Produtos do pedido de vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(167, 'Incluir Produto no Pedido Vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(168, 'Excluir Produto do Pedido Vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(169, 'Editar Produto do Pedido Vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(170, 'Abre PDV automático', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(171, 'Cadastro de Pesquisa', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(172, 'Incluir Pesquisa', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(173, 'Excluir Pesquisa', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(174, 'Editar Pesquisa', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(175, 'Gerar Link de Pesquisa', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(176, 'Manutenção de Newsletters', MODULO_CMS, '', '', $obQuery);
    setPermissions(177, 'Cadastro de Séries', MODULO_FATURAMENTO, '', '', $obQuery);
    setPermissions(178, 'Incluir Série ', MODULO_FATURAMENTO, '', '', $obQuery);
    setPermissions(179, 'Excluir Série ', MODULO_FATURAMENTO, '', '', $obQuery);
    setPermissions(180, 'Editar Série ', MODULO_FATURAMENTO, '', '', $obQuery);
    setPermissions(181, 'Cadastro de Categorias de publicações', MODULO_CMS, 'Categorias de Publicações', 'categoriasPublicacoesLista', $obQuery);
    setPermissions(182, 'Incluir Categorias de publicações ', MODULO_CMS, '', '', $obQuery);
    setPermissions(183, 'Excluir Categorias de publicações ', MODULO_CMS, '', '', $obQuery);
    setPermissions(184, 'Editar Categorias de publicações ', MODULO_CMS, '', '', $obQuery);
    setPermissions(185, 'Cadastro de Pes', MODULO_FATURAMENTO, 'PES', 'pesLista', $obQuery);
    setPermissions(186, 'Incluir Pes', MODULO_FATURAMENTO, '', '', $obQuery);
    setPermissions(187, 'Excluir Pes', MODULO_FATURAMENTO, '', '', $obQuery);
    setPermissions(188, 'Editar Pes', MODULO_FATURAMENTO, '', '', $obQuery);
    setPermissions(189, 'Preparar Notas Fiscais', MODULO_FATURAMENTO, '', '', $obQuery);
    setPermissions(190, 'Cadastro de Tabelas Genéricas', MODULO_PROJETO, 'Tabelas Genéricas', 'tabelasGenericasLista', $obQuery);
    setPermissions(191, 'Incluir Tabela Genérica', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(192, 'Excluir Tabela Genérica', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(193, 'Editar Tabela Genérica', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(194, 'Importação de Arquivos', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(195, 'Remoção dos registros de acaesso do analyzer', MODULO_CMS, '', '', $obQuery);
    setPermissions(196, 'Monitor Sped Nfs/Nfse', MODULO_FISCAL, '', '', $obQuery);
    setPermissions(197, 'Cadastro de Opções Gerais', MODULO_ADMIN, 'Opções Gerais', 'opcoesGeraisLista', $obQuery);
    setPermissions(198, 'Incluir Opções Gerais', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(199, 'Excluir Opções Gerais', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(200, 'Editar Opções Gerais', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(201, 'Cadastro de Etapas do Pedido de Vendas', MODULO_VENDAS, 'Etapas do Pedido de Vendas', 'etapasPedidosLista', $obQuery);
    setPermissions(202, 'Incluir Etapas do Pedido', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(203, 'Excluir Etapas do Pedido', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(204, 'Editar Etapas do Pedido', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(205, 'Gerenciamento de etapas do pedido', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(206, 'Incluir Etapas no pedido de vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(207, 'Excluir Etapas do pedido de vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(208, 'Editar Etapas do pedido de vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(209, 'Editar Newsletters', MODULO_CMS, '', '', $obQuery);
    setPermissions(210, 'Excluir Newsletters', MODULO_CMS, '', '', $obQuery);
    setPermissions(211, 'Incluir Newsletters', MODULO_CMS, '', '', $obQuery);
    setPermissions(212, 'Editar Notificação', MODULO_CMS, '', '', $obQuery);
    setPermissions(213, 'Excluir Notificação', MODULO_CMS, '', '', $obQuery);
    setPermissions(214, 'Incluir Notificação', MODULO_CMS, '', '', $obQuery);
    setPermissions(215, 'Cadastro de Notificação', MODULO_CMS, 'Notificações', 'notificacoesLista', $obQuery);
    setPermissions(216, 'Exportar Planilha de E-mails', MODULO_CMS, '', '', $obQuery);
    setPermissions(217, 'Incluir Ordem Serviço', MODULO_SERVICOS, '', '', $obQuery);
    setPermissions(218, 'Incluir SpedNfe', MODULO_FISCAL, '', '', $obQuery);
    setPermissions(219, 'Incluir Agenda Clientes', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(220, 'Incluir Bairros', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(221, 'Incluir Cargos', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(222, 'Incluir Cidades', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(223, 'Incluir Contato', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(224, 'Incluir de dados bancários cliente', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(225, 'Incluir Documento', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(226, 'Incluir Edifício', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(227, 'Incluir Endereço', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(228, 'Incluir Estados', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(229, 'Incluir Formas Contato', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(230, 'Incluir Grupo Cadastro', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(231, 'Incluir Indicações', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(232, 'Incluir País', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(233, 'Incluir Profissões', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(234, 'Incluir Região', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(235, 'Incluir Relação Contato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(236, 'Incluir Push Subscription', MODULO_CMS, 'Push Subscriptions', 'pushSubscriptionsLista', $obQuery);
    setPermissions(237, 'Incluir Agendamento Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(238, 'Incluir Ambiente Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(239, 'Incluir Envolvido Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(240, 'Incluir Produto Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(241, 'Incluir Programação Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(242, 'Incluir Ambiente Pedido', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(243, 'Incluir Produto Faturamento', MODULO_FATURAMENTO, '', '', $obQuery);
    setPermissions(244, 'Incluir Agendamento Geral', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(245, 'Incluir Baixa Contas', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(246, 'Incluir Bancos', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(247, 'Incluir Campos Tabela Genérica', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(248, 'Incluir Certificados', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(249, 'Incluir CFOP', MODULO_VENDAS, 'CFOP', 'cfopLista', $obQuery);
    setPermissions(250, 'Incluir Colaboradores', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(251, 'Incluir Condições Financeiras', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(252, 'Incluir Configurador Horas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(253, 'Incluir Consulta Condições Financeiras', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(254, 'Incluir dados bancários', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(255, 'Incluir Depósitos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(256, 'Incluir Documentos Impressão', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(257, 'Incluir Emite Boletos', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(258, 'Incluir Estoque', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(259, 'Incluir Estorno de Lançamentos', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(260, 'Incluir Eventos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(261, 'Incluir de Eventos do Banco de Horas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(262, 'Incluir Borderôs', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(263, 'Incluir Fornecedores', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(264, 'Incluir Gera Borderôs', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(265, 'Incluir de Grupo Colaboradores', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(266, 'Incluir Impressoras', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(267, 'Incluir Lançamentos de caixa', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(268, 'Incluir Lançamentos de horas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(269, 'Incluir Links Analizing', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(270, 'Incluir Lojas', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(271, 'Incluir NCM', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(272, 'Incluir Resposta Pesquisa', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(273, 'Incluir Pergunta Pesquisa', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(274, 'Incluir Plano de Contas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(275, 'Incluir Portadores', MODULO_VENDAS, 'Portadores', 'portadoresLista', $obQuery);
    setPermissions(276, 'Incluir Produto Pedido', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(277, 'Incluir Produtos Agregados', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(278, 'Incluir Tabelas Financeiras', MODULO_PROJETO, 'Tabelas Financeiras', 'tabelasFinanceirasLista', $obQuery);
    setPermissions(279, 'Incluir Usuários', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(280, 'Incluir Adicionais Título', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(281, 'Incluir Ambiente Pedido de Compras', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(282, 'Incluir Itens Ambientes Pedido de Compras', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(283, 'Incluir Movimentos Caixa', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(284, 'Incluir Produto Pedido Venda', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(285, 'Incluir Relação Etapa Pedido Vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(286, 'Incluir Agendamento Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(287, 'Incluir Ambientes', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(288, 'Incluir Ambiente Pedidos Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(289, 'Incluir Ambiente Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(290, 'Incluir Cheques Parcelas Orçamentos Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(291, 'Incluir Classificação Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(292, 'Incluir Envolvido Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(293, 'Incluir grupos de ambientes', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(294, 'Incluir Itens Ambientes Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(295, 'Incluir Motivos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(296, 'Incluir Orçamento', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(297, 'Incluir Parcelas Orçamento', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(298, 'Incluir Produto Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(299, 'Incluir Produto Ordem Serviço', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(300, 'Excluir Ordem Serviço', MODULO_SERVICOS, '', '', $obQuery);
    setPermissions(301, 'Excluir SpedNfe', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(302, 'Excluir Agenda Clientes', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(303, 'Excluir Bairros', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(304, 'Excluir Cargos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(305, 'Excluir Cidades', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(306, 'Excluir Contato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(307, 'Excluir de dados bancários cliente', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(308, 'Excluir Documento', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(309, 'Excluir Edifício', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(310, 'Excluir Endereço', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(311, 'Excluir Estados', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(312, 'Excluir Formas Contato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(313, 'Excluir Grupo Cadastro', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(314, 'Excluir Indicações', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(315, 'Excluir País', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(316, 'Excluir Profissões', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(317, 'Excluir Região', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(318, 'Excluir Relação Contato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(319, 'Excluir Push Subscription', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(320, 'Excluir Agendamento Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(321, 'Excluir Ambiente Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(322, 'Excluir Envolvido Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(323, 'Excluir Produto Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(324, 'Excluir Programação Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(325, 'Excluir Ambiente Pedido', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(326, 'Excluir Agendamento Geral', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(327, 'Excluir Baixa Contas', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(328, 'Excluir Bancos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(329, 'Excluir Campos Tabela Genérica', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(330, 'Excluir Certificados', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(331, 'Excluir CFOP', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(332, 'Excluir Colaboradores', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(333, 'Excluir Condições Financeiras', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(334, 'Excluir Configurador Horas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(335, 'Excluir Consulta Condições Financeiras', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(336, 'Excluir dados bancários', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(337, 'Excluir Depósitos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(338, 'Excluir Documentos Impressão', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(339, 'Incluir Especificações Produto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(340, 'Excluir Especificações Produto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(341, 'Excluir Estoque', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(342, 'Excluir Estorno de Lançamentos', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(343, 'Excluir Eventos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(344, 'Excluir de Eventos do Banco de Horas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(345, 'Excluir Borderôs', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(346, 'Excluir Fornecedores', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(347, 'Excluir de Grupo Colaboradores', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(348, 'Excluir Impressoras', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(349, 'Excluir Lançamentos de caixa', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(350, 'Excluir Lançamentos de horas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(351, 'Excluir Links Analizing', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(352, 'Excluir Lojas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(353, 'Excluir NCM', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(354, 'Excluir Opções Resposta Pesquisa', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(355, 'Excluir Pergunta Pesquisa', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(356, 'Excluir Plano de Contas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(357, 'Excluir Portadores', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(358, 'Excluir Produto Pedido', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(359, 'Excluir Produtos Agregados', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(360, 'Excluir Tabelas Financeiras', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(361, 'Excluir de Usuários', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(362, 'Excluir Adicionais Título', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(363, 'Excluir Ambiente Pedido de Compras', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(364, 'Excluir Itens Ambientes Pedido de Compras', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(365, 'Excluir Movimentos Caixa', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(366, 'Excluir Produto Pedido Venda', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(367, 'Excluir Relação Etapa Pedido Vendas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(368, 'Excluir Agendamento Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(368, 'Excluir Ambientes', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(369, 'Excluir Ambiente Pedidos Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(370, 'Excluir Ambiente Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(371, 'Excluir Cheques Parcelas Orçamentos Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(372, 'Excluir Classificação Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(373, 'Excluir Envolvido Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(374, 'Excluir grupos de ambientes', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(375, 'Excluir Itens Ambientes Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(376, 'Excluir Motivos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(377, 'Excluir Orçamento', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(378, 'Excluir Parcelas Orçamento', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(379, 'Excluir Produto Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(380, 'Excluir Produto Ordem Serviço', MODULO_SERVICOS, '', '', $obQuery);
    setPermissions(381, 'Alterar Ordem Serviço', MODULO_SERVICOS, '', '', $obQuery);
    setPermissions(382, 'Alterar SpedNfe', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(383, 'Alterar Agenda Clientes', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(384, 'Alterar Bairros', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(385, 'Alterar Cargos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(386, 'Alterar Cidades', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(387, 'Alterar Contato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(388, 'Alterar de dados bancários cliente', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(389, 'Alterar Documento', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(390, 'Alterar Edifício', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(391, 'Alterar Endereço', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(392, 'Alterar Estados', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(393, 'Alterar Formas Contato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(394, 'Alterar Grupo Cadastro', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(395, 'Alterar Indicações', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(396, 'Alterar Pais', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(397, 'Alterar Profissões', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(398, 'Alterar Região', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(399, 'Alterar Relação Contato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(400, 'Alterar Push Subscription', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(401, 'Alterar Agendamento Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(402, 'Alterar Ambiente Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(403, 'Alterar Envolvido Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(404, 'Alterar Produto Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(405, 'Alterar Programação Contrato', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(406, 'Edita Notas Fiscais', MODULO_FATURAMENTO, '', '', $obQuery);
    setPermissions(407, 'Alterar Agendamento Geral', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(408, 'Alterar Baixa Contas', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(409, 'Alterar Bancos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(410, 'Alterar Campos Tabela Genérica', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(411, 'Alterar Certificados', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(412, 'Alterar CFOP', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(413, 'Alterar Colaboradores', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(414, 'Alterar Condições Financeiras', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(415, 'Alterar Configurador Horas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(416, 'Alterar Consulta Condições Financeiras', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(417, 'Alterar Conversor Publicações', MODULO_CMS, '', '', $obQuery);
    setPermissions(418, 'Alterar dados bancários', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(419, 'Alterar Depósitos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(420, 'Alterar Documentos Impressão', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(421, 'Alterar Duplica Parcelas Conta', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(422, 'Alterar Especificações Produto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(423, 'Alterar Estorno de Lançamentos', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(424, 'Alterar Eventos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(425, 'Alterar de Eventos do Banco de Horas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(426, 'Alterar Fornecedores', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(427, 'Alterar de Grupo Colaboradores', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(428, 'Alterar Impressoras', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(429, 'Alterar Lançamentos de caixa', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(430, 'Alterar Lançamentos de horas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(431, 'Alterar Links Analizing', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(432, 'Alterar Lojas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(433, 'Alterar NCM', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(434, 'Alterar Opções Resposta Pesquisa', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(435, 'Alterar Pergunta Pesquisa', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(436, 'Alterar Plano de Contas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(437, 'Alterar Portadores', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(438, 'Alterar Produto Pedido', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(439, 'Alterar Produtos Agregados', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(440, 'Alterar Tabelas Financeiras', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(441, 'Alterar Tools Gera Hora Mês', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(442, 'Alterar de Usuários', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(443, 'Alterar Adicionais Título', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(444, 'Alterar Ambiente Pedido de Compras', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(445, 'Alterar Itens Ambientes Pedido de Compras', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(446, 'Alterar Movimentos Caixa', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(447, 'Alterar Agendamento Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(448, 'Alterar Ambientes', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(449, 'Alterar Ambiente Pedidos Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(450, 'Alterar Cheques Parcelas Orçamentos Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(451, 'Alterar Classificação Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(452, 'Alterar Envolvido Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(453, 'Alterar grupos de ambientes', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(454, 'Alterar Itens Ambientes Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(455, 'Alterar Motivos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(456, 'Alterar Orçamento', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(457, 'Alterar Parcelas Orçamento', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(458, 'Alterar Produto Projeto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(459, 'Alterar Produto Ordem Serviço', MODULO_SERVICOS, '', '', $obQuery);
    setPermissions(461, 'Cadastro Telas Auxiliares Padrão', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(462, 'Cadastro Tela Mapa', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(463, 'Incluir Colaboradores Produtos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(464, 'Excluir Colaboradores Produtos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(465, 'Alterar Colaboradores Produtos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(466, 'Alterar Comissões Geradas Ordens de Serviço', MODULO_SERVICOS, '', '', $obQuery);
    setPermissions(467, 'Alterar Comissões Ordens de Serviço', MODULO_SERVICOS, '', '', $obQuery);
    setPermissions(468, 'Excluir Arquivos de Publicações', MODULO_CMS, '', '', $obQuery);
    setPermissions(469, 'Excluir Imagens de Publicações', MODULO_CMS, '', '', $obQuery);
    // setPermissions(470, 'Query Manager', MODULO_PROJETO, '', '', $obQuery);
    // setPermissions(471, 'Executar Query Manager', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(472, 'Altera loja da sessão', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(473, 'Cadastro de Gateway de Pagamento na loja', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(474, 'Incluir Gateway de Pagamento na loja', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(475, 'Excluir Gateway de Pagamento na loja', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(476, 'Editar Gateway de Pagamento na loja', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(477, 'Cadastro de Grupo de Especificações do Produto', MODULO_VENDAS, 'Grupo de Especificações de Produtos', 'grupoEspecificacoesLista', $obQuery);
    setPermissions(478, 'Incluir Grupo de Especificações do Produto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(479, 'Excluir Grupo de Especificações do Produto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(480, 'Editar Grupo de Especificações do Produto', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(481, 'Incluir Regras de Frete de Loja', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(482, 'Excluir Regras de Frete de Loja', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(483, 'Editar Regras de Frete de Loja', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(484, 'Incluir Módulos de Publicações', MODULO_CMS, '', '', $obQuery);
    setPermissions(485, 'Excluir Módulos de Publicações', MODULO_CMS, '', '', $obQuery);
    setPermissions(486, 'Alterar Módulos de Publicações', MODULO_CMS, '', '', $obQuery);
    setPermissions(487, 'Acesso a páginas do usuário', MODULO_CMS, '', '', $obQuery);
    setPermissions(488, 'Cadastro de Diretivas de Conversão', MODULO_CMS, 'Diretivas de Conversão', 'diretivasConversaoLista', $obQuery);
    setPermissions(489, 'Incluir de Diretivas de Conversão', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(490, 'Excluir de Diretivas de Conversão', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(491, 'Editar de Diretivas de Conversão', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(492, 'Excluir fotosetPermissions(s) da diretiva de conversão', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(494, 'Incluir fotosetPermissions(s) da diretiva de conversão', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(495, 'Cadastro de Idiomas', MODULO_PROJETO, 'Idiomas', 'idiomasLista', $obQuery);
    setPermissions(496, 'Incluir Idiomas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(497, 'Excluir Idiomas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(498, 'Editar Idiomas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(499, 'Excluir newsletters enviadas', MODULO_CMS, '', '', $obQuery);
    setPermissions(500, 'Cadastro de Produtos do Marketplace', MODULO_VENDAS, 'Produtos do Marketplace', 'produtosMarketPlacesLista', $obQuery);
    setPermissions(501, 'Incluir Produtos Marketplace', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(502, 'Excluir Produtos Marketplace', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(503, 'Editar Produtos Marketplace', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(504, 'Importar Pedidos de Marketplaces', MODULO_FATURAMENTO, '', '', $obQuery);
    setPermissions(505, 'Cadastro de Cupons', MODULO_VENDAS, 'Cupons', 'cuponsLista', $obQuery);
    setPermissions(506, 'Incluir Cupons', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(507, 'Excluir Cupons', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(508, 'Editar Cupons', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(509, 'Salvar Pedido de Vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(510, 'Tabelas Especificações de Produtos', MODULO_VENDAS, 'Tabelas Especificações de Produtos', 'tabelaEspecificacoesProdutosLista', $obQuery);
    setPermissions(511, 'Grade de Produtos', MODULO_VENDAS, 'Grade de Produtos', 'gradeProdutosLista', $obQuery);
    setPermissions(512, 'Relatório Inventário de Produtos', MODULO_RELATORIOS, 'Inventário de Produtos', 'relatorioInventarioProdutos', $obQuery);

    setPermissions(600, 'Clonar Publicações', MODULO_CMS, '', '', $obQuery);
    setPermissions(601, 'Cadastro de Avaliações do Produto', MODULO_ECOMMERCE, 'Avaliações de Produtos', 'avaliacoesProdutosLista', $obQuery);
    setPermissions(602, 'Incluir Avaliações do Produto', MODULO_ECOMMERCE, '', '', $obQuery);
    setPermissions(603, 'Excluir Avaliações do Produto', MODULO_ECOMMERCE, '', '', $obQuery);
    setPermissions(604, 'Editar Avaliações do Produto', MODULO_ECOMMERCE, '', '', $obQuery);
    setPermissions(605, 'Gerar Link de Conta à Receber', MODULO_FINANCEIRO, '', '', $obQuery);
    setPermissions(606, 'Gerenciamento de Backup', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(607, 'Cadastro de Eventos', MODULO_PROJETO, 'Eventos', 'eventosLista', $obQuery);
    setPermissions(608, 'Incluir Eventos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(609, 'Excluir Eventos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(610, 'Relatório de Fluxo de Caixa', MODULO_FINANCEIRO, 'Fluxo de Caixa', 'relatorioFluxoCaixa', $obQuery);
    setPermissions(611, 'Relatório de DRE', MODULO_FINANCEIRO, 'DRE', 'relatorioDre', $obQuery);
    setPermissions(612, 'Relatório de DRE Horizontal', MODULO_FINANCEIRO, 'DRE Horizontal', 'relatorioDreHorizontal', $obQuery);

    setPermissions(700, 'Editar Eventos', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(701, 'Cadastro de Telefones', MODULO_CMS, 'Telefones', 'telefonesLista', $obQuery);
    setPermissions(702, 'Excluir Backup', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(703, 'Etiqueta de Expedição', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(704, 'Imprimir Pedido de Venda', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(705, 'Cadastro de Regras do Pedido de Vendas', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(706, 'Incluir Regras do Pedido de Vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(707, 'Excluir Regras do Pedido de Vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(708, 'Editar Regras do Pedido de Vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(709, 'Cadastro de Marcas', MODULO_VENDAS, 'Marcas', 'marcasLista', $obQuery);
    setPermissions(710, 'Incluir Marcas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(711, 'Excluir Marcas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(712, 'Alterar Marcas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(713, 'Cadastro de Categorias de Produtos', MODULO_VENDAS, 'Categorias de Produtos', 'categoriasProdutosLista', $obQuery);
    setPermissions(714, 'Incluir Categorias de Produtos', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(715, 'Excluir Categorias de Produtos', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(716, 'Alterar Categorias de Produtos', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(717, 'Cadastro de Tags', MODULO_CMS, 'Tags', 'tagsLista', $obQuery);
    setPermissions(717, 'Incluir Tags', MODULO_CMS, '', '', $obQuery);
    setPermissions(718, 'Excluir Tags', MODULO_CMS, '', '', $obQuery);
    setPermissions(719, 'Alterar Tags', MODULO_CMS, '', '', $obQuery);
    setPermissions(720, 'Cadastro de Ordens de Serviço', MODULO_SERVICOS, 'Ordens de Serviços', 'ordemServicosLista', $obQuery);
    setPermissions(721, 'Cadastro de Motivos de Descadastro de E-mails', MODULO_CMS, 'Motivos Descadastro E-mails', 'motivosDescadastroEmailLista', $obQuery);
    setPermissions(722, 'Cadastro de Grupo de Produtos 2', MODULO_VENDAS, 'Grupo de Produtos 2', 'gruposProdutos2Lista', $obQuery);
    setPermissions(723, 'Cadastro de Grupo de Produtos 3', MODULO_VENDAS, 'Grupo de Produtos 3', 'gruposProdutos3Lista', $obQuery);
    setPermissions(724, 'Cadastro de Grupo de Produtos 4', MODULO_VENDAS, 'Grupo de Produtos 4', 'gruposProdutos4Lista', $obQuery);
    setPermissions(725, 'Cadastro de Grupo de Telefones', MODULO_CMS, 'Grupo de Telefones', 'gruposTelefonesLista', $obQuery);
    setPermissions(726, 'Cadastro de Setores', MODULO_EPI, 'Setores', 'setoresLista', $obQuery);
    setPermissions(727, 'Cadastro de Funções', MODULO_EPI, 'Funções', 'funcoesLista', $obQuery);
    setPermissions(728, 'Cadastro de Funcionários', MODULO_EPI, 'Funcionários', 'funcionariosLista', $obQuery);
    setPermissions(729, 'Cadastro de Motivos da Movimentação', MODULO_EPI, 'Motivos da Movimentação', 'motivosMovimentacaoLista', $obQuery);
    setPermissions(730, 'Cadastro de Produtos da Empresa', MODULO_EPI, 'Produtos da Empresa', 'produtosClienteLista', $obQuery);
    setPermissions(731, 'Cadastro de Movimentos de EPI', MODULO_EPI, 'Movimentos de EPI', 'movimentosEpiLista', $obQuery);
    setPermissions(732, 'Estoque Secundário', MODULO_EPI, 'Estoque Secundário', 'estoquesEpiLista', $obQuery);
    setPermissions(733, 'Cadastro de Permissões', MODULO_ADMIN, 'Permissões', 'permissoesLista', $obQuery);
    setPermissions(734, 'Relatório de Produtos da Empresa', MODULO_RELATORIOS, 'Produtos da Empresa', 'relatorioEpisEmpresa', $obQuery);
    setPermissions(735, 'Cadastro de Pacotes', MODULO_ADMIN, 'Pacotes', 'pacotesLista', $obQuery);
    setPermissions(736, 'Cadastro de Periodicidades', MODULO_ADMIN, 'Periodicidades', 'periodicidadesLista', $obQuery);
    setPermissions(737, 'Cadastro de Planos', MODULO_ADMIN, 'Planos', 'planosLista', $obQuery);
    setPermissions(738, 'Relatório de EPIs do Funcionário', MODULO_RELATORIOS, 'EPIs do Funcionário', 'relatorioEpisFuncionario', $obQuery);
    setPermissions(739, 'Cadastro de Dashboards', MODULO_ADMIN, 'Dashboards', 'dashboardsLista', $obQuery);
    setPermissions(740, 'Cadastro de Dados do Dashboard', MODULO_ADMIN, 'Dados do Dashboard', 'dadosDashboardLista', $obQuery);
    setPermissions(741, 'Relatório de EPIs', MODULO_RELATORIOS, 'EPIs', 'relatorioEpis', $obQuery);
    setPermissions(742, 'Relatório de EPIs do Cliente', MODULO_RELATORIOS, 'EPIs do Cliente', 'relatorioEpisCliente', $obQuery);
    setPermissions(743, 'Orçamento de Vendas', MODULO_VENDAS, 'Orçamento de Vendas', 'orcamentoVendasLista', $obQuery);
    setPermissions(744, 'Relatório de Pedidos de Venda', MODULO_RELATORIOS, 'Pedidos de Venda', 'relatorioPedidoVendas', $obQuery);
    setPermissions(745, 'Comissões de Serviços', MODULO_SERVICOS, 'Comissões de Serviços', 'comissoesordemservicosLista', $obQuery);
    setPermissions(746, 'Comissões Geradas de Serviços', MODULO_SERVICOS, 'Comissões Geradas de Serviços', 'comissoesgeradasordemservicosLista', $obQuery);
    setPermissions(747, 'Relatório de Entregas de EPI', MODULO_RELATORIOS, 'Entregas de EPI', 'relatorioEntregasEpi', $obQuery);
    setPermissions(748, 'Turmas de Atletas', MODULO_ATLETAS, 'Turmas de Atletas', 'turmasAtletasLista', $obQuery);
    setPermissions(749, 'Posições de Atletas', MODULO_ATLETAS, 'Posições de Atletas', 'posicoesAtletasLista', $obQuery);
    setPermissions(750, 'Categorias de Atletas', MODULO_ATLETAS, 'Categorias de Atletas', 'categoriasAtletasLista', $obQuery);
    setPermissions(751, 'Locais de Avaliação de Atletas', MODULO_ATLETAS, 'Locais de Avaliação', 'locaisAvaliacaoLista', $obQuery);
    setPermissions(752, 'Finalidades da Avaliação Coletiva', MODULO_ATLETAS, 'Finalidades da Avaliação Coletiva', 'finalidadesAvaliacaoColetivaLista', $obQuery);
    setPermissions(753, 'Objetivos da Avaliação Individual', MODULO_ATLETAS, 'Objetivos da Avaliação Individual', 'objetivosAvaliacaoIndividualLista', $obQuery);
    setPermissions(754, 'Avaliações Individuais', MODULO_ATLETAS, 'Avaliações Individuais', 'avaliacoesIndividuaisLista', $obQuery);
    setPermissions(755, 'Avaliações Coletiva', MODULO_ATLETAS, 'Avaliações Coletiva', 'avaliacoesColetivasLista', $obQuery);
    setPermissions(756, 'Cadastro de Pesquisas', MODULO_PROJETO, 'Pesquisas', 'pesquisasLista', $obQuery);
    setPermissions(757, 'Relatório de Comprovantes de Entrega de EPI', MODULO_RELATORIOS, 'Comprovantes de Entrega de EPI', 'relatorioComprovantesEntrega', $obQuery);
    setPermissions(758, 'Relatório de Avaliações Coletivas', MODULO_RELATORIOS, 'Avaliações Coletivas', 'relatorioAvaliacoesColetivas', $obQuery);
    setPermissions(759, 'Relatório de Avaliações Individuais', MODULO_RELATORIOS, 'Avaliações Individuais', 'relatorioAvaliacoesIndividuais', $obQuery);
    setPermissions(760, 'Relatório de Atletas', MODULO_RELATORIOS, 'Atletas', 'relatorioAtletas', $obQuery);
    setPermissions(761, 'Permite visualização de avaliações de outros avaliadores', MODULO_ATLETAS, '', '', $obQuery);
    setPermissions(762, 'Pedido de Compras', MODULO_COMPRAS, 'Pedido de Compras', 'pedidoComprasLista', $obQuery);
    setPermissions(763, 'Etapas do Pedido de Compras', MODULO_COMPRAS, 'Etapas do Pedido de Compras', 'etapasPedidoCompraLista', $obQuery);
    setPermissions(764, 'EPIs próximos de expiração por uso', MODULO_RELATORIOS, 'EPIs próximos de expiração por uso', 'relatorioEpisProximosExpiarcaoUso', $obQuery);
    setPermissions(765, 'Relatório de Livro Caixa', MODULO_RELATORIOS, 'Livro Caixa', 'relatorioLivroCaixa', $obQuery);
    setPermissions(766, 'Cadastro de Atletas', MODULO_ATLETAS, 'Atletas', 'atletasLista', $obQuery);
    setPermissions(767, 'Funções do Usuário', MODULO_ADMIN, 'Funções do Usuário', 'funcoesUsuarioLista', $obQuery);
    setPermissions(768, 'Efetivar Orçamento de Venda', MODULO_VENDAS, 'Efetivar Orçamento de Venda', '', $obQuery);
    setPermissions(769, 'Incluir Orçamento de Vendas', MODULO_VENDAS, 'Incluir Orçamento de Vendas', '', $obQuery);
    setPermissions(770, 'Excluir Orçamento de Vendas', MODULO_VENDAS, 'Excluir Orçamento de Vendas', '', $obQuery);
    setPermissions(771, 'Alterar Orçamento de Vendas', MODULO_VENDAS, 'Alterar Orçamento de Vendas', '', $obQuery);
    setPermissions(772, 'Impressão do Catálogo de Produtos', MODULO_VENDAS, 'Catálogo de Produtos', 'catalogoProdutos', $obQuery);

    setPermissions(773, 'Incluir Avaliação Individual', MODULO_ATLETAS, 'Incluir Avaliação Individual', '', $obQuery);
    setPermissions(774, 'Alterar Avaliação Individual', MODULO_ATLETAS, 'Alterar Avaliação Individual', '', $obQuery);
    setPermissions(775, 'Excluir Avaliação Individual', MODULO_ATLETAS, 'Excluir Avaliação Individual', '', $obQuery);

    setPermissions(776, 'Incluir Avaliação Coletiva', MODULO_ATLETAS, 'Incluir Avaliação Coletiva', '', $obQuery);
    setPermissions(777, 'Alterar Avaliação Coletiva', MODULO_ATLETAS, 'Alterar Avaliação Coletiva', '', $obQuery);
    setPermissions(778, 'Excluir Avaliação Coletiva', MODULO_ATLETAS, 'Excluir Avaliação Coletiva', '', $obQuery);

    setPermissions(779, 'Incluir Atleta', MODULO_ATLETAS, 'Incluir Atleta', '', $obQuery);
    setPermissions(780, 'Alterar Atleta', MODULO_ATLETAS, 'Alterar Atleta', '', $obQuery);
    setPermissions(781, 'Excluir Atleta', MODULO_ATLETAS, 'Excluir Atleta', '', $obQuery);

    setPermissions(782, 'Exportar Planilha de Cadastro', MODULO_VENDAS, 'Exportar Planilha de Cadastro', '', $obQuery);
    setPermissions(783, 'Importar Planilha de Cadastro', MODULO_VENDAS, 'Importar Planilha de Cadastro', '', $obQuery);

    setPermissions(784, 'Exportar Planilha de Fornecedores', MODULO_VENDAS, 'Exportar Planilha de Fornecedores', '', $obQuery);
    setPermissions(785, 'Importar Planilha de Fornecedores', MODULO_VENDAS, 'Importar Planilha de Fornecedores', '', $obQuery);

    setPermissions(786, 'Atalho de Orçamento de Vendas nos Clientes', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(787, 'Atalho de Pedido de Vendas nos Clientes', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(788, 'Listagem de Carrinhos de Compra da Loja Virtual', MODULO_VENDAS, 'Carrinhos da Loja', 'itensOpenCartLista', $obQuery);
    setPermissions(789, 'Listagem de Aniversariantes', MODULO_VENDAS, 'Aniversariantes', 'aniversariantesLista', $obQuery);

    setPermissions(790, 'Desmembrar Pedido de Vendas para Pedido de Comprar', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(791, 'Impressão de Orçamento de Venda', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(792, 'Relatório de Comissões Geradas', MODULO_RELATORIOS, 'Comissões Geradas', 'relatorioComissoesGeradas', $obQuery);
    setPermissions(793, 'Permitir Alteração de Senha', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(794, 'Permissões da API', MODULO_ADMIN, 'Permissões da API', 'permissoesAPILista', $obQuery);

    setPermissions(795, 'Departamentos de Usuários', MODULO_ADMIN, 'Departamentos de Usuários', 'departamentosUsuarioLista', $obQuery);
    setPermissions(796, 'Grupos de Usuários', MODULO_ADMIN, 'Grupos de Usuários', 'gruposUsuarioLista', $obQuery);

    setPermissions(797, 'Departamentos de Ticket de Atendimento', MODULO_SUPORTE, 'Departamentos de Ticket de Atendimento', 'departamentosTicketAtendimentoLista', $obQuery);
    setPermissions(798, 'Status de Ticket de Atendimento', MODULO_SUPORTE, 'Status de Ticket de Atendimento', 'statusTicketAtendimentoLista', $obQuery);
    setPermissions(799, 'Tickets de Atendimento', MODULO_SUPORTE, 'Tickets de Atendimento', 'ticketsAtendimentoLista', $obQuery);

    setPermissions(800, 'Avaliações Coletivas', MODULO_BI, 'Avaliações Coletivas', 'biFiltroAvaliacaoColetiva', $obQuery);
    setPermissions(801, 'Avaliações Individuais', MODULO_BI, 'Avaliações Individuais', 'biFiltroAvaliacaoIndividual', $obQuery);

    setPermissions(802, 'Permissões de Marketplaces', MODULO_ADMIN, 'Permissões de Marketplaces', 'permissoesMarketplaceLista', $obQuery);
    setPermissions(803, 'Séries de Notas', MODULO_FATURAMENTO, 'Séries de Notas', 'seriesNotasLista', $obQuery);
    setPermissions(804, 'SPED NFe', MODULO_FATURAMENTO, 'SPED NFe', 'spedNfeLista', $obQuery);
    setPermissions(805, 'Certificados', MODULO_FATURAMENTO, 'Certificados', 'certificadosLista', $obQuery);

    setPermissions(806, 'Boletos', MODULO_FINANCEIRO, 'Boletos', 'boletosLista', $obQuery);
    setPermissions(807, 'Borderôs', MODULO_FINANCEIRO, 'Borderôs', 'borderosLista', $obQuery);

    setPermissions(808, 'Orçamentos de Painéis de Energia', MODULO_FINANCEIRO, 'Orçamentos de Painéis de Energia', 'orcamentosPaineisEnergiaLista', $obQuery);
    setPermissions(809, 'Dados de Painéis de Energia em Produtos', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(810, 'Etapas de Pedidos do Marketplace', MODULO_VENDAS, 'Etapas de Pedidos do Marketplace', 'etapasPedidosMarketplaceLista', $obQuery);
    setPermissions(811, 'Tipos de Pacotes', MODULO_ADMIN, 'Tipos de Pacotes', 'tiposPacoteLista', $obQuery);
    setPermissions(812, 'Permitir alteração de avaliação coletiva efetivada', MODULO_ATLETAS, '', '', $obQuery);
    setPermissions(813, 'Permitir alteração de avaliação individual efetivada', MODULO_ATLETAS, '', '', $obQuery);
    setPermissions(814, 'Núcleos esportivos', MODULO_ATLETAS, 'Núcleos esportivos', 'nucleosEsportivosLista', $obQuery);
    setPermissions(815, 'Escalas esportivas', MODULO_ATLETAS, 'Escalas esportivas', 'escalasEsportivas', $obQuery);
    setPermissions(816, 'Totais de Produtos por Marketplace', MODULO_RELATORIOS, 'Totais de Produtos por Marketplace', 'relatorioTotaisProdutosMarketplace', $obQuery);
    setPermissions(817, 'Query Execute', MODULO_ADMIN, 'Query Execute', 'queryExecute', $obQuery);

    setPermissions(818, 'Instâncias Workers', MODULO_ADMIN, 'Instâncias Workers', 'instanciasWorkersLista', $obQuery);
    setPermissions(819, 'Workers Produtos Marketplaces', MODULO_VENDAS, 'Workers Produtos Marketplaces', 'workersProdutosMarketplacesLista', $obQuery);

    setPermissions(820, 'Cadastro de Pacientes', MODULO_CLINICA, 'Pacientes', 'pacientesLista', $obQuery);
    setPermissions(821, 'Incluir Pacientes', MODULO_CLINICA, '', '', $obQuery);
    setPermissions(822, 'Excluir Pacientes', MODULO_CLINICA, '', '', $obQuery);
    setPermissions(823, 'Alterar Pacientes', MODULO_CLINICA, '', '', $obQuery);

    setPermissions(824, 'Cadastro de Deficiência dos Pacientes', MODULO_CLINICA, 'Deficiência dos Pacientes', 'deficienciaPacientesLista', $obQuery);
    setPermissions(825, 'Incluir Deficiência dos Pacientes', MODULO_CLINICA, '', '', $obQuery);
    setPermissions(826, 'Excluir Deficiência dos Pacientes', MODULO_CLINICA, '', '', $obQuery);
    setPermissions(827, 'Alterar Deficiência dos Pacientes', MODULO_CLINICA, '', '', $obQuery);

    setPermissions(828, 'Relatório de Cadastros e Endereços', MODULO_RELATORIOS, 'Cadastros e Endereços', 'relatorioCadastrosEnderecos', $obQuery);

    setPermissions(829, 'Cadastro Simplificado', MODULO_VENDAS, 'Cadastro Simplificado', 'cadastrosSimplificadoLista', $obQuery);

    setPermissions(830, 'Diretórios GED', MODULO_GED, 'Diretórios GED', 'diretoriosGedLista', $obQuery);
    setPermissions(831, 'Arquivos GED', MODULO_GED, 'Arquivos GED', 'arquivosGedLista', $obQuery);

    setPermissions(832, 'Agenda Semanal', MODULO_CLINICA, 'Agenda Semanal', 'agendamentosLista', $obQuery);

    setPermissions(833, 'Check-In de Mercadorias', MODULO_VENDAS, 'Check-In de Mercadorias', 'checkinMercadoriasLista', $obQuery);

    setPermissions(834, 'Movimentações de Crédito do Cliente', MODULO_VENDAS, 'Movimentações de Crédito do Cliente', 'movimentacoesCreditoClienteLista', $obQuery);

    setPermissions(835, 'Permite Notificação de Acesso do Cadastro', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(836, 'Tipos de Embalagem', MODULO_VENDAS, 'Tipos de Embalagem', 'tiposEmbalagemLista', $obQuery);
    setPermissions(837, 'Solicitações de Compra', MODULO_COMPRAS, 'Solicitações de Compra', 'solicitacoesCompraLista', $obQuery);

    setPermissions(838, 'Relatório de Arquivos do GED', MODULO_RELATORIOS, 'Arquivos do GED', 'relatorioArquivosGed', $obQuery);
    setPermissions(839, 'Relatório de Pedidos de Compra', MODULO_RELATORIOS, 'Pedidos de Compra', 'relatorioPedidoCompras', $obQuery);
    setPermissions(840, 'Gateways de Pagamento', MODULO_ADMIN, 'Gateways de Pagamento', 'gatewaysPagamentoLista', $obQuery);

    setPermissions(841, 'Exportar Planilha de Contas à Receber', MODULO_FINANCEIRO, 'Exportar Planilha de Contas à Receber', '', $obQuery);
    setPermissions(842, 'Exportar Planilha de Contas à Pagar', MODULO_FINANCEIRO, 'Exportar Planilha de Contas à Pagar', '', $obQuery);

    setPermissions(843, 'Impedir alteração de CPF/CNPJ na edição do cadastro', MODULO_ADMIN, '', '', $obQuery);

    setPermissions(844, 'Agenda Diária', MODULO_CLINICA, 'Agenda Diária', 'agendamentosDiaLista', $obQuery);

    setPermissions(845, 'Relatório de Boletos', MODULO_RELATORIOS, 'Boletos', 'relatorioBoletos', $obQuery);

    setPermissions(846, 'Bloqueia tipo cadastro em clientes', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(847, 'Ocultar campo referencia em orçamento de vendas', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(848, 'Ocultar campo Valor de Entrada em orçamento de vendas', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(849, 'Ocultar campo Data Primeira Parcela em orçamento de vendas', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(850, 'Bloqueio campo valor unitário no itens orçamento vendas', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(851, 'Cadastro de Atendimento Clínico', MODULO_CLINICA, 'Atendimento Clínico', 'atendimentoClinicoLista', $obQuery);
    setPermissions(852, 'Incluir Atendimento Clínico', MODULO_CLINICA, '', '', $obQuery);
    setPermissions(853, 'Excluir Atendimento Clínico', MODULO_CLINICA, '', '', $obQuery);
    setPermissions(854, 'Alterar Atendimento Clínico', MODULO_CLINICA, '', '', $obQuery);

    setPermissions(855, 'Cadastro de Finalidade do Atendimento Clínico', MODULO_CLINICA, 'Finalidade do Atendimento Clínico', 'finalidadeAtendimentoClinicoLista', $obQuery);
    setPermissions(856, 'Incluir Finalidade do Atendimento Clínico', MODULO_CLINICA, '', '', $obQuery);
    setPermissions(857, 'Excluir Finalidade do Atendimento Clínico', MODULO_CLINICA, '', '', $obQuery);
    setPermissions(858, 'Alterar Finalidade do Atendimento Clínico', MODULO_CLINICA, '', '', $obQuery);

    setPermissions(859, 'Consulta disponibilidade de produtos', MODULO_VENDAS, 'Disponibilidade de Produtos', 'disponibilidadeProdutos', $obQuery);
    setPermissions(860, 'Acompanhamento de Pedidos', MODULO_VENDAS, 'Acompanhamento de Pedidos', 'acompanhamentoPedidos', $obQuery);

    setPermissions(861, 'Relatório de Atendimentos Clínico', MODULO_RELATORIOS, 'Atendimentos Clínico', 'relatorioAtendimentoClinico', $obQuery);
    setPermissions(862, 'Ocultar coluna PREÇO na Disponibilidade de Produto', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(863, 'Monitor de Gateways dos Marketplaces', MODULO_VENDAS, 'Monitor de Gateways dos Marketplaces', 'monitorGatewaysMarketplaceLista', $obQuery);

    setPermissions(864, 'Atualizador dos preços de produtos', MODULO_VENDAS, 'Atualizador dos preços de produtos', 'atualizadorPrecoProdutoLista', $obQuery);

    setPermissions(865, 'Ocultar coluna CUSTO na Disponibilidade de Produto', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(866, 'Liberar descontos por autorização no orçamento de vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(867, 'Acesso a comissões no orçamento de vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(868, 'Acesso a simulador de rentabilidade no orçamento de vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(869, 'Bloqueio campo desconto nos itens orçamento vendas', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(870, 'Cadastro de Aditivos do Simulador de Rentabilidade', MODULO_VENDAS, 'Aditivos do Simulador de Rentabilidade', 'aditivoSimuladorRentabilidadeLista', $obQuery);
    setPermissions(871, 'Incluir Aditivo do Simulador de Rentabilidade', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(872, 'Excluir Aditivo do Simulador de Rentabilidade', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(873, 'Alterar Aditivo do Simulador de Rentabilidade', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(874, 'Permite transmissão do pedido de vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(875, 'Permite importações de pedido de vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(876, 'Libera campo Margem de Desconto no cadastro de clientes', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(877, 'Cadastro de Origens de Leads', MODULO_CRM, 'Origens de Leads', 'origensLeadLista', $obQuery);
    setPermissions(878, 'Incluir Origens de Leads', MODULO_CRM, '', '', $obQuery);
    setPermissions(879, 'Excluir Origens de Leads', MODULO_CRM, '', '', $obQuery);
    setPermissions(880, 'Alterar Origens de Leads', MODULO_CRM, '', '', $obQuery);

    setPermissions(881, 'Cadastro de Classificação de Leads', MODULO_CRM, 'Classificação de Leads', 'classificacoesLeadLista', $obQuery);
    setPermissions(882, 'Incluir Classificação de Leads', MODULO_CRM, '', '', $obQuery);
    setPermissions(883, 'Excluir Classificação de Leads', MODULO_CRM, '', '', $obQuery);
    setPermissions(884, 'Alterar Classificação de Leads', MODULO_CRM, '', '', $obQuery);

    setPermissions(885, 'Cadastro de Status de Leads', MODULO_CRM, 'Status de Leads', 'statusLeadLista', $obQuery);
    setPermissions(886, 'Incluir Status de Leads', MODULO_CRM, '', '', $obQuery);
    setPermissions(887, 'Excluir Status de Leads', MODULO_CRM, '', '', $obQuery);
    setPermissions(888, 'Alterar Status de Leads', MODULO_CRM, '', '', $obQuery);

    setPermissions(889, 'Cadastro de Leads', MODULO_CRM, 'Leads', 'leadsLista', $obQuery);
    setPermissions(890, 'Incluir Lead', MODULO_CRM, '', '', $obQuery);
    setPermissions(891, 'Excluir Lead', MODULO_CRM, '', '', $obQuery);
    setPermissions(892, 'Alterar Lead', MODULO_CRM, '', '', $obQuery);

    setPermissions(893, 'Permite Qualificar Leads', MODULO_CRM, '', '', $obQuery);

    setPermissions(894, 'Cadastro de Fluxos Empresariais', MODULO_ADMIN, 'Fluxos Empresariais', 'fluxosEmpresariaisLista', $obQuery);
    setPermissions(895, 'Incluir Fluxos Empresariais', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(896, 'Excluir Fluxos Empresariais', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(897, 'Alterar Fluxos Empresariais', MODULO_ADMIN, '', '', $obQuery);

    setPermissions(898, 'Permite busca avançada de produtos no orçamento de vendas', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(899, 'Cadastro de Atividades', MODULO_CRM, 'Atividades', 'atividadesLista', $obQuery);
    setPermissions(900, 'Incluir Atividades', MODULO_CRM, '', '', $obQuery);
    setPermissions(901, 'Excluir Atividades', MODULO_CRM, '', '', $obQuery);
    setPermissions(902, 'Alterar Atividades', MODULO_CRM, '', '', $obQuery);

    setPermissions(903, 'Cadastro de Tipos de Atividades', MODULO_CRM, 'Tipos de Atividades', 'tiposAtividadesLista', $obQuery);
    setPermissions(904, 'Incluir Tipos de Atividades', MODULO_CRM, '', '', $obQuery);
    setPermissions(905, 'Excluir Tipos de Atividades', MODULO_CRM, '', '', $obQuery);
    setPermissions(906, 'Alterar Tipos de Atividades', MODULO_CRM, '', '', $obQuery);

    setPermissions(907, 'Permite uso de fluxo empresarial', MODULO_CRM, '', '', $obQuery);
    setPermissions(908, 'Permite consulta de SKU ao selecionar as especificações no orçamento de vendas.', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(909, 'Atalho de Contas à Receber na Lista dos Clientes', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(910, 'Visualizar/Imprimir projeto do orçamento de vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(911, 'Cadastro de Estágios do Orçamento de Vendas', MODULO_VENDAS, 'Estágios do Orçamento de Vendas', 'estagiosOrcamentoVendasLista', $obQuery);
    // setPermissions(912, 'Cadastro de Atividades', MODULO_CRM, 'Atividades', 'atividadesLista', $obQuery);
    setPermissions(913, 'Cadastro de Estágios do Produto do Projeto', MODULO_VENDAS, 'Estágios do Produto do Projeto', 'estagiosProdutosProjetosLista', $obQuery);
    setPermissions(914, 'Cadastro de Motivos do Ticket de Atendimento', MODULO_SUPORTE, 'Motivos do Ticket de Atendimento', 'motivosTicketsAtendimentoLista', $obQuery);

    setPermissions(915, 'Projeto Produtivo', MODULO_VENDAS, 'Projeto Produtivo', 'projetoProdutivoLista', $obQuery);

    setPermissions(916, 'Assinador de Documentos', MODULO_VENDAS, 'Assinador de Documentos', 'assinadorDocumentosLista', $obQuery);
    setPermissions(917, 'Incluir assinaturas de documentos', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(918, 'Excluir assinaturas de documentos', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(919, 'Alterar assinaturas de documentos', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(920, 'Cadastro de Grupo de Campos da Tabela Genérica', MODULO_PROJETO, 'Grupo de Campos da Tabela Genérica', 'grupoCamposTabelaGenericaLista', $obQuery);
    setPermissions(921, 'Incluir Grupo de Campos da Tabela Genérica', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(922, 'Excluir Grupo de Campos da Tabela Genérica', MODULO_PROJETO, '', '', $obQuery);
    setPermissions(923, 'Alterar Grupo de Campos da Tabela Genérica', MODULO_PROJETO, '', '', $obQuery);

    setPermissions(924, 'Atalho de Ordem de Serviço na lista de clientes', MODULO_SUPORTE, '', '', $obQuery);
    setPermissions(925, 'Filas de Atendimento', MODULO_VENDAS, 'Filas de Atendimento', 'filasAtendimentoLista', $obQuery);
    setPermissions(926, 'Lotes de Produção', MODULO_VENDAS, 'Lotes de Produção', 'lotesProducaoLista', $obQuery);
    setPermissions(927, 'Etapas de Ordem de Produção', MODULO_VENDAS, 'Etapas de Ordem de Produção', 'etapasOrdemProducaoLista', $obQuery);

    setPermissions(928, 'Ordens de Produção', MODULO_VENDAS, 'Ordens de Produção', 'ordensProducaoLista', $obQuery);
    setPermissions(929, 'Incluir Produto nas Ordens de Produção', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(930, 'Excluir Produto das Ordens de Produção', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(931, 'Editar Produto das Ordens de Produção', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(932, 'Incluir Etapa nas Ordens de Produção', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(933, 'Excluir Etapa das Ordens de Produção', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(934, 'Editar Etapa das Ordens de Produção', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(935, 'Permite Relacionar Cadastros ', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(936, 'Cadastro de Tipo de Pedido de Vendas', MODULO_VENDAS, 'Tipo de Pedido de Vendas', 'tipoPedidoVendasLista', $obQuery);
    setPermissions(937, 'Incluir Tipo de Pedido de Vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(938, 'Excluir Tipo de Pedido de Vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(939, 'Alterar Tipo de Pedido de Vendas', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(940, 'Cadastro de Desconto de Produto por Cliente', MODULO_VENDAS, 'Desconto de Produto por Cliente', 'descontoProdutoClienteLista', $obQuery);
    setPermissions(941, 'Incluir Desconto de Produto por Cliente', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(942, 'Excluir Desconto de Produto por Cliente', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(943, 'Alterar Desconto de Produto por Cliente', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(944, 'Cadastro de Tags do Pedido de Vendas', MODULO_VENDAS, 'Tags do Pedido de Vendas', 'tagsPedidoVendasLista', $obQuery);
    setPermissions(945, 'Incluir Tags do Pedido de Vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(946, 'Excluir Tags do Pedido de Vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(947, 'Alterar Tags do Pedido de Vendas', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(948, 'Cadastro de Tags do Orçamento de Vendas', MODULO_VENDAS, 'Tags do Orçamento de Vendas', 'tagsOrcamentoVendasLista', $obQuery);
    setPermissions(949, 'Incluir Tags do Orçamento de Vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(950, 'Excluir Tags do Orçamento de Vendas', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(951, 'Alterar Tags do Orçamento de Vendas', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(951, 'Cadastro de Tags da Ordem de Serviços', MODULO_SERVICOS, 'Tags da Ordem de Serviços', 'tagsOrdemServicosLista', $obQuery);
    setPermissions(952, 'Incluir Tags da Ordem de Serviços', MODULO_SERVICOS, '', '', $obQuery);
    setPermissions(953, 'Excluir Tags da Ordem de Serviços', MODULO_SERVICOS, '', '', $obQuery);
    setPermissions(954, 'Alterar Tags da Ordem de Serviços', MODULO_SERVICOS, '', '', $obQuery);

    setPermissions(955, 'Cadastro de Tags do Pedido de Compras', MODULO_COMPRAS, 'Tags do Pedido de Compras', 'tagsPedidoComprasLista', $obQuery);
    setPermissions(956, 'Incluir Tags do Pedido de Compras', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(957, 'Excluir Tags do Pedido de Compras', MODULO_COMPRAS, '', '', $obQuery);
    setPermissions(958, 'Alterar Tags do Pedido de Compras', MODULO_COMPRAS, '', '', $obQuery);

    setPermissions(959, 'Cadastro de Tags da Ordem de Produção', MODULO_VENDAS, 'Tags da Ordem de Produção', 'tagsOrdensProducaoLista', $obQuery);
    setPermissions(960, 'Incluir Tags da Ordem de Produção', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(961, 'Excluir Tags da Ordem de Produção', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(962, 'Alterar Tags da Ordem de Produção', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(962, 'Cadastro de Tags do Lead', MODULO_CRM, 'Tags do Lead', 'tagsLeadsLista', $obQuery);
    setPermissions(963, 'Incluir Tags do Lead', MODULO_CRM, '', '', $obQuery);
    setPermissions(964, 'Excluir Tags do Lead', MODULO_CRM, '', '', $obQuery);
    setPermissions(965, 'Alterar Tags do Lead', MODULO_CRM, '', '', $obQuery);

    setPermissions(966, 'Cadastro de Tags do Cadastro', MODULO_VENDAS, 'Tags do Cadastro', 'tagsCadastrosLista', $obQuery);
    setPermissions(967, 'Incluir Tags do Cadastro', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(968, 'Excluir Tags do Cadastro', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(969, 'Alterar Tags do Cadastro', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(970, 'Cadastro de Tags do Produto', MODULO_VENDAS, 'Tags do Produto', 'tagsProdutosLista', $obQuery);
    setPermissions(971, 'Incluir Tags do Produto', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(972, 'Excluir Tags do Produto', MODULO_VENDAS, '', '', $obQuery);
    setPermissions(973, 'Alterar Tags do Produto', MODULO_VENDAS, '', '', $obQuery);

    setPermissions(974, 'Permite iniciar tratamento de paciente manualmente', MODULO_CLINICA, '', '', $obQuery);

    //setPermissions(975, 'Incluir tratamento do paciente', MODULO_CLINICA, '', '', $obQuery);
    setPermissions(976, 'Excluir Tratamento do Paciente', MODULO_CLINICA, '', '', $obQuery);
    //setPermissions(977, 'Alterar Tratamento do Paciente', MODULO_CLINICA, '', '', $obQuery);

    setPermissions(978, 'Cadastro de Recursos da Interface', MODULO_ADMIN, 'Recursos da Interface', 'recursosInterfaceLista', $obQuery);
    setPermissions(979, 'Incluir Recursos da Interface', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(980, 'Excluir Recursos da Interface', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(981, 'Alterar Recursos da Interface', MODULO_ADMIN, '', '', $obQuery);

    setPermissions(983, 'Cadastro de Tags do Ticket de Atendimento', MODULO_SUPORTE, 'Tags do Ticket de Atendimento', 'tagsTicketsAtendimentoLista', $obQuery);
    setPermissions(982, 'Incluir Tags do Ticket de Atendimento', MODULO_SUPORTE, '', '', $obQuery);
    setPermissions(984, 'Excluir Tags do Ticket de Atendimento', MODULO_SUPORTE, '', '', $obQuery);
    setPermissions(985, 'Alterar Tags do Ticket de Atendimento', MODULO_SUPORTE, '', '', $obQuery);

    setPermissions(986, 'Relatório de Ordens de Produção', MODULO_RELATORIOS, 'Ordens de Produção', 'relatorioOrdensProducao', $obQuery);
    setPermissions(987, 'Relatório de Tickets de Atendimento', MODULO_RELATORIOS, 'Tickets de Atendimento', 'relatorioTicketsAtendimento', $obQuery);
    setPermissions(988, 'Relatório de Ordens de Serviço', MODULO_RELATORIOS, 'Ordens de Serviço', 'relatorioOrdensServico', $obQuery);

    setPermissions(989, 'Auditorias', MODULO_ADMIN, 'Auditorias', 'auditoriasLista', $obQuery);
    setPermissions(990, 'Incluir Auditorias', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(991, 'Excluir Auditorias', MODULO_ADMIN, '', '', $obQuery);
    setPermissions(992, 'Alterar Auditorias', MODULO_ADMIN, '', '', $obQuery);

    setPermissions(993, 'Relatório ABC de Pedidos de Venda por Cliente', MODULO_RELATORIOS, 'ABC Pedidos de Venda', 'relatorioABCPedidoVendas', $obQuery);
}
