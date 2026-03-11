@extends('pms.backend.layouts.master-layout')
@section('main-content')
<management-approval-pending :attrs='@json($data)'></management-approval-pending>
@endsection