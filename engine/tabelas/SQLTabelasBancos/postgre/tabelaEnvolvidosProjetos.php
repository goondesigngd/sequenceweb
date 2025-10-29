<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'envolvidosprojetos';
$campoChave = 'codenvolvidoprojeto';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codprojeto 		INTEGER NULL,
			codcolaborador 	INTEGER NULL,
			tipocomissao	SMALLINT NULL,
			valorcomissao	DOUBLE PRECISION NULL,
			perccomissao	DOUBLE PRECISION NULL,
			responsavel		BOOLEAN NULL DEFAULT false,
			descricao	 	TEXT NULL,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

// controla os responsavel pelo projeto
$sqlInsert = ( boolean ) criaTabelas("			
			CREATE OR REPLACE FUNCTION {$obQuery->getSchema('monitora_responsavel_projeto()')}
			  RETURNS trigger AS
			\$BODY\$
			DECLARE 

			BEGIN
					IF(NEW.responsavel = TRUE) THEN
						
						UPDATE {$obQuery->getSchema('envolvidosprojetos')} 
						SET responsavel = false 
						WHERE codprojeto = NEW.codprojeto 
						AND codenvolvidoprojeto != NEW.codenvolvidoprojeto;
						
					END IF;
				RETURN OLD;
			END;
			\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;	
		");

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TRIGGER tr_monitora_responsavel_projeto
			AFTER UPDATE
			ON {$obQuery->getSchema($nomeTabela)} 
			FOR EACH ROW
			EXECUTE PROCEDURE {$obQuery->getSchema('monitora_responsavel_projeto()')};
	");
