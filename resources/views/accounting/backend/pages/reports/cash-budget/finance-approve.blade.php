@extends('accounting.backend.layouts.master-layout')
@section('title', 'Cash Budget - HOD Approve')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        @include('inc/message')
        <cash-budget-finance-approve :attrs='@json($data)'></cash-budget-finance-approve>
    </div>
</div>
@endsection