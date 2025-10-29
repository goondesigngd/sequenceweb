<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'motivosticketsatendimento';
$campoChave = 'codmotivoticketatendimento';

$sqlInsert = (boolean) criaTabelas("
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

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

if (count(sqlExecute("SELECT * FROM {$obQuery->getSchema($nomeTabela)} ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (descricao)
			VALUES
			('Dispositivo não responde'),
			('Troca de cadastro'),
			('Cancelamento de plano'),
			('Outros')
	");

}

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codtabelagenerica INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "tabelasgenericas", "codtabelagenerica", "codtabelagenerica", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN coddepartamentoticketatendimento INTEGER NULL
    ");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "departamentosticketatendimento", "coddepartamentoticketatendimento", "coddepartamentoticketatendimento", "RESTRICT", "RESTRICT", $obQuery);
