<!-- Modal 1 -->

<div class="modal fade" id="myModal{{$modal_name}}" tabindex="-1" role="dialog" aria-labelledby="myModal{{$modal_name}}Label" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">
					&times;
				</button>
				<h4 class="modal-title" id="myModal{{$modal_name}}Label">{{$modal_title}}</h4>
			</div>
			<div class="modal-body">
				<div class="panel panel-default">
					<div class="panel-body">
						<div class="table-responsive">
							<table width="100%" class="table table-striped table-bordered table-hover table-browser" id="dataTables-{{$modal_name}}">

								<thead>
									<tr>
										@for($i = 0; $i < getCounter($modal_header) ; $i++)
										<th>{{$modal_header[$i]['title']}}</th>
										@endfor
									</tr>
								</thead>

								<tbody>

									@for($i = 0; $i < getCounter($modal_result) ; $i++)

									<tr data-dismiss="modal" onclick="{{get_throw_tr($modal_seek, $modal_result[$i])}}" >

										@for($i2 = 0; $i2 < getCounter($modal_header) ; $i2++)
										<td>{{-- $modal_result[$i]->$modal_header[$i2]['field'] --}}</td>
										@endfor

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
				<button type="button" class="btn btn-default" data-dismiss="modal" onclick="openNewBrowserFromModalSeek('#myModal{{$modal_name}}','{{$modal_url_include}}')">
					Incluir
				</button>
				<button type="button" class="btn btn-default" data-dismiss="modal">
					Cancelar
				</button>
			</div>

		</div>
	</div>
</div>

