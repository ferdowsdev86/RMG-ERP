@extends('store_inventory.layout')
@section('title', 'Direct Gate In')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        @include('inc/message')
        <direct-gate-in :dbdata="{{ json_encode($data) }}" />
    </div>
</div>
@endsection