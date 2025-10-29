<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{get_from_array($meta,'title')}}</title>
<meta name="description" content="{{get_from_array($meta,'description')}}" />
<meta name="keywords" content="{{get_from_array($meta,'keywords')}}" />
<meta name="author" content="{{get_from_array($meta,'author')}}" />
<meta name="revisit-after" content="1 Days" />
<meta name="robots" content="all" />
<meta name="language" content="pt-br" />
<meta name="classification" content="Internet" />

<meta property="og:title" content="{{get_from_array($meta,'title')}}" />
<meta property="og:url" content="{{get_from_array($meta,'url')}}" />
<meta property="og:type" content="website" />
<meta property="og:site_name" content="{{get_from_array($meta,'site_name')}}" />
<meta property="og:description" content="{{get_from_array($meta,'description')}}" />
<meta property="fbs:app_id" content=""/>

@for($i = 0 ; $i < count(get_from_array($meta,'imgs')) ; $i++)
<meta property="og:image" content="{{get_from_array($meta[0]['imgs'],'src',$i)}}" />
@endfor

<meta name="twitter:card" content="summary">
<meta name="twitter:url" content="{{get_from_array($meta,'url')}}">
<meta name="twitter:title" content="{{get_from_array($meta,'title')}}">
<meta name="twitter:description" content="{{get_from_array($meta,'description')}}">

@for($i = 0 ; $i < count(get_from_array($meta,'imgs')) ; $i++)
<meta name="twitter:image" content="{{get_from_array($meta[0]['imgs'],'src',$i)}}" />
@endfor

<link rel="canonical" href="{{get_from_array($meta,'url')}}" />

@for($i = 0 ; $i < count(get_from_array($meta,'imgs')) ; $i++)
<meta property="image_src" href="{{get_from_array($meta[0]['imgs'],'src',$i)}}" />
@endfor

<!--[if lt IE 10]>
<div class="veryold">
<h1>Ops! Seu navegador é muito antigo.</h1>
<h2>Para você obter uma experiência melhor na internet atualize seu navegador.</h2>
<a href="https://www.google.com.br/chrome/browser/desktop/">Atualizar agora</a>
</div>
<![endif] -->

<!--[if IE]>
<link rel="shortcut icon" href="{{asset('img/favicon/favicon.ico')}}{{query_string_version()}}" >
<link rel="icon" type="image/gif" href="{{asset('img/favicon/favicon.gif')}}{{query_string_version()}}" >
<![endif]-->

<link rel="icon" href="{{asset('img/favicon/favicon.png')}}{{query_string_version()}}">

<!-- Bootstrap Core CSS -->
<link href="{{asset('vendor/bootstrap/css/bootstrap.min.css')}}{{query_string_version()}}" rel="stylesheet">

<!-- MetisMenu CSS -->
<link href="{{asset('vendor/metisMenu/metisMenu.min.css')}}{{query_string_version()}}" rel="stylesheet">

<!-- DataTables CSS -->
<link href="{{asset('vendor/datatables-plugins/dataTables.bootstrap.css')}}{{query_string_version()}}" rel="stylesheet">

<!-- DataTables Responsive CSS -->
<link href="{{asset('vendor/datatables-responsive/dataTables.responsive.css')}}{{query_string_version()}}" rel="stylesheet">

<!-- Custom CSS -->
<link href="{{asset('dist/css/sb-admin-2.css')}}{{query_string_version()}}" rel="stylesheet">

<!-- Morris Charts CSS -->
<link href="{{asset('vendor/morrisjs/morris.css')}}{{query_string_version()}}" rel="stylesheet">

<!-- Custom Fonts -->
<link href="{{asset('vendor/font-awesome/css/font-awesome.min.css')}}{{query_string_version()}}" rel="stylesheet" type="text/css">

<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
<!--[if lt IE 9]>
<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->

<style>
	.inative_row {
		text-decoration: line-through;
	}

	.required:after {
		content: "*";
		color: red;
		/*padding-left: 1%;*/
	}

</style>
