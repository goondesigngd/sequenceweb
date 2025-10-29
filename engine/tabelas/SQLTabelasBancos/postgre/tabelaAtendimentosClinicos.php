<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'atendimentosclinicos';
$campoChave = 'codatendimentoclinico';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 					INTEGER NOT NULL PRIMARY KEY,
			codloja							INTEGER NULL,
			codprofissional					INTEGER NULL,
			codfinalidadeatendimentoclinico	INTEGER NULL,
			codpaciente						INTEGER NULL,
			dataabertura					DATE NULL,
			horaabertura					TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			informacoes	 					TEXT NULL,
			anotacoes	 					TEXT NULL,
			parecer	 						TEXT NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codprofissional", "codfornecedor", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "finalidadesatendimentoclinico", "codfinalidadeatendimentoclinico", "codfinalidadeatendimentoclinico", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codpaciente", "codcadastro", "RESTRICT", "RESTRICT", $obQuery);

//$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN dataefetivacao DATE NULL ");

//
//sqlExecute(" UPDATE {$obQuery->getSchema($nomeTabela)} SET dataefetivacao=(current_date-10) WHERE dataefetivacao IS NULL ");
