@extends("main")
@section("content")
<div id="page-wrapper">
	<div class="row">
		<div class="col-lg-12">

			<h1 class="page-header">

			@if(get_from_array($row,'metodopagamento') =="creditCard")
				Pagamento com Cartão de Crédito.
			@endif

			@if(get_from_array($row,'metodopagamento') =="boleto")
				Boleto Gerado!
			@endif

			</h1>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12">

			@if(get_from_array($row,'metodopagamento') =="creditCard")
				<p>
					Os dados do cartão estão em análise. Logo você receberá a confirmação do pagamento por e-mail.
					<br/>Dede-já agradecemos.
				</p>
			@endif

			@if(get_from_array($row,'metodopagamento') == "boleto")

				<p>
				</p>
				<div class="form_box form_box3">
					<a href="{{get_from_array($row,'linkboleto')}}" class="btn btn-info">
					<span class="glyphicon glyphicon-barcode"></span>
						Visualizar Boleto
					</a>
				</div>

			@endif



			<p></p>

		</div>
	</div>
	<div class="row">
		<!-- /alert -->
		<div id="alert_container"></div>
		<!-- /#alert -->
		<div class="col-lg-12">

			<form id="data-form" method="post">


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


										</div>

									</div>
								</div>

							</div>

						</div>
					<!-- /.panel-body -->
					</div>

				</div>
			</form>

		</div>
		<!-- /.col-lg-12 -->
	</div>
</div>
<!-- /#page-wrapper -->


<!-- Funçoes do sistema -->
<script src="{{asset('js/resources-sw.js')}}{{query_string_version()}}{{query_string_version()}}"></script>

<script>

	/*  START FOR EACH SCRIPT*/
	function createComplete() {

		// $('input[name="descricao"]').focus();

		// AjaxSender.submit(" url('emails/send-subscribe')}}", "#data-form", function(data) {
		// 	$('#data-form')[0].reset();
		// 	window.location.href = "url('endline')}}";
		// });

	}
</script>
@endsection
