var url = window.location.origin;

$(document).on('keypress', function (e) {
    var that = document.activeElement;
    if (e.which == 13) {
        if ($(document.activeElement).attr('type') == 'submit') {
            return true;
        } else {
            e.preventDefault();
        }
    }
});

$('#pdfProcess').submit(function(e) {
    e.preventDefault();
    $("#alert-section").hide();
    let formData = new FormData(this);
    $(".app-loader").show();
    $.ajax({
        type:'POST',
        url: url+"/merch/po-process-text",
        data: formData,
        contentType: false,
        processData: false,
        success: (response) => {
            // console.log(response)
            $(".app-loader").hide();
            if(response.type === 'success' || (response.stage !== undefined && response.stage === 1)){
                $.notify('Successfully PO Upload', 'success');
                location.reload();
            }else{
                $("#alert-message").html(response.message);
                $("#alert-section").show();
                if(response.diff_table !== undefined && response.diff_table !== ''){
                    $("#differences-table").html(response.diff_table);
                    $("#differences-area").show();
                }
            }
            
        },
        error: function (jqXHR, exception) {
            var msg = '';
            if (jqXHR.status === 0) {
                msg = 'Not connect.\n Verify Network.';
            } else if (jqXHR.status == 404) {
                msg = 'Requested page not found. [404]';
            } else if (jqXHR.status == 500) {
                msg = 'Internal Server Error [500].';
            } else if (exception === 'parsererror') {
                msg = 'Requested JSON parse failed.';
            } else if (exception === 'timeout') {
                msg = 'Time out error.';
            } else if (exception === 'abort') {
                msg = 'Ajax request aborted.';
            } else {
                msg = 'Uncaught Error.\n' + jqXHR.responseText;
            }
            $(".app-loader").hide();
            $("#alert-message").html(msg);
            $("#alert-section").show();
        }
   });
});

$(document).on('click', '.add-new', function() {
    type = $(this).data('type');
    $(".preview-small").addClass('right-modal-width');
    $('#right_modal_item').modal('show');
    $('#modal-title-right').html(' '+type);
    $("#content-result").html(loaderContent);
    var path_url = '';
    if(type === 'size breakdown'){
        path_url = '/merch/po-size-breakdown';
    }
    $.ajax({
        type: "GET",
        url: url+path_url,
        data:{
            order_id: $("#order_id").val()
        },
        success: function(response)
        {
            // console.log(response);
            if(response !== 'error'){
                $('#content-result').html(response);

            }else{
                $('#content-result').html('<h4 class="text-center">Something wrong, please close and try again!</h4>');
            }
        },
        error: function (reject) {
            console.log(reject);
        }
    });

});

$(document).on('click','.po-qty-raw', function(){
    $('#po-qty-details').modal('show');
    $("#po-qty-size-details").html('<div class="animationLoading1 p-4"><div id="container-loader"><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div></div>');
    var poId = $(this).data('po-id');
    var poNo = $(this).data('po-no');
    var poQty = $(this).data('po-qty');
    $("#size-po-no").html(poNo);
    $("#size-po-total-qty").html(poQty);
    $.ajax({
        type: "GET",
        url: url+'/merch/single-po-size-breakdown',
        data:{
            po_id: poId
        },
        success: function(response)
        {
            // console.log(response);
            if(response !== 'error'){
                $('#po-qty-size-details').html(response);

            }else{
                $('#po-qty-size-details').html('<h4 class="text-center">Something wrong, please close and try again!</h4>');
            }
        },
        error: function (reject) {
            console.log(reject);
        }
    });
});

$(document).on('click','.po-quick-updated', function(){
    $('#po-quick-details').modal('show');
    var poId = $(this).data('po-id');
    var poDelayCode = $(this).data('po-delaycode');
    var rfidRequirement = $(this).data('rfid-requirement');
    var seller = $(this).data('seller');
    if(rfidRequirement == 'Yes'){
        rfidRequirement = 1;
    }
    var hangerStatus = $(this).data('hanger-status');
    if(hangerStatus == 'Yes'){
        hangerStatus = 1;
    }
    var shipmentStatus = $(this).data('po-ship-flag');
    var poNo = $(this).data('po-no');
    var poQty = $(this).data('po-qty');
    var seasonCode = $(this).data('season-code');
    var shipMode = $(this).data('ship-mode');
    var incoTerm = $(this).data('inco-term');
    var vendorCode = $(this).data('vendor-code');
    var sellingFob = $(this).data('selling-fob');
    var buyerContract = $(this).data('buyer-contract');
    $("#quick-po-no").html(poNo);
    $("#quick-po-total-qty").html(poQty);
    $("#quick-priority-flag").val(poDelayCode).change();
    $("#quick-rfid-requirement").val(rfidRequirement).change();
    $("#quick-hanger-status").val(hangerStatus).change();
    $("#quick-shipment-status").val(shipmentStatus).change();
    $("#quick-seller").val(seller).change();
    $("#quick-season-code").val(seasonCode).change();
    $("#quick-ship-mode").val(shipMode).change();
    $("#quick-inco-term").val(incoTerm).change();
    $("#quick-vendor-code").val(vendorCode).change();
    $("#quick-selling-fob").val(sellingFob).change();
    $("#quick-buyer-contract").val(buyerContract).change();
    $("#po-updated-id").val(poId);
});

$(document).on('click','.po-priority-raw', function(){
    $('#po-priority-details').modal('show');
    var poId = $(this).data('po-id');
    var poDelayCode = $(this).data('po-delaycode');
    var poNo = $(this).data('po-no');
    var poQty = $(this).data('po-qty');
    $("#priority-po-no").html(poNo);
    $("#priority-po-total-qty").html(poQty);
    $("#po-priority-flag").val(poDelayCode).change();
    $("#po-priority-id").val(poId);
});

$(document).on('click','.po-rfid', function(){
    $('#po-rfid-modal').modal('show');
    var poId = $(this).data('po-id');
    var poNo = $(this).data('po-no');
    var poQty = $(this).data('po-qty');
    var rfidRequirement = $(this).data('rfid-requirement');
    $("#rfid-po-no").html(poNo);
    $("#rfid-po-total-qty").html(poQty);
    $("#rfid-requirement").val(rfidRequirement).change();
    $("#rfid-po-id").val(poId);
});

$(document).on('click','.po-hanger-status', function(){
    $('#po-hanger-status-modal').modal('show');
    var poId = $(this).data('po-id');
    var poNo = $(this).data('po-no');
    var poQty = $(this).data('po-qty');
    var hangerStatus = $(this).data('hanger-status');
    $("#hanger-status-po-no").html(poNo);
    $("#hanger-status-po-total-qty").html(poQty);
    $("#hanger-status").val(hangerStatus).change();
    $("#hanger-status-po-id").val(poId);
});

function previewPO(){
    $(".right-modal-width").addClass('preview-small');
    $(".preview-small").removeClass('right-modal-width');
    var totalQty = $("#totalQty").val();
    $('#right_modal_item').modal('show');
    $('#modal-title-right').html('Size Group details');
    $("#content-result").html(loaderContent);
    var data = '<table class="table table-bordered table-hover table-fixed preview-po"><thead><tr><th>Size</th><th>Quantity</th></tr></thead><tbody>';

    $.each(sizeQty, function( index, value ) {
        if(value !== '0'){
            data += '<tr><td>'+index+'</td><td>'+value+'</td></tr>';
        }
    });
    data += '<tr><td></td><td>'+totalQty+'</td></tr></tbody></table>';
    setTimeout(function(){
        $("#content-result").html(data);
    }, 500);
}

function previewPOTable(){
    var data = '<table class="table table-bordered table-hover table-fixed preview-po"><tr>';
    
    $.each(sizeQty, function( index, value ) {
        if(value !== '0'){
            data += '<th>'+index+'</th>';
            data += '<td>'+value+'</td>';
        }
    });

    $.each(sizeQty, function( index, value ) {
        if(value !== '0'){
            data += '<th>'+index+'</th>';
            data += '<td>'+value+'</td>';
        }
    });
    data += '</tr></table>';
    setTimeout(function(){
        $(".size-qty-table").html(data);
    }, 500);
}

$(document).on('change', '#country', function(){
    $('#port').empty().select2({data: [{id: '', text: ' Select Port'}]}).attr('disabled', true);
    if($(this).val() !== ''){
        var countryid = $(this).val();
        $.ajax({
            type: "GET",
            url: url+"/merch/search/ajax-country-port-search",
            data: {
                cnt_id: $(this).val()
            },
            success: function(response)
            {
                // console.log(response);
                if(response !== ''){
                    $('#port').select2({
                        data: response
                    }).removeAttr('disabled');
                }
            },
            error: function (reject) {
                console.log(reject);
            }
        });
    }
});

$("body").on("keyup blur", ".size-qty", function(){
    var total = 0;
    $(".size-qty").each(function(i, v) {
        if($(this).val() != '' )total += parseFloat( $(this).val() );
    });
    var sizesid = $(this).attr('id');
    sizesid = sizesid.split("-");
    sizeQty[sizesid[1]] = $(this).val();

    var quantity = $("#quantity").val();
    var totalQty = 0;
    // if(quantity < total){
    // 	$(this).val(0);
    // 	$(".size-qty").each(function(i, v) {
    //      if($(this).val() != '' )totalQty += parseFloat( $(this).val() );
    //  });
    // 	$("#totalQty").val(totalQty);
    // 	$(this).notify("Total Quantity greater then size quantity!", {
    //    type: 'error',
    //    allow_dismiss: true,
    //    delay: 10,
    //    z_index: 1031,
    //    timer: 3
    // });
    // }else{
    // 	$("#totalQty").val(total);
    // }
    $("#totalQty").val(total);

    if(total > 0){
        $("#quantity").val(total);
    }

});

// 
$(document).on('click', '.next-process, .prev-process', function(event) {
    event.preventDefault();
    var type = $(this).data('type');
    var next = 'block', prev = 'block';
    if(type === 'next'){
        next = 'none';
    }else{
        prev = 'none';
    }
    $("#first-section").css('display', next);
    $("#sec-section").css('display', prev);
});



