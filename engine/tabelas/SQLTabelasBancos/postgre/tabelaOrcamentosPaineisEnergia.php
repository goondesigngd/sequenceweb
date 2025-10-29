<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'orcamentospaineisenergia';
$campoChave = 'codorcamentopainelenergia';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave			INTEGER NOT NULL PRIMARY KEY,
			codloja				INTEGER NULL,
			datacriacao			DATE NULL,
			horacriacao			TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			prospecto			CHARACTER VARYING NULL,
			cidade				CHARACTER VARYING NULL,
			consumomedio		DOUBLE PRECISION NULL,
			tipopadrao			SMALLINT NULL,
			potencianecessaria	DOUBLE PRECISION NULL,
			codtelhado			INTEGER NULL,
			valortelhado		DOUBLE PRECISION NULL,
			margem				DOUBLE PRECISION NULL,
			percdesconto		DOUBLE PRECISION NULL,
			valordesconto		DOUBLE PRECISION NULL,
			codkit				INTEGER NULL,
			valorkit			DOUBLE PRECISION NULL,
			valorimpostokit		DOUBLE PRECISION NULL,
			perccomissao		DOUBLE PRECISION NULL,
			valorcomissao		DOUBLE PRECISION NULL,
			valortotal			DOUBLE PRECISION NULL
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
	");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "produtos", "codtelhado", "codproduto", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "produtos", "codkit", "codproduto", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN valorlucro DOUBLE PRECISION NULL ");

// Exclusão
dropReferencesContraits($nomeTabela, "{$nomeTabela}_codtelhado_fkey", $obQuery);

// Cria a nova
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "produtosagregados", "codtelhado", "codprodutoagregado", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codvendedor INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codvendedor", "codfornecedor", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN codcidade INTEGER NULL ");
$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "cidades", "codcidade", "codcidade", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN valoradicional DOUBLE PRECISION NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN valorinstalacao DOUBLE PRECISION NULL ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN valorprojeto DOUBLE PRECISION NULL ");
