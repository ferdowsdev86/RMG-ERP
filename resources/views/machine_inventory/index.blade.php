
@extends('layouts.commercial.master')
@push('css')
<style type="text/css">
	input[type=text], td input[type=text], input[type=number], input[type=float], .datepicker, .select2-selection{height:auto !important;}
	input[type=date] {height: 28px !important; }

	input[readonly] {background-color: #dedede !important;}

	label{
		padding-top: 0 !important;
	}
	select{
		height: 28px !important;
	}
</style>
@endpush

@section('title', 'COMMERCIAL')

@section('main-container')
	@include('commercial.top_navbar')
	<div class="main-container ace-save-state" id="main-container">
	    <script type="text/javascript">
	        try {
	            ace.settings.loadState('main-container')
	        } catch (e) {}
	    </script>
	    <div id="sidebar" class="sidebar responsive ace-save-state">
		@include('commercial.menu')
		</div>
		@yield('content')
@endsection

