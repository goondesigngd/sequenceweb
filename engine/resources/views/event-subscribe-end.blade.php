@extends("main")
@section("content")
<div class="external">
	<div id="page-wrapper">
		<div class="row">
			<div class="col-lg-12">

				<!-- /alert -->
				<div id="alert_container"></div>

				<!-- /#alert -->
				<h1 class="page-header">Cadastro Concluído 😃</h1>

			</div>
		</div>

		<div class="row">

			<div class="col-lg-12">

				<p>
					Prezado inscrito, é com imensa alegria que confirmamos o recebimento do seu cadastro para participar do evento <br>
					<strong>{{get_from_array($result,'titulo')}}</strong>
				</p>

				<h2>
					Número de Inscrição:<br>
					{{$arr_values['autotoken']}}
				</h2>
				<br>
				<br>
				<p>
					Agora resta aguardar nossa equipe fazer contatato com você através do e-mail {{$arr_values['emailsnotificacoes']}}
				</p>
				<br>


			</div>
		</div>

		<div class="row">
			<div class="col-lg-12">
				<p class="row-browser">
					<div class="tooltip-demo">

					<button type="button" class="btn btn-warn block-on-progresses col-lg-3"  data-toggle="tooltip"  title="Retorne ao início" onclick="goToBegin();" >
					<span class="glyphicon glyphicon-chevron-left"></span>
							NOVO CADASTRO
						</button>
						<button type="button" class="btn btn-success block-on-progresses col-lg-3"  data-toggle="tooltip"  title="Avance para a próxima etapa" onclick="goToNext();" >
							VÁ PARA O SITE
							<span class="glyphicon glyphicon-chevron-right"></span>
						</button>

					</div>
				</p>
			</div>

		</div>



		<!-- /.col-lg-12 -->
	</div>
</div>

<!-- /#page-wrapper -->

<!-- Funçoes do sistema -->
<script src="{{asset('js/resources-sw.js')}}{{query_string_version()}}"></script>

<script src='https://www.google.com/recaptcha/api.js'></script>

<script>
		/*  START FOR EACH SCRIPT*/
	function createComplete() {

		$('input[name="{{get_from_array($result_campos,'nome',0)}}"]').focus();

		AjaxSender.submit("{{url('forms/send-subscribe-flow')}}", "#data-form", function(data) {

			$('#data-form')[0].reset();

			window.location.reload();

		},1000,null,null,function(){
			$("html, body").animate({ scrollTop: 0 }, "slow");
		});

	}

	function goToNext(){
		window.location.href = queryStringConvert("{{build_url(get_from_array($result,'redirect'))}}");
	}

	function goToBegin(){
		window.location.href = queryStringConvert("{{build_url(get_from_array($result,'redirect_begin'))}}");
	}

	</script>
@endsection
