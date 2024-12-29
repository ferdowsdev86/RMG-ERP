@extends('bill-tracking.layout')
@section('title', 'Bill Approval')
@push('css')
<style type="text/css">
    .form-card-details {
            max-height: calc(100vh - 30px); overflow-y: auto;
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
                    <a href="#">Bill Booking</a>
                </li>
                <li>
                    <a href="#">Bill Approval</a>
                </li>

            </ul>
        </div>
        <bill-approval  :attributes="{{ json_encode($data) }}" />

    </div>
</div>
@endsection
@push('js')
<script type="text/javascript">

    $(document).ready(function(){
        $('body').addClass('sidebar-main-menu');

        if (window.innerWidth < 768){
            console.log('mobile');

            // Hide the filters
            const filterForm = document.querySelectorAll('.filter-form-custom-container');
            filterForm.forEach(item => {
                item.style.display = 'none';
            })
            // Create a button for toggling the filter form
            const filterButton = document.createElement('button');
            filterButton.type = 'button';
            filterButton.className = 'btn btn-primary btn-sm ml-3';
            filterButton.innerHTML = '<i class="fa fa-filter"></i>Filter';
            filterButton.style.color = 'white';
            filterButton.addEventListener('click', () => {
                const filterForm = document.querySelectorAll('.filter-form-custom-container');
                    filterForm.forEach(item => {
                    item.style.display = item.style.display === 'none' ? 'block' : 'none';
                })
            });

            const buttonDiv = document.getElementById('filter-button-div');
            buttonDiv.appendChild(filterButton);
        }

    });
</script>
@endpush
