<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'finalidadesatendimentoclinico';
$campoChave = 'codfinalidadeatendimentoclinico';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			descricao	 	CHARACTER VARYING NULL,
			inativar		BOOLEAN NOT NULL DEFAULT false
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

if (count(sqlExecute("SELECT * FROM {$obQuery->getSchema($nomeTabela)} ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codfinalidadeatendimentoclinico, descricao)
			VALUES
			(null, 'Anamnese Psicológica'),
			(null, 'Consulta Oftalmológica'),
			(null, 'Consulta Ortopédica'),
			(null, 'Consulta Otorrinolaringológica'),
			(null, 'Consulta Fisioterapêutica'),
			(null, 'Consulta Odontológica'),
			(null, 'Avaliação Final')
	");

}

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codpesquisa INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "pesquisas", "codpesquisa", "codpesquisa", "RESTRICT", "RESTRICT", $obQuery);