@extends("main-admin")
@section("content")

<div id="page-wrapper">
	<div class="row">

		<div class="col-lg-12">

			<h1 class="page-header">
			<button type="button" class="btn btn-link" onclick='window.location.href = "{{url('admin/tabelasgenericas')}}" '>
				Tabels Genéricas /
			</button> {{get_from_array($result,'nome')}} </h1>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12">

			<p class="row-browser">
				<!--
				<button type="button" class="btn btn-success" onclick="submit_form('#data-form'); ">
				<span class="glyphicon glyphicon-cloud-upload"></span>
				Salvar
				</button>
				-->
				<button type="button" onclick='window.location.href = "{{url('admin/tabelasgenericas')}}" ' class="btn">
					Cancelar
				</button>
				<!--
				<button type="button" class="btn btn-danger" onclick="trasher('{{get_from_array($result,'codtabelagenerica')}}'); ">
				<span class="glyphicon glyphicon-trash"></span>
				Excluir
				</button>
				-->
			</p>
			<!--
			<ul class="nav navbar-top-links row-browser ">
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
			</ul>

			-->

			<ul class="nav navbar-top-links row-browser ">
				<li class="dropdown">
					<a class="dropdown-toggle " data-toggle="dropdown" href="#"> Outras Ações <i class="fa fa-caret-down"></i> </a>
					<ul class="dropdown-menu dropdown-user">
						<li>
							<a href="{{url('admin/tabelasgenericas-tabela/'.get_from_array($result,'codtabelagenerica'))}}" target="_blank"> <i class="fa fa-database" aria-hidden="true"></i> Gerenciar dados da tabela</a>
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

							<!-- <li>
								<a href="#files" data-toggle="tab">Campos</a>
							</li> -->

						</ul>
						<div class="tab-content panel-cad">
							<div class="tab-pane fade in active" id="principal">
								<div class="row">
									<div class="col-lg-6">

										<input name="codtabelagenerica" type="hidden" class="form-control" value="{{get_from_array($result,'codtabelagenerica')}}" >

										<div class="form-group">
											<label>Nome</label>
											<input name="nome" class="form-control" value="{{get_from_array($result,'nome')}}">
										</div>

										<div class="form-group">
											<label>Descriç&atilde;o</label>
											<input name="descricao" class="form-control" value="{{get_from_array($result,'descricao')}}">
										</div>

										<!-- <div class="form-group">
										<label>Finalidade</label>
										<select name="campochave" class="form-control">

										</select>
										</div>

										<table width="100%" class="table table-striped table-bordered table-hover table-browser" id="dataTables">

										</table> -->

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

	</div>
	<!-- /.col-lg-12 -->
</div>
</div>
<!-- /#page-wrapper -->

<!-- Funçoes do sistema -->
<script src="{{asset('js/resources-sw.js')}}{{query_string_version()}}"></script>

<script type="application/javascript">
	function trasher($id) {
		AjaxSender.request_remove("{{url('admin/tabelasgenericas-trash')}}", $id, function(data) {
			window.location.href = "{{url('admin/tabelasgenericas')}}";
		});
	}

	function createComplete() {

		// AjaxSender.request_data("{{url('admin/campostabelasgenericas-data')}}", 2, function(data) {
		// provider_select('select[name="campochave"]', data.result, "nome", "codcampotabelagenerica", "2");
		//
		// provider_table('#dataTables', data.result, [{
		// title : "Campo",
		// field : "nome"
		// }, {
		// title : "Codigo",
		// field : "codcampotabelagenerica"
		// }, {
		// title : "Editar",
		// field : "",
		// render : '<a href="#" onclick="alert([data.nome])">Editar</a>'
		// }]);
		//
		// $('#dataTables').DataTable({
		// responsive : true
		// });
		//
		// });

		$('input[name="descricao"]').focus();

		AjaxSender.submit("{{url('admin/tabelasgenericas-action')}}", "#data-form", function(data) {
			$('#data-form')[0].reset();
			window.location.href = "{{url('admin/tabelasgenericas')}}";
		});

	}

</script>

@endsection
