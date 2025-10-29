<html>
    <head>
        <meta charset="utf-8">
        <title>Impressão do Pedido de Vendas</title>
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
                background-color: #BEBEBE;
                padding: 5px;
                font-size: 8pt;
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
                <p class="title"><strong>[ PEDIDO DE VENDAS ]</strong></p>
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
                    <li>Pedido Nº: <strong>{{ $ob_result->codpedidovenda }}</strong></li>
                    <li>Referência: <strong>{{ $ob_result->referencia }}</strong></li>
                    <li>Data: <strong>{{ get_data_format($ob_result->emissao) }}</strong></li>
                    <li>Origem: <strong>{{ get_origem_pedido_vendas($ob_result->origem) }}</strong></li>
                    <li>Etapa: <strong>{{ $ob_result->etapa }}</strong></li>
                </ul>

            </div>

            <div class="separator"></div>

            <div class="">
                <p class="title"><strong>Dados do Cliente</strong></p>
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

            </div>

            <div class="separator"></div>

            <div class="">
                <p class="title"><strong>Itens do Pedido</strong></p>
            </div>

            <div class="block">

                <table>
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Ref. / SKU </th>

                            <th>Descrição do Item</th>
                            <th>Qtd</th>
                            <th>V.Unit({{get_currency_prefix()}})</th>
                            <th>V.Desc({{get_currency_prefix()}})</th>
                            <th>V.IPI({{get_currency_prefix()}})</th>
                            <th>V.Total({{get_currency_prefix()}})</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php($total_ipi = 0)
                        @php($total_produtos = 0)
                        @foreach($prod_result as $produto)
                            <tr>
                                <td class="centralize">{{$produto->item}}</td>
                                <td>{{$produto->referencia}}
                                {!! ($produto->sku == $produto->referencia ? '' : '<br>'.$produto->sku ) !!}
                                </td>

                                <td>

                                {{$produto->descproduto}}
                                    @if(!empty($produto->descricaoauxiliar))
                                        <br>
                                        &emsp;{{$produto->descricaoauxiliar}}
                                    @endif

                                    @if(!empty($produto->descricaocomplementar))
                                        <br>
                                        &emsp;{{$produto->descricaocomplementar}}
                                    @endif

                                </td>
                                <td class="centralize">{{$produto->quantidade}}</td>
                                <td class="right">{{get_currency_format($produto->valorunitario)}}</td>
                                <td class="right">
                                {{get_currency_format($produto->valordesconto)}} <br/> ({{get_currency_format($produto->percdesconto)}}%)
                                </td>
                                <td class="right">{{get_currency_format($produto->valoripi)}}</td>
                                <td class="right">{{get_currency_format($produto->valortotalcomdesconto)}}</td>
                            </tr>

                            @php($total_produtos += $produto->valortotalcomdesconto)
                            @php($total_ipi += $produto->valoripi)

                        @endforeach

                    </tbody>
                    <tfoot>
                        <tr>
                            <th></th>

                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>

                            <th>

                                Frete......: {{get_currency_prefix()}} <br/>
                                Desconto: {{get_currency_prefix()}} <br/>
                                Total......: {{get_currency_prefix()}} <br/>
                                IPI.........: {{get_currency_prefix()}}
                            </th>

                            <th class="right">

                                {{get_currency_format($ob_result->valorfrete)}}<br/>
                                {{get_currency_format($ob_result->valordesconto)}}<br/>
                                {{get_currency_format($ob_result->valorfinal)}}<br/>
                                {{get_currency_format($total_ipi)}}
                            </th>
                        </tr>
                    </tfoot>

                </table>

            </div>

            <div class="separator"></div>
            <div class="">
                <p class="title"><strong>Observação do Pedido</strong></p>
            </div>
            <div class="block">

                <ul class="ul">
                        <li> {!! nl2br($ob_result->observacoes) !!}</li>
                </ul>

            </div>

            <div class="separator"></div>
            <div class="">
                <p class="title"><strong>Dados do Transportador</strong></p>
            </div>
            <div class="block">

                <ul class="ul col1 floatside">
                    <li><strong>Transportadora: </strong> {{ $ob_result->razaotrans }}</li>
                    <li><strong>CNPJ: </strong> {{ $ob_result->cnpj_trans }}</li>
                    <li><strong>Forma Entrega: </strong> {{ $ob_result->formaentrega }}</li>
                </ul>
                <ul class="ul col3">
                    <li><strong>Peso (kg): </strong> {{ $ob_result->pesoliquidomercadoria }}</li>
                    <li><strong>Vol: </strong> {{ $ob_result->volumemercadoria }}</li>
                </ul>

            </div>

            <div class="separator"></div>
            <div class="">
                <p class="title"><strong>Outras Informações</strong></p>
            </div>
            <div class="block">

                <ul class="ul">

                    <li><strong>Forma Pagamento:</strong> {{ $ob_result->financeira }}

                    @if(!empty($ob_result->parcela))
                        <strong>Condição:</strong> {{ $ob_result->condicaopagamento }} <strong>Parcela(s):</strong> {{ $ob_result->parcela }}X
                    @endif
                    </li>

                    <li><strong>V. Entrada:</strong> {{get_currency_prefix()}} {{ get_currency_format($ob_result->valorentrada) }}  <strong>Data Entrada:</strong> {{ get_data_format($ob_result->primeirovencimento) }}</li>

                    @if(!empty($ob_result->cupom))
                        <li><strong>CUPOM:</strong> {{ $ob_result->cupom }}</li>
                    @endif

                    @if(!empty($ob_result->metodopagamento))
                        <li><strong>Método Pagamento:</strong> {{ $ob_result->metodopagamento }}</li>
                    @endif

                    @if(!empty($ob_result->ordemcompra))
                        <li><strong>Ordem de Compra:</strong> {{ $ob_result->ordemcompra }}</li>
                    @endif

                </ul>

            </div>


            <div class="separator"></div>
            <div class="">
                <p class="title"><strong>Endereço Entrega</strong></p>
            </div>
            <div class="block">
                <ul class="ul">
                    @if(getCounter($end_entrega_result) > 0)
                        <li>
                            {{ $end_entrega_result->endereco }}, {{ $end_entrega_result->numero }}
                            {{ $end_entrega_result->complemento }}
                            {{ !empty($end_entrega_result->bairro) ? $end_entrega_result->bairro : $end_entrega_result->adicional2 }}
                            CEP {{ $end_entrega_result->cep }}
                            {{ !empty($end_entrega_result->cidade) ? $end_entrega_result->cidade : $end_entrega_result->adicional1 }} - {{ $end_entrega_result->uf }}
                        </li>
                    @endif
                </ul>
            </div>

        </div>
        <div class="separator"></div>
        <div class="footer controle-footer">
            {{info_sytem()}}
            </div>

    </body>
</html>
