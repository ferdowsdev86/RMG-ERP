@extends('general_setting.layout')
@section('title', 'Fabric Saved/Excess Report')
@push('css')

@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <fabric-saved-excess-report  :units="{{ json_encode($units) }}"
        :default_unit="{{json_encode($default_unit_id)}}"
        :buyers="{{json_encode($buyers)}}"
        :input="{{ json_encode($input) }}"
        :type="{{ json_encode($type) }}"
         />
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
