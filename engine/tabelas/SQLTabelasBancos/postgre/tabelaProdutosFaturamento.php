<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'produtosfaturamentos';
$campoChave = 'codprodutofaturamento';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codproduto 				INTEGER NULL,
			codfaturamento 			INTEGER NULL,
			codfornecedor 			INTEGER NULL,
			codcfop					INTEGER NULL,
			codncm					INTEGER NULL,
			coddeposito				INTEGER NULL,
			quantidade 				DOUBLE PRECISION NULL,
			valorunitario			DOUBLE PRECISION NULL,
			valortotal 				DOUBLE PRECISION NULL,
			percdesconto 			DOUBLE PRECISION NULL,
			valordesconto 			DOUBLE PRECISION NULL,
			valortotalcomdesconto 	DOUBLE PRECISION NULL,
			percipi					DOUBLE PRECISION NULL,
			valoripi				DOUBLE PRECISION NULL,
			percicms				DOUBLE PRECISION NULL,
			baseicms				DOUBLE PRECISION NULL,
			valoricms				DOUBLE PRECISION NULL,
			descricaoauxiliar 		CHARACTER VARYING(100) NULL,
			descricaocomplementar 	TEXT NULL,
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
			DROP TRIGGER tr_remove_itens_produto_projeto ON {$obQuery->getSchema($nomeTabela)} ");

//$sqlInsert = ( boolean ) criaTabelas ( "
//			CREATE TRIGGER tr_remove_itens_produto_projeto
//			AFTER DELETE
//			ON $nomeTabela
//			FOR EACH ROW
//			EXECUTE PROCEDURE remove_itens_produto_projeto();
//	" );

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN valorfrete DOUBLE PRECISION NULL
	");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN valortotalfinal DOUBLE PRECISION NULL
	");

$sqlInsert = ( boolean ) criaTabelas("	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT produtosfaturamentos_codfornecedor_fkey FOREIGN KEY (codfornecedor)
		REFERENCES {$obQuery->getSchema('fornecedores')} (codfornecedor) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = ( boolean ) criaTabelas("	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD CONSTRAINT produtosfaturamentos_codproduto_fkey FOREIGN KEY (codproduto)
		REFERENCES {$obQuery->getSchema('produtos')} (codproduto) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "faturamentos", "codfaturamento", "codfaturamento", "CASCADE", "CASCADE", $obQuery);

//	$sqlInsert = (boolean) criaTabelas("
//		ALTER TABLE $nomeTabela
//		ADD CONSTRAINT produtosfaturamentos_codfaturamento_fkey FOREIGN KEY (codfaturamento)
//		REFERENCES faturamento (codfaturamento) MATCH SIMPLE
//		ON UPDATE RESTRICT ON DELETE RESTRICT
//	");

$sqlInsert = ( boolean ) criaTabelas("	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD CONSTRAINT produtosfaturamentos_codcfop_fkey FOREIGN KEY (codcfop)
		REFERENCES {$obQuery->getSchema('cfops')} (codcfop) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = ( boolean ) criaTabelas("	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD CONSTRAINT produtosfaturamentos_codncm_fkey FOREIGN KEY (codncm)
		REFERENCES {$obQuery->getSchema('ncms')} (codncm) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = ( boolean ) criaTabelas("	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD CONSTRAINT produtosfaturamentos_coddeposito_fkey FOREIGN KEY (coddeposito)
		REFERENCES {$obQuery->getSchema('depositos')} (coddeposito) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

// detela os registros sem referencias
$sqlInsert = ( boolean ) criaTabelas("
	DELETE FROM {$obQuery->getSchema($nomeTabela)} WHERE codfaturamento NOT IN (
	SELECT codfaturamento FROM {$obQuery->getSchema('faturamentos')}  GROUP BY codfaturamento);
");

$sqlInsert = ( boolean ) criaTabelas("	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD CONSTRAINT produtosfaturamentos_codfaturamento_fkey FOREIGN KEY (codfaturamento)
		REFERENCES {$obQuery->getSchema('faturamentos')} (codfaturamento) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE CASCADE
	");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN  referencia CHARACTER VARYING(50) NULL
	");

$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN  codpes INTEGER NULL
	");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  codpedidovenda INTEGER NULL
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  valordespesa DOUBLE PRECISION NULL
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  valorseguro DOUBLE PRECISION NULL
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  orig CHARACTER VARYING(50) NULL
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  cst CHARACTER VARYING(10) NULL
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  modbc SMALLINT NULL
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  predbc DOUBLE PRECISION NULL
    ");

/*
 $sqlInsert = ( boolean ) criaTabelas("
 ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 ADD COLUMN  vbc DOUBLE PRECISION NULL
 ");

 $sqlInsert = ( boolean ) criaTabelas("
 ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 ADD COLUMN  picms DOUBLE PRECISION NULL
 ");

 $sqlInsert = ( boolean ) criaTabelas("
 ALTER TABLE {$obQuery->getSchema($nomeTabela)}
 ADD COLUMN vicms DOUBLE PRECISION NULL
 ");
 */

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN modbcst  CHARACTER VARYING(10) NULL
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN pmvast  DOUBLE PRECISION NULL
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  predbcst  DOUBLE PRECISION NULL
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  vbcst DOUBLE PRECISION NULL
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  picmsst DOUBLE PRECISION NULL
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  vicmsst DOUBLE PRECISION NULL
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  ufst CHARACTER VARYING(10) NULL
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  pbcop DOUBLE PRECISION NULL
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  cenq CHARACTER VARYING(10) NULL
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  cstipi CHARACTER VARYING(10) NULL
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  vbcipi DOUBLE PRECISION NULL
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  cstpis CHARACTER VARYING(10) NULL
    ");

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  cstcofins CHARACTER VARYING(10) NULL
    ");

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "pedidovendas", "codpedidovenda", "codpedidovenda", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = ( boolean ) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  item INTEGER NULL
    ");
