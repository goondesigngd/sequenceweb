@extends("main")
@section("content")
<div id="page-wrapper">
	<div class="row">
		<div class="col-lg-12">

			@if(get_from_array($row,'codemail',0) > 0)
			<h1 class="page-header"> Inscriç&atilde;o de e-mail </h1>
			@else
			<h1 class="page-header"> Assine nossas newsletters</h1>
			@endif
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12">
			<p>
				Ao informar seu e-mail você estará receberendo nossas novidades, assim estará sempre atualizado.
				<br>
				Prometemos não utilizar suas informações de contato para enviar qualquer tipo de SPAM.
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
								<a href="#principal" data-toggle="tab">Dados do e-mail</a>
							</li>

						</ul>
						<div class="tab-content panel-cad">
							<div class="tab-pane fade in active" id="principal">
								<div class="row">
									<div class="col-lg-6">

										<input name="lg" type="hidden" class="form-control" value="{{store_encoded()}}" >
										<div class="form-group">
											<label>Qual seu nome?</label>
											<input name="codemail" type="hidden" class="form-control" value="{{get_from_array($row,'codemail',0)}}" >
											<input name="descricao" class="form-control" value="{{get_from_array($row,'descricao',0)}}" >
										</div>
										<div class="form-group">
											<label>Informe aqui seu e-mail</label>
											@if(get_from_array($row,'codemail',0) > 0)
											<input name="email" type="hidden" class="form-control" value="{{get_from_array($row,'email',0)}}" >
											<input  class="form-control" disabled="disabled" value="{{get_from_array($row,'email',0)}}" >
											@else
											<input name="email" type="text" class="form-control" value="{{get_from_array($row,'email',0)}}" >
											@endif
										</div>

										<div class="form-group">
											<label>Por favor, marque a caixa abaixo</label>

											{!! get_from_array($result_loja,'coderecaptcha') !!}

										</div>

									</div>

								</div>
							</div>

						</div>

					</div>
					<!-- /.panel-body -->
				</div>
			</form>
			<div class="row">
				<div class="col-lg-12">
					<p class="row-browser">
						<div class="tooltip-demo">
							<button type="button" class="btn btn-success" data-toggle="tooltip"  title="Confirmar os dados do e-mail" onclick="submit_form('#data-form');" >
								<span class="glyphicon glyphicon-cloud-upload"></span>
								Confirmar
							</button>
						</div>
					</p>

				</div>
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

		$('input[name="descricao"]').focus();

		AjaxSender.submit("{{get_route('post-mail-subcribe')}}", "#data-form", function(data) {
			$('#data-form')[0].reset();
			window.location.href = "{{get_route('endline')}}";
		});

	}
</script>
@endsection
