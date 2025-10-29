<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'contratos';
$campoChave = 'codcontrato';

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codprojeto	 			INTEGER NULL,
			codcliente	 			INTEGER NULL,
			codpessoacontrato	 	INTEGER NULL,
			codenderecocontrato  	INTEGER NULL,
			codenderecoprojeto  	INTEGER NULL,
			codloja					INTEGER NULL,
			datacontrato			DATE NULL,
			datapreventrega			DATE NULL,
			dataprevmontagem		DATE NULL,
			datacancelamento		DATE NULL,
			cancelado				BOOLEAN NULL DEFAULT false,
			obsentrega				TEXT NULL,
			obsmontagem				TEXT NULL,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

// 	TRIGGERS QUE CONTROLAM AS TABELAS VINCULADAS
$sqlInsert = ( boolean ) criaTabelas ( "			
			CREATE OR REPLACE FUNCTION {$obQuery->getSchema('monitora_tabelas_'.$nomeTabela.'()')}
			  RETURNS trigger AS
			\$BODY\$
			BEGIN
				
				DELETE FROM {$obQuery->getSchema('ambientescontratos')} WHERE codcontrato = OLD.codcontrato;
				DELETE FROM {$obQuery->getSchema('produtoscontratos')} 	WHERE codcontrato = OLD.codcontrato;
				DELETE FROM {$obQuery->getSchema('envolvidoscontratos')} WHERE codcontrato = OLD.codcontrato;
				
				RETURN OLD;
			END;
			\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;	
		" );

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TRIGGER tr_monitora
			BEFORE DELETE
			ON {$obQuery->getSchema($nomeTabela)} 
			FOR EACH ROW
			EXECUTE PROCEDURE {$obQuery->getSchema('monitora_tabelas_'.$nomeTabela.'()')}
	" );

// 	TRIGGERS QUE CONTROLAM O VALOR TOTAL DOS AMBIENTES E PRODUTOS DOS CONTRATOS.
$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN valortotalambientes DOUBLE PRECISION NULL
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN valortotalprodutos DOUBLE PRECISION NULL
	" );

// 	TRIGGERS QUE CONTROLAM AS TABELAS VINCULADAS
$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE OR REPLACE FUNCTION {$obQuery->getSchema('atualiza_valor_contratos()')}
			  RETURNS trigger AS
				\$BODY\$
			
						DECLARE 
							valortotal DOUBLE PRECISION;			
						BEGIN
							valortotal:= (SELECT SUM(valortotalcomdesconto) AS valortotalcomdesconto 
									FROM {$obQuery->getSchema('ambientescontratos ')} 
									WHERE codcontrato = NEW.codcontrato AND posicao<>3 AND incluso = true);
							
							UPDATE {$obQuery->getSchema('contratos')} SET valortotalambientes = valortotal  WHERE codcontrato = NEW.codcontrato;
			
							valortotal:= 0;
			
							valortotal:= (SELECT SUM(valortotalcomdesconto) AS valortotalcomdesconto 
									FROM {$obQuery->getSchema('produtoscontratos')} WHERE codcontrato = NEW.codcontrato AND posicao<>3 AND incluso = true);
							
							UPDATE {$obQuery->getSchema('contratos')} SET valortotalprodutos = valortotal  WHERE codcontrato = NEW.codcontrato;
							
							RETURN NEW;
						END;
				\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;
	" );

// ambientes
$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TRIGGER tr_atualizavalorcontrato
			AFTER UPDATE
			ON {$obQuery->getSchema('ambientescontratos')}
			FOR EACH ROW
			EXECUTE PROCEDURE {$obQuery->getSchema('atualiza_valor_contratos()')};
	" );

// produtos	
$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TRIGGER tr_atualizavalorcontrato
			AFTER UPDATE
			ON {$obQuery->getSchema('produtoscontratos')}
			FOR EACH ROW
			EXECUTE PROCEDURE {$obQuery->getSchema('atualiza_valor_contratos()')};
	" );

// 	TRIGGERS ALTERAR A OPISICAO DO AMBIENTE TODA A CADA UPDATE, POIS QUANDO EXISTE UM CONTRATO, 
// OS AMBIENTES EM CARTEIRA DO PROJETO VINCULADO A ESTE CONTRATO DEVE SER ALTERADOS PARA FECHADO.
$sqlInsert = ( boolean ) criaTabelas ( "			
		CREATE OR REPLACE FUNCTION {$obQuery->getSchema('troca_posicao_ambientes_produtos_projeto()')} 
		  RETURNS trigger AS
		\$BODY\$
		BEGIN
						
			UPDATE {$obQuery->getSchema('ambientesprojetos')} SET posicao = 2 WHERE codprojeto = NEW.codprojeto;
			UPDATE {$obQuery->getSchema('produtosprojetos')} SET posicao = 2 WHERE codprojeto = NEW.codprojeto;				
			RETURN NEW;
			
		END;
		\$BODY\$
		  LANGUAGE 'plpgsql' VOLATILE
		  COST 100;	
		" );

$sqlInsert = ( boolean ) criaTabelas ( "
		CREATE TRIGGER tr_ambientes_produtos_projeto
		BEFORE UPDATE
		ON {$obQuery->getSchema($nomeTabela)}
		FOR EACH ROW
		EXECUTE PROCEDURE {$obQuery->getSchema('troca_posicao_ambientes_produtos_projeto()')};
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
		DROP TRIGGER tr_monitora ON {$obQuery->getSchema($nomeTabela)};
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
		CREATE TRIGGER tr_monitora
		AFTER DELETE
		ON {$obQuery->getSchema($nomeTabela)}
		FOR EACH ROW
		EXECUTE PROCEDURE {$obQuery->getSchema('monitora_tabelas_'.$nomeTabela.'()')};
	" );

// 	TRIGGERS QUE CONTROLAM O VALOR TOTAL DOS AMBIENTES E PRODUTOS DOS CONTRATOS.
$sqlInsert = ( boolean ) criaTabelas ( "
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN aprovado BOOLEAN NOT NULL DEFAULT FALSE
	" );

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD CONSTRAINT contratos_codprojeto_fkey FOREIGN KEY (codprojeto)
		REFERENCES {$obQuery->getSchema('projetos')} (codprojeto) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	" );

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD CONSTRAINT contratos_codenderecoprojeto_fkey FOREIGN KEY (codenderecoprojeto)
		REFERENCES {$obQuery->getSchema('enderecos')} (codendereco) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	" );