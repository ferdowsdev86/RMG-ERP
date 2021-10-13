<div class="row">
    <div class="col-sm-12">
        
        <div class="panel panel-info">
            <div class="panel-heading">
                <h6>Booking Terms Edit</h6>
            </div>
            <div class="panel-body">
                <form class="form-horizontal" role="form" method="post" action="{{ url('merch/setup/booking_terms_update')}}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group has-required has-float-label select-search-group">
                        
                        <input type="hidden" name="supplier_id_update" value="{{ isset($bookingTerms[0]->supplier_id)?$bookingTerms[0]->supplier_id:'' }}"/>
                        <input type="text" id="sup_id_edit" name="supplier_id" placeholder="" class="form-control" value="{{ isset($bookingTerms[0]->supplier_id)?$supplier[$bookingTerms[0]->supplier_id]:'' }}" readonly/>
                        <label for="sup_id_edit"> Supplier Name  </label>
                    </div>
                    @php
                        $i=0;
                    @endphp
                    @foreach ($bookingTerms as $term)
                    <input type="hidden" name="term_id[]" value="{{ $term->id }}">
                    <div class="row">
                        <div class="col-4">
                          <div class="form-group has-required has-float-label">
                            <input type="text" id="terms_title_edit_0" name="terms_title[]" placeholder="Enter Terms Title" class="form-control" value="{{ $term->term_title }}" autocomplete="off" required/>
                            <label for="terms_title_edit_0" > Title </label>
                            
                          </div>
                        </div>
                        <div class="col-6">
                          <div class="form-group has-required has-float-label">
                            <input type="text" id="terms_details_edit_0" name="terms_details[]" placeholder="Enter Term Details" class="form-control" value="{{ $term->term_details }}" autocomplete="off" required/>
                            <label for="terms_details_edit_0" > Details </label>
                            <div class="msg" style="color: red"></div>
                          </div>
                        </div>
                        <div class="col-1 pl-0">
                          
                          <div class="form-check">
                            <input class="form-check-input" type="radio" name="term_status_{{ $i }}" id="bold_term_status_edit_0" value="1" @if ($term->status ==1)checked @endif>
                            <label class="form-check-label" for="bold_term_status_edit_0">
                              Bold
                            </label>
                          </div>
                          <div class="form-check">
                            <input class="form-check-input" type="radio" name="term_status_{{ $i }}" id="red_term_status_edit_0" value="2" @if ($term->status ==2)checked @endif>
                            <label class="form-check-label" for="red_term_status_edit_0">
                              Red
                            </label>
                          </div>
                        </div>
                        <div class="col-1">
                            <button type="button" class="btn btn-sm btn-outline-success AddBtn_bu_edit form">+</button>
                            <button type="button" class="btn btn-sm btn-outline-danger RemoveBtn_bu_edit">-</button>
                        </div>
                      </div>
                      @php
                          $i++;
                      @endphp
                    @endforeach
                    <div id="addTerms_edit"></div>
                    
                    <div class="form-group">
                        <button class="btn btn-outline-success" type="submit">
                            <i class="fa fa-save"></i> Update
                        </button>
                    </div>                                 
                </form>  
            </div>
        </div>
    </div>
</div><!-- /.page-content -->

<script>
var i=1000;
$(".AddBtn_bu_edit").on('click',function(){
  html = '<div class="row"><div class="col-4"><div class="form-group has-required has-float-label">';
  html += '<input type="text" id="terms_title_edit_'+i+'" name="terms_title[]" placeholder="Enter Terms Title" class="form-control" required/>';
  html += '<label for="terms_title_edit_'+i+'">Title </label>';
  html += '<div class="msg" style="color: red"></div>';
  html += '</div></div>';

  html += '<div class="col-6">';
  html += '<div class="form-group has-required has-float-label">';
  html += '<input type="text" id="terms_details_edit_'+i+'" name="terms_details[]" placeholder="Enter Term Details" class="form-control" autocomplete="off" required/>';
  html += '<label for="terms_details_edit_'+i+'">Details</label>';
  html += '</div></div>';
  html += '<div class="col-1 pl-0"><div class="form-check">';
  html += '<input class="form-check-input" type="radio" name="term_status_'+i+'" id="bold_term_status_edit_'+i+'" value="1">';
  html += '<label class="form-check-label" for="bold_term_status_edit_'+i+'">Bold</label></div>';
  html += '<div class="form-check">';
  html += '<input class="form-check-input" type="radio" name="term_status_'+i+'" id="red_term_status_edit_'+i+'" value="2">';
  html += '<label class="form-check-label" for="red_term_status_edit_'+i+'">Red</label></div></div>';
  html += '<div class="col-1">';
  html += '<button type="button" class="btn btn-sm btn-outline-success AddBtn_bu_edit form">+</button> <button type="button" class="btn btn-sm btn-outline-danger RemoveBtn_bu_edit">-</button></div></div>';
  


  $('#addTerms_edit').append(html);
  i++;
});

$('body').on('click', '.RemoveBtn_bu_edit', function(){
    $(this).parent().parent().remove();
});
</script>