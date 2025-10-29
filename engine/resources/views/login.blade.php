@extends("main")
@section("content")

<div class="container login">
	<div class="row">
		<div class="col-md-4 col-md-offset-4">
			<img src="{{asset('img/logo_g.png')}}"/>

			<div class="login-panel panel panel-default">
				<div class="panel-heading">
					<h3 class="panel-title">Informe os dados abaixo</h3>
				</div>
				<div class="panel-body">
					<!-- /#alert -->
					<form id="data-form" method="post">
						{!! csrf_field() !!}
						<fieldset>

							<div class="form-group">
								<input class="form-control" placeholder="Código" name="store" type="text" value="{{CODEMPRESA}}" autofocus>
							</div>

							<div class="form-group">
								<input class="form-control" placeholder="Usuário" name="user" type="text" >
							</div>
							<div class="form-group">
								<input class="form-control" placeholder="Senha" name="password" type="password" value="">
							</div>

							<!-- Change this to a button or input when using this as a form -->

							<button class="btn btn-lg btn-success btn-block" data-toggle="tooltip"  title="acesso" onclick="submit_form('#data-form');" >
								Acessar
							</button>

							<div class="checkbox">
								<label>
									<input name="remember" type="checkbox" >
									Manter Conectado </label>
							</div>
							<br />
							<!-- /alert -->
							<div id="alert_container"></div>

						</fieldset>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Funçoes do sistema -->
<script src="{{asset('js/resources-sw.js')}}{{query_string_version()}}"></script>

<script>
	/*  START FOR EACH SCRIPT*/
	function createComplete() {

		$('input[name="user"]').focus();

		AjaxSender.submit("{{url('authentication')}}", "#data-form", function(data) {
			
			@php($to_url = empty(Helpers::getSession("_keeplink")) ? url('admin/dashboard') : Helpers::getSession("_keeplink"))

			window.location.href = "{{$to_url}}";

		}, 2000, function() {
			$('input[name="user"]').focus();
		});

	}
</script>

@endsection
