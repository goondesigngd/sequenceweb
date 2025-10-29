<html>
    <head>
        <meta charset="utf-8">
        <title>Proposta Comercial {{$ob_result->codorcamentopainelenergia}} - {{$ob_result->prospecto}}</title>
        <style>
            .page {
                page-break-after: always;
            }

            body, table, table tr td, table tr th, table tr th {
                font-family: 'Roboto', sans-serif;
                font-size: 16pt;
                padding: 0px;
                margin: 0px;
            }

            p {
                padding: 0px;
                margin:0px;
            }

            .capa-container {
                padding-top: 300px;
                width: 100%;
                text-align: center;
            }

            .logo-capa {
                max-width: 300px;
            }

            .title-capa {
                margin-top: 70px;
                margin-bottom: 300px;
                font-size: 16pt;
                color: #4682B4;
                font-weight: bold;
            }

            .capa-container p {
                font-size: 14pt;
                color: #4682B4;
            }
            
            .capa-container a {
                text-decoration: none;
                color: #4682B4;
            }

            .contracapa-container {
                width: 100%;
                text-align: center;
            }

            .contracapa-content {
                background-color: #3f27bb;
                color: white;
                padding: 120px 25px 250px 25px;
                width: 100%;
                text-align: center;
            }

            .contracapa-container h2 {
                text-transform: uppercase;
                font-size: 60pt;
            }

            .contracapa-container p {
                font-size: 14pt;
            }

            .texto-container {
                width: 100%;
                padding: 1px 25px 50px;
                text-align: center;
                
            }

            .title {
                margin: 50px 0 25px;
                font-size: 14pt;
                color: #4682B4;
            }

            .texto-container p {
                text-indent: 100px;
                text-align: justify;
                font-size: 14pt;
            }

            .title-orcamento-h2 {
                margin: 50px 0 25px;
                font-size: 18pt;
                color: #4682B4;
            }

            table {
                margin: 50px auto;
                width: 70%;
                border-collapse: collapse;
            }

            table tr th {
                background-color: #4682B4;
                color: white;
                padding: 10px;
                border: 1px solid black;
                font-size: 14pt;
                font-weight: bold;
            }

            table tr td {
                padding: 10px;
                border: 1px solid black;
                font-size: 14pt;
            }

            .title-orcamento {
                font-size: 32pt;
                color: #4682B4;
            }

            .signature {
                margin: 100px auto;
                border-top: 1px solid black;
                padding: 20px;
                width: 60%;
                font-size: 14pt;
            }


        </style>
    </head>

    <body>
        <div class="capa-container page">
            <img src="{{ $logo }}" class="logo-capa" />
            <h1 class="title-capa">PROPOSTA COMERCIAL Nº {{ $ob_result->codorcamentopainelenergia }}</h1>
            <p>
                {{ $loja_result->fantasia }}
                <br>
                <a href="tel:{{ $loja_result->celular }}">{{ $loja_result->celular }}</a>
                <br>
                <a href="mailto:{{ $loja_result->email }}">{{ $loja_result->email }}</a>
                <br>
                <a href="{{ build_url($loja_result->site) }}" target="blank">{{ $loja_result->site }}</a>
            </p>
        </div>
        <div class="contracapa-container page">
            <div class="contracapa-content">
                <span>
                    <span style="font-size:40pt;">Olá,</span> <br>
                    <strong  style="font-size: 36pt; text-transform: uppercase;" >{{ explode(" ", $ob_result->prospecto)[0] }}!</strong>
                </span>
                <br>
                <br>
                <p>
                    A Korsi Energia é uma empresa que nasceu com a missão de trazer soluções energéticas a pessoas e empresas, baseando-se em dois pilares: sustentabilidade e eficiência. Operando atualmente na Espanha e no Brasil, temos uma ampla gama de soluções que se ajustam à sua necessidade, profissionais qualificados, e equipamentos de última geração. Contando conosco em seu projeto, você escolhe a tranquilidade de contratar uma empresa que se preocupa com seu patrimônio, e se compromete com a segurança de seu investimento.
                </p>
            </div>
        </div>
        <div class="texto-container page">
            <h2 class="title">NÓS CUIDAMOS DE TUDO</h2>
            <p>Nossa equipe dimensiona sua instalação, faz o projeto, homologa seu sistema, realiza a instalação e deixa seu gerador operativo. Você não precisa se preocupar com nada! Nessa etapa está incluído o estudo de seu histórico de consumo, elaboração do projeto (que inclui projeto elétrico, plantas necessárias para apresentação do projeto à concessionária, documentos, formulários, laudos técnicos e todo o necessário). Estamos preparados para tirar todas as dúvidas que você tiver sobre esse processo, que pode parecer complicado ao princípio, mas é mais do que natural para nós!</p>
            <h2 class="title">SEU DINHEIRO VALE MAIS!</h2>
            <p>A instalação de um sistema fotovoltaico hoje é mais do que uma estratégia para economizar na conta de luz. Também é um investimento financeiro que tem um retorno muito acima dos investimentos mais seguros do mercado (poupança, Selic, Fundos Imobiliários, etc.). Queremos te oferecer o retorno do investimento no menor prazo possível, e para isso buscamos os equipamentos mais confiáveis e eficientes, para que seu projeto não tenha custos ou preocupações adicionais</p>
            <p>Outra prova de que você pode confiar na Korsi é que nos preocupamos em buscar o financiamento com as melhores taxas para seu perfil. Isso otimiza seu investimento e faz seu dinheiro valer mais.</p>
        </div>
        <div class="texto-container page">
            <h2 class="title-orcamento-h2">ORÇAMENTO</h2>
            <p>Os valores são estimativos para uma instalação de <strong>{{ (float)$ob_result->potencia }} kWp</strong> na cidade de <strong>{{ $ob_result->cidadeprospecto }}</strong>. Os mesmos podem sofrer variações, a depender de particularidades do projeto a serem verificadas no local da instalação (dificuldade de acesso, instalação, etc.)</p>
            <table>
                <tr>
                    <th>
                        Consumo Médio Mensal: {{ $ob_result->consumomedio }} kWh<br>
                        Sistema a ser instalado: {{ (float)$ob_result->potencia }} kWp<br>
                        Tipo Padrão: {{ ($ob_result->tipopadrao == 1) ? "Bifásico" : "Trifásico" }}<br>
                        ({{ $ob_result->quantidadepaineis }} painéis fotovoltaicos de {{$ob_result->fichatecnica}} ) <br>

                    </th>
                </tr>
                <tr>
                    <td>
                        <h2 class="title-orcamento">À Vista</h2>
                        <p><strong>Valor Total: {{get_currency_prefix()}} {{ get_currency_format($ob_result->valortotal) }}</strong></p>
                        <br>
                        <h2 class="title-orcamento">Financiado</h2>
                        <p><strong>{{get_currency_prefix()}} {{ get_currency_format($ob_valorfinanciado) }}</strong></p>
                        <p>
                            @for($i = 0 ; $i < getCounter($ob_parc_financiamento) ; $i++)
                                {{ $ob_parc_financiamento[$i]->descricao }} {{get_currency_prefix()}} {{ get_currency_format($ob_parc_financiamento[$i]->valorparcela) }} <br>
                            @endfor
                        </p>
                        <br><br>
                        <p>
                            - O valor financiado conta com uma carência de até 90 dias para o primeiro pagamento.<br>
                            - Sujeito à aprovação de crédito.<br>
                            - Orçamento válido por 7 dias.
                        </p>
                    </td>
                </tr>
            </table>
        </div>
        <div class="texto-container page">
            <h2 class="title">SEU SISTEMA</h2>
            <p>Todos os aparelhos presentes em seu sistema fotovoltaico contam com garantia de fábrica. Nós só trabalhamos com produtos de fabricantes com reconhecimento e certificações internacionais. Sua tranquilidade e segurança são nossos principais objetivos!</p>
            <table>
                <tr>
                    <td>
                        <h2 class="title-orcamento">Inversor</h2>
                        <p>{!! nl2br($ob_result->inversor) !!}</p>
                        <br>
                        <h2 class="title-orcamento">Painéis</h2>
                        <p>Marca: {{ $ob_result->marca }}</p>
                        <p>{{ $ob_result->kit }}</p>
                        <p>Quantidade: {{ $ob_result->quantidadepaineis }} ({{ (float)$ob_result->potencia }} kWp em total)</p>
                        <p>Telhado: {{ $ob_result->telhado }}</p>
                        <p>{!! nl2br($ob_result->observacao) !!}</p>
                        <br>
                        <h2 class="title-orcamento">O que você ganha:</h2>
                        <p>Geração Estimada: {{ ((float)$ob_result->potencia  * 0.115)*1000 }} kWh</p>
                        <p>Economia Mensal: {{get_currency_prefix()}}{{ get_currency_format((((float)$ob_result->potencia  * 0.115)*1000)*0.9) }}</p>
                        <p>Economia Anual: {{get_currency_prefix()}}{{ get_currency_format(((((float)$ob_result->potencia  * 0.115)*1000)*0.9)*12) }}</p>
                        <br>
                        <br>

                    </td>
                </tr>
            </table>
        </div>
        <div class="texto-container">
            <h2 class="title">CONTE COM A GENTE!</h2>
            <p>A Korsi tem experiência e know-how internacionais. Estamos prontos para levar seu projeto do começo ao fim, para que você possa desfrutar de seu investimento e da tranquilidade de investir com os melhores profissionais!</p>
            <div class="signature">
                {{ $ob_result->vendedor }} <br>
                {{ $ob_result->vendedorfone }} <br>
                Representante comercial
            </div>
        </div>
    </body>
</html>
