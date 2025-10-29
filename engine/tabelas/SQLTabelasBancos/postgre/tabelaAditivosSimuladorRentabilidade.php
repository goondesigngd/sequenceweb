<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'aditivossimuladorrentabilidade';
$campoChave = 'codaditivosimuladorrentabilidade';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 		INTEGER NOT NULL PRIMARY KEY,
			descricao	 		CHARACTER VARYING NULL,
			tipocalculo	  		SMALLINT NULL,
			percentual			DOUBLE PRECISION NULL,
			valorfixo			DOUBLE PRECISION NULL,
			inativar			BOOLEAN NOT NULL DEFAULT false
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
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codaditivosimuladorrentabilidade, descricao, tipocalculo, percentual)
			VALUES
			(null, 'Marketing', 1, 5),
			(null, 'Taxa de Cartão de Crédito', 1, 5),
			(null, 'Imposto', 1, 3),
			(null, 'Royalty', 1, 8)
	");

}