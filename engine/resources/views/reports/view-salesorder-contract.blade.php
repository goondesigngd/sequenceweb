<html>
    <head>
        <meta charset="utf-8">
        <title>Impressão do Pedido Contrato</title>
        <style>

            body, table, table tbody tr td, table thead tr th, table tfoot tr th {
                font-family: Arial, sans-serif;
                font-size: 10pt;
                padding: 0px;
                margin:0px;
            }

            table{
                width: 100%;
            }

            table thead tr th{
                background-color: #BEBEBE;
                padding: 5px;
                font-size: 8pt;
            }

            table tbody tr td{
                padding: 0px;
                margin-top:50px;
                font-size: 8pt;
                border-bottom:1px dotted black;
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
                /* border: 1px solid; */
                padding: 0px;
                margin:0px;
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
                <p class="title"><strong>PEDIDO CONTRATO</strong></p>
            </div>

            <div class="separator"></div>


            <div class="block">

                <div class="img floatside">
                    <img src="{{ $logo }}" />
                </div>

                <ul class="ul col1 floatside">
                    <li><strong>{{ $ob_result->fantasia_loja }}</strong></li>
                    <li>Endereço: {{ $ob_result->endereco_loja }}{{ (!empty($ob_result->numero_loja) ? ', '.$ob_result->numero_loja : '') }}</li>
                    <li>Complemento: {{ $ob_result->complemento_loja }}</li>
                    <li>CEP: {{ $ob_result->cep_loja }}</li>
                    <li>Cidade/UF: {{ $ob_result->cidade_loja }} {{ !empty($ob_result->siglauf_loja) ? '/'.$ob_result->siglauf_loja : '' }}</li>
                </ul>
                <ul class="ul col2">
                    <li>Pedido Nº: <strong>{{ $ob_result->codpedidovenda }}</strong></li>
                    <li>Referência: <strong>{{ $ob_result->referencia }}</strong></li>
                    <li>Data: <strong>{{ get_data_format($ob_result->emissao) }}</strong></li>
                    <li>Origem: <strong>{{ get_origem_pedido_vendas($ob_result->origem) }}</strong></li>
                    <li>Etapa: <strong>{{ $ob_result->etapa }}</strong></li>
                </ul>

            </div>

            <div class="separator"></div>

            <div class="">
                <p class="title"><strong>Dados do Cliente</strong></p>
            </div>

            <div class="block">

                <ul class="ul col1 floatside">
                        <li><strong>Código:</strong> {{ $ob_result->codcliente }}</li>
                        <li><strong>Nome:</strong> {{ $ob_result->nome_cliente }}</li>
                        <li><strong>Endereço:</strong> {{ $ob_result->endereco_cliente }} {{ !empty($ob_result->numero_cliente) ? ', '.$ob_result->numero_cliente : '' }}</li>
                        <li><strong>Complemento:</strong> {{ $ob_result->complemento_cliente }}</li>
                        <li><strong>Bairro:</strong> {{ !empty($ob_result->bairro_cliente) ? $ob_result->bairro_cliente : $ob_result->adicional2 }}</li>
                        <li><strong>CEP: </strong>{{ $ob_result->cep_cliente }}</li>
                        <li><strong>Cidade/UF:</strong> {{ !empty($ob_result->cidade_cliente) ? $ob_result->cidade_cliente : $ob_result->adicional1 }} {{ !empty($ob_result->siglauf_cliente) ? '/'.$ob_result->siglauf_cliente : '' }}</li>
                </ul>

                <ul class="ul col3">
                    <li><strong>Telefone:</strong> {{ $ob_result->telefone_cliente }}</li>
                    <li><strong>Celular:</strong> {{ $ob_result->celular_cliente }}</li>
                    <li><strong>E-mail:</strong> {{ $ob_result->email_cliente }}</li>
                    <li><strong>CPF/CNPJ:</strong> {{ $ob_result->cpf_cliente }}</li>
                    <li><strong>RG/IE:</strong> {{ $ob_result->rg_cliente }}</li>
                    <!-- <li><strong>Usuário:</strong> {{ $ob_result->usuario }}</li> -->
                    @if($ob_result->fornecedor)
                        <li><strong>Ven/Rep:</strong> {{ $ob_result->fornecedor }}</li>
                    @endif
                </ul>

            </div>

            <div class="separator"></div>

            <div class="">
                <p class="title"><strong>Itens do Pedido</strong></p>
            </div>

            <div class="block">

                <table>
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Ref. / SKU </th>
                            <th>Produtos / Marcas</th>
                            <th>Qtd</th>
                            <th>V.Unit({{get_currency_prefix()}})</th>
                            <th>V.Desc({{get_currency_prefix()}})</th>
                            <th>V.IPI({{get_currency_prefix()}})</th>
                            <th>V.Total({{get_currency_prefix()}})</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php($total_ipi = 0)
                        @php($total_produtos = 0)
                        @foreach($prod_result as $produto)
                            <tr>
                                <td class="centralize">{{$produto->item}}</td>
                                <td>
                                {{$produto->referencia}}
                                {!! ($produto->sku == $produto->referencia ? '' : '<br>'.$produto->sku ) !!}
                                </td>

                                <td>
                                    {{$produto->descproduto}}

                                    @if(!empty($produto->marca))
                                    / {{$produto->marca}}
                                    @endif


                                    @if(!empty($produto->descricaoauxiliar))
                                        <br>
                                        &emsp;{{$produto->descricaoauxiliar}}
                                    @endif

                                    @if(!empty($produto->descricaocomplementar))
                                        <br>
                                        &emsp;{{$produto->descricaocomplementar}}
                                    @endif
                                
                                </td>
                                <td class="centralize">{{$produto->quantidade}}</td>
                                <td class="right">{{get_currency_format($produto->valorunitario)}}</td>
                                <td class="right">
                                {{get_currency_format($produto->valordesconto)}} <br/> ({{get_currency_format($produto->percdesconto)}}%)
                                </td>
                                <td class="right">{{get_currency_format($produto->valoripi)}}</td>
                                <td class="right">{{get_currency_format($produto->valortotalcomdesconto)}}</td>
                            </tr>

                            @php($total_produtos += $produto->valortotalcomdesconto)
                            @php($total_ipi += $produto->valoripi)

                        @endforeach

                    </tbody>
                    <tfoot>
                        <tr>
                            <th></th>

                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>

                            <th>
                                <br/>
                                Frete.....:{{get_currency_prefix()}} <br/>
                                Total.....:{{get_currency_prefix()}} <br/>
                                IPI........:{{get_currency_prefix()}}
                            </th>

                            <th class="right">
                                <br/>
                                {{get_currency_format($ob_result->valorfrete)}}<br/>
                                {{get_currency_format($ob_result->valorfinal)}}<br/>
                                {{get_currency_format($total_ipi)}}
                            </th>
                        </tr>
                    </tfoot>

                </table>

            </div>

            <div class="separator"></div>
            <div class="">
                <p class="title"><strong>Observação do Pedido</strong></p>
            </div>
            <div class="block">

                <ul class="ul">
                        <li> {{ $ob_result->observacoes }}</li>
                </ul>

            </div>

            <div class="separator"></div>
            <div class="">
                <p class="title"><strong>Dados do Transportador</strong></p>
            </div>
            <div class="block">

                <ul class="ul col1 floatside">
                    <li><strong>Transportadora: </strong> {{ $ob_result->razaotrans }}</li>
                    <li><strong>CNPJ: </strong> {{ $ob_result->cnpj_trans }}</li>
                    <li><strong>Forma Entrega: </strong> {{ $ob_result->formaentrega }}</li>
                </ul>
                <ul class="ul col3">
                    <li><strong>Peso (kg): </strong> {{ $ob_result->pesoliquidomercadoria }}</li>
                    <li><strong>Vol: </strong> {{ $ob_result->volumemercadoria }}</li>
                </ul>

            </div>

            <div class="separator"></div>
            <div class="">
                <p class="title"><strong>Outras Informações</strong></p>
            </div>
            <div class="block">

                <ul class="ul">

                    <li><strong>Forma Pagamento:</strong> {{ $ob_result->financeira }}

                    @if(!empty($ob_result->parcela))
                        <strong>Condição:</strong> {{ $ob_result->condicaopagamento }} <strong>Parcela(s):</strong> {{ $ob_result->parcela }}X
                    @endif
                    </li>

                    <li><strong>V. Entrada:</strong> {{get_currency_prefix()}} {{ get_currency_format($ob_result->valorentrada) }}  <strong>Data Entrada:</strong> {{ get_data_format($ob_result->primeirovencimento) }}</li>

                    @if(!empty($ob_result->cupom))
                        <li><strong>CUPOM:</strong> {{ $ob_result->cupom }}</li>
                    @endif

                    @if(!empty($ob_result->metodopagamento))
                        <li><strong>Método Pagamento:</strong> {{ $ob_result->metodopagamento }}</li>
                    @endif

                    @if(!empty($ob_result->ordemcompra))
                        <li><strong>Ordem de Compra:</strong> {{ $ob_result->ordemcompra }}</li>
                    @endif

                </ul>

            </div>


            <div class="separator"></div>
            <div class="">
                <p class="title"><strong>Endereço Entrega</strong></p>
            </div>
            <div class="block">
                <ul class="ul">
                    @if(getCounter($end_entrega_result) > 0)
                        <li>
                            {{ $end_entrega_result->endereco }}, {{ $end_entrega_result->numero }}
                            {{ $end_entrega_result->complemento }}
                            {{ !empty($end_entrega_result->bairro) ? $end_entrega_result->bairro : $end_entrega_result->adicional2 }}
                            CEP {{ $end_entrega_result->cep }}
                            {{ !empty($end_entrega_result->cidade) ? $end_entrega_result->cidade : $end_entrega_result->adicional1 }} - {{ $end_entrega_result->uf }}
                        </li>
                    @endif
                </ul>
            </div>

            <div class="separator"></div>
            <div class="">
                <p class="title"><strong>Aprovação do Pedido</strong></p>
            </div>
            <div class="block">
                <ul class="ul col1 floatside">
                    <li><br></li>
                    <li>_________________________________________________</li>
                    <li><strong>{{ $ob_result->nome_cliente }} </strong> </li>
                    <li>{{ $ob_result->cpf_cliente }}</li>
                </ul>
                <ul class="ul col3">
                    <li><br></li>
                    <li>_________________________________________________</li>
                    <li><strong>{{ $ob_result->razao_loja }} </strong> </li>
                    <li>{{ $ob_result->cnpj_loja }}</li>
                </ul>
                <ul class="ul col3">
                    <li><br></li>
                    <li>Data de Aprovação: ____/____/____</li>
                </ul>
            </div>

            <div class="separator"></div>
            <div class="">
                <p class="title"><strong>Cláusulas Contratuais</strong></p>
            </div>
            <div class="block">
                <ul class="ul">

                    CONTRATO DE FORNECIMENTO DE PRODUTOS COM PRESTAÇÃO DE SERVIÇOS
                    <br>
                    Pelo presente instrumento particular e na melhor forma de direito, as partes representadas por seus representantes legais/procuradores que este subscrevem, têm entre si certa e ajustada a assinatura deste contrato de fornecimento de produtos com prestação de serviços, que se regerá pela
                    legislação em vigor e principalmente pelas cláusulas e condições a seguir descritas, livremente acordadas e mutualmente outorgadas.
                    <br>
                    <br>
                    CLÁUSULA PRIMEIRA - DO OBJETO
                    <br>
                    1.) Constitui objeto do presente contrato o fornecimento de coifas, seus dutos e acessórios, assim como os serviços necessários para a instalação dos mesmos, conforme regularmente detalhado no pedido que faz parte integrante do presente, devidamente assinado pelas partes.
                    <br><br>
                    CLÁUSULA SEGUNDA - DAS OBRIGAÇÕES DA CONTRATADA
                    <br>
                    2.) Além de todas as obrigações assumidas pela CONTRATADA nas demais cláusulas deste contrato, a mesma se obriga especialmente:
                    <br>
                    2.1) Fornecer todos os produtos descritos no pedido;
                    <br>
                    2.2) Fornecer assistência técnica e manutenção nos respectivos produtos, nos exatos termos e ressalvas devidamente disciplinados no presente contrato;
                    <br>
                    2.3) Substituir e/ou reparar eventuais produtos que apresentarem vícios e/ou defeitos de fabricação ou ainda em seu processo de instalação/montagem, nos exatos termos e ressalvas devidamente disciplinados no presente contrato;
                    <br>
                    2.4) Manter rigorosamente em dia todas as obrigações trabalhistas, previdenciárias, fiscais, etc. dos seus empregados ou pessoas contratadas para a execução dos serviços objeto deste contrato; e
                    <br>
                    2.5) Fazer todos os recolhimentos aos Órgãos competentes, de todos e quaisquer tributos, impostos, taxas e contribuições que forem devidos em decorrência direta ou indireta do presente contrato, ou de sua execução, sem direito de repassar qualquer valor à CONTRATANTE a esse título.
                    <br><br>
                    CLÁUSULA TERCEIRA - DAS CONDIÇÕES DO CONTRATO
                    <br>
                    3.) O presente contrato é celebrado com a condição expressa de sua irrevogabilidade e irretratabilidade, ressalvando o eventual inadimplemento das partes que deverá ser tratada em cláusula específica, renunciando os contratantes expressamente a faculdade de arrependimento concedida pelo artigo 420 do Código Civil.
                    <br>
                    3.1) A rescisão contratual somente será admitida de maneira bilateral (consensual) e expressa.
                    <br>
                    3.2) Após a tradição, ainda que parcialmente em relação aos equipamentos efetivamente instalados, no endereço indicado pelo CONTRATANTE, é de responsabilidade do mesmo todos os riscos da coisa e por eventuais danos posteriores à entrega dos referidos produtos, tudo conforme dispõe o artigo 492 c.c. artigo 524, ambos do Código Civil, responsabilizando-se a CONTRATADA por eventuais vícios e/ou defeitos de fabricação, assim como pelo processo de montagem e instalação dos mesmos.
                    <br><br>
                    CLÁUSULA QUARTA - DOS PAGAMENTOS
                    <br>
                    4) Os pagamentos deverão ser efetuados de acordo com o descrito no pedido, sendo certo que as compras a prazo sempre ficarão sujeitas a aprovação de crédito e de cadastros de proteção ao crédito (SERASA/SCPC), tudo a critério exclusivo do departamento financeiro da CONTRATADA, que poderá, desta forma, recursar-se a promover a respectiva venda à prazo.
                    <br>
                    4.1) O CONTRATANTE fica desde já ciente, que dos títulos decorrentes de operação de venda parcelada (à prazo), seus créditos poderão ser cedidos para instituição financeira que poderá sub-rogar-se em todos os direitos, independentemente de anuência do CONTRATANTE.
                    <br>
                    4.2) A CONTRATADA se resguarda ao direito de disponibilizar Nota Fiscal ao CONTRATANTE, referente a prestação de serviço em nome próprio ou em nome de quem a CONTRATADA indicar; e uma segunda Nota Fiscal emitida pelo FABRICANTE do produto diretamente em nome do CONTRATANTE.
                    <br><br>
                    CLÁUSULA QUINTA - DA MULTA PELA INADIMPLÊNCIA E RESSARCIMENTO POR PERDAS E DANOS
                    <br>
                    5) Na hipótese de inadimplência por parte da CONTRATANTE em deixar de pagar quaisquer das parcelas assumidas na forma e prazos constantes do pedido, fica toda dívida vencida antecipadamente e de forma automática, acrescida de uma multa por atraso no valor correspondente a 2% (dois por cento) do valor total fixado para a compra e venda, acrescido ainda de mais 10% (dez por cento) do valor total do contrato a título de ressarcimento por perdas e danos de que trata o artigo 389 c.c. artigo 402 e seguintes do Código Civil, ficando assim autorizada a CONTRATADA a efetuar o pronto ajuizamento da cabível ação de execução do presente título executivo extrajudicial, de acordo com a liquidação do crédito na forma aqui estabelecida de maneira livre e consensual.
                    <br>
                    5.1) Em havendo arrependimento do CONTRATANTE após firmado o presente instrumento e quando já iniciada a produção dos equipamentos adquiridos, estes por serem produtos exclusivos e editados de acordo com as especificações únicas do projeto apresentado pelo CONTRATANTE, o mesmo ficará responsável pelo pagamento de multa contratual a título de ressarcimento por perdas e danos de materiais utilizados (conforme artigo 389 c.c. artigo 402 e seguintes do Código Civil) à razão de 20% (vinte por cento) do valor do produto, devidamente detalhado no respectivo pedido. (SCA)
                    <br>
                    5.2) No caso da Cláusula 5, em já tendo sido instalado o equipamento antes do arrependimento, também deverá o CONTRATANTE cumulativamente ressarcir a CONTRATADA pelas despesas advindas com as respectivas instalações, aqui estabelecidas em 15% ( quinze por cento) do valor do produto/equipamento.
                    <br>
                    5.3) Incorre na mesma penalidade prevista no caput da presente Cláusula, a CONTRATADA na hipótese da mesma, sem justo motivo, não fornecer e/ou instalar os produtos objeto do presente contrato no prazo regularmente previsto.
                    <br><br>
                    CLÁUSULA SEXTA - DA ENTREGA DOS PRODUTOS
                    <br>
                    6) A entrega do(s) produto(s) adquirido(s) é de responsabilidade da CONTRATADA, sempre observado o prazo estipulado pelo fabricante, sendo que a instalação deve ser iniciada em até 10 (dez dias) dias após a data de entrega, no local a ser executado o serviço. Caso seja de interesse do CONTRATANTE, referido prazo poderá ser prorrogado, desde que notifique por escrito a CONTRATADA.
                    <br>
                    6.1) Na hipótese do CONTRATANTE proceder referidas instalações, totais ou parciais, por meio de pessoas estranhas aos quadros de funcionários da CONTRATADA, eventuais ocorrências e danos serão de sua exclusiva responsabilidade.
                    <br>
                    6.2) Também é de responsabilidade do CONTRATANTE se fazer presente no local de entrega para receber e conferir o produto, outorgando o respectivo documento de recebimento na nota de entrega, assinando seu nome e anotando seu número de registro geral (RG) ou de CPF. Em hipótese alguma o produto será entregue para estranhos, mesmo que contratados pelo CONTRATANTE, salvo autorização expressa do CONTRATANTE que deverá ser entregue previamente ao representante da CONTRATADA, podendo ainda referida autorização ser encaminhada com até 03 (três) dias de antecedência por meio de correspondência eletrônica (e-mail), com remetente identificado.
                    <br>
                    6.3) Até a data do início da instalação dos equipamentos adquiridos, o local deverá estar em perfeitas condições para a realização dos serviços de instalação e montagem: observadas as plantas respectivas, funcionamento perfeito das instalações elétricas e hidráulica e suas tubulações. Uma cópia da planta (com projeto de instalação elétrica e hidráulica) deverá ser entregue ao representante da CONTRATADA antes da formalização da aquisição do produto, documento que passará a ser parte integrante deste contrato.
                    <br>
                    6.4) Caso o local de instalação do produto não esteja em perfeitas condições, conforme determinado no item acima, ou seja, incompatível com o equipamento adquirido, referido fato retirará da CONTRATADA qualquer responsabilidade pela não realização do serviço de instalação, sem prejuízo do recebimento dos valores devidos pelo CONTRATANTE pela aquisição do equipamento que lhe será entregue, não sendo causa de rescisão contratual, assumindo o CONTRATANTE todas as responsabilidades pelas aferições, medições e respectiva viabilidade do produto adquirido para o local a que se destina.
                    <br><br>
                    CLÁUSULA SÉTIMA - DAS GARANTIAS
                    <br>
                    7.) A garantia pela montagem e execução de serviços será de 01 (um) ano. A CONTRATADA não responderá por esta garantia caso seja constatada a intervenção de terceiros antes da vistoria por profissional vinculado a CONTRATADA. É condição primordial que constatado o defeito de montagem ou execução, seja realizada a notificação imediata e expressa da CONTRATADA, num
                    prazo máximo de 30 (trinta) dias da data da constatação. A inobservância desta condição e/ou o mau uso do produto exonera a CONTRATADA automaticamente de reparar o defeito, constituindo causa de exclusão de garantia e responsabilidade.
                    <br>
                    7.2) Na hipótese dos equipamentos, após entregues, serem manuseados por pessoas despreparadas e/ou que ainda venham a causar danos dada a utilização irregular e em desconformidade com as orientações e especificações dos fabricantes e da CONTRATADA, a garantia se torna sem efeito e prejudicada.
                    <br>
                    7.3) Caso os equipamentos adquiridos sejam danificados por força de acidentes causados por funcionários do CONTRATANTE, ou por mal acondicionamento antes da instalação, igualmente não haverá garantia ou responsabilidades da CONTRATADA.
                    <br>
                    7.4) Se o CONTRATANTE optar por realizar manutenções periódicas nos produtos por meio de técnicos da CONTRATADA, as despesas do técnico para a manutenção periódica dos equipamentos correrão por conta exclusiva do CONTRATANTE e deverão ser pagas antecipadamente de acordo com o valor que será fornecido pela CONTRATADA. Fica expresso que referidos serviços de manutenção periódica não integram o presente contrato, exceto no que se refere a manutenções, reparos e/ou substituições decorrentes de vícios ou defeitos de fabricação, ou ainda, na montagem/instalação.
                    <br><br>
                    CLÁUSULA OITAVA - DA RESERVA DE DOMÍNIO
                    <br>
                    8) Por força de pacto de reserva de domínio, aqui expressamente instituído, e aceito pelas partes, fica reservado à CONTRATADA, até que ocorra total quitação do valor estipulado na presente compra e venda, a propriedade do equipamento e materiais descritos no pedido e que forem entregues e/ou instalados no local indicado pelo CONTRATANTE, tudo conforme artigo 521 e seguintes, do Código Civil, sendo ainda facultado a CONTRATADA reter as prestações até então pagas para cobrir a depreciação da coisa, as despesas extrajudiciais e judiciais necessárias e o mais que de direito lhe for devido, sem necessidade de prestação de contas. Assim, enquanto não quitada a presente compra e venda, a posse do produto constante do pedido é precária, sendo de responsabilidade da CONTRATANTE a adimplência do presente contrato conforme parcelamento e períodos nele estabelecidos em pedido, sendo que, na hipótese de inadimplência de quaisquer das parcelas incorrerá a CONTRATANTE em mora, ficando assim autorizada a CONTRATADA a protestar o presente título e requerer, independentemente de caucionamento, medida judicial liminar na forma de tutela provisória (conforme artigos 294 a 311, do Código de Processo Civil) e sem audiência e anuência prévia do CONTRATANTE, tudo com o objetivo justo de obter o direito à pronta apreensão de todos os equipamentos e materiais efetivamente instalados na respectiva localidade indicada pelo CONTRATANTE.
                    <br><br>
                    CLÁUSULA NONA - DA RESCISÃO AUTOMÁTICA DO CONTRATO POR INADIMPLÊNCIA DO CONTRATANTE/COMPRADOR
                    9) A inadimplência por mais de 40 (quarenta) dias a contar da data aprazada, acarretará a rescisão contratual imediata por culpa do CONTRATANTE, independente de notificação prévia. Enquanto não houver liquidação total das parcelas e a CONTRATADA não optar pela apreensão do produto conforme Cláusula 7, o CONTRATANTE se obriga a manter em perfeito estado de conservação os bens cuja posse precária se integra neste ato, sob pena de ser obrigado a indenizar a CONTRATADA por cada produto perdido ou danificado, pelo mesmo valor da aquisição, corrigido monetariamente da data da aquisição e com juros de 1% (um por cento) ao mês a partir da data da inadimplência constatada.
                    <br>
                    9.1) Em caso de falência do CONTRATANTE fica facultado a CONTRATADA em reivindicar da massa os bens condicionalmente vendidos.
                    <br>
                    9.2) Em caso de morte do CONTRATANTE se pessoa física, eventuais débitos serão efetivamente cobrados dos herdeiros e sucessores, que responderão pelo saldo remanescente, bem como pelo presente contrato.
                    <br><br>
                    CLÁUSULA DÉCIMA - DAS DISPOSIÇÕES GERAIS
                    <br>
                    10) As disposições deste contrato refletem a íntegra dos entendimentos e acordos entre as PARTES, com relação ao seu objeto, prevalecendo sobre entendimentos ou propostas anteriores, escritas ou verbais e somente poderá ser alterado mediante aditivo por escrito devidamente assinado pelas partes e por duas testemunhas.
                    <br>
                    10.1) Se qualquer das disposições ou cláusulas deste contrato for judicialmente declarada nula ou inválida, essa declaração não afetará a validade das demais cláusulas e disposições contratuais e de eventuais aditivos, que se manterão em pleno vigor.
                    <br>
                    10.2) As partes contratantes elegem o foro da comarca de Londrina/PR, com expressa renúncia a qualquer outro, por mais privilegiado que possa ser, para dirimir quaisquer questões judiciais, oriundas direta e indiretamente deste Contrato.
                    <br>
                    10.3) E assim por estarem justos e contratados, assinam o presente contrato em 02 (duas) vias de igual teor e forma, para um só efeito, obrigando-se por si a bem e fielmente cumpri-lo, em todas as suas disposições, na presença de 02 (duas) testemunhas que também o subscrevem.
                    <br>
                    10.4) Faz parte e integra o presente instrumento o PEDIDO, assim como o(s) projeto(s) de que trata a Cláusula 6.3.

                </ul>
            </div>

        </div>
        <div class="separator"></div>
        <div class="footer controle-footer">
            {{info_sytem()}}
        </div>

    </body>
</html>
