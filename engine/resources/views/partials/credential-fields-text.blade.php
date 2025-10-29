<table width="100%" class="table table-striped table-bordered table-hover table-browser" id="dataTables-main">


	<tbody>
		@for($i=0 ; $i < getCounter($result_campos) ; $i++)



		<tr>

			<!-- Data -->
			@if(get_from_array($result_campos,'formatacao',$i)==5)
			<td><label >{{get_from_array($result_campos,'titulo',$i)}}</label></td>

			<td> {{get_data_format($arr_values[get_from_array($result_campos,'nome',$i)])}} </td>

			<!-- CNPJ -->
			@elseif(get_from_array($result_campos,'formatacao',$i)==3)

			<td><label >{{get_from_array($result_campos,'titulo',$i)}}</label></td>
			<td> {{$arr_values[get_from_array($result_campos,'nome',$i)]}} </td>

			<!-- CPF -->
			@elseif(get_from_array($result_campos,'formatacao',$i)==2)

			<td><label >{{get_from_array($result_campos,'titulo',$i)}}</label></td>

			<td> {{$arr_values[get_from_array($result_campos,'nome',$i)]}} </td>

			<!-- Fone -->
			@elseif(get_from_array($result_campos,'formatacao',$i)==8)

			<td><label >{{get_from_array($result_campos,'titulo',$i)}}</label></td>

			<td> {{$arr_values[get_from_array($result_campos,'nome',$i)]}} </td>

			<!-- Money -->
			@elseif(get_from_array($result_campos,'formatacao',$i)==9)

			<td><label >{{get_from_array($result_campos,'titulo',$i)}}</label></td>

			<td> {{get_currency_format($arr_values[get_from_array($result_campos,'nome',$i)])}} </td>

			<!-- Upload -->
			@elseif(get_from_array($result_campos,'formatacao',$i)==7)

			<td><label  >{{get_from_array($result_campos,'titulo',$i)}}</label></td>
			<td> {{$arr_values[get_from_array($result_campos,'nome',$i)]}} </td>

			@else

			<td><label >{{get_from_array($result_campos,'titulo',$i)}}</label></td>

			<td> {{$arr_values[get_from_array($result_campos,'nome',$i)]}} </td>
			@endif
		</tr>
		{{--  @endif --}}

		@endfor
	</tbody>
</table>
