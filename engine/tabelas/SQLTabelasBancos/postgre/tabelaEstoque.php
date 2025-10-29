<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'estoques';
$campoChave = 'codestoque';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codloja			INTEGER NULL,
			codproduto		INTEGER NULL,
			codfornecedor	INTEGER NULL,
			coddeposito		INTEGER NULL,
			origem			SMALLINT NULL,
			tipomovimento	SMALLINT NULL,
			datamovimento	DATE NULL,
			quantidade		DOUBLE PRECISION NULL,
			observacao	 	TEXT NULL,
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
			ADD COLUMN tipoestoque SMALLINT NOT NULL DEFAULT 1
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN horamovimento TIME WITHOUT TIME ZONE NULL DEFAULT '00:00:00'
");

$sqlInsert = (boolean) criaTabelas("DROP VIEW {$obQuery->getSchema('v_movimentos_estoque')};");

//     CRIA VEW DE MOVIMENTOS DE ESTOQUE
$sqlInsert = (boolean) criaTabelas("
			CREATE OR REPLACE VIEW {$obQuery->getSchema('v_movimentos_estoque')} AS
			
			SELECT
			p.sku,
			p.descricao AS produto,
			p.saldoestoquevirtual,
			p.saldoestoque,
			(SELECT f.razao FROM {$obQuery->getSchema('fornecedores')} f WHERE f.codfornecedor = e.codfornecedor) AS fornecedor,
			(SELECT d.descricao FROM {$obQuery->getSchema('depositos')} d WHERE d.coddeposito = e.coddeposito) AS deposito,
			e.codestoque,
			e.codloja,
			e.codproduto,
			e.codfornecedor,
			e.coddeposito,
			e.origem,
			e.tipomovimento,
			e.tipoestoque,
			e.datamovimento,
			e.horamovimento,
			e.observacao,
			(
			CASE WHEN e.tipomovimento = 2 THEN
				e.quantidade *(-1)
			ELSE
				e.quantidade
			END
			) AS quantidade

			FROM {$obQuery->getSchema('estoques')} e
			LEFT JOIN {$obQuery->getSchema('produtos')} p ON p.codproduto = e.codproduto
			WHERE e.reciclar = false
			ORDER BY e.datamovimento ASC
");

// CONTROLA SALDOS DO PRODUTOS A CADA ALTERACAO NO REGISTRO DESTA TABELA;
$sqlInsert = (boolean) criaTabelas("
			CREATE OR REPLACE FUNCTION {$obQuery->getSchema('controla_saldo_estoque()')}
			  RETURNS trigger AS
			\$BODY\$
				DECLARE

						SALDO_ATUAL_PRODUTO DOUBLE PRECISION;
						NOVO_SALDO_PRODUTO  DOUBLE PRECISION;

						BEGIN

							-- Se estoque fisico
							IF(NEW.tipoestoque=1) THEN
								SALDO_ATUAL_PRODUTO := (SELECT coalesce(saldoestoque,0) FROM {$obQuery->getSchema('produtos')} WHERE codproduto = NEW.codproduto);
							END IF;

							-- Se estoque virtual
							IF(NEW.tipoestoque=2) THEN
								SALDO_ATUAL_PRODUTO := (SELECT coalesce(saldoestoquevirtual,0) FROM {$obQuery->getSchema('produtos')} WHERE codproduto = NEW.codproduto);
							END IF;

							-- Se for entrada
							IF(NEW.tipomovimento=1) THEN
								NOVO_SALDO_PRODUTO := (SALDO_ATUAL_PRODUTO + NEW.quantidade);
							END IF;

							-- Se for saida
							IF(NEW.tipomovimento=2) THEN
								NOVO_SALDO_PRODUTO := (SALDO_ATUAL_PRODUTO - NEW.quantidade);
							END IF;

							-- Se for balanco
							IF(NEW.tipomovimento=3) THEN
								NOVO_SALDO_PRODUTO := NEW.quantidade;
							END IF;

							-- Se estoque fisico
							IF(NEW.tipoestoque=1) THEN
								UPDATE {$obQuery->getSchema('produtos')} SET saldoestoque = NOVO_SALDO_PRODUTO WHERE codproduto = NEW.codproduto;
							END IF;

							-- Se estoque virtual
							IF(NEW.tipoestoque=2) THEN
								UPDATE {$obQuery->getSchema('produtos')} SET saldoestoquevirtual = NOVO_SALDO_PRODUTO WHERE codproduto = NEW.codproduto;
							END IF;

							RETURN 	NEW;

						END;
			\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;
	");

$sqlInsert = (boolean) criaTabelas("
			CREATE TRIGGER tr_controla_saldo_estoque
			AFTER UPDATE
			ON {$obQuery->getSchema($nomeTabela)}
			FOR EACH ROW
			EXECUTE PROCEDURE {$obQuery->getSchema('controla_saldo_estoque()')} ;
		");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT estoques_codproduto_fkey FOREIGN KEY (codproduto)
		REFERENCES {$obQuery->getSchema('produtos')} (codproduto) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT estoques_coddeposito_fkey FOREIGN KEY (coddeposito)
		REFERENCES {$obQuery->getSchema('depositos')} (coddeposito) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");
