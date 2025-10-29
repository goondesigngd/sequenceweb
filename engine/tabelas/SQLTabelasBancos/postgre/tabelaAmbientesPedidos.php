<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'ambientespedidos';
$campoChave = 'codambientepedido';

$sqlInsert = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codambiente 			INTEGER NULL,
			codpedido 				INTEGER NULL,
			codfornecedor 			INTEGER NULL,
			codposicaopedido		INTEGER NULL,
			quantidade 				DOUBLE PRECISION NULL,
			valorprojeto			DOUBLE PRECISION NULL,
			valornegociado 			DOUBLE PRECISION NULL,
			valorconferido 			DOUBLE PRECISION NULL,
			descricaoauxiliar 		CHARACTER VARYING(100) NULL,
			descricaocomplementar 	TEXT NULL,
			porta					CHARACTER VARYING  NULL,
			modeloporta 			CHARACTER VARYING  NULL,
			caixa 					CHARACTER VARYING  NULL,
			modelocaixa 			CHARACTER VARYING  NULL,
			puxador 				CHARACTER VARYING  NULL,
			tampo 					CHARACTER VARYING  NULL,
			aramado 				CHARACTER VARYING  NULL,	
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );


$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}  
		ADD CONSTRAINT ambientespedidos_codambiente_fkey FOREIGN KEY (codambiente)
		REFERENCES  {$obQuery->getSchema('ambientes')} (codambiente) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	" );

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}  
		ADD CONSTRAINT ambientespedidos_codpedido_fkey FOREIGN KEY (codpedido)
		REFERENCES {$obQuery->getSchema('pedidos')} (codpedido) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	" );

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}  
		ADD CONSTRAINT ambientespedidos_codfornecedor_fkey FOREIGN KEY (codfornecedor)
		REFERENCES  {$obQuery->getSchema('fornecedores')}  (codfornecedor) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	" );

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}  
		ADD CONSTRAINT ambientespedidos_codposicaopedido_fkey FOREIGN KEY (codposicaopedido)
		REFERENCES {$obQuery->getSchema('posicaopedidos')} (codposicaopedido) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	" );