<html>
    <head>
        <meta charset="utf-8">
        <title>Etiqueta Expedição</title>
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

            .header {
                border: 1px solid black;
                padding: 5px 5px 5px 5px;
            }

            .header .img {
                min-height: 50px;
                display: inline-block;
                width: 20%;
                float: left;
                /* border: 1px solid black; */
            }

            .header .title {
                display: inline-block;
                width: 79%;
                float: right;
                text-align: center;
                /*border: 1px solid;*/
                padding-top: 25px;
            }

            .content {
                padding: 1% 10px;
                height: 140px;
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

            .content .info {
                display: inline-block;
                margin-right: 50px;
                width: 40%;
                float: right;
                /* border: 1px solid; */
            }

            .footer {
                border: 1px solid black;
                padding: 1% 10px;
                text-align: center;
            }

            .obs {
                font-size: 10pt;
            }

            .separator {
                margin: 20px 100px;
                border-top: 3px dotted black;
            }
        </style>
    </head>
    <body>
        <div class="container destinatario-container">
            <div class="header destinatario-header">
                <div class="title">
                    <h2>DESTINATÁRIO</h2>
                </div>
                <div class="img">
                    <img src="{{ $logo }}">
                </div>
            </div>
            <div class="content destinatario-content">
                <div class="info">
                    <p>
                        Pedido:<br>
                        <strong>{{ $ob_result->referencia }}</strong><br />
                        NF:<br />
                        Forma: {{ $ob_result->formaentrega }}<br />
                        Peso: {{ $ob_result->pesoliquidomercadoria }}g<br />
                        Vol: {{ $ob_result->volumemercadoria }}<br />
                        Transp: {{ $ob_result->razaotrans }}<br />
                    </p>


                </div>
                <div class="ul">
                    <ul>
                        <li>Nome: {{ $ob_result->nome_cliente }}</li>
                        <li>Endereço: {{ $ob_result->endereco_cliente }}, {{ $ob_result->numero_cliente }}</li>
                        <li>Complemento: {{ $ob_result->complemento_cliente }}</li>
                        <li>Bairro: {{ !empty($ob_result->bairro_cliente) ? $ob_result->bairro_cliente : $ob_result->adicional2 }}</li>
                        <li>CEP: <strong>{{ $ob_result->cep_cliente }}</strong></li>
                        <li>Cidade/UF: {{ !empty($ob_result->cidade_cliente) ? $ob_result->cidade_cliente : $ob_result->adicional1 }}/{{ $ob_result->siglauf_cliente }}</li>
                    </ul>

                </div>
            </div>
            <div class="footer destinatario-footer">
            {{info_sytem()}}
            </div>
        </div>
        <div class="separator"></div>
        <div class="container remetente-container">
            <div class="header remetente-header">
                <div class="title">
                    <h2>REMETENTE</h2>
                </div>
                <div class="img">
                    <img src="{{ $logo }}">
                </div>
            </div>
            <div class="content remetente-content">
                <div class="info">
                    <p>
                        Pedido:<br>
                        <strong>{{ $ob_result->referencia }}</strong><br />
                        NF:<br />
                        Forma: {{ $ob_result->formaentrega }}<br />
                        Peso: {{ $ob_result->pesoliquidomercadoria }}g<br />
                        Vol: {{ $ob_result->volumemercadoria }}<br />
                        Transp: {{ $ob_result->razaotrans }}<br />

                    </p>
                </div>
                <div class="ul">
                    <ul>
                        <li>Nome: {{ $ob_result->fantasia_loja }}</li>
                        <li>Endereço: {{ $ob_result->endereco_loja }}, {{ $ob_result->numero_loja }}</li>
                        <li>Complemento: {{ $ob_result->complemento_loja }}</li>
                        <li>CEP: <strong>{{ $ob_result->cep_loja }}</strong></li>
                        <li>Cidade/UF: {{ $ob_result->cidade_loja }}/{{ $ob_result->siglauf_loja }}</li>
                    </ul>
                </div>
            </div>
            <div class="footer remetente-footer">
            {{info_sytem()}}
            </div>
        </div>
        <div class="separator"></div>
        <div class="container controle-container">
            <div class="header controle-header">
                <div class="title">
                    <h2>CONTROLE INTERNO REMETENTE</h2>
                    <p class="obs">OBS: Guarde esta via junto com o código de rastreio gerado por sua transportadora.</p>
                </div>
                <div class="img">
                    <img src="{{ $logo }}">
                </div>
            </div>
            <div class="content controle-content">
                <div class="info">
                    <p>
                        Pedido:<br>
                        <strong>{{ $ob_result->referencia }}</strong>
                        <br />
                        NF:<br />
                        Forma: {{ $ob_result->formaentrega }}<br />
                        Peso: {{ $ob_result->pesoliquidomercadoria }}g<br />
                        Vol: {{ $ob_result->volumemercadoria }}<br />
                        Transp: {{ $ob_result->razaotrans }}<br />
                    </p>
                </div>
                <div class="ul">
                    <ul>
                        <li>Nº Rastreio.: </li>
                        <li>Nome: {{ $ob_result->nome_cliente }}</li>
                        <li>Endereço: {{ $ob_result->endereco_cliente }}, {{ $ob_result->numero_cliente }}</li>
                        <li>Complemento: {{ $ob_result->complemento_cliente }}</li>
                        <li>Bairro: {{ !empty($ob_result->bairro_cliente) ? $ob_result->bairro_cliente : $ob_result->adicional2 }}</li>
                        <li>CEP: <strong>{{ $ob_result->cep_cliente }}</strong></li>
                        <li>Cidade/UF: {{ !empty($ob_result->cidade_cliente) ? $ob_result->cidade_cliente : $ob_result->adicional1 }}/{{ $ob_result->siglauf_cliente }}</li>
                    </ul>
                </div>
            </div>
            <div class="footer controle-footer">
            {{info_sytem()}}
            </div>
        </div>
    </body>
</html>
