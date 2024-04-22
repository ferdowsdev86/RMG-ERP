@extends('production.layout')
@section('title', 'Bundle Cut')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Production</a>
                    </li>
                    <li class="active">Bundle Cut</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <bundle-cut />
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
