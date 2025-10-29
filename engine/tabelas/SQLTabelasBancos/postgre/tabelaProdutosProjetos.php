<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'produtosprojetos';
$campoChave = 'codprodutoprojeto';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codproduto 				INTEGER NULL,
			codprojeto 				INTEGER NULL,
			codfornecedor 			INTEGER NULL,
			quantidade 				DOUBLE PRECISION NULL,
			valorunitario			DOUBLE PRECISION NULL,
			valortotal 				DOUBLE PRECISION NULL,
			percdesconto 			DOUBLE PRECISION NULL,
			valordesconto 			DOUBLE PRECISION NULL,
			valortotalcomdesconto 	DOUBLE PRECISION NULL,
			posicao					SMALLINT NULL,
			incluso					BOOLEAN NOT NULL DEFAULT TRUE,
			descricaoauxiliar 		CHARACTER VARYING(100) NULL,
			descricaocomplementar 	TEXT NULL,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

$sqlInsert = (boolean) criaTabelas("
delete from {$obQuery->getSchema($nomeTabela)}  where  codprojeto  not in  (
select codprojeto from {$obQuery->getSchema('projetos')}
) ");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "projetos", "codprojeto", "codprojeto", "CASCADE", "CASCADE", $obQuery);

// REMOVE INFORMACOES DO PRODUTO DE PROJETO, E REMOVE O VALOR APLICADO AO PROJETO
$sqlInsert = (boolean) criaTabelas("

		CREATE OR REPLACE FUNCTION {$obQuery->getSchema('remove_itens_produto_projeto()')}
			  RETURNS trigger AS
			\$BODY\$
			DECLARE
				valortotal DOUBLE PRECISION;

			BEGIN

				IF(OLD.posicao<>3)THEN
					valortotal := ((SELECT  valortotalprodutos FROM {$obQuery->getSchema('projetos')} WHERE codprojeto = OLD.codprojeto)-OLD.valortotalcomdesconto);
					UPDATE {$obQuery->getSchema('projetos')} SET valortotalprodutos = valortotal WHERE codprojeto = OLD.codprojeto;
				END IF;

			RETURN OLD;
			END;
			\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;
	");

$sqlInsert = (boolean) criaTabelas("
		CREATE TRIGGER tr_remove_itens_produto_projeto
		AFTER DELETE
		ON {$obQuery->getSchema($nomeTabela)}
		FOR EACH ROW
		EXECUTE PROCEDURE {$obQuery->getSchema('remove_itens_produto_projeto()')} ;
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT produtosprojetos_codfornecedor_fkey FOREIGN KEY (codfornecedor)
		REFERENCES {$obQuery->getSchema('fornecedores')} (codfornecedor) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD CONSTRAINT produtosprojetos_codproduto_fkey FOREIGN KEY (codproduto)
	REFERENCES {$obQuery->getSchema('produtos')} (codproduto) MATCH SIMPLE
	ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN item INTEGER NULL
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN codestagioprodutoprojeto INTEGER NULL
");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "estagiosprodutosprojetos", "codestagioprodutoprojeto", "codestagioprodutoprojeto", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN datainfprodproj TEXT NULL
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN datainslusao DATE NULL
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN horainclusao TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00'
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN dataalteracao DATE NULL
");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD COLUMN horaalteracao TIME WITHOUT TIME ZONE NOT NULL DEFAULT '00:00:00'
");
