<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$sqlCriaTabela = null;
$nomeTabela = 'etapasordemproducao';
$campoChave = 'codetapaordemproducao';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave					INTEGER NOT NULL PRIMARY KEY,
			descricao					CHARACTER VARYING(100) NULL,
			titulo						CHARACTER VARYING(250) NULL,
			sequencia					SMALLINT NULL,
			modeloemail		  			TEXT NULL,
			instrucao 					TEXT NULL,
			enviaemailcliordem			BOOLEAN NOT NULL DEFAULT true,
			enviaemaillojordem			BOOLEAN NOT NULL DEFAULT true,
			enviaanexoordem 			BOOLEAN NOT NULL DEFAULT true,
			color 						CHARACTER VARYING NULL,
			fluxoestoque 				SMALLINT NULL, 
			diasprazo 					SMALLINT NULL, 
			inativar					BOOLEAN NOT NULL DEFAULT false
			)WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);


if ($sqlCriaTabela) {

    $statement = <<<EOT

INSERT INTO {$obQuery->getSchema($nomeTabela)} (descricao, titulo, sequencia, color )
VALUES
	('Aguardando Planejamento', 'Aguardando Planejamento', 1, 'FF9933'),
	('Em Produção', 'Em Produção', 1, '0066FF'),
	('Em Produção Terceiros', 'Em Produção Terceiros', 1, '009900'),
	('Em Expedição', 'Em Expedição', 1, '780099')
EOT;

    inputDadosIniciaisPG($statement);
}