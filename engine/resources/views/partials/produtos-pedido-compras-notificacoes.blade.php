

<strong>Relação dos produtos: </strong>

@for($i=0 ; $i < getCounter($result) ; $i++)

	<p style="Margin-bottom:0;font-size:14px;text-align:left; text-align: justify; word-wrap:break-word;">
		<span style="font-size:14px;">{{get_from_array($result,'descproduto',$i)}}</span>
	</p>

@endfor
<br/>	


