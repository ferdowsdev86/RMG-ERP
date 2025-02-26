@extends('general_setting.layout')
@section('title', 'Import & Export Weight Report')
@push('css')

@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <import-export-weight-report :units="{{ json_encode($units) }}" :default_unit="{{json_encode($default_unit_id)}}" />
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
