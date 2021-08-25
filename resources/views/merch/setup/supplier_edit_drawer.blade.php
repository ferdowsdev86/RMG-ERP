
          <div class="panel-body pb-0">
            <form class="form-horizontal"  method="POST" action="{{ url('merch/setup/supplier_update') }}"  role="form"  enctype="multipart/form-data">
                                    {{ csrf_field() }} 
                                    <input type="hidden" name="sup_id" value="{{$supplier->sup_id}}">
                                    
                                    <div class="row">
                                        <input type="hidden" name="unit_id" value="{{ $unit_id }}">
                                        <div class="offset-3 col-6">
                                          <div class="row">
                                            <div class="col-sm-8">
                                              <div class="form-group has-float-label has-required">
                                                  <input type="text" class=" form-control" id="sup_name_edit" name="sup_name" placeholder="Enter Supplier Name" value="{{$supplier->sup_name}}" autocomplete="off" required />
                                                <label for="sup_name_edit">Supplier Name</label>
                                              </div>
                                              <div class="form-group has-float-label has-required select-search-group">
                                                {{ Form::select('cnt_id', $countryList, $supplier->cnt_id, ['placeholder'=>'Select Country Name','id'=>'country_id_edit','class'=> 'form-control filter', 'required']) }}        
                                                <label for="country_id_edit">Country</label>
                                              </div>
                                              <div class="form-group has-float-label has-required">
                                                <textarea name="sup_address" id="sup_address_edit" rows="1" class="form-control" placeholder="Supplier Address" required>{{ $supplier->sup_address}}</textarea>
                                                <label for="sup_address_edit">Supplier Address</label>
                                              </div>
                                              @foreach($sup_contact AS $contact)
                                              <div class="row">
                                                <div class="col-10 pr-0">
                                                  <div class="form-group has-required has-float-label">
                                                    <input type="hidden" name="scp_id[]" value="{{$contact->scp_id}}">
                                                    <input type="text" id="contact_edit0" name="scp_details[]" value="{{ $contact->scp_details }}" placeholder="Enter Contact Person (Name, Cell No, Email)" class="form-control" autocomplete="off" required />
                                                    <label for="contact_edit0" > Contact Person </label>
                                                  </div>
                                                </div>
                                                <div class="col-2">
                                                  <button type="button" class="btn btn-sm btn-outline-success AddBtnEdit_bu">+</button>
                                                </div>
                                              </div>
                                              @endforeach
                                              
                                              <div id="addAddress_edit"></div>
                                              <div class="form-group">
                                                <button class="btn btn-outline-success btn-md" type="submit" ><i class="fa fa-save"></i> Save</button>
                                              </div>
                                            </div>
                                            <div class="col-sm-4">
                                              <div class="form-group has-required ">
                                                <label>Supplier Type :</label>
                                                <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                                  <input type="radio" id="Local_edit" name="sup_type" class="custom-control-input bg-primary local" value="Local" {{ ($supplier->sup_type=="Local")?"checked":null }}>
                                                  
                                                  <label class="custom-control-label" for="Local_edit"> Local </label>
                                                </div>
                                                <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                                  <input type="radio" id="Foreign_edit" name="sup_type" class="custom-control-input bg-primary foreign" value="Foreign" {{ ($supplier->sup_type=="Foreign")?"checked":null }}>
                                                  <label class="custom-control-label" for="Foreign_edit"> Foreign</label>
                                                </div>
                                              </div>
                                              <div class="form-group has-required">
                                                <label for="">Item Type :</label>
                                                @foreach($itemList as $key => $item)
                                                <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
                                                  <input type="checkbox" name="items[]" class="custom-control-input bg-primary" value="{{ $item->mcat_id }}" id="itemforedit-{{ $item->mcat_id }}"   @if(in_array( $item->mcat_id, $sup_category)) checked @endif>
                                                  <label class="custom-control-label" for="itemforedit-{{ $item->mcat_id }}"> {{ $item->mcat_name }}</label>
                                                </div>
                                                @endforeach
                                              </div>
                                              
                                            </div>
                                          </div>
                                        </div>
                                    </div>
                                    
                                </form> 
          </div>
       
 

   <script>

            

       var i=1;
       $(document).on("click",".AddBtnEdit_bu",function() {
        var html = '<div class="row"><div class="col-10 pr-0"><div class="form-group has-float-label">';
          html += '<input type="hidden" name="scp_id[]" value=""><input type="text" id="contact_edit'+i+'" name="scp_details[]" placeholder="Enter Contact Person (Name, Cell No, Email)" class="form-control scp_details"/>';
          html += '<label for="contact_edit'+i+'"> Contact Person </label></div></div><div class="col-2">';
          html += '<button type="button" class="btn btn-sm btn-outline-danger RemoveBtn_bu">-</button></div></div>';
          console.log(html)
          $('#addAddress_edit').append(html);
          
          $('#contact_edit'+i).focus();
          i++;
        
    
        });
    

        $('body').on('click', '.RemoveBtn_bu', function(){
            $(this).parent().parent().remove();
        });

        
     
   </script>
