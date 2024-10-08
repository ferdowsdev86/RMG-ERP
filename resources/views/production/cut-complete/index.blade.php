@extends('production.layout')
@section('title', 'Cut Complete')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Production</a>
                    </li>
                    <li class="active">Cut Complete</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <cut-complete :attributes="{{ json_encode($data) }}" />
        </div>
    </div><!--main-content-->
@endsection

@push('js')
<script type="text/javascript">
    // $(document).ready(function(){
    //     $('body').addClass('sidebar-main');
    // });
</script>
@endpush
