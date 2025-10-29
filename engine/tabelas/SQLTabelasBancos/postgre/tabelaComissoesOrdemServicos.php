<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'comissoesordemservicos';
$campoChave = 'codcomissaoordemservico';

$sqlInsert = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}( 
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			datageracao				DATE NULL,
			codprodutoordemservico  INTEGER NOT NULL,
			codordemservico  		INTEGER NOT NULL,
			codproduto 				INTEGER NOT NULL,
			codcolaborador 			INTEGER NOT NULL,
			valorcomissao 			DOUBLE PRECISION NULL,
			descricao 				CHARACTER VARYING(100) NULL,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "produtosordemservicos", "codprodutoordemservico", "codprodutoordemservico", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "produtos", "codproduto", "codproduto", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "ordemservicos", "codordemservico", "codordemservico", "RESTRICT", "RESTRICT", $obQuery);
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codcolaborador", "codfornecedor", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codordemservico", $obQuery);
$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codproduto", $obQuery);

/**
 * Posição das comissoes geradas
 * 1 = Aberta
 * 2 = Fechada
 */
$sqlInsert = ( boolean ) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN posicao SMALLINT DEFAULT 1			
	");
