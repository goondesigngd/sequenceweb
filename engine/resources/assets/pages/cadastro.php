<!DOCTYPE html>
<html lang="en">

<head>

    <?php
    include ("../includes/meta.php");
	?>

</head>

<body>

    <div id="wrapper">

        <?php
	    include ("../includes/nav.php");
		?>

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">
                    	<button type="button" class="btn btn-link" onclick="window.location.href = 'browser.php'"> Produtos /</button>
                    	Abraçadeira Inox C34
						
					</h1>
                </div>
            </div>
			<div class="row">
                <div class="col-lg-12">
                    <p class="row-browser">
	                    <button type="button" class="btn btn-success">Salvar</button>
						<button type="button" class="btn btn-success">Cancelar</button>
						<button type="button" class="btn btn-success">Excluir</button>
	                </p>
					<ul class="nav navbar-top-links row-browser ">
		                <li class="dropdown">
		                    <a class="dropdown-toggle " data-toggle="dropdown" href="#">
		                        Relatorios <i class="fa fa-caret-down"></i>
		                    </a>
		                    <ul class="dropdown-menu dropdown-user">
		                        <li><a href="#">Saldos em Estoque</a>
		                        </li>
		                        <li><a href="#">Ponto de Pedido</a>
		                        </li>
								<li><a href="#">Movimentações</a>
		                        </li>
		                        <li class="divider"></li>
		                        <li><a href="login.html">Criar Relatorio</a>
		                        </li>
		                    </ul>
		                </li>
		            </ul>
					<ul class="nav navbar-top-links row-browser ">
		                <li class="dropdown">
		                    <a class="dropdown-toggle " data-toggle="dropdown" href="#">
		                        Outras Ações <i class="fa fa-caret-down"></i>
		                    </a>
		                    <ul class="dropdown-menu dropdown-user">
		                        <li><a href="#">Movimentar Produto</a>
		                        </li>
		                        <li><a href="#">Refaz Acumulados</a>
		                        </li>
								<li><a href="#">Refaz Preço Compra</a>
		                        </li>
		                    </ul>
		                </li>
		            </ul>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                	<div class="panel panel-default">
                        <div class="panel-body">
                            <ul class="nav nav-tabs">
                                <li class="active"><a href="#principal" data-toggle="tab">Informações Básicas</a>
                                </li>
                                <li><a href="#caracteristicas" data-toggle="tab">Caracteristicas do Produto</a>
                                </li>
                                <li><a href="#estoque" data-toggle="tab">Informações de Estoque</a>
                                </li>
                                <li><a href="#fiscal" data-toggle="tab">Informações Fiscais</a>
                                </li>
                            </ul>
                            <div class="tab-content panel-cad">
                                <div class="tab-pane fade in active" id="principal">
                                    <div class="row">
		                                <div class="col-lg-6">
		                                    <form role="form">
		                                        <div class="form-group">
		                                            <label>Código</label>
		                                            <input class="form-control">
		                                        </div>
												<div class="form-group">
		                                            <label>Descrição</label>
		                                            <input class="form-control">
		                                        </div>
		                                        <div class="form-group">
		                                            <label>Tipo</label>
		                                            <select class="form-control">
		                                                <option>Materia Prima</option>
		                                                <option>Uso e Consumo</option>
		                                                <option>Alugado</option>
		                                                <option>Sucata</option>
		                                                <option>Imobilizado</option>
		                                            </select>
		                                        </div>
		                                    </form>
		                                </div>
		                                <div class="col-lg-6">
		                                    <form role="form">
		                                        <div class="form-group input-group">
		                                        	<label>Grupo do Produto</label>
		                                            <input type="text" class="form-control">
		                                            <span class="input-group-btn">
		                                                <button class="btn btn-default" type="button" data-toggle="modal" data-target="#myModal"><i class="fa fa-search"></i>
		                                                </button>
		                                            </span>
		                                        </div>
		                                    </form>
		                                </div>
										<!-- Modal -->
			                            <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
			                                <div class="modal-dialog">
			                                    <div class="modal-content">
			                                        <div class="modal-header">
			                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			                                            <h4 class="modal-title" id="myModalLabel">Grupo de Produtos</h4>
			                                        </div>
			                                        <div class="modal-body">
			                                            <div class="panel panel-default">
									                        <div class="panel-body">
									                            <div class="table-responsive">
									                                <table class="table table-striped table-bordered table-hover">
									                                    <thead>
									                                        <tr>
									                                            <th>#</th>
									                                            <th>First Name</th>
									                                            <th>Last Name</th>
									                                            <th>Username</th>
									                                        </tr>
									                                    </thead>
									                                    <tbody>
									                                        <tr>
									                                            <td>1</td>
									                                            <td>Mark</td>
									                                            <td>Otto</td>
									                                            <td>@mdo</td>
									                                        </tr>
									                                        <tr>
									                                            <td>2</td>
									                                            <td>Jacob</td>
									                                            <td>Thornton</td>
									                                            <td>@fat</td>
									                                        </tr>
									                                        <tr>
									                                            <td>3</td>
									                                            <td>Larry</td>
									                                            <td>the Bird</td>
									                                            <td>@twitter</td>
									                                        </tr>
									                                    </tbody>
									                                </table>
									                            </div>
									                            <!-- /.table-responsive -->
									                        </div>
									                        <!-- /.panel-body -->
									                    </div>
			                                        </div>
			                                        <div class="modal-footer">
			                                        	<button type="button" class="btn btn-default" data-toggle="modal" data-target="#myModal2">Incluir</button>
														<a href="cadastro.php" target="_blank"><button type="button" class="btn btn-default" >Incluir2</button></a>
														<button type="button" class="btn btn-default" data-dismiss="#myModal">Atualizar</button>
			                                            <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
			                                            <button type="button" class="btn btn-success">Confirmar</button>
			                                        </div>
			                                    </div>
			                                </div>
										</div>
										<!-- Modal 2 -->
			                            <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
			                                <div class="modal-dialog">
			                                    <div class="modal-content">
			                                        <div class="modal-header">
			                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			                                            <h4 class="modal-title" id="myModalLabel">Grupo de Produtos</h4>
			                                        </div>
			                                        <div class="modal-body">
			                                            <div class="panel panel-default">
									                        <div class="panel-body">
									                            <div class="col-lg-12">
								                                    <form role="form">
								                                        <div class="form-group">
								                                            <label>Código do Grupo</label>
								                                            <input class="form-control">
								                                        </div>
																		<div class="form-group">
								                                            <label>Descrição</label>
								                                            <input class="form-control">
								                                        </div>
								                                    </form>
								                                </div>
									                        </div>
									                    </div>
			                                        </div>
			                                        <div class="modal-footer">
			                                            <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
			                                            <button type="button" class="btn btn-success">Confirmar</button>
			                                        </div>
			                                    </div>
			                                </div>
										</div>
		                            </div>
                                </div>
                                <div class="tab-pane fade" id="caracteristicas">
                            		<div class="col-lg-6">
	                                    <form role="form">
	                                        <div class="form-group">
	                                            <label>Cor</label>
	                                            <input class="form-control">
	                                        </div>
											<div class="form-group">
	                                            <label>Tamanho</label>
	                                            <input class="form-control">
	                                        </div>
	                                    </form>
	                                </div>
								</div>
                                <div class="tab-pane fade" id="estoque">
                                	<div class="col-lg-6">
	                                    <form role="form">
	                                        <div class="form-group">
	                                            <label>Saldo em Estoque</label>
	                                            <input class="form-control">
	                                        </div>
											<div class="form-group">
	                                            <label>Data da última compra</label>
	                                            <input class="form-control">
	                                        </div>
	                                    </form>
	                                </div>
								</div>
                                <div class="tab-pane fade" id="fiscal">
                                	<div class="col-lg-6">
	                                    <form role="form">
	                                        <div class="form-group">
	                                            <label>ALiquota</label>
	                                            <input class="form-control">
	                                        </div>
											<div class="form-group">
	                                            <label>ICMS</label>
	                                            <input class="form-control">
	                                        </div>
	                                    </form>
	                                </div>
								</div>
                            </div>
                        </div>
                        <!-- /.panel-body -->
                    </div>
                </div>
                <!-- /.col-lg-12 -->
            </div>
        </div>
        <!-- /#page-wrapper -->

    </div>
    <!-- /#wrapper -->

    <!-- jQuery -->
    <script src="../vendor/jquery/jquery.min.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="../vendor/bootstrap/js/bootstrap.min.js"></script>

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../vendor/metisMenu/metisMenu.min.js"></script>

    <!-- DataTables JavaScript -->
    <script src="../vendor/datatables/js/jquery.dataTables.min.js"></script>
    <script src="../vendor/datatables-plugins/dataTables.bootstrap.min.js"></script>
    <script src="../vendor/datatables-responsive/dataTables.responsive.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../dist/js/sb-admin-2.js"></script>

    <!-- Page-Level Demo Scripts - Tables - Use for reference -->
    <script>
    $(document).ready(function() {
        $('#dataTables-example').DataTable({
            responsive: true
        });
    });
    </script>

</body>

</html>
