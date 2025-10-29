<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################
$sqlCriaTabela = null;
$nomeTabela = 'tipospedidovendas';
$campoChave = 'codtipopedidovenda';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			descricao	 	CHARACTER VARYING NULL,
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

if ($sqlCriaTabela) {
    inputDadosIniciaisPG("
				INSERT INTO {$obQuery->getSchema($nomeTabela)}(
				{$campoChave},
            	descricao,
            	reciclar
            	)VALUES
            	(1,'Pedido',false),
            	(2,'Complementar',false),
				(3,'Ajuste',false),
            	(4,'Devolução',false)
            	");
}
