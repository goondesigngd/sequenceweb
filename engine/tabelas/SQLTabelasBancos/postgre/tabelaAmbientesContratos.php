<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'ambientescontratos';
$campoChave = 'codambientecontrato';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codambiente 			INTEGER NULL,
			codcontrato 			INTEGER NULL,
			codfornecedor 			INTEGER NULL,
			quantidade 				DOUBLE PRECISION NULL,
			valorunitario			DOUBLE PRECISION NULL,
			valortotal 				DOUBLE PRECISION NULL,
			percdesconto 			DOUBLE PRECISION NULL,
			valordesconto 			DOUBLE PRECISION NULL,
			valortotalcomdesconto 	DOUBLE PRECISION NULL,
			posicao					SMALLINT NULL,
			incluso					BOOLEAN NOT NULL DEFAULT TRUE,
			descricaoauxiliar 		CHARACTER VARYING(100) NULL,
			descricaocomplementar 	TEXT NULL,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN porta		CHARACTER VARYING  NULL,
			ADD COLUMN modeloporta 	CHARACTER VARYING  NULL,
			ADD COLUMN caixa 		CHARACTER VARYING  NULL,
			ADD COLUMN modelocaixa 	CHARACTER VARYING  NULL,
			ADD COLUMN puxador 		CHARACTER VARYING  NULL,
			ADD COLUMN tampo 		CHARACTER VARYING  NULL,
			ADD COLUMN aramado 		CHARACTER VARYING  NULL							
	");
