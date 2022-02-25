
<div class="modal fade apps-modal" id="appsModalCommand" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" style="display:none">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="height:auto;width: 380px;left: 33%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
            <div class="content-area p-4">
                <h4 class="font-weight-bold">Terminal <span id="microphone" class="micro-input-divice"><i class="fa fa-microphone"></i></span> <span id="player" style="z-index: -3; position: absolute; left: 0;"></span></h4>

                <hr>
                <div class="row" id="content-section">
                    <div class="col-md-12 ml-auto mr-auto">
                        <p class="font-weight-bold mb-2">  </p>
                        <div class="form-group has-float-label has-required ">
                            <input type="text" name="keyword" id="opinion" class="form-control opinion" autofocus placeholder="Type something" autocomplete="off">
                            
                            <label for="opinion">Opinion</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('js')
<script src="{{ asset('assets/js/terminal.js') }}"></script>
@endpush