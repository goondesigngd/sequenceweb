<html>
    <head>
        <meta charset="utf-8">
        <title>DRE Horinzontal</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                font-size: 10pt;
                padding: 0px;
                margin:0px;
            }

            h2 {
                font-size: 14pt;
            }

            .h-line{
                border:solid 1px;
                width:6000px;
            }

            table {
                width:500px;
                float:left;
                padding:10px;
            }

            table tr th, table tr td{
                border:solid 1px;
                padding:5px;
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
                /*height:300px;*/
            }

            .floatside{
                float: left;
            }

            .centralize{
                text-align:center;
            }

            .img {
                min-height: 50px;
                display: block;
                width: 20%;

                /* border: 1px solid black; */
            }

            .c-red{
                color:red;
            }

            .c-blue{
                color:blue;
            }

            .right{
                text-align:right;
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

            .separator {
                margin: 5px;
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
                <p class="title"><strong>DRE Horizontal</strong></p>
            </div>

            <div class="separator"></div>


            <div>

                <div class="img floatside">
                    <img src="{{ $logo }}" />
                </div>

                <ul class="ul col1 floatside">
                    <li><strong>{{ $ob_result->razao }}</strong></li>
                    <li>Endereço: {{ $ob_result->endereco }}, {{ $ob_result->numero }}</li>
                    <li>Complemento: {{ $ob_result->complemento }}</li>
                    <li>CEP: {{ $ob_result->cep }}</li>
                    <li>Cidade/UF: {{ $ob_result->cidade }}</li>
                </ul>

            </div>

            <div class="separator"></div>

            <div class="h-line">

                @for ($i = 0; $i < getCounter($ob_meses); $i++)

                @php($total = 0)

                    <table border="0" cellspacing="0" >
                        <tr>
                            <th>Código</th>
                            <th>Contas {{$ob_meses[$i][0]->mes}} {{$ob_meses[$i][0]->ano}}</th>
                            <th>Valor</th>
                        </tr>

                        
                        
                            @foreach ($ob_meses[$i] as $key => $value)


                            @if(empty($value->codigocontabil))
                                @break
                            @endif

                                <tr class="{{$value->valorconta < 0 ? 'c-red' : 'c-blue'}}">
                                    <td>{{$value->codigocontabil}}</td>
                                    <td>{{$value->conta}}</td>
                                    <td class="right">{{get_currency_format($value->valorconta)}}</td>
                                </tr>

                                @php($total += $value->valorconta)

                            @endforeach

                        

                        <tr class="{{$total < 0 ? 'c-red' : 'c-blue'}}">
                            <th></th>
                            <th class="right">Total</th>
                            <th class="right">{{get_currency_format($total)}}</th>
                        </tr>

                    </table>

                @endfor


            </div>

            <div class="separator"></div>


        </div>

        <div class="separator"></div>

        <div class="footer controle-footer">
        {{info_sytem()}}
        </div>

    </body>
</html>
