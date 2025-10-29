<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'dadosetapasestagiosfluxosempresariais';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			codfluxoempresarial				INTEGER NULL,
			codestagiofluxoempresarial		INTEGER NULL,
			codetapaestagiofluxoempresarial	INTEGER NULL,
			codmodulo						INTEGER NULL,
			modulo	 						CHARACTER VARYING NULL,
			valor							BOOLEAN NOT NULL DEFAULT FALSE,
			datacriacao    					DATE NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fluxosempresariais", "codfluxoempresarial", "codfluxoempresarial", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "estagiosfluxosempresariais", "codestagiofluxoempresarial", "codestagiofluxoempresarial", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "etapasestagiosfluxosempresariais", "codetapaestagiofluxoempresarial", "codetapaestagiofluxoempresarial", "RESTRICT", "RESTRICT", $obQuery);
