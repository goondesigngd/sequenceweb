@extends("main")
@section("content")
<div id="page-wrapper">
	<div class="row">
		<div class="col-lg-12">

			<h1 class="page-header">
			@if(get_from_array($row,'codcontareceber',0) > 0)
				Assistente de Cobrança {{get_from_array($result_loja,'fantasia')}}.
			@else
				Pagamento não localizado
			@endif
			</h1>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12">

			@if(get_from_array($row,'metodopagamento') =="creditCard")
				<p>
					<strong>
					>>>> Os dados do cartão estão em análise. Logo você receberá a confirmação do pagamento por e-mail. <<<<
					<br/>Dede-já agradecemos.
					</strong>
				</p>
			@endif

			@if(get_from_array($row,'metodopagamento') == "boleto")

				<p></p>
				<div class="form_box form_box3">
					<a href="{{get_from_array($row,'linkboleto')}}" class="btn btn-info">
					<span class="glyphicon glyphicon-barcode"></span>
						Visualizar boleto gerado
					</a>
				</div>
				<p></p>

			@endif

			<p>
				Segue abaixo a relação dos serviços e as opções de pagamento disponíveis.
				<br />
				Em casos de dificuldades no pagamento, contate-nos atravás do e-mail
				{{get_from_array($result_loja,'email')}}, ficaremos felizes em atendêr.
			</p>



		</div>
	</div>
	<div class="row">
		<!-- /alert -->
		<div id="alert_container"></div>
		<!-- /#alert -->
		<div class="col-lg-12">

			<form id="data-form" method="post">
				{!! csrf_field() !!}

				<div class="panel panel-default">
					<div class="panel-body">
						<ul class="nav nav-tabs">
							<li class="active">
								<a href="#principal" data-toggle="tab">Dados de Cadastro</a>
							</li>

						</ul>


						<div class="tab-content panel-cad">

							<div class="row">
									<div class="col-lg-6">
										<p>Nome: <strong>{{get_from_array($result_cliente,'nome')}}</strong></p>
										<p>Documento: <strong>{{get_from_array($result_cliente,'cpf')}}</strong></p>
										<p>E-mail: <strong>{{get_from_array($result_cliente,'email')}}</strong></p>
										<p>Telefone: <strong>{{get_from_array($result_cliente,'telefone')}}</strong></p>

									</div>

									<div class="col-lg-6">
										<p>Rua: <strong>{{get_from_array($result_endereco,'endereco')}}</strong></p>
										<p>Número: <strong>{{get_from_array($result_endereco,'numero')}}</strong></p>
										<p>Cidade: <strong>{{get_from_array($result_endereco,'desccidade')}}</strong></p>
										<p>Bairro: <strong>{{get_from_array($result_endereco,'descbairro')}}</strong></p>
										<p>CEP: <strong>{{get_from_array($result_endereco,'cep')}}</strong></p>
									</div>

									<input type="hidden" name="nome_cliente" value="{{get_from_array($result_cliente,'nome')}}" />
									<input type="hidden" name="cpf_cliente" value="{{get_from_array($result_cliente,'cpf')}}" />
									<input type="hidden" name="email_cliente" value="{{get_from_array($result_cliente,'email')}}" />
									<input type="hidden" name="fone_cliente" value="{{get_from_array($result_cliente,'telefone')}}" />

							</div>

							<hr />

							<div class="tab-pane fade in active" id="principal">

								<div id="documentData" class="salesOrderGroup">

									<input type="hidden" name="lg" value="{{ store_encoded() }}" />
									<input type="hidden" name="codloja" value="{{get_from_array($row,'codloja')}}"/>
									<input type="hidden" name="codcontareceber" value="{{get_from_array($row,'codcontareceber')}}" />

								</div>

								<table width="100%" class="table table-striped table-bordered table-hover table-browser" id="dataTables-main">
									<thead>
										<tr>
											<th>Número Documento</th>
											<th width="90%" >Rela&ccedil;&atilde;o dos Serviços / Produtos da Cobrança.</th>
											<th>Emissão</th>
											<th>Vencimento</th>
											<th>Valor(R$)</th>
										</tr>
									</thead>
									<tbody>

										@php($v_total = 0)

										@for($i=0 ; $i < getCounter($row)  ; $i++)

										<tr>
											<td> {{get_from_array($row,'documento',$i)}}/{{get_from_array($row,'parcela',$i)}}</td>
											<td> {{get_from_array($row,'observacoes',$i)}}</td>
											<td> {{get_data_format(get_from_array($row,'emissao',$i))}}</td>
											<td> {{get_data_format(get_from_array($row,'vencimento',$i))}}</td>
											<td> {{get_currency_format(get_from_array($row,'valorconta',$i))}}</td>
											@php($v_total += get_from_array($row,'valorconta',$i))
										</tr>

										@endfor

									</tbody>
									<tfoot>
										<tr >
											<td><strong> </strong></td>
											<td><strong> </strong></td>
											<td><strong> </strong></td>
											<td><strong> Total (R$)</strong></td>
											<td><strong>{{get_currency_format($v_total)}}</strong></td>

										</tr>
									</tfoot>

								</table>

							</div>


							<div class="tab-content panel-cad">
								<div class="tab-pane fade in active" id="principal">
									<div class="row">
										<div class="col-lg-6">

											<!-- colocar o loading em algum lugar melhor -->
											<div id="paymentMethodLoading">
												Aguardeeee....
											</div>

											<!-- melhorar a visualização dos campos -->
											<div class="painel-meios-pagamento panel-default" id="paymentMethods">

												<input type="hidden" name="totalservices" id="totalServices" value="{{ $v_total }}" />

												<h3>Escolha a forma de Pagamento abaixo.</h3>
												<hr />

												<div id="paymentMethodsOptions">
													<div class="btn btn-primary">
														<input id="creditCardRadio" type="radio" name="changePaymentMethod" value="creditCard" checked="checked" />
														<label for="creditCardRadio">Cart&atilde;o de Cr&eacute;dito</label>
													</div>

													<div class="btn btn-info">
														<input id="boletoRadio" type="radio" name="changePaymentMethod" value="boleto" />
														<label for="boletoRadio">Boleto Bancário</label>
													</div>

												</div>
											</div>

											<div class="painel-cartao-credito panel-default" >

												<div id="creditCardData" class="paymentMethodGroup " dataMethod="creditCard">

													<div id="cardData">

														<br />
														<br />
														<p>Preencha o formulário abaixo com os dados do cartão de crédito.</p>
														<hr />
														<div class="imagem-cartao">
															<!-- <img src="{{ asset('img/imgCartaoCredito.png') }}" width="50" /> -->
														</div>

														<div class="form-group-default" id="cardBrand">
															<label for="cardNumber">N&uacute;mero do Cartão</label>
															<input type="text" name="cardNumber" id="cardNumber" class="cardDatainput card form-control"
															data-mask="9999999999999999" placeholder="Digite o número do cartão" value="{{$data_checkout['credit_card_number']}}"  />
														</div>

														<div class="form-group-default">
															<label for="cardExpirationMonth">Data de Vencimento</label>
															<div style="width:100%;">

																<select id="cardExpirationMonth" name="cardExpirationMonth" style="width:140px;" class="form-control">
																	<option >Mês</option>

																	@php($month = get_months())

																	@for($i = 0 ; $i < getCounter($month) ; $i++ )

																	<option value="{{$i+1}}" {{($i+1 == $data_checkout['credit_card_month'] ? 'selected': '')}} >{{$i+1}} - {{$month[$i]}}</option>

																	@endfor

																</select>

																<label for="cardExpirationYear">Ano de Vencimento</label>
																<select id="cardExpirationYear" name="cardExpirationYear" style="width:80px;" class="form-control">

																	<option>Ano</option>

																	@for($i = 0 ; $i < 20 ; $i++)

																	@php($year = date('Y')+$i)

																	<option value="{{$year}}" {{($year == $data_checkout['credit_card_year'] ? 'selected': '')}}>{{$year}}</option>

																	@endfor

																</select>

															</div>
														</div>

														<div class="form-group-default">
															<label for="cardCvv">C&oacute;digo de Seguran&ccedil;a</label>
															<input type="text" name="cardCvv" id="cardCvv" maxlength="5" class="cardDatainput form-control" style="width:60px;" value="{{$data_checkout['credit_card_number_cvv']}}"
															data-mask="999" placeholder="CVV" />
														</div>

													</div>

													<div class="form-group-default" >

														<label for="installmentQuantity">Parcelamento</label>
														<select name="installmentQuantity" id="installmentQuantity" class="form-control" style="width:150px;" > </select>
														<input type="hidden" name="installmentValue" id="installmentValue" />
														<input type="hidden" name="installmentNumber" id="installmentNumber" />
													</div>

													<div class="form-group-default">
														<label for="creditCardHolderBirthDate">Data de Nascimento</label>
														<div style="width:100%;">
															<input type="text" name="creditCardHolderBirthDate" id="creditCardHolderBirthDate" class="form-control" style="width:150px;" data-mask="99/99/9999" value="{{$data_checkout['credit_card_holder_birthday']}}" />
														</div>
														<div class="form-group-default">
															<label for="creditCardHolderName">Nome (Como est&aacute; impresso no cart&atilde;o)</label>
															<input type="text" name="creditCardHolderName" id="creditCardHolderName" holderField="name"  class="form-control" value="{{$data_checkout['credit_card_holder_name']}}" />
														</div>

														<div class="form-group-default">
															<label for="creditCardHolderCPF">CPF Titular (somente n&uacute;meros)</label>
															<input type="text" name="creditCardHolderCPF" id="creditCardHolderCPF" data-mask="999.999.999-99"  class="form-control" style="width:250px;" holderField="cpf" maxlength="11" value="{{$data_checkout['credit_card_holder_cpf']}}" />
														</div>

													</div>

													<input type="hidden" name="creditCardToken" id="creditCardToken"  />
													<input type="hidden" name="creditCardBrand" id="creditCardBrand" value="visa"  />

													<button type="button" id="creditCardPaymentButton" class="btn btn-success" style="margin-top:10px; width:100%;">
													<span class="glyphicon glyphicon-credit-card"></span>
														Confirmar Pagamento
													</button>

												</div>

												<div id="eftData" class="paymentMethodGroup" dataMethod="eft">
													<ul>
														<li dataBank="bancodobrasil" class="bank-flag bancodobrasil">
															Banco do Brasil
														</li>
														<li dataBank="bradesco" class="bank-flag bradesco">
															Bradesco
														</li>
														<li dataBank="itau" class="bank-flag itau">
															Itau
														</li>
														<li dataBank="banrisul" class="bank-flag banrisul">
															Banrisul
														</li>
														<li dataBank="hsbc" class="bank-flag hsbc">
															HSBC
														</li>
													</ul>
												</div>

												<div id="boletoData" class="paymentMethodGroup" dataMethod="boleto">
												<br/>
													<br/>
													<p>Clique no botão abaixo para gerar o boleto para pagamento.</p>
													<button type="button" id="boletoButton" class="btn btn-success">
													<span class="glyphicon glyphicon-barcode"></span>
														Gerar Boleto
													</button>
												</div>

											</div>

											<div class="form_box form_box3">
												<!-- <button type="submit" class="button button--aylen button_solo">
												Efetuar pagamento
												</button> -->
											</div>


										</div>

									</div>
								</div>

							</div>

						</div>
					<!-- /.panel-body -->
					</div>

				</div>
			</form>
			<!-- <div class="row">
				<div class="col-lg-12">
					<p class="row-browser">
						<div class="tooltip-demo">
							<button type="button" class="btn btn-success" data-toggle="tooltip"  title="Confirmar os dados do e-mail" onclick="submit_form('#data-form');" >
								<span class="glyphicon glyphicon-cloud-upload"></span>
								Continuar
							</button>
						</div>
					</p>

				</div>
			</div> -->
		</div>
		<!-- /.col-lg-12 -->
	</div>
</div>
<!-- /#page-wrapper -->


<!-- Funçoes do módulo -->


<script type="text/javascript" src="{{$data_checkout['javascript_url']}}"></script>

<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
<script type="text/javascript" src="{{asset('js/jquery.colorbox-min.js')}}"></script>

<script type="text/javascript">
	// var formatMoney = function(valor) {
	// 	var valorAsNumber = Number(valor);
	// 	return 'R$ ' + valorAsNumber.toMoney(2, ',', '.');
	// }

	Number.prototype.toMoney = function(decimals, decimal_sep, thousands_sep) {
		var n = this,
		    c = isNaN(decimals) ? 2 : Math.abs(decimals),
		    d = decimal_sep || '.',
		    t = ( typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
		    sign = (n < 0) ? '-' : '',
		    i = parseInt( n = Math.abs(n).toFixed(c)) + '',
		    j = (( j = i.length) > 3) ? j % 3 : 0;
		return sign + ( j ? i.substr(0, j) + t : '') + i.substr(j).replace(/(\d{3})(?=\d)/g, "$1" + t) + ( c ? d + Math.abs(n - i).toFixed(c).slice(2) : '');
	}
	var areaToParams = function(area, params) {
		params = params || {};

		$("#" + area).find('input, select').each(function() {
			params[ $(this).attr('name')] = removerHifen($(this).val());
		});
	}
	var startsWith = function(data, input) {
		return data.substring(0, input.length) === input;
	}
	var loading = function(status="show", text="processando...") {

		var selector = "#paymentMethodLoading";

		if (status == 'show') {
			_msg = "<span><img src=\"{{asset('img/loading_icon.gif')}}\" width=\"50\" />" + text + "</span>";

			$(selector).css('display', 'block');
			$(selector).empty();
			$(selector).html(_msg);
		}

		if (status == 'hidde') {
			$(selector).empty();
		}

		positionMsg();

	}

	var messages = function(text, status="show") {

		var selector = "#paymentMethodLoading";

		if (status == 'show') {
			_msg = "<span>" + text + "</span>";
			$(selector).html(_msg);
		}

		if (status == 'hidde') {
			$(selector).empty();
		}

		positionMsg();

	}

	var positionMsg = function() {

		// $("html, body").animate({
		// 	scrollTop : 0
		// }, "slow");

	}
	var redirectFinally = function() {

		document.location.reload(true);

	}
	var showTransactionCode = function(code) {

		var html = ('<h1 class="success">' + code + '</h1>');

		loading('show', html);

		redirectFinally();
	}
	var showWaitingPayment = function(paymentName) {

		var html = ('<h1 class="success">' + paymentName + '</h1>');

		loading('show', html);
		redirectFinally();

	}
	var showPaymentErrors = function(errors) {

		if ( typeof errors == 'object') {

			var html = '<ul class="errors">';

			for (var i in errors) {
				html += ('<li>' + errors[i].error.message + '</li>');
			}

			html += ('</ul>');

			messages(html);

		}

	}
	var showCardTokenErrors = function(errors) {

		if ( typeof errors == 'object') {

			var html = '<ul class="errors">';

			for (i in errors) {
				html += ('<li>' + errors[i] + '</li>');
			}

			html += ('</ul>');

			messages(html);

		}

	}
	var hideMessages = function() {
		loading('hidde');
	}

</script>

<script type="text/javascript">
	// Setting the application NameSpace
	var MyApplication = window.MyApplication || {};
	MyApplication.CheckoutPage = new function() {

		var hasSessionId = false;
		// Inicia sem sessionId

		var updateSessionId = function(callback) {

			loading('show');

			$.ajax({
				url : "{{ get_route('checkoutSession') }}",
				//contentType: "application/json;",
				//contentType: "text/plain",
				type : "POST",
				data : {
					"_token" : $('meta[name="csrf-token"]').attr('content'),
					"lg" : $('input[name="lg"]').val(),
					"codloja" : $('input[name="codloja"]').val()
				},
				dataType : 'JSON',
				cache : false,
				success : function(response) {

					PagSeguroDirectPayment.setSessionId(response);

					hasSessionId = true;
					cardBrandEvents();
					callback();

				},
				error : function(jqXHR, exception) {

					var msg = '';

					if (jqXHR.status === 0) {
						msg = 'Not connect.\n Verify Network.';
					} else if (jqXHR.status == 404) {
						msg = 'Requested page not found. [404]';
					} else if (jqXHR.status == 500) {
						msg = 'Internal Server Error [500].';
					} else if (exception === 'parsererror') {
						msg = 'Requested JSON parse failed.';
					} else if (exception === 'timeout') {
						msg = 'Time out error.';
					} else if (exception === 'abort') {
						msg = 'Ajax request aborted.';
					} else {
						msg = 'Uncaught Error.\n' + jqXHR.responseText;
					}
					console.log(msg);
					//alert(msg);

				},
				complete : function() {
					//alert('complete');
					hideMessages();
				}
			});

		}
		// Atualiza dados de parcelamento atráves da bandeira do cartão
		var updateInstallments = function(brand) {

			var amount = Number($("#totalServices").val());

			PagSeguroDirectPayment.getInstallments({
				amount : amount,
				brand : brand,
				success : function(response) {

					// Para obter o array de parcelamento use a bandeira como "chave" da lista "installments"
					var installments = response.installments[brand];

					var options = '';
					for (var i in installments) {

						var optionItem = installments[i];
						var optionQuantity = optionItem.quantity;
						// Obtendo a quantidade
						var optionAmount = optionItem.installmentAmount;
						// Obtendo o valor
						var optionLabel = (optionQuantity + "x R$" + formatMoney(optionAmount));
						// montando o label do option
						var price = Number(optionAmount).toMoney(2, '.', '');

						options += ('<option value="' + optionItem.quantity + '" dataprice="' + price + '">' + optionLabel + '</option>');
						break;

					}

					// Atualizando dados do select de parcelamento
					$("#installmentQuantity").html(options);

					// Exibindo select do parcelamento
					$("#installmentsWrapper").show();

					// Utilizando evento "change" como gatilho para atualizar o valor do parcelamento
					$("#installmentQuantity").trigger('change');

				},
				error : function(response) {

				},
				complete : function(response) {

				}
			});

		}
		var updateCardBrand = function(cardBin) {

			PagSeguroDirectPayment.getBrand({

				cardBin : cardBin,

				success : function(response) {

					var brand = response.brand.name;

					//alert(brand);

					$("#cardBrand").attr('brand', brand);
					$("#creditCardBrand").val(brand);

					updateInstallments(brand);

				},

				error : function(response) {
					console.log("Erros");
					console.log(response);
				},

				complete : function(response) {
					console.log("Complete");
					console.log(response);
				}
			});

		}

		var updateTotalPrice = function(method){

//			$("#totalpedido-lbn").empty();
//			$("#totalpedido").val($("#totalpedidobase").val());

			if(method=='creditCard'){

				if($("#installmentNumber").val() > 0){
					// valor com juros das parcelas
					$("#totalServices").val( $("#installmentNumber").val() * $("#installmentValue").val() );
				}

				//$("#totalpedido-lbn").html(formatMoney($("#totalpedido").val()));

			}

			if(method=='boleto'){
				//$("#totalpedido-lbn").html(formatMoney($("#totalpedido").val()));
			}

		}

		/* Que muda os metodos de pagamento */
		var changeMethod = function(method) {

			loading('show');

			updateTotalPrice(method);

			var showBox = function() {

				var allMethods = $(".paymentMethodGroup");
				var thisMethod = allMethods.filter("[dataMethod='" + method + "']");

				allMethods.hide();
				thisMethod.show();
				loading('hidde');

			}
			if (hasSessionId) {
				showBox();
			} else {
				// obter sessioId se ainda não foi setado
				updateSessionId(showBox);
			}

		}
		/* Atualiza o token */
		var updateCardToken = function(callback) {

			PagSeguroDirectPayment.createCardToken({

				cardNumber : removerHifen($("#cardNumber").val()),
				brand : $("#creditCardBrand").val(),
				cvv : $("#cardCvv").val(),
				expirationMonth : $("#cardExpirationMonth").val(),
				expirationYear : $("#cardExpirationYear").val(),

				success : function(response) {
					// Obtendo token para pagamento com cartão
					var token = response.card.token;

					// Executando o callback (pagamento) passando o token como parâmetro
					callback(token);

				},

				error : function(response) {
					showCardTokenErrors(response.errors);

				},

				complete : function(response) {

				}
			});

		}
		// Fazer pagamento de qualquer tipo
		var doPayment = function(params, callback) {
			// travando a tela (loading)
			loading('show', 'Processando informação de pagamento.');

			// Adicionando dados do comprador aos parâmentros de pagamento
			areaToParams("buyerData", params);

			// dados do pedido de vendas
			areaToParams("documentData", params);

			console.log('aqui');
			console.error(params);

			// Adicionando dados dos items (carrinho) aos parâmetros de pagamento
			//addCartData(params);

			// Atualizando hash do comprador
			params.senderHash = PagSeguroDirectPayment.getSenderHash();

			params._token = $('meta[name="csrf-token"]').attr('content');
			// Request para o PHP passando os dados do pagamento
			$.ajax({
				url : "{{ get_route('confirmPayment') }}",
				//contentType: "application/json",
				type : "POST",
				data : params,
				dataType : 'JSON',
				cache : false,
				success : function(response) {

					//console.error(response);
					//return;
					// Executa o callback passado como parâmentro
					callback(response.transaction);
				},
				error : function(jqxhr) {
					// Liberando a tela (esconde o loading)
					//hideMessages();

					// obtendo lista de erros
					var response = $.parseJSON(jqxhr.responseText);

					//console.error(response);

					// Exibindo lista de erros
					showPaymentErrors(response.errors);

				}
			});

		}
		// Pagamento com cartão de crédito
		var creditCardPayment = function() {

			loading('show');

			//////////////////////////////////////
			// fazer validação nesse ponto;
			//////////////////////////////////////
			updateCardToken(function(cardToken) {
				// Atualizando field que deve conter o valor do token
				$("#creditCardToken").val(cardToken);

				var params = {
					paymentMethod : 'creditCard'
				}
				// Adicionando dados do cartão de crédito aos parâmentros de pagamento
				areaToParams("creditCardData", params);
				// Fazer pagamento via cartão de crédito passando um callback a ser executado no final
				doPayment(params, function(transaction) {
					// Aqui você tem o código da transação no final do pagamento
					showTransactionCode(transaction.code);

				});

			});

		}

		// Alerando tipo de meio de pagamento (cartão, boleto ou tef)
		var changeMethodEvents = function() {
			var radioInputs = $("input[name='changePaymentMethod']");
			radioInputs.click(function() {

				var method = $(this).val();


				changeMethod(method);

			});
			radioInputs.filter(":checked").trigger("click");
		}

		// Pagamento via cartão de crédito no click do "botão pagar"
		var creditCardPaymentEvents = function() {
			$("#creditCardPaymentButton").click(function() {
				creditCardPayment();
			});
		}
		// Gerenciando bandeira do cartão
		var cardBrandEvents = function() {

			var verifyBrand = function() {

				// Obtendo apenas os 6 primeiros dígitos (bin)
				var cardBin = $("#cardNumber").val().substring(0, 6);

				// Atualizar Brand apenas se tiver 6 ou mais dígitos preenchidos
				if (String(cardBin).length >= 6) {

					// Atualizar Brand
					updateCardBrand(cardBin);

				} else {

					// Se não digitou o número do cartão, esconder parcelamento
					$("#installmentsWrapper").hide();

				}

			}
			// Verificar bandeira após qualquer mudança nos inputs de cartão de crédito
			$(".cardDatainput").change(function() {
				verifyBrand();
			});

			// Verificar bandeira logo no início
			verifyBrand();

		}
		// Atualizando o valor do parcelamento
		var installmentQuantityEvents = function() {

			$("#installmentQuantity").change(function() {

				var option = $(this).find("option:selected");

				if (option.length) {

					$("#installmentValue").val(option.attr("dataprice"));
					$("#installmentNumber").val(option.val());

					updateTotalPrice('creditCard');

				}
			});
		}

		var holderEvents = function() {

			var holderData = $("#holderData");

			// Usar dados do comprador para preencher dados do dono do cartão
			$("#sameHolder").click(function() {

				$("#buyerData input[holderField]").each(function() {
					var fieldRef = $(this).attr('holderField');
					var value = $(this).val();
					holderData.find("input[holderField=\"" + fieldRef + "\"]").val(value);
				});

				$("#creditCardHolderBirthDate").focus();
				holderData.show();

			});

			// limpar dados do dono do cartão para preecher novo
			$("#otherHolder").click(function() {
				holderData.find("input").val('');
				holderData.show();
				$("#creditCardHolderBirthDate").focus();
			});

			// Verificar no início
			$("input[name='holderType']:checked").trigger('click');

		}
		// Adicionar dados do carrinho aos parâmetros de pagamento
		var addCartData = function(params) {

			$("#cartTable tbody tr").each(function(index, element) {
				$(element).find("td").each(function() {
					if ($(this).attr("data-name")) {
						if (startsWith($(this).attr("data-name"), "itemAmount")) {
							params[$(this).attr("data-name") + (index + 1)] = $(this).html().replace(",", ".");
						} else {
							params[$(this).attr("data-name") + (index + 1)] = $(this).html();
						}
					}
				});
			});

		}
		// Pagamento com TEF
		var eftEvents = function() {

			$(".bank-flag").click(function() {
				var bank = $(this).attr("dataBank");
				var params = {
					paymentMethod : 'eft',
					bankName : bank
				}

				doPayment(params, function(transaction) {
					window.open(transaction.paymentLink);
					showWaitingPayment("Débito online");
				});
			});

		}
		// Pagamento com boleto
		var boletoEvents = function() {

			$("#boletoButton").click(function() {
				var params = {
					paymentMethod : 'boleto'
				}

				areaToParams("boletoData", params);

				doPayment(params, function(transaction) {

					window.open(transaction.paymentLink);
					showWaitingPayment("Pagamento com boleto...");
				});
			});

		}


		// Aplicando eventos apenas quado o documento estiver pronto
		$(document).ready(function() {

			changeMethodEvents();
			holderEvents();
			creditCardPaymentEvents();
			installmentQuantityEvents();
			eftEvents();
			boletoEvents();

			// Utilizando evento "change" como gatilho para atualizar o valor do parcelamento
			//$("#installmentQuantity").trigger('change');


		});

	}
	function removerHifen(texto) {
		if (texto != null && texto.length > 0) {
			return texto.replace(/-/g, "");
		}
		return '';
	}

</script>

<!-- Funçoes do sistema -->
<script src="{{asset('js/resources-sw.js')}}{{query_string_version()}}"></script>

<script>

	/*  START FOR EACH SCRIPT*/
	function createComplete() {

		// $('input[name="descricao"]').focus();

		// AjaxSender.submit("{{url('emails/send-subscribe')}}", "#data-form", function(data) {
		// 	$('#data-form')[0].reset();
		// 	window.location.href = "{{url('endline')}}";
		// });

	}
</script>
@endsection
