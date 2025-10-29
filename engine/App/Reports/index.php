<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/classes/utils/Cabecalho.php';
require_once __DIR__ . '/classes/utils/Rodape.php';
require_once __DIR__ . '/classes/pdf/ConfiguracaoPagina.php';
require_once __DIR__ . '/classes/pdf/GeradorDePdf.php';
require_once __DIR__ . '/classes/reports/utils/Corpo.php';
require_once __DIR__ . '/classes/reports/Coluna.php';
require_once __DIR__ . '/classes/reports/Celula.php';
require_once __DIR__ . '/classes/reports/ListaDeColunas.php';
require_once __DIR__ . '/classes/reports/GeradorDeRelatorio.php';

include "dados.php";

$gerador = new GeradorDeRelatorio("Relatório de Vendas", $dados, $colunas, $totais, "De 01/08/2018 até 31/08/2018", "Status Finalizado", "Relatório de Vendas na Loja Virtual", "relatório, vendas, loja virtual");
$gerador->gerar();