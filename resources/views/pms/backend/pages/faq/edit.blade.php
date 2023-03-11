@extends('pms.backend.layouts.master-layout')

@section('title', config('app.name', 'laravel'). ' | '.$title)

@section('page-css')
<style type="text/css" media="screen">
    .select2-container--default .select2-results__option[aria-disabled=true]{
        color: black !important;
        font-weight: bold !important;
    }
</style>
@endsection

@section('main-content')
<!-- WRAPPER CONTENT ----------------------------------------------------------------------------->
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
          <ul class="breadcrumb">
              <li>
                  <i class="ace-icon fa fa-home home-icon"></i>
                  <a href="#">Home</a>
              </li>
              <li>
                  <a href="#">PMS</a>
              </li>
              <li class="active">{{__($title)}}</li>
              <li class="top-nav-btn">
                <a href="{{ url('pms/return-faq?category_id='.$question->category_id) }}" class="btn btn-sm btn-primary text-white">Go Back</i></a>
            </li>
        </ul><!-- /.breadcrumb -->

    </div>

    <div class="page-content">
            <div class="">
                <div class="panel panel-info">
                    <div class="panel-body">
                        <form action="{{ route('pms.return-faq.update', $question->id) }}" method="post" accept-charset="utf-8">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-3">
                                <p class="mb-1 font-weight-bold"><label for="category_id"><strong>{{ __('Sub Category') }}{{ __('Quatily Issues') }}<span class="text-danger">&nbsp;*</span></strong></label> {!! $errors->has('category_id')? '<span class="text-danger text-capitalize">'. $errors->first('category_id').'</span>':'' !!}</p>
                                <div class="select-search-group input-group input-group-md mb-3 d-">
                                    <select name="category_id" id="category_id" class="form-control rounded select2" required>
                                        <option selected disabled value="{{ null }}">{{ __('Select One') }}</option>
                                        {!! categoryOptions([], $question->category_id) !!}
                                        {!! categoryOptions([], $question->category_id, 0, 1, 0) !!}
                                        {!! categoryOptions([], $question->category_id, 0, 0, 1) !!}
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <p class="mb-1 font-weight-bold"><label for="name"><strong>{{ __('Quatily Issues') }}{{ __('Quatily Issues') }}<span class="text-danger">&nbsp;*</span></strong></label> {!! $errors->has('name')? '<span class="text-danger text-capitalize">'. $errors->first('name').'</span>':'' !!}</p>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="text" name="name" id="name" class="form-control rounded" aria-label="Large" placeholder="{{__('Write Quality Issue')}}" aria-describedby="inputGroup-sizing-sm" required value="{{ old('name', $question->name) }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-sm btn-success btn-block"><i class="la la-check"></i>&nbsp;Update</button>
                            </div>
                            <div class="col-md-2">
                                <a class="btn btn-sm btn-danger btn-block" href="{{ url('pms/return-faq?category_id='.$question->category_id) }}"><i class="la la-ban"></i>&nbsp;Cancel</a>
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
