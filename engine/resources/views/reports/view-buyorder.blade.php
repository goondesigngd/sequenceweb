<html>
    <head>
        <meta charset="utf-8">
        <title>Impressão do Pedido de Compra</title>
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
                <p class="title"><strong>[ PEDIDO DE COMPRAS ]</strong></p>
            </div>

            <div class="separator"></div>

            <div class="block">

                <div class="img floatside">
                    <img src="{{ $logo }}" />
                </div>

                <ul class="ul col1 floatside">
                    <li><strong>{{ $ob_result->fantasia_loja }}</strong></li>
                    <li>Endereço: {{ $ob_result->endereco_loja }}, {{ $ob_result->numero_loja }}</li>
                    <li>Complemento: {{ $ob_result->complemento_loja }}</li>
                    <li>CEP: {{ $ob_result->cep_loja }}</li>
                    <li>Cidade/UF: {{ $ob_result->cidade_loja }}/{{ $ob_result->siglauf_loja }}</li>
                </ul>
                <ul class="ul col2">
                    <li>Pedido Nº: <strong>{{ $ob_result->codpedidocompra }}</strong></li>
                    <li>Referência Nº: <strong>{{ $ob_result->referencia }}</strong></li>
                    <li>Data: <strong>{{ get_data_format($ob_result->dataemissao) }}</strong></li>
                    <li>Etapa: <strong>{{ $ob_result->etapapedidocompra }}</strong></li>

                </ul>

            </div>

            <div class="separator"></div>

            <div class="">
            <p class="title"><strong>Dados do Fornecedor</strong></p>
            </div>

            <div class="block">

                <ul class="ul col1 floatside">
                        <li><strong>Nome:</strong> {{ $ob_result->codfornecedor }} - {{ $ob_result->razao_fornecedor }}</li>
                        <li><strong>Endereço:</strong> {{ $ob_result->endereco_fornecedor }}, {{ $ob_result->numero_fornecedor }}</li>
                        <li><strong>Complemento:</strong> {{ $ob_result->complemento_fornecedor }}</li>
                        <li><strong>Bairro:</strong> {{ !empty($ob_result->bairro_fornecedor) ? $ob_result->bairro_fornecedor : "" }}</li>
                        <li><strong>CEP: </strong>{{ $ob_result->cep_fornecedor }}</li>
                        <li><strong>Cidade/UF:</strong> {{ !empty($ob_result->cidade_fornecedor) ? $ob_result->cidade_fornecedor : "" }}/{{ $ob_result->siglauf_fornecedor }}</li>
                </ul>
                <ul class="ul col3">
                    <li><strong>Telefone:</strong> {{ $ob_result->fone_fornecedor }}</li>
                    <li><strong>Celular:</strong> {{ $ob_result->cel_fornecedor }}</li>
                    <li><strong>E-mail:</strong> {{ $ob_result->email_fornecedor }}</li>
                    <li><strong>CNPJ:</strong> {{ $ob_result->cnpj_fornecedor }}</li>
                    <li><strong>IE:</strong> {{ $ob_result->ie_fornecedor }}</li>
                </ul>

            </div>

            <div class="separator"></div>

            <div class="">
            <p class="title"><strong>Dados do Comprador </strong></p>
            </div>

            <div class="block">

                <ul class="ul col1 floatside">
                        <li><strong>Nome:</strong> {{ $ob_result->codcadastro }} - {{ $ob_result->nome_cliente }}</li>
                        <li><strong>Endereço:</strong> {{ $ob_result->endereco_cliente }}, {{ $ob_result->numero_cliente }}</li>
                        <li><strong>Complemento:</strong> {{ $ob_result->complemento_cliente }}</li>
                        <li><strong>Bairro:</strong> {{ !empty($ob_result->bairro_cliente) ? $ob_result->bairro_cliente : $ob_result->adicional2 }}</li>
                        <li><strong>CEP: </strong>{{ $ob_result->cep_cliente }}</li>
                        <li><strong>Cidade/UF:</strong> {{ !empty($ob_result->cidade_cliente) ? $ob_result->cidade_cliente : $ob_result->adicional1 }}/{{ $ob_result->siglauf_cliente }}</li>
                </ul>
                <ul class="ul col3">
                    <li><strong>Telefone:</strong> {{ $ob_result->telefone_cliente }}</li>
                    <li><strong>Celular:</strong> {{ $ob_result->celular_cliente }}</li>
                    <li><strong>E-mail:</strong> {{ $ob_result->email_cliente }}</li>
                    <li><strong>CPF/CNPJ:</strong> {{ $ob_result->cpf_cliente }}</li>
                    <li><strong>RG/IE:</strong> {{ $ob_result->rg_cliente }}</li>
                    <li><strong>Usuário:</strong> {{ $ob_result->usuario }}</li>
                </ul>

            </div>

            <div class="separator"></div>

            <div class="">
                <p class="title"><strong>Item(s) do Pedido</strong></p>
            </div>

            <div class="block">

                <table>
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Ref./SKU</th>
                            <!-- <th>Ref.Fabric</th> -->
                            <th>Produto</th>
                            <th>Qtd</th>
                            <th>V. Unit</th>
                            <th>V. Total</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php($total_produtos = 0)
                        @foreach($prod_result as $produto)

                            <tr>
                                <td class="centralize" >{{$produto->item}}</td>
                                <td>
                                    {{$produto->referencia}}
                                    {!! $produto->sku == $produto->referencia ? "" : "<br>".$produto->sku !!}</td>
                                    <!-- <td>{{$produto->reffabricante}}</td> -->

                                <td>

                                    {{$produto->descproduto}}

                                    @if(!empty($produto->descricaoauxiliar))
                                        <br>
                                        &emsp;{{$produto->descricaoauxiliar}}
                                    @endif

                                    @if(!empty($produto->observacoes))
                                        <br>
                                        &emsp;{{$produto->observacoes}}
                                    @endif

                                </td>

                                <td class="centralize">{{$produto->quantidade}}</td>
                                <td class="right">{{get_currency_format($produto->valorunitario)}}</td>
                                <td class="right">{{get_currency_format($produto->valortotalcomdesconto)}}</td>
                            </tr>

                            @php($total_produtos += $produto->valortotalcomdesconto)

                        @endforeach

                    </tbody>
                    <tfoot>
                        <tr>

                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th>Total..:</th>
                            <th>{{get_currency_prefix()}} {{get_currency_format($total_produtos)}}</th>
                        </tr>
                    </tfoot>

                </table>

            </div>

            <div class="separator"></div>

            <div class="">
                <p class="title"><strong>Observação</strong></p>
            </div>

            <div class="block">

                <ul class="ul">

                        @if(!empty($ob_result->transportadora))
                            <li><strong>Transportadora: </strong> {{ $ob_result->transportadora }}</li>
                            <li><strong>CNPJ: </strong> {{ $ob_result->cnpjtransportadora }}</li>
                        @endif

                        <li> {!!  nl2br($ob_result->observacoes)  !!}</li>
                </ul>

            </div>

        </div>
        <div class="separator"></div>
        <div class="footer controle-footer">
            {{info_sytem()}}
            </div>

    </body>
</html>
