<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'ambientesprojetos';
$campoChave = 'codambienteprojeto';

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codambiente 			INTEGER NULL,
			codprojeto 				INTEGER NULL,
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
		" );

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);


$sqlInsert = ( boolean ) criaTabelas ( "

		CREATE OR REPLACE FUNCTION {$obQuery->getSchema('add_ambiente_perdido()')}
			  RETURNS trigger AS
			\$BODY\$
			DECLARE 
				quantidade INTEGER;
			BEGIN

				IF((SELECT COUNT(*) FROM {$obQuery->getSchema('ambientesperdidosprojetos')} WHERE codambienteprojeto=NEW.codambienteprojeto)=0 AND NEW.posicao=3) THEN
					INSERT INTO {$obQuery->getSchema('ambientesperdidosprojetos')} (
							codambienteprojeto, 
							codprojeto, 
							codmotivo, 
							datamotivo
							)VALUES (
							NEW.codambienteprojeto,
							NEW.codprojeto,
							NULL,
							CURRENT_DATE);
					ELSE
					
					DELETE FROM {$obQuery->getSchema('ambientesperdidosprojetos')} WHERE codambienteprojeto=NEW.codambienteprojeto;
				END IF;
						
			RETURN NEW;
			END;
			\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;	
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TRIGGER {$obQuery->getSchema('tr_ambientesperdidosprojetos')}
			BEFORE UPDATE
			ON {$obQuery->getSchema('ambientesprojetos')}
			FOR EACH ROW
			EXECUTE PROCEDURE {$obQuery->getSchema('add_ambiente_perdido()')};
	" );

// REMOVE OS ITENS DOS AMBIENTES DO PROJETO	
$sqlInsert = ( boolean ) criaTabelas ( "

		CREATE OR REPLACE FUNCTION {$obQuery->getSchema('remove_itens_ambiente()')}
			  RETURNS trigger AS
			\$BODY\$
			DECLARE 
				valortotal DOUBLE PRECISION;
				
			BEGIN
			
			IF(OLD.posicao<>3)THEN
				valortotal := ((SELECT  valortotalambientes FROM {$obQuery->getSchema('projetos')} WHERE codprojeto = OLD.codprojeto)-OLD.valortotalcomdesconto);
				UPDATE {$obQuery->getSchema('projetos')} SET valortotalambientes = valortotal WHERE codprojeto = OLD.codprojeto;
			END IF;
			
				DELETE FROM {$obQuery->getSchema('itensambientesprojetos')} WHERE codambienteprojeto = OLD.codambienteprojeto;
			RETURN OLD;
			END;
			\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;	
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TRIGGER {$obQuery->getSchema('tr_remove_itens_ambiente')}
			AFTER DELETE
			ON {$obQuery->getSchema($nomeTabela)}
			FOR EACH ROW
			EXECUTE PROCEDURE {$obQuery->getSchema('remove_itens_ambiente()')};
	" );

// MONITORA AMBIENTES DUCPLICADOS DO PROJETO	
$sqlInsert = ( boolean ) criaTabelas ( "
		CREATE OR REPLACE FUNCTION {$obQuery->getSchema('ambientes_duplicados_projeto()')}
			  RETURNS trigger AS
			\$BODY\$
			DECLARE 
			
			BEGIN		

				IF(NEW.posicao=1) THEN
					UPDATE {$obQuery->getSchema('ambientesprojetos')}  
					SET posicao = 4 
					WHERE codprojeto = NEW.codprojeto 
					AND posicao = 1
					AND codambiente = NEW.codambiente 
					AND codambienteprojeto <> NEW.codambienteprojeto;
				END IF;
					
			RETURN OLD;
				
			END;
			\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;	
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TRIGGER {$obQuery->getSchema('tr_ambientes_duplicados_projeto')}
			AFTER UPDATE
			ON {$obQuery->getSchema($nomeTabela)}
			FOR EACH ROW
			EXECUTE PROCEDURE {$obQuery->getSchema('ambientes_duplicados_projeto()')};
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN porta		CHARACTER VARYING  NULL,
			ADD COLUMN modeloporta 	CHARACTER VARYING  NULL,
			ADD COLUMN caixa 		CHARACTER VARYING  NULL,
			ADD COLUMN modelocaixa 	CHARACTER VARYING  NULL,
			ADD COLUMN puxador 		CHARACTER VARYING  NULL,
			ADD COLUMN tampo 		CHARACTER VARYING  NULL,
			ADD COLUMN aramado 		CHARACTER VARYING  NULL							
	" );

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD CONSTRAINT ambientesprojetos_codambiente_fkey FOREIGN KEY (codambiente)
		REFERENCES {$obQuery->getSchema('ambientes')} (codambiente) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	" );

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD CONSTRAINT ambientesprojetos_codfornecedor_fkey FOREIGN KEY (codfornecedor)
		REFERENCES {$obQuery->getSchema('fornecedores')} (codfornecedor) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	" );
