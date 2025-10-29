<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'agendamentos';
$campoChave = 'codagendamento';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave		INTEGER NOT NULL PRIMARY KEY,
			codloja			INTEGER NULL,
			codcadastro		INTEGER NULL,
			codfornecedor	INTEGER NULL,
			dataagendamento	DATE NULL,
			horainicio		TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			horatermino		TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			observacao		TEXT NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcadastro", "codcadastro", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codfornecedor", "codfornecedor", "RESTRICT", "RESTRICT", $obQuery);