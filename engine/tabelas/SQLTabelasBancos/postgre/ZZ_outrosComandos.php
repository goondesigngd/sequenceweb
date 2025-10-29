<?php

//#################################################################
//#################################################################
//####### TRIGGERS E FUNCOES GERAIS NAO VINCULADAS A UMA SÓ TABELA
//#################################################################
//#################################################################

// ANULA OS CAMPOS QUE POSSAM TER UM VALOR ZERADO, FUTURAMENTE PODE SER EXCLUIDO.
// POR PADRAO OS CAMPOS DE REFERENCIA VAO VIR NULOS
$sqlInsert = (boolean) criaTabelas(" CREATE SCHEMA " . ConexaoPadrao::getSchema() . " AUTHORIZATION " . ConexaoPadrao::getLoginRoleUso() . "; ");

$sqlInsert = (boolean) criaTabelas(" CREATE LANGUAGE plpgsql; ");

// CRIA VEW DE FLUXO DFE CAIXA
$sqlInsert = (boolean) criaTabelas(" DROP VIEW {$obQuery->getSchema('fluxo_caixa')} ");

// CRIA VEW DE FLUXO DFE CAIXA
$sqlInsert = (boolean) criaTabelas(" DROP VIEW {$obQuery->getSchema('movimentos_caixa')} ");

// EXCLUIR  FUNCAO FLUXO DE CAIXA PARA ACRESCENTAR O CAMPO CODIGOCONTABIO
$sqlInsert = (boolean) criaTabelas(" DROP FUNCTION {$obQuery->getSchema('fluxo_caixa')}(integer, integer, integer); ");

// EXCLUIR O TYPE;
$sqlInsert = (boolean) criaTabelas(" DROP TYPE {$obQuery->getSchema('tp_fluxo_caixa')}; ");

// CRIAR TYPE NOVAMENTE PARA CONTER O CAMPO CODIGO CONTABIL
$sqlInsert = (boolean) criaTabelas("
create type {$obQuery->getSchema('tp_fluxo_caixa')} AS (
     codplanoconta integer,
     codigocontabil character varying(50),
     descricaoconta character varying(150),
     saldoanterior double precision,
     mes1 double precision,
     mes2 double precision,
     mes3 double precision,
     mes4 double precision,
     mes5 double precision,
     mes6 double precision,
     mes7 double precision,
     mes8 double precision,
     mes9 double precision,
     mes10 double precision,
     mes11 double precision,
     mes12 double precision,
     acumulado double precision); ");

// CRIAR TYPE NOVAMENTE PARA CONTER O CAMPO CODIGO CONTABIL
$sqlInsert = (boolean) criaTabelas("
create type {$obQuery->getSchema('tp_fluxo_caixa_hor_forn_cli')} AS (
     codforncli integer,
     descricaoforncli character varying(150),
     saldoanterior double precision,
     mes1 double precision,
     mes2 double precision,
     mes3 double precision,
     mes4 double precision,
     mes5 double precision,
     mes6 double precision,
     mes7 double precision,
     mes8 double precision,
     mes9 double precision,
     mes10 double precision,
     mes11 double precision,
     mes12 double precision,
     acumulado double precision); ");

// CRIA VEW DE FLUXO DE CAIXA
$sqlInsert = (boolean) criaTabelas("
		CREATE OR REPLACE VIEW {$obQuery->getSchema('fluxo_caixa')} AS
         SELECT cr.codcontareceber,
         ( SELECT cad.nome
                   FROM {$obQuery->getSchema('cadastros')} cad
                  WHERE cad.codcadastro = cr.codcliente) AS pessoa,
                  cr.valorconta AS entradas,
                  NULL AS saidas,
                  cr.emissao,
                  cr.vencimento,
                  ( SELECT pc.descricao
                   FROM {$obQuery->getSchema('planocontas')} pc
                  WHERE pc.codplanoconta = cr.codplanoconta) AS planocontas,
                  (cr.documento||'/'||cast(cr.parcela as character varying)) AS documento,
                  1 AS tipoconta,
                  cr.codloja
           FROM {$obQuery->getSchema('contasreceber')} cr
          WHERE cr.reciclar = false
          AND cr.posicao = 1
UNION
         SELECT cp.codcontapagar AS codcontareceber, ( SELECT cad.razao
                   FROM {$obQuery->getSchema('fornecedores')} cad
                  WHERE cad.codfornecedor = cp.codfornecedor) ,
                  NULL AS entradas,
                  cp.valorconta*(-1) AS saidas,
                  cp.emissao,
                  cp.vencimento,
                  ( SELECT pc.descricao
                   FROM {$obQuery->getSchema('planocontas')} pc
                  WHERE pc.codplanoconta = cp.codplanoconta),
                  (cp.documento||'/'||cast(cp.parcela as character varying)),
                  2,
                  cp.codloja
           FROM {$obQuery->getSchema('contaspagar')} cp
          WHERE cp.reciclar = false
		  AND cp.posicao = 1
		  ORDER BY vencimento ASC;
	");

// CRIA VIEW MOVIMENTO DE CAIXAS
$sqlInsert = (boolean) criaTabelas("
		CREATE OR REPLACE VIEW {$obQuery->getSchema('movimentos_caixa')} AS
			SELECT
			l.codplanocontacredito as codplanoconta,
			(select descricao FROM {$obQuery->getSchema('planocontas')} WHERE codplanoconta = l.codplanocontacredito ),
			l.datalancamento,
			l.valor
			FROM {$obQuery->getSchema('lancamentos')} l
			WHERE l.modulo = 1
		UNION (
			SELECT
			l.codplanocontadebito,
			(select descricao FROM {$obQuery->getSchema('planocontas')} WHERE codplanoconta = l.codplanocontadebito ),
			l.datalancamento,
			l.valor*(-1)
			FROM {$obQuery->getSchema('lancamentos')} l
			WHERE l.modulo = 2
			);
	");

// CRIA VEW DE PLANO DE CONTAS
$sqlInsert = (boolean) criaTabelas("
		CREATE OR REPLACE VIEW {$obQuery->getSchema('V_PLANOCONTAS')} AS
        	SELECT {$obQuery->getSchema('identacao_planocontas(codplanoconta)')} AS identacao,
        	*
        	FROM {$obQuery->getSchema('planocontas')}
	");

// CRIA VEW DE ORDENS DE SERVIÇOS
$sqlInsert = (boolean) criaTabelas("
		CREATE OR REPLACE VIEW {$obQuery->getSchema('V_ORDENSSERVICOS')} AS

			SELECT p.* ,
			(SELECT SUM(valortotalcomdesconto) FROM {$obQuery->getSchema('produtosordemservicos')} WHERE reciclar = false AND codordemservico = p.codordemservico) AS valortotalitens,
	 		(SELECT razao FROM {$obQuery->getSchema('lojas')} WHERE codloja = p.codloja AND reciclar = false  LIMIT 1) AS loja,
	 		coalesce((SELECT nome FROM {$obQuery->getSchema('cadastros')} WHERE codcadastro = p.codcliente AND reciclar = false LIMIT 1) ,'Cons. Final - PDV') AS cliente
			FROM {$obQuery->getSchema('ordemservicos')} p
			WHERE reciclar = false

	");

// CRIA VEW DE PRODUTOS COLABORADORES
$sqlInsert = (boolean) criaTabelas("
		CREATE OR REPLACE VIEW {$obQuery->getSchema('V_PRODUTOSCOLABORADORES')} AS
			SELECT pc.*,
			(SELECT razao FROM {$obQuery->getSchema('fornecedores')} WHERE codfornecedor = pc.codfornecedor AND reciclar = false  LIMIT 1) AS razao,
			false AS inativar
			FROM {$obQuery->getSchema('produtoscolaboradores')} pc
			WHERE pc.reciclar = false
	");

// CRIA VEW DE ENDEREÇOS PARA BUSCA
$sqlInsert = (boolean) criaTabelas("
		CREATE OR REPLACE VIEW {$obQuery->getSchema('V_ENDERECOS')} AS
		SELECT
		(SELECT descricao FROM {$obQuery->getSchema('bairros')}  WHERE codbairro = e.codbairro) AS bairro,
		(SELECT descricao FROM {$obQuery->getSchema('cidades')}  WHERE codcidade = e.codcidade) AS cidade,
		(SELECT descricao FROM {$obQuery->getSchema('estados')}  WHERE codestado = e.codestado) AS estado,
		(SELECT descricao FROM {$obQuery->getSchema('paises')}  WHERE codpais = e.codpais) AS pais,
		e.*
		FROM
		{$obQuery->getSchema('enderecos')} e

	");

// CRIA VEW DE ENDEREÇOS PARA BUSCA
$sqlInsert = (boolean) criaTabelas("
		CREATE OR REPLACE VIEW {$obQuery->getSchema('V_CADASTROS')} AS
		SELECT
		c.*,
		(SELECT subform.telefone FROM {$obQuery->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.telefone is not null LIMIT 1) AS telefone,
		(SELECT subform.celular FROM {$obQuery->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.celular is not null LIMIT 1) AS celular,
		(SELECT subform.email FROM {$obQuery->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.email is not null LIMIT 1) AS email,
		(SELECT subform.emailnfe FROM {$obQuery->getSchema('formascontatos')} subform WHERE subform.codcadastro = c.codcadastro AND  subform.emailnfe is not null LIMIT 1) AS emailnfe,
		{$obQuery->getSchema('retornaCpfCnpj(c.tipopessoa,c.codcadastro)')} as cpf,
		{$obQuery->getSchema('retornaRgIe(c.tipopessoa,c.codcadastro)')}  as rg

		FROM {$obQuery->getSchema('cadastros')} c
		WHERE c.reciclar = false

	");

// CRIA VEW DE GRUPO DE PRODUTOS
$sqlInsert = (boolean) criaTabelas("
		CREATE OR REPLACE VIEW {$obQuery->getSchema('V_GRUPOPRODUTOS2')} AS

		SELECT
		(SELECT codloja FROM {$obQuery->getSchema("grupoprodutos1")} WHERE gp2.codgruposuperior = codgrupo1 ) AS codlojagrupo1,
		(SELECT descricao FROM {$obQuery->getSchema("grupoprodutos1")} WHERE gp2.codgruposuperior = codgrupo1 ) AS desc1,
		*
		FROM {$obQuery->getSchema("grupoprodutos2")} gp2
		WHERE reciclar = false
		ORDER BY desc1 ASC, descricao ASC

");

// CRIA VEW DE GRUPO DE PRODUTOS
$sqlInsert = (boolean) criaTabelas("
		CREATE OR REPLACE VIEW {$obQuery->getSchema('V_GRUPOPRODUTOS3')} AS

		SELECT
		(
			SELECT max(gp1.descricao) as descricao  FROM {$obQuery->getSchema("grupoprodutos1")} gp1
			WHERE gp1.codgrupo1 = (SELECT max(gp2.codgruposuperior) FROM {$obQuery->getSchema("grupoprodutos2")} gp2
									WHERE gp3.codgruposuperior = gp2.codgrupo2 )
		) || ' > '||

		(SELECT descricao FROM {$obQuery->getSchema("grupoprodutos2")} gp2 WHERE gp3.codgruposuperior = gp2.codgrupo2 )

		AS desc1,

		* FROM {$obQuery->getSchema("grupoprodutos3")} gp3
		 WHERE reciclar = false
		ORDER BY gp3.codgruposuperior ASC, gp3.codgrupo3 ASC
");

// CRIA VEW DE GRUPO DE PRODUTOS
$sqlInsert = (boolean) criaTabelas("
		CREATE OR REPLACE VIEW {$obQuery->getSchema('V_GRUPOPRODUTOS4')} AS

		SELECT
		(SELECT descricao FROM {$obQuery->getSchema("grupoprodutos3")} WHERE gp4.codgruposuperior = codgrupo3 ) AS desc1,
		*
		FROM {$obQuery->getSchema("grupoprodutos4")} gp4
		WHERE gp4.reciclar = false AND gp4.inativar = false
		ORDER BY gp4.descricao ASC

");

$sqlInsert = (boolean) criaTabelas(" DROP VIEW {$obQuery->getSchema('dre_competencia')} ");

// CRIA VEW DE FLUXO DFE CAIXA
$sqlInsert = (boolean) criaTabelas("
	CREATE OR REPLACE VIEW {$obQuery->getSchema('dre_competencia')} AS
	         SELECT
	         pc.codigocontabil,
	         pc.descricao,
	         cr.codplanoconta,
	         cr.valorconta,
			 cr.valorsaldo,
	         cr.emissao,
	         cr.vencimento,
	         cr.pagamento,
	         cr.posicao,
	         cr.codloja,
	         1 AS tipoconta
	         FROM {$obQuery->getSchema('contasreceber')} cr
		 	JOIN {$obQuery->getSchema('planocontas')} pc ON cr.codplanoconta = pc.codplanoconta
			 WHERE pc.tipoconta in (1,2,4)
			 AND pc.inativar = false
		UNION
	         SELECT
	         pc.codigocontabil,
	         pc.descricao,
	         cp.codplanoconta,
	         cp.valorconta*(-1),
			 cp.valorsaldo*(-1),
	         cp.emissao,
	         cp.vencimento,
	         cp.pagamento,
	         cp.posicao,
	         cp.codloja,
	         2 AS tipoconta
	         FROM {$obQuery->getSchema('contaspagar')} cp
			JOIN {$obQuery->getSchema('planocontas')} pc ON cp.codplanoconta = pc.codplanoconta
			WHERE pc.tipoconta in (1,2,4)
			AND pc.inativar = false;
");

// CRIA VEW DE AGENDAS
//-- TABELA DE AGENDAMENTOS 1º SELECT SERÁ PARA AGENDAMENTOS GERAIS.
//-- TABELA DE AGENDAMENTOS 2º SELECT SERÁ PARA AGENDAMENTO DE PROJETOS.
//-- TABELA DE AGENDAMENTOS 3º SELECT SERÁ PARA AGENDAMENTO DE CONTRATOS.
$sqlInsert = (boolean) criaTabelas("

CREATE OR REPLACE VIEW {$obQuery->getSchema('v_agendas')} AS
		(SELECT
		a.codagenda,
		a.codmodulo,
		a.codcolaborador,
		a.datacadastro,
		a.dataagenda,
		a.hora,
		a.tipoagenda,
		a.situacao,
		a.descricao,
		a.reciclar,
		a.modulo, NULL AS nome,
		( SELECT f.razao
		  FROM {$obQuery->getSchema('fornecedores')} f
		  WHERE f.codfornecedor = a.codcolaborador) AS razao,
		  0 AS codloja,
		  0 AS codcadastro
		FROM {$obQuery->getSchema('agendas')} a
		WHERE a.reciclar = false AND a.modulo = 6

		UNION

		SELECT
		a.codagenda,
		a.codmodulo,
		a.codcolaborador,
		a.datacadastro,
		a.dataagenda,
		a.hora,
		a.tipoagenda,
		a.situacao,
		a.descricao,
		a.reciclar,
		a.modulo,
		( SELECT cad.nome
		FROM {$obQuery->getSchema('cadastros')} cad
		WHERE cad.codcadastro = p.codcliente) AS nome, ( SELECT f.razao
		FROM {$obQuery->getSchema('fornecedores')} f
		WHERE f.codfornecedor = a.codcolaborador) AS razao,
		p.codloja,
		p.codcliente AS codcadastro
		FROM {$obQuery->getSchema('agendas')} a
		LEFT JOIN {$obQuery->getSchema('projetos')} p ON p.codprojeto = a.codmodulo
		WHERE a.reciclar = false AND a.modulo = 1

		UNION

		SELECT
		a.codagenda,
		a.codmodulo,
		a.codcolaborador,
		a.datacadastro,
		a.dataagenda,
		a.hora,
		a.tipoagenda,
		a.situacao,
		a.descricao,
		a.reciclar,
		a.modulo,
		( SELECT cad.nome FROM {$obQuery->getSchema('cadastros')} cad
		  WHERE cad.codcadastro = c.codcliente) AS nome, ( SELECT f.razao
		  FROM {$obQuery->getSchema('fornecedores')} f
		  WHERE f.codfornecedor = a.codcolaborador) AS razao,
		  c.codloja,
		  c.codcliente AS codcadastro
		  FROM {$obQuery->getSchema('agendas')} a
		  LEFT JOIN {$obQuery->getSchema('contratos')} c ON c.codcontrato = a.codmodulo
		  WHERE a.reciclar = false AND a.modulo = 2

		UNION

		SELECT
		a.codagenda,
		a.codmodulo,
		a.codcolaborador,
		a.datacadastro,
		a.dataagenda,
		a.hora,
		a.tipoagenda,
		a.situacao,
		a.descricao,
		a.reciclar,
		a.modulo,
		cad.nome AS nome,
		( SELECT f.razao
		FROM {$obQuery->getSchema('fornecedores')} f
		WHERE f.codfornecedor = a.codcolaborador) AS razao,
		cad.codlojacadastro,
		cad.codcadastro
		FROM {$obQuery->getSchema('agendas')} a
		LEFT JOIN {$obQuery->getSchema('cadastros')} cad ON cad.codcadastro = a.codmodulo
		WHERE a.reciclar = false AND a.modulo = 7);
");

/*
$sqlInsert = ( boolean ) criaTabelas ( " drop type {$obQuery->getSchema('tp_fluxo_caixa')} ");

$sqlInsert = ( boolean ) criaTabelas ( "
create type {$obQuery->getSchema('tp_fluxo_caixa')} AS (
codplanoconta integer,
descricaoconta character varying,
saldoanterior double precision,
mes1 double precision,
mes2 double precision,
mes3 double precision,
mes4 double precision,
mes5 double precision,
mes6 double precision,
mes7 double precision,
mes8 double precision,
mes9 double precision,
mes10 double precision,
mes11 double precision,
mes12 double precision,
acumulado double precision
);
" ); */

$sqlInsert = (boolean) criaTabelas("
CREATE OR REPLACE FUNCTION {$obQuery->getSchema('fluxo_caixa')}(pi_mes_inicio integer, pi_ano_inicio integer, pi_codloja integer)
RETURNS SETOF {$obQuery->getSchema('tp_fluxo_caixa')} AS
\$BODY\$

DECLARE

	tp         		{$obQuery->getSchema('tp_fluxo_caixa')};
	v_lit_contas    RECORD;
	v_colunas    	SMALLINT := 14;
	v_mes_inicio    pi_mes_inicio%TYPE := pi_mes_inicio;
	v_ano_inicio    pi_ano_inicio%TYPE := pi_ano_inicio;
	v_date_select	date;
	v_saldoanterior {$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes1		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes2		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes3		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes4		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes5		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes6		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes7		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes8		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes9		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes10		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes11		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes12		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;

	v_tot_saldoanterior {$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;

	v_tot_mes1	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes2	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes3	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes4	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes5	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes6	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes7	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes8	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes9	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes10	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes11	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes12	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;

	v_soma_acumulado_cr {$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_soma_acumulado_cp {$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;

	v_lista_cr text;
	v_lista_cp text;

     BEGIN

	v_date_select := date(v_ano_inicio||'-'||v_mes_inicio||'-01');

	-- VERIFICA SE A LOJA FOI SELECIONADA
	IF(pi_codloja > 0) THEN
		-- FILTRA LOJA DO CONTAS A RECEBER.
		v_lista_cr := ' SELECT pl.codplanoconta, MAX(pl.descricao) as descricao, MAX(codigocontabil) as codigocontabil
			     FROM {$obQuery->getSchema('planocontas')} pl
			     INNER JOIN {$obQuery->getSchema('contasreceber')} cr ON cr.codplanoconta = pl.codplanoconta
			     WHERE cr.reciclar = false
			     AND cr.posicao = 1
			     AND cr.codloja = '||pi_codloja||'
			     GROUP BY pl.codplanoconta ';

		-- FILTRA LOJA DO CONTAS A PAGAR
		v_lista_cp := '(SELECT pl.codplanoconta, MAX(pl.descricao) as descricao, MAX(codigocontabil) as codigocontabil
			     FROM {$obQuery->getSchema('planocontas')} pl
			     INNER JOIN  {$obQuery->getSchema('contaspagar')} cp ON cp.codplanoconta = pl.codplanoconta
			     WHERE cp.posicao = 1
			     AND cp.codloja = '||pi_codloja||'
			     GROUP BY pl.codplanoconta) ';
         ELSE
		-- FILTRA LOJA DO CONTAS A RECEBER.
		v_lista_cr := ' SELECT pl.codplanoconta, MAX(pl.descricao) as descricao, MAX(codigocontabil) as codigocontabil
			     FROM {$obQuery->getSchema('planocontas')} pl
			     INNER JOIN {$obQuery->getSchema('contasreceber')} cr ON cr.codplanoconta = pl.codplanoconta
			     WHERE cr.reciclar = false
			     AND cr.posicao = 1
			     GROUP BY pl.codplanoconta ';

		-- FILTRA LOJA DO CONTAS A PAGAR.
		v_lista_cp := '(SELECT pl.codplanoconta, MAX(pl.descricao) as descricao, MAX(codigocontabil) as codigocontabil
			     FROM {$obQuery->getSchema('planocontas')} pl
			     INNER JOIN  {$obQuery->getSchema('contaspagar')} cp ON cp.codplanoconta = pl.codplanoconta
			     WHERE cp.posicao = 1
			     GROUP BY pl.codplanoconta) ';
         END IF;

		-- contas a receber
        FOR v_lit_contas in execute v_lista_cr LOOP

		tp.codplanoconta  := v_lit_contas.codplanoconta;
		tp.codigocontabil := v_lit_contas.codigocontabil;
		tp.descricaoconta := '    '||v_lit_contas.descricao;

		 SELECT coalesce(SUM(valorsaldo),0) into tp.saldoanterior FROM {$obQuery->getSchema('contasreceber')}
		 WHERE codplanoconta = v_lit_contas.codplanoconta
		 AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) <= CAST(EXTRACT(MONTH FROM v_date_select+interval '-1 month') AS SMALLINT)
		 AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  <= CAST(EXTRACT(YEAR FROM v_date_select+interval '-1 month') AS SMALLINT);
		 v_saldoanterior := v_saldoanterior+tp.saldoanterior;

             FOR i IN 1..12 LOOP

                     IF i=1 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes1 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '0 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '0 month') AS SMALLINT);
                         v_mes1 := v_mes1+tp.mes1;

                     ELSEIF i=2 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes2 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '1 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '1 month') AS SMALLINT);
                         v_mes2 := v_mes2+tp.mes2;

                     ELSEIF i=3 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes3 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '2 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '2 month') AS SMALLINT);
                         v_mes3 := v_mes3+tp.mes3;

                     ELSEIF i=4 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes4 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '3 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '3 month') AS SMALLINT);
                         v_mes4 := v_mes4+tp.mes4;

                     ELSEIF i=5 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes5 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '4 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '4 month') AS SMALLINT);
                         v_mes5 := v_mes5+tp.mes5;

                     ELSEIF i=6 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes6 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '5 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '5 month') AS SMALLINT);
                         v_mes6 := v_mes6+tp.mes6;

                     ELSEIF i=7 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes7 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '6 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '6 month') AS SMALLINT);
                         v_mes7 := v_mes7+tp.mes7;

                     ELSEIF i=8 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes8 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '7 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '7 month') AS SMALLINT);
                         v_mes8 := v_mes8+tp.mes8;

                     ELSEIF i=9 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes9 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '8 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '8 month') AS SMALLINT);
                         v_mes9 := v_mes9+tp.mes9;

                     ELSEIF i=10 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes10 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '9 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '9 month') AS SMALLINT);
                         v_mes10 := v_mes10+tp.mes10;

                     ELSEIF i=11 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes11 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '10 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '10 month') AS SMALLINT);
                         v_mes11 := v_mes11+tp.mes11;

                     ELSEIF i=12 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes12 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '11 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '11 month') AS SMALLINT);
                         v_mes12 := v_mes12+tp.mes12;

                     END IF;

			tp.acumulado := tp.saldoanterior+tp.mes1+tp.mes2+tp.mes3+tp.mes4+tp.mes5+tp.mes6+tp.mes7+tp.mes8+tp.mes9+tp.mes10+tp.mes11+tp.mes12;

             END LOOP;

             v_soma_acumulado_cr := (v_soma_acumulado_cr + tp.acumulado);

             return next tp;

         END LOOP;

		-- contas a pagar


		tp.codplanoconta  := null;
		tp.codigocontabil := '';
		tp.descricaoconta := 'TOTAL RECEITA';
		tp.saldoanterior  := v_saldoanterior;
		tp.mes1	:= v_mes1;
		tp.mes2	:= v_mes2;
		tp.mes3	:= v_mes3;
		tp.mes4	:= v_mes4;
		tp.mes5	:= v_mes5;
		tp.mes6	:= v_mes6;
		tp.mes7	:= v_mes7;
		tp.mes8	:= v_mes8;
		tp.mes9	:= v_mes9;
		tp.mes10 := v_mes10;
		tp.mes11 := v_mes11;
		tp.mes12 := v_mes12;
		tp.acumulado := v_soma_acumulado_cr;


		v_tot_mes1	:= v_mes1;
		v_tot_mes2	:= v_mes2;
		v_tot_mes3	:= v_mes3;
		v_tot_mes4	:= v_mes4;
		v_tot_mes5	:= v_mes5;
		v_tot_mes6	:= v_mes6;
		v_tot_mes7	:= v_mes7;
		v_tot_mes8	:= v_mes8;
		v_tot_mes9	:= v_mes9;
		v_tot_mes10	:= v_mes10;
		v_tot_mes11	:= v_mes11;
		v_tot_mes12	:= v_mes12;
		v_tot_saldoanterior := v_saldoanterior;
		return next tp;

		v_mes1	:= 0;
		v_mes2	:= 0;
		v_mes3	:= 0;
		v_mes4	:= 0;
		v_mes5	:= 0;
		v_mes6	:= 0;
		v_mes7	:= 0;
		v_mes8	:= 0;
		v_mes9	:= 0;
		v_mes10	:= 0;
		v_mes11	:= 0;
		v_mes12	:= 0;
		v_saldoanterior := 0;

        FOR v_lit_contas in  EXECUTE v_lista_cp LOOP

		tp.codplanoconta  := v_lit_contas.codplanoconta;
		tp.codigocontabil := v_lit_contas.codigocontabil;
		tp.descricaoconta := '    '||v_lit_contas.descricao;

		 SELECT coalesce(SUM(valorsaldo),0) into tp.saldoanterior FROM {$obQuery->getSchema('contaspagar')}
		 WHERE codplanoconta = v_lit_contas.codplanoconta
		 AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) <= CAST(EXTRACT(MONTH FROM v_date_select+interval '-1 month') AS SMALLINT)
		 AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  <= CAST(EXTRACT(YEAR FROM v_date_select+interval '-1 month') AS SMALLINT);
		 v_saldoanterior := v_saldoanterior+tp.saldoanterior;

             FOR i IN 1..12 LOOP

                     IF i=1 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes1 FROM {$obQuery->getSchema('contaspagar')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
			 AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '0 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '0 month') AS SMALLINT);
                         v_mes1 := v_mes1+tp.mes1;

                     ELSEIF i=2 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes2 FROM {$obQuery->getSchema('contaspagar')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '1 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '1 month') AS SMALLINT);
                         v_mes2 := v_mes2+tp.mes2;

                     ELSEIF i=3 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes3 FROM {$obQuery->getSchema('contaspagar')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '2 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '2 month') AS SMALLINT);
                         v_mes3 := v_mes3+tp.mes3;

                     ELSEIF i=4 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes4 FROM {$obQuery->getSchema('contaspagar')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '3 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '3 month') AS SMALLINT);
                         v_mes4 := v_mes4+tp.mes4;

                     ELSEIF i=5 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes5 FROM {$obQuery->getSchema('contaspagar')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '4 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '4 month') AS SMALLINT);
                         v_mes5 := v_mes5+tp.mes5;

                     ELSEIF i=6 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes6 FROM {$obQuery->getSchema('contaspagar')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '5 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '5 month') AS SMALLINT);
                         v_mes6 := v_mes6+tp.mes7;

                     ELSEIF i=7 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes7 FROM {$obQuery->getSchema('contaspagar')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '6 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '6 month') AS SMALLINT);
                         v_mes7 := v_mes7+tp.mes7;

                     ELSEIF i=8 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes8 FROM {$obQuery->getSchema('contaspagar')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '7 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '7 month') AS SMALLINT);
                         v_mes8 := v_mes8+tp.mes8;

                     ELSEIF i=9 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes9 FROM {$obQuery->getSchema('contaspagar')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '8 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '8 month') AS SMALLINT);
                         v_mes9 := v_mes9+tp.mes9;

                     ELSEIF i=10 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes10 FROM {$obQuery->getSchema('contaspagar')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '9 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '9 month') AS SMALLINT);
                         v_mes10 := v_mes10+tp.mes10;

                     ELSEIF i=11 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes11 FROM {$obQuery->getSchema('contaspagar')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '10 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '10 month') AS SMALLINT);
                         v_mes11 := v_mes11+tp.mes11;

                     ELSEIF i=12 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes12 FROM {$obQuery->getSchema('contaspagar')}
                         WHERE codplanoconta = v_lit_contas.codplanoconta
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '11 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '11 month') AS SMALLINT);
                         v_mes12 := v_mes12+tp.mes12;

                     END IF;

                     tp.acumulado := tp.saldoanterior+tp.mes1+tp.mes2+tp.mes3+tp.mes4+tp.mes5+tp.mes6+tp.mes7+tp.mes8+tp.mes9+tp.mes10+tp.mes11+tp.mes12;

             END LOOP;

             v_soma_acumulado_cp := (v_soma_acumulado_cp + tp.acumulado);

             return next tp;

         END LOOP;


	tp.codplanoconta  := null;
	tp.codigocontabil := '';
	tp.descricaoconta := 'TOTAL DESPESA';
	tp.saldoanterior := v_saldoanterior;
	tp.mes1	:= v_mes1;
	tp.mes2	:= v_mes2;
	tp.mes3	:= v_mes3;
	tp.mes4	:= v_mes4;
	tp.mes5	:= v_mes5;
	tp.mes6	:= v_mes6;
	tp.mes7	:= v_mes7;
	tp.mes8	:= v_mes8;
	tp.mes9	:= v_mes9;
	tp.mes10 := v_mes10;
	tp.mes11 := v_mes11;
	tp.mes12 := v_mes12;
	tp.acumulado := v_soma_acumulado_cp;
	return next tp;

	tp.codplanoconta  := null;
	tp.codigocontabil := '';
	tp.descricaoconta := 'SALDOS';
	tp.saldoanterior := (v_tot_saldoanterior - v_saldoanterior);
	tp.mes1	:= (v_tot_mes1 - v_mes1);
	tp.mes2	:= (v_tot_mes2 - v_mes2);
	tp.mes3	:= (v_tot_mes3 - v_mes3);
	tp.mes4	:= (v_tot_mes4 - v_mes4);
	tp.mes5	:= (v_tot_mes5 - v_mes5);
	tp.mes6	:= (v_tot_mes6 - v_mes6);
	tp.mes7	:= (v_tot_mes7 - v_mes7);
	tp.mes8	:= (v_tot_mes8 - v_mes8);
	tp.mes9	:= (v_tot_mes9 - v_mes9);
	tp.mes10 := (v_tot_mes10 - v_mes10);
	tp.mes11 := (v_tot_mes11 - v_mes11);
	tp.mes12 := (v_tot_mes12 - v_mes12);
	tp.acumulado := (v_soma_acumulado_cr - v_soma_acumulado_cp);
	return next tp;

    END;


\$BODY\$
  LANGUAGE plpgsql VOLATILE

");

// *****************************************************
// FLUXO DE CAIXA HORIZONTAL POR CLIENTES / FORNECEDORES
// *****************************************************
$sqlInsert = (boolean) criaTabelas("
CREATE OR REPLACE FUNCTION {$obQuery->getSchema('fluxo_caixa_horizontal_forncli')}(pi_mes_inicio integer, pi_ano_inicio integer, pi_codloja integer)
RETURNS SETOF {$obQuery->getSchema('tp_fluxo_caixa_hor_forn_cli')} AS
\$BODY\$

DECLARE

	tp         		{$obQuery->getSchema('tp_fluxo_caixa_hor_forn_cli')};
	v_lit_contas    RECORD;
	v_colunas    	SMALLINT := 14;
	v_mes_inicio    pi_mes_inicio%TYPE := pi_mes_inicio;
	v_ano_inicio    pi_ano_inicio%TYPE := pi_ano_inicio;
	v_date_select	date;
	v_saldoanterior {$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes1		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes2		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes3		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes4		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes5		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes6		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes7		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes8		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes9		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes10		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes11		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_mes12		{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;

	v_tot_saldoanterior {$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;

	v_tot_mes1	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes2	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes3	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes4	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes5	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes6	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes7	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes8	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes9	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes10	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes11	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_tot_mes12	{$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;

	v_soma_acumulado_cr {$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;
	v_soma_acumulado_cp {$obQuery->getSchema('lancamentos')}.valor%TYPE := 0;

	v_lista_cr text;
	v_lista_cp text;

     BEGIN

	v_date_select := date(v_ano_inicio||'-'||v_mes_inicio||'-01');

	-- VERIFICA SE A LOJA FOI SELECIONADA
	IF(pi_codloja > 0) THEN
		-- FILTRA LOJA DO CONTAS A RECEBER.
		v_lista_cr := ' (SELECT c.codcadastro as codcliente, MAX(c.nome) as nome
						FROM {$obQuery->getSchema('cadastros')} c
						INNER JOIN {$obQuery->getSchema('contasreceber')} cr ON cr.codcliente = c.codcadastro
						WHERE cr.reciclar = false
						AND cr.posicao = 1
						AND cr.codloja = '||pi_codloja||'
						GROUP BY c.codcadastro )';

		-- FILTRA LOJA DO CONTAS A PAGAR
		v_lista_cp := ' (SELECT f.codfornecedor, MAX(f.razao) as razao
						FROM {$obQuery->getSchema('fornecedores')} f
						INNER JOIN  {$obQuery->getSchema('contaspagar')} cp ON cp.codfornecedor = f.codfornecedor
						WHERE cp.reciclar = false
						AND cp.posicao = 1
						AND cp.codloja = '||pi_codloja||'
						GROUP BY f.codfornecedor);

		';
    ELSE
		-- FILTRA LOJA DO CONTAS A RECEBER.
		v_lista_cr := '(SELECT c.codcadastro as codcliente, MAX(c.nome) as nome
						FROM {$obQuery->getSchema('cadastros')} c
						INNER JOIN {$obQuery->getSchema('contasreceber')} cr ON cr.codcliente = c.codcadastro
						WHERE cr.reciclar = false
						AND cr.posicao = 1
						GROUP BY c.codcadastro )';

		-- FILTRA LOJA DO CONTAS A PAGAR.
		v_lista_cp := '(SELECT f.codfornecedor, MAX(f.razao) as razao
						FROM {$obQuery->getSchema('fornecedores')} f
						INNER JOIN  {$obQuery->getSchema('contaspagar')} cp ON cp.codfornecedor = f.codfornecedor
						WHERE cp.reciclar = false
						AND cp.posicao = 1
						GROUP BY f.codfornecedor) ';
    END IF;

		-- contas a receber
        FOR v_lit_contas in execute v_lista_cr LOOP

			tp.codforncli  := v_lit_contas.codcliente;
			tp.descricaoforncli := '    '||v_lit_contas.nome;

			-- soma todos os valores anteriores a data inicial informada
			 SELECT coalesce(SUM(valorsaldo),0) into tp.saldoanterior
			 FROM {$obQuery->getSchema('contasreceber')}
             WHERE codcliente = v_lit_contas.codcliente AND reciclar = false
			 AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) <= CAST(EXTRACT(MONTH FROM v_date_select+interval '-1 month') AS SMALLINT)
			 AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  <= CAST(EXTRACT(YEAR FROM v_date_select+interval '-1 month') AS SMALLINT);
			 v_saldoanterior := v_saldoanterior+tp.saldoanterior;

             FOR i IN 1..12 LOOP

                     IF i=1 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes1 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codcliente = v_lit_contas.codcliente AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '0 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '0 month') AS SMALLINT);
                         v_mes1 := v_mes1+tp.mes1;

                     ELSEIF i=2 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes2 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codcliente = v_lit_contas.codcliente AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '1 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '1 month') AS SMALLINT);
                         v_mes2 := v_mes2+tp.mes2;

                     ELSEIF i=3 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes3 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codcliente = v_lit_contas.codcliente AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '2 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '2 month') AS SMALLINT);
                         v_mes3 := v_mes3+tp.mes3;

                     ELSEIF i=4 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes4 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codcliente = v_lit_contas.codcliente AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '3 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '3 month') AS SMALLINT);
                         v_mes4 := v_mes4+tp.mes4;

                     ELSEIF i=5 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes5 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codcliente = v_lit_contas.codcliente AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '4 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '4 month') AS SMALLINT);
                         v_mes5 := v_mes5+tp.mes5;

                     ELSEIF i=6 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes6 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codcliente = v_lit_contas.codcliente AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '5 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '5 month') AS SMALLINT);
                         v_mes6 := v_mes6+tp.mes6;

                     ELSEIF i=7 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes7 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codcliente = v_lit_contas.codcliente AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '6 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '6 month') AS SMALLINT);
                         v_mes7 := v_mes7+tp.mes7;

                     ELSEIF i=8 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes8 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codcliente = v_lit_contas.codcliente AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '7 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '7 month') AS SMALLINT);
                         v_mes8 := v_mes8+tp.mes8;

                     ELSEIF i=9 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes9 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codcliente = v_lit_contas.codcliente AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '8 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '8 month') AS SMALLINT);
                         v_mes9 := v_mes9+tp.mes9;

                     ELSEIF i=10 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes10 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codcliente = v_lit_contas.codcliente AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '9 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '9 month') AS SMALLINT);
                         v_mes10 := v_mes10+tp.mes10;

                     ELSEIF i=11 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes11 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codcliente = v_lit_contas.codcliente AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '10 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '10 month') AS SMALLINT);
                         v_mes11 := v_mes11+tp.mes11;

                     ELSEIF i=12 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes12 FROM {$obQuery->getSchema('contasreceber')}
                         WHERE codcliente = v_lit_contas.codcliente AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '11 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '11 month') AS SMALLINT);
                         v_mes12 := v_mes12+tp.mes12;

                     END IF;

                     tp.acumulado := tp.saldoanterior+tp.mes1+tp.mes2+tp.mes3+tp.mes4+tp.mes5+tp.mes6+tp.mes7+tp.mes8+tp.mes9+tp.mes10+tp.mes11+tp.mes12;

             END LOOP;

             v_soma_acumulado_cr := (v_soma_acumulado_cr + tp.acumulado);

             return next tp;

         END LOOP;

		-- contas a pagar


		tp.codforncli  := null;
		tp.descricaoforncli := 'TOTAL RECEITA';
		tp.saldoanterior  := v_saldoanterior;
		tp.mes1	:= v_mes1;
		tp.mes2	:= v_mes2;
		tp.mes3	:= v_mes3;
		tp.mes4	:= v_mes4;
		tp.mes5	:= v_mes5;
		tp.mes6	:= v_mes6;
		tp.mes7	:= v_mes7;
		tp.mes8	:= v_mes8;
		tp.mes9	:= v_mes9;
		tp.mes10 := v_mes10;
		tp.mes11 := v_mes11;
		tp.mes12 := v_mes12;
		tp.acumulado := v_soma_acumulado_cr;


		v_tot_mes1	:= v_mes1;
		v_tot_mes2	:= v_mes2;
		v_tot_mes3	:= v_mes3;
		v_tot_mes4	:= v_mes4;
		v_tot_mes5	:= v_mes5;
		v_tot_mes6	:= v_mes6;
		v_tot_mes7	:= v_mes7;
		v_tot_mes8	:= v_mes8;
		v_tot_mes9	:= v_mes9;
		v_tot_mes10	:= v_mes10;
		v_tot_mes11	:= v_mes11;
		v_tot_mes12	:= v_mes12;
		v_tot_saldoanterior := v_saldoanterior;
		return next tp;

		v_mes1	:= 0;
		v_mes2	:= 0;
		v_mes3	:= 0;
		v_mes4	:= 0;
		v_mes5	:= 0;
		v_mes6	:= 0;
		v_mes7	:= 0;
		v_mes8	:= 0;
		v_mes9	:= 0;
		v_mes10	:= 0;
		v_mes11	:= 0;
		v_mes12	:= 0;
		v_saldoanterior := 0;

        FOR v_lit_contas in  EXECUTE v_lista_cp LOOP


			tp.codforncli  		:= v_lit_contas.codfornecedor;
			tp.descricaoforncli := '    '||v_lit_contas.razao;

			 SELECT coalesce(SUM(valorsaldo),0) into tp.saldoanterior FROM {$obQuery->getSchema('contaspagar')}
			 WHERE codfornecedor = v_lit_contas.codfornecedor AND reciclar = false
			 AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) <= CAST(EXTRACT(MONTH FROM v_date_select+interval '-1 month') AS SMALLINT)
			 AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  <= CAST(EXTRACT(YEAR FROM v_date_select+interval '-1 month') AS SMALLINT);
			 v_saldoanterior := v_saldoanterior+tp.saldoanterior;

             FOR i IN 1..12 LOOP

                     IF i=1 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes1 FROM {$obQuery->getSchema('contaspagar')}
			 			 WHERE codfornecedor = v_lit_contas.codfornecedor AND reciclar = false
						 AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '0 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '0 month') AS SMALLINT);
                         v_mes1 := v_mes1+tp.mes1;

                     ELSEIF i=2 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes2 FROM {$obQuery->getSchema('contaspagar')}
			 			 WHERE codfornecedor = v_lit_contas.codfornecedor AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '1 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '1 month') AS SMALLINT);
                         v_mes2 := v_mes2+tp.mes2;

                     ELSEIF i=3 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes3 FROM {$obQuery->getSchema('contaspagar')}
			 			 WHERE codfornecedor = v_lit_contas.codfornecedor AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '2 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '2 month') AS SMALLINT);
                         v_mes3 := v_mes3+tp.mes3;

                     ELSEIF i=4 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes4 FROM {$obQuery->getSchema('contaspagar')}
			 			 WHERE codfornecedor = v_lit_contas.codfornecedor AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '3 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '3 month') AS SMALLINT);
                         v_mes4 := v_mes4+tp.mes4;

                     ELSEIF i=5 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes5 FROM {$obQuery->getSchema('contaspagar')}
			 			 WHERE codfornecedor = v_lit_contas.codfornecedor AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '4 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '4 month') AS SMALLINT);
                         v_mes5 := v_mes5+tp.mes5;

                     ELSEIF i=6 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes6 FROM {$obQuery->getSchema('contaspagar')}
			 			 WHERE codfornecedor = v_lit_contas.codfornecedor AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '5 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '5 month') AS SMALLINT);
                         v_mes6 := v_mes6+tp.mes7;

                     ELSEIF i=7 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes7 FROM {$obQuery->getSchema('contaspagar')}
			 			 WHERE codfornecedor = v_lit_contas.codfornecedor AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '6 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '6 month') AS SMALLINT);
                         v_mes7 := v_mes7+tp.mes7;

                     ELSEIF i=8 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes8 FROM {$obQuery->getSchema('contaspagar')}
			 			 WHERE codfornecedor = v_lit_contas.codfornecedor AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '7 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '7 month') AS SMALLINT);
                         v_mes8 := v_mes8+tp.mes8;

                     ELSEIF i=9 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes9 FROM {$obQuery->getSchema('contaspagar')}
			 			 WHERE codfornecedor = v_lit_contas.codfornecedor AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '8 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '8 month') AS SMALLINT);
                         v_mes9 := v_mes9+tp.mes9;

                     ELSEIF i=10 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes10 FROM {$obQuery->getSchema('contaspagar')}
			 			 WHERE codfornecedor = v_lit_contas.codfornecedor AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '9 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '9 month') AS SMALLINT);
                         v_mes10 := v_mes10+tp.mes10;

                     ELSEIF i=11 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes11 FROM {$obQuery->getSchema('contaspagar')}
			 			 WHERE codfornecedor = v_lit_contas.codfornecedor AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '10 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '10 month') AS SMALLINT);
                         v_mes11 := v_mes11+tp.mes11;

                     ELSEIF i=12 THEN
                         SELECT coalesce(SUM(valorsaldo),0) into tp.mes12 FROM {$obQuery->getSchema('contaspagar')}
			 			 WHERE codfornecedor = v_lit_contas.codfornecedor AND reciclar = false
                         AND CAST(EXTRACT(MONTH FROM vencimento) AS SMALLINT) = CAST(EXTRACT(MONTH FROM v_date_select+interval '11 month') AS SMALLINT)
                         AND CAST(EXTRACT(YEAR FROM vencimento) AS SMALLINT)  = CAST(EXTRACT(YEAR FROM v_date_select+interval '11 month') AS SMALLINT);
                         v_mes12 := v_mes12+tp.mes12;

                     END IF;

                     tp.acumulado := tp.saldoanterior+tp.mes1+tp.mes2+tp.mes3+tp.mes4+tp.mes5+tp.mes6+tp.mes7+tp.mes8+tp.mes9+tp.mes10+tp.mes11+tp.mes12;

             END LOOP;

             v_soma_acumulado_cp := (v_soma_acumulado_cp + tp.acumulado);

             return next tp;

         END LOOP;


	tp.codforncli  := null;
	tp.descricaoforncli := 'TOTAL DESPESA';
	tp.saldoanterior := v_saldoanterior;
	tp.mes1	:= v_mes1;
	tp.mes2	:= v_mes2;
	tp.mes3	:= v_mes3;
	tp.mes4	:= v_mes4;
	tp.mes5	:= v_mes5;
	tp.mes6	:= v_mes6;
	tp.mes7	:= v_mes7;
	tp.mes8	:= v_mes8;
	tp.mes9	:= v_mes9;
	tp.mes10 := v_mes10;
	tp.mes11 := v_mes11;
	tp.mes12 := v_mes12;
	tp.acumulado := v_soma_acumulado_cp;
	return next tp;

	tp.codforncli   := null;
	tp.descricaoforncli := 'SALDOS';
	tp.saldoanterior := (v_tot_saldoanterior - v_saldoanterior);
	tp.mes1	:= (v_tot_mes1 - v_mes1);
	tp.mes2	:= (v_tot_mes2 - v_mes2);
	tp.mes3	:= (v_tot_mes3 - v_mes3);
	tp.mes4	:= (v_tot_mes4 - v_mes4);
	tp.mes5	:= (v_tot_mes5 - v_mes5);
	tp.mes6	:= (v_tot_mes6 - v_mes6);
	tp.mes7	:= (v_tot_mes7 - v_mes7);
	tp.mes8	:= (v_tot_mes8 - v_mes8);
	tp.mes9	:= (v_tot_mes9 - v_mes9);
	tp.mes10 := (v_tot_mes10 - v_mes10);
	tp.mes11 := (v_tot_mes11 - v_mes11);
	tp.mes12 := (v_tot_mes12 - v_mes12);
	tp.acumulado := (v_soma_acumulado_cr - v_soma_acumulado_cp);
	return next tp;

    END;


\$BODY\$
  LANGUAGE plpgsql VOLATILE

");

// ANULA OS CAMPOS QUE POSSAM TER UM VALOR ZERADO, FUTURAMENTE PODE SER EXCLUIDO.
// POR PADRAO OS CAMPOS DE REFERENCIA VAO VIR NULOS
$sqlInsert = (boolean) criaTabelas("
		UPDATE {$obQuery->getSchema('cadastros')} SET codprofissao = null WHERE codprofissao = 0;
		UPDATE {$obQuery->getSchema('cadastros')} SET codindicacao = null WHERE codindicacao = 0;

		UPDATE {$obQuery->getSchema('enderecos')} SET codedificio = null WHERE codedificio = 0;
		UPDATE {$obQuery->getSchema('enderecos')} SET codcidade = null WHERE codcidade = 0;
		UPDATE {$obQuery->getSchema('enderecos')} SET codbairro = null WHERE codbairro = 0;
		UPDATE {$obQuery->getSchema('enderecos')} SET codestado = null WHERE codestado = 0;
		UPDATE {$obQuery->getSchema('enderecos')} SET codregiao = null WHERE codregiao = 0;
		UPDATE {$obQuery->getSchema('enderecos')} SET codpais = null WHERE codpais = 0;

		UPDATE {$obQuery->getSchema('fornecedores')} SET codpais = null WHERE codpais = 0;
		UPDATE {$obQuery->getSchema('fornecedores')} SET codbairro = null WHERE codbairro = 0;
		UPDATE {$obQuery->getSchema('fornecedores')} SET codestado = null WHERE codestado = 0;
		UPDATE {$obQuery->getSchema('fornecedores')} SET codregiao = null WHERE codregiao = 0;
		UPDATE {$obQuery->getSchema('fornecedores')} SET codgrupocolaborador = null WHERE codgrupocolaborador = 0;
		UPDATE {$obQuery->getSchema('fornecedores')} SET codcidade = null WHERE codcidade = 0;

		UPDATE {$obQuery->getSchema('edificios')} SET codpais = null WHERE codpais = 0;
		UPDATE {$obQuery->getSchema('edificios')} SET codbairro = null WHERE codbairro = 0;
		UPDATE {$obQuery->getSchema('edificios')} SET codestado = null WHERE codestado = 0;
		UPDATE {$obQuery->getSchema('edificios')} SET codregiao = null WHERE codregiao = 0;
		UPDATE {$obQuery->getSchema('edificios')} SET codcidade = null WHERE codcidade = 0;

		UPDATE {$obQuery->getSchema('lojas')} SET codcidade = null WHERE codcidade = 0;
		UPDATE {$obQuery->getSchema('lojas')} SET codbairro = null WHERE codbairro = 0;
		UPDATE {$obQuery->getSchema('lojas')} SET codestado = null WHERE codestado = 0;
		UPDATE {$obQuery->getSchema('lojas')} SET codregiao = null WHERE codregiao = 0;
		UPDATE {$obQuery->getSchema('lojas')} SET codpais = null WHERE codpais = 0;

		UPDATE {$obQuery->getSchema('contasreceber')} SET codplanoconta = null WHERE codplanoconta = 0;
		UPDATE {$obQuery->getSchema('contasreceber')} SET codbordero = null WHERE codbordero = 0;
		UPDATE {$obQuery->getSchema('contasreceber')} SET codplanoconta = null WHERE codplanoconta = 0;

		UPDATE {$obQuery->getSchema('orcamentos')} SET codcolaborador = null WHERE codcolaborador = 0;
		UPDATE {$obQuery->getSchema('orcamentos')} SET codportador = null WHERE codportador = 0;

		UPDATE {$obQuery->getSchema('ambientesprojetos')} SET codfornecedor = null WHERE codfornecedor = 0;
		UPDATE {$obQuery->getSchema('produtos')} SET codncm = null WHERE codncm = 0;
		UPDATE {$obQuery->getSchema('produtos')} SET codgrupo1 = null WHERE codgrupo1 = 0;
		UPDATE {$obQuery->getSchema('produtos')} SET codgrupo2 = null WHERE codgrupo2 = 0;
		UPDATE {$obQuery->getSchema('produtos')} SET codgrupo3 = null WHERE codgrupo3 = 0;
		UPDATE {$obQuery->getSchema('produtos')} SET codgrupo4 = null WHERE codgrupo4 = 0;

		UPDATE {$obQuery->getSchema('lancamentoshoras')} SET codevento = null WHERE codevento = 0;
		UPDATE {$obQuery->getSchema('configuradorhoras')} SET codevento = null WHERE codevento = 0;

		UPDATE {$obQuery->getSchema('dadosbancarios')} SET codbanco = null WHERE codbanco = 0;

");

$sqlInsert = (boolean) criaTabelas("
CREATE OR REPLACE FUNCTION {$obQuery->getSchema('clonanewsletter')}(codnewsletterfrom integer)
  RETURNS void AS
\$BODY\$

	DECLARE
		newcodnewsletter INTEGER;
		tabtemp    RECORD;
	BEGIN

		INSERT INTO  {$obQuery->getSchema('newsletters')} (SELECT * FROM {$obQuery->getSchema('newsletters')}
		WHERE reciclar = false AND codnewsletter = $1 )
		returning codnewsletter INTO newcodnewsletter;

		UPDATE {$obQuery->getSchema('newsletters')} SET assunto = (assunto||' - copia'),
		dataenvio = null, dataagenda = null, datatermino = null, agenda = false
		where codnewsletter = newcodnewsletter;

		tabtemp := null;

		FOR tabtemp in (SELECT * FROM {$obQuery->getSchema('emailsnewsletters')} WHERE codnewsletter = $1) LOOP
			INSERT INTO {$obQuery->getSchema('emailsnewsletters')}(codemail, codnewsletter, status, reciclar)
			VALUES(tabtemp.codemail, newcodnewsletter,1,false);
		END LOOP;

		--tabtemp := null;

		--FOR tabtemp in (SELECT * FROM {$obQuery->getSchema('fotoscadastros')} WHERE codnewsletter = $1) LOOP
			--INSERT INTO {$obQuery->getSchema('fotoscadastros')}(codnewsletter, fotogd, fotopq)
			--VALUES( newcodnewsletter,tabtemp.fotogd, tabtemp.fotopq);
		--END LOOP;
	END;

\$BODY\$
  LANGUAGE plpgsql VOLATILE
");

$sqlInsert = (boolean) criaTabelas("
CREATE OR REPLACE FUNCTION {$obQuery->getSchema('clonaemailsnewsletter')}(codnewsletterfrom integer, codnewsletterto integer)
  RETURNS void AS
\$BODY\$

	DECLARE
		newcodnewsletter INTEGER;
		tabtemp    RECORD;
	BEGIN

		newcodnewsletter := $2;
		tabtemp := null;

		FOR tabtemp in (SELECT * FROM {$obQuery->getSchema('emailsnewsletters')} WHERE codnewsletter = $1) LOOP
			INSERT INTO {$obQuery->getSchema('emailsnewsletters')}(codemail, codnewsletter, status, reciclar)
			VALUES(tabtemp.codemail, newcodnewsletter,1,false);
		END LOOP;

	END;

\$BODY\$
  LANGUAGE plpgsql VOLATILE
");

$sqlInsert = (boolean) criaTabelas("
 CREATE OR REPLACE FUNCTION {$obQuery->getSchema('remove_acentuacao')}(p_texto text)
  RETURNS text AS
 \$BODY\$
	 Select translate($1,
	 'áàâãäåaaaÁÂÃÄÅAAAÀéèêëeeeeeEEEÉEEÈìíîïìiiiÌÍÎÏÌIIIóôõöoooòÒÓÔÕÖOOOùúûüuuuuÙÚÛÜUUUUçÇñÑýÝ',
	 'aaaaaaaaaAAAAAAAAAeeeeeeeeeEEEEEEEiiiiiiiiIIIIIIIIooooooooOOOOOOOOuuuuuuuuUUUUUUUUcCnNyY');
 \$BODY\$
 LANGUAGE sql VOLATILE
 COST 100;

");

$sqlInsert = (boolean) criaTabelas("
 CREATE OR REPLACE FUNCTION {$obQuery->getSchema('remove_pontuacoes')}(p_texto text)
  RETURNS text AS
 \$BODY\$
	 Select translate($1,
	 '.-_,;:!·$&/()=?¿{}[]´`+',
	 '                       ');
 \$BODY\$
 LANGUAGE sql VOLATILE
 COST 100;

");

$sqlInsert = (boolean) criaTabelas("
CREATE OR REPLACE FUNCTION {$obQuery->getSchema('ordena_campostabelasgenericas')}(_codtabelagenerica integer, _codcampotabelagenerica integer, _ordem integer)
  RETURNS void AS
\$BODY\$

	DECLARE

		counter    integer;
		tabtemp    RECORD;
	BEGIN

		tabtemp := null;
		counter := $3;

		FOR tabtemp in (SELECT * FROM {$obQuery->getSchema('campostabelasgenericas')} WHERE codtabelagenerica = $1
					AND codcampotabelagenerica != $2
					AND ordem >= $3 AND reciclar = false
					ORDER BY ordem ASC, codcampotabelagenerica ASC) LOOP

			counter := counter+1;

			UPDATE {$obQuery->getSchema('campostabelasgenericas')} SET ordem = counter
			WHERE codtabelagenerica = tabtemp.codtabelagenerica
			AND codcampotabelagenerica = tabtemp.codcampotabelagenerica;

		END LOOP;

	END;


\$BODY\$
  LANGUAGE plpgsql VOLATILE
");

$sqlInsert = (boolean) criaTabelas("
CREATE OR REPLACE FUNCTION {$obQuery->getSchema('ordena_acoestabelasgenericas')}(_codtabelagenerica integer, _codacaotabelagenerica integer, _ordem integer)
  RETURNS void AS
\$BODY\$

	DECLARE

		counter    integer;
		tabtemp    RECORD;

	BEGIN

		tabtemp := null;
		counter := $3;

		FOR tabtemp in (SELECT * FROM {$obQuery->getSchema('acoestabelasgenericas')} WHERE codtabelagenerica = $1
					AND codacaotabelagenerica != $2
					AND ordem >= $3
					ORDER BY ordem ASC, codacaotabelagenerica ASC) LOOP

			counter := counter+1;

			UPDATE {$obQuery->getSchema('acoestabelasgenericas')} SET ordem = counter
			WHERE codtabelagenerica = tabtemp.codtabelagenerica
			AND codacaotabelagenerica = tabtemp.codacaotabelagenerica;

		END LOOP;

	END;


\$BODY\$
  LANGUAGE plpgsql VOLATILE
");

$sqlInsert = (boolean) criaTabelas("
CREATE OR REPLACE FUNCTION {$obQuery->getSchema('pg_schema_size')}(_schema text)
RETURNS bigint AS
\$BODY\$

	SELECT SUM(pg_total_relation_size(quote_ident(schemaname) || '.' || quote_ident(tablename)))::bigint from pg_tables where LOWER(schemaname) = LOWER($1)

\$BODY\$
	LANGUAGE sql VOLATILE
");

$sqlInsert = (boolean) criaTabelas("
CREATE OR REPLACE FUNCTION {$obQuery->getSchema('retorna_numeros')}(_schema text)
RETURNS text AS
\$BODY\$

	SELECT regexp_replace($1 , '[^0-9]*', '', 'g');

\$BODY\$
	LANGUAGE sql VOLATILE
");

$sqlInsert = (boolean) criaTabelas("
CREATE OR REPLACE FUNCTION {$obQuery->getSchema('str_especificacoes_produto')}(_codproduto integer)
RETURNS text AS
\$BODY\$

	DECLARE

	grupo_especificacoes_rec    RECORD;
	especificacoes_rec    		RECORD;
	str_espec 					CHARACTER VARYING;
	cod_grupo_espec				INTEGER;
	grade_rec					RECORD;

	BEGIN

		grupo_especificacoes_rec := null;
		grade_rec := null;
		str_espec := '';
		cod_grupo_espec := 0;

		FOR especificacoes_rec IN
			( SELECT * FROM {$obQuery->getSchema('especificacoesproduto')}  WHERE codespecificacaoproduto in
				(SELECT codespecificacaoproduto FROM {$obQuery->getSchema('gradeprodutos')} WHERE codproduto = $1 )
				ORDER BY codespecificacaoproduto ASC, codgrupoespecificacao ASC
				)
		LOOP

			IF (cod_grupo_espec != especificacoes_rec.codgrupoespecificacao) THEN

				SELECT * INTO grupo_especificacoes_rec FROM {$obQuery->getSchema('grupoespecificacoesproduto')}
					WHERE codgrupoespecificacaoproduto = especificacoes_rec.codgrupoespecificacao;

					str_espec := str_espec ||' | '|| grupo_especificacoes_rec.descricao||':';

					cod_grupo_espec := especificacoes_rec.codgrupoespecificacao;

			END IF;

			str_espec := str_espec || especificacoes_rec.descricao;


			IF( LENGTH(especificacoes_rec.sku) > 0 ) THEN

				str_espec := (str_espec || ' ('|| especificacoes_rec.sku ||') ');

			END IF;


			SELECT * INTO grade_rec FROM {$obQuery->getSchema('gradeprodutos')}
			WHERE codproduto = $1
			AND codespecificacaoproduto = especificacoes_rec.codespecificacaoproduto;

			IF (grade_rec.valoradicional > 0) THEN

					IF ( grade_rec.tipoadicional = 1) THEN
						str_espec := str_espec ||'[R$'||cast(grade_rec.valoradicional as character varying)||']';
					ELSE
						str_espec := str_espec ||'[%'||cast(grade_rec.valoradicional as character varying)||']';
					END IF;

			END IF;

			str_espec := str_espec || ', ';

		END LOOP;

		RETURN str_espec;

	END;

\$BODY\$
	LANGUAGE plpgsql VOLATILE;
");

$sqlInsert = (boolean) criaTabelas("
CREATE OR REPLACE FUNCTION {$obQuery->getSchema('str_finalidades_atendimentos_clinicos')}(_paciente integer,_status integer)
RETURNS text AS
\$BODY\$

	DECLARE

	tratamentos_rec    			RECORD;
	str_espec 					CHARACTER VARYING;

	BEGIN

		str_espec := '';

		FOR tratamentos_rec IN
			( SELECT *,
			(SELECT descricao FROM {$obQuery->getSchema('finalidadesatendimentoclinico')} WHERE codfinalidadeatendimentoclinico = tp.codfinalidadeatendimentoclinico ) as finalidadeatendimentoclinico
			FROM {$obQuery->getSchema('tratamentospacientes')} tp WHERE tp.codpaciente = $1 AND tp.status = $2 )
			LOOP


			str_espec := str_espec || tratamentos_rec.finalidadeatendimentoclinico||', ';



		END LOOP;

		RETURN str_espec;

	END;

\$BODY\$
	LANGUAGE plpgsql VOLATILE;
");
