@extends('commercial.layout')
@section('title', 'Bank Acceptance Entry List')

@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            @include('inc/message')
            <bank-acceptance-entry :payment_due_date_approver="{{ json_encode($payment_due_date_approver) }}"/>
        </div>
    </div><!--main-content-->
@endsection


@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>
@endpush