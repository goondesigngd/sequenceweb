<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'profissoes';
$campoChave = 'codprofissao';

$sqlCriaTabela = ( boolean ) criaTabelas("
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

$sqlInsert = ( boolean ) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = ( boolean ) createIncrementTriggerPG($nomeTabela, $obQuery);

if ($sqlCriaTabela) {
	inputDadosIniciaisPG("
			INSERT INTO {$obQuery->getSchema($nomeTabela)} (descricao, reciclar)
			VALUES ('Vendedor(a)',false),
				   ('Arquiteto(a)',false),
				   ('Designer',false),
				   ('Advogado(a)',false),
				   ('Musico',false),
				   ('Ator(Atris)',false),
				   ('Cantor(a)',false),
				   ('Aposentado(a)',false),
				   ('Militar',false),
				   ('Bancario(a)',false),
				   ('Medico(a)',false),
				   ('Eletricista',false),
				   ('Administrador(a) de Empresas',false),
				   ('Bombeiro',false),
				   ('Lutier',false),
				   ('Motorista',false),
				   ('Do Lar',false),
				   ('Programador(a)',false),
				   ('Torneiro(a) Mecanico',false),
				   ('Veterinario(a)',false),
				   ('Dentista',false),
				   ('Farmaceutico(a)',false),
				   ('Nutricionista',false),
				   ('Pscicologo(a)',false),
				   ('Piloto',false)
		");
}
