@extends("main-admin")
@section("content")

<div id="page-wrapper">
	<div class="row">

		<div class="col-lg-12">

			<h1 class="page-header">
			<button type="button" class="btn btn-link" onclick='window.location.href = "{{url('admin/publicacoes')}}" '>
				Publicaç&otilde;es /
			</button> {{get_from_array($result,'titulo')}} </h1>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12">
			<p class="row-browser">
				<!-- <button type="button" class="btn btn-success" onclick="submit_form('#data-form'); ">
				<span class="glyphicon glyphicon-cloud-upload"></span>
				Salvar
				</button> -->
				<button type="button" onclick='window.location.href = "{{url('admin/publicacoes')}}" ' class="btn">
					Cancelar
				</button>
				<!-- <button type="button" class="btn btn-danger" onclick="trasher('{{get_from_array($result,'codpublicacao')}}'); ">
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
			<a href="">Converter publicaç&atilde;o</a>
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
							<li>
								<a href="#imagens" data-toggle="tab">Imagens</a>
							</li>

							<li>
								<a href="#files" data-toggle="tab">Arquivos</a>
							</li>

						</ul>
						<div class="tab-content panel-cad">
							<div class="tab-pane fade in active" id="principal">
								<div class="row">
									<div class="col-lg-6">

										<input name="codpublicacao" type="hidden" class="form-control" value="{{get_from_array($result,'codpublicacao')}}" >

										<div class="form-group">
											<label>Finalidade</label>
											<select name="finalidade" class="form-control">
												@for($i = 0 ; $i < getCounter($result_finalidade) ; $i++ )
												<option value="{{get_from_array($result_finalidade,'codigo',$i)}}">{{get_from_array($result_finalidade,'value',$i)}}</option>
												@endfor

											</select>
										</div>

										<div class="form-group input-group">
											<label>Páginas</label>
											<input name="codpagina" type="hidden" class="form-control" value="{{get_from_array($result,'codpagina')}}">
											<input name="pagina" type="text" class="form-control" value="{{get_from_array($result,'descricao')}}" disabled="disabled">
											<span class="input-group-btn">
												<button class="btn btn-default" type="button" data-toggle="modal" data-target="#myModalPaginas">
													<i class="fa fa-search"></i>
												</button> </span>
										</div>

										<div class="form-group">
											<label>Título</label>
											<input name="titulo" class="form-control" value="{{get_from_array($result,'titulo')}}">
										</div>

										<div class="form-group">
											<label>Subtítulo</label>
											<input name="subtitulo" class="form-control" value="{{get_from_array($result,'subtitulo')}}">
										</div>
										<div class="form-group">
											<label>Texto</label>
											<textarea name="texto" class="form-control" rows="3">{{get_from_array($result,'texto')}}</textarea>
										</div>
										<div class="form-group">
											<div class="checkbox">
												<label>
													<input name="inativar" type="checkbox"  value="t" {{checkbox(get_from_array($result,'inativar'))}}>
													Inativar </label>
											</div>
										</div>

									</div>
									<div class="col-lg-6">
										<div class="form-group">
											<label>Palavras chave</label>
											<textarea name="palavraschave" class="form-control" rows="3">{{get_from_array($result,'palavraschave')}}</textarea>
										</div>

										<div class="form-group input-group">
											<label>Categoria</label>
											<input name="codcategoriapublicacao" type="hidden" class="form-control" value="{{get_from_array($result,'codcategoriapublicacao')}}">
											<input name="categoria" type="text" class="form-control" value="{{get_from_array($result,'categoria')}}" disabled="disabled">
											<span class="input-group-btn">
												<button class="btn btn-default" type="button" data-toggle="modal" data-target="#myModalCategorias">
													<i class="fa fa-search"></i>
												</button> </span>
										</div>

										<div class="form-group">
											<label>Data Publicacao</label>
											<input name="datapublicacao" class="form-control format_date" value="{{get_data_format(get_from_array($result,'datapublicacao'))}}">
										</div>
										<div class="form-group">
											<label>Data retirada</label>
											<input name="dataretirada" class="form-control format_date" value="{{get_data_format(get_from_array($result,'dataretirada'))}}">
										</div>
									</div>

								</div>
							</div>

							<div class="tab-pane fade" id="imagens">

								<div class="col-lg-6">

									<button class="btn btn-default" type="button" data-toggle="modal" data-target="#myModalImages">
										Carregar imagens
									</button>
									<br />
									<div id="image-list" class="col-lg-6">

									</div>
								</div>
							</div>

							<div class="tab-pane fade" id="files">

								<div class="col-lg-6">

									<button class="btn btn-default" type="button" data-toggle="modal" data-target="#myModalFiles">
										Carregar arquivos
									</button>
									<br />
									<div id="files-list" class="col-lg-6">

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
											</tr>
										</thead>
										<tbody>

											@for($i = 0 ; $i < getCounter($result_paginas) ; $i++ )
											<tr class="{{inative_row($result_paginas,$i)}}" data-dismiss="modal" onclick="throwFromModalList('pagina','{{$result_paginas[$i]->descricao}}');throwFromModalList('codpagina','{{$result_paginas[$i]->codpagina}}');" >
												<td>{{get_from_array($result_paginas,'descricao',$i)}}</td>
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
						<button type="button" class="btn btn-default" data-dismiss="modal" onclick="openNewBrowserFromModalSeek('#myModalPaginas','{{url('admin/paginas')}}')">
							Incluir
						</button>
						<button type="button" class="btn btn-default" data-dismiss="modal">
							Cancelar
						</button>
					</div>

				</div>
			</div>
		</div>

		<!-- Modal 2 -->
		<div class="modal fade" id="myModalCategorias" tabindex="-1" role="dialog" aria-labelledby="myModalCategoriasLabel" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">
							&times;
						</button>
						<h4 class="modal-title" id="myModalCategoriasLabel">Categorias de publicaç&otilde;es</h4>
					</div>
					<div class="modal-body">
						<div class="panel panel-default">
							<div class="panel-body">
								<div class="table-responsive">
									<table width="100%" class="table table-striped table-bordered table-hover table-browser" id="dataTables-categorias">
										<thead>
											<tr>
												<th>Descriç&atilde;o</th>
											</tr>
										</thead>
										<tbody>

											@for($i = 0 ; $i < getCounter($result_categorias) ; $i++ )
											<tr class="{{inative_row($result_categorias,$i)}}" data-dismiss="modal" onclick="throwFromModalList('categoria','{{$result_categorias[$i]->descricao}}');throwFromModalList('codcategoriapublicacao','{{$result_categorias[$i]->codcategoriapublicacao}}');" >
												<td>{{$result_categorias[$i]->descricao}}</td>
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
						<button type="button" class="btn btn-default" data-dismiss="modal" onclick="openNewBrowserFromModalSeek('#myModalCategorias','{{url('admin/categoriaspublicacoes')}}')">
							Incluir
						</button>
						<button type="button" class="btn btn-default" data-dismiss="modal">
							Cancelar
						</button>

					</div>
				</div>
			</div>
		</div>

		<!-- Modal Imagens -->
		<div class="modal fade" id="myModalImages" tabindex="-1" role="dialog" aria-labelledby="myModalImagesLabel" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">
							&times;
						</button>
						<h4 class="modal-title" id="myModalImagesLabel">Carregamento de imagens</h4>
					</div>
					<div class="modal-body">
						<div class="panel panel-default">

							<div class="progress">
								<div class="progress-bar progress-bar-primary" role="progressbar" data-dz-uploadprogress>
									<span class="progress-text"></span>
								</div>
							</div>

							<div id="upload" class="panel-body">
								Arraste e solte suas imagens aqui
							</div>
							<!-- /.panel-body -->
						</div>
					</div>
					<div class="modal-footer">

					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="myModalFiles" tabindex="-1" role="dialog" aria-labelledby="myModalFilesLabel" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">
							&times;
						</button>
						<h4 class="modal-title" id="myModalFilesLabel">Carregamento de arquivos</h4>
					</div>
					<div class="modal-body">
						<div class="panel panel-default">

							<div class="progress">
								<div class="progress-bar progress-bar-primary" role="progressbar" data-dz-uploadprogress>
									<span class="progress-text"></span>
								</div>
							</div>

							<div id="upload" class="panel-body">
								Arraste e solte aqui os arquivos
							</div>
							<!-- /.panel-body -->
						</div>
					</div>
					<div class="modal-footer">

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
		AjaxSender.request_remove("{{url('admin/publicacoes-trash')}}", $id, function(data) {
			window.location.href = "{{url('admin/publicacoes')}}";
		});
	}

	/*  START FOR EACH SCRIPT*/
	function createComplete() {

		// jQuery
		// http://www.dropzonejs.com/#
		$("div#upload").dropzone({
		paramName : "image_publicacoes",
		uploadMultiple : true,
		autoProcessQueue : true,
		params: {codpagina:'{{get_from_array($result,'codpagina')}}', codmodulo:'{{get_from_array($result,'codpublicacao')}}'}, url:'{{url('admin / image - upload')}}',
		accept : function(file, done) {
			if (file.name == "justinbieber.jpg") {
				//alert('aqu nao');
				done("Naha, you don't.");
			} else {
				done();
			}
		}, init : function() {
			this.on('sendingmultiple', function(file, xhr, formData) {
				//append extra data here
				formData.append("filesize", file.size);
			});

			this.on('success', function(file, responseText) {
				//do after successful upload
				//alert(responseText);
				console.log(responseText);
			});

			this.on('successmultiple', function(file, responseText) {
				//do after successful upload

				$('#myModalImages').modal('toggle');
				loadImagesPub();
				console.log(responseText);
			});

			this.on('uploadprogress', function(file, progress, bytesSent) {
				if (file.previewElement) {
					var progressElement = file.previewElement.querySelector("[data-dz-uploadprogress]");
					progressElement.style.width = progress + "%";
					//progressElement.querySelector(".progress-text").textContent = progress + "%";
				}
			});
		}

	});

	$('#dataTables-paginas').DataTable({
		responsive : true
	});

	$('#dataTables-categorias').DataTable({
		responsive : true
	});

	$('input[name="descricao"]').focus();

	AjaxSender.submit("{{url('admin/publicacoes-action')}}", "#data-form", function(data) {
		$('#data-form')[0].reset();
		window.location.href = "{{url('admin/publicacoes')}}";
	});

	loadImagesPub();
	loadFilesPub();
	}

	function loadImagesPub() {
		// Loading imagens
		AjaxSender.requestLoader("{{url('admin/publicacoes-images/'.(int)get_from_array($result,'codpublicacao'))}}", '#image-list');
	}

	function loadFilesPub() {
		// Loading files
		//AjaxSender.requestLoader("{{url('admin/publicacoes-files/'.get_from_array($result,'codpublicacao'))}}", '#file-list');
	}

	function callbackTashImg(data) {
		loadImagesPub();
	}

	function callbackCapaimages(data) {
		loadImagesPub();
	}

</script>

@endsection
