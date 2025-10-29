<!DOCTYPE html>
<html lang="en">

	<head>

		@include("partials.meta")

	</head>

	<body>

		<div id="wrapper">

			@include("partials.nav-admin")

			@yield("content")

			@include("partials.footer")

		</div>

		<!-- jQuery -->
		<script src="{{asset('vendor/jquery/jquery.min.js')}}{{query_string_version()}}"></script>

		<!-- Bootstrap Core JavaScript -->
		<script src="{{asset('vendor/bootstrap/js/bootstrap.min.js')}}{{query_string_version()}}"></script>

		<!-- Metis Menu Plugin JavaScript -->
		<script src="{{asset('vendor/metisMenu/metisMenu.min.js')}}{{query_string_version()}}"></script>

		<!-- DataTables JavaScript -->
		<script src="{{asset('vendor/datatables/js/jquery.dataTables.min.js')}}{{query_string_version()}}"></script>
		<script src="{{asset('vendor/datatables-plugins/dataTables.bootstrap.min.js')}}{{query_string_version()}}"></script>
		<script src="{{asset('vendor/datatables-responsive/dataTables.responsive.js')}}{{query_string_version()}}"></script>

		<!-- Custom Theme JavaScript -->
		<script src="{{asset('dist/js/sb-admin-2.js')}}{{query_string_version()}}"></script>

		<!-- DataTables JavaScript -->
		<script src="{{asset('vendor/datatables/js/jquery.dataTables.min.js')}}{{query_string_version()}}"></script>
		<script src="{{asset('vendor/datatables-plugins/dataTables.bootstrap.min.js')}}{{query_string_version()}}"></script>
		<script src="{{asset('vendor/datatables-responsive/dataTables.responsive.js')}}{{query_string_version()}}"></script>

		<!-- Morris Charts JavaScript -->
		<script src="{{asset('vendor/raphael/raphael.min.js')}}{{query_string_version()}}"></script>
		<script src="{{asset('vendor/morrisjs/morris.min.js')}}{{query_string_version()}}"></script>
		<script src="{{asset('data/morris-data.js')}}"></script>

		<!-- Custom Theme JavaScript -->
		<script src="{{asset('dist/js/sb-admin-2.js')}}{{query_string_version()}}"></script>

		<!-- Dragdrop functions -->
		<script src="{{asset('dropzone/dropzone.js')}}{{query_string_version()}}"></script>

		<script src="{{asset('js/jquery.mask.min.js')}}{{query_string_version()}}"></script>

		<script src="{{asset('js/mask-sw.js')}}{{query_string_version()}}"></script>

		<script>
			// tooltip demo
			$('.tooltip-demo').tooltip({
				selector : "[data-toggle=tooltip]",
				container : "body",
				placement: "auto"
			});
			// popover demo
			$("[data-toggle=popover]").popover();

			var Loading = {
				show : function(container) {
					var html = '<img src="{{asset('img/loading_icon.gif')}}" width="100px" />';
					$(container).hide().html(html).fadeIn('slow');

				}
			}

			function setImgCapa($id) {
				//alert("{{url('admin/image-capa/')}}"+$id);
				AjaxSender.request("{{url('admin/image-capa/')}}" + $id, function(data) {
					callbackCapaimages(data);
				});
			}

			function trashImg($id) {
				//alert("{{url('admin/image-delete/')}}"+$id);
				AjaxSender.request("{{url('admin/image-delete/')}}" + $id, function(data) {
					callbackTashImg(data);
				});
			}

		</script>

		<script>
			$(document).ready(function() {

				$('#dataTables-main').DataTable({
					responsive : true
				});

				function init() {
					if ( typeof createComplete === 'function') {
						createComplete();
					}
				}

				init();

			});
		</script>

	</body>

</html>
