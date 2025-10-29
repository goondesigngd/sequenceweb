<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'projetos';
$campoChave = 'codprojeto';

$sqlInsert = (boolean) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 			INTEGER NOT NULL PRIMARY KEY,
			codcliente	 			INTEGER NULL,
			codindicacao  			INTEGER NULL,
			codclassificacaoprojeto INTEGER NULL,
			codendereco				INTEGER NULL,
			codloja					INTEGER NULL,
			datainclusao			DATE NULL,
			datacancelamento		DATE NULL,
			cancelado				BOOLEAN NULL DEFAULT false,
			descricao				TEXT NULL,
			reciclar				BOOLEAN NOT NULL DEFAULT true
			)
			WITH (
			  OIDS=FALSE
			);
			ALTER TABLE {$obQuery->getSchema($nomeTabela)} OWNER TO $bancoUso;
		");

$sqlInsert = (boolean) createIncrementFunctionPG($nomeTabela, $campoChave, $obQuery);
$sqlInsert = (boolean) createIncrementTriggerPG($nomeTabela, $obQuery);

//     TRIGGERS QUE CONTROLAM AS TABELAS VINCULADAS
// $sqlInsert = ( boolean ) criaTabelas("
//             CREATE OR REPLACE FUNCTION {$obQuery->getSchema('monitora_tabelas_projetos')}
//               RETURNS trigger AS
//             \$BODY\$
//             BEGIN

//                 DELETE FROM {$obQuery->getSchema("ambientesprojetos")}  WHERE codprojeto     = OLD.codprojeto;
//                 DELETE FROM {$obQuery->getSchema("produtosprojetos")}     WHERE codprojeto      = OLD.codprojeto;
//                 DELETE FROM {$obQuery->getSchema("orcamentos")}         WHERE codprojeto      = OLD.codprojeto;
//                 DELETE FROM {$obQuery->getSchema("envolvidosprojetos")} WHERE codprojeto      = OLD.codprojeto;
//                 DELETE FROM {$obQuery->getSchema("contratos")}             WHERE codprojeto      = OLD.codprojeto;
//                 RETURN OLD;
//             END;
//             \$BODY\$
//               LANGUAGE 'plpgsql' VOLATILE
//               COST 100;
//     ");

$sqlInsert = (boolean) criaTabelas("
			CREATE TRIGGER tr_monitora
			BEFORE DELETE
			ON {$obQuery->getSchema($nomeTabela)}
			FOR EACH ROW
			EXECUTE PROCEDURE {$obQuery->getSchema('monitora_tabelas_' . $nomeTabela . '()')};
	");

//     TRIGGERS QUE CONTROLAM AS TABELAS VINCULADAS
$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN valortotalambientes DOUBLE PRECISION NULL
	");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN valortotalprodutos DOUBLE PRECISION NULL
	");

// ATUALIZA VALOR DO PROJETO, QUANDO PRODUTOS OU AMBIENTE SAO ALTERADOS;
$sqlInsert = (boolean) criaTabelas("
			CREATE OR REPLACE FUNCTION {$obQuery->getSchema('atualiza_valor_projetos()')}
			  RETURNS trigger AS
				\$BODY\$

						DECLARE
							valortotal DOUBLE PRECISION;
						BEGIN
							
							valortotal := 0;

							valortotal := (SELECT SUM(valortotalcomdesconto) 
									FROM {$obQuery->getSchema('ambientesprojetos')} WHERE codprojeto = NEW.codprojeto );

							UPDATE {$obQuery->getSchema('projetos')} SET valortotalambientes = valortotal  WHERE codprojeto = NEW.codprojeto;

							valortotal := 0;

							valortotal := (SELECT SUM(valortotalcomdesconto) 
									FROM {$obQuery->getSchema('produtosprojetos')} WHERE codprojeto = NEW.codprojeto );

							UPDATE {$obQuery->getSchema('projetos')} SET valortotalprodutos = valortotal  WHERE codprojeto = NEW.codprojeto;

							RETURN NEW;
						END;
				\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;
	");

// $sqlInsert = ( boolean ) criaTabelas("
//             CREATE TRIGGER {$obQuery->getSchema('tr_atualizavalorprojeto')}
//               AFTER UPDATE
//               ON {$obQuery->getSchema('ambientesprojetos')}
//               FOR EACH ROW
//               EXECUTE PROCEDURE {$obQuery->getSchema('atualiza_valor_projetos()')};
//     ");


$sqlInsert = (boolean) criaTabelas("
            CREATE TRIGGER tr_atualizavalorprojeto
              AFTER UPDATE
              ON {$obQuery->getSchema('produtosprojetos')}
              FOR EACH ROW
              EXECUTE PROCEDURE {$obQuery->getSchema('atualiza_valor_projetos()')};
    ");

$sqlInsert = (boolean) criaTabelas("
			ALTER TABLE {$obQuery->getSchema($nomeTabela)}
			ADD COLUMN potencial SMALLINT NULL
	");

// $sqlInsert = ( boolean ) criaTabelas("
//             DROP TRIGGER tr_monitora ON {$obQuery->getSchema('projetos')};
//     ");

// $sqlInsert = ( boolean ) criaTabelas("
//             CREATE TRIGGER {$obQuery->getSchema('tr_monitora')}
//             AFTER DELETE
//             ON {$obQuery->getSchema($nomeTabela)}
//             FOR EACH ROW
//             EXECUTE PROCEDURE {$obQuery->getSchema('monitora_tabelas_'.$nomeTabela.'()')};
//     ");

//CRIA OS TYPE PARA QUE SEJAM USADO NA FOLHA DE MEDIDA.
// ESTE TYPE RETORNA UMA TABELA COM INFORMACOES PARA QUE POSSAM SER CRIADAS AS LINHAS PONTILHADAS
// DA FOLHA DE MEDIDA.
// $sqlInsert = ( boolean ) criaTabelas("
//             CREATE TYPE {$obQuery->getSchema('tp_folha_medida')} AS (
//               codprojeto     INTEGER,
//               ambiente         CHARACTER VARYING,
//               cliente         CHARACTER VARYING,
//               fone             CHARACTER VARYING,
//               celular         CHARACTER VARYING,
//               endereco         CHARACTER VARYING,
//               complemento     CHARACTER VARYING,
//               bairro         CHARACTER VARYING,
//               cidade         CHARACTER VARYING,
//               responsavel     CHARACTER VARYING
//             );
//     ");

// ESTE FUNCAO USA O TYPE ACIMA, E RETORNA O TYPE A CIMA TAMBÉM, PARA QUE SAJA CRIADA UMA TABELA DINÂMICAMENTE.
// $sqlInsert = ( boolean ) criaTabelas("
//                 CREATE OR REPLACE FUNCTION  {$obQuery->getSchema('f_folha_medida')} (
//                   totallinhas integer,
//                   codprojeto integer,
//                   codambienteprojeto integer
//                 )RETURNS SETOF {$obQuery->getSchema('tp_folha_medida')} AS
//                 \$BODY\$

//                 DECLARE

//                   tp tp_folha_medida;

//                   linha integer;

//                   ambiente character varying := (select descricaoauxiliar from ambientesprojetos ap
//                                     where ap.codprojeto = codprojeto
//                                     AND ap.codambienteprojeto = codambienteprojeto
//                                     LIMIT 1);

//                   cliente character varying := (SELECT nome FROM projetos p LEFT JOIN cadastros c ON c.codcadastro = p.codcliente
//                                     WHERE p.codprojeto = codprojeto
//                                     LIMIT 1);

//                   endereco character varying := (SELECT (endereco||', '||numero ) FROM projetos p
//                                 LEFT JOIN cadastros c ON c.codcadastro = p.codcliente
//                                 LEFT JOIN enderecos e ON e.codendereco = p.codendereco
//                                 WHERE p.codprojeto = codprojeto LIMIT 1);

//                   bairro character varying := (SELECT ( SELECT descricao FROM bairros WHERE codbairro = e.codbairro ) FROM projetos p
//                                 LEFT JOIN cadastros c ON c.codcadastro = p.codcliente
//                                 LEFT JOIN enderecos e ON e.codendereco = p.codendereco
//                                 WHERE p.codprojeto = codprojeto LIMIT 1 );

//                   cidade character varying := (SELECT ( SELECT descricao FROM cidades WHERE codcidade = e.codcidade ) FROM projetos p
//                                 LEFT JOIN cadastros c ON c.codcadastro = p.codcliente
//                                 LEFT JOIN enderecos e ON e.codendereco = p.codendereco
//                                 WHERE p.codprojeto = codprojeto LIMIT 1 );

//                   complemento character varying := (SELECT complemento FROM projetos p
//                                 LEFT JOIN cadastros c ON c.codcadastro = p.codcliente
//                                 LEFT JOIN enderecos e ON e.codendereco = p.codendereco
//                                 WHERE p.codprojeto = codprojeto LIMIT 1 );

//                   responsavel character varying := (SELECT  (SELECT razao FROM fornecedores WHERE codfornecedor = ep.codcolaborador) FROM projetos p
//                                 LEFT JOIN envolvidosprojetos ep ON ep.codprojeto = p.codprojeto
//                                 WHERE ep.responsavel = true
//                                 AND p.codprojeto = codprojeto
//                                 LIMIT 1);

//                   fone character varying := (SELECT ( SELECT telefone FROM formascontatos WHERE codcadastro = c.codcadastro ) FROM projetos p
//                                 LEFT JOIN cadastros c ON c.codcadastro = p.codcliente
//                                 WHERE p.codprojeto = codprojeto LIMIT 1 );

//                   celular character varying := (SELECT ( SELECT celular FROM formascontatos WHERE codcadastro = c.codcadastro ) FROM projetos p
//                                 LEFT JOIN cadastros c ON c.codcadastro = p.codcliente
//                                 WHERE p.codprojeto = codprojeto LIMIT 1 );

//                 BEGIN
//                   linha = 0;
//                   LOOP
//                     IF linha < totallinhas THEN
//                       tp.codprojeto     = codprojeto;
//                       tp.ambiente     = ambiente;
//                       tp.cliente     = cliente;
//                       tp.endereco     = endereco;
//                       tp.bairro     = bairro;
//                       tp.cidade     = cidade;
//                       tp.complemento     = complemento;
//                       tp.responsavel    = responsavel;
//                       tp.fone        = fone;
//                       tp.celular    = celular;

//                       linha = linha +1;
//                       return next tp;
//                     ELSE
//                       exit;
//                     END if;
//                   END loop;
//                 END;
//                 \$BODY\$
//                   LANGUAGE 'plpgsql' VOLATILE
//                   COST 100
//                   ROWS 1000;
//     ");

// $sqlInsert = ( boolean ) criaTabelas("
//         ALTER TABLE {$obQuery->getSchema($nomeTabela)}
//         ADD CONSTRAINT projetos_codcadastro_fkey FOREIGN KEY (codcliente)
//         REFERENCES {$obQuery->getSchema('cadastros')}  (codcadastro) MATCH SIMPLE
//         ON UPDATE RESTRICT ON DELETE RESTRICT
//     ");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT projetos_codclassificacaoprojeto_fkey FOREIGN KEY (codclassificacaoprojeto)
		REFERENCES {$obQuery->getSchema('classificacoesprojetos')} (codclassificacaoprojeto) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

$sqlInsert = (boolean) criaTabelas("
		ALTER TABLE {$obQuery->getSchema($nomeTabela)}
		ADD CONSTRAINT projetos_codendereco_fkey FOREIGN KEY (codendereco)
		REFERENCES {$obQuery->getSchema('enderecos')} (codendereco) MATCH SIMPLE
		ON UPDATE RESTRICT ON DELETE RESTRICT
	");

// $sqlInsert = ( boolean ) criaTabelas("
//             ALTER TABLE {$obQuery->getSchema($nomeTabela)}
//             ADD COLUMN aberto BOOLEAN NOT NULL DEFAULT TRUE;
//     ");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN titulo CHARACTER VARYING NULL
");

$sqlInsert = (boolean) criaTabelas("
            ALTER TABLE {$obQuery->getSchema($nomeTabela)}
            ADD COLUMN codorcamentovenda INTEGER NULL
    ");
