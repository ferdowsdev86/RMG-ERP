@extends('production.layout')
@section('title', 'Create Requisition')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Production</a>
                </li>
                <li>
                    <a href="#">FOC Requisition</a>
                </li>
                <li class="active"> Create</li>
                <!-- <li class="top-nav-btn">
                    <a href="{{ url('/store_inventory/store-issue')}}" class="btn view no-padding" data-toggle="tooltip" data-placement="top" title="" data-original-title="Store Issue List">
                        <i class="las la-list"></i>
                    </a>
                </li> -->
            </ul>
        </div>
        <div class="page-content">
            <foc-requisition-create :attributes="{{ json_encode($data)}}"></foc-requisition-create>
            {{-- <focrequisitionlists :attributes="{{ json_encode($data)}}"></focrequisitionlists> --}}


        </div><!-- /.page-content -->
    </div>
</div>

@push('js')
    <script type="text/javascript">
        $(document).on('keypress', function(e) {
            var that = document.activeElement;
            if( e.which == 13 ) {
                if($(document.activeElement).attr('type') == 'submit'){
                    return true;
                }else{
                    e.preventDefault();
                }
            }
        });
        $(document).on('keyup', 'input, select', function(e) {
          if (e.which == 39) { // right arrow
            $(this).closest('td').next().find('input, select').focus().select();
          } else if (e.which == 37) { // left arrow
            $(this).closest('td').prev().find('input, select').focus().select();
          } else if (e.which == 40) { // down arrow
            $(this).closest('tr').next().find('td:eq(' + $(this).closest('td').index() + ')').find('input').focus().select();
          } else if (e.which == 38) { // up arrow
            $(this).closest('tr').prev().find('td:eq(' + $(this).closest('td').index() + ')').find('input').focus().select();
          }
        });
    </script>
@endpush
@endsection
@section('nav-content')
<div class="ml-5 nav-item">
    <roll-details></roll-details>
 </div>
@endsection
