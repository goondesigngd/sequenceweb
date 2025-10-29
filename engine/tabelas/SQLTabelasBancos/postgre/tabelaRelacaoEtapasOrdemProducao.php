<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$sqlCriaTabela = null;
$nomeTabela = 'relacaoetapasordemproducao';
$campoChave = 'codrelacaoetapaordemproducao';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
				$campoChave 	  		INTEGER NOT NULL PRIMARY KEY,
				codetapaordemproducao   INTEGER NULL,
				codordemproducao   		INTEGER NULL,
				mensagem 				TEXT NULL,
				enviaemailcliordem		BOOLEAN NOT NULL DEFAULT true,
				enviaemaillojordem		BOOLEAN NOT NULL DEFAULT true,
				enviaanexoordem 		BOOLEAN NOT NULL DEFAULT true,
				datainclusao 			DATE NULL,
				horainclusao 			TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
				fluxoestoque 			SMALLINT NULL,
				diasprazo 				SMALLINT NULL,
				dataprazo	 			DATE NULL
			)WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "etapasordemproducao", "codetapapedido", "codetapapedido", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "ordensproducao", "codordemproducao", "codordemproducao", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN datalimite DATE NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN horalimite TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00'
	");
