<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'comissoesorcamentovendas';
$campoChave = 'codcomissaoorcamentovenda';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 		INTEGER NOT NULL PRIMARY KEY,
			codorcamentovenda 	INTEGER NULL,
			codcomissionado	 	INTEGER NULL,
			codgrupocolaborador	INTEGER NULL,
			formacalculo	  	SMALLINT NULL,
			valor				DOUBLE PRECISION NULL,
			percentual			DOUBLE PRECISION NULL,
			datacriacao		  	DATE NULL,
			horacriacao		 	TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00'
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "orcamentovendas", "codorcamentovenda", "codorcamentovenda", "CASCADE", "CASCADE", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codcomissionado", "codfornecedor", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "grupocolaboradores", "codgrupocolaborador", "codgrupocolaborador", "RESTRICT", "RESTRICT", $obQuery);
