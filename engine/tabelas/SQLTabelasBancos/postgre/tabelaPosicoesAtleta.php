<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'posicoesatleta';
$campoChave = 'codposicaoatleta';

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
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codposicaoatleta, descricao)
			VALUES
			(null, 'Goleiro'),
			(null, 'Zagueiro'),
			(null, 'Lateral-direito'),
			(null, 'Lateral-esquerdo'),
			(null, 'Volante'),
			(null, 'Meia'),
			(null, 'Atacante')
	");

}