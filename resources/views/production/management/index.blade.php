@extends('production.layout')
@section('title', 'Search')
@push('css')
<style type="text/css">
body {
    font-family: Poppins, sans-serif;
        }
    .single-employee-search {
      margin-top: 82px !important;
    }
    .view:hover, .view:hover{
      color: #ccc !important;

    }
    .view i{
      font-size: 25px;
      border: 1px solid #000;
      border-radius: 3px;
      padding: 0px 3px;
    }
    .view.active i{
      background: linear-gradient(to right,#0db5c8 0,#089bab 100%);
      color: #fff;
      border-color: #089bab;
    }
    .iq-card .iq-card-header {
      margin-bottom: 10px;
      padding: 15px 15px;
      padding-bottom: 8px;
    }
    #right_modal_lg .table-responsive{
        display: initial !important;
    }
    #right_modal_lg .table-title{
        display: none;
    }
    .generate-drawer{
        color:#089bab !important;
        font-weight: bold;
    }
    .cursor-pointer{
        cursor: pointer;
    }
    .lib-roster-holiday {
        background-color: #09b0ff !important;
    }
    .report-header-items {
        width: 32%;
        padding: 0 0.5%;

    }
    .report-header{display: flex; flex-wrap: wrap;}
    .report-header-items span {
        display: inline-block;
        width: 60%;
    }
    .report-header-items b {width: 38%;display: inline-block;position: relative;}
    .report-header {
        display: flex;
        flex-wrap: wrap;
        border: 1px solid #a5a5a5;
        padding: 5px;
        margin-top: 20px;
        margin-bottom: 20px;
    }
    .report-header-items b::after {
        content: ':';
        position: absolute;
        top: 0;
        right: 0;
    }
    .table thead th {
        vertical-align: inherit;
    }
    .top-header{
        position: sticky;
        top: 0;
        background: white;
    }
    .sub-header{
        position: sticky;
        top: 30px;
    }
    .sticky-footer{
        position: sticky;
        bottom: 0;
    }
    .sticky-sub-header{
        position: sticky;
        top: 30px;
    }
</style>

@endpush
@push('js')
<script type="text/javascript">
$(document).ready(function(){
    if(window.innerWidth < 768){
        console.log('mobile');

        // // Rearrange the menu items
        // const menuItems = document.querySelectorAll('.cusotm-tabs-mobile');
        // menuItems.forEach(item => {
        //     const LiItems = item.querySelectorAll('li');
        //     LiItems.forEach(LiItem => {
        //         LiItem.style.width = '100%';
        //         LiItem.style.marginRight = '0px';
        //     });
        // });

        // const filterItems = document.querySelectorAll('.filter-items-mobile');
        // filterItems.forEach(item => {
        //     item.removeAttribute('style');
            
        //     const eachColumns = item.querySelectorAll('.col');
        //     eachColumns.forEach(column => {
        //         column.style.minWidth = '100%';
        //         // Hide the forms 
        //         if (!column.querySelector('.custom-btn-mobile'))
        //         {
        //             column.style.display = 'none';
        //         }
        //     })
        //     item.querySelector('.custom-btn-mobile').style.minWidth = '100%';
        // });

        // // Create a button for toggling the filter form
        // const filterButton = document.createElement('button');
        // filterButton.type = 'button';
        // filterButton.className = 'btn btn-primary';
        // filterButton.innerHTML = '<i class="fa fa-filter"></i>Filter';
        // filterButton.addEventListener('click', () => {
        //     const filterItems = document.querySelectorAll('.filter-items-mobile');
        //     filterItems.forEach(item => {
        //         const eachColumns = item.querySelectorAll('.col');
        //         eachColumns.forEach(column => {
        //             if (!column.querySelector('.custom-btn-mobile'))
        //             {
        //                 column.style.display = column.style.display === 'none' ? 'block' : 'none';
        //             }
        //         })
        //     });
        // });

        // const buttonDiv = document.getElementById('filter-button-div');
        // buttonDiv.replaceWith(filterButton);
    }
});
</script>
@endpush
@section('main-content')

<div class="main-content">
    <div class="main-content-inner">
        @include('inc/message')
        <production-management-report :attributes="{{ json_encode($data) }}" />

    </div>
</div>

@endsection
