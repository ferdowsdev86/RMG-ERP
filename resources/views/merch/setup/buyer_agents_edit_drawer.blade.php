<div class="row1">
    <div class="col-12">
      <div class="panel-body pb-0">
         {{-- <form class="form-horizontal" method="post" action="{{ url('merch/setup/item_update') }}" id="itemFormEdit" role="form" enctype="multipart/form-data"> --}}
         <form class="form-horizontal" method="post" action="{{ url('merch/setup/item_update') }}" id="agentFormEdit" role="form" enctype="multipart/form-data">
              {{ csrf_field() }} 
              <div class="row">
                  <div class="col-12">
                      <div class="row">
                          <input type="hidden" name="id" id="buyer_agent_id" value="{{ $agents->id }}">
                          <div class="col-6">
                            <div class="form-group has-float-label has-required">
                                <input type="text" class=" form-control" id="march_agent_name_edit" name="march_agent_name" placeholder="Enter Agent Name" value="{{ $agents->agent_name }}" autocomplete="off" required />
                              <label for="march_agent_name_edit">Agent Name</label>
                            </div>
                            <div class="form-group has-float-label has-required">
                              
                              <input type="text" id="march_agent_address_edit" name="march_agent_address" placeholder="Enter Age Address" value="{{ $agents->agent_address }}" class="form-control" autocomplete="off" />
                              <label for="march_agent_address_edit">Agent Address</label>
                            </div>
                            
                            
                            
                          
                          </div>
                          <div class="col-6">

                            

                              
                              {{-- <div class="form-group has-float-label select-search-group has-required">
                                  {{ Form::select('b_id[]', $buyer, null, ['placeholder'=>'Select Buyer', 'class'=> 'form-control', 'id'=>"b_id", 'required' => 'required']) }}
                                  <label for="b_id" >Buyer </label>

                              </div> --}}
                              <div class="form-group has-float-label has-required select-search-group">
                                  {{ Form::select('b_id[]', $buyer, $agent_buyer, ['id'=>'b_id_edit', 'class'=> 'form-control ','multiple']) }}
                                  <label for="b_id_edit"> Buyer  </label>
                              </div>
                              
                              
                            <div class="form-group">
                              <button class="btn btn-outline-success btn-md" type="button" id="buyerAgentEdit"><i class="fa fa-save"></i> Save</button>
                              </div>
                            
                            
                           
                          </div>
                          
                      </div>
                  </div>
                  
                
                    
              </div>
              
          </form> 
      </div>
    </div>
</div>