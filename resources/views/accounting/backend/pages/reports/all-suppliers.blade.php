@extends('accounting.backend.layouts.master-layout')
@section('title', 'Supplier List')

@push('css')
<style type="text/css">
.form-card-details {
    max-height: calc(100vh - 30px); overflow-y: auto;
}
.bg-aliceblue{
    background: aliceblue;
}
.bg-lightblue{
    background: lightblue;
}
.double-underline{
    text-decoration-line: underline;
    text-decoration-style: double;
}
</style>
<link href="{{ asset('css/vuetify.min.css') }}" rel="stylesheet">
@endpush

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Finance</a>
                </li>
                <li>
                    <a href="#"> All Suppliers</a>
                </li>
            </ul>
        </div>
        <div class="page-content">
            <div class="row">
                <div class="col-md-12">                    
                    <div class="card card-info mt-2 p-2">
                        <div class="card-header">
                            <h3 class="card-title">Supplier List</h3>
                            <div class="card-tools">
                                <button class="btn btn-sm btn-primary text-white" type="button" id="html2excel">
                                    <i class="lar la-file-excel"></i>&nbsp;Excel
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered" id="dataTable">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Name</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $sl = 1;@endphp
                                    @foreach($qry as $ftc)
                                    <tr>
                                        <td class="text-center">{{ $sl++ }}</td>
                                        <td>{{ $ftc['name'] }}</td>
                                        <td>{{ $ftc['supplier_type'] }}</td>
                                        <td class="text-center">
                                        @if($ftc['status'] == 1 || $ftc['status'] == 'A')
                                            Active
                                        @else 
                                            Not Active 
                                        @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>    
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
<script>
function html_table_to_excel(type){
    var data = document.getElementById('dataTable');
    var file = XLSX.utils.table_to_book(data, {sheet: "sheet1"});
    XLSX.write(file, { bookType: type, bookSST: true, type: 'base64' });
    XLSX.writeFile(file, 'supplier-list.' + type);
}

const export_button = document.getElementById('html2excel');

export_button.addEventListener('click', () =>  {
    html_table_to_excel('xlsx');
});
</script>
@endpush