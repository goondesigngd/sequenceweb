<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'contasreceber';
$campoChave = 'codcontareceber';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)} (
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codcontrato 	INTEGER NULL,
			codloja 		INTEGER NULL,
			codcliente 		INTEGER NULL,
			codplanoconta 	INTEGER NULL,
			documento 		CHARACTER VARYING(10) NULL,
			parcela 		SMALLINT NULL,
			emissao			DATE NULL,
			vencimento		DATE NULL,
			pagamento		DATE NULL,
			valorconta		DOUBLE PRECISION NULL,
			valorpago		DOUBLE PRECISION NULL,
			valorsaldo		DOUBLE PRECISION NULL,
			posicao			SMALLINT NULL,
			origem			SMALLINT NULL,
			observacoes	 	TEXT NULL,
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
		ADD CONSTRAINT contasreceber_codcliente_fkey FOREIGN KEY (codcliente)
		REFERENCES {$obQuery->getSchema('cadastros')} (codcadastro) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT contasreceber_codplanoconta_fkey FOREIGN KEY (codplanoconta)
		REFERENCES {$obQuery->getSchema('planocontas')} (codplanoconta) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT contasreceber_codloja_fkey FOREIGN KEY (codloja)
		REFERENCES {$obQuery->getSchema('lojas')} (codloja) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN codbordero INTEGER NULL
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT contasreceber_codbordero_fkey FOREIGN KEY (codbordero)
		REFERENCES {$obQuery->getSchema('borderos')} (codbordero) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN codigobarras CHARACTER VARYING(200) NULL,
		ADD COLUMN tabela CHARACTER VARYING(50) NULL,
		ADD COLUMN coddadobancario INTEGER NULL,
		ADD COLUMN codigobanco INTEGER NULL,
		ADD COLUMN nossonumero CHARACTER VARYING(100) NULL
	");

$sqlInsert = (boolean) criaTabelas("
		CREATE INDEX ix_" . $nomeTabela . "_codloja
		ON {$obQuery->getSchema($nomeTabela)} (codloja);
	");

$sqlInsert = (boolean) criaTabelas("
		CREATE INDEX ix_" . $nomeTabela . "_codcontrato
		ON {$obQuery->getSchema($nomeTabela)} (codcontrato);
	");

$sqlInsert = (boolean) criaTabelas("
		CREATE INDEX ix_" . $nomeTabela . "_codcliente
		ON {$obQuery->getSchema($nomeTabela)} (codcliente);
	");

$sqlInsert = (boolean) criaTabelas("
		CREATE INDEX ix_" . $nomeTabela . "_codplanoconta
		ON {$obQuery->getSchema($nomeTabela)} (codplanoconta);
	");

$sqlInsert = (boolean) criaTabelas("
		CREATE INDEX ix_" . $nomeTabela . "_documento
		ON {$obQuery->getSchema($nomeTabela)} (documento);
	");

$sqlInsert = (boolean) criaTabelas("
		CREATE INDEX ix_" . $nomeTabela . "_emissao
		ON {$obQuery->getSchema($nomeTabela)} (emissao);
	");

$sqlInsert = (boolean) criaTabelas("
		CREATE INDEX ix_" . $nomeTabela . "_vencimento
		ON {$obQuery->getSchema($nomeTabela)} (vencimento);
	");

$sqlInsert = (boolean) criaTabelas("
		CREATE INDEX ix_" . $nomeTabela . "_pagamento
		ON {$obQuery->getSchema($nomeTabela)} (pagamento);
	");

$sqlInsert = (boolean) criaTabelas("
		CREATE INDEX ix_" . $nomeTabela . "_nossonumero
		ON {$obQuery->getSchema($nomeTabela)} (nossonumero);
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN codigodigitavel CHARACTER VARYING(250) NULL
		");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN codfaturamento INTEGER NULL

	");

// conrrecao de valor do campo posicao
$sqlInsert = (boolean) criaTabelas("
		UPDATE {$obQuery->getSchema($nomeTabela)}
		SET posicao = 1
		WHERE posicao IS NULL
		AND reciclar = false
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ALTER COLUMN posicao SET NOT NULL
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ALTER COLUMN posicao SET DEFAULT 1
	");

$sqlInsert = (boolean) criaTabelas("
        ALTER TABLE {$obQuery->getSchema($nomeTabela)}
        ADD COLUMN hash  CHARACTER VARYING NULL
");

// campos distinados a API de recebimentos (pagseguro, mercado pago, etc..)
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN transactioncode CHARACTER VARYING NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN linkboleto TEXT NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN metodopagamento CHARACTER VARYING NULL");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codportador INTEGER NULL");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "bancos", "codportador", "codbanco", "RESTRICT", "RESTRICT", $obQuery);
