@extends('store_inventory.layout')
@section('title', 'Fabric Inspection')
@push('css')

@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Inspection</a>
                </li>
                <li>
                    <a href="#">Fabric Inspection</a>
                </li>
                <li>
                    <a href="/store_inventory/inspection/shade-shrinkages">Shade Shrinkage</a>
                </li>
                <li>
                    <a href="#">Create</a>
                </li>

            </ul>
        </div>

        <shade-shrinkage-create :attributes="{{ json_encode($data) }}" />
    </div>
</div>
@push('js')


@endpush
@endsection
