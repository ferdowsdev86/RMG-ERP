@extends('commercial.layout')
@section('title', 'Commercial Dashboard')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="col-sm-12">
            <div class="panel panel-success h-min-400">
                <div class="panel-body">
                    <commercial-dashboard :permission="{{json_encode($data['permission'])}}" />
                </div>
            </div>
        </div>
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

