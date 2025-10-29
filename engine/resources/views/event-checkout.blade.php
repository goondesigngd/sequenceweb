@extends("main")
@section("content")
<div class="external">
	<div id="page-wrapper">

		@if(getCounter($result)==0)

		<div class="row">
			<div class="col-lg-12">

				<h1 class="page-header"> {{$msg}}</h1>
				<p>
					Entre em contato com o administrador do evento através do email: <a class="btn btn-info" href="mailto:{{get_from_array($result_lojas,'email')}}">{{get_from_array($result_lojas,'email')}}</a>
				</p>

			</div>
		</div>

		@else

		<div class="row">
			<div class="col-lg-12">

				<h1 class="page-header"> Checkout de Pagamento</h1>

				<p>
					{{get_from_array($result,'titulo')}}
				</p>

			</div>
		</div>
		<div class="row">
			<div class="col-lg-12">



				<!-- /alert -->
				@if(get_message_slim($flash,'warning'))
				<div id="alert_container">
					<div class="alert alert-warning alert-dismissable">
						<button type="button" class="close" data-dismiss="alert" aria-hidden="true">
							&times;
						</button>
						<strong>OPS :(</strong>
						<br />
						<span>{{get_message_slim($flash,'warning')}}.</span>
					</div>

				</div>
				<!-- /#alert -->
				@endif

			</div>

		</div>
		<div class="row">

			<form id="data-form" method="post" action="{{url('forms/subscribe')}}">

				<div class="col-lg-12">

					<div class="panel panel-default">
						<div class="panel-body">
							<ul class="nav nav-tabs">
								<li class="active ">
									<a href="#principal" data-toggle="tab">Tabela de Valores</a>
								</li>

							</ul>
							<div class="tab-content panel-cad">
								<div class="tab-pane fade in active" id="principal">

									<input name="lg" type="hidden"  value="{{$lg}}" >
									<input name="event" type="hidden" value="{{get_from_array($result,'hash')}}" >

									<table width="100%" class="table table-striped table-bordered table-hover table-browser" id="dataTables-main">
										<thead>
											<tr>
												<th width="90%" >Rela&ccedil;&atilde;o dos Itens de Pagamento</th>
												<th>Valor ({{get_currency_prefix()}})</th>

											</tr>
										</thead>
										<tbody>

											@php($v_total = 0)

											@for($i=0 ; $i < getCounter($result_payment)  ; $i++)
											<tr >
												<td> {{get_from_array($result_payment,'titulo',$i)}} {{get_from_array($result_payment,'descricao',$i)}}</td>
												<td> {{get_currency_format(get_from_array($result_payment,'valor',$i))}}</td>
												@php($v_total += get_from_array($result_payment,'valor',$i))
											</tr>
											@endfor
										</tbody>
										<tfoot>
											<tr>
												<td class="text-right"><strong> Total</strong></td>
												<td><strong>{{get_currency_format($v_total)}}</strong></td>

											</tr>
										</tfoot>

									</table>

								</div>

							</div>

						</div>
						<!-- /.panel-body -->
					</div>

				</div>


				{!! csrf_field() !!}
				<div class="col-lg-12">

					<div class="panel panel-default">
						<div class="panel-body">
							<ul class="nav nav-tabs">
								<li class="active ">
									<a href="#principal" data-toggle="tab">Dados de Inscriç&atilde;o</a>
								</li>

							</ul>
							<div class="tab-content panel-cad">
								<div class="tab-pane fade in active" id="principal">

									<input name="lg" type="hidden"  value="{{$lg}}" >
									<input name="event" type="hidden" value="{{get_from_array($result,'hash')}}" >

									@include("partials.credential-fields-text")

								</div>

							</div>

						</div>
						<!-- /.panel-body -->
					</div>

					@for($i=0 ; $i < getCounter($arr_relations) ; $i++)




					<div class="panel panel-default">
						<div class="panel-body">
							<ul class="nav nav-tabs">
								<li class="active ">
									<a href="#principal" data-toggle="tab">Lista de {{get_from_array($arr_relations[$i]['table'],'descricao')}}</a>
								</li>

							</ul>
							<div class="tab-content panel-cad">
								<div class="tab-pane fade in active" id="principal">
									<div class="tab-content panel-cad">
										<div class="tab-pane fade in active" id="principal">
											<table width="100%" class="table table-striped table-bordered table-hover table-browser" id="dataTables-main">
												<thead>
													<tr>

														@for($i2=0 ; $i2 < getCounter($arr_relations[$i]['fields']) ; $i2++)

															@if(get_boolean(get_from_array($arr_relations[$i]['fields'],'ocultar',$i2)))
																@continue;
															@endif


															<th>{{get_from_array($arr_relations[$i]['fields'],'titulo',$i2)}}</th>
														@endfor

													</tr>
												</thead>
												<tbody>


													@for($iRow=0 ; $iRow < getCounter($arr_relations[$i]['values']) ; $iRow++)

														<tr>
															@for($in=0 ; $in < getCounter($arr_relations[$i]['fields']) ; $in++)



																@if(get_boolean(get_from_array($arr_relations[$i]['fields'],'ocultar',$in)))
																	@continue;
																@endif


																<!-- Data -->
																@if(get_from_array($arr_relations[$i]['fields'],'formatacao',$in)==5)
																<td>{{get_data_format(get_from_array($arr_relations[$i]['values'],get_from_array($arr_relations[$i]['fields'],'nome',$in),$iRow))}}</td>

																<!-- Money -->
																@elseif(get_from_array($arr_relations[$i]['fields'],'formatacao',$in)==9)
																<td>{{get_currency_format(get_from_array($arr_relations[$i]['values'],get_from_array($arr_relations[$i]['fields'],'nome',$in),$iRow))}}</td>

																<!-- Img -->
																@elseif(get_from_array($arr_relations[$i]['fields'],'formatacao',$in)==7)
																<td>
																	@if(!empty(get_from_array($arr_relations[$i]['values'],get_from_array($arr_relations[$i]['fields'],'nome',$in),$iRow)))
																		<span class="glyphicon glyphicon-picture"></span>
																	@endif
																</td>

																@else

																<td>{{get_from_array($arr_relations[$i]['values'],get_from_array($arr_relations[$i]['fields'],'nome',$in),$iRow)}}</td>

																@endif

															@endfor


														</tr>
													@endfor

													@if(getCounter($arr_relations) == 0)

														<tr>
															<td colspan="{{getCounter($result_campos)+1}}">
																Ainda não foi incluído informações  :(
															</td>
														</tr>

													@endif

												</tbody>

											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					@endfor

				</div>




				<div class="col-lg-12">
					<h3>
						Escolha abaixo sua melhor opção de pagamento
					</h3>
				</div>


				@if(getCounter($result_pix) > 0 )
					<div class="col-lg-12">
						<p class="row-browser">
							<div class="tooltip-demo">
								<a class="btn btn-primary col-lg-6" data-toggle="modal" data-target="#myModalPix"> FAZER PIX <span class="fa fa-qrcode"></span></a>
							</div>
						</p>
					</div>
				@endif

				@if(getCounter($result_pagseguro) > 0 )
				<div class="col-lg-12">
					<p class="row-browser">
						<div class="tooltip-demo">

							<a  href="{{$result_pagseguro[0]->link}}" target="blank" class="btn btn-success col-lg-6" data-toggle="tooltip"  title="Concluir pagmento" > {{$result_pagseguro[0]->texto}} <span class="fa fa-money"></span> </a>
							
							<!-- @if(empty($result_api))
							<a  href="{{$result_api}}" class="btn btn-success col-lg-6" data-toggle="tooltip"  title="Concluir pagmento" > PAGAMENTO COM CARTÃO OU BOLETO <span class="fa fa-money"></span> </a>
							@endif -->
						</div>
					</p>
				</div>
				@endif

			</form>
		</div>


		@if(getCounter($result_pix) > 0 )
		<!-- Modal 2 -->
		<div class="modal fade" id="myModalPix" tabindex="-1" role="dialog" aria-labelledby="myModalPix" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">
							&times;
						</button>
						<h4 class="modal-title" id="myModalTermosLabel">{{get_from_array($result_pix,'titulo')}}</h4>
					</div>
					<div class="modal-body">
						<div class="panel panel-default">
							<div class="panel-body">

								<p>
								@for($i = 0 ; $i < getCounter($result_imgs) ; $i++ )
									<img src="{{get_img(get_from_array($result_imgs,'codfotocadastro',$i),800,store_encoded())}}" width="100%" />
								@endfor
								</p>

							</div>
							<!-- /.panel-body -->
						</div>
						<h4>
							<strong>Valor para transferência: {{get_currency_prefix()}} {{get_currency_format($v_total)}}</strong>
						</h4>
						<p>
						{!! nl2br(get_from_array($result_pix,'texto')) !!}
						</p>
					</div>
					<div class="modal-footer">
						<a href="{{get_from_array($result,'redirect')}}" class="btn btn-default" >
							Ok, já transferi!
						</a>
					</div>
				</div>
			</div>
		</div>
		@endif

		<div class="row">
			<hr />
			<div class="col-lg-12">
				<p>
					Evento promovido por <strong>{{get_from_array($result_lojas,'razao')}}</strong>
				</p>
				<p>
					{{get_from_array($result_lojas,'email')}}
					<br>
					{{get_from_array($result_lojas,'endereco')}}, {{get_from_array($result_lojas,'numero')}} - {{get_from_array($result_lojas,'bairro')}}
					<br>
					{{get_from_array($result_lojas,'cidade')}} -  {{get_from_array($result_lojas,'sigla')}}
					<br>
					{{get_from_array($result_lojas,'fone')}}  {{get_from_array($result_lojas,'celular')}}
				</p>
				<br />
				<br />
				<br />
			</div>

		</div>

		@endif

	</div>
</div>

<!-- /#page-wrapper -->

<!-- Funçoes do sistema -->
<script src="{{asset('js/resources-sw.js')}}{{query_string_version()}}"></script>

<script>
/*  START FOR EACH SCRIPT*/
function createComplete() {

$('input[name="{{get_from_array($result_campos,'nome')}}"]').focus();

}
</script>
@endsection
