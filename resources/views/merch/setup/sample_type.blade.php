@extends('merch.layout')
@section('title', 'Sample Type')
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
                    <li class="active"> Sample Type </li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <div class="row">
                <div class="col-12">

                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <h6>Sample Type</h6>
                        </div>
                        <div class="panel-body">
                            <form class="form-horizontal" role="form" method="post"
                                action="{{ url('merch/setup/sampletypestore') }}" enctype="multipart/form-data">
                                {{ csrf_field() }}


                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="form-group has-required has-float-label">
                                            <input type="text" id="sample0" name="sample_name[0]"
                                                placeholder="Enter Sample Type" class="form-control" autocomplete="off"
                                                required />
                                            <label for="sample0"> Sample Type </label>
                                            <div class="msg" style="color: red"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class=" form-group has-required has-float-label select-search-group">


                                            {{ Form::select('review[0]', [1 => 'Enable', 0 => 'Disable'], null, ['placeholder' => 'Select Review Status', 'id' => 'review_status0', 'class' => 'form-control', 'required']) }}
                                            <label for="review_status0"> Review </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group has-required has-float-label select-search-group">

                                            {{ Form::select('s_type[0]', [1 => 'Bulk', 2 => 'Development', 3 => 'Bulk & Development'], null, ['placeholder' => 'Select Sample', 'id' => 's_type0', 'class' => 'form-control', 'required']) }}
                                            <label for="s_type0"> Sample</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-1">
                                        <button type="button" class="btn btn-xs btn-outline-success AddBtn_bu">+</button>
                                    </div>
                                </div>
                                <div id="addSample"></div>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="form-group has-required has-float-label select-search-group px-3">

                                            {{ Form::select('buyer', $buyer, null, ['placeholder' => 'Select Buyer', 'id' => 'bid', 'class' => 'form-control', 'required']) }}
                                            <label for="bid"> Buyer Name </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-9">
                                        <div class="form-group col-sm-4">
                                            <button class="btn btn-outline-success" type="submit">
                                                <i class="fa fa-save"></i> Save
                                            </button>
                                        </div>
                                    </div>


                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="panel panel-info">
                        <div class="panel-body table-responsive" style="margin-bottom: 5px;">
                            <table id="global-datatable" style="width:100%" class="table table-bordered  table-hover">
                                <thead>
                                    <tr>
                                        <th>Sl.</th>
                                        <th>Buyer Name</th>
                                        <th>Sample Type</th>
                                        <th>Review Status</th>
                                        <th>Sample</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i=0; @endphp
                                    @foreach ($sample as $type)
                                        <tr id="row-{{ $type->sample_id }}">
                                            <td>{{ ++$i }}</td>
                                            <td id="sample-buyer-{{ $type->sample_id }}">{!! $type->b_name !!}</td>
                                            <td id="sample-name-{{ $type->sample_id }}">{{ $type->sample_name }}</td>
                                            <td id="sample-review-{{ $type->sample_id }}">
                                                @if ($type->review_status == '1')
                                                    Enable
                                                @elseif ($type->review_status == '0')
                                                    Disable
                                                @endif
                                            </td>
                                            <td id="sample-type-{{ $type->sample_id }}">
                                                @if ($type->sample_types == '1')
                                                    Bulk
                                                @elseif ($type->sample_types == '2')
                                                    Development
                                                @elseif ($type->sample_types == '3')
                                                    Bulk & Development
                                                @endif



                                                {{-- {{ $type->sample_types }} --}}
                                            </td>
                                            <td width="20%">
                                                <div class="btn-group">
                                                    <a type="button" class='btn btn-sm btn-primary text-white simple-update'
                                                        title="Update" data-simple="{{ $type->sample_name }}"
                                                        data-id="{{ $type->sample_id }}"
                                                        data-buyerid="{{ $type->b_id }}"
                                                        data-review_status="{{$type->review_status}}"
                                                        data-sample_types="{{$type->sample_types}}"
                                                        id="sample-click-{{ $type->sample_id }}"><i
                                                            class="ace-icon fa fa-pencil bigger-120"></i></a>
                                                    {{-- <a href="{{ url('merch/setup/sampletypedelete/'.$type->sample_id) }}" type="button" class='btn btn-sm btn-danger' onclick="return confirm('Are you sure you want to delete this Sample Type?');" title="Delete"><i class="ace-icon fa fa-trash bigger-120"></i></a> --}}
                                                </div>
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
                                <div class="form-group has-float-label has-required select-search-group">
                                    {{ Form::select('buyer_id', $buyer, null, ['placeholder' => 'Select Buyer', 'id' => 'buyerEdit', 'class' => 'form-control', 'required']) }}
                                    <label for="buyerEdit">Buyer</label>
                                </div>
                                <input type="hidden" id="sampleid" value="">
                                <div class="form-group has-required has-float-label">
                                    <input type="text" id="edit_sample" name="sample_name" placeholder="Enter Sample Type"
                                        class="form-control" autocomplete="off" />
                                    <label for="sample"> Sample Type </label>
                                    <div class="msg" style="color: red"></div>
                                </div>

                                <div class=" form-group has-required has-float-label select-search-group">


                                    {{ Form::select('edit_review', [1 => 'Enable', 0 => 'Disable'], null, ['placeholder' => 'Select Review Status', 'id' => 'edit_review_status', 'class' => 'form-control', 'required']) }}
                                    <label for="edit_review_status"> Review </label>
                                </div>


                                <div class="form-group has-required has-float-label select-search-group">

                                    {{ Form::select('edit_s_type', [1 => 'Bulk', 2 => 'Development', 3 => 'Bulk & Development'], null, ['placeholder' => 'Select Sample', 'id' => 'edit_s_type', 'class' => 'form-control', 'required']) }}
                                    <label for="edit_s_type"> Sample</label>
                                </div>

                            </div>
                            <div class="popover-footer">

                                <button type="button" class="btn btn-outline-success btn-sm sample-change-btn"
                                    data-status="2" style="font-size: 13px; margin-left: 7px; margin-bottom: 8px;"><i
                                        class="fa fa-save"></i> Save</button>
                                <button type="button" class="btn btn-outline-danger btn-sm sample-close-btn" data-status="2"
                                    style="font-size: 13px; margin-left: 7px; margin-bottom: 8px;"><i
                                        class="fa fa-close"></i> Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- /.page-content -->
        </div>
    </div>

    @push('js')
        <script type="text/javascript">
            $(document).ready(function() {

                ///Data TAble Color
                $('#dataTables').DataTable({
                    responsive: true,
                    dom: "<'row'<'col-sm-6'l><'col-sm-6'f>>tp",
                });

                ///Is Buyer name sample type exists
                $("#sample_name").keyup(function() {

                    var msg = $("#msg");
                    var bid = $("#bid").val();

                    // Action Element list
                    $.ajax({
                        url: "{{ url('merch/setup/sampletypecheck') }}",
                        type: 'get',
                        data: {
                            keyword: $(this).val(),
                            b_id: bid
                        },
                        success: function(data) {
                            if (data == 1) {
                                msg.html("This Sample Type Already exists");
                                $("#sample_name").val("");
                            } else {
                                msg.html("");
                            }

                        },
                        error: function() {
                            alert('failed...');
                        }
                    });

                });
                ///
            });




            var i = 1;
            $(".AddBtn_bu").on('click', function() {
                html = '<div class="row"><div class="col-sm-3"><div class="form-group has-required has-float-label">';
                html += '<input type="text" id="sample' + i +
                    '" name="sample_name[' + i +
                    ']" placeholder="Enter Sample Type" class="form-control sample_name" required/>';
                html += '<label for="sample' + i + '"> Sample Type </label>';
                html += '<div class="msg" style="color: red"></div>';
                html += '</div></div>';

                html += '<div class="col-sm-4">';
                html += '<div class=" form-group has-required has-float-label select-search-group">';

                html += '<select name="review[' + i + ']" id="review_status' + i + '" class="form-control" required>';
                html += '<option value="">Select Review Status</option>';
                html += '<option value="1">Enable</option>';
                html += '<option value="0">Disable</option>';
                html += '</select>';




                html += '<label for="review_status' + i + '"> Review </label>';
                html += '</div></div>';

                html += '<div class="col-sm-4">';
                html += '<div class=" form-group has-required has-float-label select-search-group">';

                html += '<select name="s_type[' + i + ']" id="s_type' + i + '" class="form-control" required >';
                html += '<option value="">Select Sample</option>';
                html += '<option value="1">Bulk</option>';
                html += '<option value="2">Development</option>';
                html += '<option value="3">Bulk & Development</option>';
                html += '</select>';



                html += '<label for="s_type' + i + '"> Sample </label>';
                html += '</div></div>';





                html +=
                    '<div class="col-1"><button type="button" class="btn btn-xs btn-outline-danger RemoveBtn_bu">-</button></div></div>';

                $('#addSample').append(html);
                $('#sample' + i).focus();
                $('select').select2();
                i++;
            });

            $('body').on('click', '.RemoveBtn_bu', function() {
                $(this).parent().parent().remove();
            });
            $(document).on("click", ".simple-update", function(e) {
                // var top = e.pageY - 165;
                // var left = e.pageX - 1000;
                var top = 200;
                var left = e.pageX - 1000;
                var id = $(this).data('id');

                var name = $("#sample-click-" + id).attr('data-simple');
                var buyerid = $("#sample-click-" + id).attr('data-buyerid');
                var review_status = $("#sample-click-" + id).attr('data-review_status');
                var sample_types = $("#sample-click-" + id).attr('data-sample_types');
// console.log(review_status);
                $("#popover-header").html(name);
                $("#sample").val(name);
                $("#edit_sample").val(name);
                $("#sampleid").val(id);
                $("#edit_review_status").val(review_status).trigger('change');
                $("#edit_s_type").val(sample_types).trigger('change');

                $('#buyerEdit').val(buyerid).trigger('change');

                // Show context menu
                $("#content-section-popover").toggle(100).css({
                    top: top + "px",
                    left: left + "px"
                });

                return false;
            });
            $(document).on("click", ".popover-close, .sample-close-btn", function(e) {
                $(".content-section-popover").hide();
            });

            $(document).on("click", ".sample-change-btn", function(e) {
                $('.app-loader').show();
                var sample_id = $("#sampleid").val();
                $.ajax({
                    url: "{{ url('merch/setup/sampletypeupdate-ajax') }}",
                    type: 'post',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    data: {
                        sample_id: $("#sampleid").val(),
                        sample_name: $("#edit_sample").val(),
                        b_id: $("#buyerEdit").val(),
                        review_status:$("#edit_review_status").val(),
                        sample_types:$("#edit_s_type").val(),
                    },
                    success: function(data) {
                        $('.app-loader').hide();
                        $.notify(data.msg, data.type);
                        if (data.type === 'success') {
                            // $("#sample-buyer-" + sample_id).html(data.buyer_name);
                            // $("#sample-name-" + sample_id).html($("#sample").val());
                            // $("#sample-click-" + sample_id).attr('data-simple', $("#sample").val());
                            // $("#sample-click-" + sample_id).attr('data-buyerid', $("#buyerEdit").val());

                            // setTimeout(function() {
                            //     $("#row-" + sample_id).addClass('highlight');
                            //     $(".content-section-popover").hide();
                            // }, 200);
                            location.reload();
                        }
                    },
                    error: function(reject) {
                        $.notify(reject, 'error');
                    }
                });
            });
        </script>
    @endpush
@endsection
