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

				<!-- <p>
					{!! get_from_array($result,'texto') !!}
				</p> -->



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
									<a href="#principal" data-toggle="tab"><strong>Formulário de Inscriç&atilde;o</strong></a>
								</li>

							</ul>
							<div class="tab-content panel-cad">
								<div class="tab-pane fade in active" id="principal">
									<input name="lg" type="hidden" class="form-control" value="{{store_encoded()}}" >

									<input name="{{get_tbg_index_name()}}" type="hidden" class="form-control" value="{{$arr_values[get_tbg_index_name()]}}" >
									<input name="codevento" type="hidden" class="form-control" value="{{$arr_values['codevento']}}" >
									<input name="descevento" type="hidden" class="form-control" value="{{$arr_values['descevento']}}" >
									<input name="datacadast" type="hidden" class="form-control" value="{{$arr_values['datacadast']}}" >
									<input name="horacadast" type="hidden" class="form-control" value="{{$arr_values['horacadast']}}" >

									@include("partials.credential-fields")

									<div class="row">
										<div class="col-lg-6">

											@if(get_boolean(get_from_array($result,'aceitartermo')))
											<div class="form-group col-sm-12">
												<label>
													<input name="aceitartermo" type="checkbox"  value="t" {{ !empty($arr_values[get_tbg_index_name()]) ? 'checked' : '' }} >
													Aceito os termos </label>
											</div>
											<div class="form-group col-sm-6">
												<span class="btn-default"> <a class="btn btn-default" data-toggle="modal" data-target="#myModalTermos"> Termos e regulamentos </a> </span>
											</div>
											@endif

											@if(get_boolean(get_from_array($result,'marcarecaptcha')))
											<div class="form-group col-sm-12">
												{!! get_from_array($result,'coderecaptcha') !!}
											</div>
											@endif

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
		<div class="row">
			<div class="col-lg-12">
				<p class="row-browser">
					<div class="tooltip-demo">

					@if(getCounter($arr_fluxo) > 0)

						<button type="button" class="btn btn-success my-block-on-progresses col-lg-3"  data-toggle="tooltip"  title="Continuar para a próxima etapa" onclick="submit_form('#data-form');" >
							CONTINUAR
							<span class="glyphicon glyphicon-chevron-right"></span>
						</button>

					@else

						<button type="button" class="btn btn-success my-block-on-progresses col-lg-3"  data-toggle="tooltip"  title="Confirmar os dados do e-mail" onclick="submit_form('#data-form');" >
							<span class="glyphicon glyphicon-cloud-upload"></span>
							Enviar
						</button>

					@endif


					</div>
				</p>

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

	function createComplete() {

	$('input[name="{{get_from_array($result_campos,'nome',0)}}"]').focus();

	AjaxSender.submit("{{url('forms/send-subscribe')}}", "#data-form", function(msg, data) {

		//$('#data-form')[0].reset();
		window.location.href = queryStringConvert(data.data.redirect);

	},1000,function(){
		$('.my-block-on-progresses').prop("disabled", false);
	},null,function(){
		$('.my-block-on-progresses').prop("disabled", true);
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
	window.location.href = queryStringConvert("{{build_url(url('forms'))}}");

	break;
	}
	});

	}</script>
@endsection
