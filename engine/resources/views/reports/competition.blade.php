<html>
    <head>
        <meta charset="utf-8">
        <title>Lista para Competição</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                font-size: 10pt;
                padding: 0px;
                margin: 0px;
            }

            table {
                border-collapse: collapse; 
                width: 100%;
            }
            
            table td {
                border: 1px solid black;
                padding: 5px 10px;
                background-color: white;
            }
            
            table th {
                border: 1px solid black;
                padding: 5px 10px;
                color: black;
                background-color: #CCC;
            }

            .num-cell {
                width: 30px;
            }

            .space-cell {
                width: 50px;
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
                padding: 5px 5px 5px 5px;
            }

            .floatside{
                float: left;
            }

            .centralize{
                text-align: center;
            }

            .right{
                text-align: right;
            }

            .img {
                min-height: 50px;
                display: block;
                width: 20%;
            }

            .ul{
                display: block;
                width: 100%;
                padding: 0px;
                margin: 0px;
            }

            .col1{
                width: 350px;
            }

            .col2{
                width: 200px;
            }

            .full{
                width: 100%;
            }

            .separator {
                margin: 5px;
            }

            .footer {
                border: 1px solid black;
                padding: 1% 10px;
                text-align: center;
            }

            div.logo {
                width: 200px; 
                height: 80px; 
                float: left;
            }

            div.title {
                width: 500px; 
                height: 80px; 
                float: left; 
                text-align: center;
            }
        </style>
    </head>
    <body>
        <div class="page">
            <div class="title-container">
                <div class="logo">
                    <img src="{{ $logo }}">
                </div>
                <div class="title">
                    <h1>LISTA PARA COMPETIÇÃO</h1>
                </div>
            </div>
            <h2>Atletas</h2>
            <div class="block">
                <table>
                    <thead>
                        <tr>
                            <th>Nº</th>
                            <th>Nome</th>
                            <th>Data Nascimento</th>
                            <th>Nº Documento</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($atletas as $i => $atleta)
                            <tr>
                                <td class="num-cell">{{ $i + 1 }}</td>
                                <td>{{ $atleta->nome }}</td>
                                <td>{{ get_data_format($atleta->datanascimento) }}</td>
                                <td>{{ $atleta->rg }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="separator"></div>
            <h2>Comissão Técnica</h2>
            <div class="block">
                <table>
                    <thead>
                        <tr>
                            <th>Nº</th>
                            <th>Nome</th>
                            <th>Data Nascimento</th>
                            <th>Nº Documento</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fornecedores as $i => $fornecedor)
                            <tr>
                                <td class="num-cell">{{ $i + 1 }}</td>
                                <td>{{ $fornecedor->razao }}</td>
                                <td>{{ get_data_format($fornecedor->datanascimento) }}</td>
                                <td>{{ $fornecedor->cnpj }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="separator"></div>
        <div class="footer controle-footer">
            {{ info_sytem() }}
        </div>
    </body>
</html>
