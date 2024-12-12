@extends('general_setting.layout')
@section('title', 'Fabric Dashboard')
@push('css')

@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <fabric-dashbaord  :attributes="{{ json_encode($data) }}" />
    </div>
</div>
@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main-menu');
    });
</script>
@endpush
@endsection
