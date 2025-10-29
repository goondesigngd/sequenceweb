<html>
    <head>
        <meta charset="utf-8">
        <title>Relatório de Comprovantes de Entrega</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                font-size: 10pt;
                padding: 0px;
                margin: 0px;
            }

            h1 {
                font-size: 18pt;
                margin-bottom: 20px;
            }

            h2 {
                font-size: 14pt;
            }

            img {
                max-width: 100%;
                max-height: 900px;
                text-align: center;
            }

            img.logo {
                max-width: 200px;
            }

            div.title-container {
                margin-bottom: 10px;
            }

            div.logo {
                width: 200px; 
                height: 50px; 
                float: left;
            }

            div.title {
                width: 500px; 
                height: 50px; 
                float: left; 
                text-align: right;
            }

            img.file-img {
                max-width: 100%;
                max-height: 1000px;
            }

            .container-rodape {
                width: 100%;
            }

            .sistema-rodape {
                width: 100%;
                text-align: center;
            }
        </style>
    </head>
    <body>
        <div class="title-container">
            <div class="logo">
                <img src="{{ $logo }}">
            </div>
            <div class="title">
                <h1>Relatório de Comprovantes de Entrega</h1>
            </div>
        </div>
        @foreach($ob_result as $file)
            <img class="file-img" src="{{ Helpers::getCurrentPath() }}backend/get-file/{{ $file->codfile }}">
        @endforeach
        <div class='container-rodape'>
            <div class='sistema-rodape'>
                <p>{{ Helpers::getSystemName() }}</p>
            </div>
        </div>
    </body>
</html>
