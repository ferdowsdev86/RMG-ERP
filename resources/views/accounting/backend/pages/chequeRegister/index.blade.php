@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')

@endsection
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        @include('inc/message')
        <cheque-register :attributes="{{ json_encode($data) }}"  />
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
                Array.from(item.children).forEach(child => {
                    child.style.marginTop = '10px';
                    child.style.marginBottom = '10px';
                });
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

            // Rearrange the buttons at below
            const bottomSection = document.querySelectorAll('.custom-section-bottom-mobile');
            bottomSection.forEach(item => {
                item.classList.remove('custom-section-bottom-mobile');
                item.style.justifyContent = 'start';
                item.style.marginLeft = '-10px';
                item.style.marginTop = '10px';
            });
        }
    });
</script>
@endpush
