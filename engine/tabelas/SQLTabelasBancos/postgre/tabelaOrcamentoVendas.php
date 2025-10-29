<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'orcamentovendas';
$campoChave = 'codorcamentovenda';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codloja			INTEGER NULL,
			codfornecedor	INTEGER NULL,
			codcliente		INTEGER NULL,
			codendereco		INTEGER NULL,
			datacriacao		DATE NULL,
			horacriacao		TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			observacoes 	TEXT NULL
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

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codfornecedor", "codfornecedor", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codfinanceira            INTEGER NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codcondicaofinanceira    INTEGER NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codportador              INTEGER NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN parcela            		SMALLINT NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN valorentrada       		DOUBLE PRECISION NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN fixaparcela        		BOOLEAN NULL DEFAULT false ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN primeirovencimento 		DATE NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN avista      				BOOLEAN NULL DEFAULT false ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codtransportadora	 	INTEGER NULL ");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN  valortotal         		DOUBLE PRECISION NULL ");
//$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN  valordespesa             DOUBLE PRECISION NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN  valorseguro 			DOUBLE PRECISION NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN  valorfrete 				DOUBLE PRECISION NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN  valordesconto 			DOUBLE PRECISION NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN  valorfinal 				DOUBLE PRECISION NULL");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN referencia CHARACTER VARYING NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN ordemcompra CHARACTER VARYING NULL");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN situacao SMALLINT NOT NULL DEFAULT 1 ");

// UTILIZADO EM BASES DE DADOS JÁ EXISTENTES (PARA ATRIBUIR A SITUAÇÃO CONFORME A EXISTÊNCIA DE PEDIDOS DE VENDA PARA O ORÇAMENTO)
// UPDATE sch_goon.orcamentovendas SET situacao = 2 WHERE codorcamentovenda IN (
//     SELECT ov.codorcamentovenda FROM sch_goon.orcamentovendas ov WHERE (
//         SELECT count(pv.codpedidovenda) FROM sch_goon.pedidovendas pv WHERE pv.codorcamentovenda = ov.codorcamentovenda
//     ) > 0
// AND situacao IS NULL
// )

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codestagioorcamentovenda	INTEGER NULL ");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "estagiosorcamentovendas", "codestagioorcamentovenda", "codestagioorcamentovenda", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN tagsorcamentovendas CHARACTER VARYING NULL");