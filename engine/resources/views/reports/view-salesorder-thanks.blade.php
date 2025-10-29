<html>
    <head>
        <meta charset="utf-8">
        <title>Cartão de Agradecimento</title>
        <style>

            body, table, table tbody tr td, table thead tr th {
                font-family: Arial, sans-serif;
                font-size: 10pt;
                padding: 0px;
                margin:0px;
            }

            .page{
                text-align:center;
                margin:10px;
                padding: 20px;
                border: 1px solid black;
                border-style: dotted;
            }

            .text{
                padding: 10px;
                font-size: 20px;
                margin:10px;
            }

            .text-footer{

            }


        </style>
    </head>

    <body>
        <div class="page">
            <div class="block">

                <div class="img">
                    <img src="{{ $logo }}" />
                </div>

                <div class="text">
                    Prezado(a) <strong>{{ $ob_result->nome_cliente }}</strong>,
                    <br/>
                    <br/>
                    Mais que um cliente, você é nossa inspiração.
                    <br/>
                    Obrigado por escolher nossa loja. Ter você como cliente, para nós é uma imensa satisfação.
                    <br/>

                    Desejamos que este produto possa fazer a diferença em sua vida assim como você fez para nós!
                    <br/>
                    Conte conosco sempre que precisar.
                    <br/>
                    <br/>
                    Um forte abraço da equipe {{ $ob_result->fantasia_loja }}.
                </div>

                <div class="tex-footer">
                {{ $ob_result->site_loja }}
                </div>
            </div>
        </div>
    </body>
</html>
