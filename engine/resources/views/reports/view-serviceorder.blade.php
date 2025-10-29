<html>
    <head>
        <meta charset="utf-8">
        <title>Impressão da Ordem de Serviço</title>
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
            }

            table tfoot tr td{
                padding: 0px;
                margin-top:50px;
                font-size: 12pt;
                text-align: right;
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
                border: 1px solid black;
                padding: 5px 5px 5px 5px;
            }

            .floatside{
                float: left;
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

            .center {
                padding: 1% 10px;
                text-align: center;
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
                    <li>OS: <strong>{{ $ob_result->codordemservico }}</strong></li>
                    <li>Abertura: <strong>{{ get_data_format($ob_result->abertura) }}</strong></li>
                    <li>Agendamento: <strong>{{ get_data_format($ob_result->dataagenda) }} {{ $ob_result->horaagenda }}</strong></li>
                    <!-- <li>Origem: <strong>{{ get_origem_pedido_vendas($ob_result->origem) }}</strong></li> -->
                    <!-- <li>Etapa: <strong>{{ $ob_result->etapa }}</strong></li> -->

                </ul>

            </div>


            <div class="separator"></div>

            <div class="">
                <p class="title center"><strong>Impressão de Ordem de Serviço</strong></p>
            </div>

            

            <div class="">
            <p class="title"><strong>Dados do Cliente</strong></p>
            </div>

            <div class="block">

                <ul class="ul col1 floatside">
                        <li><strong>Código:</strong> {{ $ob_result->codcliente }}</li>
                        <li><strong>Nome:</strong> {{ $ob_result->nome_cliente }}</li>
                        <li><strong>Endereço:</strong> {{ $ob_result->endereco_cliente }}, {{ $ob_result->numero_cliente }}</li>
                        <li><strong>Complemento:</strong> {{ $ob_result->complemento_cliente }}</li>
                        <li><strong>Bairro:</strong> {{ !empty($ob_result->bairro_cliente) ? $ob_result->bairro_cliente : $ob_result->adicional2 }}</li>
                        <li><strong>CEP: </strong>{{ $ob_result->cep_cliente }}</li>
                        <li><strong>Cidade/UF:</strong> {{ !empty($ob_result->cidade_cliente) ? $ob_result->cidade_cliente : $ob_result->adicional1 }}/{{ $ob_result->siglauf_cliente }}</li>
                </ul>
                <ul class="ul col3">
                    <li><strong>Telefone:</strong> {{ $ob_result->telefone_cliente }}</li>
                    <li><strong>Celular:</strong> {{ $ob_result->celular_cliente }}</li>
                    <li><strong>E-mail:</strong> {{ $ob_result->emailnfe_cliente }}</li>
                    <li><strong>CPF/CNPJ:</strong> {{ $ob_result->cpf_cliente }}</li>
                    <li><strong>RG/IE:</strong> {{ $ob_result->rg_cliente }}</li>
                    <!-- <li><strong>Usuário:</strong> {{ $ob_result->usuario }}</li> -->
                    @if($ob_result->fornecedor)
                        <!-- <li><strong>Vendedor/Representante:</strong> {{ $ob_result->fornecedor }}</li> -->
                    @endif
                </ul>

            </div>


            @if(!empty($ob_result->observacao))
            <div class="separator"></div>
            <div class="">
                <p class="title"><strong>Observações do Serviço</strong></p>
            </div>
            <div class="block">

                <ul class="ul">
                        <li> {{ $ob_result->observacao }}</li>
                </ul>

            </div>
            @endif


            <div class="separator"></div>

            <div class="">
                <p class="title"><strong>Produtos / Serviços</strong></p>
            </div>

            <div class="block">

                <table>
                    <thead>
                        <tr>
                            <th>Referência</th>
                            <!-- <th>SKU</th> -->
                            <th>Item</th>
                            <th>Prod. / Serv</th>
                            <th>Qtd</th>
                            <th>V. Unit</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php($v_total = 0)

                        @foreach($prod_result as $produto)
                            
                            <tr>
                                <td>{{$produto->referencia}}</td>
                                <!-- <td>{{$produto->sku}}</td> -->
                                <td>{{$produto->item}}</td>
                                <td>{{$produto->descproduto}}
                                
                                @if($produto->descricaoauxiliar != $produto->descproduto)
                                    <br>
                                    {{$produto->descricaoauxiliar}}
                                @endif

                                </td>
                                
                                <td>{{$produto->quantidade}}</td>
                                <td>{{get_currency_format($produto->valorunitario)}}</td>
                                <td>{{get_currency_format($produto->valortotalcomdesconto)}}</td>
                            </tr>

                            @if(!empty($produto->descricaocomplementar))
                            <tr>
                                <td colspan="6">{{$produto->descricaocomplementar}}</td>
                            </tr>
                            @endif

                            <tr>
                                <td colspan="6"><hr/></td>
                            </tr>

                            @php($v_total += $produto->valortotalcomdesconto)

                        @endforeach

                    </tbody>

                    <tfoot>
                        <tr>
                            <td colspan="5">Valor Total:</td>
                            <td>{{get_currency_prefix()}} {{get_currency_format($v_total)}}</td>
                        </tr>
                    </tfoot>

                </table>

            </div>

            <div class="separator"></div>
            <div class="">
                <p class="title"><strong>Técnico Responsável</strong></p>
            </div>
            <div class="block">

            <ul class="ul col1 floatside">
                    <li><strong>Nome: </strong> {{ $ob_result->nometecnico }}</li>
                </ul>
                <ul class="ul col3">
                    
                </ul>

            </div>

            @if(!empty($ob_result->parecertecnico))
            <div class="separator"></div>
            <div class="">
                <p class="title"><strong>Parecer Técnico</strong></p>
            </div>
            <div class="block">
                <ul class="ul">
                        <li> {{ $ob_result->parecertecnico }}</li>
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
