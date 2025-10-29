<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'movimentacoescreditocliente';
$campoChave = 'codmovimetacaocreditocliente';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave		INTEGER NOT NULL PRIMARY KEY,
			codcliente		INTEGER NULL,
			tipomovimento	SMALLINT NULL,
			valormovimento	DOUBLE PRECISION NULL,
			datamovimento	DATE NULL,
			horamovimento	TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			historico		TEXT NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcliente", "codcadastro", "RESTRICT", "RESTRICT", $obQuery);

// CONTROLA SALDOS DO PRODUTOS A CADA ALTERACAO NO REGISTRO DESTA TABELA;
$sqlInsert = (boolean) criaTabelas("
			CREATE OR REPLACE FUNCTION {$obQuery->getSchema('controla_credito_financeiro_cadastro()')}
			  RETURNS trigger AS
			\$BODY\$
				DECLARE

						CREDITO_FINANCEIRO_ATUAL DOUBLE PRECISION;
						CREDITO_FINANCEIRO_NOVO  DOUBLE PRECISION;

						BEGIN

							CREDITO_FINANCEIRO_ATUAL := (SELECT coalesce(creditofinanceiro, 0) FROM {$obQuery->getSchema('cadastros')} WHERE codcadastro = NEW.codcliente);

							-- Se for crédito
							IF(NEW.tipomovimento=1) THEN
								CREDITO_FINANCEIRO_NOVO := (CREDITO_FINANCEIRO_ATUAL + NEW.valormovimento);
							END IF;

							-- Se for débito
							IF(NEW.tipomovimento=2) THEN
								CREDITO_FINANCEIRO_NOVO := (CREDITO_FINANCEIRO_ATUAL - NEW.valormovimento);
							END IF;

							UPDATE {$obQuery->getSchema('cadastros')} SET creditofinanceiro = CREDITO_FINANCEIRO_NOVO WHERE codcadastro = NEW.codcliente;

							RETURN 	NEW;

						END;
			\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;
	");

$sqlInsert = (boolean) criaTabelas("
			CREATE TRIGGER tr_controla_credito_financeiro_cadastro
			AFTER UPDATE
			ON {$obQuery->getSchema($nomeTabela)}
			FOR EACH ROW
			EXECUTE PROCEDURE {$obQuery->getSchema('controla_credito_financeiro_cadastro()')} ;
		");