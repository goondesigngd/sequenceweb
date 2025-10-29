<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'produtosmovimentoepi';
$campoChave = 'codprodutomovimentoepi';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codmovimentoepi			INTEGER NULL,
			codproduto				INTEGER NULL,
			codmotivomovimentoepi	INTEGER NULL,
			quantidade				DOUBLE PRECISION NULL,
			prazoutilizacao 		INTEGER NULL,
			datalimiteutilizacao	DATE NULL,
			ca						CHARACTER VARYING NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "movimentosepi", "codmovimentoepi", "codmovimentoepi", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "produtos", "codproduto", "codproduto", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "motivosmovimentoepi", "codmotivomovimentoepi", "codmotivomovimentoepi", "RESTRICT", "RESTRICT", $obQuery);


// update produtosmovimentoepi SET datalimiteutilizacao = null WHERE prazoutilizacao is null