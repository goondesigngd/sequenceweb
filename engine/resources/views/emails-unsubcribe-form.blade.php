@extends("main")
@section("content")

<div id="page-wrapper">
	<div class="row">
		<div class="col-lg-12">
			<h1 class="page-header"> Descadastramento de e-mail </h1>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12">
			<p>
				Ao se descadastrar você será removido deste banco de e-mails.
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
											<label>Nome</label>
											<input name="codemail" type="hidden" class="form-control" value="{{$row -> get('codemail')}}">
											<input name="descricao" class="form-control" disabled value="{{$row -> get('descricao')}}">
										</div>
										<div class="form-group">
											<label>E-mail</label>
											<input name="email"  type="hidden"  class="form-control" value="{{$row -> get('email')}}">
											<input  disabled class="form-control" value="{{$row -> get('email')}}">
										</div>
										<div class="form-group">
											<label>Informe-nos o motivo (opcional)</label>
											<select name="codmotivounsubscribemail" class="form-control">
												<option value="">Selecione o motivo</option>
												@for($i = 0 ; $i < getCounter($row_motivos->result) ; $i++ )
												<option value="{{get_from_array($row_motivos->result,'codmotivounsubscribemail',$i)}}">{{get_from_array($row_motivos->result,'descricao',$i)}}</option>
												@endfor

											</select>
										</div>
										<div class="form-group">
											<label>Descreva o motivo aqui para nós (Opcional)</label>
											<textarea name="desc_motivo" class="form-control"></textarea>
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
							<button type="button" class="btn btn-success" data-toggle="tooltip" title="Confirme o descadastramento do e-mail"  onclick="submit_form('#data-form');" >
								<span class="glyphicon glyphicon-trash"></span>
								Confirmar
							</button>
							<a type="button" class="btn btn-default" href="{{url('endline')}}"> Cancelar </a>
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

<script>
	/*  START FOR EACH SCRIPT*/
	function createComplete() {

		$('input[name="descricao"]').focus();

		AjaxSender.submit("{{get_route('post-mail-unsubcribe')}}", "#data-form", function(data) {
			$('#data-form')[0].reset();
			window.location.href = "{{get_route('endline')}}";
		});

	}
</script>
@endsection
