<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'respostaperguntapesquisa';
$campoChave = 'codrespostaperguntapesquisa';

$sqlCriaTabela = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codperguntapesquisa	    	INTEGER NULL,
			codopcaorespostapesquisa 	INTEGER NULL,
			codpesquisa             INTEGER NULL,
			resposta               	TEXT NULL,
			dataresposta			DATE NULL,
			horaresposta			TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			inativar				BOOLEAN NOT NULL DEFAULT false,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);

			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );
		
		

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "perguntaspesquisa", "codperguntapesquisa", "codperguntapesquisa", "CASCADE","CASCADE",$obQuery);
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "pesquisas", "codpesquisa", "codpesquisa", "CASCADE","CASCADE",$obQuery);
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "pesquisas", "codeventospesquisa", "codeventospesquisa", "RESTRICT","RESTRICT",$obQuery);

// cria o index da tabela
//$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codproduto", $obQuery);
		
$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN participante TEXT NULL ");

			
$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codeventospesquisa INTEGER NULL ");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codavaliacaocoletiva INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "avaliacoescoletivas", "codavaliacaocoletiva", "codavaliacaocoletiva", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codavaliacaoindividual INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "avaliacoesindividuais", "codavaliacaoindividual", "codavaliacaoindividual", "CASCADE", "CASCADE", $obQuery);