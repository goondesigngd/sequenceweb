<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'tokensenhas';
$campoChave = 'codtokensenha';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codcadastro       		INTEGER NOT NULL,
			token	      			CHARACTER VARYING NULL,
			datacriacao    		    DATE NULL,
			horacriacao 			TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcadastro", "codcadastro", "CASCADE", "CASCADE", $obQuery);


// para as atuenticacoes de email de SMTP
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN inativar BOOLEAN NOT NULL DEFAULT false
");