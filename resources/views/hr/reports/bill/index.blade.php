@extends('hr.layout')
@section('title', 'Bill')

@section('main-content')
@push('css')

@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Human Resource</a>
                </li>
                <li>
                    <a href="#">Reports</a>
                </li>
                <li class="active"> Bill Info</li>
            </ul>
        </div>
        @php
          $data['unitList'] = unit_by_id()->chunk(3);
          $data['units'] = array_keys(unit_by_id()->toArray());
          $data['locationList'] = location_by_id()->chunk(3);
          $data['locations'] = array_keys(location_by_id()->toArray());
          $data['areaList'] = area_by_id();
          $data['departmentList'] = department_by_id();
          $data['designationList'] = designation_by_id();
          $data['sectionList'] = section_by_id();
          $data['subSectionList'] = subSection_by_id();
          $data['floorList'] = floor_by_id();
          $data['lineList'] = line_by_id();
        @endphp
        <div class="page-content"> 
            <div class="row">
                <div class="col">
                  <bill-announce :data="{{ json_encode($data) }}"></bill-announce>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>
{{-- modal employee salary --}}
 
@endsection