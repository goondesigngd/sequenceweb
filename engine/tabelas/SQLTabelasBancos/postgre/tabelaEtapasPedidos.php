<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$sqlCriaTabela = null;
$nomeTabela = 'etapaspedidos';
$campoChave = 'codetapapedido';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	  INTEGER NOT NULL PRIMARY KEY,
			descricao	 	  CHARACTER VARYING(100) NULL,
			titulo            CHARACTER VARYING(250) NULL,
			sequencia         SMALLINT NULL,
			modeloemail		  TEXT NULL,
			enviaemailcliped  BOOLEAN NOT NULL DEFAULT true,
			enviaemaillojped  BOOLEAN NOT NULL DEFAULT true,
			tipocontrole      SMALLINT NULL DEFAULT 3,
			inativar	 	  BOOLEAN NOT NULL DEFAULT false,
			reciclar          BOOLEAN NOT NULL DEFAULT true
			)WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN statusexterno CHARACTER VARYING(250) NULL
	");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN informapostagem BOOLEAN NOT NULL DEFAULT false
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN instrucao TEXT NULL
	");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN permitemensagemcomprador BOOLEAN NOT NULL DEFAULT false
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN color CHARACTER VARYING NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN listarprodutos BOOLEAN NOT NULL DEFAULT true
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN fluxoestoque SMALLINT NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN diasprazo SMALLINT NULL
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN envialinkboleto BOOLEAN NOT NULL DEFAULT false
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN enviaanexopedido BOOLEAN NOT NULL DEFAULT true
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN enviaemailvendped BOOLEAN NOT NULL DEFAULT true
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN acaoorcamentovenda SMALLINT NOT NULL DEFAULT 1
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN tipoestoque SMALLINT NULL
");


if ($sqlCriaTabela) {

    $statement = <<<EOT

INSERT INTO {$obQuery->getSchema($nomeTabela)} (descricao, titulo, sequencia,tipocontrole, fluxoestoque, reciclar, statusexterno, color,instrucao, envialinkboleto, enviaanexopedido )
VALUES
	('Entrada de Pedido','Inclusão de novo pedido',1,3,2,false, '','0066FF' ,'Por favor, aguarde as notificações das próximas etapas de seu pedido. Enquanto isto, fique a vontade para dar mais uma olhada em nossa loja.', false, false),
	('Aguardando Pagamento','Aguardando pagamento',2,3,3,false, '1', 'FF9933', 'Agora só falta efetivar o pagamento para que possamos dar continuidade ao envio de seu produto. Por favor, aguarde as notificações das próximas etapas de seu pedido. Enquanto isto, fique a vontade para dar mais uma olhada em nossa loja.', true, false),
	('Pedido Cancelado','Pedido Cancelado',3,3,3,false, '7', 'FF0000', 'A transação foi cancelada sem ter sido finalizada. Quando o comprador opta por pagar com débito online ou boleto bancário e não finaliza o pagamento, a transação assume este status. Isso também ocorre quando o comprador escolhe pagar com um cartão de crédito e o pagamento não é aprovado pelo mediador de pagamento ou pela operadora.', false , false),
	('Pagamento Confirmado','Pagamento Confirmado',4,3,3,false, '3', '33CC00', 'Agora que o pagamento de seu pedido foi confirmado, estaremos separando seu produto. Por favor, aguarde as notificações das próximas etapas de seu pedido. Enquanto isto, fique a vontade para dar mais uma olhada em nossa loja.', false, true),
	('Separando Produto','Separando Produto',5,3,3,false, '', '33CC00', 'Já estamos separando seu produto viu, vamos embalar com todo cuidado para evitar que seu produto chegue avariado em seu endereço.Fique atento as nossas próximas interações.', false, false),
	('Enviado para Entrega','Enviado para Entrega',6,3,3,false, '', 'FF00FF', 'Use este código para acompanhar a entrega do seu produto no site dos correios pelo link: https://www2.correios.com.br/sistemas/rastreamento/\r\n\r\n***Importante*** \r\n\r\nRecuse a entrega caso a embalagem não esteja em condições adequadas ou apresente sinais de avaria. Você deve realizar a abertura do produto quando do recebimento, preservando a embalagem, para verificar se todos os itens estão em conformidade com o pedido. O transportador do produto adquirido tem a obrigação de aguardar até que você confira o produto e assine a Nota Fiscal ou o Conhecimento de Frete.\r\nCaso você constate qualquer tipo de avaria ou inadequação com seu pedido no ato do recebimento, devolva a mercadoria imediatamente, informando o motivo no verso da Nota Fiscal ou do Conhecimento de Frete. Não deixe de mencionar o motivo da recusa por escrito e não assine o recebimento.\r\nNão serão aceitos produtos por motivo de insatisfação sem a embalagem original em perfeito estado, ou ainda produtos avariados que não tenham sido verificados no ato do recebimento.\r\nPara uma entrega mais rápida informe sempre seu endereço com os dados corretos. O transporte utilizado não está autorizado a abrir ou violar quaisquer volumes. Os produtos devem chegar a sua residência fechados e devidamente lacrados por nossa loja.\r\n\r\nComunique nossa loja a respeito de qualquer divergência antes de receber o produto. Caso não seja possível o contato com nosso atendimento, recuse a entrega. O transportador terá a obrigação de nos comunicar a respeito da recusa e tomaremos as medidas necessárias para substituir o produto ou solucionar o problema apresentado. Nossa Central de Atendimento, quando destas ocorrências, sempre lhe manterá informado a respeito do andamento de seu processo. Você também pode entrar em contato conosco após recusa de recebimento informando o ocorrido, caso no ato não tenha conseguido nos comunicar.\r\n\r\nPreserve a embalagem e a Nota Fiscal, pois estas serão suas garantias contra possíveis defeitos no produto.\r\n\r\nNossas entregas são realizadas sempre em andar térreo. Não realizamos serviço de içamento ou subida de produtos por escadas caso o local não tenha elevador de serviço adequado para transportar o produto para apartamentos superiores. Este tipo de serviço pode ser acordado pelo cliente no momento da entrega, com o próprio transportador ou outro tipo de prestador adequado.\r\n\r\nCaso você não seja o recebedor, tendo indicado um terceiro para estar em seu lugar, lembre-se de repassar os procedimentos listados acima para que este tome as medidas corretas se ocorrer qualquer tipo de divergência na entrega. Não nos responsabilizamos por mercadorias recebidas de maneira inadequada ou sem conferência do produto.', false, false),
	('Entrega Concluída','Entrega Concluída',7,3,3,false, '', '666666', 'Fomos informados de que você recebeu seu produto, poderia fazer uma avaliação?', false, false),
	('Crédito Disponível','Crédito Disponível',8,1,3,false, '4', 'FFCC00', 'A transação foi paga e chegou ao final de seu prazo de liberação sem ter sido retornada e sem que haja nenhuma disputa aberta. Este status indica que o valor da transação está disponível para saque.', false, false),
	('Produto Disponível','Produto Disponível',9,3,3,false, '', '6633CC', 'Seu produto já está disponível para retira-lo em nossa loja. Estes são nossos horários para retirar de produtos: ** De Segunda a Sexta das 09:00 às 18:30 ** Sábado das 08:30 às 16:00 Se preferir pode dar uma ligadinha antes para combinar. Teremos muito prazer em lhe atender.', false, false)
EOT;

    inputDadosIniciaisPG($statement);
}

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN tipomovimentocheckinmercadoria SMALLINT NOT NULL DEFAULT 1 ");
