<html>
    <head>
        <meta charset="utf-8">
        <title>Catálogo de Produtos</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                font-size: 10pt;
            }
            
            h2 {
                font-size: 18pt;
            }

            li {
                margin-left: -3em;
                list-style-type: none;
            }

            .product {
                width: 1070px;
                height: 720px;
            }

            img {
                max-width: 120px;
                margin: 0;
            }

            img.mainImg {
                max-width: 530px;
                text-align: center;
                margin-bottom: 20px;
            }

            .content {
                width: 530px; 
                height: 720px; 
                vertical-align: middle;
                text-align: justify;
                font-size: 12pt;
                line-height: 1.2em;
            }

            .images {
                width: 530px; 
                height: 720px; 
                vertical-align: middle;
                text-align: center;
            }

            .theme-text {
                color: #{{ $loja->colortheme }};
            }
        </style>
    </head>
    <body>
        <table style="height: 720px;">
            <tr class="product">
                <td class="images">
                    @foreach($produto->fotos as $i => $foto)
                        @if($i < 9)
                            @if($i == 0)
                                @php($class = 'mainImg')
                            @else
                                @php($class = '')
                            @endif
                            <img class="{{ $class }}" src="{{ get_img($foto->codfotocadastro, 800, store_encoded()) }}">
                        @endif
                    @endforeach
                </td>
                <td class="content">
                    <h2>{{ $produto->descricao }}</h2>
                    <br>
                    <p class="theme-text">
                        {{ $produto->referencia }}
                        @if($produto->marca)
                            - Marca: {{ $produto->marca }}
                        @endif
                    </p>
                    <p class="theme-text">
                        @if($produto->grupo1)
                            {{ $produto->grupo1 }}
                            @if($produto->grupo2)
                                > {{ $produto->grupo2 }}
                            @endif
                        @endif
                    </p>
                    <br>
                    @if($produto->venda)
                        <p class="theme-text">Valor: <strong>{{get_currency_prefix()}} {{ get_currency_format($produto->venda) }}</strong></p><br>
                    @endif
                    <p>
                        {{ substr($produto->textocomplementar, 0, 1000) }}
                        @if(strlen($produto->textocomplementar) > 1000) ... @endif
                    </p>
                    <br>
                    @if($produto->fichatecnica)
                        <h3>Ficha Técnica</h3>
                        <br>
                        <p>
                            {{ substr($produto->fichatecnica, 0, 800) }}
                            @if(strlen($produto->fichatecnica) > 800) ... @endif
                        </p>
                        <br>
                    @endif
                </td>
            </tr>
        </table>
    </body>
</html>