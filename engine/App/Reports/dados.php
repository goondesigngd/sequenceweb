<?php

$faker = Faker\Factory::create("pt_BR");

$totalVendas = 0;
$dados = array();

for($i = 1; $i <= 50; $i++) {
    $total = $faker->randomFloat(2, 0, 99999);
    $totalVendas += $total;

    array_push($dados, array(
        new Celula("numero", $i),
        new Celula("referencia", $faker->randomNumber(6)),
        new Celula("cliente", $faker->name),
        new Celula("data", $faker->dateTimeInInterval("2018-08-01", "+ 1 month", null)->format("d/m/Y")),
        new Celula("status", "Finalizado"),
        new Celula("total", $total)
    ));
}

$colunas = new ListaDeColunas(
    array(
        new Coluna("numero", "Número", "N"),
        new Coluna("referencia", "Referência", "N"),
        new Coluna("cliente", "Cliente"),
        new Coluna("data", "Data"),
        new Coluna("status", "Status"),
        new Coluna("total", "Total", "M")
    )
);

$totais = array(
    new Celula("total", $totalVendas)
);