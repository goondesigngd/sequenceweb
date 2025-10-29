<html>
    <head>
        <meta charset="utf-8">
        <title>Impressão do Atendimento Clínico</title>
        <style>

            body, table, table tbody tr td, table thead tr th, table tfoot tr th {
                font-family: Arial, sans-serif;
                font-size: 10pt;
                padding: 0px;
                margin:0px;
            }

            table{
                width: 100%;
            }

            table thead tr th{
                background-color: #999;
                padding: 5px;
            }


            table tbody tr td{
                padding: 0px;
                margin-top:50px;
                font-size: 8pt;
                border-bottom:1px dotted black;
            }

            p{
                padding: 0px;
                margin:0px;
            }

            title {
                font-size: 14pt;
            }

            li {
                list-style-type: none;
            }

            .block {
                border: 1px dotted black;
                padding: 5px 5px 5px 5px;
            }

            .floatside{
                float: left;
            }

            .centralize{
                text-align:center;
            }

            .right{
                text-align:right;
            }

            .img {
                min-height: 50px;
                display: block;
                width: 20%;

                /* border: 1px solid black; */
            }

            .ul{
                display: block;
                width: 100%;
                /* border: 1px solid; */
                padding: 0px;
                margin:0px;
            }

            .col1{
                width:350px;
            }

            .col2{
                width:200px;
            }

            .col3{
                width:300px;
            }

            .full{
                width:100%;
            }

            .separator {
                margin: 5px;

            }

            .footer {
                border: 1px dotted black;
                padding: 1% 10px;
                text-align: center;
            }

        </style>
    </head>

    <body>

        <div class="page">

            <div class="block centralize">
                <p class="title"><strong>Atendimento Clínico</strong></p>
            </div>

            <div class="separator"></div>


            <div class="block">

                <div class="img floatside">
                    <img src="{{ $logo }}" />
                </div>

                <ul class="ul col1 floatside">
                    <li><strong>{{ $ob_result->fantasia_loja }}</strong></li>
                    <li>Endereço: {{ $ob_result->endereco_loja }}{{ (!empty($ob_result->numero_loja) ? ', '.$ob_result->numero_loja : '') }}</li>
                    <li>Complemento: {{ $ob_result->complemento_loja }}</li>
                    <li>CEP: {{ $ob_result->cep_loja }}</li>
                    <li>Cidade/UF: {{ $ob_result->cidade_loja }} {{ !empty($ob_result->siglauf_loja) ? '/'.$ob_result->siglauf_loja : '' }}</li>
                </ul>

                <ul class="ul col2">
                    <li> Atendimento Nº: <strong>{{ $ob_result->codatendimentoclinico }}</strong></li>
                    <li>Data: <strong>{{ get_data_format($ob_result->dataabertura) }} {{ $ob_result->horaabertura }}</strong></li>
                </ul>

            </div>

            <div class="separator"></div>

            <div class="block">

                <ul class="ul col1 floatside">
                    <li>Paciente: <strong>{{ $ob_result->paciente }}</strong></li>
                    <li>Finalidade: <strong>{{ $ob_result->finalidadeatendimentoclinico }}</strong></li>
                </ul>

                <ul class="ul col1">
                    <li>Profissional: <strong>{{ $ob_result->profissional }}</strong></li>
                </ul>

            </div>

            @if(!empty($ob_result->informacoes))
            <div class="separator"></div>
            <div class="">
                <p class="title"><strong>Questionário de Atendimento</strong></p>
            </div>

            <div class="block">

                <ul class="ul">
                        <li> {!! nl2br($ob_result->informacoes) !!}</li>
                </ul>

            </div>
            @endif

            @if(!empty($ob_result->anotacoes))
            <div class="separator"></div>

            <div class="">
                <p class="title"><strong>Anotações do Atendimento</strong></p>
            </div>

            <div class="block">

                <ul class="ul">
                        <li> {!! nl2br($ob_result->anotacoes) !!}</li>
                </ul>

            </div>
            @endif


            @if(!empty($ob_result->parecer))
            <div class="separator"></div>

            <div class="">
                <p class="title"><strong>Parecer</strong></p>
            </div>

            <div class="block">

                <ul class="ul">
                        <li> {!! nl2br($ob_result->parecer) !!}</li>
                </ul>

            </div>
            @endif



        </div>
        <div class="separator"></div>
        <div class="footer controle-footer">
            {{info_sytem()}}
            </div>

    </body>
</html>
