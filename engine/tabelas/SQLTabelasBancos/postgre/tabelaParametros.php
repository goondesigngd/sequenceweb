<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'parametros';
$campoChave = 'codparametro';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			parametro		CHARACTER VARYING(50) NULL,
			valor		 	TEXT NULL,
			inativar		BOOLEAN NOT NULL DEFAULT false,
			reciclar		BOOLEAN NOT NULL DEFAULT false
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN  tipo SMALLINT NULL DEFAULT 1
	");

criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ALTER COLUMN  reciclar SET DEFAULT true
    ");

criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN  descricao TEXT NULL
	");

criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN chave TEXT NULL
	");

if ($sqlCriaTabela) {
    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
				(null,'linkcarrosnaserra',1,'','Link para download das imagens', false),
				(null,'codcrediariopdv',1,'','Código de crediário do PDV', false),
				(null,'mailsendintervaltimer',1,'3000','tempo em milisegundos em um um disparo de email e outro, somente para a tela de sender', false),
				(null,'#endereco',2,'codcadastro=codcadastro;','Filtro para busca de endereços do cliente', false),
				(null,'#planocontadebjuros',2,'tipoconta=3;','', false),
				(null,'#planocontacredjuros',2,'tipoconta=1;','', false),
				(null,'#planocontacreddesc',2,'tipoconta=1;','', false),
				(null,'#planocontadebdesc',2,'tipoconta=3;','', false),
				(null,'#planocontacaixa',2,'tipoconta=3;','', false),
				(null,'paginapadraonewsletter',1,'','Código da página padrão para tela de newsletters', false),
				(null,'paginapadraoproduto',1,'','Código da página padrão para tela de produtos', false),
				(null,'pdvsequenciaautomatica',1,'S','Sequência automática, com comitante S=SIM, N=NÃO', false),
				(null,'tabelaprecopdv',1,'','tabela de preço padrão do pdv', false),
				(null,'grupoprodrelacionado',1,'S','Grupos de produtos relacionados na rela de produtos S=SIM, N=Não', false),
				(null,'importfiles',1,'1=nome da tabela','Importar dados para tabela genérica, código=nome da tabela', false),
				(null,'maxcharsnewstext',1,'900','número máximo de caracteres para o texto da newsletter gerado a partir de um publicação', false),
				(null,'especlimit',1,';','Divisor de inclusão para alguns cadastros, Especificações do produto', false),
				(null,'opcresplimit',1,';','Divisor de inclusão para alguns cadastros, opções de resposta da pesquisa', false),
                (null,'valorjurosdia',1,'1.0','valor de mora ao dia para baixa de títulos', false),
                (null,'newsletterscotadia',1,'800','cota de emails de newsletters enviados por dia', false),
                (null,'linkemailvisto',1,'S','Envia um link remoto no conteúdo da newsletter para identificar se a newsletter foi vista, se o servidor oferece este serviço, não é necessária habilitar este parâmetro', false),
                (null,'tipofrete',1,'40010,41106','tipo de frente dos correios a ser usado no e-commerce: 40010 SEDEX Varejo, 40045 SEDEX a Cobrar Varejo, 40215 SEDEX 10 Varejo, 40290 SEDEX Hoje Varejo, 41106 PAC Varejo', false),
                (null,'danfetipoimp',1,'1','0=Sem geração de DANFE; 1=DANFE normal, Retrato; 2=DANFE normal, Paisagem;', false),
				(null,'grupoemailsite',1,'1','Código do grupo de emails para subscrição no sistema', false),
				(null,'grupotelefonesite',1,'1','Código do grupo de telefones para subscrição no sistema', false),
                (null,'#colaboradoresproduto',2,'codproduto=codproduto;','Filtro para busca de colaboradores do produto', false),
				(null,'transpadraoloja',1,'2','Código da transportadora padrão do e-commerce/loja virtual', false),
				(null,'ipacessoapi',1,'*','Ips de Acesso a API do sequence', false),
				(null,'depositovirtualpadrao',1,'1','Depósito virtual padrão a ser utilizado quando não houver informação no produto.', false),
				(null,'depositofisicopadrao',1,'1','Depósito físico padrão a ser utilizado quando não houver informação no produto.', false),
				(null,'modelonovosemails',1,'000','Código da página onde tem o modelo para envio de novo assinantes', false)
                ");

    # tipofrete: Código do serviço - Ver classe EscapeWork\Frete\Correios\Data

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='#grupoprodutos2' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'#grupoprodutos2',2,'codgruposuperior=codgrupo1;','', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='#grupoprodutos3' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'#grupoprodutos3',2,'codgruposuperior=codgrupo2;','', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='#grupoprodutos4' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'#grupoprodutos4',2,'codgruposuperior=codgrupo3;','', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='#marketplace' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'#marketplace',2,'codloja=codloja;','filtro de marketplace por loja', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='#marketplaceloja' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'#marketplaceloja',2,'codloja=codloja;','filtro de marketplace por loja', false)
	");
}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='#categoriamarketplace' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'#categoriamarketplace',2,'codgatewaymarketplace=codgatewaymarketplace;','Filtro de categoria de marketplace por marketplaces', false)
	");
}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='#produto' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'#produto',2,'codfornecedor=codfornecedor;','filtro de produtos por fornecedor', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='danfetipoimp' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'danfetipoimp',1,'0=Sem geração de DANFE; 1=DANFE normal, Retrato; 2=DANFE normal, Paisagem;', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='retencaobackup' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'retencaobackup',1,'1','Quantidade de arquivos de backup permitidas', false)
	");

}

if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='pesopadraoproduto' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'pesopadraoproduto',1,'','Peso padrão para produtos sem peso informado.', false)
	");

}

if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='alturapadraoproduto' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'alturapadraoproduto',1,'','Altura padrão para produtos sem altura informada.', false)
	");

}

if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='largurapadraoproduto' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'largurapadraoproduto',1,'','Altura padrão para produtos sem largura informada.', false)
	");

}

if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='comprimentopadraoproduto' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'comprimentopadraoproduto',1,'','Comprimento padrão para produtos sem comprimento informado.', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='proxretencao' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'proxretencao',1,'1','Sequência de contagem das retenções de backup', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='ambientenfe' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'ambientenfe',1,'2','Informa se o ambiente NFE será 1=Produção ou 2=Homologação (Testes).', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='gerarcontasreceber' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'gerarcontasreceber',1,'1','Favorece a geração de parcelas no contas a receber a partir do faturamento por pedido de vendas.', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='motivomovimentoentradainicial' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'motivomovimentoentradainicial',1,'1','Motivo da Movimentação de EPI padrão para o primeiro movimento de um funcionário.', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='codpaginapadraocadastros' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'codpaginapadraocadastros',1,'1','Código da Página padrão para o módulo de cadastros (clientes).', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='cadastroenderecoindividual' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'cadastroenderecoindividual',1,'0','Permitir cadastro de endereço individualizado no módulo de cadastros', 'modulo-cadastros', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='cadastrocontatoindividual' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'cadastrocontatoindividual',1,'0','Permitir cadastro de forma de contato individualizada no módulo de cadastros', 'modulo-cadastros', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='cadastrodocumentoindividual' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'cadastrodocumentoindividual',1,'0','Permitir cadastro de documento individualizado no módulo de cadastros', 'modulo-cadastros', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='cadastrodadosatleta' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'cadastrodadosatleta',1,'0','Permitir cadastro de dados do atleta no módulo de cadastros', 'modulo-cadastros', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='cadastrostipooculto' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'cadastrostipooculto',1,'0','Ocultar campo Tipo no módulo de cadastros', 'modulo-cadastros', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='cadastrosfaseoculto' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'cadastrosfaseoculto',1,'0','Ocultar campo Fase no módulo de cadastros', 'modulo-cadastros', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='cadastrostipovalorpadrao' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'cadastrostipovalorpadrao',1,'1','Valor inicial para o tipo de cadastro de cliente sendo: 1=Pessoa Física, 2= Jurídica', 'modulo-cadastros', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='cadastrosfasevalorpadrao' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'cadastrosfasevalorpadrao',1,'2','Valor padrão para o campo Fase no módulo de cadastros.', 'modulo-cadastros', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='prazonotificacaoepisexpiracao' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'prazonotificacaoepisexpiracao',1,'5','Valor padrão para o prazo de notificação (em dias) dos EPIs em expiração', '', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='totaldiscosistema' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'totaldiscosistema',1,'1073741824','Valor total de espaço em disco para o sistema (em bytes)', '', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='pespadraoorcamentovendas' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'pespadraoorcamentovendas',1,'1','Código do procedimento de Entrada e Saída padrão para inclusão de itens do orçamento de vendas.', '', false)
	");

}

//
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='transpclifororcvenda' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'transpclifororcvenda',1,'fornecedor','Transportadora do Cliente / Fornecedor na abertura do orçamento de vendas.', '', false)
	");

}

//
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='bairrolivreendereco' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'bairrolivreendereco',1,'N','Campo bairro do endereço de cadastros em modo digitação livre. (S=SIM | N=NÃO)', '', false)
	");

}

//
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='cidadelivreendereco' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'cidadelivreendereco',1,'N','Campo cidade do endereço de cadastros em modo digitação livre. (S=SIM | N=NÃO)', '', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='codpaginapadraoprodutos' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'codpaginapadraoprodutos',1,'1','Código da Página padrão para o módulo de produtos.', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='statuspadraoimportacaopedido' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
			VALUES
			(null,'statuspadraoimportacaopedido',1,'1','Status padrão para importação de pedido.', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='gatewaypadraoimportapedidovenda' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
			VALUES
			(null,'gatewaypadraoimportapedidovenda',1,null,'Gateway padrão para importação dos pedidos de vendas.', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='gatewaypadraoimportafaturamento' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
			VALUES
			(null,'gatewaypadraoimportafaturamento',1,null,'Gateway padrão para importação do faturamento.', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='espelhasaldoprodparaprodmarketplace' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
			VALUES
			(null,'espelhasaldoprodparaprodmarketplace',1,'N','Espelhar saldo de produto para os produtos do marketplace.(S=SIM | N=NÃO)', false)
	");

}

if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='deppadraomovprod' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
			VALUES
			(null,'deppadraomovprod',1,'1','Depósito padrão para movimentação de produto.', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='codstatusticketatendimentopadraoinicializacao' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
			VALUES
			(null,'codstatusticketatendimentopadraoinicializacao',1,'1','Status padrão para inicialização de tickets.', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='codstatusticketatendimentopadraofinalizacao' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
			VALUES
			(null,'codstatusticketatendimentopadraofinalizacao',1,'4','Status padrão para finalização de tickets.', false)
	");

}

// Fornecedor padrão de produtos
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='fornpadraoprod' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
			VALUES
			(null,'fornpadraoprod',1,null,'Código do fornecedor padrão em produtos. (ID do cadastro de fornecedores)', false)
	");

}

// Fornecedor padrão de produtos
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='forcefornpadraoimportpedvend' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
			VALUES
			(null,'forcefornpadraoimportpedvend',1,'N','Força fornecedor padrão do produto na importação do pedido de vendas. (S=SIM | N=NÃO)', false)
	");

}

// Produto Padrão Check-In
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='codprodutopadraocheckinmercadoria' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
			VALUES
			(null,'codprodutopadraocheckinmercadoria',1,'8','Código do produto padrão para check-in de mercadoria', false)
	");

}

// Página padrão check-in
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='codpaginapadraocheckinmercadoria' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
			VALUES
			(null,'codpaginapadraocheckinmercadoria',1,'','Código da página padrão para check-in de mercadoria', false)
	");

}

// Quantidade de dias de cancelamento do boleto
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='qtddiascancelamentoboleto' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
			VALUES
			(null,'qtddiascancelamentoboleto',1,'90','Quantidade de dias padrão para cancelamento do boleto enviado ao banco', false)
	");

}

// Exibir dados do painel de energia no cadastro de produtos
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='exibirdadospaineisenergiaprodutos' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
			VALUES
			(null,'exibirdadospaineisenergiaprodutos',1,'N','Exibir dados do painel de energia no cadastro de produtos', false)
	");

}

// Exibir dados de acesso do cadastro na aba principal
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='exibeformacessosabaprincipal' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'exibeformacessosabaprincipal',1,'N','Exibe os campos da aba de acesso na aba principal do cadastro. (S=SIM | N=NÃO)', 'modulo-cadastros', false)
	");

}

// Exibir dados de acesso do cadastro na aba principal
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='origemquantidadepmp' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'origemquantidadepmp',1,'virtual','Tipo estoque de origem para informar quantidade dos produtos do marketplace (virtual | fisico)', '', false)
	");

}

// Define que as condições de pagamento do orçamento de vendas, serão exibidas por representantes.
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='condicoespagamentonorepresentante' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'condicoespagamentonorepresentante',1,'N','Define que as condições de pagamento do orçamento de vendas, serão exibidas por representantes. (S=SIM | N=NÃO)', '', false)
	");

}

// // Ocultar aba Dados Bancários formulário Cliente
// if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='ocultardadosbancarioscadastros' ")) === 0) {

//     inputDadosIniciaisPG("
//             INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
//             VALUES
//             (null, 'ocultardadosbancarioscadastros', 1, 'N', 'Oculta aba de dados bancários no formulario de cadastro de cliente', false)
//     ");

// }

// // Ocultar aba imagens formulário Cliente
// if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='ocultarimagenscadastros' ")) === 0) {

//     inputDadosIniciaisPG("
//             INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
//             VALUES
//             (null, 'ocultarimagenscadastros', 1, 'N', 'Oculta aba de imagens no formulario de cadastro de cliente', false)
//     ");

// }

// // Ocultar aba acessos formulário Cliente
// if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='ocultaracessoscadastros' ")) === 0) {

//     inputDadosIniciaisPG("
//             INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
//             VALUES
//             (null, 'ocultaracessoscadastros', 1, 'N', 'Oculta aba de acessos no formulario de cadastro de cliente', false)
//     ");

// }

// Define que as condições de pagamento do orçamento de vendas, serão exibidas por representantes.
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='dataorcamentonopedidovendaefetivacao' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'dataorcamentonopedidovendaefetivacao',1,'N','Persiste a data de criação do orçamento de vendas para o pedido de vendas na efetivação. (S=SIM | N=NÃO)', '', false)
	");

}

// Define que as condições de pagamento do orçamento de vendas, serão exibidas por representantes.
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='saldofixointegracaoestoque' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'saldofixointegracaoestoque',1,'N','Mantém o estoque do produto, independente do gateway integrado. (S=SIM | N=NÃO).', '', false)
	");

}

// Define que as condições de pagamento do orçamento de vendas, serão exibidas por representantes.
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='crianotificacapushnovosemails' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'crianotificacapushnovosemails',1,'N','Cria notificações de web push para novos e-mails cadastrados pela API, sendo S=SIM | N=NÃO.', '', false)
	");

}

// Define que as condições de pagamento do orçamento de vendas, serão exibidas por representantes.
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='exibirgrupoespecitemorcamento' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'exibirgrupoespecitemorcamento',1,'N','Exibir grupo de especificação na estruturação da descrição auxiliar do produto no orçamento de vendas, sendo S=SIM | N=NÃO.', '', false)
	");

}

// Define que as condições de pagamento do orçamento de vendas, serão exibidas por representantes.
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='etapapedvenddesmembramento' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'etapapedvenddesmembramento',1,'','Código da etapa do pedido de vendas padrão quando desmembrado para pedidos de compra.', '', false)
	");

}

// Define que as condições de pagamento do orçamento de vendas, serão exibidas por representantes.
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='markuplojaintegracaoproduto' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'markuplojaintegracaoproduto',1,'S','Utiliza markup da loja na margem do produto nos recebimentos por integração.', '', false)
	");

}

// Define que as condições de pagamento do orçamento de vendas, serão exibidas por representantes.
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='codclipadraopedcompra' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'codclipadraopedcompra',1,'','Código do cliente/comprador padrão para pedido de compra gerados a partir do desmembramento de ped. vendas. ', '', false)
	");

}

// Define que as condições de pagamento do orçamento de vendas, serão exibidas por representantes.
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='listaprodsemprecoapi' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'listaprodsemprecoapi',1,'S','Permite a exibição de produtos sem preço na listagem da API.', '', false)
	");

}

// Define que as condições de pagamento do orçamento de vendas, serão exibidas por representantes.
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='etapasignoradasrelpedidovenda' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'etapasignoradasrelpedidovenda',1,'','Código das etapas do pedido de vendas a serem ignoradas no relatório de pedido de vendas, ex: 1,5,3,8, etc...', '', false)
	");

}

// Fornecedor padrão de produtos
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='fornpadraopedvendporapi' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
			VALUES
			(null,'fornpadraopedvendporapi',1,null,'Código do fornecedor padrão em pedido de vendas cadastrados por API. (ID do cadastro de fornecedores)', false)
	");

}

// Fornecedor padrão de produtos
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='etapapedvenddesmembramento' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
			VALUES
			(null,'etapapedvenddesmembramento',1,null,'Etapa em que o pedido de vendas precisará estar para que possa ser realizado o desmembramento automático.', false)
	");

}

// Canais de entrega de notificações
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='canaisnotificacoes' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
			VALUES
			(null,'canaisnotificacoes',1,'1,2,3,4,5,6','Canais de envio de notificações separados por vírgula, sendo 1=WEBPUSH, 2=EMAIL, 3=SMS, 4=SOUND, 5=APP, 6=SEQUENCEWEB', false)
	");

}

// Canais de entrega de notificações
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='converteleadorcamentovenda' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, reciclar)
			VALUES
			(null,'converteleadorcamentovenda',1,'S','Converte Lead em orçamento de Vendas ao Qualificar', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='codpaginapadraolead' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'codpaginapadraolead',1,'1','Código da página padrão para o formulário de Lead.', false)
	");

}

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='origemprecoproddesmembpedvend' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo,valor,descricao, reciclar)
			VALUES
			(null,'origemprecoproddesmembpedvend',1,'custo-produto','Origem do preço do produto para desmembramento do pedido de vendas.  informe: custo-produto ou venda-produto', false)
	");

}

// Define que as condições de pagamento do orçamento de vendas, serão exibidas por representantes.
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='estagioinicialprodutoprojeto' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'estagioinicialprodutoprojeto',1,'1','Código do estágio inicial do produto do projeto.', '', false)
	");

}

// Define que as condições de pagamento do orçamento de vendas, serão exibidas por representantes.
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='estagioinicialorcamentovendas' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'estagioinicialorcamentovendas',1,'1','Código do estágio inicial do orçamento de vendas.', '', false)
	");

}

// Define que as condições de pagamento do orçamento de vendas, serão exibidas por representantes.
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='jsonaberturaprodutoprojeto' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'jsonaberturaprodutoprojeto',1,'','Json contendo estrutura inicial para abertura de produtos do projeto.', '', false)
	");

}

if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='jsonaberturaprodutopedido' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'jsonaberturaprodutopedido',1,'','Json contendo estrutura inicial para abertura de produtos do pedido de vendas.', '', false)
	");

}

// Define que as condições de pagamento do orçamento de vendas, serão exibidas por representantes.
if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='autenticacaoapiassinador' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'autenticacaoapiassinador',1,'{token:\"\",key:\"\",env:\"test\"}','JSON contendo estrutura de autenticacao para API do assinador de documentos.', '', false)
	");

}

if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='interacaojsongridprojprod' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'interacaojsongridprojprod',1,'','Script do usário para interação com o grid de projeto produtovo.', '', false)
	");

}

if (count(sqlExecute("SELECT codparametro FROM {$obQuery->getSchema($nomeTabela)} WHERE parametro='interacaoitemjsongridprojprod' ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codparametro, parametro, tipo, valor, descricao, chave, reciclar)
			VALUES
			(null,'interacaoitemjsongridprojprod',1,'','Script do usário para interação com o item do grid de projeto produtovo.', '', false)
	");

}
