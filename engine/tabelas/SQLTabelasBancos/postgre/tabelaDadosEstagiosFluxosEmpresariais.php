<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'dadosestagiosfluxosempresariais';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			codfluxoempresarial			INTEGER NULL,
			codestagiofluxoempresarial	INTEGER NULL,
			codmodulo					INTEGER NULL,
			modulo	 					CHARACTER VARYING NULL,
			codmoduloprev				INTEGER NULL,
			moduloprev	 				CHARACTER VARYING NULL,
			datacriacao    				DATE NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fluxosempresariais", "codfluxoempresarial", "codfluxoempresarial", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "estagiosfluxosempresariais", "codestagiofluxoempresarial", "codestagiofluxoempresarial", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN progresso INTEGER NULL
    ");
