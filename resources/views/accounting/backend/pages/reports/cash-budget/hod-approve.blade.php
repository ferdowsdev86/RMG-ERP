@extends('accounting.backend.layouts.master-layout')
@section('title', 'Cash Budget - HOD Approve')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        @include('inc/message')
        <cash-budget-hod-approve :attrs='@json($data)'></cash-budget-hod-approve>
    </div>
</div>
@endsection