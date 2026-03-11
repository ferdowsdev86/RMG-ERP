@extends('merch.layout')

@section('main-content')
<pi-management-approval :attrs='@json($data)'></pi-management-approval>
@endsection