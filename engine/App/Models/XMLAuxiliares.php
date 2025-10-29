<?php

class XMLAuxiliares
{

    public function listarDadosAMF()
    {

        $xml = " <modulos label='Cadastros' icon='icoCadastros'>

		            <modulos label='Cadastros A' icon='icoCadastros'>
						<modulos label='Agenda' modulo='modules.viewsModules.geral.TelaAgenda' icon='icoAgenda'/>
						<modulos label='Ambientes' modulo='modules.viewsModules.projetos.TelaAmbiente'  />
						<modulos label='Avaliações de Produtos' modulo='modules.viewsModules.cms.TelaAvaliacoesProdutos' />
					</modulos>

					<modulos label='Cadastros B' icon='icoCadastros'>
						<modulos label='Bairros' modulo='modules.viewsModules.clientes.TelaBairro' icon='Icones.icoAgenda' />
						<modulos label='Bancos' modulo='modules.viewsModules.geral.TelaBancos' icon='Icones.icoAgenda' />
					</modulos>

					<modulos label='Cadastros C' icon='icoCadastros'>
						<modulos label='Cargos' modulo='modules.viewsModules.clientes.TelaCargo' icon='Icones.icoAgenda' />
						<modulos label='Categorias de Publicações'   modulo='modules.viewsModules.cms.TelaCategoriasPublicacoes'  />
                        <modulos label='CFOP' modulo='modules.viewsModules.geral.TelaCFOP' />
						<modulos label='Cidades' modulo='modules.viewsModules.clientes.TelaCidade' icon='Icones.icoAgenda' />
                        <modulos label='Classificações Projetos' modulo='modules.viewsModules.projetos.TelaClassificacaoProjeto' icon='Icones.icoAgenda' />
						<modulos label='Colab./Associados/Membros' modulo='modules.viewsModules.geral.TelaColaborador' icon='icoColaboradores' />
						<modulos label='Condições da Financeira' modulo='modules.viewsModules.geral.TelaCondicoesFinanceira' icon='Icones.icoAgenda' />
						<modulos label='Configurador Horas' modulo='modules.viewsModules.geral.TelaConfiguradorHoras' />
						<modulos label='Cupons' modulo='modules.viewsModules.cms.TelaCupons' />
					</modulos>

					<modulos label='Cadastros D' icon='icoCadastros'>
                        <modulos label='Dados Bancários' modulo='modules.viewsModules.geral.TelaDadosBancario' />
						<modulos label='Depósitos' modulo='modules.viewsModules.geral.TelaDeposito' />
						<modulos label='Diretivas de Conversão' modulo='modules.viewsModules.geral.TelaDiretivasConversoes' />
						<modulos label='Documentos' modulo='modules.viewsModules.geral.TelaDocumentosImpressao' icon='Icones.icoAgenda' />
					</modulos>

					<modulos label='Cadastros E' icon='icoCadastros'>
						<modulos label='Edifícios' modulo='modules.viewsModules.clientes.TelaEdificio' icon='icoEdificio' />
                        <modulos label='E-mails' modulo='modules.viewsModules.clientes.TelaEmail'  />
						<modulos label='Estados' modulo='modules.viewsModules.clientes.TelaEstado' icon='Icones.icoAgenda' />
						<modulos label='Estoques' modulo='modules.viewsModules.geral.TelaEstoque'  />
                        <modulos label='Etapas do Pedido' modulo='modules.viewsModules.geral.TelaEtapasPedido'  />
						<modulos label='Eventos' modulo='modules.viewsModules.geral.TelaEventos' />
						<modulos label='Eventos do Banco de Horas' modulo='modules.viewsModules.geral.TelaEventosBancoHoras' />
					</modulos>

					<modulos label='Cadastros F' icon='icoCadastros'>
						<modulos label='Fornecedores' modulo='modules.viewsModules.geral.TelaFornecedor' icon='Icones.icoAgenda' />
					</modulos>

					<modulos label='Cadastros G' icon='icoCadastros'>
						<modulos label='Grupos de Ambientes' modulo='modules.viewsModules.projetos.TelaGrupoAmbiente' icon='Icones.icoAgenda' />
						<modulos label='Grupos de Clientes' modulo='modules.viewsModules.clientes.TelaGrupoCadastro' icon='Icones.icoAgenda' />
						<modulos label='Grupos de Colaboradores' modulo='modules.viewsModules.geral.TelaGrupoColaboradores' icon='Icones.icoAgenda' />
                        <modulos label='Grupos de E-mails' modulo='modules.viewsModules.clientes.TelaGrupoEmail'  />
                        <modulos label='Grupo Especificações do Produto' modulo='modules.viewsModules.geral.TelaGrupoEspecificacoesProduto'  />
						<modulos label='Grupos de Produtos 1' modulo='modules.viewsModules.geral.TelaGrupoProdutos1'  />
						<modulos label='Grupos de Produtos 2' modulo='modules.viewsModules.geral.TelaGrupoProdutos2'  />
						<modulos label='Grupos de Produtos 3' modulo='modules.viewsModules.geral.TelaGrupoProdutos3'  />
						<modulos label='Grupos de Produtos 4' modulo='modules.viewsModules.geral.TelaGrupoProdutos4'  />
						<modulos label='Grupos de Telefones' modulo='modules.viewsModules.clientes.TelaGrupoTelefone'  />
					</modulos>

					<modulos label='Cadastros I' icon='icoCadastros'>
					    <modulos label='Impressoras' modulo='modules.viewsModules.geral.TelaImpressoras' icon='Icones.icoCupom' />
						<modulos label='Indicações' modulo='modules.viewsModules.clientes.TelaIndicacao' icon='Icones.icoAgenda' />
					</modulos>

					<modulos label='Cadastros L' icon='icoCadastros'>
						<modulos label='Lançamentos Caixas' modulo='modules.viewsModules.geral.TelaLancamentosCaixa' icon='icoLancamentos' />
                        <modulos label='Lançamentos Horas' modulo='modules.viewsModules.geral.TelaLancamentosHoras' />
						<modulos label='Links Analizing' modulo='modules.viewsModules.geral.TelaLinksAnalizing' />
						<modulos label='Lojas / Empresas' modulo='modules.viewsModules.geral.TelaLojas' icon='icoStore' />
					</modulos>

					<modulos label='Cadastros M' icon='icoCadastros'>
						<modulos label='Marcas' modulo='modules.viewsModules.cms.TelaMarcas' />
						<modulos label='Motivos Descadastro E-mails' modulo='modules.viewsModules.projetos.TelaMotivosUnsubscribeEmail'  />
					</modulos>

					<modulos label='Cadastros N' icon='icoCadastros'>
						<modulos label='NCM' modulo='modules.viewsModules.geral.TelaNCM' />
						<modulos label='Newsletters' modulo='modules.viewsModules.geral.TelaNewsLetters'  />
						<modulos label='Notificações' modulo='modules.viewsModules.cms.TelaNotificacoes'  />
					</modulos>

					<modulos label='Cadastros O' icon='icoCadastros'>
                        <modulos label='Opções Gerais' modulo='modules.viewsModules.geral.TelaOpcoesGerais'  />
					</modulos>

					<modulos label='Cadastros P' icon='icoCadastros'>
						<modulos label='Países' 	modulo='modules.viewsModules.clientes.TelaPais' icon='Icones.icoAgenda' />
						<modulos label='Páginas' 	modulo='modules.viewsModules.cms.TelaPagina'  />
						<modulos label='Páginas Acessos Usuários' modulo='modules.viewsModules.cms.TelaPaginasUsuarios' />
                        <modulos label='Parâmetros' modulo='modules.viewsModules.geral.TelaParametros' />
                        <modulos label='PDV' modulo='modules.viewsModules.geral.TelaPDV'/>
                        <modulos label='Pes (Proc. Entr. e Saida)' modulo='modules.viewsModules.faturamento.TelaPes' />
                        <modulos label='Pesquisa (Goon Ask)' modulo='modules.viewsModules.geral.TelaPesquisa' />
						<modulos label='Portadores' modulo='modules.viewsModules.geral.TelaPortadores' icon='Icones.icoAgenda' />
						<modulos label='Posição dos Pedidos' modulo='modules.viewsModules.pedidos.TelaPosicaoPedidos' />
                        <modulos label='Plano de Contas' modulo='modules.viewsModules.geral.TelaPlanoContas' icon='icoPlanoContas' />
						<modulos label='Produtos / Atividades / Serviços' modulo='modules.viewsModules.geral.TelaProdutos' icon='icoProdutos' />
						<modulos label='Profissões' modulo='modules.viewsModules.clientes.TelaProfissao' icon='icoProfissao' />
						<modulos label='Push Subscriptions' modulo='modules.viewsModules.cms.TelaPushSubscriptions'  />
					</modulos>

					<modulos label='Cadastros R' icon='icoCadastros'>
						<modulos label='Regiões' modulo='modules.viewsModules.clientes.TelaRegiao' icon='Icones.icoAgenda' />
						<modulos label='Regras Pedido Vendas' modulo='modules.viewsModules.cms.TelaRegrasPedidoVendas' />
						<modulos label='Relatórios' icon='icoCadastros'>
                            <modulos label='DRE' modulo='modules.viewsModules.geral.filtrosReports.FiltroDre' />
							<modulos label='Fluxo de Caixa' modulo='modules.viewsModules.geral.filtrosReports.FiltroFluxoCaixa' />
							<modulos label='Fluxo de Caixa Horizontal' modulo='modules.viewsModules.geral.filtrosReports.FiltroFluxoCaixaHorizontal' />
							<modulos label='Fluxo de Caixa Horiz. Forn / Cli' modulo='modules.viewsModules.geral.filtrosReports.FiltroFluxoCaixaHorizontalFornec' />
						</modulos>
					</modulos>

					<modulos label='Cadastros S' icon='icoCadastros'>
						<modulos label='Sender Mail' modulo='modules.viewsModules.geral.TelaSender' icon='icoSendEmail' />
						<modulos label='Séries das Notas' modulo='modules.viewsModules.faturamento.TelaSeriesNotas' />
						<modulos label='SKU Manager' modulo='modules.viewsModules.geral.TelaSKUManager' />
					</modulos>

					<modulos label='Cadastros T' icon='icoCadastros'>
						<modulos label='Tabelas Financeiras' modulo='modules.viewsModules.geral.TelaTabelasFinanceiras' icon='icoTabelasFinanceiras' />
						<modulos label='Tabelas Genéricas' modulo='modules.viewsModules.geral.TelaTabelasGenericas' />
						<modulos label='Tags' modulo='modules.viewsModules.cms.TelaTags' />
						<modulos label='Telefones' modulo='modules.viewsModules.clientes.TelaTelefone'  />
					</modulos>

					<modulos label='Cadastros U' icon='icoCadastros'>
						<modulos label='Usuários' modulo='modules.viewsModules.geral.TelaUsuarios' icon='icoUser' />
					</modulos>
				</modulos>";

        return $xml;
    }

}
