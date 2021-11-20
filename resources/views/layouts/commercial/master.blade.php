<!DOCTYPE html>
<html lang="en">
	<head>
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
		<meta charset="utf-8" />
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
		<meta name="csrf-token" content="{{ csrf_token() }}">
		<title>@yield('title') - MBM</title>
		<link rel="icon" href="{{ asset('assets/commercial/images/logo/mbm.png') }}" type="image/png" sizes="32x32"/>

		<meta name="description" content="overview &amp; stats" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
		<meta name="csrf-token" content="{{ csrf_token() }}">

		<link rel="stylesheet" href="{{ asset('assets/commercial/css/colorbox.min.css') }}" />
		<link href="{{ asset('css/commercial/jquery.growl.css')}}" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="{{ asset('assets/commercial/css/bootstrap.min.css') }}" />
		<link rel="stylesheet" href="{{ asset('assets/commercial/css/fonts.googleapis.com.css') }}" />
		<link rel="stylesheet" href="{{ asset('assets/commercial/font-awesome/4.5.0/css/font-awesome.min.css') }}" />


		{{-- Label text align left --}}
		<style type="text/css">
			.form-horizontal .control-label {text-align: left; margin-bottom: 0; padding-top: 7px;}
		</style>

		<link rel="stylesheet" href="{{ asset('assets/commercial/css/jquery-ui.min.css') }}" />
		<!-- Datepicker Css -->
		<link rel="stylesheet" href="{{ asset('assets/commercial/css/bootstrap-datetimepicker.min.css') }}" />
		<!-- Select2 Css -->
		<link rel="stylesheet" href="{{ asset('assets/commercial/css/select2.min.css') }}" />

		<!-- Datatable Css -->
		<link rel="stylesheet" href="{{ asset('assets/commercial/css/dataTables.min.css') }}" />

		<link rel="stylesheet" href="{{ asset('assets/commercial/css/editor.dataTables.min.css') }}" />

		<!-- Theme Css -->
		<link rel="stylesheet" href="{{ asset('assets/commercial/css/ace.min.css') }}" class="ace-main-stylesheet" id="main-ace-style" />
		<link rel="stylesheet" href="{{ asset('assets/commercial/css/ace-skins.min.css') }}" />
		<link rel="stylesheet" href="{{ asset('assets/commercial/css/ace-rtl.min.css') }}" />


		@stack('css')
		<!-- xinnah Common Css -->
		<link rel="stylesheet" href="{{ asset('assets/commercial/xinnah/css/style.css') }}" />
		<!-- Common Css -->
		<link rel="stylesheet" href="{{ asset('assets/commercial/css/custom.css') }}" />
		<link rel="stylesheet" href="{{ asset('assets/commercial/css/responsive.css') }}" />
		<link rel="stylesheet" href="{{ asset('assets/commercial/css/responsive2.css') }}" />
		<link href="{{ asset('assets/commercial/css/bootstrap-datepicker.min.css')}}" rel="stylesheet"/>
		<link href="{{ asset('assets/commercial/css/toastr.min.css')}}" rel="stylesheet"/>
		<link href="{{ asset('assets/commercial/css/sweetalert.min.css')}}" rel="stylesheet"/>
		
		<script src="{{ asset('assets/commercial/js/jquery-2.1.4.min.js') }}"></script>
		<script src="{{ asset('assets/commercial/js/ace-extra.min.js') }}"></script>
		<script src="{{ asset('js/commercial/jquery.growl.js')}}" type="text/javascript"></script>

		<script>
			function ajaxLoad(filename, content) {
				content = typeof content !== 'undefined' ? content : 'content';
				$('.loading').show();
				$.ajax({
					type: "GET",
					url: filename,
					contentType: false,
					success: function (data) {
						$("#" + content).html(data);
						$('.loading').hide();
					},
					error: function (xhr, status, error) {
						alert(xhr.responseText);
					}
				});
			}
		</script>

	</head>

	<body class="skin-1">
		<div class="main-container">
			<input type="hidden" name="url" value="{{ URL::to('/') }}">
			@yield('main-container')
			@include('footer')
		</div>


		<a href="#" id="btn-scroll-up" class="btn-scroll-up btn btn-sm btn-inverse">
			<i class="ace-icon fa fa-angle-double-up icon-only bigger-110"></i>
		</a>
		<script type="text/javascript">
			if('ontouchstart' in document.documentElement) document.write("<script src='assets/commercial/js/jquery.mobile.custom.min.js'>"+"<"+"/script>");
		</script>
		<!-- Jquery Ui Js-->
		<script src="{{ asset('assets/commercial/js/jquery-ui.min.js') }}"></script>
		<script src="{{ asset('assets/commercial/js/jquery-ui.custom.min.js') }}"></script>
		{{-- bootstrap js --}}
		<script src="{{ asset('assets/commercial/js/bootstrap.min.js') }}"></script>

		<!-- Select2 Js -->
		<script src="{{ asset('assets/commercial/js/select2.min.js') }}"></script>

		<!-- Datatables Js -->
		<script src="{{ asset('assets/commercial/js/dataTables.min.js') }}"></script>

		<!-- Form Validation -->
		<script src="{{ asset('assets/commercial/js/jquery.form-validator.min.js') }}"></script>

		<!-- Pie Chart -->
	    <script src="{{ asset('assets/commercial/js/jquery.easypiechart.min.js') }}"></script>
	    <script src="{{ asset('assets/commercial/js/jquery.sparkline.index.min.js') }}"></script>
	    <script src="{{ asset('assets/commercial/js/jquery.flot.min.js') }}"></script>
	    <script src="{{ asset('assets/commercial/js/jquery.flot.pie.min.js') }}"></script>
	    <script src="{{ asset('assets/commercial/js/jquery.flot.resize.min.js') }}"></script>

		<!-- Typeahead Js -->
		<script src="{{ asset('assets/commercial/js/bootstrap3-typeahead.min.js') }}"></script>

		<!-- Tag Input -->
		<script src="{{ asset('assets/commercial/js/bootstrap-tag.min.js') }}"></script>

		<!-- Tinymce Js by khirat -->
		<script src="{{ asset('assets/commercial/js/tinymce/tinymce.min.js') }}"></script>

		<!-- Date Time Picker Js-->
		<script src="{{ asset('assets/commercial/js/moment.min.js') }}"></script>
		<script src="{{ asset('assets/commercial/js/bootstrap-datetimepicker.min.js') }}"></script>

		<!-- Ace Default -->
		<script src="{{ asset('assets/commercial/js/ace-elements.min.js') }}"></script>
		<script src="{{ asset('assets/commercial/js/ace.min.js') }}"></script>


		<script src="{{ asset('assets/commercial/js/dataTables.cellEdit.js') }}"></script>
		<script src="{{ asset('assets/commercial/js/sweet-alert.min.js') }}"></script>
		<script src="{{ asset('assets/commercial/js/toastr.min.js') }}"></script>
		<script src="{{ asset('assets/commercial/js/bootstrap-datepicker.js') }}"></script>
		
		<!-- <script src="https://cdn.datatables.net/plug-ins/1.10.20/filtering/type-based/accent-neutralise.js"></script> -->

		<script>
			var loaderPath = "{{asset('assets/commercial/xinnah/img/loader-cycle.gif')}}";
	    var url = $('input[name="url"]').val();
		</script>
		<script>
			$(function () {
			    $("[rel='tooltip']").tooltip();
			    $('[data-toggle="popover"]').popover();
		  	});
		</script>
		<script>
			// $(document).ready(function () {

		 //      $('input').keyup(function (e) {
		 //        if (e.which == 39) { // right arrow
		 //          $(this).closest('td').next().find('input').focus();

		 //        } else if (e.which == 37) { // left arrow
		 //          $(this).closest('td').prev().find('input').focus();

		 //        } else if (e.which == 40) { // down arrow
		 //          $(this).closest('tr').next().find('td:eq(' + $(this).closest('td').index() + ')').find('input').focus();

		 //        } else if (e.which == 38) { // up arrow
		 //          $(this).closest('tr').prev().find('td:eq(' + $(this).closest('td').index() + ')').find('input').focus();
		 //        }
		 //      });


		 //    });
		</script>
		<!-- Custom Js -->
		<script src="{{ asset('assets/commercial/js/custom.js') }}"></script>
		@stack('js')
	</body>
</html>
