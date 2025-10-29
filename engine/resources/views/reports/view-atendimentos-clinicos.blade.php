<html>
    <head>
        <meta charset="utf-8">
        <title>Relatório de Atendimentos Clínicos</title>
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

            .internal-separator {
                border-top: 1px dotted black;
                clear:left;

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
                <p class="title"><strong>Histórico de Atendimentos Clínicos </strong></p>
            </div>

            <div class="separator"></div>

            @for ($i = 0; $i < getCounter($ob_result); $i++)

            <div class="block">

                <ul class="ul col1 floatside">
                        <li><strong>Antendimento Nº:</strong> {{ $ob_result[$i]->codatendimentoclinico }} </li>
                        <li><strong>Profissional:</strong> {{ $ob_result[$i]->profissional }} </li>
                        <li><strong>Paciente:</strong> {{ $ob_result[$i]->paciente }} </li>
                </ul>

                <ul class="ul col3">
                        <li> <br></li>
                        <li><strong>Data:</strong> {{ get_data_format($ob_result[$i]->dataabertura) }} {{ $ob_result[$i]->horaabertura }} </li>
                        <li><strong>Finalidade:</strong> {{ $ob_result[$i]->finalidadeatendimentoclinico }} </li>
                </ul>
                <div class="internal-separator" ></div>
                <br>
                <ul class="ul col1">
                    <li><strong>Informações:</strong> 
                    <br>
                    <br>
                    {!! nl2br($ob_result[$i]->informacoes) !!} </li>
                    
                    <li><strong>Anotações:</strong> 
                    <br>
                    <br>
                    {!! nl2br($ob_result[$i]->anotacoes) !!} </li>

                    <li><strong>Parecer:</strong> 
                    <br>
                    <br>
                    {!! nl2br($ob_result[$i]->parecer) !!} </li>

                </ul>

            </div>

            <div class="separator"></div>

            @endfor



        </div>

        <div class="footer controle-footer">
            {{info_sytem()}}
            </div>

    </body>
</html>
