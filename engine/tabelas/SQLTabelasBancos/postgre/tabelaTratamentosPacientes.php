<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'tratamentospacientes';
$campoChave = 'codtratamentopaciente';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 					INTEGER NOT NULL PRIMARY KEY,
			codfinalidadeatendimentoclinico INTEGER NULL,
			codpaciente						INTEGER NULL,
			status							SMALLINT NULL,
			codatendimentoclinicoinicio  	INTEGER NULL,
			codprofissionalinicio			INTEGER NULL,
			datainicio						DATE NULL,
			horainicio						TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			codatendimentoclinicoalta  		INTEGER NULL,
			codprofissionalalta				INTEGER NULL,
			dataalta						DATE NULL,
			horaalta						TIME WITHOUT TIME ZONE NULL,
			pareceralta	 					TEXT NULL,
			quantidadeatendimentos	 		TEXT NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codfornecedor", "codprofissionalinicio", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codfornecedor", "codprofissionalalta", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcadastro", "codpaciente", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "atendimentosclinicos", "codatendimentoclinico", "codatendimentoclinicoinicio", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "atendimentosclinicos", "codatendimentoclinico", "codatendimentoclinicoalta", "RESTRICT", "RESTRICT", $obQuery);
