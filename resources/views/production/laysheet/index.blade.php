@extends('production.layout')
@section('title', 'Laysheet')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Production</a>
                    </li>
                    <li class="active">Laysheet</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <laysheet :attributes="{{ json_encode($data) }}" />
        </div>
    </div><!--main-content-->
@endsection

@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').removeClass('sidebar-main');
    });
</script>
@endpush
