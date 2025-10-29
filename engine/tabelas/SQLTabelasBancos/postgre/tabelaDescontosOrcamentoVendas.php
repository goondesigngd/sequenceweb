<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'descontosorcamentovendas';
$campoChave = 'coddescontoorcamentovenda';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 		INTEGER NOT NULL PRIMARY KEY,
			codorcamentovenda 	INTEGER NULL,
			codvendedor	 		INTEGER NULL,
			codgrupocolaborador	 INTEGER NULL,
			formatodesconto	  	SMALLINT NULL,
			valordesconto		DOUBLE PRECISION NULL,
			percdesconto		DOUBLE PRECISION NULL,
			valorcalculado 		DOUBLE PRECISION NULL,
			usuario			  	CHARACTER VARYING NULL,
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
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codvendedor", "codfornecedor", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "grupocolaboradores", "codgrupocolaborador", "codgrupocolaborador", "RESTRICT", "RESTRICT", $obQuery);
