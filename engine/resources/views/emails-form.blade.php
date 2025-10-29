@extends("main-admin")
@section("content")

<div id="page-wrapper">
	<div class="row">

		<div class="col-lg-12">

			<h1 class="page-header">
			<button type="button" class="btn btn-link" onclick='window.location.href = "{{url('admin/emails')}}" '>
				E-mails /
			</button> {{$row -> get('email')}} </h1>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12">
			<p class="row-browser">
				<!-- <button type="button" class="btn btn-success" onclick="submit_form('#data-form'); ">
				<span class="glyphicon glyphicon-cloud-upload"></span>
				Salvar
				</button> -->
				<button type="button" onclick='window.location.href = "{{url('admin/emails')}}" ' class="btn">
					Cancelar
				</button>
				<!-- <button type="button" class="btn btn-danger" onclick="trasher('{{$row -> get('codemail')}}'); ">
				<span class="glyphicon glyphicon-trash"></span>
				Excluir
				</button> -->
			</p>
			<!-- <ul class="nav navbar-top-links row-browser ">
			<li class="dropdown">
			<a class="dropdown-toggle " data-toggle="dropdown" href="#"> Relatórios <i class="fa fa-caret-down"></i> </a>
			<ul class="dropdown-menu dropdown-user">

			<li>
			<a href="#">..</a>
			</li>
			<li class="divider"></li>
			<li>
			<a href="#">...</a>
			</li>
			</ul>
			</li>
			</ul> -->
			<ul class="nav navbar-top-links row-browser ">
				<li class="dropdown">
					<a class="dropdown-toggle " data-toggle="dropdown" href="#"> Outras Ações <i class="fa fa-caret-down"></i> </a>
					<ul class="dropdown-menu dropdown-user">
						<li>
							<a href="{{url('emails/unsubscribe/'.store_encoded().'/'.encoder($row -> get('email')))}}" target="_blank">&raquo; Descadastrar e-mail</a>
						</li>
						<li>
							<a href="{{url('emails/subscribe/'.store_encoded().'/'.encoder($row -> get('email')))}}" target="_blank">&raquo; Reativar e-mail</a>
						</li>

					</ul>
				</li>
			</ul>
		</div>
	</div>
	<div class="row">
		<!-- /alert -->
		<div id="alert_container"></div>
		<!-- /#alert -->
		<div class="col-lg-12">
			<div class="panel panel-default">
				<form id="data-form" method="post">
					{!! csrf_field() !!}
					<div class="panel-body">
						<ul class="nav nav-tabs">
							<li class="active">
								<a href="#principal" data-toggle="tab">Principal</a>
							</li>
							<li>
								<a href="#outros" data-toggle="tab">Outros</a>
							</li>

						</ul>
						<div class="tab-content panel-cad">
							<div class="tab-pane fade in active" id="principal">
								<div class="row">
									<div class="col-lg-6">

										<input name="codemail" type="hidden" class="form-control" value="{{$row -> get('codemail')}}" >

										<div class="form-group">
											<label>Nome / descrição</label>
											<input name="descricao" class="form-control" value="{{$row -> get('descricao')}}">
										</div>
										<div class="form-group">
											<label>E-mail</label>
											<input name="email" class="form-control" value="{{$row -> get('email')}}">
										</div>

										<div class="form-group">
											<div class="checkbox">
												<label>
													<input  name="inativar" type="checkbox" value="t" {{checkbox($row ->
													get('inativar'))}} >Inativar </label>
											</div>
										</div>

									</div>
									<div class="col-lg-6">

										<div class="form-group input-group">
											<label>Grupo de e-mail</label>
											<input name="codgrupoemail" type="hidden" class="form-control" value="{{$row -> get('codgrupoemail')}}">
											<input name="grupoemail" type="text" class="form-control" value="{{$row -> get('grupoemail')}}" disabled="disabled">
											<span class="input-group-btn">
												<button class="btn btn-default" type="button" data-toggle="modal" data-target="#myModalGrupoEmails">
													<i class="fa fa-search"></i>
												</button> </span>
										</div>

									</div>

								</div>
							</div>

							<div class="tab-pane fade" id="outros">
								<div class="col-lg-6">

									<div class="form-group">
										<div class="checkbox">
											<label>
												<input  type="checkbox" {{checkbox($row ->
												get('descadastro'))}} >
												Descadastrado (somente destinatário tem opçao de descadastrar) </label>
										</div>
									</div>

									<div class="form-group">
										<label>Código do bounce</label>
										<input  class="form-control" value="{{$row -> get('bouncecode')}}">
									</div>

									<div class="form-group">
										<label>Data do bounce</label>
										<input  class="form-control" value="{{$row -> get('bouncedate')}}">
									</div>

									<div class="form-group">
										<label>Bounce from</label>
										<input  class="form-control" value="{{$row -> get('bouncefrom')}}">
									</div>

								</div>

								<div class="col-lg-6">
									<div class="form-group">
										<label>Bounce subject</label>
										<input  class="form-control" value="{{$row -> get('bouncesubject')}}">
									</div>

									<div class="form-group">
										<label>Bounce header</label>
										<textarea  class="form-control" rows="3">{{$row -> get('bounceheader')}}</textarea>
									</div>

									<div class="form-group">
										<label>Prazo suspensao</label>
										<input name="prazosuspensao" class="form-control" value="{{$row -> get('prazosuspensao')}}">
									</div>

								</div>

							</div>

						</div>
					</div>
					<!-- /.panel-body -->
			</div>
			</form>

			<!-- Modal grupo e-mails -->
			<div class="modal fade" id="myModalGrupoEmails" tabindex="-1" role="dialog" aria-labelledby="myModalGrupoEmailsLabel" aria-hidden="true">
				<div class="modal-dialog">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">
								&times;
							</button>
							<h4 class="modal-title" id="myModalGrupoEmailsLabel">Grupo de e-mails</h4>
						</div>
						<div class="modal-body">
							<div class="panel panel-default">
								<div class="panel-body">
									<div class="table-responsive">
										<table width="100%" class="table table-striped table-bordered table-hover table-browser" id="dataTables-example">
											<thead>
												<tr>

													<th>Descriç&atilde;o</th>
													<th>Inativar</th>

												</tr>
											</thead>
											<tbody>

												@for($i = 0 ; $i < getCounter($row_grupomail) ; $i++ )
												<tr data-dismiss="modal" onclick="throwFromModalList('grupoemail','{{$row_grupomail[$i]->descricao}}');throwFromModalList('codgrupoemail','{{$row_grupomail[$i]->codgrupoemail}}');" >
													<td>{{$row_grupomail[$i]->descricao}}</td>
													<td>{{$row_grupomail[$i]->inativar}}</td>
												</tr>
												@endfor
											</tbody>
										</table>
									</div>
									<!-- /.table-responsive -->

								</div>
								<!-- /.panel-body -->
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-toggle="modal" data-target="#myModal2">
								Incluir
							</button>
							<a href="cadastro.php" target="_blank">
							<button type="button" class="btn btn-default" >
								Incluir2
							</button></a>
							<button type="button" class="btn btn-default" data-dismiss="#myModal">
								Atualizar
							</button>
							<button type="button" class="btn btn-default" data-dismiss="modal">
								Cancelar
							</button>
							<button type="button" class="btn btn-success">
								Confirmar
							</button>
						</div>
					</div>
				</div>
			</div>
			<!-- / .Modal grupo e-mails -->

		</div>
		<!-- /.col-lg-12 -->
	</div>
</div>
<!-- /#page-wrapper -->

<!-- Funçoes do sistema -->
<script src="{{asset('js/resources-sw.js')}}{{query_string_version()}}"></script>

<script type="application/javascript">
	function trasher($id) {
		AjaxSender.request_remove("{{url('admin/emails-trash')}}", $id, function(data) {

			window.location.href = "{{url('admin/emails')}}";
		});
	}

	/*  START FOR EACH SCRIPT*/
	function createComplete() {

		$('input[name="descricao"]').focus();

		AjaxSender.submit("{{url('admin/emails-action')}}", "#data-form", function(data) {
			$('#data-form')[0].reset();
			window.location.href = "{{url('admin/emails-form/'.$row -> get('codemail'))}}";
		});

	}

</script>

@endsection
