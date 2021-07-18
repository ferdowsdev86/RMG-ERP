var i=$('table tr').length;
$(document).on('click','.add-arrows',function(){
    // check exists empty item
    var lastId = i-1;
   // console.log(lastId);
    var catid = $(this).data('catid');
    var flag = 0;
    var totalRow = $('.items-'+catid).length;
    // if(totalRow <= 1){
    //     $(".items_"+catid).each(function(key){
    //         if($(this).val() === null || $(this).val() === ''){
    //             flag = 1;
    //             $(this).focus();
    //             return false;
    //         }
    //     });
    // }else{
    //     $(".items_"+catid).each(function(key){
    //         if(key !== (totalRow - 1) && ($(this).val() === null || $(this).val() === '')){
    //             flag = 1;
    //             return false;
    //         }
    //     });
    // }

    if(flag === 0){
        html = '<tr id="itemRow_'+catid+'_'+i+'">';
        html += '<td class="right-btn"><a class="btn btn-sm btn-outline-primary arrows-alt" data-toggle="tooltip" data-placement="top" title="" data-original-title="Right Click Action"><i class="las la-arrows-alt"></i></a><div class="context-menu" id="context-menu-file-" style="display:none;position:absolute;z-index:1;"><ul><li><a class="textblack arrows-context add-arrows" data-catid="'+catid+'"><i class="las la-cart-plus"></i> Add Row</a></li><li><a class="textblack arrows-context remove-arrows" data-catid="'+catid+'" ><i class="las la-trash"></i> Remove Row</a></li><li><a class="textblack arrows-context add-new" data-type="item" data-catid="{{ $itemCat->mcat_id }}" id="additem_'+catid+'_'+i+'"><i class="las la-folder-plus"></i> Add New Item</a></li></ul></div></td>';
        html += '<td><input type="hidden" id="bomitemid_'+catid+'_'+i+'" name="bomitemid[]" value=""><input type="hidden" id="itemcatid_'+catid+'_'+i+'" value="'+catid+'" name="itemcatid[]"><input type="hidden" id="itemid_'+catid+'_'+i+'" class="itemid" value="" name="itemid[]">';
        if($("#blade_type").val() === 'po'){
            html += '<input type="hidden" name="ord_bom_id[]" id="stlbomid_'+catid+'_'+i+'" value="">';
        }else{
            html += '<input type="hidden" name="stl_bom_id[]" id="stlbomid_'+catid+'_'+i+'" value="">';
        }
        html += '<input type="text" data-category="'+catid+'" data-type="item" name="item[]" id="item_'+catid+'_'+i+'" class="form-control autocomplete_txt items_'+catid+'" autocomplete="off" onClick="this.select()"></td>';
        html += '<td><input type="text" data-type="description" name="description[]" id="description_'+catid+'_'+i+'" class="form-control" autocomplete="off"></td>';
        html += '<td><select name="color[]" id="color_'+catid+'_'+i+'" class="form-control" data-toggle="tooltip" data-placement="top" title="" data-original-title="this.value"><option value=""> - Select - </option></select></td>';
        html += '<td><input type="text" name="size_width[]" id="sizewidth_'+catid+'_'+i+'" class="form-control" autocomplete="off" ></td>';
        if($("#blade_type").val() === 'order' || $("#blade_type").val() === 'po'){
            html += '<td><input type="hidden" class="dependsid" name="depends_on[]" id="dependson_'+catid+'_'+i+'" value="0"><div class="custom-control custom-checkbox custom-control-inline"><input type="checkbox" class="custom-control-input" id="dependenciescolor_'+catid+'_'+i+'"><label class="custom-control-label" for="dependenciescolor_'+catid+'_'+i+'">Color</label></div><div class="custom-control custom-checkbox custom-control-inline"><input type="checkbox" class="custom-control-input" id="dependenciessize_'+catid+'_'+i+'"><label class="custom-control-label" for="dependenciessize_'+catid+'_'+i+'">Size</label></div></td>';
        }
        html += '<td><input type="hidden" name="supplierid[]" id="supplierid_'+catid+'_'+i+'"><div class="row m-0"><div class="col-9 p-0"><select name="supplier[]" id="supplier_'+catid+'_'+i+'" data-category="'+catid+'" class="form-control supplier" disabled><option value=""> - Select - </option></select></div><div class="col-3 pl-0 pr-0 pt-2"><a class="btn btn-xs btn-primary text-white addSupplier" id="addsupplier_'+catid+'_'+i+'" data-category="'+catid+'" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add New Supplier"><i class="fa fa-plus"></i></a></div></div></td>';
        html += '<td><div class="row m-0"><div class="col-9 p-0"><select name="article[]" id="article_'+catid+'_'+i+'" class="form-control articlechange" disabled><option value=""> - Select - </option></select><input type="hidden" class="articleid" name="articleid[]" id="articleid_'+catid+'_'+i+'" value=""></div><div class="col-3 pl-0 pr-0 pt-2"><a class="btn btn-xs btn-primary text-white" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add New Article"><i class="fa fa-plus"></i></a></div></div></td>';
        html += '<td><select name="uom[]" id="uom_'+catid+'_'+i+'" class="form-control uomchange" disabled><option value=""> - Select - </option></select><input type="hidden" class="uomname" name="uomname[]" id="uomname_'+catid+'_'+i+'" value=""></td>';
        html += '<td><input type="text" step="any" min="0" value="0" name="consumption[]" id="consumption_'+catid+'_'+i+'" data-category="'+catid+'" class="form-control changesNo action-input consumption" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" onClick="this.select()"></td>';
        html += '<td><input type="text" step="any" min="0" value="5" data-category="'+catid+'" name="extraper[]" id="extraper_'+catid+'_'+i+'" class="form-control changesNo action-input extraper" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" onClick="this.select()"></td>';
        html += '<td><input type="text" step="any" min="0" value="0" name="totalconsumption[]" id="totalconsumption_'+catid+'_'+i+'" class="form-control changesNo totalconsumption" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" onClick="this.select()" readonly></td>';
        html += '<td><input type="text" step="any" min="0" value="0" name="garments_qty[]" id="garments_qty_'+catid+'_'+i+'" data-category="'+catid+'" class="form-control changesNo action-input garments_qty" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" onClick="this.select()"></td>';
        if (catid == 1){
            html += '<td><input type="text" step="any" min="0" value="0" name="requiredqty[]" id="requiredqty_'+catid+'_'+i+'" autocomplete="off" class=" form-control requiredqty" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" readonly></td>';
        } else{
            html += '<td><input type="text" step="any" min="0" value="0" name="requiredqty[]" id="requiredqty_'+catid+'_'+i+'" autocomplete="off" class=" form-control garments_requiredqty" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" readonly></td>';
        }

        html += '</tr>';
        $(this).parent().parent().parent().parent().parent().after(html);
        // $('#').append(html);
        $('#item_'+catid+'_'+i).focus();
        i++;
    }else{
        $('#item_'+catid+'_'+i).focus();
    }

});


$(document).on('change', '.changesNo', function(){
    var index = $(this).parent().parent();
    var consumption =  index.find('.consumption').val();
    // var totalconsumption = index.find(".totalconsumption").val();
    var extraper = parseFloat(index.find(".extraper").val());
    var orderQty = $('.orderQty').val();
    var garments_qty =  index.find('.garments_qty').val();

    consumption = (isNaN(consumption) || consumption == '')?'0':consumption;
    extraper = (isNaN(extraper) || garments_qty == '')?'0':extraper;

    var totalconsumption = parseFloat(consumption)+parseFloat((parseFloat(consumption)*parseFloat(extraper))/100);

    garments_qty = (isNaN(garments_qty) || garments_qty == '')?'0':garments_qty;
    totalconsumption = (isNaN(totalconsumption) || totalconsumption == '')?'0':totalconsumption;

    var garments_requiredqty = parseFloat(Number(parseFloat(garments_qty))*Number(parseFloat(totalconsumption))).toFixed(2);
    var requiredqty = parseFloat(totalconsumption*orderQty).toFixed(2);

    index.find(".totalconsumption").val(totalconsumption);
    index.find(".garments_requiredqty").val(garments_requiredqty);
    index.find(".requiredqty").val(requiredqty);
});
