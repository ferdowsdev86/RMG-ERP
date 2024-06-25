@extends('hr.layout')
@section('title', 'Announcement List')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <announcement-list :units="{{ json_encode($unitList) }}" />
    </div>
</div>
@push('js')
<script src="{{ asset('assets/js/moment.min.js') }}"></script>
<script src="{{ asset('assets/js/fullcalendar.min.js') }}"></script>
@endpush
@endsection
