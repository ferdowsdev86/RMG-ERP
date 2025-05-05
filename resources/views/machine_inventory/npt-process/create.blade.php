@extends('machine_inventory.layout')
@section('title', 'NPT Process')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <npt-process-form :units="{{json_encode($units)}}"
        :npt_process_library="{{json_encode($npt_process_library)}}"
        :default_unit_id="{{json_encode($default_unit_id)}}"
        :lines="{{json_encode($lines)}}"
         />
    </div>
</div>
@endsection


