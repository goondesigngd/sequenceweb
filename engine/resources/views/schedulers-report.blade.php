@extends("main")
@section("content")
<div id="page-wrapper">
	<div class="row">
		<div class="col-lg-12">
			<h1 class="page-header"> Lista de empresas - Foca </h1>
			<p>
				<strong>Processo:</strong> {{get_from_array($meta,'proc_name')}}
			</p>
		</div>
	</div>

	<div class="row">

		<div class="col-lg-12">
			{!! $msg !!}
		</div>
		<!-- /.col-lg-12 -->
	</div>
</div>
<!-- /#page-wrapper -->

<!-- Funçoes do sistema -->
<script src="{{asset('js/resources-sw.js')}}{{query_string_version()}}"></script>

<script>
	/*  START FOR EACH SCRIPT*/
	function createComplete() {

		$('input[name="descricao"]').focus();

		AjaxSender.submit("{{url('emails/send-subscribe')}}", "#data-form", function(data) {
			$('#data-form')[0].reset();
			window.location.href = "{{url('endline')}}";
		});

	}
</script>
@endsection
