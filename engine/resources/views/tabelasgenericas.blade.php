@extends("main-admin")
@section("content")

<div id="page-wrapper">
	<div class="row">
		<div class="col-lg-12">
			<h1 class="page-header"> Tabelas Genéricas </h1>
		</div>
	</div>
	<div class="row">
		<!-- /alert -->
		<div id="alert_container"></div>
		<!-- /#alert -->

		<div class="col-lg-12">
			<!--
			<p class="row-browser">
				<button type="button" class="btn btn-success" onclick='window.location.href = "{{url('admin/tabelasgenericas-form')}}"' >
					<span class="glyphicon glyphicon-plus"></span>
					Incluir
				</button>
			</p>
			<ul class="nav navbar-top-links row-browser ">
				<li class="dropdown">
					<a class="dropdown-toggle " data-toggle="dropdown" href="#"> Relatorios <i class="fa fa-caret-down"></i> </a>
					<ul class="dropdown-menu dropdown-user">

						<li>
							<a href="#"></a>
						</li>
						<li class="divider"></li>
						<li>
							<a href="">Todos</a>
						</li>
					</ul>
				</li>
			</ul>
			<ul class="nav navbar-top-links row-browser ">
				<li class="dropdown">
					<a class="dropdown-toggle " data-toggle="dropdown" href="#"> Outras Ações <i class="fa fa-caret-down"></i> </a>
					<ul class="dropdown-menu dropdown-user">

						<li>
							<a href="#"></a>
						</li>
					</ul>
				</li>
			</ul>
			-->
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12">
			<div class="panel panel-default">
				<div class="panel-body">
					<table width="100%" class="table table-striped table-bordered table-hover table-browser" id="dataTables-main">
						<thead>
							<tr>
								<th>Tabelas</th>
								<th>Descriç&atilde;o</th>
								<th>Criaç&atilde;o</th>
								<th>Alteraç&atilde;o</th>
								<th>Editar</th>
							</tr>
						</thead>
						<tbody>

							@for($i=0 ; $i < getCounter($result) ; $i++)
							<tr class="{{inative_row($result,$i)}}">
								
								<td>{{get_from_array($result,'nome',$i)}}</td>
								<td>{{get_from_array($result,'descricao',$i)}}</td>
								<td>{{get_data_format(get_from_array($result,'datacriacao',$i))}}</td>
								<td>{{get_data_format(get_from_array($result,'dataalteracao',$i))}}</td>
								<td><a href="{{url('admin/tabelasgenericas-form/'.get_from_array($result,'codtabelagenerica',$i))}}"  class="btn-success btn-tab">Editar</a></td>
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
		AjaxSender.request_remove("{{url('admin/tabelasgenericas-trash-every')}}", $id, function(data) {
			window.location.href = "{{url('admin/tabelasgenericas')}}";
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
