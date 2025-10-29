<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'movimentoscaixas';
$campoChave = 'codmovimentocaixa';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codcaixa      			INTEGER NULL,
			codloja      			INTEGER NULL,
			codpedidovenda      	INTEGER NULL,
			codusuario      		INTEGER NULL,
			codfinanceira 			INTEGER NULL,
			codcondicaofinanceira 	INTEGER NULL,
			datamovimento			DATE NULL ,
			horamovimento			TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00',
			tipomovimento 			SMALLINT NULL,
			valormovimento			DOUBLE PRECISION NULL,
			valorliquido			DOUBLE PRECISION NULL,
			percretencao			DOUBLE PRECISION NULL,
			historico				CHARACTER VARYING NULL,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

// detela os registros sem referencias
$sqlInsert = ( boolean ) criaTabelas ( "
	DELETE FROM {$obQuery->getSchema($nomeTabela)}  WHERE codpedidovenda NOT IN (
	SELECT codpedidovenda FROM {$obQuery->getSchema('pedidovendas')}  GROUP BY codpedidovenda) 
	AND codpedidovenda > 0 
" );


// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "lojas", "codloja", "codloja", "RESTRICT","RESTRICT",$obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "usuarios", "codusuario", "codusuario", "RESTRICT","RESTRICT",$obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "pedidovendas", "codpedidovenda", "codpedidovenda", "CASCADE","CASCADE",$obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "caixas", "codcaixa", "codcaixa", "RESTRICT","RESTRICT",$obQuery);

// cria as referencias entre as tabelas com os codigo de chave estrangeiras
$sqlInsert = ( boolean ) createReferencesConstraitsPG($nomeTabela, "financeiras", "codfinanceira", "codfinanceira", "RESTRICT","RESTRICT",$obQuery);


// cria o index da tabela
$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codpedidovenda", $obQuery);
$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codcaixa", $obQuery);
$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codloja", $obQuery);
$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codusuario", $obQuery);
$sqlInsert = ( boolean ) createIndexPG($nomeTabela, "codfinanceira", $obQuery);

/*
$sqlInsert = ( boolean ) criaTabelas("	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD CONSTRAINT movimentoscaixas_codpedido_fkey FOREIGN KEY (codpedidovenda)
		REFERENCES {$obQuery->getSchema('pedidovendas')} (codpedidovenda) MATCH SIMPLE 
		ON UPDATE CASCADE ON DELETE CASCADE
	");
	*/
	