@push('css')
    <style type="">
        .bs-popover-right > .arrow, .bs-popover-auto[x-placement^=right] > .arrow {
            top: 5%;
        }
        .popover {
            max-width: none;
        }

        .bs-popover-bottom > .arrow, .bs-popover-auto[x-placement^=bottom] > .arrow {
        left: 50%;
        }
    </style>
@endpush

<!-- <div class="wrapper center-block">
  <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
      <div class="panel panel-default">
        <div class="panel-heading active" role="tab" id="headingOne">
          <h4 class="panel-title">
            <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne" style="display: block; font-size: 13px;">
              Style Info
            </a>
          </h4>
        </div>
        <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
          <div class="panel-body">
            <div class="row">
                <div class="col-sm-10">
                    <table class="table custom-font-table detailTable" width="50%" cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <th>Production Type</th>
                            <td>{{-- (!empty($style->stl_type)?($style->stl_type=='Development'?'Development':'Bulk'):null) --}}</td>
                            <th>Style Reference 1</th>
                            <td>{!! (!empty($style->stl_no)?$style->stl_no:null) !!}</td>
                            <th>Operation</th>
                            <td>{{ (!empty($operations->name)?$operations->name:null) }}</td>
                        </tr>
                        <tr>
                            <th>Buyer</th>
                            <td>{!! (!empty($style->mr_buyer_b_id)?$getBuyer[$style->mr_buyer_b_id]->b_name:null) !!}</td>
                            <th>SMV/PC</th>
                            <td>{{ (!empty($style->stl_smv)?$style->stl_smv:null) }}</td>
                            <th>Special Machine</th>
                            <td>{{ (!empty($machines->name)?$machines->name:null) }}</td>
                        </tr>
                        <tr>
                            <th>Style Reference 2</th>
                            <td>{!! (!empty($style->stl_product_name)?$style->stl_product_name:null) !!}</td>
                            <th>Sample Type</th>
                            <td>{{ (!empty($samples->name)?$samples->name:null) }}</td>
                            <th>Description</th>
                            <td>{{ (!empty($style->stl_description)?$style->stl_description:null) }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-sm-2">
                    @php
                        $image = style_picture($style);
                    @endphp
                    <a href="{{ asset($image) }}" target="_blank">
                        <img class="thumbnail" height="100px" src="{{ asset($image) }}" alt=""/>
                    </a>
                </div>
            </div>
          </div>
        </div>
      </div>

    </div>
</div> -->
<!-- <button class="btn ml-5 btn-success-warning"
            data-container="body"
            data-toggle="popover"
            data-placement="right"
            data-trigger="hover"
            title="style info"
            data-content="this is a popover"
            >hover</button> -->


<button type="button" class="btn btn-sm style-info" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="color: #089baa;font-weight: bold;"> Style Info </button>

<div class="popover bs-popover-bottom  popover-info-content" role="tooltip" id="popover-" x-placement="bottom"style="display:none;position: absolute; z-index: 5; left: 15%; width: auto;top: 15%;" >

    <div class="arrow" style=""></div>
    <h3 class="popover-header"> Style Information </h3>
    <div class="popover-body">
        <div class="panel-body">
            <div class="row">
                <div class="col-sm-10">
                    <table class="table custom-font-table detailTable" width="50%" cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <th>Production Type</th>
                            <td>{{-- (!empty($style->stl_type)?($style->stl_type=='Development'?'Development':'Bulk'):null) --}}</td>
                            <th>Style Reference 1</th>
                            <td>{!! (!empty($style->stl_no)?$style->stl_no:null) !!}</td>
                            <th>Operation</th>
                            <td>{{ (!empty($operations->name)?$operations->name:null) }}</td>
                        </tr>
                        <tr>
                            <th>Buyer</th>
                            <td>{!! (!empty($style->mr_buyer_b_id)?$getBuyer[$style->mr_buyer_b_id]->b_name:null) !!}</td>
                            <th>SMV/PC</th>
                            <td>{{ (!empty($style->stl_smv)?$style->stl_smv:null) }}</td>
                            <th>Special Machine</th>
                            <td>{{ (!empty($machines->name)?$machines->name:null) }}</td>
                        </tr>
                        <tr>
                            <th>Style Reference 2</th>
                            <td>{!! (!empty($style->stl_product_name)?$style->stl_product_name:null) !!}</td>
                            <th>Sample Type</th>
                            <td>{{ (!empty($samples->name)?$samples->name:null) }}</td>
                            <th>Description</th>
                            <td>{{ (!empty($style->stl_description)?$style->stl_description:null) }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-sm-2">
                    @php
                        $image = style_picture($style);
                    @endphp
                    <a href="{{ asset($image) }}" target="_blank">
                        <img class="thumbnail" height="100px" src="{{ asset($image) }}" alt=""/>
                    </a>
                </div>
            </div>
          </div>
    </div>
    
</div>

@push('js')
    <script>
        $(document).on("click", ".style-info", function(e) {
            $(this).parent().find('.popover-info-content').toggle(100);
            
        });
    </script>
@endpush