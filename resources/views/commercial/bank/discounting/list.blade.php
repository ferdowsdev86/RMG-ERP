@extends('commercial.layout')
@section('title', 'Discounting Payment Planning')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Commercial</a>
                    </li>
                    <li>
                        <a href="#">Bank</a>
                    </li>
                    <li>
                        <a href="#">Discounting/RF</a>
                    </li>
                    <li class="active">List</li>
                </ul>
            </div>
            @include('inc/message')
            <discounting-payment-planning-list :attributes="{{ json_encode($data) }}" />
        </div>
    </div>
    <!--main-content-->
@endsection

@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>
@endpush

