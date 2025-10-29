<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'contaspagar';
$campoChave = 'codcontapagar';

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codloja 		INTEGER NULL,
			codfornecedor 	INTEGER NULL,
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
		" );
		
$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);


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


$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}  
		ADD CONSTRAINT contaspagar_codfornecedor_fkey FOREIGN KEY (codfornecedor)
		REFERENCES {$obQuery->getSchema('fornecedores ')} (codfornecedor) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	" );

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}  
		ADD CONSTRAINT contaspagar_codplanoconta_fkey FOREIGN KEY (codplanoconta)
		REFERENCES {$obQuery->getSchema('planocontas')} (codplanoconta) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	" );

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}  
		ADD CONSTRAINT contaspagar_codloja_fkey FOREIGN KEY (codloja)
		REFERENCES {$obQuery->getSchema('lojas')} (codloja) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
		CREATE INDEX ix_" . $nomeTabela . "_codloja
		ON {$obQuery->getSchema($nomeTabela)}  (codloja);
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
		CREATE INDEX ix_" . $nomeTabela . "_codfornecedor
		ON {$obQuery->getSchema($nomeTabela)} (codfornecedor);  
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
		CREATE INDEX ix_" . $nomeTabela . "_codplanoconta
		ON {$obQuery->getSchema($nomeTabela)} (codplanoconta);  
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
		CREATE INDEX ix_" . $nomeTabela . "_documento
		ON {$obQuery->getSchema($nomeTabela)} (documento);  
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
		CREATE INDEX ix_" . $nomeTabela . "_emissao
		ON {$obQuery->getSchema($nomeTabela)} (emissao);
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
		CREATE INDEX ix_" . $nomeTabela . "_vencimento
		ON {$obQuery->getSchema($nomeTabela)} (vencimento);
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
		CREATE INDEX ix_" . $nomeTabela . "_pagamento
		ON {$obQuery->getSchema($nomeTabela)} (pagamento);  
	" );