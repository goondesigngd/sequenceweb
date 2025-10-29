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
                width: 100%;
                text-align: justify;
            }

            img {
                max-width: 120px;
                margin: 0;
            }

            img.mainImg {
                max-width: 500px;
                text-align: center;
                margin-bottom: 20px;
            }

            .content {
                width: 500px;
                height: 700px;
                float: right;
                text-align: justify;
                display: table;
            }

            .content-container {
                display: table-cell;
                height: 100%;
                width: 100%;
                vertical-align: middle;
            }

            .images {
                width: 500px;
                float: left;
                height: 700px;
                display: table;
            }

            .images-container {
                display: table-cell;
                height: 100%;
                width: 100%;
                vertical-align: middle;
            }

            .images-none {
                display: none;
            }

            .content-all {
                width: 1000px;
                height: 700px;
                text-align: justify;
                vertical-align: middle;
            }

            .theme-text {
                color: #{{ $loja->colortheme }};
            }
        </style>
    </head>
    <body>
        <div class="product">
            @if(intval($produto->qtdfoto) == 0)
                @php($imgClass = 'images-none')
                @php($contentClass = 'content-all')
            @else
                @php($imgClass = 'images')
                @php($contentClass = 'content')
            @endif
            <div class="{{ $imgClass }}">
                <div class="images-container">
                    @foreach($produto->fotos as $i => $foto)
                        @if($i == 0)
                            @php($class = 'mainImg')
                        @else
                            @php($class = '')
                        @endif
                        <img class="{{ $class }}" src="{{ get_img($foto->codfotocadastro, 800, store_encoded()) }}">
                    @endforeach
                </div>
            </div>
            <div class="{{ $contentClass }}">
                <div class="content-container">
                    <h2>{{ $produto->descricao }}</h2>
                    <p class="theme-text">
                        {{ $produto->referencia }}
                        @if($produto->marca)
                            - Marca: {{ $produto->marca }}
                        @endif
                        <br>
                        @if($produto->grupo1)
                            {{ $produto->grupo1 }}
                            @if($produto->grupo2)
                                > {{ $produto->grupo2 }}
                            @endif
                        @endif
                    </p>
                    @if($produto->venda)
                        <p class="theme-text">Valor: <strong>{{get_currency_prefix()}} {{ get_currency_format($produto->venda) }}</strong></p>
                    @endif
                    <p>
                        {{ substr($produto->textocomplementar, 0, 1000) }}
                        @if(strlen($produto->textocomplementar) > 1000) ... @endif
                    </p>
                    @if($produto->fichatecnica)
                        <h3>Ficha Técnica</h3>
                        <p>
                            {{ substr($produto->fichatecnica, 0, 1000) }}
                            @if(strlen($produto->fichatecnica) > 1000) ... @endif
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </body>
</html>