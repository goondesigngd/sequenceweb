<html>
  <head>
    <meta charset="utf-8">
    <title>Apresentação de Projeto</title>
    <style>

      body, table, table tbody tr td, table thead tr th, table tfoot tr th {
        font-family: Arial, sans-serif;
        font-size: 10pt;
        padding: 0px;
        margin:0px;
      }

      table {
        width: 100%;
      }

      table thead tr th {
        background-color: #BEBEBE;
        padding: 5px;
        font-size: 8pt;
      }

      table tbody tr td {
        padding: 0px;
        margin-top:50px;
        font-size: 8pt;
        border-bottom:1px dotted black;
        vertical-align: top;
      }

      p {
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

      .floatside {
        float: left;
      }

      .centralize {
        text-align:center;
      }

      .right {
        text-align:right;
      }

      .img {
        min-height: 50px;
        display: block;
        width: 50%;
        /* border: 1px solid black; */
      }

      .ul {
        display: block;
        width: 100%;
        padding: 0px;
        margin:0px;
      }

      .col {
        width: 50%;
      }

      .full {
        width: 100%;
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
        <p class="title">
          <strong>****** Apresentação de Projeto ******</strong>
        </p>
      </div>
      <div class="separator"></div>
      <div class="block">
        <div class="img floatside">
          <img src=" $logo "/>
        </div>
        <ul class="ul col floatside">
          <li>Projeto: <strong>{{$ob_result->codprojeto}}</strong></li>
          <li>Data Inclusão: <strong>{{get_data_format($ob_result->datainclusao)}}</strong></li>
          <li>Cliente: <strong>{{$ob_result->cliente}}</strong></li>
        </ul>
      </div>
      <div class="separator"></div>

      <div class="">
        <p class="title"><strong>Itens do Projeto</strong></p>
      </div>
      <!-- Início loop produto -->
      @foreach($prod_result as $key => $item)
      <div class="block">
        <ul class="ul">
        <li>Item: <strong>{{$item->item}}</strong></li>
        <li>Produto: <strong>{{$item->produto}}</strong></li>
          <li>Quantidade: <strong>{{$item->quantidade}}</strong></li>
          <li>Descrição: <strong>{{$item->descricaoauxiliar}}</strong></li>
          <li>Observações: <strong>{{$item->descricaocomplementar}}</strong></li>
        </ul>
        <div class="separator"></div>

        <table>
          <thead>
            <tr>
              <!--
              <th>Especificação</th>
              <th>Quantidade</th>
              <th>Descrição</th>
    -->
              <th class="col">Arquivos</th>
            </tr>
          </thead>
          <tbody>

            <!-- Início loop especificação -->

            <tr>
              <!--
              <td class="centralize">Nome da especificação</td>
              <td class="centralize">123</td>
              <td class="centralize">Descrição da especificação</td>
              -->
              <td class="centralize col">



                <!-- Início loop anexo -->
                @foreach($item->files as $key_file => $file)



                <img width="100" height="100" src="{{$file->src}}"/>

                @endforeach
                <!-- Fim loop anexo -->

              </td>
            </tr>

            <!-- Fim loop especificação -->

          </tbody>
        </table>
      </div>

      @endforeach

      <div class="separator"></div>

      <!-- Fim loop produto -->
      <div class="footer controle-footer">
        {{info_sytem()}} - {{get_data_format(get_current_date())}} {{get_current_time()}}
      </div>
    </div>
  </body>
</html>
