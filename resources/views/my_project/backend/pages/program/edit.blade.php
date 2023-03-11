@extends('my_project.backend.layouts.master-layout')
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
                <li><a href="{{route('my_project.grid')}}">PMD</a></li>
                <li class="active">{{__($title)}}</li>
                <li class="top-nav-btn">
                    <a href="javascript:history.back()" class="btn btn-danger btn-sm"><i class="las la-arrow-left"></i> Back</a>
                </li>
            </ul>
        </div>

        <div class="page-content">
            <div class="panel panel-info mt-3">
                <div class="panel-boby p-3">
                    <form action="{{ route('my_project.program.update', $program->id) }}" method="post" accept-charset="utf-8">
                    @csrf
                    @method('PUT')
                        <div class="row pr-3">
                            <div class="col-md-3">
                                <label for="portfolio_id"><strong>{{ __('Select Portfolio') }}: </strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select class="form-control" name="portfolio_id" id="portfolio_id">
                                        <option value="{{null}}">Select Portfolio</option>
                                        @if($portfolios)
                                        @foreach($portfolios as $portfolio)
                                            <option value="{{$portfolio->id}}" {{$program->portfolio_id==$portfolio->id?'selected':''}}>{{$portfolio->name}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-9">
                                <label for="name"><strong>{{ __('Program Name') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="text" name="name" id="name" value="{{ old('name', $program->name) }}" class="form-control rounded" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="start_date"><strong>{{ __('Program Start Date') }}:</strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="date" name="start_date" id="start_date" value="{{ $program->start_date }}" class="form-control rounded" max="{{isset($program->portfolio->end_date)?$program->portfolio->end_date:''}}" min="{{isset($program->portfolio->start_date)?$program->portfolio->start_date:''}}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="end_date"><strong>{{ __('Program End Date') }}:</strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="date" name="end_date" id="end_date" value="{{ $program->end_date }}" class="form-control rounded" max="{{isset($program->portfolio->end_date)?$program->portfolio->end_date:''}}" min="{{isset($program->portfolio->start_date)?$program->portfolio->start_date:''}}">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="Budget"><strong>{{ __('Program Budget') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="number" name="budget" id="budget" value="{{ old('budget',$program->budget) }}" class="form-control rounded" required>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="Weightage"><strong>{{ __('Program Weightage') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="number" name="weightage" id="weightage" value="{{ old('weightage',$program->weightage) }}" class="form-control rounded" required max="100">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label for="project_type_id"><strong>{{ __('Select Project Types') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select class="form-control" name="project_type_id[]" id="project_type_id" multiple>
                                        @if($projectTypes)
                                        @foreach($projectTypes as $type)
                                        <option value="{{$type->id}}" {{in_array($type->id, $program->projectTypes->pluck('project_type_id')->all())?'selected':''}}>{{$type->type}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>

                        </div>
                        <div class="row pr-3">
                            
                            <div class="col-md-12">
                                <label for="details"><strong>{{ __('Program Details') }}</strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                   <textarea name="details" id="details"  class="form-control rounded">{!!$program->details!!}</textarea>
                                </div>
                            </div>
                            
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <a class="btn btn-dark btn-md" href="{{ url('pms/program') }}"><i class="la la-times"></i>&nbsp;Cancel</a>
                                <button type="submit" class="btn btn-success btn-md"><i class="la la-save"></i>&nbsp;Update Program</button>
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
<script>
    (function ($) {
        "use script";

            $('#portfolio_id').on('change', function () {
                $.ajax({
                        url: '{{url('pms/get-portfolio-date')}}/'+$(this).val(),
                        type: 'get',
                        dataType: 'json',
                        success:function (response) {
                            if(response.success){

                                $("#start_date").attr({"max" : response.data.end_date,"min" : response.data.start_date});
                                $("#end_date").attr({"max" : response.data.end_date,"min" : response.data.start_date});
                            }
                        },
                    });
            });

            $('.weightage').keyup(function(e) {
                number = $('.weightage').val();
                maxValue = $('.weightage').attr('max');
                if( number <= 0 || number >= 100 ) {
                    $("input[name='weightage']").val(maxValue);
                }
            });

        })(jQuery)
</script>
@endsection