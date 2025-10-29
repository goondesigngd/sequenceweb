@extends("main-admin")
@section("content")

<div id="page-wrapper">
	<div class="row">

		<div class="col-lg-12">

			<h1 class="page-header">
			<button type="button" class="btn btn-link" onclick="history.back()">
			<span class="glyphicon glyphicon-arrow-left"></span>
				Voltar
			</button>

			<button type="button" class="btn btn-link" onclick='window.location.href = "{{url('admin/tabelasgenericas-tabela/'.get_from_array($result_tabela,'codtabelagenerica'))}}" '>
				Registros
			</button> Id {{get_from_array($result,'tbg_id')}} da tabela {{get_from_array($result_tabela,'nome')}}
		</h1>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12">
			<p class="row-browser">
				<button type="button" class="btn btn-success" onclick="submit_form('#data-form'); ">
					<span class="glyphicon glyphicon-cloud-upload"></span>
					Salvar
				</button>
				<button type="button" onclick='window.location.href = "{{url('admin/tabelasgenericas-tabela/'.get_from_array($result_tabela,'codtabelagenerica'))}}" ' class="btn">
					Cancelar
				</button>
				<button type="button" class="btn btn-danger" onclick="trasher('{{get_from_array($result,'tbg_id')}}'); ">
					<span class="glyphicon glyphicon-trash"></span>
					Excluir
				</button>
			</p>

			<ul class="nav navbar-top-links row-browser ">
				<li class="dropdown">
					<a class="dropdown-toggle " data-toggle="dropdown" href="#"> Outras Ações <i class="fa fa-caret-down"></i> </a>
					<ul class="dropdown-menu dropdown-user">
						<!-- <li>
							<a href="{{url('forms/checkout?lg='.store_encoded().'&e='.get_from_array($result_evento,'hash').'&r='.get_from_array($result,'hash_id'))}}" target="_blank"><i class="fa fa-external-link" aria-hidden="true"></i> Abrir Link de Checkout</a>
						</li> -->
<!-- 
						<li>
							<a onclick="sendCheckout();" target="_blank"> <i class="fa fa-envelope" aria-hidden="true"></i> Disparar Checkout de Pagamento</a>
						</li> -->

						@for($i=0 ; $i < getCounter($result_acoes) ; $i++)
						<li>
							@if(get_from_array($result_acoes,'funcaoacao', $i) == 1)
								<a href="{{url('admin/tabelasgenericas-acoes/'.get_from_array($result_tabela,'codtabelagenerica').'/action/'.get_from_array($result_acoes,'codacaotabelagenerica', $i).'/form/'.get_from_array($result,'tbg_id'))}}" target="_blank"><i class="fa fa-print" aria-hidden="true"></i> {{get_from_array($result_acoes,'descricao', $i)}}</a>
							@else
								<a onclick="executeAction('{{url('admin/tabelasgenericas-acoes/'.get_from_array($result_tabela,'codtabelagenerica').'/action/'.get_from_array($result_acoes,'codacaotabelagenerica', $i).'/form/'.get_from_array($result,'tbg_id'))}}');" ><i class="fa fa-bolt" aria-hidden="true"></i> {{get_from_array($result_acoes,'descricao', $i)}}</a>
							@endif
						</li>
						@endfor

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

							@for($iRel=0 ; $iRel < getCounter($arr_relations) ; $iRel++)
							<li class="">
								<a href="#tab-{{$arr_relations[$iRel]->descricao}}" data-toggle="tab">{{$arr_relations[$iRel]->table->descricao}}</a>
							</li>
							@endfor
						</ul>

						<div class="tab-content panel-cad">
							<div class="tab-pane fade in active" id="principal">
								<div class="row">
									<div class="col-lg-6">

										<div class="row">
											<div class="form-group col-sm-6">
												<label>Código</label>
												<input name="codtabelagenerica" type="hidden"  class="form-control" value="{{get_from_array($result_tabela,'codtabelagenerica')}}" >
												<input name="tbg_id" type="hidden"  class="form-control" value="{{get_from_array($result,'tbg_id')}}" >
												<input  type="text" disabled class="form-control" value="{{get_from_array($result,'tbg_id')}}" >

											</div>
										</div>
									</div>
								</div>
								@php($admin_form = true)

								@include("partials.credential-fields")
							</div>


							@for($iRel=0 ; $iRel < getCounter($arr_relations) ; $iRel++)

								<div class="tab-pane fade in" id="tab-{{$arr_relations[$iRel]->descricao}}">

									<div class="row">

										<table width="100%" class="table table-striped table-bordered table-hover" id="dataTables-tabela" >
										<thead>
                                            <tr>

                                                @for($i=0 ; $i < getCounter($arr_relations[$iRel]->columns) ; $i++)

													@if(get_boolean(get_from_array($arr_relations[$iRel]->columns,'ocultar',$i)))
														@continue;
													@endif

                                                	<th>{{get_from_array($arr_relations[$iRel]->columns,'titulo',$i)}}</th>
                                                @endfor
												<th></th>
												<th></th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            @for($i=0 ; $i < getCounter($arr_relations[$iRel]->data) ; $i++)

                                            <tr>
                                                @for($in=0 ; $in < getCounter($arr_relations[$iRel]->columns) ; $in++)

													@if(get_boolean(get_from_array($arr_relations[$iRel]->columns,'ocultar',$in)))
														@continue;
													@endif

													<!-- Data -->
													@if(get_from_array($arr_relations[$iRel]->columns,'formatacao',$in)==5)
													<td>{{get_data_format(get_from_array($arr_relations[$iRel]->data,get_from_array($arr_relations[$iRel]->columns,'nome',$in),$i))}}</td>

													<!-- Money -->
													@elseif(get_from_array($arr_relations[$iRel]->columns,'formatacao',$in)==9)
													<td>{{get_currency_format(get_from_array($arr_relations[$iRel]->data,get_from_array($arr_relations[$iRel]->columns,'nome',$in),$i))}}</td>


													@elseif(get_from_array($arr_relations[$iRel]->columns,'formatacao',$in)==7)
													<td>

														@if(!empty(get_from_array($arr_relations[$iRel]->data,get_from_array($arr_relations[$iRel]->columns,'nome',$in),$i)))
															<span class="glyphicon glyphicon-picture"></span>
														@endif

													</td>

													@else

													<td>{{get_from_array($arr_relations[$iRel]->data,get_from_array($arr_relations[$iRel]->columns,'nome',$in),$i)}}</td>

													@endif

                                                @endfor

												<td>
													<a href="{{url('admin/tabelasgenericas-tabela-form/'.get_from_array(array($arr_relations[$iRel]->table),'codtabelagenerica').'/'.get_from_array($arr_relations[$iRel]->data,'tbg_id',$i))}}" class="btn-success btn-tab"><span class="glyphicon glyphicon-edit"></span></a>
												</td>
												<td>
													<a onclick="trasherRelation({{get_from_array($arr_relations[$iRel]->data,'tbg_id',$i)}}, {{get_from_array(array($arr_relations[$iRel]->table),'codtabelagenerica')}})" class="btn-danger btn-tab"><span class="glyphicon glyphicon-trash"></span></a>
												</td>


                                            </tr>
                                            @endfor
                                        </tbody>



										</table>
									</div>

								</div>

							@endfor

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
		AjaxSender.request_remove("{{url('admin/tabelasgenericas-tabela-trash/'.get_from_array($result_tabela,'codtabelagenerica'))}}", $id, function(data) {
			window.location.href = "{{url('admin/tabelasgenericas-tabela/'.get_from_array($result_tabela,'codtabelagenerica'))}}";
		});
	}

	function trasherRelation($id,$idtab) {

		AjaxSender.request_remove("{{url('admin/tabelasgenericas-tabela-trash/')}}"+$idtab, $id, function(data) {
			window.location.reload();
		});
	}

	function sendCheckout() {

		AjaxSender.request("{{url('admin/send-checkout/'.get_from_array($result_evento,'codtabelagenerica').'/'.get_from_array($result,'tbg_id'))}}", function(data) {

			window.location.href = "{{url('admin/tabelasgenericas-tabela/'.get_from_array($result_tabela,'codtabelagenerica'))}}";

		});

	}

	function executeAction(url) {

		AjaxSender.requestLoader(url, '#alert_container' , function(data) {

			ShowMess.bs_alert('#alert_container', data.msg);

		},3000);

}

	function createComplete() {

		$('input[name="descricao"]').focus();

		AjaxSender.submit("{{url('admin/tabelasgenericas-tabela-action')}}", "#data-form", function(data) {
			$('#data-form')[0].reset();
			location.reload();
		});

	}

</script>

@endsection
