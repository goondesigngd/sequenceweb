<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'atividades';
$campoChave = 'codatividade';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 		INTEGER NOT NULL PRIMARY KEY,
			assunto	 			CHARACTER VARYING NULL,
			codtipoatividade	INTEGER NULL,
			modulo	 			CHARACTER VARYING NULL,
			codmodulo			INTEGER NULL,
			observacoes			TEXT NULL,
			email				CHARACTER VARYING NULL,
			telefone			CHARACTER VARYING NULL,
			dataagenda			DATE NULL,
			horaagenda			TIME WITHOUT TIME ZONE NULL,
			local	 			CHARACTER VARYING NULL,
			datacriacao    		DATE NULL,
			horacriacao			TIME WITHOUT TIME ZONE NULL,
			dataconclusao		DATE NULL,
			horaconclusao		TIME WITHOUT TIME ZONE NULL,
			status				SMALLINT NULL DEFAULT 1,
			prioridade			SMALLINT NULL,
			codusuario			INTEGER NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "tiposatividades", "codtipoatividade", "codtipoatividade", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "usuarios", "codusuario", "codusuario", "RESTRICT", "RESTRICT", $obQuery);
