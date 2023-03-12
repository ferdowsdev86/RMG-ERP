@extends('pms.backend.layouts.master-layout')

@section('title', config('app.name', 'laravel'). ' | '.$title)

@section('page-css')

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
                    <li><a href="#">PMS</a></li>
                    <li><a href="#">Acl</a></li>
                    <li class="active">{{__($title)}}</li>
                    <li class="top-nav-btn">
                        <a href="{{route('pms.acl.roles.index')}}" class="btn btn-sm btn-primary text-white" data-toggle="tooltip" title="Click Here to go Role List" id="roleBtn"> <i class="las la-list"></i>Role List</a>
                    </li>
                </ul><!-- /.breadcrumb -->
            </div>

            <div class="page-content">
                <div class="">
                    <div class="panel panel-info">
                        <div class="panel-body">
                            {!! Form::model($role, ['method' => 'PATCH','route' => ['pms.acl.roles.update', $role->id],'class'=>'kt-form kt-form--label-right']) !!}

                            <div class="kt-portlet__body">

                                <div class="form-group row">
                                    <div class="col-3">
                                        <label for="example-text-input" class="col-form-label text-right"><strong>Role Name <span class="text-danger">&nbsp;*</span></label>
                                        {!! Form::text('name', $value=old('name', $role->name), array('placeholder' => 'Role Name Here','class' => 'form-control','required'=>true)) !!}

                                        @if ($errors->has('name'))
                                            <span class="help-block">
                                                <strong class="text-danger">{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="col-9">
                                        <label for="example-text-input" class="col-form-label text-right">Word Restrictions</label>
                                        {!! Form::text('word_restrictions', $value=old('word_restrictions', implode(', ', array_map(function($value){
                                                return ucwords($value);
                                            }, isset(json_decode($role->word_restrictions, true)[0]) ? json_decode($role->word_restrictions, true) : []))), array('placeholder' => 'Write Words here (Separated by Comma)','class' => 'form-control','required'=>false)) !!}

                                        @if ($errors->has('word_restrictions'))
                                            <span class="help-block">
                                                <strong class="text-danger">{{ $errors->first('word_restrictions') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <hr>
                                <div class="form-group row">
                                    <div class="col-md-12 mb-2">
                                        <label for="check_all" style="cursor: pointer">
                                            <input type="checkbox" name="check_all" id="check_all" style="transform: scale(1.5, 1.5)">&nbsp;&nbsp;&nbsp;<strong>Check all Permissions</strong>
                                        </label>
                                        <hr class="mt-0 pt-0">
                                    </div>

                                    <div class="col-md-12">
                                        <div class="row">
                                            @php
                                                $chunk_counter = 0;
                                            @endphp
                                            @if(isset($modules[0]))
                                            @foreach($modules as $key => $module)
                                            @php
                                                $modulePermissions = collect(Spatie\Permission\Models\Permission::where('module', $module)->get())->chunk(10)
                                            @endphp
                                            @if(isset($modulePermissions[0]))
                                                @foreach($modulePermissions as $chunk)
                                                @php
                                                    $chunk_counter++;
                                                @endphp
                                                <div class="col-3 mb-3">
                                                    <h5 class="">
                                                        <label for="check_all_module-{{ $chunk_counter  }}" style="cursor: pointer">
                                                            <input type="checkbox" class="check-all-module" data-counter="{{ $chunk_counter  }}" id="check_all_module-{{ $chunk_counter  }}" style="transform: scale(1.25, 1.25)">&nbsp;&nbsp;&nbsp;<strong>{{ $module }}</strong>
                                                        </label>
                                                    </h5>
                                                    @foreach($chunk as $permission)
                                                    <label>
                                                        <input name="permission[]" type="checkbox" value="{{ $permission->id }}" class="name module-permissions-{{ $chunk_counter }} permissions" {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>&nbsp;
                                                        {{ $permission->name }}
                                                    </label>
                                                    <br/>
                                                    @endforeach
                                                </div>
                                                @endforeach
                                            @endif
                                            @endforeach
                                            @endif
                                        </div>
                                    </div>
                                        
                                    <div class="col-md-12">
                                        <div class="row">
                                            @php
                                                $chunk_counter = 0;
                                            @endphp
                                            @if(isset($permissions[0]))
                                            @foreach($permissions as $chunk)
                                            @php
                                                $chunk_counter++;
                                            @endphp
                                                <div class="col-3 mb-3">
                                                    <h5 class="">
                                                        <label for="check_all_permission-{{ $chunk_counter  }}" style="cursor: pointer">
                                                            <input type="checkbox" class="check-all-permission" data-counter="{{ $chunk_counter  }}" id="check_all_permission-{{ $chunk_counter  }}" style="transform: scale(1.25, 1.25)">&nbsp;&nbsp;&nbsp;<strong>Allow Permissions</strong>
                                                        </label>
                                                    </h5>
                                                    @foreach($chunk as $permission)
                                                    <label>
                                                        <input name="permission[]" type="checkbox" value="{{ $permission->id }}" class="name permission-permmissions-{{ $chunk_counter }} permissions" {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>&nbsp;
                                                        {{ $permission->name }}
                                                    </label>
                                                    <br/>
                                                    @endforeach
                                                </div>
                                            @endforeach
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="kt-portlet__foot form-footer">
                                <div class="kt-form__actions">
                                    <div class="row">

                                        <div class="col-12">
                                            <button type="submit" class="btn btn-warning pull-right">Update</button>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            {!! Form::close() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END WRAPPER CONTENT ------------------------------------------------------------------------->

@endsection

@section('page-script')
    <script>
        $(document).ready(function() {
            $('#check_all').change(function () {
                if($('#check_all').is(':checked')){
                    $('.permissions').prop('checked', true);
                    $('.check-all-module').prop('checked', true);
                }else{
                    $('.permissions').prop('checked', false);
                    $('.check-all-module').prop('checked', false);
                }
            });

            $('.check-all-module').change(function(event) {
                if($(this).is(':checked')){
                    $('.module-permissions-'+$(this).attr('data-counter')).prop('checked', true);
                }else{
                    $('.module-permissions-'+$(this).attr('data-counter')).prop('checked', false);
                }
            });

            $('.check-all-permission').change(function(event) {
                if($(this).is(':checked')){
                    $('.permission-permissions-'+$(this).attr('data-counter')).prop('checked', true);
                }else{
                    $('.permission-permissions-'+$(this).attr('data-counter')).prop('checked', false);
                }
            });
        }); 

        (function ($) {
            "use script";
            $('[data-toggle="tooltip"]').tooltip();
            const form = document.getElementById('requisitionForm');
            const tableContainer = document.getElementById('dataTable').querySelector('tbody');

            const showAlert = (status, error) => {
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
                    if(value)form.reset();
            });
            };

        })(jQuery)
    </script>
@endsection