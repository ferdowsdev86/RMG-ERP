@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
    .col-form-label{
        font-size: 14px;
        font-weight: 600;
    }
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
                <li class="active">{{__($title)}}</li>
                <li class="top-nav-btn">
                    <a href="javascript:history.back()" class="btn btn-danger btn-sm"><i class="las la-arrow-left"></i> Back</a>
                </li>
            </ul>
        </div>

        <div class="page-content">
            <div class="panel panel-info mt-3">
                <div class="panel-boby p-3">
                    <form action="{{ route('accounting.cost-centres.store') }}" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                    @csrf
                        <div class="row pr-3">
                            <div class="col-md-3">
                                <label for="company_id"><strong>{{ __('Company') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="company_id" id="company_id" class="form-control rounded" onchange="getCode();getUnit();">
                                        <option value="">Select Please</option>
                                        @foreach($companies as $key => $company)
                                        <option value="{{ $company->id }}">[{{ $company->code }}] {{ $company->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="hr_unit_id"><strong>{{ __('Unit') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="hr_unit_id" id="hr_unit_id" class="form-control rounded">
                                        <option value="">Select Please</option>
                                        @foreach($units as $key => $unit)
                                        <option value="{{ $unit->hr_unit_id }}">{{ $unit->hr_unit_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="hr_department_id"><strong>{{ __('Department') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="hr_department_id" id="hr_department_id" class="form-control rounded" onchange="checkUnitDepartment()">
                                        <option value="">Select Please</option>
                                        @foreach($departments as $key => $department)
                                        <option value="{{ $department->hr_department_id }}">{{ $department->hr_department_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <label for="code"><strong>{{ __('Code') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <input type="text" name="code" id="code" class="form-control" readonly>
                            </div>
                            <div class="col-md-3">
                                <label for="name"><strong>{{ __('Cost Centre Name') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control rounded">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="account_group_id"><strong>{{ __('Account Group') }}:</strong></label>
                                <div class="input-group input-group-md mb-3">
                                    <select name="account_group_id" id="account_group_id" class="form-control rounded">
                                        <option value="">Select Please</option>
                                        @foreach($account_groups as $key => $ag)
                                        <option value="{{ $ag->id }}">{{ $ag->name.' ['.$ag->code.']' }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- <div class="col-md-3">
                                <label for="phone"><strong>{{ __('Phone') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="form-control rounded">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="email"><strong>{{ __('Email') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control rounded">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="chart_of_account_id"><strong>{{ __('Ledger') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="chart_of_account_id" id="chart_of_account_id" class="form-control select-me rounded">
                                        {!! chartOfAccountsOptions([], accountDefaultSettings()['cogs_account'], 0, getAllGroupAndLedgers()) !!}
                                    </select>
                                </div>
                            </div> --}}
                        </div>
                        {{-- <div class="row pr-3">
                            <div class="col-md-7">
                                <label for="address"><strong>{{ __('Address') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <textarea name="address" id="address" class="form-control rounded" style="min-height: 130px">{{ old('address') }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="row">
                                    <div class="col-md-12 mb-2">
                                        <label for="logo_file"><strong>{{ __('Logo') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="file" name="logo_file" id="logo_file" class="form-control rounded"/>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <label for="banner_file"><strong>{{ __('Banner') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="file" name="banner_file" id="banner_file" class="form-control rounded"/>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <a class="btn btn-dark btn-md" href="{{ url('accounting/cost-centres') }}"><i class="la la-times"></i>&nbsp;Cancel</a>
                                <button type="submit" class="btn btn-success btn-md"><i class="la la-save"></i>&nbsp;Save Cost Centre</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script type="text/javascript">
    getCode();
    function getCode() {
        $.ajax({
            url: '{{ url('accounting/cost-centres') }}/'+$('#company_id').val()+"?company_id="+$('#company_id').val(),
            type: 'GET',
            data: {},
        })
        .done(function(code) {
            $('#code').val(code);
        });
    }

    function getUnit()
    {
        let companies = @json($companies);
        let company_id = $('#company_id option:selected').val();
        // console.log(companies);
        let units = Object.values(companies).filter(item => parseInt(item.id) === parseInt(company_id))[0].units;
        let html = '<option value="">Select Please</option>';
        Object.values(units).forEach((value,key) => {
            html += `<option value="${value.hr_unit_id}">${value.hr_unit_name}</option>`;
        });
        $("#hr_unit_id").empty().html(html).trigger("change");
    }

    function showAlert(status, error){
        swal({
            icon: status,
            text: error,
            dangerMode: true,
            buttons: {
                cancel: false,
                confirm: {
                    text: "OK",
                    value: true,
                    visible: true,
                    closeModal: true
                },
            },
        }).then((value) => {
                // if(value) form.reset();
            });
    }

    function checkUnitDepartment() {
        if($('#company_id').val() && $('#hr_unit_id').val() && $('#hr_department_id').val())
        {
            $.ajax({
                url: '{{ url('accounting/cost-centres/check-unit-department') }}/'+$('#company_id').val()+'/'+$('#hr_unit_id').val()+'/'+$('#hr_department_id').val(),
                type: 'GET',
                data: {},
                dataType: 'json',
                success:function (response) {
                    if(!response.success){
                        showAlert('error', 'Sorry! This Company, Unit & Department have already been added. Try another combination.');
                        return;
                    }

                    $("#name").val($('#hr_department_id :selected').text());
                },
            });
        }

    }
</script>
@endsection
