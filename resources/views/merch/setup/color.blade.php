@extends('merch.layout')
@section('title', 'Material Color')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#"> Merchandising </a>
                    </li>
                    <li>
                        <a href="#"> Setup </a>
                    </li>
                    <li>
                        <a href="#"> Materials </a>
                    </li>
                    <li class="active"> Color</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <div class="row">
                <div class="col-lg-2 pr-0">
                    <!-- include library menu here  -->
                    @include('merch.setup.materials')
                </div>
                <div class="col-lg-10 mail-box-detail">
                    <div class="row">
                        <div class="col-sm-4">

                            <div class="panel panel-info">
                                <div class="panel-heading">
                                    <h6>Color</h6>
                                </div>
                                <div class="panel-body">
                                    <form class="form-horizontal" role="form" method="post"
                                          action="{{ url('merch/setup/colorstore')}}" enctype="multipart/form-data">
                                        {{ csrf_field() }}

                                        <div class="form-group has-required has-float-label">
                                            <input type="text" id="march_color" value="{{ old('march_color') }}"
                                                   name="march_color" placeholder="Enter Main Reference"
                                                   class="form-control" autocomplete="off"/>
                                            <label for="march_color"> Main Reference </label>
                                        </div>
                                        <div class="form-group has-float-label">
                                            <input type="text" id="march_color_code"
                                                   value="{{ old('march_color_code') }}" name="march_color_code"
                                                   placeholder="Enter Second Reference" class="form-control"
                                                   autocomplete="off"/>
                                            <label for="march_color_code">Second Reference</label>
                                        </div>
                                        <div class="form-group has-float-label">
                                            <input type="text" id="march_additional_name"
                                                   value="{{ old('march_additional_name') }}"
                                                   name="march_additional_name" placeholder="Enter Additional Reference"
                                                   class="form-control" autocomplete="off"/>
                                            <label for="march_additional_name">Additional Reference</label>
                                        </div>
                                        <div class="form-group has-float-label select-search-group">
                                            {{ Form::select('tape_color',$tape_color, null, ['placeholder'=>'Tape Color','id'=>'tape_color_id','class'=> 'form-control']) }}
                                            <label for="tape_color_id">Tape Color</label>
                                        </div>

                                         <div class="form-group has-float-label select-search-group">
                                            {{ Form::select('art_name',$article, null, ['placeholder'=>'Article','id'=>'march_article_id','class'=> 'form-control']) }}
                                            <label for="march_article_id">Article</label>
                                        </div>

                                        {{-- <div class="form-group has-float-label">
                                            <input type="text" id="march_article" name="march_article" value="{{ old('march_article') }}"
                                                   placeholder="Enter Article" class="form-control" autocomplete="off"/>
                                            <label for="march_article">Article</label>
                                        </div> --}}

                                        {{-- <div id="addmoreAttach">
                                          <div class="form-group">
                                            <label class="col-sm-3 control-label no-padding-right" for="march_file" > Attach File</label>
                                                <div class="col-sm-9">
                                                  <input type="file" name="march_file[]" class="form-control-file col-xs-6 imgInp" data-validation="mime size" data-validation-allowing="docx,doc,pdf,jpeg,png,jpg" data-validation-max-size="1M"                                    data-validation-error-msg-size="You can not upload images larger than 512kb" data-validation-error-msg-mime="You can only upload docx, doc, pdf, jpeg, jpg or png type file">
                                                   <div class="form-group col-xs-6 col-sm-6">
                                                    <!--<img class="colorimage" src="#" alt="Color image" name="colorimagefile[]" />-->
                                                         <button type="button" class="btn btn-sm btn-success AddBtn">+</button>
                                                         <button type="button" class="btn btn-sm btn-danger RemoveBtn" style="width: 33px;">-</button>
                                                   </div>
                                            </div>
                                          </div>
                                        </div>  --}}
                                        <div class="form-group">
                                            <button class="btn btn-outline-success" type="submit">
                                                <i class="fa fa-save"></i> Save
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <div class="panel panel-info">
                                <div class="panel-body table-responsive" style="margin-bottom: 5px;">
                                    <table id="global-datatable" class="table table-bordered  table-hover">
                                        <thead>
                                        <tr>
                                            <th width="5%">SL.</th>
                                            <th width="20%">Main Reference</th>
                                            <th width="15%">Second Reference</th>
                                            <th width="15%">Additional Reference</th>
                                            <th width="15%">Tape Color</th>
                                            <th width="15%">Article</th>
                                            {{-- <th width="30%">Color Image</th>  --}}
                                            <th width="5%">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @php $i=0; @endphp
                                        @foreach($color as $col)
                                        {{-- {{dd($col->article)}} --}}
                                            <tr id="row-{{ $col->clr_id }}">
                                                <td>{{ ++$i }}</td>
                                                <td>{{ $col->clr_name }}</td>
                                                <td>{{ $col->clr_code }}</td>
                                                <td>{{ $col->clr_addt_name }}</td>
                                                <td>{{ $col->tape_clr_id != null ? $tape_color[$col->tape_clr_id]:'' }}</td>
                                                <td>{{ isset($article[$col->article]) ?$article[$col->article]:'' }}</td>

                                                {{-- <td>
                                                  @foreach($col->attached_files AS $file)
                                                  <img src="{{url($file->col_attach_url )}}" width="30" height="30">

                                                  @endforeach
                                                </td> --}}

                                                <td>
                                                    <a type="button"
                                                       class='btn btn-sm btn-primary text-white type-update'
                                                       title="Update" data-id="{{ $col->clr_id }}"
                                                       data-main="{{ $col->clr_name }}"
                                                       data-second="{{ $col->clr_code }}"
                                                       data-additional="{{ $col->clr_addt_name }}"
                                                       id="{{ $col->clr_id }}" data-tape="{{ $col->tape_clr_id}}"
                                                       data-article="{{ $col->article}}"><i
                                                            class="fa fa-pencil"></i></a>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>

                                </div>
                                <div class="popover bs-popover-left content-section-popover popover-left"
                                     id="content-section-popover" role="tooltip" id="popover" x-placement="left"
                                     style="display:none;position:absolute;z-index:1; width: 100%;">
                                    <div class="arrow" style="top: 37px;"></div>
                                    <h3 class="popover-header"><span id="popover-header"></span> <i
                                            class="fa fa-close popover-close"></i></h3>
                                    <div class="popover-body">
                                        <br>
                                        <input type="hidden" id="producttypeid" value="">
                                        <div class="form-group has-required has-float-label">
                                            <input type="text" id="producttype" name="prd_type_name"
                                                   placeholder="Enter Color" class="form-control" autocomplete="off"/>
                                            <label for="producttype"> Color </label>
                                            <div class="msg" style="color: red"></div>
                                        </div>
                                    </div>
                                    <div class="popover-footer">
                                        <button type="button" class="btn btn-outline-success btn-sm sample-change-btn"
                                                data-status="2"
                                                style="font-size: 13px; margin-left: 7px; margin-bottom: 8px;"><i
                                                class="fa fa-save"></i> Save
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-sm sample-close-btn"
                                                data-status="2"
                                                style="font-size: 13px; margin-left: 7px; margin-bottom: 8px;"><i
                                                class="fa fa-close"></i> Cancel
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal -->
            <div class="modal fade" id="exampleModalLong" tabindex="-1" role="dialog"
                 aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Edit Materials Color</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="color_id" value="">
                            <div class="form-group has-required has-float-label">
                                <input type="text" id="main_reference" name="main_reference"
                                       placeholder="Main Reference" class="form-control" autocomplete="off"/>
                                <label for="main_reference">Main Reference </label>
                                <div class="msg" style="color: red"></div>
                            </div>
                            <div class="form-group has-float-label">
                                <input type="text" id="second_reference" name="second_reference"
                                       placeholder="Second Reference" class="form-control" autocomplete="off"/>
                                <label for="second_reference">Second Reference </label>
                                <div class="msg" style="color: red"></div>
                            </div>
                            <div class="form-group has-float-label">
                                <input type="text" id="additional_reference" name="additional_reference"
                                       placeholder="Additional Reference" class="form-control" autocomplete="off"/>
                                <label for="additional_reference">Additional Reference </label>
                                <div class="msg" style="color: red"></div>
                            </div>
                            <div class="form-group has-float-label select-search-group">
                                {{ Form::select('tape_color',$tape_color, null, ['placeholder'=>'Tape Color','id'=>'tape_color','class'=> 'form-control']) }}
                                <label for="tape_color">Tape Color</label>
                            </div>

                            {{-- <div class="form-group has-float-label">
                                <input type="text" id="article" name="march_article" placeholder="Enter Article"
                                       class="form-control" autocomplete="off"/>
                                <label for="article">Article</label>
                            </div> --}}

                             <div class="form-group has-float-label select-search-group">
                                            {{ Form::select('art_name',$article, null, ['placeholder'=>'Article','id'=>'article','class'=> 'form-control']) }}
                                            <label for="article">Article</label>
                            </div>

                        </div>
                        <div class="modal-footer">

                            <button type="button" class="btn btn-outline-success btn-sm sample-change-btn">Update
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.page-content -->
        </div>
    </div>

    @push('js')
        <script type="text/javascript">
            $(document).ready(function () {
                $('#dataTables').DataTable({
                    responsive: true,
                    dom: "<'row'<'col-sm-6'l><'col-sm-6'f>>tp",
                });
                var data = $("#addmoreAttach").html();
                $('body').on('click', '.AddBtn', function () {
                    $("#addmoreAttach").append(data);
                });

                $('body').on('click', '.RemoveBtn', function () {
                    $(this).parent().parent().parent().remove();
                });
            });

            $(document).on("click", ".type-update", function (e) {
                $("#color_id").val($(this).data('id'));
                $("#main_reference").val($(this).data('main'));
                $("#second_reference").val($(this).data('second'));
                $("#additional_reference").val($(this).data('additional'));
                $("#tape_color").val($(this).data('tape')).trigger('change');
                $("#article").val($(this).data('article')).trigger('change');
                $('#exampleModalLong').modal('show');
                $('#tape_color').select2({dropdownParent: $('#exampleModalLong')});
                $('#article').select2({dropdownParent: $('#exampleModalLong')});

            });
            $(document).on("click", ".popover-close, .sample-close-btn", function (e) {
                $(".content-section-popover").hide();
            });

            $(document).on("click", ".sample-change-btn", function (e) {

                var clr_id = $("#producttypeid").val();
                $.ajax({
                    url: "{{ url('merch/setup/item_update-ajax') }}",
                    type: 'post',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    data: {
                        clr_id: $("#color_id").val(),
                        main_reference: $("#main_reference").val(),
                        second_reference: $("#second_reference").val(),
                        additional_reference: $("#additional_reference").val(),
                        march_article: $("#article").val(),
                        tape_color: $("#tape_color").val()
                    },
                    success: function (data) {
                        $.notify(data.msg, data.type);
                        if (data.type === 'success') {
                            $('#exampleModalLong').modal('hide');
                            location.reload();
                        }
                    },
                    error: function (reject) {
                        let response = JSON.parse(reject.responseText);
                        $.each(response.errors, function(key, value) {
                            $.notify(value, 'error');
                        });

                    }
                });
            });
            $(document).mouseup(function (e) {
                var content = $(".content-section-popover");
                if (!content.is(e.target) && content.has(e.target).length === 0) {
                    content.hide();
                }

            });

            function readURL(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function (e) {
                        $('.colorimage').attr('src', e.target.result);
                    }

                    reader.readAsDataURL(input.files[0]);
                }
            }

            $(".imgInp").change(function () {
                readURL(this);
            });
        </script>
    @endpush
@endsection
