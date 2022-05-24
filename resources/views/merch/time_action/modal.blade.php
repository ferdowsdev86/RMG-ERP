<div class="modal fade" id="tna_action_update_modal" tabindex="-1" role="dialog" aria-labelledby="model-1" aria-hidden="true">
    <div class="modal-dialog" role="document">

      <!-- Modal Content -->
      <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header bg-primary">
          <h3 class="modal-title text-white" id="model-1"></h3>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <i aria-hidden="true" class="ki ki-close text-white"></i>
          </button>
        </div>
        <!-- /modal header -->
        <form id="tna_action_update_form" method="post">
          @csrf
            <!-- Modal Body -->
            <div class="modal-body">
                <div class="row">
                    <input type="hidden" name="update_id" id="update_id"/>
                    
                    <div class="form-group col-md-12 d-none section_hide">
                        <label for="target_date">Target Date</label>
                        <input type="date" class="form-control" name="target_date" id="target_date" disabled>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group col-md-12 has-float-label select-search-group  d-none section_hide" data-select2-id="3">
                            <select name="status" id="status" class="form-control capitalize select-search select2-hidden-accessible"
                                data-select2-id="status" tabindex="-1" aria-hidden="true">
                                <option value="">Select Please </option>
                                <option value="1">Yes</option>
                                <option value="2">No</option>
                            </select>
                            <label for="status">Stage Complete?</label>
                        </div>
                    </div>
                    
                    <div class="form-group col-md-12 d-none actual_date required">
                        <label for="complete_date">Complete Date</label>
                        <input type="date" class="form-control date" name="complete_date" id="complete_date" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-12">
                        <div class="form-group col-md-12 has-float-label select-search-group  d-none new_date_section" data-select2-id="3">
                            <select name="date_change" id="date_change" class="form-control capitalize select-search select2-hidden-accessible"
                                data-select2-id="date_change" tabindex="-1" aria-hidden="true">
                                <option value="">Select Please </option>
                                <option value="1">Yes</option>
                                <option value="2">No</option>
                            </select>
                            <label for="date_change">Do you want to change the date?</label>
                        </div>
                    </div>
                    <div class="form-group col-md-12 d-none new_date required">
                        <label for="new_date">New Date</label>
                        <input type="date" class="form-control date" name="new_date" id="new_date" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="form-group col-md-12 d-none comment required">
                        <label for="comment">Comment</label>
                        <textarea  class="form-control" name="comment" id="comment" cols="30" rows="3"></textarea>
                    </div>
                    
                    <div class="col-md-12 pt-5" id="information-section"></div>
                </div>
            </div>
            <!-- /modal body -->

            <!-- Modal Footer -->
            <div class="modal-footer">
            <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary btn-sm d-none section_hide" onClick="updateTnaActionData()" id="save-btn">Save</button>
            </div>
            <!-- /modal footer -->
        </form>
      </div>
      <!-- /modal content -->

    </div>
  </div>