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

				<h1 class="page-header"> {{get_from_array($result,'titulo')}} </h1>

				@if(!get_message_slim($flash,'warning'))
				<p>
					{!! get_from_array($result,'youtube') !!}
				</p>
				@endif

				@for($i = 0 ; $i < getCounter($result_imgs) ; $i++ )

				<img class="img-checkin" src="{{get_img(get_from_array($result_imgs,'codfotocadastro',$i),800,store_encoded())}}" />

				@endfor

			</div>
		</div>
		<div class="row">
			<div class="col-lg-12">

				<p>
					{!! get_from_array($result,'texto') !!}
				</p>

				<!-- /alert -->
				@if(get_message_slim($flash,'warning'))
				<div id="alert_container">
					<div class="alert alert-warning alert-dismissable">
						<button type="button" class="close" data-dismiss="alert" aria-hidden="true">
							&times;
						</button>
						<strong>Atenção</strong>
						<br />
						<span>{{get_message_slim($flash,'warning')}}.</span>
					</div>

				</div>
				<!-- /#alert -->
				@endif

			</div>

		</div>
		<div class="row">

			<form  method="post" action="{{url('forms/subscribe')}}">
				{!! csrf_field() !!}
				<div class="col-lg-12">

					<div class="panel panel-default">
						<div class="panel-body">
							<ul class="nav nav-tabs">
								<li class="active ">
									<a href="#principal" data-toggle="tab"><strong>Formulário de Check-in</strong></a>
								</li>

							</ul>
							<div class="tab-content panel-cad">
								<div class="tab-pane fade in active" id="principal">

									<input name="lg" type="hidden"  value="{{$lg}}" >
									<input name="event" type="hidden" value="{{get_from_array($result,'hash')}}" >

									@include("partials.credential-fields")

								</div>

							</div>

						</div>
						<!-- /.panel-body -->
					</div>
				</div>

				<div class="col-lg-12">
					<p class="row-browser">
						<div class="tooltip-demo">
							<button type="submit" class="btn btn-success col-lg-3" data-toggle="tooltip"  title="Acessar o cadastro" >
								CONTINUAR
								<span class="glyphicon glyphicon-chevron-right"></span>
							</button>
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

			</form>
		</div>

		<div class="row">
			<hr />
			<div class="col-lg-12">
				<p>
					Organização
				</p>
				<p>
					<strong>{{get_from_array($result_lojas,'razao')}}</strong>
				</p>
				<p>
					{{get_from_array($result_lojas,'email')}}
				</p>
				<p>
					{{get_from_array($result_lojas,'endereco')}}, {{get_from_array($result_lojas,'numero')}} - {{get_from_array($result_lojas,'bairro')}}
				</p>
				<p>
					{{get_from_array($result_lojas,'cidade')}} -  {{get_from_array($result_lojas,'sigla')}}
				</p>
				<p>
					{{get_from_array($result_lojas,'fone')}}  {{get_from_array($result_lojas,'celular')}}
				</p>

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

	$('input[name="{{get_from_array($result_campos,'nome',0)}}"]').focus();

	@if(get_from_array($result,'dataterminocredenciamento')!="")

	counter();

	@endif

	}

	function counter() {

	/*
	Countdown initializer
	*/
	var now = new Date();

	@php($data_entrega = get_from_array($result,'dataterminocredenciamento'));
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
	window.location.href = "{{get_from_array($result,'redirect')}}";

	break;
	}
	});

	}</script>

@endsection
