@extends("main")
@section("content")
<div class="container login">
	<div class="row">
		<div class="col-md-4 col-md-offset-4">
			<img src="{{asset('img/logo.png')}}" width="400"/>
			<div class="login-panel panel panel-default">
				<div class="panel-heading">
					<h3 class="panel-title">Obrigado!</h3>
				</div>
				<div class="panel-body">
					<p>
					{{ info_sytem() }}
					</p>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	/*  START FOR EACH SCRIPT*/
	function createComplete() {

	}
</script>

@endsection