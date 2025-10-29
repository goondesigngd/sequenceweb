<html>
    <head>
        <meta charset="utf-8">
        <title>Recibo de EPI</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                font-size: 10pt;
                padding: 0px;
                margin:0px;
            }

            h2 {
                font-size: 12pt;
            }

            table {
                border-collapse: collapse;
            }

            table, th, td {
                border: 1px solid black;
            }

            th, td {
                padding: 5px;
                text-align: left;
            }

            th {
                text-align: center;
            }

            div.signature-container {
                height: 100px;
                width: 500px;
            }

            div.signature {
                height: 100px;
                width: 500px;
                border-bottom: 1px solid black;
            }

            div.signature-container p {
                text-align: center;
            }
            
            p.text {
                margin-top: 50px;
                text-align: justify;
            }

            div.title-container {
                margin-bottom: 50px;
            }

            div.logo {
                width: 100px; 
                height: 100px; 
                float: left;
            }

            div.title {
                width: 600px; 
                height: 95px; 
                float: left; 
                text-align: center;
            }

            th.number-column {
                width: 20px;
            }

            th.epi-column {
                width: 300px;
            }

            th.ca-column {
                width: 100px;
            }

            th.qtde-column {
                width: 30px;
            }

            th.data-column {
                width: 150px;
            }

            th.motivo-column {
                width: 100px;
            }
        </style>
    </head>
    <body>
        <div class="title-container">
            <div class="logo">
                <img src="{{ $logo }}">
            </div>
            <div class="title">
                @if($movimento->funcionario)
                    <h1>RECIBO DE ENTREGA DE EPI's</h1>
                @else
                    <h1>RELAÇÃO DE EQUIPAMENTOS <br> PARA ENTREGA</h1>
                @endif
                <h2>{{ $movimento->cliente }}</h2>
            </div>
        </div>
        <p>
            <span><strong>Movimento N:</strong> {{ ($movimento->codmovimentoepi) }} </span><br>
            <span><strong>Data/Hora Movimento:</strong> {{ Helpers::getManipuledDataFromDB($movimento->datamovimento) }} {{ $movimento->horamovimento }}</span><br>
            @if($movimento->funcionario)
                <span><strong>Funcionário:</strong> {{ $movimento->funcionario }}</span><br>
            @endif
        </p>
        <h2>Itens</h2>
        <table>
            <tr>
                <th class="number-column">#</th>
                <th class="epi-column">EPI</th>
                <th class="ca-column">CA</th>
                <th class="qtde-column">Qtde.</th>
                <th class="data-column">Data</th>
                <th class="motivo-column">Motivo</th>
            </tr>
            @foreach($itens as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->produto }}</td>
                    <td>{{ $item->ca }}</td>
                    <td>{{ $item->quantidade }}</td>
                    <td>{{ Helpers::getManipuledDataFromDB($movimento->datamovimento) }} {{ $movimento->horamovimento }}</td>
                    <td>{{ $item->motivo }}</td>
                </tr>
            @endforeach
        </table>
        @if($movimento->funcionario)
            <p class="text">Declaro que recebi os Epis abaixo relacionados e recebi instruções para o uso adequado, sendo de minha responsabilidade: o uso efetivo durante a jornada de trabalho, a guarda e higienização. Fui instruído a solicitar a troca caso o EPI esteja danificado (rasgado, furado, com sujidades excessivas ou saturado).</p>
        @endif
        <div class="signature-container">
            <div class="signature"></div>
            @if($movimento->funcionario)
                <p>Funcionário: {{ $movimento->funcionario }}</p>
            @else
                <p>Empresa: {{ $movimento->cliente }}</p>
            @endif
        </div>
    </body>
</html>
