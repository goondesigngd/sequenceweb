<html>
    <head>
        <meta charset="utf-8">
        <title>Ficha de inscrição do Atleta</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                font-size: 12pt;
                padding: 0px;
                margin:0px;
            }

            div.title-container {
                margin-bottom: 10px;
                border: 1px solid #DDDDDD;
            }

            div.logo {
                padding-top: 10px;
                /* border: 1px solid; */
                width: 200px; 
                /* height: 100px;  */
                float: left;
            }

            div.logo img {
                height: 100px; 
            }

            div.title {
                width: 500px; 
                /* height: 95px;  */
                float: left; 
                text-align: center;
            }

            div.info {
                width: 490px; 
                padding-left: 25px; 
                float: left; 
                text-align: left;
            }

            div.foto {
                padding-top:30px;
                text-align: center;
                /* border: 1px solid #DDDDDD; */
                width: 200px;
                float: left;
            }

            ul {
                list-style-type: none;
                line-height: 20pt;
                padding: 0;
                margin: 0;
            }

            div.info-container {
                margin-bottom: 50px;
            }

            .rodape-container {
                width: 100%;
            }

            .sistema-rodape {
                width: 100%;
                text-align: center;
            }




            table {
                width: 100%;
                border-collapse: collapse;
                border: 1px solid #DDDDDD;
            }

            tr:nth-child(2n) {
                background-color: #EEEEEE;
            }

            th {
                width: 30px;
                padding: 5px 10px 5px;
                text-align: right;
            }

            th.table-subtitle {
                background-color: #DDDDDD;
                padding: 10px 5px;
                text-align: center;
                text-transform: uppercase;

            }
        </style>
    </head>
    <body>
        <div class="title-container">
            <div class="logo">
                <img src="{{ $logo }}">
            </div>
            <div class="title">
                <h1>Ficha de Inscrição do atleta</h1>
            </div>
        </div>
        <div class="info-container">
            <div class="foto">
                <img class="foto" src="{{ $foto }}">
                <br>
                <p>{{ $ob_result->nome }}</p>
            </div>
            <div class="info">
                <table>
                    <tr>
                        <th colspan="2" class="table-subtitle">
                            <h4>Dados Gerais</h4>
                        </th>
                    </tr>
                    <!-- <tr>
                        <th>Nome</th>
                        <td>{{ $ob_result->nome }}</td>
                    </tr> -->
                    <tr>
                        <th>CPF</th>
                        <td>{{ $ob_result->cpf }}</td>
                    </tr>
                    <tr>
                        <th>RG</th>
                        <td>{{ $ob_result->rg }}</td>
                    </tr>
                    <tr>
                        <th>Nascimento</th>
                        <td>{{ get_data_format($ob_result->datanascimento) }}</td>
                    </tr>
                    <tr>
                        <th>Telefone</th>
                        <td>{{ $ob_result->formacontato->telefone }}</td>
                    </tr>
                    <tr>
                        <th>Celular</th>
                        <td>{{ $ob_result->formacontato->celular }}</td>
                    </tr>
                    <tr>
                        <th>Mãe</th>
                        <td>{{ $ob_result->nomeresponsavel }}</td>
                    </tr>
                    <tr>
                        <th>Pai</th>
                        <td>{{ $ob_result->nomeresponsavel2 }}</td>
                    </tr>
                    <tr>
                        <th colspan="2" class="table-subtitle">
                            <h4>Informações Técnicas</h4>
                        </th>
                    </tr>
                    <tr>
                        <th>Altura (m)</th>
                        <td>{{ $ob_result->altura }}</td>
                    </tr>
                    <tr>
                        <th>Peso (kg)</th>
                        <td>{{ $ob_result->peso }}</td>
                    </tr>
                    <tr>
                        <th>Posição</th>
                        <td>{{ $ob_result->posicao }}</td>
                    </tr>
                    <tr>
                        <th>Categoria</th>
                        <td>{{ $ob_result->categoria }}</td>
                    </tr>
                    <tr>
                        <th>Turma</th>
                        <td>{{ $ob_result->turma }}</td>
                    </tr>
                    <tr>
                        <th colspan="2" class="table-subtitle">
                            <h4>Endereço</h4>
                        </th>
                    </tr>
                    <tr>
                        <th>Endereço</th>
                        <td>
                            {{ $ob_result->endereco->endereco }}, {{ $ob_result->endereco->numero }}
                            @if($ob_result->endereco->complemento)
                                , {{ $ob_result->endereco->complemento }}
                            @endif
                            , {{ $ob_result->endereco->descbairro }}
                        </td>
                    </tr>
                    <tr>
                        <th>CEP</th>
                        <td>{{ $ob_result->endereco->cep }}</td>
                    </tr>
                    <tr>
                        <th>Cidade</th>
                        <td>{{ $ob_result->endereco->desccidade }}</td>
                    </tr>
                    <tr>
                        <th colspan="2" class="table-subtitle">
                            <h4>Informações Escolares</h4>
                        </th>
                    </tr>
                    <tr>
                        <th>Escola</th>
                        <td>{{ $ob_result->escola }}</td>
                    </tr>
                    <tr>
                        <th>Telefone</th>
                        <td>{{ $ob_result->telefoneescola }}</td>
                    </tr>
                    <tr>
                        <th>Turno</th>
                        <td>{{ $ob_result->turnoescola }}</td>
                    </tr>
                    <tr>
                        <th colspan="2" class="table-subtitle">
                            <h4>Sobre o Atleta</h4>
                        </th>
                    </tr>
                    <tr>
                        <td colspan="2">{{ $ob_result->observacoes }}</td>
                    </tr>
                </table>
            </div>
        </div>
        <div class='rodape-container'>
            <div class='sistema-rodape'>
                <p>{{ Helpers::getSystemName() }}</p>
            </div>
        </div>
    </body>
</html>
