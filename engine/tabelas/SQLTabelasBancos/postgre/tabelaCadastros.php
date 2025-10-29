<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'cadastros';
$campoChave = 'codcadastro';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 		INTEGER NOT NULL PRIMARY KEY,
			codrelacaocadastro 	INTEGER NULL,
			codindicacao		INTEGER NULL,
			codprofissao		INTEGER NULL,
			codempresa			INTEGER NULL,
			codcargo			INTEGER NULL,
			codgrupo			INTEGER NULL,
			codlojacadastro 	INTEGER NULL,
			codrelacaocontato	INTEGER NULL,
			tipopessoa  		SMALLINT NULL,
			tipocadastro 		SMALLINT NULL,
			estadocivil			SMALLINT NULL,
			sexo				SMALLINT NULL,
			perfil				SMALLINT NULL,
			nome 				CHARACTER VARYING(150) NULL,
			fantasia 			CHARACTER VARYING(150) NULL,
			periodotrabalho 	CHARACTER VARYING(50) NULL,
			nascionalidade 		CHARACTER VARYING(50) NULL,
			naturalidade 		CHARACTER VARYING(50) NULL,
			rendaextra 			DOUBLE PRECISION NULL,
			rendafixa 			DOUBLE PRECISION NULL,
			refcomercial 		TEXT NULL,
			refpessoal 			TEXT NULL,
			observacoes 		TEXT NULL,
			datacadastro 		DATE NULL,
			datanascimento 		DATE NULL,
			tipocliente 		BOOLEAN NULL DEFAULT false,
			tipofornecedor 		BOOLEAN NULL DEFAULT false,
			tipocolaborador 	BOOLEAN NULL DEFAULT false,
			tipotransportadora 	BOOLEAN NULL DEFAULT false,
			contato 			BOOLEAN NULL DEFAULT false,
			reciclar			BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

// controle das imagens do cliente
$sqlInsert = (boolean) criaTabelas("
			CREATE OR REPLACE FUNCTION {$obQuery->getSchema('remove_imagem_cadastro()')}
			  RETURNS trigger AS
			\$BODY\$
			DECLARE

			BEGIN
				DELETE FROM {$obQuery->getSchema('fotoscadastros')} WHERE codcadastro = OLD.codcadastro;
				RETURN OLD;
			END;
			\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;
		");

$sqlInsert = (boolean) criaTabelas("
			CREATE TRIGGER {$obQuery->getSchema('tr_remove_imagem')}
			AFTER DELETE
			ON {$obQuery->getSchema($nomeTabela)}
			FOR EACH ROW
			EXECUTE PROCEDURE remove_imagem_cadastro();
	");

// controle dos registro vinculados do cadastro
$sqlInsert = (boolean) criaTabelas("
			CREATE OR REPLACE FUNCTION {$obQuery->getSchema('remove_reg_tab_filhas')}
			  RETURNS trigger AS
			\$BODY\$
			DECLARE

			BEGIN
				DELETE FROM {$obQuery->getSchema('enderecos')} WHERE codcadastro = OLD.codcadastro;
				DELETE FROM {$obQuery->getSchema('formascontatos')} WHERE codcadastro = OLD.codcadastro;
				DELETE FROM {$obQuery->getSchema('dadosbancarios')} WHERE codcadastro = OLD.codcadastro;
				DELETE FROM {$obQuery->getSchema('documentos')} WHERE codcadastro = OLD.codcadastro;
				RETURN OLD;
			END;
			\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;
		");

$sqlInsert = (boolean) criaTabelas("
			CREATE TRIGGER {$obQuery->getSchema('tr_remove_reg_tab_filhas')}
			AFTER DELETE
			ON {$obQuery->getSchema($nomeTabela)}
			FOR EACH ROW
			EXECUTE PROCEDURE {$obQuery->getSchema('remove_reg_tab_filhas()')};
	");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD CONSTRAINT cadastros_codprofissao_fkey FOREIGN KEY (codprofissao)
	REFERENCES {$obQuery->getSchema('profissoes')} (codprofissao) MATCH SIMPLE
	ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = (boolean) criaTabelas("
	ALTER TABLE {$obQuery->getSchema($nomeTabela)}
	ADD CONSTRAINT cadastros_codindicacao_fkey FOREIGN KEY (codindicacao)
	REFERENCES {$obQuery->getSchema('indicacoes')} (codindicacao) MATCH SIMPLE
	ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = (boolean) criaTabelas("
	CREATE OR REPLACE FUNCTION {$obQuery->getSchema('retornaCpfCnpj(ptipocadastro smallint, pcodcadastro integer)')}
	RETURNS CHARACTER VARYING(50) AS
	\$BODY\$
			DECLARE
				tipo smallint := 1;
			BEGIN

				IF ptipocadastro = 2 THEN
				 tipo := 2;
				END IF;

				RETURN (SELECT numerodocumento FROM {$obQuery->getSchema('documentos')} WHERE codcadastro = pcodcadastro AND tipodocumento = tipo LIMIT 1);
			END;
		\$BODY\$
		  LANGUAGE 'plpgsql' VOLATILE
		");

$sqlInsert = (boolean) criaTabelas("
		CREATE OR REPLACE FUNCTION {$obQuery->getSchema('retornaRgIe(ptipocadastro smallint, pcodcadastro integer)')}
		  RETURNS CHARACTER VARYING(50) AS
		\$BODY\$
			DECLARE
				tipo smallint := 3;
			BEGIN

				IF ptipocadastro = 2 THEN
				 tipo := 4;
				END IF;

				RETURN (SELECT numerodocumento FROM {$obQuery->getSchema('documentos')} WHERE codcadastro = pcodcadastro AND tipodocumento = tipo LIMIT 1);
			END;
		\$BODY\$
		  LANGUAGE 'plpgsql' VOLATILE
		");

$sqlInsert = (boolean) criaTabelas("
		CREATE OR REPLACE FUNCTION {$obQuery->getSchema('retornaIe(ptipocadastro smallint, pcodcadastro integer)')}
		  RETURNS CHARACTER VARYING(50) AS
		\$BODY\$
			DECLARE
				tipo smallint := 4;
			BEGIN

				RETURN (SELECT numerodocumento FROM {$obQuery->getSchema('documentos')} WHERE codcadastro = pcodcadastro AND tipodocumento = tipo LIMIT 1);
			END;
		\$BODY\$
		  LANGUAGE 'plpgsql' VOLATILE
		");

$sqlInsert = (boolean) criaTabelas("
		CREATE INDEX ix_cadastros_codindicacao
		ON {$obQuery->getSchema($nomeTabela)}  (codindicacao);
		");

$sqlInsert = (boolean) criaTabelas("
		CREATE INDEX ix_cadastros_codprofissao
		ON {$obQuery->getSchema($nomeTabela)}  (codprofissao);
		");

$sqlInsert = (boolean) criaTabelas("
		CREATE INDEX ix_cadastros_codlojacadastro
		ON {$obQuery->getSchema($nomeTabela)} (codlojacadastro);
		");

$sqlInsert = (boolean) criaTabelas("
		CREATE INDEX ix_cadastros_nome
		ON {$obQuery->getSchema($nomeTabela)} (nome);
		");

$sqlInsert = (boolean) criaTabelas("
		CREATE INDEX ix_cadastros_codrelacaocontato
		ON {$obQuery->getSchema($nomeTabela)} (codrelacaocontato);
		");

$sqlInsert = (boolean) criaTabelas("
		CREATE INDEX ix_cadastros_tipopessoa
		ON {$obQuery->getSchema($nomeTabela)} (tipopessoa);
		");

$sqlInsert = (boolean) criaTabelas("
		CREATE INDEX ix_cadastros_datanascimento
		ON {$obQuery->getSchema($nomeTabela)} (datanascimento);
		");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN inativar BOOLEAN NOT NULL DEFAULT false
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN usuario CHARACTER VARYING(100) NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN senha CHARACTER VARYING(100) NULL
	");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN confirmacao BOOLEAN NULL DEFAULT false
    ");

/**
 * a Origem pode ser:
 * 1 = Sequence
 * 2 = API
 */
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN origem SMALLINT DEFAULT 2
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN hash  CHARACTER VARYING NULL
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN estrangeiro BOOLEAN NULL DEFAULT false
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codplano INTEGER NULL
");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "planos", "codplano", "codplano", "RESTRICT", "RESTRICT", $obQuery);

sqlExecute(" UPDATE {$obQuery->getSchema($nomeTabela)} SET hash=(codcadastro||CAST(current_date AS CHARACTER VARYING)) WHERE hash IS NULL");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codfornecedor INTEGER NULL
");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codfornecedor", "codfornecedor", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN codtransportadora INTEGER NULL ");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codfornecedor", "codtransportadora", "RESTRICT", "RESTRICT", $obQuery);

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codvendedor INTEGER NULL
");

$sqlInsert = (boolean) createReferencesConstraitsPG($nomeTabela, "fornecedores", "codfornecedor", "codvendedor", "RESTRICT", "RESTRICT", $obQuery);

// id curto
$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN shortid CHARACTER VARYING(50) NULL
");

$sqlInsert = (boolean) criaTabelas("
	CREATE OR REPLACE FUNCTION {$obQuery->getSchema('retornaPassaporte(pcodcadastro integer)')}
	RETURNS CHARACTER VARYING(50) AS
	\$BODY\$
			DECLARE
				tipo smallint := 7;
			BEGIN
				RETURN (SELECT numerodocumento FROM {$obQuery->getSchema('documentos')}
				WHERE codcadastro = pcodcadastro AND tipodocumento = tipo
				LIMIT 1);
			END;
		\$BODY\$
		  LANGUAGE 'plpgsql' VOLATILE
		");
//
// Texto Justificativa Inativado
//
$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD COLUMN motivoinativacao TEXT NULL
	");

$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN creditofinanceiro DOUBLE PRECISION NOT NULL DEFAULT 0 ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN margemdesconto DOUBLE PRECISION NULL DEFAULT 0 ");
$sqlInsert = (boolean) criaTabelas(" ALTER TABLE {$obQuery->getSchema($nomeTabela)} ADD COLUMN tagscadastros CHARACTER VARYING NULL");