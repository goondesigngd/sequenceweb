<div class="col-lg-6">

	@for($i = 0 ; $i < getCounter($result) ; $i++ )
	<div class="form-group">

		<label>Imagem: {{get_from_array($result,'codfotocadastro',$i)}}</label>
		<img src="{{get_img(get_from_array($result,'codfotocadastro',$i))}}" />
	</div>
	@endfor

</div>