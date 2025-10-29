<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'parcelasorcamento';
$campoChave = 'codparcelaorcamento';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 		INTEGER NOT NULL PRIMARY KEY,
			codportador			INTEGER NULL,
			codorcamento		INTEGER NULL,
			numeroparcela		SMALLINT NULL,
			vencimento			DATE NULL,			
			descricao			TEXT NULL,
			valorparcela		DOUBLE PRECISION NULL,
			reciclar			BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) criaTabelas("
        DROP FUNCTION {$obQuery->getSchema('ajustaparcelas(codorc integer,vparc double precision,numparc integer)')};
    ");

$sqlInsert = ( boolean ) criaTabelas("
		DROP FUNCTION {$obQuery->getSchema('ajustaparcelas(codorc integer,vparc double precision,numparc integer,codfat integer)')};
	");

$sqlInsert = ( boolean ) criaTabelas("
        DROP FUNCTION {$obQuery->getSchema('ajustaparcelas(codorc integer,vparc double precision,numparc integer,codfat integer,codpedven integer)')};
    ");

$sqlInsert = ( boolean ) criaTabelas(" 
			CREATE OR REPLACE FUNCTION {$obQuery->getSchema("ajustaparcelas(codorc integer, vparc double precision, numparc integer, codfat integer, codpedven integer)")} RETURNS 
			DOUBLE PRECISION AS
			\$BODY\$
			
				DECLARE 
					SOMA_PARC_MENOR DOUBLE PRECISION;
					CONTAROWS INTEGER;			
					RESULTADO DOUBLE PRECISION;
					V_VALOR_TOTAL_ORCAMENTO DOUBLE PRECISION;
					V_ULTIMA_PARC INTEGER;
					
					V_COD_ORCAMENTO ALIAS FOR $1;
					V_VALOR_PARCELA ALIAS FOR $2;
					V_NUMERO_PARCELA ALIAS FOR $3;
					V_COD_FATURAMENTO ALIAS FOR $4;
                    V_COD_PEDIVENDA ALIAS FOR $5;
					
				BEGIN
	
					IF (V_COD_ORCAMENTO !=0) THEN -- se houver valor execute
						CONTAROWS := 1;
					
						SELECT MAX(numeroparcela) INTO V_ULTIMA_PARC FROM {$obQuery->getSchema($nomeTabela)} WHERE codorcamento = V_COD_ORCAMENTO;			
					
						SELECT SUM(valorparcela) INTO V_VALOR_TOTAL_ORCAMENTO FROM {$obQuery->getSchema($nomeTabela)} WHERE codorcamento = V_COD_ORCAMENTO;
					
						IF V_ULTIMA_PARC = V_NUMERO_PARCELA THEN
							
						ELSE
							UPDATE {$obQuery->getSchema($nomeTabela)} SET valorparcela = V_VALOR_PARCELA WHERE codorcamento = V_COD_ORCAMENTO AND numeroparcela = V_NUMERO_PARCELA ;
						END IF;
					
						SELECT SUM(valorparcela) INTO SOMA_PARC_MENOR FROM {$obQuery->getSchema($nomeTabela)} WHERE codorcamento = V_COD_ORCAMENTO AND numeroparcela <= V_NUMERO_PARCELA ;
					
						SELECT COUNT(PARCELASORCAMENTO) INTO CONTAROWS FROM {$obQuery->getSchema($nomeTabela)} WHERE codorcamento = V_COD_ORCAMENTO AND numeroparcela > V_NUMERO_PARCELA ;
					
						IF V_ULTIMA_PARC = V_NUMERO_PARCELA THEN
							CONTAROWS := 1;
						END IF;
						
						RESULTADO := ((V_VALOR_TOTAL_ORCAMENTO - SOMA_PARC_MENOR ) / CONTAROWS);
					
						UPDATE {$obQuery->getSchema($nomeTabela)} SET valorparcela = RESULTADO WHERE codorcamento = V_COD_ORCAMENTO AND numeroparcela > V_NUMERO_PARCELA ;
					
						RETURN RESULTADO;
	
					ELSEIF (V_COD_FATURAMENTO != 0 ) THEN
	
						CONTAROWS := 1;
					
						SELECT MAX(numeroparcela) INTO V_ULTIMA_PARC FROM {$obQuery->getSchema($nomeTabela)} WHERE codfaturamento = V_COD_FATURAMENTO;			
					
						SELECT SUM(valorparcela) INTO V_VALOR_TOTAL_ORCAMENTO FROM {$obQuery->getSchema($nomeTabela)} WHERE codfaturamento = V_COD_FATURAMENTO;
					
						IF V_ULTIMA_PARC = V_NUMERO_PARCELA THEN
							
						ELSE
							UPDATE {$obQuery->getSchema($nomeTabela)} SET valorparcela = V_VALOR_PARCELA WHERE codfaturamento = V_COD_FATURAMENTO AND numeroparcela = V_NUMERO_PARCELA ;
						END IF;
					
						SELECT SUM(valorparcela) INTO SOMA_PARC_MENOR FROM {$obQuery->getSchema($nomeTabela)} WHERE codfaturamento = V_COD_FATURAMENTO AND numeroparcela <= V_NUMERO_PARCELA ;
					
						SELECT COUNT(PARCELASORCAMENTO) INTO CONTAROWS FROM {$obQuery->getSchema($nomeTabela)} WHERE codfaturamento = V_COD_FATURAMENTO AND numeroparcela > V_NUMERO_PARCELA ;
					
						IF V_ULTIMA_PARC = V_NUMERO_PARCELA THEN
							CONTAROWS := 1;
						END IF;
						
						RESULTADO := ((V_VALOR_TOTAL_ORCAMENTO - SOMA_PARC_MENOR ) / CONTAROWS);
					
						UPDATE {$obQuery->getSchema($nomeTabela)} SET valorparcela = RESULTADO WHERE codfaturamento = V_COD_FATURAMENTO AND numeroparcela > V_NUMERO_PARCELA ;
					
						RETURN RESULTADO;

                    ELSEIF (V_COD_PEDIVENDA != 0 ) THEN
    
                        CONTAROWS := 1;
                    
                        SELECT MAX(numeroparcela) INTO V_ULTIMA_PARC FROM {$obQuery->getSchema($nomeTabela)} WHERE codpedidovenda = V_COD_PEDIVENDA;          
                    
                        SELECT SUM(valorparcela) INTO V_VALOR_TOTAL_ORCAMENTO FROM {$obQuery->getSchema($nomeTabela)} WHERE codpedidovenda = V_COD_PEDIVENDA;
                    
                        IF V_ULTIMA_PARC = V_NUMERO_PARCELA THEN
                            
                        ELSE
                            UPDATE {$obQuery->getSchema($nomeTabela)} SET valorparcela = V_VALOR_PARCELA WHERE codpedidovenda = V_COD_PEDIVENDA AND numeroparcela = V_NUMERO_PARCELA ;
                        END IF;
                    
                        SELECT SUM(valorparcela) INTO SOMA_PARC_MENOR FROM {$obQuery->getSchema($nomeTabela)} WHERE codpedidovenda = V_COD_PEDIVENDA AND numeroparcela <= V_NUMERO_PARCELA ;
                    
                        SELECT COUNT(PARCELASORCAMENTO) INTO CONTAROWS FROM {$obQuery->getSchema($nomeTabela)} WHERE codpedidovenda = V_COD_PEDIVENDA AND numeroparcela > V_NUMERO_PARCELA ;
                    
                        IF V_ULTIMA_PARC = V_NUMERO_PARCELA THEN
                            CONTAROWS := 1;
                        END IF;
                        
                        RESULTADO := ((V_VALOR_TOTAL_ORCAMENTO - SOMA_PARC_MENOR ) / CONTAROWS);
                    
                        UPDATE {$obQuery->getSchema($nomeTabela)} SET valorparcela = RESULTADO WHERE codpedidovenda = V_COD_PEDIVENDA AND numeroparcela > V_NUMERO_PARCELA ;
                    
                        RETURN RESULTADO;

					END IF;
				
				END;
			\$BODY\$
			  LANGUAGE plpgsql VOLATILE;
		");

$sqlInsert = ( boolean ) criaTabelas("
			CREATE OR REPLACE FUNCTION {$obQuery->getSchema('monitora_tabelas_'.$nomeTabela.'()')} 
			  RETURNS trigger AS
			\$BODY\$
			BEGIN
				
				DELETE FROM {$obQuery->getSchema('chequesparcelasorcamentos')} WHERE codparcelaorcamento = OLD.codparcelaorcamento;
				
				RETURN OLD;
			END;
			\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;	
	");

$sqlInsert = ( boolean ) criaTabelas(" 
			CREATE TRIGGER tr_monitora
			AFTER DELETE
			ON {$obQuery->getSchema($nomeTabela)} 
			FOR EACH ROW
			EXECUTE PROCEDURE {$obQuery->getSchema('monitora_tabelas_'.$nomeTabela.'()')}
	");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN codfaturamento INTEGER NULL;
	");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN codprojeto INTEGER NULL;
	");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
            ADD COLUMN codpedidovenda INTEGER NULL;
    ");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "projetos", "codprojeto", "codprojeto", "CASCADE", "CASCADE", $obQuery);
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "orcamentos", "codorcamento", "codorcamento", "CASCADE", "CASCADE", $obQuery);
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "faturamentos", "codfaturamento", "codfaturamento", "CASCADE", "CASCADE", $obQuery);
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "pedidovendas", "codpedidovenda", "codpedidovenda", "CASCADE", "CASCADE", $obQuery);

$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codfaturamento", $obQuery);
$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codprojeto", $obQuery);
$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codorcamento", $obQuery);

/*
 $sqlInsert = ( boolean ) criaTabelas ("
 CREATE INDEX ix_{$obQuery->getSchema($nomeTabela)}codfaturamento
 ON {$obQuery->getSchema($nomeTabela)} (codfaturamento)
 " );

 $sqlInsert = ( boolean ) criaTabelas ( "
 CREATE INDEX ix_{$obQuery->getSchema($nomeTabela)}codorcamento
 ON {$obQuery->getSchema($nomeTabela)}  (codorcamento);
 " );
 */
