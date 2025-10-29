<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'estoquesepi';
$campoChave = 'codestoqueepi';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codloja			INTEGER NULL,
			codcliente		INTEGER NULL,
			codfuncionario	INTEGER NULL,
			codproduto		INTEGER NULL,
			datamovimento	DATE NULL,
			tipomovimento	SMALLINT NULL,
			quantidade		DOUBLE PRECISION NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcliente", "codcadastro", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "funcionarios", "codfuncionario", "codfuncionario", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "produtos", "codproduto", "codproduto", "RESTRICT", "RESTRICT", $obQuery);

// CONTROLA SALDOS DO PRODUTOS A CADA ALTERACAO NO REGISTRO DESTA TABELA;
$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE OR REPLACE FUNCTION {$obQuery->getSchema('controla_saldo_estoque_epi()')}
			  RETURNS trigger AS
			\$BODY\$
				DECLARE
				
						SALDO_ATUAL_PRODUTO DOUBLE PRECISION;
						NOVO_SALDO_PRODUTO  DOUBLE PRECISION;
						
						BEGIN
							
							SALDO_ATUAL_PRODUTO := (SELECT coalesce(saldoatual,0) FROM {$obQuery->getSchema('produtoscliente')} WHERE codproduto = NEW.codproduto AND codcliente = NEW.codcliente);

							-- Se for entrada
							IF(NEW.tipomovimento=1) THEN
								NOVO_SALDO_PRODUTO := (SALDO_ATUAL_PRODUTO + NEW.quantidade);				
							END IF;

							-- Se for saida
							IF(NEW.tipomovimento=2) THEN
								NOVO_SALDO_PRODUTO := (SALDO_ATUAL_PRODUTO - NEW.quantidade);
							END IF;

							UPDATE {$obQuery->getSchema('produtoscliente')} SET saldoatual = NOVO_SALDO_PRODUTO WHERE codproduto = NEW.codproduto AND codcliente = NEW.codcliente;
							
							RETURN 	NEW;
						
						END;
			\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;	
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TRIGGER tr_controla_saldo_estoque_epi 
			AFTER UPDATE
			ON {$obQuery->getSchema($nomeTabela)} 
			FOR EACH ROW
			EXECUTE PROCEDURE {$obQuery->getSchema('controla_saldo_estoque_epi()')} ;
		" );
