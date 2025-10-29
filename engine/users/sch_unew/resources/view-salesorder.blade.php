<html>
    <head>
        <meta charset="utf-8">
        <title>Impressão do Pedido de Vendas - Unew</title>
        <style>
            body, table, table tbody tr td, table thead tr th, table tfoot tr th {
                font-family: Arial, sans-serif;
                font-size: 10pt;
                padding: 0px;
                margin: 0px;
            }

            table {
                width: 100%;
            }

            table thead tr th {
                background-color: #BEBEBE;
                padding: 5px;
                font-size: 8pt;
            }

            table tbody tr td {
                padding: 0px;
                margin-top: 50px;
                font-size: 8pt;
                border-bottom: 1px dotted black;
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
                border: 1px dotted black;
                padding: 5px 5px 5px 5px;
            }

            .floatside {
                float: left;
            }

            .centralize {
                text-align: center;
            }

            .right {
                text-align: right;
            }

            .img {
                min-height: 50px;
                display: block;
                width: 20%;
            }

            .ul {
                display: block;
                width: 100%;
                padding: 0px;
                margin:0px;
            }

            .col1 {
                width:350px;
            }

            .col2 {
                width:200px;
            }

            .col3 {
                width:300px;
            }

            .full {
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

            .heading {
                display: block;
                width: 100%;
                text-align: center;
                font-size: 8pt;
                font-weight: bold;
                line-height: 2;
            }
        </style>
    </head>
    <body>
        <div class="page">
            <div class="block centralize">
                <p class="title"><strong>[ PEDIDO DE VENDAS - UNEW]</strong></p>
            </div>
            <div class="separator"></div>
            <div class="block">
                <div class="img floatside">
                    <img src="{{ $logo }}" />
                </div>
                <ul class="ul col1 floatside">
                    <li><strong>{{ $ob_result->razao_loja }}</strong></li>
                    <li>Endereço: {{ $ob_result->endereco_loja }}{{ (!empty($ob_result->numero_loja) ? ', '.$ob_result->numero_loja : '') }}</li>
                    <li>Complemento: {{ $ob_result->complemento_loja }}</li>
                    <li>CEP: {{ $ob_result->cep_loja }}</li>
                    <li>Cidade/UF: {{ $ob_result->cidade_loja }} {{ !empty($ob_result->siglauf_loja) ? '/'.$ob_result->siglauf_loja : '' }}</li>
                </ul>
                <ul class="ul col2">
                    <li>Pedido Nº: <strong>{{ $ob_result->referencia }}</strong></li>
                    <li>Data: <strong>{{ get_data_format($ob_result->emissao) }}</strong></li>
                    <li>Etapa: <strong>{{ $ob_result->etapa }}</strong></li>
                    <li>Prev. Entrega: <strong>{{ get_data_format($ob_result->dataprevisaoentrega) }}</strong></li>
                </ul>
            </div>
            <div class="separator"></div>
            <div class="">
                <p class="title"><strong>Informações</strong></p>
            </div>
            <div class="block">
                <ul class="ul col1 floatside">
                    <li><strong>Código:</strong> {{ $ob_result->codcliente }}</li>
                    <li><strong>Nome:</strong> {{ $ob_result->nome_cliente }}</li>
                    <li><strong>Endereço:</strong> {{ $ob_result->endereco_cliente }} {{ !empty($ob_result->numero_cliente) ? ', '.$ob_result->numero_cliente : '' }}</li>
                    <li><strong>Complemento:</strong> {{ $ob_result->complemento_cliente }}</li>
                    <li><strong>Bairro:</strong> {{ !empty($ob_result->bairro_cliente) ? $ob_result->bairro_cliente : $ob_result->adicional2 }}</li>
                    <li><strong>CEP: </strong>{{ $ob_result->cep_cliente }}</li>
                    <li><strong>Cidade/UF:</strong> {{ !empty($ob_result->cidade_cliente) ? $ob_result->cidade_cliente : $ob_result->adicional1 }} {{ !empty($ob_result->siglauf_cliente) ? '/'.$ob_result->siglauf_cliente : '' }}</li>
                </ul>
                <ul class="ul col3">
                    <li><strong>Telefone:</strong> {{ $ob_result->telefone_cliente }}</li>
                    <li><strong>Celular:</strong> {{ $ob_result->celular_cliente }}</li>
                    <li><strong>E-mail:</strong> {{ $ob_result->email_cliente }}</li>
                    <li><strong>CPF/CNPJ:</strong> {{ $ob_result->cpf_cliente }}</li>
                    <li><strong>RG/IE:</strong> {{ $ob_result->rg_cliente }}</li>
                    <!-- <li><strong>Usuário:</strong> {{ $ob_result->usuario }}</li> -->
                    @if($ob_result->fornecedor)
                        <li><strong>Ven/Rep:</strong> {{ $ob_result->fornecedor }}</li>
                    @endif
                </ul>
                <br>
                <ul class="ul">
                    <p>{!! nl2br($ob_result->observacoes) !!}</p>
                </ul>
            </div>
            <div class="separator"></div>
            <div class="">
                <p class="title"><strong>Itens do Pedido</strong></p>
            </div>
                @php($total_produtos = 0)
                @foreach($prod_result as $produto)
                <div class="block">
                    <table>
                        <thead>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Item/Produto</td>
                                <td>{{$produto->item}} / {{$produto->produto}} - {{$produto->sku}}</td>
                                <td>Tecido </td>
                                <td>YYY</td>
                            </tr>
                            @php($arr_data = textToArray((string)$produto->textocomplementar))
                            <tr>
                                <td>Gola Nº</td>
                                <td>{{getVal($arr_data,"_nome-gola")}}</td>
                                <td>Estampa</td>
                                <td>{{getVal($arr_data,"_nome-estampa")}}</td>
                            </tr>
                            <tr>
                                <td>Nº Molde</td>
                                <td>{{getVal($arr_data,"_numero-molde")}}</td>
                                <td>Nº Calandra</td>
                                <td>{{getVal($arr_data,"_numero-calandra")}}</td>
                            </tr>
                            <tr>
                                <td>Obs item</td>
                                <td colspan="3">{{$produto->descricaocomplementar}}</td>
                            </tr>
                        </tbody>
                    </table>
                    <table>
                        <tbody>
                            <tr>
                                <td>
                                    <table>
                                        <tbody>
                                            <tr>
                                                <td><strong>Tamanho</strong></td>
                                                <td><strong>Quantidade</strong></td>
                                                <td><strong>Nome</strong></td>
                                                <td><strong>Número</strong></td>
                                                <td><strong>Apelido</strong></td>
                                                <td><strong>Sangue</strong></td>
                                                <td><strong>Valor Unitário</strong></td>
                                                <td><strong>Valor Total</strong></td>
                                            </tr>
                                            @php($sub_total = 0)
                                            @if(!empty($produto->datainfprodproj))
                                                @php($arr_tm = (new Utils())->jsonDecodeTools(utf8_encode(base64_decode($produto->datainfprodproj))));

                                                @foreach($arr_tm->items as $tmg)
                                                    @if($tmg->quantidade > 0)
                                                    <tr>
                                                        <td>{{$tmg->tamanho}}</td>
                                                        <td>{{$tmg->quantidade}}</td>
                                                        @php($sub_total += $tmg->quantidade)
                                                        <td>{{$tmg->nome}}</td>
                                                        <td>{{$tmg->numero}}</td>
                                                        <td>{{$tmg->apelido}}</td>
                                                        <td>{{$tmg->sangue}}</td>
                                                        <td>{{get_currency_format($tmg->valorunitario)}}</td>
                                                        <td>{{get_currency_format($tmg->valortotal)}}</td>
                                                    </tr>
                                                    @endif
                                                @endforeach
                                            @endif
                                            <tr>
                                                <td><strong>Sub Total</strong></td>
                                                <td><strong>{{$sub_total}}</strong></td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div>
                        <div class="heading"><strong>Layout Nº {{$produto->codfile}}</strong></div>
                        <img src="{{Helpers::getUrlFile($produto->codfile)}}">
                    </div>
                </div>
                <br>
                @endforeach
        </div>
        <div class="separator"></div>
        <div class="footer controle-footer">
            {{info_sytem()}}
        </div>
    </body>
</html>
