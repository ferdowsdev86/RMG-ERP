@extends('my_project.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style>
    .swal-button--confirm {
        background-color: #0db5c8;
    }

    ul.inScopeContainer {
        overflow: hidden;
        list-style: none;
    }

    ul.inScopeContainer li {
        margin: 15px !important;
        margin-left: 0px !important;
        margin-right: 0px !important;
    }

    ul.inScopeContainer li div {
        overflow: hidden;
    }

    ul.riskContainer {
        overflow: hidden;
        list-style: none;
    }

    ul.riskContainer li {
        margin: 15px !important;
        margin-left: 0px !important;
        margin-right: 0px !important;
    }

    ul.riskContainer li div {
        overflow: hidden;
    }

    .scopeName {
        position: absolute;
        width: 99%;
        height: 33px !important;
    }
    .riskName {
        position: absolute;
        width: 99%;
        height: 33px !important;
    }

    .scopeRemoveBtn {
        position: relative;
        float: right;
        right: 0;
        top: 0px;
        opacity: .3;
        border-radius: 10px !important;
    }

    .scopeRemoveBtn:hover {
        opacity: 1;
    }

    .riskRemoveBtn {
        position: relative;
        float: right;
        right: 0;
        top: 0px;
        opacity: .3;
        border-radius: 10px !important;
    }

    .riskRemoveBtn:hover {
        opacity: 1;
    }

    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
    }

    .responsive-department .select2-container .select2-selection--single {
        display: none !important;
    }

    .las.la-star.text-danger {
        font-size: 8pt;
    }

    .stepwizard-step p {
        margin-top: 10px;
        font-size: 16px;
        font-weight: bold;
    }

    .stepwizard-row {
        display: table-row;
    }

    .stepwizard {
        display: table;
        width: 100%;
        position: relative;
    }

    .stepwizard-step button[disabled] {
        opacity: 1 !important;
        filter: alpha(opacity=100) !important;
    }

    .stepwizard-row:before {
        top: 14px;
        bottom: 0;
        position: absolute;
        content: " ";
        width: 100%;
        height: 1px;
        background-color: #ccc;
        z-order: 0;
    }

    .stepwizard-step {
        display: table-cell;
        text-align: center;
        position: relative;
        width: 25%;
    }

    .btn-circle {
        width: 30px;
        height: 30px;
        text-align: center;
        padding: 6px 0;
        font-size: 12px;
        line-height: 1.428571429;
        border-radius: 18px;
    }

    .btn-default {
        color: #333;
        background-color: #fff;
        border-color: #ccc;
    }

    .select2-container {
        width: 100% !important;
    }

    .bordered {
        border: 1px #ccc solid
    }

    .floating-title {
        position: absolute;
        top: -13px;
        left: 15px;
        background: white;
        padding: 0px 5px 5px 5px;
        font-weight: 500;
    }
    /*input[type='number'] {
        text-align:right;
        font-family: arial;
    }*/
    .project-budget{
       text-align:right !important; 
    }
    .dBudget{
       text-align:right !important; 
    }
    .deliverablesWeightage{
        text-align:center !important; 
    }
    .days{
        text-align:center !important; 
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
                    <li>
                        <a href="{{route('my_project.grid')}}">PMD</a>
                    </li>
                    <li class="active">{{__($title)}}</li>
                    <li class="top-nav-btn">

                        @if(isset($project->id))
                            @include('my_project.backend.layouts.options', [
                                'project' => $project,
                                'btn' => 'sm'
                            ])
                        @else
                           <a onclick="resetUnfinishedProject('{{ url('pms/my-project/create?reset-unfinished-project') }}')" class="btn btn-sm btn-danger text-white" data-toggle="tooltip" title="Reset Unfinished Project"> <i class="las la-trash"></i>&nbsp;Reset Unfinished Project</a> 
                        @endif

                        @can('project-manage') 
                            <a href="{{ route('my_project.grid') }}" class="btn btn-sm btn-primary text-white" data-toggle="tooltip" title="Project Dashboard"> <i class="las la-border-all"></i>{{ __('Dashboard') }}</a>
                        @endcan

                        @can(['project-manage','project-manage-draft-list'])
                            <a href="{{ route('my_project.draft-list') }}" class="btn btn-sm btn-success text-white" data-toggle="tooltip" title="Project Draft List"> <i class="las la-clipboard-list"></i>{{ __('Draft List') }}</a>
                        @endcan
                    </li>
                </ul>

                </div>

                <div class="page-content">
                    <div class="row mb-5">
                        <div class="col-md-10 offset-md-1">
                            <div class="card pt-2">
                                <div class="card-body pt-4">
                                    <span id="current-section" class="d-none"></span>
                                    <form
                                    action="{{ isset($project->id) ? route('my_project.my-project.update', $project->id) : route('my_project.my-project.store') }}"
                                    class="projectInputForm" method="post"
                                    novalidate>
                                    @csrf
                                    @if(isset($project->id))
                                        @method('PUT')
                                        <input type="hidden" name="source" value="{{ request()->get('source') }}">
                                    @endif
                                    <div class="col-12" id="formContents">

                                        @include('my_project.backend.pages.project-forms-ssg.step1')
                                        @include('my_project.backend.pages.project-forms-ssg.step2')
                                        @include('my_project.backend.pages.project-forms-ssg.step3')
                                        @include('my_project.backend.pages.project-forms-ssg.step4')
                                        {{-- @include('my_project.backend.pages.project-forms-ssg.step5') --}}

                                        <div class="col-md-12"><hr></div>
                                        <div class="col-md-12 col-sm-10 mx-auto form-row mt-3 justify-content-between">
                                            <button type="button" id="backStepActionBtn" class="btn btn-sm btn-primary text-white pr-3 form-buttons previous-button" title="Previous Page" onclick="validations($(this), 'previous')"><i class="las la-chevron-left"></i>Save & Previous</button>

                                            <button type="button" class="btn btn-sm btn-success text-white pl-3 pr-3 form-buttons save-button" onclick="validations($(this), 'save')" title="Save Project"><i class="las la-check"></i>Save Only</button>

                                            <button type="button" id="nextStepActionBtn"
                                            class="btn btn-sm btn-primary text-white form-buttons pl-3 next-button" title="Next page" onclick="validations($(this), 'next')">Save & Next<i
                                            class="las la-chevron-right"></i></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
    @section('page-script')
    <script type="text/javascript">
        function resetUnfinishedProject(link) {
            swal({
                title: "Are you sure ?",
                text: "Once you reset, The Draft information of this project will be cleared from the system memory!",
                icon: "warning",
                dangerMode: true,
                buttons: {
                    cancel: true,
                    confirm: {
                        text: "Reset",
                        value: true,
                        visible: true,
                        closeModal: true
                    },
                },
            }).then((value) => {
                if(value){
                    window.open(link, "_parent");
                }
            });
        }

        function minMaxCheck(element){
            var min = parseInt(element.attr('min') != undefined ? element.attr('min') : 0);
            var max = parseInt(element.attr('max') != undefined ? element.attr('max') : 0);
            var val = parseInt(element.val() != "" ? element.val() : min);
            if(val < min){
                element.val(min);
            }else if(val > max){
                element.val(max);
            }
        }

        var project_data = <?php echo json_encode($projectData); ?>;
        $('#current-section').html(project_data.section);
        var project_id = "{{ isset($project->id) ? $project->id : 0 }}";
        var holidays = project_data['holidays'];

        var form = $('.projectInputForm');

        $(document).ready(function() {
            $('#project_objective').summernote();
            $('.mask-money').maskMoney({
                thousands: '',
                decimal: '.',
                allowZero: true,
                allowEmpty: true
            });

            $(".summernote").on("summernote.change", function(e) { 
                let errormessage = e.target.parentElement.querySelector(".errorMessage");
                if (errormessage) errormessage.remove();
            });

            formSectionView($('#current-section').text(), project_data);

            $('.everyday').click(function(event) {
                if($(this).is(':checked')){
                    $('.working-days').prop('checked', true);
                }else{
                    $('.working-days').prop('checked', false);
                }
            });

            $('.working-days').click(function(event) {
                var count = 0;
                $.each($('.working-days'), function(index, val) {
                    if($(this).is(':checked')){
                        count++;
                    }
                });

                if(count == 7){
                    $('.everyday').prop('checked', true);
                }else{
                    $('.everyday').prop('checked', false);
                }
            });
        });

        function formSectionView(section, data = false) {
            $('.fromSections').removeClass('activeSection').addClass('d-none');
            $('.section-'+section).removeClass('d-none').addClass('activeSection');

            if(section == 1){
                $('.previous-button').hide();
            }else{
                $('.previous-button').show();
            }

            if(parseInt(section) === 4){
                $('.next-button').hide();
                $('.save-button').html('Save & Finish&nbsp;<i class="las la-check"></i>').attr('onclick', "validations($(this), 'next')");
            }else{
                $('.next-button').show();
                $('.save-button').html('<i class="las la-check"></i>&nbsp;Save Only').attr('onclick', "validations($(this), 'save')");
            }

            $.each($('.steps'), function(index, val) {
                if((index+1) <= parseInt(section)){
                    $('.step-'+(index+1)).find('a').removeClass('btn-default').addClass('btn-primary');
                }else{
                    $('.step-'+(index+1)).find('a').removeClass('btn-primary').addClass('btn-default');
                }
            });

            loadSectionData(section, data);
        }

        function loadSectionData(section, data) {
            working_days = data['working_days'];
            holidays = data['holidays'];

            var tags = [
                'portfolio_id', 'sponsor_id', 'unit_id', 'team'
            ];
            $.each(tags, function(index, tag) {
                if(data[tag] && data[tag] != null){
                    $('#'+tag).val(data[tag]).select2().trigger('change');
                }
            });

            var multiple_tags = [
                'department', 'project_boards'
            ];
            $.each(multiple_tags, function(index, tag) {
                if(data[tag] && data[tag] != null){
                    $('#'+tag).select2().val(data[tag]).trigger('change');
                }
            });

            var inputs = [
                'requisition_tolerance', 'days_tolerance', 'name', 'budget', 'start_date', 'end_date'
            ];
            $.each(inputs, function(index, input) {
                if(data[input] && data[input] != null){
                    $('#'+input).val(data[input]).trigger('change');
                }
            });

            $("#project_objective").summernote('code', data.project_objective);

            if(data['scope']){
                $(".inScopeContainer").html('');
                $.each(data['scope'], function(index, scope) {
                    if(scope != null){
                        newScope(scope);
                    }
                });
            }
            
            if(data['risk']){
                $(".riskContainer").html('');
                $.each(data['risk'], function(index, risk) {
                    if(risk != null){
                        newRisk(risk);
                    }
                });
            }

            if(data['holiday_titles'] != undefined){
                $('.holidays').html('');
                $.each(data['holiday_titles'], function(index, holiday) {
                    newHoliday(data['holiday_titles'][index], data['holiday_from'][index], data['holiday_to'][index]);
                });
            }

            if(data['deliverables'] != undefined){
                $(".deliverablesContainer").html('');
                $.each(data['deliverables'], function(index, phase) {
                    loadPhase(phase);
                });
            }

            if(data['deliverables_name'] != undefined){
                if(data['deliverables'] == undefined){
                    $(".deliverablesContainer").html('');
                }

                $.each(data['deliverables_name'], function(index, val) {
                    if(data['deliverables_name'][index] != null){
                        newPhase(data['deliverables_name'][index], data['weightage'][index], data['days'][index], data['d_start_date'][index], data['d_end_date'][index], data['d_budget'][index]);
                    }
                });

                dateAlgorithm();
            }
            
            $('.totalBudget').html(data['budget']);

            var working_days_count = 0;
            $.each($('.working-days'), function(index, val) {
                if($.inArray($(this).val(), working_days) == -1){
                    $(this).prop('checked', false);
                }else{
                    $(this).prop('checked', true);
                    working_days_count++;
                }
            });

            if(working_days_count == 7){
                $('.everyday').prop('checked', true);
            }else{
                $('.everyday').prop('checked', false);
            }
            
            $('.mask-money').maskMoney({
                decimal: '.',
                allowZero: true,
            });
        }

        function validations(button, action) {
            var button_content = button.html();
            $('.form-buttons').attr('disabled', true);
            button.html('Please wait...&nbsp;<i class="las la-spinner"></i>');
            $.ajax({
                url: "{{ url('pms/my-project-validations') }}?section="+$('#current-section').text()+"&project_id="+project_id,
                type: 'POST',
                dataType: 'json',
                data: form.serializeArray(),
            })
            .done(function(response) {
                if(response.success){
                    var data = form.serializeArray();
                    data.push(
                        { name: 'section', value: $('#current-section').text() },
                        { name: 'action', value: action },
                    );

                    $.ajax({
                        url: form.attr('action'),
                        type: form.attr('method'),
                        dataType: 'json',
                        data: data,
                    })
                    .done(function(response) {
                        if(response.success){
                            if(response.url){
                                window.open(response.url, "_parent");
                            }else{
                                $('#current-section').html(response.project_data.section);
                                formSectionView(response.project_data.section, response.project_data);
                            }
                            
                            toastr.success(response.message);
                        }else{
                            toastr.error(response.message);
                        }

                        $('.form-buttons').attr('disabled', false);
                        button.html(button_content);
                    })
                    .fail(function(response) {
                        showResponseErrors(response);
                        
                        $('.form-buttons').attr('disabled', false);
                        button.html(button_content);
                    });
                }else{
                    toastr.error(response.message);
                    $('.form-buttons').attr('disabled', false);
                    button.html(button_content); 
                }
            })
            .fail(function(response) {
                showResponseErrors(response);
                $('.form-buttons').attr('disabled', false);
                button.html(button_content);
            });
        }

        function showResponseErrors(response) {
            var errors = '<ul class="pl-2">';
            $.each(response.responseJSON.errors, function(index, val) {
                errors += "<li class='text-white'>"+val[0]+"</li>";
            });
            errors += '</ul>';
            toastr.error(errors);
        }

        function getProgram() {
            $.ajax({
                type: 'get',
                url: "{{url('pms/getProgram')}}/"+$('#portfolio_id').val()+"?project_id="+project_id,
                data: {},
            })
            .done(function(response){
                if(response.success){
                    $('#program_id').html(response.programs);
                    getTypes();
                    $("#start_date").attr({
                        "max": (response.end_date ? response.end_date : ''),
                        "min": (response.start_date ? response.start_date : ''),
                    });
                    $("#end_date").attr({
                        "max": (response.end_date ? response.end_date : ''),
                        "min": (response.start_date ? response.start_date : ''),
                    });
                }
            });
        }

        function getTypes(){
            $.ajax({
                type: 'get',
                url: '{{url('pms/getTypes')}}/'+$('#program_id').val()+"?project_id="+project_id,
                data: {},
            })
            .done(function(response){
                if(response.success){
                    $('#type').html(response.types);
                    $("#project_weightage").attr({
                        "max": response.max_weighage,
                        "min": 0,
                        "value": response.max_weighage
                    });
                    $("#budget").attr({
                        "max": response.max_budget,
                        "min": 0,
                        "value": response.max_budget,
                    });
                    $("#start_date").attr({
                        "max": (response.end_date ? response.end_date : ''),
                        "min": (response.start_date ? response.start_date : ''),
                    });
                }
            });
        }

        function distributeWeightage() {
            
        }

        function distributeBudget() {
            
        }

        function newHoliday(name = '', from = '', to = '') {
            $('.holidays').append('<tr>' +
                '<td>'+
                    '<input type="text" name="holiday_titles[]" class="form-control" placeholder="Holiday Name" value="'+(name)+'"/>'+
                '</td>'+
                '<td>'+
                    '<input type="date" name="holiday_from[]" onchange="holidayDateValidation($(this))" class="form-control from" value="'+(from)+'"/>'+
                '</td>'+
                '<td>'+
                    '<input type="date" name="holiday_to[]" onchange="holidayDateValidation($(this))" class="form-control to" value="'+(to)+'"/>'+
                '</td>'+
                '<td class="text-center">'+
                    '<a class="btn btn-sm btn-danger" onclick="$(this).parent().parent().remove()"><i class="fa fa-times"></i></a>'+
                '</td>' +
            '</tr>');
        }

        function newGoal() {
            $('.goals').append('<tr>' +
                '<td><input type="text" name="goal_names[]" class="form-control" placeholder="Goal Name" data-input="recommended" valid-title="Goal Name"/></td>' +
                '<td><input type="text" name="goal_descriptions[]" class="form-control" placeholder="Description" data-input="recommended" valid-title="Goal Description"/></td>' +
                '<td><input type="text" name="goal_expectations[]" class="form-control" placeholder="Expectation" data-input="recommended" valid-title="Goal Expectation"/></td>' +
                '<td class="text-right"><a class="btn btn-sm btn-danger" onclick="$(this).parent().parent().remove()"><i class="fa fa-times"></i></a></td>' +
            '</tr>');
        }

        function getPhasesAndRisks(risks, phases) {
            $(".riskContainer").html('');
            $.each(risks, function(index, risk) {
                newRisk(risk);
            });

            $.each($(".deliverablesName"), function(index, val) {
                if($(this).hasClass('new')){
                    $(this).parent().parent().remove();
                }
            });

            $.each(phases, function(index, phase) {
                $('.deliverablesContainer').append(getPhase(phase));
            });

            budgetSummation();
            weightageSummation();
        }

        function newScope(scope = '') {
            $(".inScopeContainer").append('<li>'+
                '<div>'+
                    '<input type="text" name="scope[]" class="form-control scopeName new" placeholder="Deliverable" data-input="recommended" valid-title="Deliverable" value="'+(scope)+'"/>'+
                    '<button type="button" class="btn btn-danger btn-sm rounded scopeRemoveBtn" onclick="removeScope($(this))"><i class="las la-times"></i></button>'+
                '</div>'+
            '</li>');
            $('.inScopeContainer li:last-child').find('input').get(0).focus();
            distributeWeightage();
        }

        function removeScope(element) {
            if (element.attr("data-role")) {
                swal({
                    title: "Are you sure ?",
                    text: "Once you delete, You can not recover this data and related files.",
                    icon: "warning",
                    dangerMode: true,
                    buttons: {
                        cancel: true,
                        confirm: {
                            text: "Delete",
                            value: true,
                            visible: true,
                            closeModal: true
                        },
                    },
                }).then((value) => {
                    if (value) {
                        $.ajax({
                            url: element.attr('data-role'),
                            type: 'delete',
                            data: {},
                        }).done(function(response){
                            if(response.success){
                                toastr.success(data.message);
                                element.parent().parent().remove();
                            }else{
                                toastr.error(data.message);
                            }
                        });
                    }
                });
            } else {
                element.parent().parent().remove()
            }

            distributeWeightage();
        }

        function newRisk(risk = '') {
            $(".riskContainer").append('<li>'+
                '<div>'+
                    '<input type="text" name="risk[]"  value="'+risk+'" class="form-control riskName new" placeholder="Risk Name" />'+
                    '<button type="button" class="btn btn-danger btn-sm riskRemoveBtn rounded" onclick="removeRisk($(this))"><i class="las la-times"></i></button>'+
                '</div>'+
            '</li>');
            $('.riskContainer li:last-child').find('input').get(0).focus();
        }

        function removeRisk(element) {
            element.parent().parent().remove();
        }

        function newPhase(phase = '', weightage = 0, days = 0, start_date = '', end_date = '', budget = 0) {
            $('.deliverablesContainer').append(getPhase(phase, weightage, days, start_date, end_date, budget));
            dateAlgorithm();
            $('.deliverablesContainer tr:last-child').find('.deliverablesName').get(0).focus();
            budgetSummation();
            weightageSummation();
            distributeWeightage();
        }

        function loadPhase(phase) {
            $('.deliverablesContainer').append('<tr>' +
                '<td>'+
                    '<input type="hidden" name="d_id[]" value="'+(phase.id)+'"/>' +
                    '<input type="text" name="old_deliverables_name['+(phase.id)+']" class="form-control deliverablesName new" placeholder="Phase Name" value="'+(phase.name)+'" data-input="recommended" valid-title="Phase Name"/>' +
                '</td>'+
                '<td>'+
                    '<input type="number" name="old_weightage['+(phase.id)+']" class="form-control deliverablesWeightage" placeholder="Weightage" data-input="recommended" valid-title="Phase Weightage" onkeyup="deliverablesWeightageValidator($(this))" onkeydown="deliverablesWeightageValidator($(this))" value="'+(phase.weightage)+'"/>' +
                '</td>'+
                '<td>'+
                    '<input type="number" name="days['+(phase.id)+']" class="form-control days" min="0" max="999" value="'+(getDays(phase.start_at, phase.end_at))+'" onchange="dateAlgorithm($(this))" onkeyup="dateAlgorithm($(this))"/>'+
                '</td>'+
                '<td>'+
                    '<input type="date" name="old_d_start_date['+(phase.id)+']" class="form-control d_start_date start_date" onchange="dateAlgorithm($(this))" data-input="recommended" valid-title="Phase Start Date" value="'+(phase.start_at)+'"/>' +
                '</td>'+
                '<td>'+
                    '<input type="date" name="old_d_end_date['+(phase.id)+']" class="form-control d_end_date end_date" onchange="dateAlgorithm($(this))" data-input="recommended" valid-title="Phase End Date" value="'+(phase.end_at)+'"/>' +
                '</td>'+
                '<td>'+
                    '<input type="text" name="old_d_budget['+(phase.id)+']" class="form-control dBudget mask-money" data-input="recommended" valid-title="Phase Budget" onkeyup="deliverablesBudgetValidator($(this))"  onkeydown="deliverablesBudgetValidator($(this))" value="'+(parseFloat(phase.budget).toFixed(2))+'"/>' +
                '</td>'+
                '<td></td>' +
            '</tr>');

            $('.deliverablesContainer tr:last-child').find('.deliverablesName').get(0).focus();
            budgetSummation();
            weightageSummation();
            distributeWeightage();
        }

        function getPhase(phase = '', weightage = 0, days = 0, start_date = '', end_date = '', budget = 0) {
            return '<tr>' +
                        '<td>'+
                            '<input type="text" name="deliverables_name[]" class="form-control deliverablesName new" placeholder="Phase Name" value="'+phase+'" data-input="recommended" valid-title="Phase Name"/>' +
                        '</td>'+
                        '<td>'+
                            '<input type="number" name="weightage[]" class="form-control deliverablesWeightage" placeholder="Weightage" data-input="recommended" valid-title="Phase Weightage" onkeyup="deliverablesWeightageValidator($(this))" onkeydown="deliverablesWeightageValidator($(this))" value="'+(weightage)+'"/>' +
                        '</td>'+
                        '<td>'+
                            '<input type="number" name="days[]" class="form-control days" min="0" max="999" value="'+(days)+'" onchange="dateAlgorithm($(this))" onkeyup="dateAlgorithm($(this))"/>'+
                        '</td>'+
                        '<td>'+
                            '<input type="date" name="d_start_date[]" class="form-control d_start_date start_date" onchange="dateAlgorithm($(this))" data-input="recommended" valid-title="Phase Start Date" value="'+(start_date)+'"/>' +
                        '</td>'+
                        '<td>'+
                            '<input type="date" name="d_end_date[]" class="form-control d_end_date end_date" onchange="dateAlgorithm($(this))" data-input="recommended" valid-title="Phase End Date" value="'+(end_date)+'"/>' +
                        '</td>'+
                        '<td>'+
                            '<input type="text" name="d_budget[]" class="form-control dBudget mask-money" data-input="recommended" valid-title="Phase Budget" onkeyup="deliverablesBudgetValidator($(this))"  onkeydown="deliverablesBudgetValidator($(this))" value="'+(parseFloat(budget).toFixed(2))+'"/>' +
                        '</td>'+
                        '<td>'+
                            '<button type="button" class="btn btn-danger btn-sm deliverablesRemoveBtn" onclick="removePhase($(this))">&times;</button>' +
                        '</td>' +
                    '</tr>';
        }

        function removePhase(element) {
            var next_element = element.parent().parent().next().find('.d_start_date');
            element.parent().parent().remove();
            budgetSummation();
            weightageSummation();
            distributeWeightage();
            dateAlgorithm(next_element);
        }

        function removePhaseFromServer(element) {
            swal({
                title: "Are you sure ?",
                text: "Once you delete, You can not recover this data and related files.",
                icon: "warning",
                dangerMode: true,
                buttons: {
                    cancel: true,
                    confirm: {
                        text: "Delete",
                        value: true,
                        visible: true,
                        closeModal: true
                    },
                },
            }).then((value) => {
                if (value) {
                    $.ajax({
                        type: 'delete',
                        url: element.attr('data-role'),
                        data: {},
                    }).done(function(response){
                        if(response.success){
                            notify(data.message, 'success');
                            element.parent().parent().remove();

                            budgetSummation();
                            weightageSummation();
                        }else{
                            notify(data.message, 'error')
                        }
                    });
                }
            });
        }

        function holidayDateValidation(element) {
            var from = element.parent().parent().find('.from');
            var to = element.parent().parent().find('.to');
            if(element.hasClass('from')){
                to.attr('min', from.val());
                if(Date.parse(from.val()) > Date.parse(to.val())){
                   to.val(from.val());
                }
            }else if(element.hasClass('to')){
                if(Date.parse(to.val()) < Date.parse(from.val())){
                   from.val(to.val());
                }
            }
        }

        function getDays(start_date, end_date) {
            if(Date.parse(start_date) > Date.parse(end_date)){
               end_date = start_date;
            }

            var days = 0;
            while(start_date != end_date){
                start_date = new Date(start_date);
                start_date.setDate(start_date.getDate() + 1);
                start_date = formattedDate(start_date);
                if($.inArray(start_date, holidays) == -1) {
                    days++;
                }
            }

            if(start_date == end_date && ($.inArray(start_date, holidays) == -1) && days == 0){
                return 1;
            }

            return days+1;
        }

        function getEndDate(days, date) {
            var day_count = 1;
            while(day_count < days){
                date = new Date(date);
                date.setDate(date.getDate() + 1);
                date = formattedDate(date);
                if($.inArray(date, holidays) == -1) {
                    day_count++;
                }
            }

            return date;
        }

        function formattedDate(date) {
            const months = ["01", "02", "03", "04", "05", "06", "07", "08", "09", "10", "11", "12"];
            const days = ["00", "01", "02", "03", "04", "05", "06", "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18", "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"];
            var m = months[date.getMonth()];
            var d = days[date.getDate()];
            var y = date.getFullYear();
            return y+"-"+m+"-"+d;
        }

        function dateAlgorithm(element = false){
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            if(!element){
                var element = $('.days').eq(0);
            }

            var algo_switch = 'days';
            if(element.hasClass('d_start_date')){
                algo_switch = 'd_start_date';
            }
            if(element.hasClass('d_end_date')){
                algo_switch = 'd_end_date';
            }

            for(var i = parseInt(element.parent().parent().index());i<parseInt($('.days').length);i++){
                var this_element = $('.days').eq(i);
                if(this_element.attr('class')){
                    var this_element_parent = this_element.parent().parent();
                    var this_element_parent_next = this_element.parent().parent().next();
                    var e_days = this_element_parent.find('.days');
                    var e_d_start_date = this_element_parent.find('.d_start_date');
                    var e_d_end_date = this_element_parent.find('.d_end_date');

                    if(algo_switch == "days" || algo_switch == "d_start_date"){
                        var ed = getEndDate(e_days.val(), e_d_start_date.val());
                        if(Date.parse(ed) > Date.parse(end_date)){
                           ed = end_date;
                        }
                        e_d_end_date.val(ed);
                    }

                    if(algo_switch == "d_start_date" || algo_switch == "d_end_date"){
                        e_days.val(getDays(e_d_start_date.val(), e_d_end_date.val()));
                    }

                    if(this_element_parent_next.find('.d_start_date').attr('class')){
                        var date = new Date(e_d_end_date.val());
                        date.setDate(date.getDate() + 1);
                        date = formattedDate(date);
                        var e_date = getEndDate(this_element_parent_next.find('.days').val(), date);
                        this_element_parent_next.find('.d_start_date').val(date);
                        this_element_parent_next.find('.d_end_date').val(e_date);
                    }

                    this_element_parent.find('.d_start_date').attr('min', start_date);
                    this_element_parent.find('.d_start_date').attr('max', end_date);
                    this_element_parent.find('.d_end_date').attr('min', this_element_parent.find('.d_start_date').val());
                    this_element_parent.find('.d_end_date').attr('max', end_date);
                }
            }
        }

        function deliverablesBudgetValidator(element){
            var projectFullBudget = parseInt($(".totalBudget").text().replace(/,/g, ''));
            var remainingBudget = $(".remainingBudget");
            
            var total = 0
            $.each($('.dBudget'), function(index, val) {
                total += parseInt($(this).val().replace(/,/g, '') ? $(this).val().replace(/,/g, '') : 0);
            });

            if (total > projectFullBudget) {    
                total -= element.val();
                element.val('');
                toastr.warning(
                    'Deliverables budget should not be greater than Project’s Budget.',
                    'Warning!');
                element.focus();
            }

            remainingBudget.html(formatMoneyMusking(total, 2, 'BDT') == 'NaN' ? '0.00' : formatMoneyMusking(total, 2, 'BDT'));
        }


        function deliverablesWeightageValidator(element){
            var projectWeightage = 100;
            var total = 0
            $.each($('.deliverablesWeightage'), function(index, val) {
                total += parseInt($(this).val() ? $(this).val() : 0);
            });

            if (total > parseInt(projectWeightage)) {
                total -= element.val();
                element.val('');
                toastr.warning('Deliverables weight should not be greater than 100.',
                    'Warning!');
                element.focus();
            }
            $(".remainingWeight").html(total);
        }

        function deliverablesBudgetBellowValidator(){
            var projectWeightage = 100;
            var total = 0
            $.each($('input[name="weightage[]"]'), function(index, val) {
                total += parseInt($(this).val() ? $(this).val() : 0);
            });

            if (total !== parseInt(projectWeightage)) {
                swal({
                    icon: 'warning',
                    text: 'Total Weightage value is smaller than 100%.',
                    buttons: {
                        cancel: true,
                        confirm: {
                            text: "Proceed",
                            value: true,
                            visible: true,
                            closeModal: true
                        },
                    },
                }).then((value) => {
                    if(value) {
                        form.submit();
                    }
                });
            } else {
                form.submit();
            }
        }

        function budgetSummation() {
            var total = 0;
            $.each($('.dBudget'), function(index, val) {
                total += parseInt($(this).val() ? $(this).val() : 0);
            });
            $(".remainingBudget").html(formatMoneyMusking(total, 2, 'BDT') == 'NaN' ? '0.00' : formatMoneyMusking(total, 2, 'BDT'));
            return total;
        }

        function budgetCalculation(element){
            var total = budgetSummation();

            if (total > parseInt($(".totalBudget").text())) {
                total -= element.val();
                element.val(0);
                notify("Deliverables budget should not grater then Project's budget.", "warning");
            }
            $(".remainingBudget").html(formatMoneyMusking((parseInt($(".totalBudget").text()) - total), 2, 'BDT') == 'NaN' ? '0.00' : formatMoneyMusking((parseInt($(".totalBudget").text()) - total), 2, 'BDT'));
        }


        function weightageSummation() {
            var total = 0;
            $.each($('.deliverablesWeightage'), function(index, val) {
                total += parseInt($(this).val() ? $(this).val() : 0);
            });
            $(".remainingWeight").html(parseInt(total));
            return total;
        }

        function weightCalculation(element){
            var projectWeightage = 100;
            var total = weightageSummation();

            if (total > projectWeightage) {
                total -= element.val();
                element.val(0);
                notify('Deliverables weight  should not grater then 100.', 'warning');
            }
            $(".remainingWeight").html((projectWeightage-total));
        }
    </script>
    @endsection