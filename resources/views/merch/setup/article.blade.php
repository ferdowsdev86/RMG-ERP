@extends('merch.layout')
@section('title', 'Article Construction & Composition')
@push('css')
<style type="text/css">
    @media only screen and (max-width: 767px) {
        .dataTables_wrapper .col-sm-12{width: 100%; overflow-x: auto; display: block;}
    }
</style>
@endpush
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
                <li class="active"> Article Construction & Composition </li>
            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <div class="row">
            <div class="col-sm-4">

                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Article Construction & Composition</h6>
                    </div>
                    <div class="panel-body">
                        <form class="form-horizontal" role="form" method="post" action="{{ url('merch/setup/article_store')}}" enctype="multipart/form-data">
                            {{ csrf_field() }}

                            <div class="form-group has-required has-float-label select-search-group">
                              {{Form::select('supplier', $supplier, $supId, [ 'id' => 'supplier', 'placeholder' => 'Select Supplier', 'class' => 'form-control filter', 'required'])}}
                              <label for="supplier" > Supplier </label>

                            </div>
                            <div class="form-group has-required has-float-label">
                                <input type="text" id="art_name" name="art_name" placeholder="Enter Article Name " class="form-control" autocomplete="off" required="" />
                                <label for="art_name" > Article Name </label>
                            </div>
                            <div class="form-group has-required has-float-label">
                                <input type="text" id="composition" name="composition" placeholder="Enter Composition Name " class="form-control" autocomplete="off" />
                                <label for="composition" > Composition </label>
                            </div>
                            <div class="form-group has-required has-float-label">
                                <input type="text" id="art_construction" name="art_construction" placeholder="Enter Construction Name " class="form-control" autocomplete="off" />
                                <label for="art_construction" > Construction </label>
                            </div>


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
                    <div class="panel-body table-responsive"  style="margin-bottom: 5px;">
                        <table id="global-datatable" class="table table-bordered  table-hover">
                            <thead>
                                <tr>
                                    <th>SL.</th>
                                    <th width="20%">Supplier</th>
                                    <th width="20%">Article</th>
                                    <th width="20%">Construction</th>
                                    <th width="20%">Composition</th>
                                    <th width="20%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i=0; @endphp
                                @foreach($articleList AS $article)
                                  <tr id="row-{{ $article->id }}">
                                    <td>{{ ++$i }}</td>
                                    <td id="sup_name-{{ $article->id }}">{{ $article->sup_name }}</td>
                                    <td id="art_name-{{ $article->id }}">{{ $article->art_name }}</td>
                                    <td id="construction_name-{{ $article->id }}">{{ $article->construction_name }}</td>
                                    <td id="comp_name-{{ $article->id }}">{{ $article->comp_name }}</td>

                                    <td width="20%">
                                        <div class="btn-group">
                                            <a type="button" class='btn btn-sm btn-primary text-white article-update' title="Update" data-supplierId="{{ $article->mr_supplier_sup_id }}" data-articlename="{{ $article->art_name }}" data-id="{{ $article->id }}" data-construction="{{ $article->construction_name }}" data-compname="{{ $article->comp_name }}" data-suppliername="{{ $article->sup_name }}" id="sample-click-{{ $article->id }}"><i class="ace-icon fa fa-pencil bigger-120"></i></a>

                                            {{-- <a href="{{ url('merch/setup/article_delete/'.$article->id) }}" class='btn btn-sm btn-danger' onclick="return confirm('Are you sure?')"><i class="fa fa-trash"></i></a> --}}
                                        </div>
                                    </td>
                                  </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>


                    <div class="popover bs-popover-left content-section-popover popover-left" id="content-section-popover" role="tooltip" id="popover" x-placement="left" style="display:none;position:absolute;z-index:10; width: 100%; box-shadow: 0px 1px 7px 1px;">
                        <div class="arrow" style="top: 37px;"></div>
                        <h3 class="popover-header"><span id="popover-header"></span>  <i class="fa fa-close popover-close"></i></h3>
                        <div class="popover-body">
                            <br>
                            <div class="form-group has-float-label has-required select-search-group">
{{--                                {{ Form::select('articleid', $productList, null, ['placeholder'=>'Select Product Type','id'=>'productTypeId','class'=> 'form-control', 'required']) }}--}}
                                {{Form::select('supplierInfo', $supplier, $supId, [ 'id' => 'supplierId', 'placeholder' => 'Select Supplier', 'class' => 'form-control filter', 'required'])}}

                                <label for="productTypeId">Supplier Type</label> {{ $supId }}
                            </div>
                            <input type="hidden" id="articleId" value="">

                            <div class="form-group has-required has-float-label">
                                <input type="text" id="articleName" name="art_name" placeholder="Enter Article Name " class="form-control" autocomplete="off" required="" />
                                <label for="art_name" > Article Name </label>
                            </div>
                            <div class="form-group has-required has-float-label">
                                <input type="text" id="compName" name="composition" placeholder="Enter Composition Name " class="form-control" autocomplete="off" />
                                <label for="compName" > Composition </label>
                            </div>
                            <div class="form-group has-required has-float-label">
                                <input type="text" id="constructionName" name="art_construction" placeholder="Enter Construction Name " class="form-control" autocomplete="off" />
                                <label for="constructionName" > Construction </label>
                            </div>
                        </div>
                        <div class="popover-footer">

                            <button type="button" class="btn btn-outline-success btn-sm sample-change-btn" data-status="2" style="font-size: 13px; margin-left: 7px; margin-bottom: 8px;"><i class="fa fa-save"></i> Save</button>
                            <button type="button" class="btn btn-outline-danger btn-sm sample-close-btn" data-status="2" style="font-size: 13px; margin-left: 7px; margin-bottom: 8px;"><i class="fa fa-close"></i> Cancel</button>
                        </div>
                    </div>



                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

@push('js')

    <script type="text/javascript">

        $(document).on("click", ".article-update", function(e) {
            var top = e.pageY-265;
            var left = e.pageX-1000;
            var id = $(this).data('id');

            var supplierId = $("#sample-click-"+id).attr('data-supplierId');
            var compName = $("#sample-click-"+id).attr('data-compname');
            var constructionName = $("#sample-click-"+id).attr('data-construction');
            var articleId = $("#sample-click-"+id).attr('data-id');
            var articleName = $("#sample-click-"+id).attr('data-articlename');

            $("#popover-header").html(articleName);
            $("#articleName").val(articleName); //done
            $("#compName").val(compName);
            $("#constructionName").val(constructionName);
            $("#articleId").val(articleId);
            $('#supplierId').val(supplierId).trigger('change');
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
            var articleId = $("#articleId").val();
            $.ajax({
                url : "{{ url('merch/setup/article_update_ajax') }}",
                type: 'post',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                data: {
                    articleId: $("#articleId").val(),
                    articleName: $("#articleName").val(),
                    compName: $("#compName").val(),
                    constructionName: $("#constructionName").val(),
                    supplierId: $("#supplierId").val()
                },
            {{--
                data-supplierId="{{ $article->mr_supplier_sup_id }}"
                data-articlename="{{ $article->art_name }}"
                data-id="{{ $article->id }}"
                data-construction="{{ $article->construction_name }}"
                data-compname="{{ $article->comp_name }}"
                data-suppliername="{{ $article->sup_name }}"
                id="sample-click-{{ $article->id }}
                    --}}
                success: function(data)
                {
                    // console.log(data)
                    $('.app-loader').hide();
                    $.notify(data.msg, data.type);
                    if(data.type === 'success'){
                        $("#sup_name-"+articleId).html(data.articleList['sup_name']);
                        $("#art_name-"+articleId).html(data.articleList['art_name']);
                        $("#construction_name-"+articleId).html(data.articleList['construction_name']);
                        $("#comp_name-"+articleId).html(data.articleList['comp_name']);
                        $("#sample-click-"+articleId).attr('data-supplierId', $("#supplierId").val());
                        $("#sample-click-"+articleId).attr('data-construction', $("#constructionName").val());
                        $("#sample-click-"+articleId).attr('data-compname', $("#compName").val());
                        $("#sample-click-"+articleId).attr('data-id', $("#articleId").val());
                        $("#sample-click-"+articleId).attr('data-articlename', $("#articleName").val());

                        setTimeout(function() {
                            $("#row-"+articleId).addClass('highlight');
                            $(".content-section-popover").hide();
                        }, 200);
                    }
                },
                error: function(reject)
                {
                    $.notify(reject, 'error');
                }
            });
        });


    </script>

@endpush
@endsection

