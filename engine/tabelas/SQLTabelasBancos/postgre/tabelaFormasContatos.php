<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'formascontatos';
$campoChave = 'codformacontato';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codcadastro		INTEGER NULL,
			tipocontato		SMALLINT NULL,
			telefone		CHARACTER VARYING(200) NULL,
			celular			CHARACTER VARYING(200) NULL,
			fax				CHARACTER VARYING(200) NULL,
			email			CHARACTER VARYING(200) NULL,
			site			CHARACTER VARYING(250) NULL,
			cxpostal		CHARACTER VARYING(50) NULL,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

// Remove registro orfãos
sqlExecute("DELETE FROM {$obQuery->getSchema($nomeTabela)} WHERE codcadastro NOT IN (SELECT codcadastro FROM {$obQuery->getSchema('cadastros')})");

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcadastro", "codcadastro", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  emailnfe CHARACTER VARYING(50) NULL
");

// REMOVE VIEW PARA ALTERAR CAMPO
$sqlInsert = (boolean) criaTabelas("
		DROP VIEW {$obQuery->getSchema('V_CADASTROS')}
");
// coluna precisa de campos maiores
$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ALTER COLUMN emailnfe TYPE CHARACTER VARYING(200)
");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN nome CHARACTER VARYING NULL  ");
