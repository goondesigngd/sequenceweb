@extends("main-admin")
@section("content")

<div id="page-wrapper">
	<div class="row">

		<div class="col-lg-12">

			<h1 class="page-header">
			<button type="button" class="btn btn-link" onclick='window.location.href = "{{url('admin/categoriaspublicacoes')}}" '>
				Categorias de publicaç&otilde;es /
			</button> {{get_from_array($result,'descricao')}} </h1>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12">
			<p class="row-browser">
				<!-- <button type="button" class="btn btn-success" onclick="submit_form('#data-form'); ">
				<span class="glyphicon glyphicon-cloud-upload"></span>
				Salvar
				</button> -->
				<button type="button" onclick='window.location.href = "{{url('admin/categoriaspublicacoes')}}" ' class="btn">
					Cancelar
				</button>
				<!-- <button type="button" class="btn btn-danger" onclick="trasher('{{get_from_array($result,'codcategoriapublicacao')}}'); ">
				<span class="glyphicon glyphicon-trash"></span>
				Excluir
				</button> -->
			</p>
			<!-- <ul class="nav navbar-top-links row-browser ">
			<li class="dropdown">
			<a class="dropdown-toggle " data-toggle="dropdown" href="#"> Relatórios <i class="fa fa-caret-down"></i> </a>
			<ul class="dropdown-menu dropdown-user">

			<li>
			<a href="#">Sem açao</a>
			</li>
			<li class="divider"></li>
			<li>
			<a href="#">Sem açao</a>
			</li>
			</ul>
			</li>
			</ul> -->
			<!-- <ul class="nav navbar-top-links row-browser ">
			<li class="dropdown">
			<a class="dropdown-toggle " data-toggle="dropdown" href="#"> Outras Ações <i class="fa fa-caret-down"></i> </a>
			<ul class="dropdown-menu dropdown-user">
			<li>
			<a href=""></a>
			</li>

			</ul>
			</li>
			</ul> -->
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

						</ul>
						<div class="tab-content panel-cad">
							<div class="tab-pane fade in active" id="principal">
								<div class="row">
									<div class="col-lg-6">

										<input name="codpagina" type="hidden" class="form-control" value="{{get_from_array($result_paginas,'codpagina')}}" >

										<div class="form-group input-group">
											<label>Páginas</label>
											<input name="codpagina" type="hidden" class="form-control" value="{{get_from_array($result_paginas,'codpagina')}}">
											<input name="pagina" type="text" class="form-control" value="{{get_from_array($result_paginas,'descricao')}}" disabled="disabled">
											<span class="input-group-btn">
												<button class="btn btn-default" type="button" data-toggle="modal" data-target="#myModalPaginas">
													<i class="fa fa-search"></i>
												</button> </span>
										</div>

										<div class="form-group">
											<label>Descriç&atilde;o</label>
											<input name="descricao" class="form-control" value="{{get_from_array($result,'descricao')}}">
										</div>

										<div class="form-group">
											<div class="checkbox">
												<label>
													<input name="inativar" type="checkbox"  value="t" {{checkbox(get_from_array($result,'inativar'))}}>
													Inativar </label>
											</div>
										</div>

									</div>

								</div>
							</div>

						</div>

					</div>
				</form>

			</div>
			<!-- /.panel-body -->

		</div>

		<!-- Modal 1 -->
		<div class="modal fade" id="myModalPaginas" tabindex="-1" role="dialog" aria-labelledby="myModalPaginasLabel" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">
							&times;
						</button>
						<h4 class="modal-title" id="myModalPaginasLabel">Páginas</h4>
					</div>
					<div class="modal-body">
						<div class="panel panel-default">
							<div class="panel-body">
								<div class="table-responsive">
									<table width="100%" class="table table-striped table-bordered table-hover table-browser" id="dataTables-paginas">
										<thead>
											<tr>
												<th>Descriç&atilde;o</th>
												<th>Inativar</th>
											</tr>
										</thead>
										<tbody>

											@for($i = 0 ; $i < getCounter($result_paginas) ; $i++ )
											<tr data-dismiss="modal" onclick="throwFromModalList('pagina','{{$result_paginas[$i]->descricao}}');throwFromModalList('codpagina','{{$result_paginas[$i]->codpagina}}');" >
												<td>{{get_from_array($result_paginas,'descricao',$i)}}</td>
												<td>{{get_from_array($result_paginas,'inativar',$i)}}</td>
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

	</div>
	<!-- /.col-lg-12 -->
</div>
</div>
<!-- /#page-wrapper -->

<!-- Funçoes do sistema -->
<script src="{{asset('js/resources-sw.js')}}{{query_string_version()}}"></script>

<script type="application/javascript">
	function trasher($id) {
		AjaxSender.request_remove("{{url('admin/categoriaspublicacoes-trash')}}", $id, function(data) {
			window.location.href = "{{url('admin/categoriaspublicacoes')}}";
		});
	}

	/*  START FOR EACH SCRIPT*/
	function createComplete() {

		$('#dataTables-paginas').DataTable({
			responsive : true
		});

		$('input[name="descricao"]').focus();

		AjaxSender.submit("{{url('admin/categoriaspublicacoes-action')}}", "#data-form", function(data) {
			$('#data-form')[0].reset();
			window.location.href = "{{url('admin/categoriaspublicacoes')}}";
		});

	}

</script>

@endsection
