@php($hint = array())

@for($i=0 ; $i < getCounter($result_campos) ; $i++)

	@php($hint[$i]['short'] = hint_control_fields(get_from_array($result_campos,'descricao',$i)))
	@php($hint[$i]['long'] = hint_control_fields(get_from_array($result_campos,'descricao',$i),'long'))

	@php($editavel = (get_boolean(get_from_array($result_campos,'editavel',$i))) ? '' : 'readonly')

	@if( isset($admin_form) && get_from_array($result_campos,'nome',$i)=='codevento')

		<!-- lista de eventos para campo codigo evento / Administrative -->
		<div class="row">
			<div class="form-group col-sm-12">

				<div class="col-sm-12">
					<label class="{{get_mandatory(get_from_array($result_campos,'obrigatorio',$i))}}">{{get_from_array($result_campos,'titulo',$i)}}</label>
				</div>

				@if($hint[$i]['long']!='' && !isset($admin_form))
					<div class="col-sm-12">
						<p class="text-left">
							<small><em>{!! nl2br($hint[$i]['long']) !!}</em></small>
						</p>
					</div>
				@endif


				<div class="col-sm-6">
					<div class="tooltip-demo">
						<select  name="{{get_from_array($result_campos,'nome',$i)}}" class="form-control" data-toggle="tooltip"   
						title="{{$hint[$i]['short']}}">

							@for($in = 0 ; $in < getCounter($result_eventos_list) ; $in++)
							<option value="{{get_from_array($result_eventos_list,get_from_array($result_campos,'nome',$i),$in)}}" {{selected(get_from_array($result_eventos_list,get_from_array($result_campos,'nome',$i),$in), $arr_values[get_from_array($result_campos,'nome',$i)] )}} >{{get_from_array($result_eventos_list,get_from_array($result_campos,'nome',$i),$in)}} - {{get_from_array($result_eventos_list,'titulo',$in)}}</option>
							@endfor

						</select>
					</div>
				</div>
			</div>
		</div>

	@else


		@if(get_boolean(get_from_array($result_campos,'ocultar',$i)) && !isset($admin_form))

			<!-- Campos ocultos -->
			<input type="hidden" name="{{get_from_array($result_campos,'nome',$i)}}" value="{{$arr_values[get_from_array($result_campos,'nome',$i)]}}" />

		@else

			@if(get_from_array($result_campos,'formatacao',$i)==5)

				<!-- Data -->
				<div class="row">
					<div class="form-group col-sm-12">
						<div class="col-sm-12">
							<label class="{{get_mandatory(get_from_array($result_campos,'obrigatorio',$i))}}">{{get_from_array($result_campos,'titulo',$i)}}</label>
						</div>

						@if($hint[$i]['long']!='')
							<div class="col-sm-12">
								<p class="text-left">
									<small><em>{!! nl2br($hint[$i]['long']) !!}</em></small>
								</p>
							</div>
						@endif

						<div class="col-sm-3">
							<div class="tooltip-demo">
								<input type="date" name="{{get_from_array($result_campos,'nome',$i)}}" inputmode="numeric" class="form-control" value="{{$arr_values[get_from_array($result_campos,'nome',$i)]}}" data-toggle="tooltip" title="{{$hint[$i]['short']}}" {{$editavel}} >
							</div>
						</div>
					</div>
				</div>

			@endif

			@if(get_from_array($result_campos,'formatacao',$i)==11)

				<!-- Time -->
				<div class="row">
					<div class="form-group col-sm-12">
						<div class="col-sm-12">
							<label class="{{get_mandatory(get_from_array($result_campos,'obrigatorio',$i))}}">{{get_from_array($result_campos,'titulo',$i)}}</label>
						</div>

						@if($hint[$i]['long']!='')
							<div class="col-sm-12">
								<p class="text-left">
									<small><em>{!! nl2br($hint[$i]['long']) !!}</em></small>
								</p>
							</div>
						@endif

						<div class="col-sm-3">
							<div class="tooltip-demo">
								<input  name="{{get_from_array($result_campos,'nome',$i)}}" inputmode="numeric" class="form-control format_time" value="{{$arr_values[get_from_array($result_campos,'nome',$i)]}}" data-toggle="tooltip" title="{{$hint[$i]['short']}}" {{$editavel}} >
							</div>
						</div>
					</div>
				</div>

			@endif

			@if(get_from_array($result_campos,'formatacao',$i)==3)
			<!-- CNPJ -->


				<div class="row">
					<div class="form-group col-sm-12">

						<div class="col-sm-12">
							<label class="{{get_mandatory(get_from_array($result_campos,'obrigatorio',$i))}}">{{get_from_array($result_campos,'titulo',$i)}}</label>
						</div>

						@if($hint[$i]['long']!='')
							<div class="col-sm-12">
								<p class="text-left">
									<small><em>{!! nl2br($hint[$i]['long']) !!}</em></small>
								</p>
							</div>
						@endif

						<div class="col-sm-3">
							<div class="tooltip-demo">
								<input name="{{get_from_array($result_campos,'nome',$i)}}" class="form-control format_cnpj" value="{{$arr_values[get_from_array($result_campos,'nome',$i)]}}" data-toggle="tooltip" title="{{$hint[$i]['short']}}" {{$editavel}} >
							</div>
						</div>
					</div>
				</div>
			@endif

			@if(get_from_array($result_campos,'formatacao',$i)==2)
				<!-- CPF -->
				<div class="row">
					<div class="form-group col-sm-12">

						<div class="col-sm-12">
							<label class="{{get_mandatory(get_from_array($result_campos,'obrigatorio',$i))}}">{{get_from_array($result_campos,'titulo',$i)}}</label>
						</div>

						@if($hint[$i]['long']!='')
						<div class="col-sm-12">
							<p class="text-left">
								<small><em>{!! nl2br($hint[$i]['long']) !!}</em></small>
							</p>
						</div>
						@endif

						<div class="col-sm-3">
							<div class="tooltip-demo">
								<input  name="{{get_from_array($result_campos,'nome',$i)}}" inputmode="numeric" class="form-control format_cpf" value="{{$arr_values[get_from_array($result_campos,'nome',$i)]}}" data-toggle="tooltip" title="{{$hint[$i]['short']}}" {{$editavel}} >
							</div>
						</div>
					</div>
				</div>
			@endif

			@if(get_from_array($result_campos,'formatacao',$i)==8)
				<!-- Fone -->

				<div class="row">
					<div class="form-group col-sm-12">

						<div class="col-sm-12">
							<label class="{{get_mandatory(get_from_array($result_campos,'obrigatorio',$i))}}">{{get_from_array($result_campos,'titulo',$i)}}</label>
						</div>

						@if($hint[$i]['long']!='')
							<div class="col-sm-12">
								<p class="text-left">
									<small><em>{!! nl2br($hint[$i]['long']) !!}</em></small>
								</p>
							</div>
						@endif

						<div class="col-sm-3">
							<div class="tooltip-demo input-group">
								<input  name="{{get_from_array($result_campos,'nome',$i)}}" inputmode="tel" class="form-control format_phone" value="{{$arr_values[get_from_array($result_campos,'nome',$i)]}}" data-toggle="tooltip" title="{{$hint[$i]['short']}}" {{$editavel}}>
								@if(!empty($arr_values[get_from_array($result_campos,'nome',$i)]) && isset($admin_form))
								<a class="input-group-addon" href="{{get_whatsapp_link($arr_values[get_from_array($result_campos,'nome',$i)])}}" target="_blank"><i class="fa fa-whatsapp"></i></a>
								@endif
							</div>
						</div>
					</div>
				</div>
			@endif

			@if(get_from_array($result_campos,'formatacao',$i)==9)

				<!-- Money -->

				<div class="row">
					<div class="form-group col-sm-12">

						<div class="col-sm-12">
							<label class="{{get_mandatory(get_from_array($result_campos,'obrigatorio',$i))}}">{{get_from_array($result_campos,'titulo',$i)}}</label>
						</div>

						@if($hint[$i]['long']!='')
						<div class="col-sm-12">
						<p class="text-left">
								<small><em>{!! nl2br($hint[$i]['long']) !!}</em></small>
							</p>
						</div>
						@endif


						@php(empty($arr_values[get_from_array($result_campos,'nome',$i)]) ? $arr_values[get_from_array($result_campos,'nome',$i)] = 0 : '' )

						<div class="col-sm-2">
							<div class="tooltip-demo">
								<input  name="{{get_from_array($result_campos,'nome',$i)}}" inputmode="numeric" class="form-control format_money" value="{{get_currency_format($arr_values[get_from_array($result_campos,'nome',$i)])}}"  data-toggle="tooltip" title="{{$hint[$i]['short']}}" {{$editavel}}>
							</div>
						</div>

					</div>
				</div>

			@endif

			@if(get_from_array($result_campos,'formatacao',$i)==7)
				<!-- Upload -->

				<div class="row">
					<div class="form-group col-sm-12">

						<div class="col-sm-12">
							<label class="{{get_mandatory(get_from_array($result_campos,'obrigatorio',$i))}}" >{{get_from_array($result_campos,'titulo',$i)}}</label>
						</div>

						@if($hint[$i]['long']!='' && !isset($admin_form))
						<div class="col-sm-12">
							<p class="text-left">
								<small><em>{!! nl2br($hint[$i]['long']) !!}</em></small>
							</p>
						</div>
						@endif


						<div class="col-sm-6">

							<div class="tooltip-demo">
								<input type="hidden" name="{{@get_from_array($result_campos,'nome',$i)}}" value="{{$arr_values[get_from_array($result_campos,'nome',$i)]}}" />
								<input type="file" name="{{@get_from_array($result_campos,'nome',$i)}}" class="form-control"  data-toggle="tooltip" title="{{$hint[$i]['short']}}">
							</div>


							<div class="tooltip-demo">
								<img src="{{get_route('formImg',['lg'=>store_encoded(),'name'=>$arr_values[get_from_array($result_campos,'nome',$i)]])}}" alt="{{@$arr_values[get_from_array($result_campos,'nome',$i)]}}" width="100%" />
							</div>
						</div>

					</div>
				</div>

			@endif

			@if(in_array(get_from_array($result_campos,'formatacao',$i),[1,4,6,13]))

				<!-- Livres com opcoes -->
				<div class="row">
					<div class="form-group col-sm-12">

						<div class="col-sm-12">
							<p class="text-left">
								<label class="{{get_mandatory(get_from_array($result_campos,'obrigatorio',$i))}}">{{get_from_array($result_campos,'titulo',$i)}}</label>
							</p>
						</div>

						@if($hint[$i]['long']!='' && !isset($admin_form))

						<div class="col-sm-12">
							<p class="text-left">
								<small><em>{!! nl2br($hint[$i]['long']) !!}</em></small>
							</p>
						</div>

						@endif

						<div class="col-sm-5">

							@php( $arr_values[get_from_array($result_campos,'nome',$i)] = empty($arr_values[get_from_array($result_campos,'nome',$i)]) ? get_from_array($result_campos,'valorpadrao',$i) : $arr_values[get_from_array($result_campos,'nome',$i)] )

							@if(empty(get_from_array($result_campos,'opcoes',$i)))


								<div class="tooltip-demo">
									<input  name="{{get_from_array($result_campos,'nome',$i)}}"
									class="form-control" value="{{$arr_values[get_from_array($result_campos,'nome',$i)]}}"
									data-toggle="tooltip" title="{{$hint[$i]['short']}}" {{$editavel}} />
								</div>

							@else

								<div class="tooltip-demo">
									<select  name="{{get_from_array($result_campos,'nome',$i)}}" class="form-control" data-toggle="tooltip"
									title="{{$hint[$i]['short']}}" >


										@if(empty(get_from_array($result_campos,'valorpadrao',$i)))
											<option value=""></option>
										@endif

										@php($arr_op = explode_to_select(get_from_array($result_campos,'opcoes',$i)))

										@for($i_op = 0 ; $i_op < getCounter($arr_op) ; $i_op++)

										<option value="{{$arr_op[$i_op]}}" {{selected($arr_op[$i_op],  $arr_values[get_from_array($result_campos,'nome',$i)] )}}  >{{$arr_op[$i_op]}}</option>

										@endfor

									</select>
								</div>

							@endif

						</div>
					</div>
				</div>

			@endif


			@if(get_from_array($result_campos,'formatacao',$i)==12)

				<!-- Livres com opcoes -->
				<div class="row">
					<div class="form-group col-sm-12">

						<div class="col-sm-12">
							<p class="text-left">
								<label class="{{get_mandatory(get_from_array($result_campos,'obrigatorio',$i))}}">{{get_from_array($result_campos,'titulo',$i)}}</label>
							</p>
						</div>

						@if($hint[$i]['long']!='' && !isset($admin_form))

							<div class="col-sm-12">
								<p class="text-left">
									<small><em>{!! nl2br($hint[$i]['long']) !!}</em></small>
								</p>
							</div>

						@endif

						<div class="col-sm-3">
							<div class="tooltip-demo input-group">
								<input  name="{{get_from_array($result_campos,'nome',$i)}}"
								class="form-control" value="{{$arr_values[get_from_array($result_campos,'nome',$i)]}}"
								data-toggle="tooltip" title="{{$hint[$i]['short']}}" {{$editavel}} />
								<a class="input-group-addon" href="{{url('admin/tabelasgenericas-tabela-form/'.get_from_array($result_campos,'codtabelarelacional',$i).'/'.$arr_values[get_from_array($result_campos,'nome',$i)])}}"><i class="glyphicon glyphicon-new-window"></i></a>
							</div>
						</div>
					</div>
				</div>

			@endif




		@endif

	@endif

@endfor
