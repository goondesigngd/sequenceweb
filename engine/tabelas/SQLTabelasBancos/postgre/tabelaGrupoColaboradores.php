<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'grupocolaboradores';
$campoChave = 'codgrupocolaborador';

$sqlCriaTabela = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			descricao	 	CHARACTER VARYING(100) NULL,
			tipocolaborador SMALLINT NULL,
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
            ADD COLUMN  margemdesconto DOUBLE PRECISION NULL
    ");

//     insere uma primeira permissao no banco;
if ($sqlCriaTabela) {
    inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codgrupocolaborador, descricao, tipocolaborador, reciclar)
			VALUES (1000, 'Vendedores'	,1,false),
				   (1001, 'Projetista'	,1,false),
				   (1002, 'Arquitetos'	,2,false),
				   (1003, 'Contrutoras'	,2,false),
				   (1004, 'Montadores'	,3,false),
				   (1005, 'Entregadores',4,false),
				   (1006, 'Fornecedores',5,false)
		");
}
