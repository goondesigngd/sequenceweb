<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'produtospedidovendas';
$campoChave = 'codprodutopedidovenda';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codproduto 				INTEGER NULL,
			codpedidovenda 			INTEGER NULL,
			codposicaoprodpedvend	INTEGER NULL,
			quantidade 				DOUBLE PRECISION NULL,
			valorunitario			DOUBLE PRECISION NULL,
			valortotal 				DOUBLE PRECISION NULL,
			percdesconto 			DOUBLE PRECISION NULL,
			valordesconto 			DOUBLE PRECISION NULL,
			valortotalcomdesconto 	DOUBLE PRECISION NULL,
			descricaoauxiliar 		CHARACTER VARYING NULL,
			descricaocomplementar 	TEXT NULL,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "produtos", "codproduto", "codproduto", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "pedidovendas", "codpedidovenda", "codpedidovenda", "CASCADE", "CASCADE", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "pes", "codpes", "codpes", "RESTRICT", "RESTRICT", $obQuery);

//dropReferencesContraits($tableName, "produtospedidovendas_codpedido_fkey", $obQuery);

$sqlInsert = (boolean) createIndexPG($nomeTabela, "codpedidovenda", $obQuery);
$sqlInsert = (boolean) createIndexPG($nomeTabela, "codproduto", $obQuery);

//$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "pedidovendas", "codposicaopedido", "codposicaopedido", "RESTRICT","RESTRICT",$obQuery);
//$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codfornecedor", "codfornecedor", "RESTRICT","RESTRICT",$obQuery);
/*
$sqlInsert = ( boolean ) criaTabelas("
ALTER TABLE {$obQuery->getSchema($nomeTabela)}
ADD CONSTRAINT produtospedidovendas_codproduto_fkey FOREIGN KEY (codproduto)
REFERENCES {$obQuery->getSchema('produtos')}  (codproduto) MATCH SIMPLE
ON UPDATE RESTRICT ON DELETE RESTRICT
");

$sqlInsert = ( boolean ) criaTabelas("
ALTER TABLE {$obQuery->getSchema($nomeTabela)}
ADD CONSTRAINT produtospedidovendas_codpedido_fkey FOREIGN KEY (codpedidovenda)
REFERENCES {$obQuery->getSchema('pedidovendas')} (codpedidovenda) MATCH SIMPLE
ON UPDATE CASCADE ON DELETE CASCADE
");

// detela os registros sem referencias
$sqlInsert = ( boolean ) criaTabelas ( "
DELETE FROM {$obQuery->getSchema($nomeTabela)}  WHERE codproduto NOT IN (
SELECT codproduto FROM {$obQuery->getSchema('produtos')}  GROUP BY codproduto)
" );

$sqlInsert = ( boolean ) criaTabelas ( "
ALTER TABLE {$obQuery->getSchema($nomeTabela)}
ADD CONSTRAINT produtospedidovendas_codfornecedor_fkey FOREIGN KEY (codfornecedor)
REFERENCES {$obQuery->getSchema('fornecedores')} (codfornecedor) MATCH SIMPLE
ON UPDATE RESTRICT ON DELETE RESTRICT
" );

$sqlInsert = ( boolean ) criaTabelas ( "
ALTER TABLE {$obQuery->getSchema($nomeTabela)}
ADD CONSTRAINT produtospedido_codposicaopedido_fkey FOREIGN KEY (codposicaopedido)
REFERENCES {$obQuery->getSchema('posicaopedidos')} (codposicaopedido) MATCH SIMPLE
ON UPDATE RESTRICT ON DELETE RESTRICT
" );
 */

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  codfornecedor INTEGER NULL,
            ADD COLUMN  codcfop INTEGER NULL,
            ADD COLUMN  codncm INTEGER NULL,
            ADD COLUMN  codpes INTEGER NULL,
            ADD COLUMN  coddeposito INTEGER NULL,
            ADD COLUMN  valorfrete DOUBLE PRECISION NULL,
            ADD COLUMN  percipi DOUBLE PRECISION NULL,
            ADD COLUMN  valoripi DOUBLE PRECISION NULL,
            ADD COLUMN  percicms DOUBLE PRECISION NULL,
            ADD COLUMN  baseicms DOUBLE PRECISION NULL,
            ADD COLUMN  valoricms DOUBLE PRECISION NULL,
            ADD COLUMN  valortotalfinal DOUBLE PRECISION NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  referencia CHARACTER VARYING(50) NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  opencartnumber CHARACTER VARYING(200) NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  valordespesa DOUBLE PRECISION NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  valorseguro DOUBLE PRECISION NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  baseipi DOUBLE PRECISION NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  item INTEGER NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ALTER COLUMN descricaoauxiliar TYPE CHARACTER VARYING(255)
    ");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codcheckinmercadoria INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "checkinmercadorias", "codcheckinmercadoria", "codcheckinmercadoria", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ALTER COLUMN descricaoauxiliar TYPE TEXT ");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN datainfprodproj TEXT NULL
");
