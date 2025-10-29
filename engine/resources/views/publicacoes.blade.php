@extends("main-admin")
@section("content")

<div id="page-wrapper">
	<div class="row">
		<div class="col-lg-12">
			<h1 class="page-header"> Publicaçoes </h1>
		</div>
	</div>
	<div class="row">
		<!-- /alert -->
		<div id="alert_container"></div>
		<!-- /#alert -->

		<div class="col-lg-12">
			<!-- <p class="row-browser">
			<button type="button" class="btn btn-success" onclick='window.location.href = "{{url('admin/publicacoes-form')}}"' >
			<span class="glyphicon glyphicon-plus"></span>
			Incluir
			</button>
			</p> -->
			<!-- <ul class="nav navbar-top-links row-browser ">
			<li class="dropdown">
			<a class="dropdown-toggle " data-toggle="dropdown" href="#"> Relatorios <i class="fa fa-caret-down"></i> </a>
			<ul class="dropdown-menu dropdown-user">

			<li>
			<a href="#">E-mail descadastrados</a>
			</li>
			<li class="divider"></li>
			<li>
			<a href="login.html">Todos</a>
			</li>
			</ul>
			</li>
			</ul> -->
			<!-- <ul class="nav navbar-top-links row-browser ">
			<li class="dropdown">
			<a class="dropdown-toggle " data-toggle="dropdown" href="#"> Outras Ações <i class="fa fa-caret-down"></i> </a>
			<ul class="dropdown-menu dropdown-user">

			<li>
			<a href="#">Reciclar emails</a>
			</li>
			</ul>
			</li>
			</ul> -->
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12">
			<div class="panel panel-default">
				<div class="panel-body">
					<table width="100%" class="table table-striped table-bordered table-hover table-browser" id="dataTables-main">
						<thead>
							<tr>
								<th>Titulo</th>
								<th>Página</th>
								<th>Img</th>
								<th>Files</th>
								<th>Links</th>
								<th>Publicado</th>
								<th>Retirar</th>
								<th>Editar</th>
								<th>Excluir</th>

							</tr>
						</thead>
						<tbody>

							@for($i=0 ; $i < getCounter($result) ; $i++)
							<tr class="{{inative_row($result,$i)}}">
								<td>{{get_from_array($result,'titulo',$i)}}</td>
								<td>{{get_from_array($result,'descricao',$i)}}</td>
								<td>{{get_from_array($result,'qtdfoto',$i)}}</td>
								<td>{{get_from_array($result,'qtdfile',$i)}}</td>
								<td>{{(get_from_array($result,'link',$i)=="" ? "nao" : "sim")}}</td>
								<td>{{get_data_format(get_from_array($result,'datapublicacao',$i))}}</td>
								<td>{{get_data_format(get_from_array($result,'dataretirada',$i))}}</td>
								<td><a href="{{url('admin/publicacoes-form/'.get_from_array($result,'codpublicacao',$i))}}"  class="btn-success btn-tab">Editar</a></td>
								<td><a href="{{url('admin/publicacoes-form/'.get_from_array($result,'codpublicacao',$i))}}"  class="btn-danger btn-tab">Excluir</a></td>

							</tr>
							@endfor
						</tbody>

					</table>
				</div>
				<!-- /.panel-body -->
			</div>
			<!-- /.panel -->
		</div>
		<!-- /.col-lg-12 -->
	</div>
</div>
<!-- /#page-wrapper -->

<!-- Funçoes do sistema -->
<script src="{{asset('js/resources-sw.js')}}{{query_string_version()}}"></script>

<!-- Page-Level Demo Scripts - Tables - Use for reference -->
<script>
	function trasher($id) {
		AjaxSender.request_remove("{{url('admin/publicacoes-trash-every')}}", $id, function(data) {
			window.location.href = "{{url('admin/publicacoes')}}";
		});
	}

	function createComplete() {

		// var dataTable = $('#dataTables-emails').DataTable({
		// "processing" : true,
		// "responsive" : true,
		// "serverSide" : true,
		// "ajax" : "{{url('admin/mail-json-list')}}"
		//
		// });

	}

</script>

@endsection
