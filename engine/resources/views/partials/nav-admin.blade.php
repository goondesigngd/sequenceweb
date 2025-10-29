<!-- Navigation -->
<nav class="navbar navbar-default navbar-static-top" role="navigation" style="margin-bottom: 0">
	<div class="navbar-header">
		<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
			<span class="sr-only">Toggle navigation</span>
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
		</button>
		<a class="navbar-brand" href="{{url('admin/dashboard')}}"><img src="{{asset('img/logo.png')}}{{query_string_version()}}" style="width:100px;" alt="{{info_sytem()}}"/></a>
	</div>
	<div class="nav_company">
		{{get_session_login('razao')}}
		{{get_session_login('codlojamain')}}
	</div>
	<!-- /.navbar-header -->

	<ul class="nav navbar-top-links navbar-right">
		<li class="dropdown">
			<a class="dropdown-toggle white-icons" data-toggle="dropdown" href="#">
				<i class="fa fa-envelope fa-fw"></i> <i class="fa fa-caret-down"></i>
			</a>
			<ul class="dropdown-menu dropdown-messages">

				<li>
					<a href="#">
					<div>
						<strong>...</strong>
						<span class="pull-right text-muted"> <em>Hoje</em> </span>
					</div>
					<div>
						...
					</div> </a>
				</li>

				<li class="divider"></li>
				<li>
					<a class="text-center" href="#"> <strong>Read All Messages</strong> <i class="fa fa-angle-right"></i> </a>
				</li>
			</ul>
			<!-- /.dropdown-messages -->
		</li>

		<li class="dropdown">
			<a class="dropdown-toggle white-icons" data-toggle="dropdown" href="#">
				<i class="fa fa-user fa-fw"></i> <i class="fa fa-caret-down"></i>
			</a>
			<ul class="dropdown-menu dropdown-user">
				<!-- <li>
				<a href="#"><i class="fa fa-user fa-fw"></i> User Profile</a>
				</li>
				<li>
				<a href="#"><i class="fa fa-gear fa-fw"></i> Settings</a>
				</li> -->
				<li class="divider"></li>
				<li>
					<a href="{{get_route('logout')}}"><i class="fa fa-sign-out fa-fw"></i> Logout</a>
				</li>
			</ul>
			<!-- /.dropdown-user -->
		</li>
		<!-- /.dropdown -->
	</ul>
	<!-- /.navbar-top-links -->

	<div class="navbar-default sidebar" role="navigation">
		<div class="sidebar-nav navbar-collapse">
			<ul class="nav" id="side-menu">

				<!-- <li>
				<a href="#"><i class="fa fa-envelope fa-fw"></i> E-mails<span class="fa arrow"></span></a>
				<ul class="nav nav-second-level">

				<li>
				<a href="{{url('admin/emails')}}">Lista</a>
				</li>

				</ul>
				</li> -->
				<!-- <li>
				<a href="#"><i class="fa fa-pencil-square-o fa-fw"></i> Publicacoes<span class="fa arrow"></span></a>
				<ul class="nav nav-second-level">

				<li>
				<a href="{{url('admin/publicacoes')}}">Lista</a>
				</li>

				<li>
				<a href="{{url('admin/categoriaspublicacoes')}}">Categorias de publicaç&otilde;es</a>
				</li>

				</ul>
				</li> -->

				<li>
					<a href="#"><i class="fa fa-bullhorn  fa-fw"></i> Eventos<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level">

						<li>
							<a href="{{url('admin/eventos')}}">Lista</a>
						</li>

					</ul>
				</li>

				<li>
					<a href="#"><i class="fa fa-table fa-fw"></i> Tabelas Genéricas<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level">

						<li>
							<a href="{{url('admin/tabelasgenericas')}}">Lista</a>
						</li>

					</ul>
				</li>

			</ul>
		</div>
		<!-- /.sidebar-collapse -->
	</div>
	<!-- /.navbar-static-side -->
</nav>

<!-- /.Navigation -->
