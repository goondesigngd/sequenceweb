<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'portadores';
$campoChave = 'codportador';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			descricao	 	CHARACTER VARYING(100) NULL,
			inativar		BOOLEAN NOT NULL DEFAULT false,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

if ($sqlCriaTabela) {
	inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (descricao, reciclar)
			VALUES ('Cheque',false),
				   ('Dinheiro',false),
				   ('Nota Promissoria',false),
				   ('Cartao Credito',false),
				   ('Cartao Debito',false),
				   ('Boleto Bancario',false),
				   ('Permuta',false),
				   ('Financiamento',false)
		");
}
