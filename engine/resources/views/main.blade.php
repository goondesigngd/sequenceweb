<!DOCTYPE html>
<html lang="en">
	<head>
		@include("partials.meta")
	</head>

	<body>

		<div id="wrapper">

			@include("partials.nav")

			@yield("content")
			
			

		</div>

		<!-- jQuery -->
		<script src="{{asset('vendor/jquery/jquery.min.js')}}{{query_string_version()}}"></script>

		<!-- Bootstrap Core JavaScript -->
		<script src="{{asset('vendor/bootstrap/js/bootstrap.min.js')}}{{query_string_version()}}"></script>

		<!-- Metis Menu Plugin JavaScript -->
		<script src="{{asset('vendor/metisMenu/metisMenu.min.js')}}{{query_string_version()}}"></script>

		<!-- Custom Theme JavaScript -->
		<script src="{{asset('dist/js/sb-admin-2.js')}}{{query_string_version()}}"></script>

		<script src="{{asset('js/jquery.mask.min.js')}}{{query_string_version()}}"></script>

		<script src="{{asset('js/mask-sw.js')}}{{query_string_version()}}"></script>

		<script src="{{asset('js/jquery.countdown.js')}}{{query_string_version()}}"></script>

		<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
		<script>
			// tooltip demo
			$('.tooltip-demo').tooltip({
				selector : "[data-toggle=tooltip]",
				container : "body",
				placement : "auto"
			});
			// popover demo
			$("[data-toggle=popover]").popover();
			var Loading = {
				show : function(container) {
					var html = '<img src="{{asset('img/loading_icon.gif')}}" width="100px" />';
					$(container).hide().html(html).fadeIn('slow');
				}
			}

		</script>

		<script>
			$(document).ready(function() {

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