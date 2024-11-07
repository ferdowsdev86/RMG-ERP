@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')

@endsection
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        @include('inc/message')
        <cheque-register :attributes="{{ json_encode($data) }}"  />
    </div>
</div>
@endsection

@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>
@endpush
