<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$sqlCriaTabela = null;
$nomeTabela = 'etapaspedidoscompra';
$campoChave = 'codetapapedidocompra';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave					INTEGER NOT NULL PRIMARY KEY,
			codloja						INTEGER NULL,
			descricao					CHARACTER VARYING(100) NULL,
			titulo						CHARACTER VARYING(250) NULL,
			sequencia					SMALLINT NULL,
			instrucao 					TEXT NULL,
			color 						CHARACTER VARYING NULL,
			enviaemailcliped			BOOLEAN NOT NULL DEFAULT true,
			enviaemaillojped			BOOLEAN NOT NULL DEFAULT true,
			permitemensagemcomprador 	BOOLEAN NOT NULL DEFAULT false, 
			statusexterno 				CHARACTER VARYING(250) NULL,
			inativar					BOOLEAN NOT NULL DEFAULT false
			)WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);


$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			RENAME COLUMN permitemensagemcomprador TO permitemensagem
");


$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN enviaanexopedido BOOLEAN NOT NULL DEFAULT true
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN enviaemailfornped BOOLEAN NOT NULL DEFAULT true
");


if ($sqlCriaTabela) {

    $statement = <<<EOT

INSERT INTO {$obQuery->getSchema($nomeTabela)} (descricao, titulo, sequencia, reciclar, statusexterno, color,instrucao, enviaanexopedido )
VALUES
	('Entrada de Pedido','Entrada de novo pedido',1,false, '','0066FF' ,'Fornecedor, imprima e verifique os itens do pedido de compras com antenção. Confira se os dados de entrega estão corretos buscando evitar problemas na entrega da mercadoria.', false),
	('Pedido Em Produção','Pedido Em Produção',2,false, '', 'FF9933', 'Pedido está em fase de produção.', false),
	('Separação de Produtos','Separação de Produtos',4,false, '', 'FF9933', 'Pedido está em fase de produção.', false),
	('Pedido Rejeitado','Pedido Rejeitado',5,false, '', 'FF0000', 'Este pedido foi rejeitado pelo fornecedor. Entre em contato para maiores exclarecimentos.', false),
	('Enviado para Entrega','Enviado para Entrega',6,false, '', 'FF00FF', 'Use este código para acompanhar a entrega do seu produto no site dos correios pelo link: https://www2.correios.com.br/sistemas/rastreamento/\r\n\r\n***Importante*** \r\n\r\nRecuse a entrega caso a embalagem não esteja em condições adequadas ou apresente sinais de avaria. Você deve realizar a abertura do produto quando do recebimento, preservando a embalagem, para verificar se todos os itens estão em conformidade com o pedido. O transportador do produto adquirido tem a obrigação de aguardar até que você confira o produto e assine a Nota Fiscal ou o Conhecimento de Frete.\r\nCaso você constate qualquer tipo de avaria ou inadequação com seu pedido no ato do recebimento, devolva a mercadoria imediatamente, informando o motivo no verso da Nota Fiscal ou do Conhecimento de Frete. Não deixe de mencionar o motivo da recusa por escrito e não assine o recebimento.\r\nNão serão aceitos produtos por motivo de insatisfação sem a embalagem original em perfeito estado, ou ainda produtos avariados que não tenham sido verificados no ato do recebimento.\r\nPara uma entrega mais rápida informe sempre seu endereço com os dados corretos. O transporte utilizado não está autorizado a abrir ou violar quaisquer volumes. Os produtos devem chegar a sua residência fechados e devidamente lacrados por nossa loja.\r\n\r\nComunique nossa loja a respeito de qualquer divergência antes de receber o produto. Caso não seja possível o contato com nosso atendimento, recuse a entrega. O transportador terá a obrigação de nos comunicar a respeito da recusa e tomaremos as medidas necessárias para substituir o produto ou solucionar o problema apresentado. Nossa Central de Atendimento, quando destas ocorrências, sempre lhe manterá informado a respeito do andamento de seu processo. Você também pode entrar em contato conosco após recusa de recebimento informando o ocorrido, caso no ato não tenha conseguido nos comunicar.\r\n\r\nPreserve a embalagem e a Nota Fiscal, pois estas serão suas garantias contra possíveis defeitos no produto.\r\n\r\nNossas entregas são realizadas sempre em andar térreo. Não realizamos serviço de içamento ou subida de produtos por escadas caso o local não tenha elevador de serviço adequado para transportar o produto para apartamentos superiores. Este tipo de serviço pode ser acordado pelo cliente no momento da entrega, com o próprio transportador ou outro tipo de prestador adequado.\r\n\r\nCaso você não seja o recebedor, tendo indicado um terceiro para estar em seu lugar, lembre-se de repassar os procedimentos listados acima para que este tome as medidas corretas se ocorrer qualquer tipo de divergência na entrega. Não nos responsabilizamos por mercadorias recebidas de maneira inadequada ou sem conferência do produto.', false),
	('Entrega Concluída','Entrega Concluída',7,false, '', '666666', 'Fomos informados de que você recebeu seu produto, poderia fazer uma avaliação?', false)
EOT;

    inputDadosIniciaisPG($statement);
}


$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN fluxoestoque SMALLINT NULL ");