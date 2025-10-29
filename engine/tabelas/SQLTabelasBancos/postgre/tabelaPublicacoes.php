<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'publicacoes';
$campoChave = 'codpublicacao';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codpagina 		INTEGER NULL,
			datapublicacao  DATE NULL,
			dataretirada    DATE NULL,
			titulo          CHARACTER VARYING(250) NULL,
			texto	 	    TEXT NULL,
			inativar		BOOLEAN NOT NULL DEFAULT false,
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
		ADD CONSTRAINT publicacoes_codpagina_fkey FOREIGN KEY (codpagina)
		REFERENCES {$obQuery->getSchema('paginas')} (codpagina) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
		");

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "paginas", "codpagina", "codpagina", "RESTRICT", "RESTRICT", $obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "categoriaspublicacoes", "codcategoriapublicacao", "codcategoriapublicacao", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas("
		CREATE INDEX ix_" . $nomeTabela . "_codpagina
		ON {$obQuery->getSchema($nomeTabela)}(codpagina);
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN link TEXT NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN titulolink TEXT NULL ,
			ADD COLUMN subtitulo  TEXT NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN horaretirada TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00'
	");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codcategoriapublicacao INTEGER NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN palavraschave  TEXT NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN acessos  INTEGER NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN embedyoutube TEXT NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN defineyoutubecapa BOOLEAN NOT NULL DEFAULT false
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN finalidade  SMALLINT NULL
    ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codevento  INTEGER NULL
    ");

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "codevento", "eventos", "codevento", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codloja INTEGER NULL
	");

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "codloja", "lojas", "codloja", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD complemento1 CHARACTER VARYING NULL
	");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD complemento2 CHARACTER VARYING NULL
	");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD complemento3 CHARACTER VARYING NULL
	");

// pt, en, es
$sqlInsert = (boolean) criaTabelas("
    ALTER TABLE {$obQuery->getSchema($nomeTabela)}
    ADD siglaidioma CHARACTER VARYING(5) NULL
");

$sqlInsert = (boolean) criaTabelas("
ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD slug CHARACTER VARYING NULL
");

$sqlInsert = (boolean) criaTabelas("
ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD avaliacaopositiva SMALLINT NULL
");

$sqlInsert = (boolean) criaTabelas("
ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD avaliacaonegativa SMALLINT NULL
");


sqlExecute("UPDATE {$obQuery->getSchema($nomeTabela)} SET siglaidioma = 'pt' WHERE siglaidioma IS NULL");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD codcadastro INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cadastros", "codcadastro", "codcadastro", "RESTRICT", "RESTRICT", $obQuery);