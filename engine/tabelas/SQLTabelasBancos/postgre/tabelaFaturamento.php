<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'faturamentos';
$campoChave = 'codfaturamento';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			numeronf				INTEGER NULL,
			codcontrato				INTEGER NULL,
			codprojeto				INTEGER NULL,
			codpedido				INTEGER NULL,
			tiponota				SMALLINT NULL,
			codcfop					INTEGER NULL,
			naturezaoperacao		CHARACTER VARYING NULL,
			dataemissao				DATE NULL,
			datasaida				DATE NULL,
			horasaida				TIME WITHOUT TIME ZONE NULL,
			codloja					INTEGER NULL,
			codcliente				INTEGER NULL,
			codendereco				INTEGER NULL,
			valorbasecalculoicms	DOUBLE PRECISION NULL,
			valoricms				DOUBLE PRECISION NULL,
			valorbasecalculoicmssub	DOUBLE PRECISION NULL,
			valoricmssub			DOUBLE PRECISION NULL,
			valortotalipi			DOUBLE PRECISION NULL,
			valordesconto			DOUBLE PRECISION NULL,
			valortotalproduto		DOUBLE PRECISION NULL,
			valorfrete				DOUBLE PRECISION NULL,
			valorseguro				DOUBLE PRECISION NULL,
			valordespesa			DOUBLE PRECISION NULL,
			valortotalnota			DOUBLE PRECISION NULL,
			codtransportadora		INTEGER NULL,
			codestadotransportadora	INTEGER NULL,
			enderecotransportadora	CHARACTER VARYING NULL,
			codcidadetransportadora	INTEGER NULL,
			cnpjtransportadora		CHARACTER VARYING(50) NULL,
			ietransportadora		CHARACTER VARYING(50) NULL,
			placatransporte			CHARACTER VARYING(10) NULL,
			codestadotransporte		INTEGER NULL,
			tipofrete				SMALLINT NULL,
			volumemercadoria		DOUBLE PRECISION NULL,
			pesobrutomercadoria		DOUBLE PRECISION NULL,
			pesoliquidomercadoria	DOUBLE PRECISION NULL,
			numeromercadoria		DOUBLE PRECISION NULL,
			especiemercadoria		CHARACTER VARYING(50) NULL,
			marcamercadoria			CHARACTER VARYING(50) NULL,
			dadosadicionais			TEXT NULL,
			cancelado				BOOLEAN NOT NULL DEFAULT false,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
			CREATE OR REPLACE FUNCTION {$obQuery->getSchema('add_numeronf_$nomeTabela()')}
			  RETURNS trigger AS
			\$BODY\$
						
				BEGIN
			
					IF(NEW.codloja > 0  AND NEW.codcliente > 0 AND (NEW.numeronf < 1 OR NEW.numeronf IS NULL)) THEN
						UPDATE {$obQuery->getSchema('faturamentos')} SET numeronf = 
						( 
							SELECT (MAX(coalesce(numeronf,0)) +1) 
							FROM {$obQuery->getSchema('faturamentos')} p 	
							WHERE p.reciclar = false 
							AND codloja =  NEW.codloja  ) 
						
						WHERE codfaturamento =  NEW.codfaturamento ;
					END IF;
					
					RETURN NEW;
				END;	
							
			\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;	
		");

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TRIGGER tr_numero_nf
			AFTER UPDATE
			ON {$obQuery->getSchema($nomeTabela)}
			FOR EACH ROW
			EXECUTE PROCEDURE {$obQuery->getSchema('add_numeronf_$nomeTabela()')};
	");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
			ADD COLUMN chaveacessonfe 	        TEXT NULL,
			ADD COLUMN protocolonfe 	        CHARACTER VARYING NULL,
			ADD COLUMN ambientenfe 		        SMALLINT NULL,
			ADD COLUMN codigoretornonfe         SMALLINT NULL,
			ADD COLUMN dataenvionfe 	        DATE NULL,
			ADD COLUMN datacancelamento         DATE NULL,
			ADD COLUMN digitoverificadornfe     SMALLINT NULL,
			ADD COLUMN serie 			        SMALLINT NULL,
			ADD COLUMN modelo 			        SMALLINT NULL
	");

// para os bancos antigos
$sqlInsert = ( boolean ) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)}  ALTER COLUMN digitoverificadornfe TYPE CHARACTER VARYING ");
$sqlInsert = ( boolean ) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)}  ALTER COLUMN serie TYPE CHARACTER VARYING(5) ");
$sqlInsert = ( boolean ) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)}  ALTER COLUMN modelo TYPE CHARACTER VARYING(5) ");

/*
 $sqlInsert = ( boolean ) criaTabelas("
 ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 ADD CONSTRAINT faturamentos_codcontrato_fkey FOREIGN KEY (codcontrato)
 REFERENCES {$obQuery->getSchema('contratos')} (codcontrato) MATCH SIMPLE
 ON UPDATE RESTRICT ON DELETE RESTRICT
 ");
 * */
// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "contratos", "codcontrato", "codcontrato", "RESTRICT", "RESTRICT", $obQuery);

/*
 $sqlInsert = ( boolean ) criaTabelas("
 ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 ADD CONSTRAINT faturamentos_codprojeto_fkey FOREIGN KEY (codprojeto)
 REFERENCES {$obQuery->getSchema('projetos')} (codprojeto) MATCH SIMPLE
 ON UPDATE RESTRICT ON DELETE RESTRICT
 ");
 */
// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "projetos", "codprojeto", "codprojeto", "RESTRICT", "RESTRICT", $obQuery);

/*
 $sqlInsert = ( boolean ) criaTabelas("
 ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 ADD CONSTRAINT faturamentos_codpedido_fkey FOREIGN KEY (codpedido)
 REFERENCES {$obQuery->getSchema('pedidos')} (codpedido) MATCH SIMPLE
 ON UPDATE RESTRICT ON DELETE RESTRICT
 ");
 */
// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "pedidos", "codpedido", "codpedido", "RESTRICT", "RESTRICT", $obQuery);

/*
 $sqlInsert = ( boolean ) criaTabelas("
 ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 ADD CONSTRAINT faturamentos_codcliente_fkey FOREIGN KEY (codcliente)
 REFERENCES {$obQuery->getSchema('cadastros')} (codcadastro) MATCH SIMPLE
 ON UPDATE RESTRICT ON DELETE RESTRICT
 ");
 */
// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcliente", "codcadastro", "RESTRICT", "RESTRICT", $obQuery);

/*
 $sqlInsert = ( boolean ) criaTabelas("
 ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 ADD CONSTRAINT faturamentos_codloja_fkey FOREIGN KEY (codloja)
 REFERENCES {$obQuery->getSchema('lojas')} (codloja) MATCH SIMPLE
 ON UPDATE RESTRICT ON DELETE RESTRICT
 ");*/

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);

/*
 $sqlInsert = ( boolean ) criaTabelas("
 ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 ADD CONSTRAINT faturamentos_codendereco_fkey FOREIGN KEY (codendereco)
 REFERENCES {$obQuery->getSchema('enderecos')} (codendereco) MATCH SIMPLE
 ON UPDATE RESTRICT ON DELETE RESTRICT
 ");
 */
// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "enderecos", "codendereco", "codendereco", "RESTRICT", "RESTRICT", $obQuery);

/*
 $sqlInsert = ( boolean ) criaTabelas("
 ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 ADD CONSTRAINT faturamentos_codtransportadora_fkey FOREIGN KEY (codtransportadora)
 REFERENCES {$obQuery->getSchema('fornecedores')} (codfornecedor) MATCH SIMPLE
 ON UPDATE RESTRICT ON DELETE RESTRICT
 ");
 */
// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codtransportadora", "codfornecedor", "RESTRICT", "RESTRICT", $obQuery);

/*
 $sqlInsert = ( boolean ) criaTabelas("
 ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 ADD CONSTRAINT faturamentos_codestado_fkey FOREIGN KEY (codestadotransportadora)
 REFERENCES {$obQuery->getSchema('estados')} (codestado) MATCH SIMPLE
 ON UPDATE RESTRICT ON DELETE RESTRICT
 ");
 */
// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "estados", "codestadotransportadora", "codestado", "RESTRICT", "RESTRICT", $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "seriesnotas", "codserienota", "codserienota", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codfinanceira 			INTEGER NULL, 
			ADD COLUMN codcondicaofinanceira 	INTEGER NULL,
			ADD COLUMN codportador 				INTEGER NULL,	
			ADD COLUMN parcela					SMALLINT NULL,
			ADD COLUMN valorentrada 			DOUBLE PRECISION NULL,	
			ADD COLUMN codcolaborador 			INTEGER NULL,		
			ADD COLUMN fixaparcela 				BOOLEAN NOT NULL DEFAULT false,
			ADD COLUMN primeirovencimento 		DATE NULL
			");

$sqlInsert = ( boolean ) criaTabelas("ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN avista 					 BOOLEAN NOT NULL DEFAULT false");
$sqlInsert = ( boolean ) criaTabelas("ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN linkxml                  TEXT NULL");
$sqlInsert = ( boolean ) criaTabelas("ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN informfisco              TEXT NULL");
$sqlInsert = ( boolean ) criaTabelas("ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN emailenvio               CHARACTER VARYING(255) NULL");
$sqlInsert = ( boolean ) criaTabelas("ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codserienota 	         INTEGER NULL");

// Imprime Dt e Hr Saída (VENDO PEDIDO)
$sqlInsert = ( boolean ) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN impsaidaentrada         SMALLINT NOT NULL DEFAULT 1 ");

/*
 - Cod Local Serviço
 - Munic. Serviço (preechimento automático se informado código de local de serviço)
 - Estado Serv. (preechimento automático se informado código de local de serviço)
 */
$sqlInsert = ( boolean ) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codlocalservico            INTEGER NULL ");
$sqlInsert = ( boolean ) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codcidadeservico           INTEGER NULL ");
$sqlInsert = ( boolean ) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codestadoservico           INTEGER NULL ");

// Finalidade de emissao
//1=NF-e normal; 2=NF-e complementar; 3=NF-e de ajuste; 4=Devolução/Retorno.
$sqlInsert = ( boolean ) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN finalidadeemissao          INTEGER NULL ");

$sqlInsert = ( boolean ) criaTabelas("ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN valorbasecalculoipi 	    DOUBLE PRECISION NULL");

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "cidades", "codcidadeservico", "codcidade", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "estados", "codestadoservico", "codestado", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
		CREATE INDEX ix_{$nomeTabela}_numeronf
		ON {$obQuery->getSchema($nomeTabela)} (numeronf);
	");

$sqlInsert = ( boolean ) criaTabelas("
		CREATE INDEX ix_{$nomeTabela}_codcontrato
		ON {$obQuery->getSchema($nomeTabela)} (codcontrato);
	");

$sqlInsert = ( boolean ) criaTabelas("
		CREATE INDEX ix_{$nomeTabela}_codprojeto
		ON {$obQuery->getSchema($nomeTabela)} (codprojeto);
	");

$sqlInsert = ( boolean ) criaTabelas("
		CREATE INDEX ix_{$nomeTabela}_codpedido
		ON {$obQuery->getSchema($nomeTabela)} (codpedido);
	");

$sqlInsert = ( boolean ) criaTabelas("
		CREATE INDEX ix_{$nomeTabela}_dataemissao
		ON {$obQuery->getSchema($nomeTabela)} (dataemissao);
	");

$sqlInsert = ( boolean ) criaTabelas("
		CREATE INDEX ix_{$nomeTabela}_datasaida
		ON {$obQuery->getSchema($nomeTabela)} (datasaida);
	");

$sqlInsert = ( boolean ) criaTabelas("
		CREATE INDEX ix_{$nomeTabela}_codloja
		ON {$obQuery->getSchema($nomeTabela)} (codloja);
	");

$sqlInsert = ( boolean ) criaTabelas("
		CREATE INDEX ix_{$nomeTabela}_codcliente
		ON {$obQuery->getSchema($nomeTabela)} (codcliente);
	");

$sqlInsert = ( boolean ) criaTabelas("
		CREATE INDEX ix_{$nomeTabela}_codtransportadora
		ON {$obQuery->getSchema($nomeTabela)} (codtransportadora);
	");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN referencia CHARACTER VARYING NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN idexterno CHARACTER VARYING NULL");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN xmlnota TEXT NULL");