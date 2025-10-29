@extends("main")
@section("content")
<div class="external">
	<div id="page-wrapper">
		<div class="row">
			<div class="col-lg-12">

				<!-- /alert -->
				<div id="alert_container"></div>
				<!-- /#alert -->


				<h1 class="page-header"> {{get_from_array($result,'titulo')}} </h1>

				<h2>
					{{get_from_array($arr_tabela,'descricao')}}
				</h2>


			</div>
		</div>
		<div class="row">

			<div class="col-lg-12">

				<form id="data-form" method="post" enctype="multipart/form-data">
					{!! csrf_field() !!}

					<div class="panel panel-default">

					<div class="row">
							<div class="col-lg-12">
								<p>
									<ul class="list-group">
										<li class="list-group-item list-group-item-info">
											<strong>Os campos com * devem ser preenchidos</strong>
										</li>
									</ul>
								</p>
							</div>
						</div>

						<div class="panel-body">
							<ul class="nav nav-tabs">
								<li class="active ">
									<a href="#principal" data-toggle="tab"><strong>Formulário de {{get_from_array($arr_tabela,'descricao')}}</strong></a>
								</li>

							</ul>
							<div class="tab-content panel-cad">
								<div class="tab-pane fade in active" id="principal">
									<input name="lg" type="hidden" class="form-control" value="{{store_encoded()}}" >
									<input name="codevento" type="hidden" class="form-control" value="{{$arr_values['codevento']}}">
									<input name="codfluxoevento" type="hidden" class="form-control" value="{{$arr_values['codfluxoevento']}}" >
									<input name="descevento" type="hidden" class="form-control" value="{{$arr_values['descevento']}}" >
									<input name="datacadast" type="hidden" class="form-control" value="{{$arr_values['datacadast']}}" >
									<input name="horacadast" type="hidden" class="form-control" value="{{$arr_values['horacadast']}}" >

									@include("partials.credential-fields")

								</div>
							</div>

						</div>


						<div class="row">
							<div class="col-lg-8">
								<p class="row-browser">
									<div class="tooltip-demo">
										<button type="button" class="btn btn-info block-on-progresses"  data-toggle="tooltip"  title="Adicionar Novo {{get_from_array($arr_tabela,'descricao')}}" onclick="submit_form('#data-form');" >
											Adicionar {{get_from_array($arr_tabela,'titulo')}}
											<span class="glyphicon glyphicon-plus"></span>
										</button>

									</div>
								</p>
							</div>
						</div>

					</div>


					<div class="panel panel-default">
						<div class="panel-body">
							<ul class="nav nav-tabs">
								<li class="active ">
									<a href="#principal" data-toggle="tab"><strong>Lista de {{get_from_array($arr_tabela,'descricao')}}</strong></a>
								</li>

							</ul>
							<div class="tab-content panel-cad">
								<div class="tab-pane fade in active" id="principal">
									<div class="tab-content panel-cad">
										<div class="tab-pane fade in active" id="principal">
											<table width="100%" class="table table-striped table-bordered table-hover table-browser" id="dataTables-main">
												<thead>
													<tr>

														@for($i=0 ; $i < getCounter($result_campos) ; $i++)

															@if(get_boolean(get_from_array($result_campos,'ocultar',$i)))
																@continue;
															@endif


															<th>{{get_from_array($result_campos,'titulo',$i)}}</th>
														@endfor

														<th></th>
													</tr>
												</thead>
												<tbody>

													@for($i=0 ; $i < getCounter($arr_relations) ; $i++)

														<tr>
															@for($in=0 ; $in < getCounter($result_campos) ; $in++)

															@if(get_boolean(get_from_array($result_campos,'ocultar',$in)))
																@continue;
															@endif


															<!-- Data -->
															@if(get_from_array($result_campos,'formatacao',$in)==5)
															<td>{{get_data_format(get_from_array($arr_relations,get_from_array($result_campos,'nome',$in),$i))}}</td>

															<!-- Money -->
															@elseif(get_from_array($result_campos,'formatacao',$in)==9)
															<td>{{get_currency_format(get_from_array($arr_relations,get_from_array($result_campos,'nome',$in),$i))}}</td>

															<!-- Img -->
															@elseif(get_from_array($result_campos,'formatacao',$in)==7)
															<td>
																@if(!empty(get_from_array($arr_relations,get_from_array($result_campos,'nome',$in),$i)))
																	<span class="glyphicon glyphicon-picture"></span>
																@endif
															</td>

															@else

															<td>{{get_from_array($arr_relations,get_from_array($result_campos,'nome',$in),$i)}}</td>

															@endif

															@endfor


															<td><a onclick="trasher({{get_from_array($arr_relations,'tbg_id',$i)}})"class="btn-danger btn-tab"><span class="glyphicon glyphicon-remove-circle"></span></a></td>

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

					<!-- /.panel-body -->
				</form>
			</div>

		</div>


		@if(getCounter($arr_relations) >= $fluxo_corrente->registrominimo)

		<div class="row">
			<div class="col-lg-12">
			<p class="text-center">
				** Clique em finalizar somente depois de adicionar todos os {{get_from_array($arr_tabela,'titulo')}}(s).**
			</p>
			</div>
		</div>

		<div class="row">
			<div class="col-lg-12">
				<p class="row-browser">
					<div class="tooltip-demo">


						<button type="button" class="btn btn-success block-on-progresses col-lg-3"  data-toggle="tooltip"  title="Avance para a próxima etapa" onclick="goToNext();" >
							@if($arr_fluxos[getCounter($arr_fluxos)-1]->codfluxoevento == $fluxo_corrente->codfluxoevento )
								FINALIZAR
								@else
								CONTINUAR
							@endif
							<span class="glyphicon glyphicon-chevron-right"></span>
						</button>


					</div>
				</p>
			</div>
		</div>
		@endif

		<div class="row">
			<div class="col-lg-12">
				<div class="timer">
					<div class="timer-value days-wrapper">
						<span class="days"></span>

						Dias
					</div>
					<div class="timer-2p">
						:
					</div>
					<div class="timer-value hours-wrapper">
						<span class="hours"></span>

						Horas
					</div>
					<div class="timer-2p">
						:
					</div>
					<div class="timer-value minutes-wrapper">
						<span class="minutes"></span>

						Minutos
					</div>
					<div class="timer-2p">
						:
					</div>
					<div class="timer-value seconds-wrapper">
						<span class="seconds"></span>

						Segundos
					</div>
				</div>
			</div>
		</div>




		<!-- Modal 2 -->
		<div class="modal fade" id="myModalTermos" tabindex="-1" role="dialog" aria-labelledby="myModalTermos" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">
							&times;
						</button>
						<h4 class="modal-title" id="myModalTermosLabel">Termos do evento</h4>
					</div>
					<div class="modal-body">
						<div class="panel panel-default">
							<div class="panel-body">

								<p>
									{!! nl2br(get_from_array($result,'textotermo')) !!}
								</p>

							</div>
							<!-- /.panel-body -->
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">
							OK
						</button>

					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<br />
			<br />
			<br />
			<br />
		</div>

		<!-- /.col-lg-12 -->
	</div>
</div>

<!-- /#page-wrapper -->

<!-- Funçoes do sistema -->
<script src="{{asset('js/resources-sw.js')}}{{query_string_version()}}"></script>

<script src='https://www.google.com/recaptcha/api.js'></script>

<script>

	function trasher($id) {

		AjaxSender.request_remove("{{url('forms/subscribe/flow/delete/'.get_from_array($arr_tabela,'codtabelagenerica'))}}", $id, function(data) {
			window.location.reload();
		}, 10);
	}

		/*  START FOR EACH SCRIPT*/
	function createComplete() {


	$('input[name="{{get_from_array($result_campos,'nome',0)}}"]').focus();

	AjaxSender.submit("{{url('forms/send-subscribe-flow')}}", "#data-form", function(data) {

		$('#data-form')[0].reset();

		window.location.reload();

	},1000,null,null,function(){
		$("html, body").animate({ scrollTop: 0 }, "slow");
	});




	/*
	Countdown initializer
	*/
	var now = new Date();

	@php($data_entrega = get_from_array($result,'dataterminocredenciamento'))
	@php($dt = explode('-', $data_entrega))

	var countTo = 24 * 1 * 60 * 60 * 1000 + {{str_pad(mktime(0, 0, 0, $dt[1], $dt[2], $dt[0]), 13, 0)}};

	$('.timer').countdown(countTo, function(event) {
	var $this = $(this);
	switch(event.type) {
	case "seconds":
	case "minutes":
	case "hours":
	case "days":
	case "weeks":
	case "daysLeft":
	$this.find('span.' + event.type).html(event.value);
	break;
	case "finished":
	$this.hide();
	window.location.href = queryStringConvert("{{build_url(get_from_array($result,'redirect'))}}");

	break;
	}
	});

	}



	function goToNext(){
		window.location.href = queryStringConvert("{{build_url(get_from_array($result,'redirect'))}}");
	}

	</script>

@endsection
