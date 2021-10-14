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
                        <div class="col-3">
                          <div class="form-group has-required has-float-label">
                            <input type="text" id="terms_title_edit_0" name="terms_title_old[]" placeholder="Enter Terms Title" class="form-control" value="{{ $term->term_title }}" autocomplete="off" required/>
                            <label for="terms_title_edit_0" > Title </label>
                            
                          </div>
                        </div>
                        <div class="col-5">
                          <div class="form-group has-required has-float-label">
                            <input type="text" id="terms_details_edit_0" name="terms_details_old[]" placeholder="Enter Term Details" class="form-control" value="{{ $term->term_details }}" autocomplete="off" required/>
                            <label for="terms_details_edit_0" > Details </label>
                            <div class="msg" style="color: red"></div>
                          </div>
                        </div>
                        <div class="col-3">
                          
                          <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="term_status_old{{ $i }}" id="bold_term_status_edit_0" value="1" @if ($term->status ==1)checked @endif>
                            <label class="form-check-label" for="bold_term_status_edit_0">
                              Bold
                            </label>
                          </div>
                          <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="term_status_old{{ $i }}" id="red_term_status_edit_0" value="2" @if ($term->status ==2)checked @endif>
                            <label class="form-check-label" for="red_term_status_edit_0">
                              Red
                            </label>
                          </div>
                          <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="term_status_old{{ $i }}" id="normal_term_status_edit_0" value="0" @if ($term->status ==0)checked @endif>
                            <label class="form-check-label" for="normal_term_status_edit_0">
                              Normal
                            </label>
                          </div>
                        </div>
                        <div class="col-1">
                            <button type="button" class="btn btn-sm btn-outline-success AddBtn_bu_edit form">+</button>
                            <button type="button" class="btn btn-sm btn-outline-danger RemoveBtn_bu_edit" data-removed-id="{{ $term->id }}" data-type="edit">-</button>
                        </div>
                      </div>
                      @php
                          $i++;
                      @endphp
                    @endforeach
                    <div id="addTerms_edit"></div>
                    <div id="removeIds"></div>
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
var i=0;


$('body').on('click', '.AddBtn_bu_edit', function(){
  html = '<div class="row"><div class="col-3"><div class="form-group has-required has-float-label">';
  html += '<input type="text" id="terms_title_edit_'+i+'" name="terms_title_new[]" placeholder="Enter Terms Title" class="form-control" required/>';
  html += '<label for="terms_title_edit_'+i+'">Title </label>';
  html += '<div class="msg" style="color: red"></div>';
  html += '</div></div>';

  html += '<div class="col-5">';
  html += '<div class="form-group has-required has-float-label">';
  html += '<input type="text" id="terms_details_edit_'+i+'" name="terms_details_new[]" placeholder="Enter Term Details" class="form-control" autocomplete="off" required/>';
  html += '<label for="terms_details_edit_'+i+'">Details</label>';
  html += '</div></div>';
  html += '<div class="col-3 "><div class="form-check form-check-inline">';
  html += '<input class="form-check-input" type="radio" name="term_status_New'+i+'" id="bold_term_status_edit_'+i+'" value="1">';
  html += '<label class="form-check-label" for="bold_term_status_edit_'+i+'">Bold</label></div>';
  html += '<div class="form-check form-check-inline">';
  html += '<input class="form-check-input" type="radio" name="term_status_New'+i+'" id="red_term_status_edit_'+i+'" value="2">';
  html += '<label class="form-check-label" for="red_term_status_edit_'+i+'">Red</label></div>';
  html += '<div class="form-check form-check-inline">';
  html += '<input class="form-check-input" type="radio" name="term_status_New'+i+'" id="normal_term_status_edit_0'+i+'" value="0" checked>';
  html += '<label class="form-check-label" for="normal_term_status_edit_0'+i+'">Normal</label></div></div>';
  html += '<div class="col-1">';
  html += '<button type="button" class="btn btn-sm btn-outline-success AddBtn_bu_edit form">+</button> <button type="button" class="btn btn-sm btn-outline-danger RemoveBtn_bu_edit" data-type="new">-</button></div></div>';
  


  $('#addTerms_edit').append(html);
  i++;
});

$('body').on('click', '.RemoveBtn_bu_edit', function(){
  if($(this).data('type') === 'edit'){
    var id = $(this).data('removed-id');
    $("#removeIds").append('<input name="remove_id[]" type="text" value="'+id+'">');
  }
    
    $(this).parent().parent().remove();
});
</script>