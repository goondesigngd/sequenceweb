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
                /* border: 1px; */
            }

            table thead tr th{
                background-color: #999;
                padding: 5px;
                font-size: 8pt;
            }


            table tbody tr td{
                padding: 0px;
                margin-top:50px;
                font-size: 8pt;
                border-bottom:1px dotted black;
            }


            table tfoot tr td{
                padding: 0px;
                margin-top:50px;
                font-size: 8pt;
                border-bottom:1px dotted black;
                font-weight:bold;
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
                font-size: 10pt;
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
                /* border: 1px solid;  */
                padding: 0px;
                margin:0px;
                font-size: 10pt;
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
                <p class="title"><strong>Relatório Analítico de Ordens de Serviço</strong></p>
            </div>

            <div class="separator"></div>

            @php($somatorio = 0)
            @for ($i = 0; $i < getCounter($ob_result); $i++)

            <div class="block">

                <ul class="ul col1 floatside">
                        <li><strong>OS Nº:</strong> {{ $ob_result[$i]->codordemservico }} </li>
                        <li><strong>Técnico:</strong> {{ $ob_result[$i]->fornecedor }} </li>
                        <li><strong>Cliente:</strong> {{ $ob_result[$i]->cliente }} </li>
                </ul>

                <ul class="ul col3">
                        <li><strong>Loja:</strong> {{ $ob_result[$i]->loja }} </li>
                        <li><strong>Data OS:</strong> {{ get_data_format($ob_result[$i]->abertura) }}</li>
                        <li><strong>Referência:</strong> {{ get_data_format($ob_result[$i]->abertura) }}</li>
                </ul>
                <div class="internal-separator" ></div>


                <ul class="ul full">
                        <li><strong>Observações:</strong> 
                        <br>
                        {{ $ob_result[$i]->observacao }} </li>
                        
                </ul>

                <div class="internal-separator" ></div>
                <ul class="ul full">
    
                        <table>

                            <thead>
                                <tr> 
                                    <th>Descrição do item</th>
                                    <th>Quantidade</th>
                                    <th>V. Unitário</th>
                                    <th>V. Total</th>
                                </tr> 
                            </thead>

                            <tbody>
                                @php($qtd = $vtotal = 0)
                                @foreach($ob_result[$i]->itens as $key=>$item)
                                
                                    <tr> 
                                        <td>{{ $item->descproduto }}</td>
                                        <td class="centralize">{{ $item->quantidade }}</td>
                                        <td class="right">{{ get_currency_format($item->valorunitario) }}</td>
                                        <td class="right">{{ get_currency_format($item->valortotal) }}</td>
                                    </tr> 


                                    @php($qtd += $item->quantidade)
                                    @php($vtotal += $item->valortotal)
                                    @php($somatorio += $item->valortotal)

                                @endforeach
                            </tbody>

                            <tfoot>
                                
                                <tr> 
                                    <td class="right">Total Peças</td>
                                    <td class="centralize">{{$qtd}}</td>
                                    <td class="right">V. Total</td>
                                    <td class="right">{{ get_currency_format($vtotal) }}</td>
                                </tr> 

                            </tfoot>

                        </table>


                    
                </ul>
                

            </div>

            <div class="separator"></div>

            @endfor


            <div class="block">

                <ul class="ul col1 floatside">
                </ul>

                <ul class="ul col3">
                    
                </ul>
                <div class="internal-separator" ></div>


                <ul class="ul full">
                        <li><strong></strong> 
                        <br>
                        </li>
                        
                </ul>

                <div class="internal-separator" ></div>
                <ul class="ul full">

                        <table>

                            

                            <tbody>
                               
                                
                                    <tr> 
                                        <td></td>
                                        <td class="centralize"></td>
                                        <td class="right"></td>
                                        <td class="right"></td>
                                    </tr> 

                            </tbody>

                            <tfoot>
                                
                                <tr> 
                                    <td class="right"></td>
                                    <td class="centralize"></td>
                                    <td class="right"></td>
                                    <td class="right">Somatório das OS: {{ get_currency_format($somatorio) }}</td>
                                </tr> 

                            </tfoot>

                        </table>
                    
                </ul>

            </div>

        </div>

        <div class="footer controle-footer">
            {{info_sytem()}}
            </div>

    </body>
</html>
