@extends("main-admin")
@section("content")

<div id="page-wrapper">
	<div class="row">
		<div class="col-lg-12">
			<h1 class="page-header"> Dados da tabela '{{get_from_array($result_tabela,'descricao')}}' </h1>
		</div>
	</div>
	<div class="row">
		<!-- /alert -->
		<div id="alert_container"></div>
		<!-- /#alert -->

		<div class="col-lg-12">

			<p class="row-browser">

				<button type="button" onclick='window.location.href = "{{url('admin/tabelasgenericas-tabela-form/'.get_from_array($result_tabela,'codtabelagenerica'))}}" ' class="btn btn-success">
					Novo
				</button>

			</p>

			<ul class="nav navbar-top-links row-browser ">
				<li class="dropdown">
					<a class="dropdown-toggle " data-toggle="dropdown" href="#"> Outras Ações <i class="fa fa-caret-down"></i> </a>
					<ul class="dropdown-menu dropdown-user">

						<li>
							<a href="{{url('admin/tabelasgenericas-excel/'.get_from_array($result_tabela,'codtabelagenerica'))}}" > <i class="fa fa-file-excel-o" aria-hidden="true"></i> Gerar Excel de {{get_from_array($result_tabela,'nome')}}</a>
						</li>



						@for($i=0 ; $i < getCounter($result_acoes) ; $i++)
						<li>
							<a href="{{url('admin/tabelasgenericas-acoes/'.get_from_array($result_tabela,'codtabelagenerica').'/action/'.get_from_array($result_acoes,'codacaotabelagenerica', $i))}}" target="_blank"><i class="{{get_from_array($result_acoes,'funcaoacao', $i) == 1 ? 'fa fa-print' : 'fa fa-bolt'}} " aria-hidden="true"></i> {{get_from_array($result_acoes,'descricao', $i)}}</a>
						</li>
						@endfor

					</ul>
				</li>
			</ul>

		</div>
	</div>

	<div class="row">
		<div class="col-lg-12">
			<div class="panel panel-default">

				<div class="panel-body">

					<div class="row">

						<form method="get" action="{{url('admin/tabelasgenericas-tabela/'.get_from_array($result_tabela,'codtabelagenerica'))}}">

							<div class="col-lg-12">
								<label>Filtro de dados</label>
							</div>

							<div class="col-lg-2">
								<div class="form-group">
									<select name="field" class="form-control"  >
										<option value="*">todos</option>
										@for($i=0 ; $i < getCounter($result_campos) ; $i++)
											<option value="{{get_from_array($result_campos,'nome',$i)}}" {{ (get_from_array($result_campos,'nome',$i) == $filter->filter_field ? 'selected' : '')  }}>{{get_from_array($result_campos,'titulo',$i)}}</option>
										@endfor
									</select>
								</div>
							</div>

							<div class="col-lg-3">
								<div class="form-group">
									<input name="value" type="text"  class="form-control" value="{{$filter->filter_value}}"  />
								</div>
							</div>

							<div class="col-lg-2">
								<div class="form-group">
									<select name="field2" class="form-control"  >
										<option value="*">todos</option>
										@for($i=0 ; $i < getCounter($result_campos) ; $i++)
											<option value="{{get_from_array($result_campos,'nome',$i)}}"  {{ (get_from_array($result_campos,'nome',$i) == $filter->filter_field2 ? 'selected' : '')  }} >{{get_from_array($result_campos,'titulo',$i)}}</option>
										@endfor
									</select>
								</div>
							</div>

							<div class="col-lg-3">
								<div class="form-group">
									<input name="value2" type="text"  class="form-control" value="{{$filter->filter_value2}}"/>
								</div>
							</div>

							<div class="col-lg-2">
								<div class="form-group">
									<select name="rows" class="form-control"  >
											<option value="100">100 Linhas</option>
											<option value="200">200 Linhas</option>
											<option value="500">500 Linhas</option>
											<option value="800">800 Linhas</option>
											<option value="0">Totas Linhas</option>
									</select>
								</div>
							</div>


							<div class="col-lg-12">
								<div class="btn-group">
								<button type="submit" class="btn btn-success">Filtrar</button>
								<br/>
								<br/>
								<br/>

								</div>
							</div>

						</form>

					</div>



					<table width="100%" class="table table-striped table-bordered table-hover" id="dataTables-tabela" >
						<thead>
							<tr>

								@for($i=0 ; $i < getCounter($result_campos) ; $i++)
								<th>{{get_from_array($result_campos,'titulo',$i)}}</th>
								@endfor
								<th>Editar</th>
								<th>Excluir</th>
							</tr>
						</thead>
						<tbody>

							@for($i=0 ; $i < getCounter($result) ; $i++)

							<tr>
								@for($in=0 ; $in < getCounter($result_campos) ; $in++)

								<!-- Data -->
								@if(get_from_array($result_campos,'formatacao',$in)==5)
								<td>{{get_data_format(get_from_array($result,get_from_array($result_campos,'nome',$in),$i))}}</td>

								<!-- Money -->
								@elseif(get_from_array($result_campos,'formatacao',$in)==9)
								<td>{{get_currency_format(get_from_array($result,get_from_array($result_campos,'nome',$in),$i))}}</td>

								@else

								<td>{{get_from_array($result,get_from_array($result_campos,'nome',$in),$i)}}</td>

								@endif

								@endfor

								<td><a href="{{url('admin/tabelasgenericas-tabela-form/'.get_from_array($result_tabela,'codtabelagenerica').'/'.get_from_array($result,'tbg_id',$i))}}" class="btn-success btn-tab"><span class="glyphicon glyphicon-edit"></span></a></td>
								<td><a href="{{url('admin/tabelasgenericas-tabela-form/'.get_from_array($result_tabela,'codtabelagenerica').'/'.get_from_array($result,'tbg_id',$i))}}" class="btn-danger btn-tab"><span class="glyphicon glyphicon-trash"></span></a></td>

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

		AjaxSender.submit("{{url('admin/tabelasgenericas-excel')}}", "#data-form-parms-excel", function(data) {
			// _blank
		});

		var dataTable = $('#dataTables-tabela').DataTable({
			"paging": false,
		 	"searching": false,
			"responsive" : true
		});

	}

</script>

@endsection
