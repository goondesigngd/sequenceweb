<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'permissoes';
$campoChave = 'codpermissao';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codusuario  	INTEGER NULL,
			modulo			SMALLINT NULL,
			permissao		SMALLINT NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

//     insere uma primeira permissao no banco;
if ($sqlCriaTabela) {
    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)}(
            codusuario,
            modulo,
            permissao
			)
			VALUES
			(1,4, 22),
			(1,4, 136)
            ");

}

sqlExecute(" UPDATE {$obQuery->getSchema($nomeTabela)} p
			SET p.modulo=(select modulo FROM {$obQuery->getSchema('permissoessistema')} WHERE codpermissaosistema = p.permissao)
			WHERE p.modulo is null ");

sqlExecute(" DELETE FROM {$obQuery->getSchema($nomeTabela)}
			WHERE permissao not in (SELECT codpermissaosistema FROM {$obQuery->getSchema('permissoessistema')}) ");
