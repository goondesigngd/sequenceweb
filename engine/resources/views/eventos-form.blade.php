@extends("main-admin")
@section("content")

<div id="page-wrapper">
	<div class="row">

		<div class="col-lg-12">

			<h1 class="page-header">
			<button type="button" class="btn btn-link" onclick='window.location.href = "{{url('admin/eventos')}}" '>
				Eventos /
			</button> {{get_from_array($result,'titulo')}} </h1>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12">
			<p class="row-browser">

				<!-- <button type="button" onclick='window.location.href = "{{url('admin/eventos')}}" ' class="btn">
					Cancelar
				</button> -->

			</p>

			<ul class="nav navbar-top-links row-browser ">
				<li class="dropdown">
					<a class="dropdown-toggle " data-toggle="dropdown" href="#"> Outras Ações <i class="fa fa-caret-down"></i> </a>
					<ul class="dropdown-menu dropdown-user">
						<li>
							<a  href="{{url('admin/tabelasgenericas-tabela/'.get_from_array($result,'codtabelagenerica').'/'.get_from_array($result,'codevento'))}}" target="_blank">&raquo; Tabela de inscrições</a>
						</li>
						<li>
							<a  href="{{url('forms/checkin?lg='.store_encoded().'&e='.get_from_array($result,'hash'))}}" target="_blank">&raquo; Acessar o evento</a>

						</li>
					</ul>
				</li>
			</ul>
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
		AjaxSender.request_remove("{{url('admin/eventos-trash')}}", $id, function(data) {
			window.location.href = "{{url('admin/eventos')}}";
		});
	}

	/*  START FOR EACH SCRIPT*/
	function createComplete() {

		// AjaxSender.request_data("{{url('admin/lojas-data')}}", "{{get_from_array($result, 'codloja')}}", function(data) {
		// 	$('input[name="razao"]').val(get_prop(data.result, "razao"));
		// });

		// AjaxSender.request_data("{{url('admin/tabelasgenericas-data')}}", "{{get_from_array($result, 'codtabelagenerica')}}", function(data) {
		// 	$('input[name="tabelagenerica"]').val(get_prop(data.result, "nome"));
		// });

		// AjaxSender.request_data("{{url('admin/campostabelasgenericas-data')}}", {
		// 	id : "{{get_from_array($result, 'campochave')}}",
		// 	codtabelagenerica : "{{get_from_array($result, 'codtabelagenerica')}}"
		// }, function(data) {
		// 	//alert(get_prop(data.result, "nome"));
		// 	$('input[name="desc_campochave"]').val(get_prop(data.result, "nome"));
		// });

		// AjaxSender.request_data("{{url('admin/paginas-data')}}", "{{get_from_array($result, 'codpagina')}}", function(data) {
		// 	$('input[name="pagina"]').val(get_prop(data.result, "descricao"));
		// });

		// $('input[name="descricao"]').focus();

		// AjaxSender.submit("{{url('admin/eventos-action')}}", "#data-form", function(data) {
		// 	$('#data-form')[0].reset();
		// 	window.location.href = "{{url('admin/eventos')}}";
		// });


	}

	function loadImagesPub() {
		// Loading imagens
		//AjaxSender.requestLoader("{{url('admin/eventos-images/'.(int)get_from_array($result,'codevento'))}}", '#image-list');
	}

	function loadFilesPub() {
		// Loading files
		//AjaxSender.requestLoader("{{url('admin/eventos-files/'.get_from_array($result,'codevento'))}}", '#file-list');
	}

	function callbackTashImg(data) {
		//loadImagesPub();
	}

	function callbackCapaimages(data) {
		//loadImagesPub();
	}
</script>

@endsection
