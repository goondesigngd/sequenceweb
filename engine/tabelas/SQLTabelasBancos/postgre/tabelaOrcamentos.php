<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'orcamentos';
$campoChave = 'codorcamento';

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 		INTEGER NOT NULL PRIMARY KEY,
			codportador 		INTEGER NULL,
			codprojeto	 		INTEGER NULL,
			desconto1			DOUBLE PRECISION NULL,
			desconto2			DOUBLE PRECISION NULL,
			desconto3			DOUBLE PRECISION NULL,
			tipodesc1			SMALLINT NULL,
			tipodesc2			SMALLINT NULL,
			tipodesc3			SMALLINT NULL,
			descricao			TEXT NULL,
			parcela				SMALLINT NULL,
			totalbrutoambprod	DOUBLE PRECISION NULL,
			totalcomdesconto	DOUBLE PRECISION NULL,
			data				DATE NULL,			
			reciclar			BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN valordescontototal 	DOUBLE PRECISION NULL,
			ADD COLUMN descontototal		DOUBLE PRECISION NULL		
			" );

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN percdesconto1 		DOUBLE PRECISION NULL, 
			ADD COLUMN percdesconto2 		DOUBLE PRECISION NULL,		
			ADD COLUMN percdesconto3 		DOUBLE PRECISION NULL			
			" );

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN codfinanceira 			INTEGER NULL, 
			ADD COLUMN codcondicaofinanceira 	INTEGER NULL,		
			ADD COLUMN coeficiente 				DOUBLE PRECISION NULL,
			ADD COLUMN valornegcomcoeficiente 	DOUBLE PRECISION NULL			
			" );

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN valorentrada DOUBLE PRECISION NULL			
			" );

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN codcolaborador INTEGER NULL			
			" );

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN percentualcondicao DOUBLE PRECISION NULL			
			" );

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN fixaparcela BOOLEAN NOT NULL DEFAULT false,
			ADD COLUMN primeirovencimento DATE NULL
			" );

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN percentrepresentneg DOUBLE PRECISION NULL,	
			ADD COLUMN tipotabela SMALLINT NULL,
			ADD COLUMN percentretencaocondicao DOUBLE PRECISION NULL,
			ADD COLUMN valorretencaonegociacao DOUBLE PRECISION NULL,
			ADD COLUMN validadeorcamento DATE NULL
			" );

// 	TRIGGERS QUE CONTROLAM AS TABELAS VINCULADAS
$sqlInsert = ( boolean ) criaTabelas ( "			
			CREATE OR REPLACE FUNCTION {$obQuery->getSchema('monitora_tabelas_'.$nomeTabela.'()')}
			  RETURNS trigger AS
			\$BODY\$
			BEGIN
				
				DELETE FROM {$obQuery->getSchema('parcelasorcamento')}  WHERE codorcamento = OLD.codorcamento;
				
				RETURN OLD;
			END;
			\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;	
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TRIGGER tr_monitora
			AFTER DELETE
			ON {$obQuery->getSchema($nomeTabela)} 
			FOR EACH ROW
			EXECUTE PROCEDURE {$obQuery->getSchema('monitora_tabelas_'.$nomeTabela.'()')};
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN selecionado BOOLEAN  NOT NULL DEFAULT FALSE
			" );

$sqlInsert = ( boolean ) criaTabelas ( "	
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD CONSTRAINT orcamento_codportador_fkey FOREIGN KEY (codportador)
			REFERENCES {$obQuery->getSchema('portadores')} (codportador) MATCH SIMPLE 
			ON UPDATE RESTRICT ON DELETE RESTRICT
	" );

$sqlInsert = ( boolean ) criaTabelas ( "	
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD CONSTRAINT orcamento_codfinanceira_fkey FOREIGN KEY (codfinanceira)
			REFERENCES {$obQuery->getSchema('financeiras')} (codfinanceira) MATCH SIMPLE 
			ON UPDATE RESTRICT ON DELETE RESTRICT
	" );

$sqlInsert = ( boolean ) criaTabelas ( "	
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD CONSTRAINT orcamento_codcolaborador_fkey FOREIGN KEY (codcolaborador)
			REFERENCES {$obQuery->getSchema('fornecedores')} (codfornecedor) MATCH SIMPLE 
			ON UPDATE RESTRICT ON DELETE RESTRICT
	" );

$sqlInsert = ( boolean ) criaTabelas ( "	
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD CONSTRAINT orcamento_codcondicaofinanceira_fkey FOREIGN KEY (codcondicaofinanceira)
			REFERENCES {$obQuery->getSchema('condicoesfinanceiras')} (codcondicaofinanceira) MATCH SIMPLE 
			ON UPDATE RESTRICT ON DELETE RESTRICT
	" );

$sqlInsert = ( boolean ) criaTabelas ( " 
		CREATE OR REPLACE FUNCTION {$obQuery->getSchema('orcamento_selecionado(arg_codorcamento integer, arg_codprojeto integer)')} 
		  RETURNS boolean AS
		\$BODY\$
		
			DECLARE 
		
			BEGIN
				UPDATE {$obQuery->getSchema('orcamentos')} SET selecionado = false WHERE codprojeto = $2;
				UPDATE {$obQuery->getSchema('orcamentos')} SET selecionado = true WHERE codorcamento = $1 AND codprojeto = $2;
				RETURN TRUE;
			END;
		\$BODY\$
		  LANGUAGE 'plpgsql' VOLATILE
		  COST 100;
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN descontoprodutos1 DOUBLE PRECISION NULL,
			ADD COLUMN descontoprodutos2 DOUBLE PRECISION NULL,
			ADD COLUMN descontoprodutos3 DOUBLE PRECISION NULL,
			ADD COLUMN percdescontoprodutos1 DOUBLE PRECISION NULL,
			ADD COLUMN percdescontoprodutos2 DOUBLE PRECISION NULL,
			ADD COLUMN percdescontoprodutos3 DOUBLE PRECISION NULL,
			ADD COLUMN tipodescprodutos1 SMALLINT NULL,
			ADD COLUMN tipodescprodutos2 SMALLINT NULL,
			ADD COLUMN tipodescprodutos3 SMALLINT NULL,
			ADD COLUMN totalbrutoambientes DOUBLE PRECISION NULL,
			ADD COLUMN totalbrutoprodutos DOUBLE PRECISION NULL,
			ADD COLUMN valornegociadoambientes DOUBLE PRECISION NULL,
			ADD COLUMN valornegociadoprodutos DOUBLE PRECISION NULL,
			ADD COLUMN valordescontototalambientes DOUBLE PRECISION NULL,
			ADD COLUMN valordescontototalprodutos DOUBLE PRECISION NULL
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN percdescontototalambientes DOUBLE PRECISION NULL,
			ADD COLUMN percdescontototalprodutos DOUBLE PRECISION NULL 
	" );

