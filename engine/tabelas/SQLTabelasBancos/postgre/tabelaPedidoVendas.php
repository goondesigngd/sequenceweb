<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'pedidovendas';
$campoChave = 'codpedidovenda';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codcliente		INTEGER NULL,
			codendereco		INTEGER NULL,
			codloja			INTEGER NULL,
			emissao			DATE NULL,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcliente", "codcadastro", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "enderecos", "codendereco", "codendereco", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "usuarios", "codusuario", "codusuario", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createIndexPG($nomeTabela, "codpedidovenda", $obQuery);
$sqlInsert = (boolean) createIndexPG($nomeTabela, "codcliente", $obQuery);
$sqlInsert = (boolean) createIndexPG($nomeTabela, "codloja", $obQuery);
$sqlInsert = (boolean) createIndexPG($nomeTabela, "codusuario", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codusuario 				INTEGER  NULL ");

// coluna origem
// 1 = pedido venda normal
// 2 = pedido venda PDV
// 3 pedido de venda feita por outros sistema (sites, etc...)

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN origem 					SMALLINT DEFAULT 1 ");
//$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN inativar                    BOOLEAN NOT NULL DEFAULT false ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN dataconfirmacao			DATE NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN dataaceite				DATE NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN dataenvio				DATE NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codfinanceira            INTEGER NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codcondicaofinanceira    INTEGER NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codportador              INTEGER NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN parcela            		SMALLINT NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN valorentrada       		DOUBLE PRECISION NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codcolaborador     		INTEGER NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN fixaparcela        		BOOLEAN NULL DEFAULT false ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN primeirovencimento 		DATE NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN avista      				BOOLEAN NULL DEFAULT false ");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codtransportadora	 	INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codtransportadora", "codfornecedor", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codestadotransportadora	INTEGER NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN enderecotransportadora	CHARACTER VARYING NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codcidadetransportadora	INTEGER NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN cnpjtransportadora		CHARACTER VARYING(50) NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN ietransportadora			CHARACTER VARYING(50) NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN placatransporte			CHARACTER VARYING(10) NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codestadotransporte		INTEGER NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN tipofrete				SMALLINT NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN volumemercadoria			DOUBLE PRECISION NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN pesobrutomercadoria		DOUBLE PRECISION NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN pesoliquidomercadoria	DOUBLE PRECISION NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN numeromercadoria			DOUBLE PRECISION NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN especiemercadoria		CHARACTER VARYING(50) NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN marcamercadoria			CHARACTER VARYING(50) NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN dadosadicionais			TEXT NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN titular					CHARACTER VARYING NULL ");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ALTER COLUMN fixaparcela        		DROP NOT NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ALTER COLUMN avista      				DROP NOT NULL ");

//ADICIONADO DIA 20/06/2016
/*
Tipo Pedido:
- Normal
- Devolução de Compra
 */
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN tipopedido                 SMALLINT NOT NULL DEFAULT 1");

// Imprime Dt e Hr Saída
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN impsaidaentrada            SMALLINT NOT NULL DEFAULT 1 ");

/*
- Cod Local Serviço
- Munic. Serviço (preechimento automático se informado código de local de serviço)
- Estado Serv. (preechimento automático se informado código de local de serviço)
 */
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codlocalservico            INTEGER NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codcidadeservico           INTEGER NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codestadoservico           INTEGER NULL ");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN  valortotal         		DOUBLE PRECISION NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN  valordespesa 				DOUBLE PRECISION NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN  valorseguro 				DOUBLE PRECISION NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN  valorfrete 				DOUBLE PRECISION NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN  valordesconto 			DOUBLE PRECISION NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN  valorfinal 				DOUBLE PRECISION NULL");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cidades", "codcidadeservico", "codcidade", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "estados", "codestadoservico", "codestado", "RESTRICT", "RESTRICT", $obQuery);

// observações gerais que podem vir do ecommerce
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN observacoes				TEXT NULL");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN transactioncode			CHARACTER VARYING NULL");

// observações gerais que podem vir do ecommerce
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN linkboleto					TEXT NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN metodopagamento			CHARACTER VARYING NULL");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN referencia					CHARACTER VARYING NULL");

// formas de entregas que a transportadora oferece para informar no pedido de vendas
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN formaentrega	CHARACTER VARYING NULL");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN horaemissao TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00' ");

/*

$sqlInsert = ( boolean ) criaTabelas("
ALTER TABLE {$obQuery->getSchema($nomeTabela)}
ADD CONSTRAINT pedidos_codcliente_fkey FOREIGN KEY (codcliente)
REFERENCES {$obQuery->getSchema('cadastros')} (codcadastro) MATCH SIMPLE
ON UPDATE RESTRICT ON DELETE RESTRICT
");

$sqlInsert = ( boolean ) criaTabelas("
ALTER TABLE {$obQuery->getSchema($nomeTabela)}
ADD CONSTRAINT pedidos_codloja_fkey FOREIGN KEY (codloja)
REFERENCES {$obQuery->getSchema('lojas')} (codloja) MATCH SIMPLE
ON UPDATE RESTRICT ON DELETE RESTRICT
");

$sqlInsert = ( boolean ) criaTabelas("
ALTER TABLE {$obQuery->getSchema($nomeTabela)}
ADD CONSTRAINT pedidos_codendereco_fkey FOREIGN KEY (codendereco)
REFERENCES {$obQuery->getSchema('enderecos')} (codendereco) MATCH SIMPLE
ON UPDATE RESTRICT ON DELETE RESTRICT
");
 */

// Campo alimentado por trigger
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codetapapedido INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "etapaspedidos", "codetapapedido", "codetapapedido", "RESTRICT", "RESTRICT", $obQuery);

//
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codgatewaymarketplace INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "gatewaymarketplace", "codgatewaymarketplace", "codgatewaymarketplace", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN cupom CHARACTER VARYING NULL");

// Campo alimentado por trigger
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codetapaexternapedido INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "etapaspedidos", "codetapaexternapedido", "codetapapedido", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codorcamentovenda INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "orcamentovendas", "codorcamentovenda", "codorcamentovenda", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codfornecedor INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codfornecedor", "codfornecedor", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN idexterno CHARACTER VARYING NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN ordemcompra CHARACTER VARYING NULL");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codgatewaypagamento INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "gatewaypagamento", "codgatewaypagamento", "codgatewaypagamento", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN dataprevisaoentrega 		DATE NULL ");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN tagspedidovendas CHARACTER VARYING NULL");


$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codpedidovendasuperior INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "pedidovendas", "codpedidovendasuperior", "codpedidovenda", "CASCADING", "CASCADING", $obQuery);
