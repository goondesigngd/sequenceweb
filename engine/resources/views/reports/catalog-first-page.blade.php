<html>
    <head>
        <meta charset="utf-8">
        <title>Catálogo de Produtos</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                font-size: 10pt;
                color: #{{ $loja->colortheme }};
            }
            
            h1 {
                font-size: 40pt;
            }
            
            h2 {
                font-size: 28pt;
            }

            p {
                color: black;
            }

            .container {
                border-top: 2px solid #{{ $loja->colortheme }};
                position: absolute;
                width: 1066px;
                padding-top: 200px;
            }

            .content {
                width: 700px;
                height: 300px;
                text-align: center;
                float: right;
                padding-left: 15px;
            }

            .logo {
                padding-top: 20px;
                width: 350px;
                height: 300px;
                float: left;
                text-align: center;
            }

            .footer {
                border-top: 2px solid #{{ $loja->colortheme }};
                width: 1066px;
                margin-top: 100px;
                text-align: center;
                clear: both;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="logo">
                <img src="{{ get_logo($loja->codloja) }}">
            </div>
            <div class="content">
                <h1>Catálogo de Produtos</h1>
                <h2>{{ $loja->fantasia }}</h2>
            </div>
            <div class="footer">
                <p>
                    {{ $loja->endereco }}, nº {{ $loja->numero }}
                    @if($loja->complemento)
                        , {{ $loja->complemento }}
                    @endif
                    , Bairro {{ $loja->bairro }} <br>
                    {{ $loja->cidade }} - {{ $loja->sigla }} - CEP: {{ $loja->cep }} <br>
                    {{ $loja->site }} - E-Mail: {{ $loja->email }} <br>
                    Telefone: {{ $loja->fone }}
                    @if($loja->celular)
                         / {{ $loja->celular }}
                    @endif
                    @if($loja->fax)
                         / {{ $loja->fax }}
                    @endif
                </p>
            </div>
        </div>
    </body>
</html>