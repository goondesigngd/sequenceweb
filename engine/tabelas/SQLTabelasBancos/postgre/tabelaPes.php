<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'pes'; //procedimentos de entrada ou saida
$campoChave = 'codpes';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codloja         INTEGER NULL,
			tipo			SMALLINT NULL  default 1,
			finalidade	 	CHARACTER VARYING(250) NULL,
			observacao		TEXT NULL,
			textopadrao	 	CHARACTER VARYING(250) NULL,
			codcfop         INTEGER NULL,
			calcicms		SMALLINT NULL default 1,
			percreducicms	DOUBLE PRECISION NULL,
			calcipi			SMALLINT NULL default 1,
			percreducipi	DOUBLE PRECISION NULL,
			calcissqn	    SMALLINT NULL default 1,
			atualizaestq	SMALLINT NULL default 1,
			geratitulos		SMALLINT NULL default 1,
			inativar 		BOOLEAN NOT NULL DEFAULT false,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN aliqissqn DOUBLE PRECISION NULL DEFAULT 0
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN origembaseipi SMALLINT NULL DEFAULT 1
");

//echo "cont: ".count(sqlExecute("SELECT codpes FROM {$obQuery->getSchema($nomeTabela)} LIMIT 1 "));

//exit;

// Inserir itens que ainda não existem
if (count(sqlExecute("SELECT codpes FROM {$obQuery->getSchema($nomeTabela)} LIMIT 1 ")) === 0) {

    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codpes, codloja, tipo, finalidade, observacao, textopadrao, reciclar)
			VALUES
			(null,1,1,'Vendas','Pes padrão de vendas', 'Pes padrão de vendas', false)
	");

}
