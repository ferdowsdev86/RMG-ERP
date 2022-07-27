@extends('merch.layout')
@section('title', 'Merchandising Dashboard')
@push('css')
    <style>
        .dashboard-iframe iframe{
            width: 100%;
            height: calc(100vh - 200px);;
        }
        .statusBar{display: none;}
        .logoBar{display: none;}
    </style>
@endpush
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="col-sm-12">
                <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                    <ul class="breadcrumb">
                        <li>
                            <i class="ace-icon fa fa-home home-icon"></i>
                            <a href="#">Merchandising</a>
                        </li>
                        
                        <li class="active">Dashboard</li>
                    </ul><!-- /.breadcrumb -->
         
                </div>

                <div class="panel panel-success h-min-400">
                    <div class="panel-body">
                        <div class="dashboard-iframe">
                            {{-- <merch-bi-dashboard></merch-bi-dashboard> --}}
                            {{-- <iframe title="Sales and Marketing Sample PBIX" src="https://app.powerbi.com/reportEmbed?reportId=ee43b5dc-6fad-432d-ac20-2f275e1c0436&appId=5217db29-d6ba-4334-8b8b-88021871f162&autoAuth=true&ctid=c5fb4e14-a3ea-4e76-88f2-24172430ecee&config=eyJjbHVzdGVyVXJsIjoiaHR0cHM6Ly93YWJpLWVhc3QtYXNpYS1iLXByaW1hcnktcmVkaXJlY3QuYW5hbHlzaXMud2luZG93cy5uZXQvIn0%3D" frameborder="0" allowFullScreen="true"></iframe> --}}
                            <iframe title="ORDER VS EXPORT - Page 1" width="600" height="373.5" src="https://app.powerbi.com/view?r=eyJrIjoiMGE5ZDdiYzYtNWM0Zi00YjU2LTg1ZTItZDY5MmRiZTNkYzBlIiwidCI6ImM1ZmI0ZTE0LWEzZWEtNGU3Ni04OGYyLTI0MTcyNDMwZWNlZSIsImMiOjEwfQ%3D%3D" frameborder="0" allowFullScreen="true"></iframe>
                        </div> 
                    </div>
                </div>
            </div>
        </div>
    </div>
   @push('js')
      
   @endpush 
@endsection