@extends("main")
@section("content")

<div id="page-wrapper">
	<div class="row">

		<div class="col-lg-12">

			<h1 class="page-header">
			<button type="button" class="btn btn-link" onclick='window.location.href = "{{url('foca/')}}" '>
				Foca /
			</button>
			{{get_from_array($result,'razao_social')}}
			</h1>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12">
			<p class="row-browser">
				<button type="button" class="btn btn-success" onclick="submit_form('#data-form'); ">
				<span class="glyphicon glyphicon-cloud-upload"></span>
				Salvar
				</button>
				<button type="button" onclick='window.location.href = "{{url('foca')}}" ' class="btn">
					Cancelar
				</button>
			</p>
			<!-- <ul class="nav navbar-top-links row-browser ">
			<li class="dropdown">
			<a class="dropdown-toggle " data-toggle="dropdown" href="#"> Relatórios <i class="fa fa-caret-down"></i> </a>
			<ul class="dropdown-menu dropdown-user">

			<li>
			<a href="">Sem açao</a>
			</li>
			<li class="divider"></li>
			<li>
			<a href="#">Sem açao</a>
			</li>
			</ul>
			</li>
			</ul> -->
			<ul class="nav navbar-top-links row-browser ">
				<li class="dropdown">
					<a class="dropdown-toggle " data-toggle="dropdown" href="#"> Outras Ações <i class="fa fa-caret-down"></i> </a>
					<ul class="dropdown-menu dropdown-user">
						<li>
							<a href="{{url('tabelas/carregaTabelas.php')}}?codlojamain={{get_from_array($result,'clientes_id')}}" target="_blank">Carrega Tabelas</a>
						</li>
					</ul>
				</li>
			</ul>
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
								<a href="#database" data-toggle="tab">Banco</a>
							</li>
						</ul>
						<div class="tab-content panel-cad">
							<div class="tab-pane fade in active" id="principal">
								<div class="row">
									<div class="col-lg-6">

										<input type="hidden" name="empresa_id" class="form-control" value="1">

										<div class="form-group">
											<label>Código</label>
											<input type="hidden" name="clientes_id" value="{{get_from_array($result,'clientes_id')}}" >
											<input class="form-control" value="{{get_from_array($result,'clientes_id')}}" disabled>
										</div>

										<div class="form-group">
											<label>Razão Social</label>
											<input name="razao_social" class="form-control" value="{{get_from_array($result,'razao_social')}}">
										</div>

										<div class="form-group">
											<label>Noma Fantasia</label>
											<input name="nome_fantasia" class="form-control" value="{{get_from_array($result,'nome_fantasia')}}">
										</div>

										<div class="form-group">
											<label>Endereço</label>
											<input name="endereco" class="form-control" value="{{get_from_array($result,'endereco')}}">
										</div>

										<div class="form-group">
											<label>Complemento</label>
											<input name="complemento" class="form-control" value="{{get_from_array($result,'complemento')}}">
										</div>

										<div class="form-group">
											<label>Cidade</label>
											<input name="cidade" class="form-control" value="{{get_from_array($result,'cidade')}}">
										</div>

										<div class="form-group">
											<label>Bairro</label>
											<input name="bairro" class="form-control" value="{{get_from_array($result,'bairro')}}">
										</div>


										<div class="form-group">
											<label>Estado</label>

											<select  name="estado" class="form-control" >

											<option value=""></option>

											@foreach(estados_brasileiros() as $key=>$value)
												<option value="{{$key}}"  {{selected($key, get_from_array($result,'estado'))}} >{{$key}}</option>


											@endforeach

											</select>

										</div>

										<div class="form-group">
											<label>Modalidade de Configuração</label>

											<select  name="modalidadeconfiguracao" class="form-control" >

												<option value=""></option>

												@foreach(modalidade_configuracao() as $key=>$value)
													<option value="{{$key}}"  {{selected($key, get_from_array($result, 'modalidadeconfiguracao' ))}} >{{$value}}</option>
												@endforeach

											</select>

										</div>


										<div class="form-group">
											<label>Cep</label>
											<input name="cep" class="form-control format_cep" value="{{get_from_array($result,'cep')}}">
										</div>

										<div class="form-group">
											<label>CNPJ/CPF</label>
											<input name="cpf_cnpj" class="form-control format_cnpj" value="{{get_from_array($result,'cpf_cnpj')}}">
										</div>

										<div class="form-group">
											<label>IE/RG</label>
											<input name="rg_ie" class="form-control" value="{{get_from_array($result,'rg_ie')}}">
										</div>


										<div class="form-group">
											<label>Responsável</label>
											<input name="responsavel" class="form-control" value="{{get_from_array($result,'responsavel')}}">
										</div>


										<div class="form-group">
											<label>Contato</label>
											<input name="pessoa_contato" class="form-control" value="{{get_from_array($result,'pessoa_contato')}}">
										</div>


										<div class="form-group">
											<label>Fone</label>
											<input name="telefone" class="form-control" value="{{get_from_array($result,'telefone')}}">
										</div>

										<div class="form-group">
											<label>Fax</label>
											<input name="fax" class="form-control" value="{{get_from_array($result,'fax')}}">
										</div>

										<div class="form-group">
											<label>Celular</label>
											<input name="celular" class="form-control" value="{{get_from_array($result,'celular')}}">
										</div>


										<input type="hidden" name="tipo" class="form-control" value="C">

										<input type="hidden" name="rev_id" class="form-control" value="1">

										<input type="hidden" name="satisfacao" class="form-control" value="0">


										<div class="form-group">
											<label>Observações</label>
											<textarea name="obs" class="form-control" >{{get_from_array($result,'obs')}}</textarea>
										</div>

										<div class="form-group">
											<div class="checkbox">

											<label>
												@if(empty(get_from_array($result,'clientes_id')))

													<input name="ativo" type="checkbox"   checked >

												@else

													<input name="ativo" type="checkbox"   {{checkbox(get_from_array($result,'ativo'))}}>

												@endif
												Ativo </label>
											</div>
										</div>

									</div>

								</div>
							</div>


							<div class="tab-pane fade" id="database">
								<div class="row">
									<div class="col-lg-6">

										<div class="form-group">
											<label>Servidor</label>
											<input name="servidor" class="form-control" value="{{get_from_array($result_serv,'servidor')}}">
										</div>

										<div class="form-group">
											<label>Porta</label>
											<input name="portaservidor" class="form-control" value="{{get_from_array($result_serv,'portaservidor')}}">
										</div>

										<div class="form-group">
											<label>Banco de dados</label>
											<input name="nomebancodados" class="form-control" value="{{get_from_array($result_serv,'nomebancodados')}}">
										</div>
										<div class="form-group">
											<label>Usuário</label>
											<input name="usuariobancodados" class="form-control" value="{{get_from_array($result_serv,'usuariobancodados')}}">
										</div>
										<div class="form-group">
											<label>Senha</label>
											<input name="senhabancodados" class="form-control" value="{{get_from_array($result_serv,'senhabancodados')}}">
										</div>
										<div class="form-group">
											<label>Schema</label>
											<input name="schema" class="form-control" value="{{get_from_array($result_serv,'schema')}}">
										</div>

										<div class="form-group">
											<label>Catálogo</label>
											<input name="nomecatalogo" class="form-control" value="{{get_from_array($result,'nomecatalogo')}}">
										</div>

										<div class="form-group">
											<label>Domínio</label>
											<input name="dominio" class="form-control" value="{{get_from_array($result_serv,'dominio')}}">
										</div>

										<div class="form-group">
											<label>Descrição</label>
											<textarea name="descricaobancodados" class="form-control" >{{get_from_array($result,'descricaobancodados')}}</textarea>
										</div>

									</div>

								</div>
							</div>

						</div>

					</div>
				</form>

			</div>
			<!-- /.panel-body -->

		</div>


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

		$('input[name="razao_social"]').focus();

		AjaxSender.submit("{{url('foca/action')}}", "#data-form", function(data) {
			$('#data-form')[0].reset();
			window.location.href = "{{url('foca')}}";
		});

	}
</script>
@endsection
