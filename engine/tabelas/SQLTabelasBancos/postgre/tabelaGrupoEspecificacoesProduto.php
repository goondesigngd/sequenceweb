<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'grupoespecificacoesproduto';
$campoChave = 'codgrupoespecificacaoproduto';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			descricao	 			CHARACTER VARYING NULL,
			inativar				BOOLEAN NOT NULL DEFAULT false,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);

			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

/**
 * Define se as opções serão apresentadas como cores
 */
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  iscolor BOOLEAN NOT NULL DEFAULT false
");

/**
 * Define se as opções serão apresentadas em um select
 */
$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN  isselect BOOLEAN NOT NULL DEFAULT false
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN relacao CHARACTER VARYING NULL
");

if ($sqlCriaTabela) {
    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} ({$campoChave}, descricao, iscolor,reciclar)
			VALUES
				(1,'Cores',true, false),
				(2,'Tamanhos',false, false)
               ");

}
