@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'))
@section('page-css')
<style type="text/css">
    .col-form-label{
        font-size: 14px;
        font-weight: 600;
    }
    .show-print{display: none;}
</style>
@endsection
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li><a href="#">PMS</a></li>
                <li class="active">Accounts</li>
                <li class="top-nav-btn"></li>
            </ul>
        </div>

        <div class="page-content">
            <div class="panel panel-info mt-2 p-3">
                <div class="row">
                    <div class="col-lg-12">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sl</th>
                                    <th>PayableDate</th>
                                    <th>PayableCode</th>
                                    <th>SubjectID</th>
                                    <th>PayableDr</th>
                                    <th>PayableCr</th>
                                    <th>PaymentDate</th>
                                    <th>PaymentCode</th>
                                    <th>SubjectID</th>
                                    <th>PaymentDr</th>
                                    <th>PaymentCr</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $sl = 1; @endphp
                                @foreach($entries as $entry)
                                <tr>
                                    <td>{{ $sl }}</td>
                                    <td>{{ $entry->payable_date }}</td>
                                    <td>{{ $entry->payable_code }}</td>
                                    <td>{{ $entry->subject_id }}</td>
                                    <td>{{ $entry->payable_debit }}</td>
                                    <td>{{ $entry->payable_credit }}</td>
                                    <td>{{ $entry->settlement_date }}</td>
                                    <td>{{ $entry->settlement_code }}</td>
                                    <td>{{ $entry->settlement_subject_id }}</td>
                                    <td>{{ $entry->settlement_debit }}</td>
                                    <td>{{ $entry->settlement_credit }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection