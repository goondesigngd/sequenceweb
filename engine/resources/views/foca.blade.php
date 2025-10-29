@extends("main")
@section("content")

<div id="page-wrapper">
	<div class="row">
		<div class="col-lg-12">
			<h1 class="page-header"> Foca </h1>
		</div>
	</div>
	<div class="row">
		<!-- /alert -->
		<div id="alert_container"></div>
		<!-- /#alert -->

		<div class="col-lg-12">
			 <p class="row-browser">
			<button type="button" class="btn btn-success" onclick='window.location.href = "{{url('foca/form')}}"' >
			<span class="glyphicon glyphicon-plus"></span>
			Incluir
			</button>
			</p> 
			<!-- <ul class="nav navbar-top-links row-browser ">
			<li class="dropdown">
			<a class="dropdown-toggle " data-toggle="dropdown" href="#"> Relatórios <i class="fa fa-caret-down"></i> </a>
			<ul class="dropdown-menu dropdown-user">

			<li>
			<a href="#">Sem</a>
			</li>
			<li class="divider"></li>
			<li>
			<a href=""></a>
			</li>
			</ul>
			</li>
			</ul> -->
			<!-- <ul class="nav navbar-top-links row-browser ">
			<li class="dropdown">
			<a class="dropdown-toggle " data-toggle="dropdown" href="#"> Outras Ações <i class="fa fa-caret-down"></i> </a>
			<ul class="dropdown-menu dropdown-user">

			<li>
			<a href="#"></a>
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
								<th>Código</th>
								<th>Empresa</th>
								<th>Endereço</th>
								<th>Banco</th>
								<th>Schema</th>
								<th>Editar</th>
								<th>Excluir</th>

							</tr>
						</thead>
						<tbody>

							@for($i=0 ; $i < getCounter($result) ; $i++)
							<tr class="">
								<td>{{get_from_array($result,'clientes_id',$i)}}</td>
								<td>{{get_from_array($result,'razao_social',$i)}}</td>
								<td>{{get_from_array($result,'endereco',$i)}}</td>
								<td>{{get_from_array($result,'nomebancodados',$i)}}</td>
								<td>{{get_from_array($result,'schema',$i)}}</td>
								<td><a href="{{url('foca/form/'.get_from_array($result,'clientes_id',$i))}}"   class="btn-success btn-tab">Editar</a></td>
								<td><a href="{{url('foca/form/'.get_from_array($result,'clientes_id',$i))}}"   class="btn-danger btn-tab">Excluir</a></td>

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
		AjaxSender.request_remove("{{url('foca/trash-every')}}", $id, function(data) {
			window.location.href = "{{url('foca')}}";
		});
	}

	function createComplete() {

	}

</script>

@endsection
