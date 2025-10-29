<?php

//#################################################################
//#################################################################
//############## INCLUDE DOS ARQUIVOS DO POSTGRE ##################
//#################################################################
//#################################################################

$sqlCriaTabela = null;
$nomeTabela = 'opcoesgerais';
$campoChave = 'codopcaogeral';

$sqlCriaTabela = ( boolean ) criaTabelas("
			CREATE TABLE {$obQuery->getSchema($nomeTabela)}(
			$campoChave 	INTEGER NOT NULL PRIMARY KEY,
			tabela			CHARACTER VARYING(5) NULL,
			chave		    CHARACTER VARYING(100) NULL,
			descricao 		CHARACTER VARYING(250) NULL,
			observacao      TEXT NULL,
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

// cadastra uma nova loja, e vincula ao código no foca;

if ($sqlCriaTabela) {
	inputDadosIniciaisPG("
            INSERT INTO {$obQuery->getSchema($nomeTabela)} (tabela, chave, descricao,observacao, reciclar)
            VALUES 
                ('001','1','1 - SIMPLES NACIONAL','Será preenchido pelo contribuinte quando for optante pelo Simples Nacional.',false),
                ('001','2','2 - SIMPLES NACIONAL - EXCESSO DE SUBLIMITE DE RECEITA BRUTA','Será preenchido pelo contribuinte optante pelo Simples Nacional mas que tiver ultrapassado o sublimite de receita bruta fixado pelo estado/DF e estiver impedido de recolher o ICMS/ISS por esse regime, conforme arts. 19 e 20 da LC 123/06.',false),
                ('001','3','3 - REGIME NORMAL','Será preenchido pelo contribuinte que não estiver na situacão 1 ou 2.',false),
                
                ('002','101','101 - Tributada pelo Simples Nacional com permissão de crédito','Classificam-se neste código as operações que permitem a indicação da alíquota do ICMS devido no Simples Nacional e o valor do crédito correspondente.',false),
                ('002','102','102 - Tributada pelo Simples Nacional sem permissão de crédito ','Classificam-se neste código as operações que não permitem a indicação da alíquota do ICMS devido pelo Simples Nacional e do valor do crédito, e não estejam abrangidas nas hipoteses dos códigos 103, 203, 300, 400, 500 e 900.',false),
                ('002','103','103 - Isenção do ICMS no Simples Nacional para faixa de receita bruta','Classificam-se neste código as operações praticadas por optantes pelo Simples Nacional contemplados com Isenção concedida para faixa de receita bruta nos termos da Lei Complementar n 123, de 2006.',false),
                ('002','201','201 - Tributada pelo Simples Nacional com permissão de crédito e com cobrança do ICMS por substituição tributaria','Classificam-se neste código as operações que permitem a indicação da alíquota do ICMS devido pelo Simples Nacional e do valor do crédito, e com cobrança do ICMS por substituição tributaria.',false),
                ('002','202','202 - Tributada pelo Simples Nacional sem permissão de crédito e com cobrança do ICMS por substituição tributaria','Classificam-se neste código as operações que não permitem a indicação da alíquota do ICMS devido pelo Simples Nacional e do valor do crédito, e não estejam abrangidas nas hipoteses dos códigos 103, 203, 300, 400, 500 e 900, e com cobrança do ICMS por substituição tributaria.',false),
                ('002','203','203 - Isenção do ICMS no Simples Nacional para faixa de receita bruta e com cobrança do ICMS por substituição tributaria','Classificam-se neste código as operações praticadas por optantes pelo Simples Nacional contemplados com Isenção para faixa de receita bruta nos termos da Lei Complementar n 123, de 2006, e com cobrança do ICMS por substituição tributaria.',false),
                ('002','300','300 - Imune','Classificam-se neste código as operações praticadas por optantes pelo Simples Nacional contempladas com imunidade do ICMS.',false),
                ('002','400','400 - não tributada pelo Simples Nacional','Classificam-se neste código as operações praticadas por optantes pelo Simples Nacional não sujeitas a tributação pelo ICMS dentro do Simples Nacional.',false),
                ('002','500','500 - ICMS cobrado anteriormente por substituição tributaria (substituido) ou por antecipação','Classificam-se neste código as operações sujeitas exclusivamente ao regime de substituição tributaria na condição de substituido tributario ou no caso de antecipações.',false),
                ('002','900','900 - Outros','lassificam-se neste código as demais operações que não se enquadrem nos códigos 101, 102, 103, 201, 202, 203, 300, 400 e 500.',false),
                
				('003','0','0 - Nacional','Nacional, exceto as indicadas nos códigos 3, 4, 5 e 8',false),
				('003','1','1 - Estrangeira ','Estrangeira - Importação direta, exceto a indicada no código 6',false),
				('003','2','2 - Estrangeira','Estrangeira - Adquirida no mercado interno, exceto a indicada no código 7',false),
				('003','3','3 - Nacional','Nacional, mercadoria ou bem com Conteudo de Importação superior a 40% e inferior ou igual a 70%',false),
				('003','4','4 - Nacional','Nacional, cuja produção tenha sido feita em conformidade com os processos produtivos basicos de que tratam as legislações citadas nos Ajustes',false),
				('003','5','5 - Nacional','Nacional, mercadoria ou bem com Conteudo de Importação inferior ou igual a 40%',false),
				('003','6','6 - Estrangeira','Estrangeira - Importação direta, sem similar nacional, constante em lista da CAMEX e gas natural',false),
				('003','7','7 - Estrangeira','Adquirida no mercado interno, sem similar nacional, constante em lista da CAMEX e gas natural.',false),
				('003','8','8 - Nacional','Nacional, mercadoria ou bem com Conteudo de Importação superior a 70%',false),
				
				('004','00','00 - Tributada Integralmente','Tributada Integralmente',false),
				('004','10','10 - Tributada e com cobrança do ICMS por ST.','Tributada e com cobrança do ICMS por ST',false),
				('004','20','20 - Com redução de Base de Cálculo','Com redução de Base de Cálculo',false),
				('004','30','30 - Isenta ou não tributada e com cobrança do ICMS por ST','Isenta ou não tributada e com cobrança do ICMS por ST',false),
				('004','40','40 - Isenta','Isenta',false),
				('004','41','41 - Não Tributada','não Tributada',false),
				('004','50','50 - Suspensão','Suspensão',false),
				('004','51','51 - Diferimento','Diferimento',false),
				('004','60','60 - ICMS Cobrado Anteriormente por ST','ICMS Cobrado Anteriormente por ST',false),
				('004','70','70 - Com Redução de Base de Cálculo e Cobrança do ICMS por ST','Com Redução de Base de Cálculo e Cobrança do ICMS por ST',false),
				('004','90','90 - Outras','Outras',false),
				
				('005','001','001 - Livros, jornais, periodicos e o papel destinado a sua impressão - Art. 18 Inciso I do Decreto 7.212/2010','Imunidade',false),
				('005','002','002 - Produtos industrializados destinados ao exterior - Art. 18 Inciso II do Decreto 7.212/2010','Imunidade',false),
				('005','101','101 - oleo de menta em bruto, produzido por lavradores - Art. 43 Inciso I do Decreto 7.212/2010','Suspensão',false),
				('005','102','102 - Produtos remetidos a exposição em feiras de amostras e promoções semelhantes - Art. 43 Inciso II do Decreto 7.212/2010','Suspensão',false),
				('005','103','103 - Produtos remetidos a depositos fechados ou armazens-gerais, bem assim aqueles devolvidos ao remetente - Art. 43 Inciso III do Decreto 7.212/2010','Suspensão',false),
				('005','999','999 - Outros 	Tributação normal IPI; Outros;','Outras',false),
                
				('006','00','00 - Entrada com Recuperação de crédito','Entrada com Recuperação de crédito',false),
				('006','01','01 - Entrada Tributável com Alíquota Zero','Entrada Tributável com Alíquota Zero',false),
				('006','02','02 - Entrada Isenta','Entrada Isenta',false),
				('006','03','03 - Entrada não-Tributada','Entrada não-Tributada',false),
				('006','04','04 - Entrada Imune','Entrada Imune',false),
				('006','05','05 - Entrada com Suspensão','Entrada com Suspensão',false),
				('006','49','49 - Outras Entradas','Outras Entradas',false),
				('006','50','50 - Saída Tributada','Saída Tributada',false),
				('006','51','51 - Saída Tributável com Alíquota Zero','Saída Tributável com Alíquota Zero',false),
				('006','52','52 - Saída Isenta','Saída Isenta',false),
				('006','53','53 - Saída não-Tributada','Saída não-Tributada',false),
				('006','54','54 - Saída Imune','Saída Imune',false),
				('006','55','55 - Saída com Suspensão','Saída com Suspensão',false),
				('006','99','99 - Outras Saídas','Outras Saídas',false),
				
				('007','0','0 - Margem Valor Agregado (%); ','Margem Valor Agregado (%);',false),
				('007','1','1 - Pauta (valor); ','Pauta (valor);',false),
				('007','2','2 - Preco Tabelado Maximo (valor); ','Preco Tabelado Maximo (valor);',false),
				('007','3','3 - Valor da Operação.','Valor da Operação.',false),
				
				('008','01','01 - Operação Tributável com Alíquota Basica','CST PIS COFINS',false),
				('008','02','02 - Operação Tributável com Alíquota Diferenciada','CST PIS COFINS',false),
				('008','03','03 - Operação Tributável com Alíquota por Unidade de Medida de Produto','CST PIS COFINS',false)
				
                ");
}

/*
 003	Imunidade 	Ouro, definido em lei como ativo financeiro ou instrumento cambial - Art. 18 Inciso III do Decreto 7.212/2010
 004	Imunidade 	Energia eletrica, derivados de petroleo, combustiveis e minerais do Pais - Art. 18 Inciso IV do Decreto 7.212/2010
 005	Imunidade 	Exportação de produtos nacionais - sem Saída do território brasileiro - venda para empresa sediada no exterior - atividades de pesquisa ou lavra de jazidas de petroleo e de gas natural - Art. 19 Inciso I do Decreto 7.212/2010
 006	Imunidade 	Exportação de produtos nacionais - sem Saída do território brasileiro - venda para empresa sediada no exterior - incorporados a produto final exportado para o Brasil - Art. 19 Inciso II do Decreto 7.212/2010
 007	Imunidade 	Exportação de produtos nacionais - sem Saída do território brasileiro - venda para orgao ou entidade de governo estrangeiro ou organismo internacional de que o Brasil seja membro, para ser entregue, no Pais, a ordem do comprador - Art. 19 Inciso III do Decreto 7.212/2010

 104	Suspensão 	Produtos industrializados, que com materias-primas (MP), produtos intermediarios (PI) e material de embalagem (ME) importados submetidos a regime aduaneiro especial (drawback - suspensão/isenção), remetidos diretamente a empresas industriais exportadoras - Art. 43 Inciso IV do Decreto 7.212/2010
 105	Suspensão 	Produtos, destinados a exportação, que saiam do estabelecimento industrial para empresas comerciais exportadoras, com o fim especifico de exportação - Art. 43, Inciso V, alinea "a" do Decreto 7.212/2010
 106	Suspensão 	Produtos, destinados a exportação, que saiam do estabelecimento industrial para recintos alfandegados onde se processe o despacho aduaneiro de exportação - Art. 43, Inciso V, alineas "b" do Decreto 7.212/2010
 107	Suspensão 	Produtos, destinados a exportação, que saiam do estabelecimento industrial para outros locais onde se processe o despacho aduaneiro de exportação - Art. 43, Inciso V, alineas "c" do Decreto 7.212/2010
 108	Suspensão 	Materias-primas (MP), produtos intermediarios (PI) e material de embalagem (ME) destinados ao executor de industrialização por encomenda - Art. 43 Inciso VI do Decreto 7.212/2010
 109	Suspensão 	Produtos industrializados por encomenda remetidos ao estabelecimento de origem - Art. 43 Inciso VII do Decreto 7.212/2010
 110	Suspensão 	Materias-primas ou produtos intermediarios remetidos para emprego em operação industrial realizada pelo remetente fora do estabelecimento - Art. 43 Inciso VIII do Decreto 7.212/2010
 111	Suspensão 	Veiculo, aeronave ou embarcação destinados a emprego em provas de engenharia pelo fabricante - Art. 43 Inciso IX do Decreto 7.212/2010
 112	Suspensão 	Produtos remetidos, para industrialização ou comercio, de um para outro estabelecimento da mesma firma - Art. 43 Inciso X do Decreto 7.212/2010
 113	Suspensão 	Bens do ativo permanente remetidos a outro estabelecimento da mesma firma, para serem utilizados no processo industrial do recebedor - Art. 43 Inciso XI do Decreto 7.212/2010
 114	Suspensão 	Bens do ativo permanente remetidos a outro estabelecimento, para serem utilizados no processo industrial de produtos encomendados pelo remetente - Art. 43 Inciso XII do Decreto 7.212/2010
 115	Suspensão 	Partes e pecas destinadas ao reparo de produtos com defeito de fabricação, quando a operação for executada gratuitamente, em virtude de garantia - Art. 43 Inciso XIII do Decreto 7.212/2010
 116	Suspensão 	Materias-primas (MP), produtos intermediarios (PI) e material de embalagem (ME) de fabricação nacional, vendidos a estabelecimento industrial, para industrialização de produtos destinados a exportação ou a estabelecimento comercial, para industrialização em outro estabelecimento da mesma firma ou de terceiro, de produto destinado a exportação - Art. 43 Inciso XIV do Decreto 7.212/2010
 117	Suspensão 	Produtos para emprego ou consumo na industrialização ou elaboração de produto a ser exportado, adquiridos no mercado interno ou importados - Art. 43 Inciso XV do Decreto 7.212/2010
 118	Suspensão 	Bebidas alcoolicas e demais produtos de produção nacional acondicionados em recipientes de capacidade superior ao limite maximo permitido para venda a varejo - Art. 44 do Decreto 7.212/2010
 119	Suspensão 	Produtos classificados NCM 21.06.90.10 Ex 02, 22.01, 22.02, exceto os Ex 01 e Ex 02 do código 22.02.90.00 e 22.03 saidos de estabelecimento industrial destinado a comercial equiparado a industrial - Art. 45 Inciso I do Decreto7.212/2010
 120	Suspensão 	Produtos classificados NCM 21.06.90.10 Ex 02, 22.01, 22.02, exceto os Ex 01 e Ex 02 do código 22.02.90.00 e 22.03 saidos de estabelecimento comercial equiparado a industrial destinado a equiparado a industrial - Art. 45 Inciso II do Decreto7.212/2010
 121	Suspensão 	Produtos classificados NCM 21.06.90.10 Ex 02, 22.01, 22.02, exceto os Ex 01 e Ex 02 do código 22.02.90.00 e 22.03 saidos de importador destinado a equiparado a industrial - Art. 45 Inciso III do Decreto7.212/2010
 122	Suspensão 	Materias-primas (MP), produtos intermediarios (PI) e material de embalagem (ME) destinados a estabelecimento que se dedique a elaboração de produtos classificados nos códigos previstos no art. 25 da Lei 10.684/2003 - Art. 46 Inciso I do Decreto 7.212/2010
 123	Suspensão 	Materias-primas (MP), produtos intermediarios (PI) e material de embalagem (ME) adquiridos por estabelecimentos industriais fabricantes de partes e pecas destinadas a estabelecimento industrial fabricante de produto classificado no Capitulo 88 da Tipi - Art. 46 Inciso II do Decreto 7.212/2010
 124	Suspensão 	Materias-primas (MP), produtos intermediarios (PI) e material de embalagem (ME) adquiridos por pessoas juridicas preponderantemente exportadoras - Art. 46 Inciso III do Decreto 7.212/2010
 125	Suspensão 	Materiais e equipamentos destinados a embarcações pre-registradas ou registradas no Registro Especial Brasileira - REB quando adquiridos por estaleiros navais brasileiros - Art. 46 Inciso IV do Decreto 7.212/2010
 126	Suspensão 	Aquisição por beneficiario de regime aduaneiro suspensivo do imposto, destinado a industrialização para exportação - Art. 47 do Decreto 7.212/2010
 127	Suspensão 	Desembaraco de produtos de procedência estrangeira importados por lojas francas - Art. 48 Inciso I do Decreto 7.212/2010
 128	Suspensão 	Desembaraco de maquinas, equipamentos, veiculos, aparelhos e instrumentos sem similar nacional importados por empresas nacionais de engenharia, destinados a execução de obras no exterior - Art. 48 Inciso II do Decreto 7.212/2010
 129	Suspensão 	Desembaraco de produtos de procedência estrangeira com Saída de repartições aduaneiras com suspensão do Imposto de Importação - Art. 48 Inciso III do Decreto 7.212/2010
 130	Suspensão 	Desembaraco de materias-primas, produtos intermediarios e materiais de embalagem, importados diretamente por estabelecimento de que tratam os incisos I a III do caput do Decreto 7.212/2010 - Art. 48 Inciso IV do Decreto 7.212/2010
 131	Suspensão 	Remessa de produtos para a ZFM destinados ao seu consumo interno, utilização ou industrialização - Art. 84 do Decreto 7.212/2010
 132	Suspensão 	Remessa de produtos para a ZFM destinados a exportação - Art. 85 Inciso I do Decreto 7.212/2010
 133	Suspensão 	Produtos que, antes de sua remessa a ZFM, forem enviados pelo seu fabricante a outro estabelecimento, para industrialização adicional, por conta e ordem do destinatario - Art. 85 Inciso II do Decreto 7.212/2010
 134	Suspensão 	Desembaraco de produtos de procedência estrangeira importados pela ZFM quando ali consumidos ou utilizados, exceto armas, munições, fumo, bebidas alcoolicas e automoveis de passageiros. - Art. 86 do Decreto 7.212/2010
 135	Suspensão 	Remessa de produtos para a Amazônia Ocidental destinados ao seu consumo interno ou utilização - Art. 96 do Decreto 7.212/2010
 136	Suspensão 	Entrada de produtos estrangeiros na área de Livre Comercio de Tabatinga - ALCT destinados ao seu consumo interno ou utilização - Art. 106 do Decreto 7.212/2010
 137	Suspensão 	Entrada de produtos estrangeiros na área de Livre Comercio de Guajara-Mirim - ALCGM destinados ao seu consumo interno ou utilização - Art. 109 do Decreto 7.212/2010
 138	Suspensão 	Entrada de produtos estrangeiros nas áreas de Livre Comercio de Boa Vista - ALCBV e Bomfim - ALCB destinados a seu consumo interno ou utilização - Art. 112 do Decreto 7.212/2010
 139	Suspensão 	Entrada de produtos estrangeiros na área de Livre Comercio de Macapa e Santana - ALCMS destinados a seu consumo interno ou utilização - Art. 116 do Decreto 7.212/2010
 140	Suspensão 	Entrada de produtos estrangeiros nas áreas de Livre Comercio de Brasileia - ALCB e de Cruzeiro do Sul - ALCCS destinados a seu consumo interno ou utilização - Art. 119 do Decreto 7.212/2010
 141	Suspensão 	Remessa para Zona de Processamento de Exportação - ZPE - Art. 121 do Decreto 7.212/2010
 142	Suspensão 	Setor Automotivo - Desembaraco aduaneiro, chassis e outros - regime aduaneiro especial industrialização 87.01 a 87.05 - Art. 136, I do Decreto 7.212/2010
 143	Suspensão 	Setor Automotivo - Do estabelecimento industrial produtos 87.01 a 87.05 da TIPI - mercado interno - empresa comercial atacadista controlada por PJ encomendante do exterior. - Art. 136, II do Decreto 7.212/2010
 144	Suspensão 	Setor Automotivo - Do estabelecimento industrial - chassis e outros classificados nas posições 84.29, 84.32, 84.33, 87.01 a 87.06 e 87.11 da TIPI. - Art. 136, III do Decreto 7.212/2010
 145	Suspensão 	Setor Automotivo - Desembaraco aduaneiro, chassis e outros classificados nas posições 84.29, 84.32, 84.33, 87.01 a 87.06 e 87.11 da TIPI quando importados diretamente por estabelecimento industrial - Art. 136, IV do Decreto 7.212/2010
 146	Suspensão 	Setor Automotivo - do estabelecimento industrial materias-primas, os produtos intermediarios e os materiais de embalagem, adquiridos por fabricantes, preponderantemente, de componentes, chassis e outros classificados nos códigos 84.29, 8432.40.00, 8432.80.00, 8433.20, 8433.30.00, 8433.40.00, 8433.5 e 87.01 a 87.06 da TIPI - Art. 136, V do Decreto 7.212/2010
 147	Suspensão 	Setor Automotivo - Desembaraco aduaneiro, as materias-primas, os produtos intermediarios e os materiais de embalagem, importados diretamente por fabricantes, preponderantemente, de componentes, chassis e outros classificados nos códigos 84.29, 8432.40.00, 8432.80.00, 8433.20, 8433.30.00, 8433.40.00, 8433.5 e 87.01 a 87.06 da TIPI - Art. 136, VI do Decreto 7.212/2010
 148	Suspensão 	Bens de Informatica e Automação - materias-primas, os produtos intermediarios e os materiais de embalagem, quando adquiridos por estabelecimentos industriais fabricantes dos referidos bens. - Art. 148 do Decreto 7.212/2010
 149	Suspensão 	Reporto - Saída de Estabelecimento de maquinas e outros quando adquiridos por beneficiarios do REPORTO - Art. 166, I do Decreto 7.212/2010
 150	Suspensão 	Reporto - Desembaraco aduaneiro de maquinas e outros quando adquiridos por beneficiarios do REPORTO - Art. 166, II do Decreto 7.212/2010
 151	Suspensão 	Repes - Desembaraco aduaneiro - bens sem similar nacional importados por beneficiarios do REPES - Art. 171 do Decreto 7.212/2010
 152	Suspensão 	Recine - Saída para beneficiario do regime - Art. 14, III da Lei 12.599/2012
 153	Suspensão 	Recine - Desembaraco aduaneiro por beneficiario do regime - Art. 14, IV da Lei 12.599/2012
 154	Suspensão 	Reif - Saída para beneficiario do regime - Lei 12.794/1013, art. 8, III
 155	Suspensão 	Reif - Desembaraco aduaneiro por beneficiario do regime - Lei 12.794/1013, art. 8, IV
 156	Suspensão 	Repnbl-Redes - Saída para beneficiario do regime - Lei nº 12.715/2012, art. 30, II
 157	Suspensão 	Recompe - Saída de materias-primas e produtos intermediarios para beneficiarios do regime - Decreto nº 7.243/2010, art. 5º, I
 158	Suspensão 	Recompe - Saída de materias-primas e produtos intermediarios destinados a industrialização de equipamentos - Programa Estimulo Universidade-Empresa - Apoio a Inovação - Decreto nº 7.243/2010, art. 5º, III
 159	Suspensão 	Rio 2016 - Produtos nacionais, duraveis, uso e consumo dos eventos, adquiridos pelas pessoas juridicas mencionadas no § 2o do art. 4o da Lei nº 12.780/2013 - Lei nº 12.780/2013, Art. 13
 160	Suspensão 	Regime Especial de Admissão Temporaria nos Termos do Art. 2o da IN 1361/2013
 161	Suspensão 	Regime Especial de  Admissão Temporaria nos termos do art. 5o da IN 1361/2013
 162	Suspensão 	Regime Especial de Admissão Temporaria nos termos do art. 7o da IN 1361/2013 (Suspensão com pagamento de tributos diferidos ate a duração do regime, limitado a 100% do valor original)

 301	Isenção 	Produtos industrializados por instituições de educação ou de assistência social, destinados a uso proprio ou a distribuição gratuita a seus educandos ou assistidos - Art. 54 Inciso I do Decreto 7.212/2010
 302	Isenção 	Produtos industrializados por estabelecimentos públicos e autarquicos da Uniao, dos Estados, do Distrito Federal e dos Municipios, não destinados a comercio - Art. 54 Inciso II do Decreto 7.212/2010
 303	Isenção 	Amostras de produtos para distribuição gratuita, de diminuto ou nenhum valor comercial - Art. 54 Inciso III do Decreto 7.212/2010
 304	Isenção 	Amostras de tecidos sem valor comercial - Art. 54 Inciso IV do Decreto 7.212/2010
 305	Isenção 	Pes isolados de calcados - Art. 54 Inciso V do Decreto 7.212/2010
 306	Isenção 	Aeronaves de uso militar e suas partes e pecas, vendidas a Uniao - Art. 54 Inciso VI do Decreto 7.212/2010
 307	Isenção 	Caixões funerários - Art. 54 Inciso VII do Decreto 7.212/2010
 308	Isenção 	Papel destinado a impressão de músicas - Art. 54 Inciso VIII do Decreto 7.212/2010
 309	Isenção 	Panelas e outros artefatos semelhantes, de uso domestico, de fabricação rústica, de pedra ou barro bruto - Art. 54 Inciso IX do Decreto 7.212/2010
 310	Isenção 	Chapeus, roupas e proteção, de couro, proprios para tropeiros - Art. 54 Inciso X do Decreto 7.212/2010
 311	Isenção 	Material belico, de uso privativo das Forcas Armadas, vendido a União - Art. 54 Inciso XI do Decreto 7.212/2010
 312	Isenção 	Automovel adquirido diretamente a fabricante nacional, pelas missões diplomáticas e repartições consulares de carater permanente, ou seus integrantes, bem assim pelas representações internacionais ou regionais de que o Brasil seja membro, e seus funcionários, peritos, técnicos e consultores, de nacionalidade estrangeira, que exercam funções de carater permanente - Art. 54 Inciso XII do Decreto 7.212/2010
 313	Isenção 	Veiculo de fabricação nacional adquirido por funcionario das missões diplomaticas acreditadas junto ao Governo Brasileiro - Art. 54 Inciso XIII do Decreto 7.212/2010
 314	Isenção 	Produtos nacionais saidos diretamente para Lojas Francas - Art. 54 Inciso XIV do Decreto 7.212/2010
 315	Isenção 	Materiais e equipamentos destinados a Itaipu Binacional - Art. 54 Inciso XV do Decreto 7.212/2010
 316	Isenção 	Produtos Importados por missões diplomaticas, consulados ou organismo internacional - Art. 54 Inciso XVI do Decreto 7.212/2010
 317	Isenção 	Bagagem de passageiros desembaracada com isenção do II. - Art. 54 Inciso XVII do Decreto 7.212/2010
 318	Isenção 	Bagagem de passageiros desembaracada com pagamento do II. - Art. 54 Inciso XVIII do Decreto 7.212/2010
 319	Isenção 	Remessas postais internacionais sujeitas a tributação simplificada. - Art. 54 Inciso XIX do Decreto 7.212/2010
 320	Isenção 	Maquinas e outros destinados a pesquisa cientifica e tecnologica - Art. 54 Inciso XX do Decreto 7.212/2010
 321	Isenção 	Produtos de procedência estrangeira, isentos do II conforme Lei nº 8032/1990. - Art. 54 Inciso XXI do Decreto 7.212/2010
 322	Isenção 	Produtos de procedência estrangeira utilizados em eventos esportivos - Art. 54 Inciso XXII do Decreto 7.212/2010
 323	Isenção 	Veiculos automotores, maquinas, equipamentos, bem assim suas partes e pecas separadas, destinadas a utilização nas atividades dos Corpos de Bombeiros - Art. 54 Inciso XXIII do Decreto 7.212/2010
 324	Isenção 	Produtos importados para consumo em congressos, feiras e exposições - Art. 54 Inciso XXIV do Decreto 7.212/2010
 325	Isenção 	Bens de informática, Materia Prima, produtos intermediarios e embalagem destinados a Urnas eletrônicas - TSE - Art. 54 Inciso XXV do Decreto 7.212/2010
 326	Isenção 	Materiais, equipamentos, maquinas, aparelhos e instrumentos, bem assim os respectivos acessórios, sobressalentes e ferramentas, que os acompanhem, destinados a construção do Gasoduto Brasil - Bolivia - Art. 54 Inciso XXVI do Decreto 7.212/2010
 327	Isenção 	Partes, pecas e componentes, adquiridos por estaleiros navais brasileiros, destinados ao emprego na conservação, modernização, conversão ou reparo de embarcações registradas no Registro Especial Brasileiro - REB - Art. 54 Inciso XXVII do Decreto 7.212/2010
 328	Isenção 	Aparelhos transmissores e receptores de radiotelefonia e radiotelegrafia; veiculos para patrulhamento policial; armas e munições, destinados a orgaos de seguranca pública da União, dos Estados e do Distrito Federal - Art. 54 Inciso XXVIII do Decreto 7.212/2010
 329	Isenção 	Automoveis de passageiros de fabricação nacional destinados a utilização como taxi adquiridos por motoristas profissionais - Art. 55 Inciso I do Decreto 7.212/2010
 330	Isenção 	Automoveis de passageiros de fabricação nacional destinados a utilização como taxi por impedidos de exercer atividade por destruição, furto ou roubo do veiculo adquiridos por motoristas profissionais. - Art. 55 Inciso II do Decreto 7.212/2010
 331	Isenção 	Automoveis de passageiros de fabricação nacional destinados a utilização como taxi adquiridos por cooperativas de trabalho. - Art. 55 Inciso II do Decreto 7.212/2010
 332	Isenção 	Automoveis de passageiros de fabricação nacional, destinados a pessoas portadoras de deficiência fisica, visual, mental severa ou profunda, ou autistas - Art. 55 Inciso IV do Decreto 7.212/2010
 333	Isenção 	Produtos estrangeiros, recebidos em doação de representações diplomaticas estrangeiras sediadas no Pais, vendidos em feiras, bazares e eventos semelhantes por entidades beneficentes - Art. 67 do Decreto 7.212/2010
 334	Isenção 	Produtos industrializados na Zona Franca de Manaus - ZFM, destinados ao seu consumo interno - Art. 81 Inciso I do Decreto 7.212/2010
 335	Isenção 	Produtos industrializados na ZFM, por estabelecimentos com projetos aprovados pela SUFRAMA, destinados a comercialização em qualquer outro ponto do Território Nacional Art. 81 Inciso II do Decreto 7.212/2010
 336	Isenção 	Produtos nacionais destinados a entrada na ZFM, para seu consumo interno, utilização ou industrialização, ou ainda, para serem remetidos, por intermedio de seus entrepostos, a Amazônia Ocidental - Art. 81 Inciso III do Decreto 7.212/2010
 337	Isenção 	Produtos industrializados por estabelecimentos com projetos aprovados pela SUFRAMA, consumidos ou utilizados na Amazônia Ocidental, ou adquiridos atraves da ZFM ou de seus entrepostos na referida regiao - Art. 95 Inciso I do Decreto 7.212/2010
 338	Isenção 	Produtos de procedência estrangeira, relacionados na legislação, oriundos da ZFM e que derem entrada na Amazônia Ocidental para ali serem consumidos ou utilizados: - Art. 95 Inciso II do Decreto 7.212/2010
 339	Isenção 	Produtos elaborados com materias-primas agricolas e extrativas vegetais de produção regional, por estabelecimentos industriais localizados na Amazônia Ocidental, com projetos aprovados pela SUFRAMA - Art. 95 Inciso III do Decreto 7.212/2010
 340	Isenção 	Produtos industrializados em área de Livre Comércio - Art. 105 do Decreto 7.212/2010
 341	Isenção 	Produtos nacionais ou nacionalizados, destinados a entrada na área de Livre Comercio de Tabatinga - ALCT - Art. 107 do Decreto 7.212/2010
 342	Isenção 	Produtos nacionais ou nacionalizados, destinados a entrada na área de Livre Comercio de Guajara-Mirim - ALCGM - Art. 110 do Decreto 7.212/2010
 343	Isenção 	Produtos nacionais ou nacionalizados, destinados a entrada nas áreas de Livre Comercio de Boa Vista - ALCBV e Bonfim - ALCB - Art. 113 do Decreto 7.212/2010
 344	Isenção 	Produtos nacionais ou nacionalizados, destinados a entrada na área de Livre Comercio de Macapa e Santana - ALCMS - Art. 117 do Decreto 7.212/2010
 345	Isenção 	Produtos nacionais ou nacionalizados, destinados a entrada nas áreas de Livre Comercio de Brasileia - ALCB e de Cruzeiro do Sul - ALCCS - Art. 120 do Decreto 7.212/2010
 346	Isenção 	Recompe - equipamentos de informática - de beneficiário do regime para escolas das redes públicas de ensino federal, estadual, distrital, municipal ou nas escolas sem fins lucrativos de atendimento a pessoas com deficiência - Decreto nº 7.243/2010, art. 7º
 347	Isenção 	Rio 2016 - Importação de materiais para os jogos (medalhas, trofeus, impressos, bens não duraveis, etc.) - Lei nº 12.780/2013, Art. 4º, §1º, I
 348	Isenção 	Rio 2016 - Suspensão convertida em Isenção - Lei nº 12.780/2013, Art. 6º, I
 349	Isenção 	Rio 2016 - Empresas vinculadas ao CIO - Lei nº 12.780/2013, Art. 9º, I, d
 350	Isenção 	Rio 2016 - Saída de produtos importados pelo RIO 2016 - Lei nº 12.780/2013, Art. 10, I, d
 351	Isenção 	Rio 2016 - Produtos nacionais, não duraveis, uso e consumo dos eventos, adquiridos pelas pessoas juridicas mencionadas no § 2o do art. 4o da Lei nº 12.780/2013, Art. 12

 601	Redução 	Equipamentos e outros destinados a pesquisa e ao desenvolvimento tecnológico - Art. 72 do Decreto 7.212/2010
 602	Redução 	Equipamentos e outros destinados a empresas habilitadas no PDTI e PDTA utilizados em pesquisa e ao desenvolvimento tecnologico - Art. 73 do Decreto 7.212/2010
 603	Redução 	Microcomputadores e outros de ate R$11.000,00, unidades de disco, circuitos, etc, destinados a bens de informatica ou automação. Centro-Oeste SUDAM SUDENE - Art. 142, I do Decreto 7.212/2010
 604	Redução 	Microcomputadores e outros de ate R$11.000,00, unidades de disco, circuitos, etc, destinados a bens de informatica ou automação. - Art. 142, I do Decreto 7.212/2010
 605	Redução 	Bens de informatica não incluidos no art. 142 do Decreto 7.212/2010 - Produzidos no CentroOeste, SUDAM, SUDENE - Art. 143, I do Decreto 7.212/2010
 606	Redução 	Bens de informatica não incluidos no art. 142 do Decreto 7.212/2010 - Art. 143, II do Decreto 7.212/2010
 607	Redução 	Padis - Art. 150 do Decreto 7.212/2010

 608	Redução 	Patvd - Art. 158 do Decreto 7.212/2010

 */
