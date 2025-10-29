<html>
    <head>
        <meta charset="utf-8">
        <title>Voucher de Evento</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                font-size: 10pt;
                padding: 0px;
                margin:0px;
            }

            .global{
                width: 800px;
                padding:10px;
                margin:auto;
            }

            .global h3{
                text-align:center;
                font-size: 20px;
            }

            .global img{
                width: 150px;
            }

            .msg-top{
                width:100%;
                padding:5px;
                text-align:center;
            }

            .global table{
                width:100%;
            }

            .global table tr td{
                /* border:solid 1px; */
                padding:5px;
            }

            .header {
                border: 1px dotted black;
            }

            .base-apoio{

                border: 1px dotted black;
                margin-bottom:5px;

            }

            .header table tr td p {
               font-size:14px;
            }

            .content {
                padding:5px;
                border: 1px dotted;
                margin:5px 0px 5px 0px;
            }

            .content .info{
                padding: 30px 0px 30px 30px;
            }

            .content .info p{
                padding:0px;
                margin:0px 0px 10px 0px;
            }

            .content .ul {
                margin-left: 50px;
                display: inline-block;
                width: 45%;
                float: left;
                /* border: 1px solid; */
            }

            li {
                list-style-type: none;
            }

            .content {

                font-size:18px;

                /* border: 1px solid; */
            }

            .footer {
                border: 1px dotted black;
                padding: 1% 10px;
                text-align: center;
            }

            .separator {
                margin: 20px 100px;
                border-top: 3px dotted black;
            }

        </style>
    </head>
    <body>
        <div class="global">

            <p class="msg-top">Imprima e apresente este voucher na entrada do evento</p>

            <div class="header">

                <table>
                    <tr>
                        <td>
                            <img src="{{ $logo }}">
                        </td>
                        <td>
                            <h3>VOUCHER DE COQUETEL Nº 345</h3>
                            <p>
                                <strong> Evento </strong>{{$ob_evento->titulo}}<br>
                                <strong> Local </strong>Hotel Vitoria Dolllonder - rua das marias, 123 - Planalto - Bento gonçalves - RS <br>
                                <strong> Data do Evento</strong> {{get_data_format($ob_evento->datainicio)}} às {{$ob_evento->horainicio}}<br>
                            </p>
                        </td>
                        <td>
                            <img src="{{ $logo }}">
                        </td>
                    <tr>
                </table>

            </div>

            @php($total_part = 0)

            <div class="content">
                <div class="info">

                    <p>Piloto: <strong>{{$ob_result->nomepiloto}}</strong> </p>
                    @php($total_part += 1 )

                    <p>Navegador: <strong>{{$ob_result->nomenavega}}</strong> </p>
                    @php($total_part += 1 )

                    <p>Participantes Extras: <strong>{{$ob_result->qtdextcoqu}}</strong></p>

                    @php($total_part += (int) $ob_result->qtdextcoqu )

                    <p>Total Participantes: <strong>{{$total_part}}</strong> </p>
                </div>
            </div>

            <div class="content">
                <div class="info">
                    <p>Inscrição realizada no dia {{get_data_format($ob_result->datacadast)}}</p>
                </div>
            </div>

            <div class="base-apoio">

                <table>
                    <tr>
                        <td>
                            <p>Este voucher é valido somente para o dia {{get_data_format($ob_evento->datainicio)}}</p>
                        </td>
                        <td>
                            <table>
                                <tr>
                                    <td>
                                        <strong>
                                            APOIO
                                        </strong>
                                        <p>RESTAURANTE TOP 10</p>
                                    </td>
                                    <td>
                                        <img src="{{ $logo }}">
                                    </td>
                                </tr>
                            </table>
                        </td>
                    <tr>
                </table>

            </div>


            <div class="footer destinatario-footer">
            {{info_sytem()}}
            </div>
        </div>

    </body>
</html>
