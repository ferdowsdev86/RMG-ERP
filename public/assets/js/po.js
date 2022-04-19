var url = window.location.origin;
$('#fileProcess').click(function(e) {
    e.preventDefault();
    // let formData = new FormData(this);
    let formData = new FormData();
    var file = $('#file')[0].files[0];
    formData.append('file', file);
    formData.append('b_id', $("#b_id").val());
    $(".size-qty").val('').parent().removeClass('highlight');
    $(".app-loader").show();
    $.ajax({
        type:'POST',
        url: url+"/merch/po-process-text",
        data: formData,
        contentType: false,
        processData: false,
        success: (response) => {
            console.log(response)
            $(".app-loader").hide();
            $.notify(response.message, response.type);
            if(response.type !== 'error'){
                var totalQty = 0;
                $.each(response.value, function( index, value ) {
                    value = parseInt(value.replace(/\,/g, ''), 10);
                    $("#size-"+index).val(value);
                    $("#size-"+index).parent().addClass('highlight');
                    if($("#size-"+index).val()){
                        sizeQty[index] = value;
                    }
                });
                $(".size-qty").each(function(i, v) {
                    if($(this).val() != '' )totalQty += parseFloat( $(this).val() );
                });
                $("#process-text").val('').focus();
                $("#file").val('');
                $("#totalQty").val(totalQty);
                $("#quantity").val(totalQty);
                $("#po_no").val(response.po);
                // previewPOTable1();
            }
        },
        error: function(response){
            console.log(response);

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