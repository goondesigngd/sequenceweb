<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################


$nomeTabela = 'objetosmedidaambientes';
$campoChave = 'codobjetomedida';

$sqlCriaTabela = ( boolean ) criaTabelas ( "
			CREATE TABLE {$obQuery->getSchema($nomeTabela)} (
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			codgrupoambiente INTEGER NULL,
			descricao	 	CHARACTER VARYING(100) NULL,
			inativar		BOOLEAN NOT NULL DEFAULT false,
			reciclar		BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		" );

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

if ($sqlCriaTabela) {
	inputDadosIniciaisPG ( "
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (codgrupoambiente, descricao, reciclar)
			VALUES (1000, 'Refrigerador',false),
				   (1000, 'Forno eletrico',false),
				   (1000, 'Freezer',false),
				   (1000, 'Fogao',false),
				   (1000, 'Microondas',false),
				   (1000, 'Depurador / Coifa',false),
				   (1000, 'Cuba',false),
				   (1000, 'Lava-Loucas',false),				   
				   (1001, 'Computador',false),
				   (1001, 'Aparelho DVD',false),
				   (1001, 'TV',false),
				   (1001, 'Som',false),
				   (1001, 'Impressora',false),
				   (1001, 'Colchao',false),
				   (1001, 'Beliche',false),
				   (1001, 'Aquario',false),
				   (1002, 'Box',false),
				   (1002, 'Trocador',false),
				   (1002, 'Sapateiro',false),
				   (1002, 'Pontos Eletricos',false),
				   (1002, 'Pontos Hidraulicos',false),
				   (1002, 'Portas',false),
				   (1002, 'Janelas',false),
				   (1002, 'Gesso',false),
				   (1002, 'Granitos',false),
				   (1002, 'Pontos de Gas',false),
				   (1002, 'Vigas',false),
				   (1002, 'Caixa de Gordura',false),
				   (1002, 'Colunas',false)
		" );
}

$sqlInsert = ( boolean ) criaTabelas ( "	
		ALTER TABLE {$obQuery->getSchema($nomeTabela)} 
		ADD CONSTRAINT objetosmedida_codgrupoambiente_fkey FOREIGN KEY (codgrupoambiente)
		REFERENCES gruposambientes (codgrupoambiente) MATCH SIMPLE 
		ON UPDATE RESTRICT ON DELETE RESTRICT
	" );
