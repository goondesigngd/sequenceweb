<html>
    <head>
        <meta charset="utf-8">
        <title>Impressão do Scout</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                font-size: 10pt;
                padding: 0px;
                margin: 0px;
            }

            table {
                border-collapse: collapse; 
                width: 100%;
            }
            
            table td {
                border: 1px solid black;
                padding: 5px 10px;
                background-color: white;
            }
            
            table th {
                border: 1px solid black;
                padding: 5px 10px;
                color: black;
                background-color: #CCC;
            }

            .num-cell {
                width: 30px;
            }

            .space-cell {
                width: 50px;
            }

            p {
                padding: 0px;
                margin: 0px;
            }

            title {
                font-size: 14pt;
            }

            li {
                list-style-type: none;
            }

            .block {
                padding: 5px 5px 5px 5px;
            }

            .floatside{
                float: left;
            }

            .centralize{
                text-align: center;
            }

            .right{
                text-align: right;
            }

            .img {
                min-height: 50px;
                display: block;
                width: 20%;
            }

            .ul{
                display: block;
                width: 100%;
                padding: 0px;
                margin: 0px;
            }

            .col1{
                width: 350px;
            }

            .col2{
                width: 200px;
            }

            .full{
                width: 100%;
            }

            .separator {
                margin: 5px;
            }

            .footer {
                border: 1px solid black;
                padding: 1% 10px;
                text-align: center;
            }
        </style>
    </head>
    <body>
        <div class="page">
            <div class="block centralize">
                <p class="title"><strong>SCOUT DE AVALIAÇÃO TÉCNICA</strong></p>
            </div>
            <div class="separator"></div>
            <div class="block">
                <div class="img floatside">
                    <img src="{{ $logo }}" />
                </div>
                <ul class="ul col1 floatside">
                    <li>Categoria: {{ $ac_result->categoria }}</li>
                    <li>Turma: {{ $ac_result->turma }}</li>
                    <li>Local: {{ $ac_result->local }}</li>
                </ul>
                <ul class="ul col2">
                    <li>Técnico: {{ $ac_result->fornecedor }}</li>
                    <li>Finalidade: {{ $ac_result->finalidade }}</li>
                    <li>Data/Hora: {{ get_data_format($ac_result->dataabertura) }} {{ $ac_result->horaabertura }}</li>
                </ul>
            </div>
            <div class="separator"></div>
            <div class="block">
                <table>
                    <thead>
                        <tr>
                            <th>Nº</th>
                            <th>Atleta</th>
                            @foreach($perg_result as $pergunta)
                                <th>{{ $pergunta->abreviacao }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($atl_result as $i => $atleta)
                            <tr>
                                <td class="num-cell">{{ $i + 1 }}</td>
                                <td>{{ $atleta->nome }}</td>
                                @foreach($perg_result as $pergunta)
                                    <td class="space-cell">&nbsp;</td>
                                @endforeach
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="2">Totais:</td>
                            @foreach($perg_result as $pergunta)
                                <td class="space-cell">&nbsp;</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="separator"></div>
            <div class="">
                <p class="title"><strong>Legenda</strong></p>
            </div>
            <div class="block">
                @foreach($perg_result as $i => $pergunta)
                    @if($i > 0) 
                         - 
                    @endif
                    <strong>{{ $pergunta->abreviacao }}</strong>: {{ $pergunta->pergunta }}
                @endforeach
            </div>
        </div>
        <div class="separator"></div>
        <div class="footer controle-footer">
            {{ info_sytem() }}
        </div>
    </body>
</html>
