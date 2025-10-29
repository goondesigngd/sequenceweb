<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$nomeTabela = 'planocontas';
$campoChave = 'codplanoconta';

$sqlCriaTabela = false;

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			contasuperior 	SMALLINT NULL,
			codigocontabil	CHARACTER VARYING(50) NULL,
			movimento		SMALLINT NULL,
			tipoconta		SMALLINT NULL,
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
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1024, 2, '2.1.3', 2, 1, 'Uniformes', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1025, 2, '2.1.4', 2, 1, 'Energia Elétrica', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1026, 2, '2.1.5', 2, 1, 'agua', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1027, 3, '3', 2, 4, 'Imobilizados', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1028, 3, '3.1', 2, 4, 'Investimentos', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1029, 3, '3.1.1', 2, 4, 'Show Room', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1030, 3, '3.1.2', 2, 4, 'Patrimonios', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1031, 3, '3.1.2.1', 2, 4, 'Carro', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1032, 3, '3.1.2.2', 2, 4, 'Imoveis', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1034, 4, '4.1', 1, 3, 'Caixa Loja', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1000, 1, '1', 1, 2, 'Receitas', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1001, 1, '1.1', 1, 2, 'Vendas  a Prazo', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1002, 1, '1.1.1', 1, 2, 'Vendas no Cartao', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1003, 1, '1.1.2', 1, 2, 'Vendas no Cheque', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1004, 1, '1.1.3', 1, 2, 'Vendas no Boleto', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1005, 1, '1.1.4', 1, 2, 'Financiamentos', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1006, 1, '1.2', 1, 2, 'Vendas a Vista', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1007, 1, '1.2.1', 1, 2, 'Vendas no Cartao', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1008, 1, '1.2.2', 1, 2, 'Cheque a vista', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1009, 1, '1.2.3', 1, 2, 'Depositos Bancarios', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1010, 2, '2', 2, 1, 'Despesas', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1011, 2, '2.1', 2, 1, 'Administrativo', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1012, 2, '2.2', 2, 1, 'Montagens', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1013, 2, '2.1.1', 2, 1, 'Impostos', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1014, 2, '2.1.1.1', 2, 1, 'INSS', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1015, 2, '2.1.1.2', 2, 1, 'FGTS', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1016, 2, '2.1.1.3', 2, 1, 'ICMS', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1017, 2, '2.1.1.4', 2, 1, 'PIS', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1018, 2, '2.1.1.5', 2, 1, 'COFINS', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1019, 2, '2.1.2', 2, 1, 'Folha de Pagamento', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1020, 2, '2.1.2.1', 2, 1, 'Salarios', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1021, 2, '2.1.2.2', 2, 1, 'Comissoes', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1022, 2, '2.2.1', 2, 1, 'Ferramentas', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1023, 2, '2.2.2', 2, 1, 'Material de Instalacoes', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1036, 4, '4.3', 1, 3, 'Caixa Economica Federal', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1035, 4, '4.2', 1, 3, 'Banco do Brasil', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1033, 4, '4', 1, 3, 'Caixas e Bancos', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1037, 4, '4.2.1', 1, 3, 'Conta 0000001', false, false);
			INSERT INTO {$obQuery->getSchema($nomeTabela)}  (codplanoconta, contasuperior, codigocontabil, movimento, tipoconta, descricao, inativar, reciclar) VALUES (1038, 4, '4.2.2', 1, 3, 'Conta 0000002', false, false);
		");
}

$sqlInsert = ( boolean ) criaTabelas("			
			CREATE OR REPLACE FUNCTION {$obQuery->getSchema('identacao_planocontas(codigo integer)')}
			  RETURNS character varying AS
			\$BODY\$
			DECLARE 
				
			BEGIN
					RETURN (SELECT (codigocontabil||repeat(' . ',length(codigocontabil))||descricao) FROM {$obQuery->getSchema('planocontas')}
					WHERE reciclar = false
					AND codplanoconta = codigo );
			END;
			\$BODY\$
			  LANGUAGE 'plpgsql' VOLATILE
			  COST 100;	
		");
