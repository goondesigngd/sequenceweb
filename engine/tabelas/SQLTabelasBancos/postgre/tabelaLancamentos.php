<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'lancamentos';
$campoChave = 'codlancamento';

$sqlCriaTabela = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codloja					INTEGER NULL,
			codplanocontacredito	INTEGER NULL,
			codplanocontadebito		INTEGER NULL,
			lote					SMALLINT NULL,
			modulo					SMALLINT NULL,
			codmodulo				INTEGER NULL,
			valor					DOUBLE PRECISION NULL,
			historico				CHARACTER VARYING NULL,
			datalancamento			DATE NULL,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

// TRIGGER QUE ALTERA O VALOR DA CONTA MEDIANTE AO LANCAMENTO;
$sqlInsert = ( boolean ) criaTabelas ("
		CREATE OR REPLACE FUNCTION {$obQuery->getSchema('altera_valores_contas()')}
			RETURNS trigger AS
			\$BODY\$
				DECLARE 
				
					valorlancamentos DOUBLE PRECISION;
					totalconta	 DOUBLE PRECISION;
				
				BEGIN		
				
					IF(NEW.lote=1) THEN -- se for movimento a partir do contas a pagar ou receber
					
						valorlancamentos := trunc((SELECT SUM(valor) FROM {$obQuery->getSchema('lancamentos')} l
									WHERE l.modulo  = NEW.modulo
									AND l.codmodulo = NEW.codmodulo
									AND l.lote = 1)::numeric,2);

						IF(NEW.modulo = 1) THEN -- se for contas a receber = 1

							totalconta := trunc((SELECT valorconta FROM {$obQuery->getSchema('contasreceber')} WHERE codcontareceber=NEW.codmodulo)::numeric,2);
							
							-- se a soma dos lancamentos forem maior ou igual que o total da conta, entao ja esta quitada.
							IF(valorlancamentos>=totalconta) THEN
								UPDATE {$obQuery->getSchema('contasreceber')} SET 
								posicao 	= 2,
								pagamento 	= NEW.datalancamento,
								valorpago 	= valorlancamentos, 
								valorsaldo 	= (valorconta-valorlancamentos)
								WHERE codcontareceber = NEW.codmodulo;
							ELSE
							--  caso contrário continua aberto
								UPDATE {$obQuery->getSchema('contasreceber')} SET 
								posicao 	= 1,
								pagamento 	= null,
								valorpago 	= valorlancamentos, 
								valorsaldo 	= (valorconta-valorlancamentos)							
								WHERE codcontareceber = NEW.codmodulo;
							END IF;
													
						ELSIF(NEW.modulo = 2) THEN -- se for contas a pagar = 2
											
							totalconta := trunc((SELECT valorconta FROM {$obQuery->getSchema('contaspagar')} WHERE codcontapagar = NEW.codmodulo)::numeric,2);
							
							IF(valorlancamentos>=totalconta) THEN
								UPDATE {$obQuery->getSchema('contaspagar')} SET 
								posicao 	= 2,
								pagamento 	= NEW.datalancamento,
								valorpago 	= valorlancamentos, 
								valorsaldo 	= (valorconta-valorlancamentos)
								WHERE codcontapagar = NEW.codmodulo;
							ELSE
								UPDATE {$obQuery->getSchema('contaspagar')} SET 
								posicao 	= 1,
								pagamento 	= null,
								valorpago 	= valorlancamentos, 
								valorsaldo 	= (valorconta-valorlancamentos)							
								WHERE codcontapagar = NEW.codmodulo;
							END IF;
						END IF;
					END IF;					
			

					IF (NEW.lote = 3) THEN
					
						UPDATE {$obQuery->getSchema('lancamentos')}  
						SET estornado = true
						WHERE codlancamento = NEW.codestorno
						AND codmodulo = NEW.codmodulo 
						AND lote = 1 -- LOTE 1 E LANCAMENTO AUTOMATICO
						AND modulo = NEW.modulo;

						IF(NEW.modulo = 1) THEN -- se for contas a receber dentro de estorno.					
							UPDATE {$obQuery->getSchema('contasreceber')}  SET 
							posicao 	= 1,
							pagamento 	= null,
							valorpago 	= (valorpago+NEW.valor),
							valorsaldo 	= (valorsaldo-NEW.valor)	
							WHERE codcontareceber = NEW.codmodulo;
						ELSIF(NEW.modulo = 2) THEN
							UPDATE {$obQuery->getSchema('contaspagar')} SET 
							posicao 	= 1,
							pagamento 	= null,
							valorpago 	= (valorpago-NEW.valor),
							valorsaldo 	= (valorsaldo+NEW.valor)	
							WHERE codcontapagar = NEW.codmodulo;
						END IF;
						
					END IF;
				
					-- se na hora da baixa houver juros ou descontos, entao	ira gerar novos lancamentos.
					IF((NEW.lote = 1 AND NEW.estornado = false) or (NEW.lote = 3 AND NEW.codestorno > 0)) THEN
					
						IF(NEW.valorjuros > 0 ) THEN
							INSERT INTO {$obQuery->getSchema('lancamentos')}( 
								codloja, 
								codplanocontacredito, 
								codplanocontadebito, 
								lote, 
								modulo, 
								codmodulo, 
								codestorno, 
								valor, 
								historico, 
								datalancamento, 
								valorjuros,
								valordesconto,
								valorcalculado,
								codplanocontacredjuros,
								codplanocontadebjuros,
								codplanocontacreddesc,
								codplanocontadebdesc,
								reciclar)
								values(
								NEW.codloja, 
								NEW.codplanocontacredjuros, 
								NEW.codplanocontadebjuros, 
								4, 
								NEW.modulo, 
								NEW.codmodulo, 
								NEW.codestorno, 
								NEW.valorjuros, 
								('Juros ou Acrecimos ref. lancamento '||cast(NEW.codlancamento as varchar)), 
								NEW.datalancamento, 
								0,
								0,
								0,
								NULL,
								NULL,
								NULL,
								NULL,
								FALSE);
						END IF;
												
						IF( NEW.valordesconto > 0 ) THEN						
							INSERT INTO {$obQuery->getSchema('lancamentos')}( 
								codloja, 
								codplanocontacredito, 
								codplanocontadebito, 
								lote, 
								modulo, 
								codmodulo, 
								codestorno, 
								valor, 
								historico, 
								datalancamento, 
								valorjuros,
								valordesconto,
								valorcalculado,
								codplanocontacredjuros,
								codplanocontadebjuros,
								codplanocontacreddesc,
								codplanocontadebdesc,
								reciclar)
								values(
								NEW.codloja, 
								NEW.codplanocontacreddesc, 
								NEW.codplanocontadebdesc, 
								4, 
								NEW.modulo, 
								NEW.codmodulo, 
								NEW.codestorno, 
								NEW.valordesconto, 
								('Descontos ref. lancamento '||cast(NEW.codlancamento as varchar)), 
								NEW.datalancamento, 
								0,
								0,
								0,
								NULL,
								NULL,
								NULL,
								NULL,
								FALSE);
						END IF;
						
					END IF;
						
				RETURN OLD;
				
				END;		
			
			\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;	
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TRIGGER tr_altera_valor_conta
			AFTER UPDATE
			ON {$obQuery->getSchema($nomeTabela)} 
			FOR EACH ROW
			EXECUTE PROCEDURE {$obQuery->getSchema('altera_valores_contas()')};
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN  estornado BOOLEAN NOT NULL DEFAULT FALSE
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN  codestorno INTEGER NULL
	" );

// TRIGGER QUE ALTERA O VALOR DA CONTA MEDIANTE AO LANCAMENTO;
$sqlInsert = ( boolean ) criaTabelas ( "
		CREATE OR REPLACE FUNCTION {$obQuery->getSchema('marca_lancamento_estornado()')} 
			RETURNS trigger AS
			\$BODY\$
				DECLARE 
				
				BEGIN
																		
					RETURN OLD;
	
				END;			
			
			\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;	
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TRIGGER tr_lancamento_estornado
			AFTER UPDATE
			ON {$obQuery->getSchema($nomeTabela)} 
			FOR EACH ROW
			EXECUTE PROCEDURE {$obQuery->getSchema('marca_lancamento_estornado()')};
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN valorjuros DOUBLE PRECISION NULL DEFAULT 0,
			ADD COLUMN valordesconto DOUBLE PRECISION NULL DEFAULT 0,
			ADD COLUMN valorcalculado DOUBLE PRECISION NULL DEFAULT 0,
			ADD COLUMN codplanocontacredjuros INTEGER NULL,
			ADD COLUMN codplanocontadebjuros INTEGER NULL,
			ADD COLUMN codplanocontacreddesc INTEGER NULL,
			ADD COLUMN codplanocontadebdesc INTEGER NULL
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
		CREATE INDEX ix_" . $nomeTabela . "_modulo_codmodulo
		ON {$obQuery->getSchema($nomeTabela)} (modulo,codmodulo);
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
		CREATE INDEX ix_" . $nomeTabela . "_codplanocontacredito
		ON {$obQuery->getSchema($nomeTabela)}  (codplanocontacredito);
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
		CREATE INDEX ix_" . $nomeTabela . "_codplanocontadebito
		ON {$obQuery->getSchema($nomeTabela)}  (codplanocontadebito);
	" );

$sqlInsert = ( boolean ) criaTabelas ( "
		CREATE INDEX ix_" . $nomeTabela . "_datalancamento
		ON {$obQuery->getSchema($nomeTabela)}  (datalancamento);
	" );