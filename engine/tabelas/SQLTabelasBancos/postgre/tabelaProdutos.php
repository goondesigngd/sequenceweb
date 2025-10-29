<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'produtos';
$campoChave = 'codproduto';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			descricao	 	CHARACTER VARYING NULL,
			codfornecedor	INTEGER NULL,
			referencia		CHARACTER VARYING(50),
			custo			DOUBLE PRECISION NULL,
			margem			DOUBLE PRECISION NULL,
			venda			DOUBLE PRECISION NULL,
			ipi				DOUBLE PRECISION NULL,
			codncm			INTEGER NULL,
			cst				SMALLINT NULL,
			un				SMALLINT NULL,
			tipo			SMALLINT NULL,
			estqminimo		DOUBLE PRECISION NULL,
			codgrupo1		INTEGER NULL,
			codgrupo2		INTEGER NULL,
			codgrupo3		INTEGER NULL,
			codgrupo4		INTEGER NULL,
			reffabricante	CHARACTER VARYING(50) NULL,
			observacao		TEXT NULL,
			controlaestq	BOOLEAN NOT NULL DEFAULT false,
			permitestqneg	BOOLEAN NOT NULL DEFAULT false,
			inativar 		BOOLEAN NOT NULL DEFAULT false,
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
			ADD COLUMN saldoestoque DOUBLE PRECISION NULL DEFAULT 0
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN saldoestoquevirtual DOUBLE PRECISION NULL DEFAULT 0
	");

// $sqlInsert = (boolean) criaTabelas("
//             ALTER TABLE {$obQuery->getSchema($nomeTabela)}
//             ADD COLUMN ean INTEGER NULL;
//     ");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN origem SMALLINT NULL;
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			RENAME COLUMN ncm TO codncm;
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN icms DOUBLE PRECISION NULL;
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN regime SMALLINT NULL;
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT produtos_codncm_fkey FOREIGN KEY (codncm)
		REFERENCES {$obQuery->getSchema('ncms')} (codncm) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT produtos_codfornecedor_fkey FOREIGN KEY (codfornecedor)
		REFERENCES {$obQuery->getSchema('fornecedores')} (codfornecedor) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT produtos_codgrupo1_fkey FOREIGN KEY (codgrupo1)
		REFERENCES {$obQuery->getSchema('grupoprodutos1')} (codgrupo1) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT produtos_codgrupo2_fkey FOREIGN KEY (codgrupo2)
		REFERENCES {$obQuery->getSchema('grupoprodutos2')} (codgrupo2) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT produtos_codgrupo3_fkey FOREIGN KEY (codgrupo3)
		REFERENCES {$obQuery->getSchema('grupoprodutos3')} (codgrupo3) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT produtos_codgrupo4_fkey FOREIGN KEY (codgrupo4)
		REFERENCES {$obQuery->getSchema('grupoprodutos4')} (codgrupo4) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN fichatecnica TEXT NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codpagina INTEGER NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codigobarra CHARACTER VARYING(200) NULL
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT produtos_codpagina_fkey FOREIGN KEY (codpagina)
		REFERENCES {$obQuery->getSchema('paginas')} (codpagina) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN link TEXT NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN importado SMALLINT NULL DEFAULT 0
	");

$sqlInsert = (boolean) criaTabelas("
		CREATE INDEX ix_" . $nomeTabela . "_codpagina
		ON {$obQuery->getSchema($nomeTabela)}(codpagina);
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN datacadastro DATE NOT NULL default current_date
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN dataalteracao DATE NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN visivelsite BOOLEAN NOT NULL DEFAULT false
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN destaqueinicial DATE NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN destaquefinal DATE NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN largura DOUBLE PRECISION NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN altura DOUBLE PRECISION NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN comprimento DOUBLE PRECISION NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN diametro DOUBLE PRECISION NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN peso DOUBLE PRECISION NULL
	");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN acessos  INTEGER NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  modbc SMALLINT NULL
    ");

//$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ALTER COLUMN ean TYPE CHARACTER VARYING(100) ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  perccomissao DOUBLE PRECISION NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  valorcomissao DOUBLE PRECISION NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  precoanterior DOUBLE PRECISION NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codloja  INTEGER NULL
    ");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  valordeclarado DOUBLE PRECISION NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  variacaoprecode DOUBLE PRECISION NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  variacaoprecoate DOUBLE PRECISION NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN embeddedcode TEXT NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN textocomplementar TEXT NULL
    ");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN formatoencomenda SMALLINT NULL DEFAULT 1
	");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codmarca  INTEGER NULL
");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "marcas", "codmarca", "codmarca", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codcategoriaproduto  INTEGER NULL
");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "categoriasprodutos", "codcategoriaproduto", "codcategoriaproduto", "RESTRICT", "RESTRICT", $obQuery);

// Qunatidade mínima do pedido
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN qtdminped  SMALLINT NULL DEFAULT 1
");

// Qunatidade máxima do pedido
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN qtdmaxped  SMALLINT NULL DEFAULT 10
");

// Máximo de parcelas
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN maxparcelas  SMALLINT NULL DEFAULT 0
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN fretegratis BOOLEAN NOT NULL DEFAULT false
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN sku CHARACTER VARYING NULL
");

// auto-relacionamento com a própia tabela de produtos
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codsuperior INTEGER NULL
");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, $nomeTabela, "codsuperior", "codproduto", "CASCADE", "CASCADE", $obQuery);

// auto-relacionamento com a própia tabela de produtos
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN coddeposito INTEGER NULL
");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "depositos", "coddeposito", "coddeposito", "RESTRICT", "RESTRICT", $obQuery);

/**
 * Gera SKU dos produtos com SKU em branco
 */

sqlExecute(" UPDATE {$obQuery->getSchema($nomeTabela)} SET sku = cast(codproduto as CHARACTER VARYING) WHERE sku IS NULL ");

// Estrelas da avaliacao do produto
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN pontuacao SMALLINT NULL DEFAULT 0
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN infoproduto BOOLEAN NOT NULL DEFAULT false
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD slug CHARACTER VARYING NULL
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD codservicomunicipio CHARACTER VARYING NULL
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN  aliqissqn DOUBLE PRECISION NULL
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN ca CHARACTER VARYING NULL
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN periodicidadetroca INTEGER NULL
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN validadeca DATE NULL
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN
			idexterno CHARACTER VARYING NULL
");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN kit BOOLEAN NOT NULL DEFAULT false
");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN headerinfprodproj TEXT NULL
	");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN tagsprodutos CHARACTER VARYING NULL");
