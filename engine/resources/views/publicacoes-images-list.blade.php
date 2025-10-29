<div >

	@for($i = 0 ; $i < getCounter($result) ; $i++ )

	@php($tp_panel = 'panel-default')

	@if(get_from_array($result,'fotocapa',$i)==1)

	@php($tp_panel = 'panel-success')

	@endif

	<div class="panel {{$tp_panel}} ">
		<div class="panel-heading">
			Imagem {{get_from_array($result,'codfotocadastro',$i)}}
		</div>
		<div class="panel-body">
			<img src="{{get_img(get_from_array($result,'codfotocadastro',$i),100)}}" />
		</div>
		<div class="panel-footer">
			<button type="button" class="btn btn-default" {{(get_from_array($result,'fotocapa',$i)==1 ? "disabled" : "")}}
			onclick="setImgCapa({{get_from_array($result,'codfotocadastro',$i)}}); ">
				Capa
			</button>
			<button type="button" class="btn btn-danger" onclick="trashImg({{get_from_array($result,'codfotocadastro',$i)}});" >
				<span class="glyphicon glyphicon-trash"></span>

			</button>
		</div>
	</div>

	@endfor

</div>