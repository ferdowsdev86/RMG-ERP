$(function() {
    "use strict";

    const baseurl = window.location.protocol + "//" + window.location.host + "/",
          loader = '<p class="display-1 m-5 p-5 text-center text-warning">'+
                        '<i class="fas fa-circle-notch fa-spin "></i>'+
                    '</p>';

    $('select.associates').select2({
        placeholder: 'Select Employee',
        ajax: {
            url: baseurl+'hr/adminstrator/employee/search',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { 
                    keyword: params.term
                }; 
            },
            processResults: function (data) { 
                return {
                    results:  $.map(data, function (item) {
                        return {
                            text: item.user_name,
                            id: item.associate_id
                        }
                    }) 
                };
            },
            cache: true
        }
    });

    $('select.allassociates').select2({
        placeholder: 'Select Employee',
        ajax: {
            url: baseurl+'hr/adminstrator/all-employee/search',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { 
                    keyword: params.term
                }; 
            },
            processResults: function (data) { 
                return {
                    results:  $.map(data, function (item) {
                        return {
                            text: item.user_name,
                            id: item.associate_id
                        }
                    }) 
                };
            },
            cache: true
        }
    });

    $('.female-associates').select2({
        placeholder: 'Select Employee',
        ajax: {
            url: baseurl+'hr/adminstrator/employee/female-associates',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { 
                    keyword: params.term
                }; 
            },
            processResults: function (data) { 
                return {
                    results:  $.map(data, function (item) {
                        return {
                            text: item.user_name,
                            id: item.associate_id
                        }
                    }) 
                };
            },
            cache: true
        }
    });
    $('select.po-no').select2({
        placeholder: 'Select PO Number',
        ajax: {
            url: baseurl+'merch/search/po-no',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { 
                    keyword: params.term
                }; 
            },
            processResults: function (data) { 
                return {
                    results:  $.map(data, function (item) {
                        return {
                            text: item.po_no,
                            id: item.po_id
                        }
                    }) 
                };
            },
            cache: true
        }
    });
    $('select.group-po-no').select2({
        placeholder: 'Select PO Number',
        ajax: {
            url: baseurl+'merch/search/group-po-no',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { 
                    keyword: params.term
                }; 
            },
            processResults: function (data) { 
                return {
                    results:  $.map(data, function (item) {
                        return {
                            text: item.po_no+'-'+item.order_code,
                            id: item.po_no+'¿'+item.order_id,
                        }
                    }) 
                };
            },
            cache: true
        }
    });
    $('select.mbm-order-no').select2({
        placeholder: 'Select MBM Order No - Style No',
        ajax: {
            url: baseurl+'merch/search/mbm-order-no',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { 
                    keyword: params.term
                }; 
            },
            processResults: function (data) { 
                return {
                    results:  $.map(data, function (item) {
                        return {
                            text: item.order_stl,
                            id: item.order_id
                        }
                    }) 
                };
            },
            cache: true
        }
    });
    $('select.bulk-style-no').select2({
        placeholder: 'Select Style No',
        ajax: {
            url: baseurl+'merch/search/bulk-style-no',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { 
                    keyword: params.term
                }; 
            },
            processResults: function (data) { 
                return {
                    results:  $.map(data, function (item) {
                        return {
                            text: item.stl_no+' - '+item.se_name+'-'+item.stl_year,
                            id: item.stl_id
                        }
                    }) 
                };
            },
            cache: true
        }
    });
    $('select.sample-courier-styles').select2({
        placeholder: 'Select Style No',
        ajax: {
            url: baseurl+'merch/search/sample-courier-style',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                console.log(params);
                return { 
                    keyword: params.term
                }; 
            },
            processResults: function (data) { 
                return {
                    results:  $.map(data, function (item) {
                        console.log(item);
                        return {
                            text: item.stl_no+' - '+item.se_name+'-'+item.stl_year,
                            id: item.stl_id
                        }
                    }) 
                };
            },
            cache: true
        }
    });
    $('select.users').select2({
        ajax: {
            url: baseurl+'hr/adminstrator/user/search',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { 
                    keyword: params.term
                }; 
            },
            processResults: function (data) { 
                return {
                    results:  $.map(data, function (item) {
                        return {
                            text: item.user_name,
                            id: item.associate_id
                        }
                    }) 
                };
            },
            cache: true
        }
    });

    function formatState (state) {
        if (!state.id) {
            return state.text;
        }
        var $state = $(
        '<span><img /> <span></span></span>'
        );
        var targetName = state.name;
        $state.find("span").text(targetName);
        return $state;
    };
    // Associate Search
    $('select.img-associates').select2({
        templateSelection:formatState,
        placeholder: 'Select Associate\'s ID',
        ajax: {
            url: baseurl+'hr/payroll/promotion-associate-search',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { 
                    keyword: params.term
                }; 
            },
            processResults: function (data) { 
                return {
                    results:  $.map(data, function (item) {
                        return {
                            text: $("<span><img src='"+(item.as_pic ==null?'/assets/images/avatars/profile-pic.jpg':item.as_pic)+"' height='50px' width='auto'/> " + item.associate_name + "</span>"),
                            id: item.associate_id,
                            name: item.associate_name
                        }
                    }) 
                };
          },
          cache: true
        }
    }); 

    $(document).on("change", ".file-type-validation", function () {
        var allow = $(this).data('file-allow'),
            f_name = $(this).val(),
            ext = f_name.substring(f_name.lastIndexOf('.')+1).toLowerCase();
        if ($.inArray( ext, allow) == -1) {
            $(this).val('');
            $.notify('Only '+allow.toString()+' type files are allowed!','error');
            if($(this).parent().find('.file-input-error').length){
                $(this).parent().find('.file-input-error').text('Only '+allow.toString()+' type files are allowed!')
            }else{
                $(this).parent().append('<p class="file-input-error">Only '+allow.toString()+' type files are allowed!</p>')
            }
        }
        else{
            $(this).parent().find('.file-input-error').remove();
        }
    }); 

    $('#global-datatable').DataTable({
        pagingType: "full_numbers" ,
        "sDom": 'lftip'

    }); 
    $('#global-trash').DataTable({
        pagingType: "full_numbers" ,
        "sDom": 'lftip'

    });

});

/* custom all row export*/
function allExport(e, dt, button, config) 
{
    var self = this;
    var oldStart = dt.settings()[0]._iDisplayStart;
    dt.one('preXhr', function (e, s, data) {
        // Just this once, load all data from the server...
        data.start = 0;
        data.length = 2147483647;
        dt.one('preDraw', function (e, settings) {
            // Call the original action function
            if (button[0].className.indexOf('buttons-copy') >= 0) {
                $.fn.dataTable.ext.buttons.copyHtml5.action.call(self, e, dt, button, config);
            } else if (button[0].className.indexOf('buttons-excel') >= 0) {
                $.fn.dataTable.ext.buttons.excelHtml5.available(dt, config) ?
                    $.fn.dataTable.ext.buttons.excelHtml5.action.call(self, e, dt, button, config) :
                    $.fn.dataTable.ext.buttons.excelFlash.action.call(self, e, dt, button, config);
            } else if (button[0].className.indexOf('buttons-csv') >= 0) {
                $.fn.dataTable.ext.buttons.csvHtml5.available(dt, config) ?
                    $.fn.dataTable.ext.buttons.csvHtml5.action.call(self, e, dt, button, config) :
                    $.fn.dataTable.ext.buttons.csvFlash.action.call(self, e, dt, button, config);
            } else if (button[0].className.indexOf('buttons-pdf') >= 0) {
                $.fn.dataTable.ext.buttons.pdfHtml5.available(dt, config) ?
                    $.fn.dataTable.ext.buttons.pdfHtml5.action.call(self, e, dt, button, config) :
                    $.fn.dataTable.ext.buttons.pdfFlash.action.call(self, e, dt, button, config);
            } else if (button[0].className.indexOf('buttons-print') >= 0) {
                $.fn.dataTable.ext.buttons.print.action(e, dt, button, config);
            }
            dt.one('preXhr', function (e, s, data) {
                // DataTables thinks the first item displayed is index 0, but we're not drawing that.
                // Set the property to what it was before exporting.
                settings._iDisplayStart = oldStart;
                data.start = oldStart;
            });
            // Reload the grid with the original page. Otherwise, API functions like table.cell(this) don't work properly.
            setTimeout(dt.ajax.reload, 0);
            // Prevent rendering of the full data to the DOM
            return false;
        });
    });
    // Requery the server with the new one-time export settings
    dt.ajax.reload();
};


function customReportHeader(title, parameter)
{
    var header = '<p></p>'+
                 '<h3 style="text-align:center;">'+title+'</h3>';
    if(parameter.unit){
        header += '<h5 style="text-align:center;">Unit'+parameter.unit+'</h5>';

    }

    return header;
           
}

function operationReportHeader(title, parameter)
{
    var header = '<h3 style="text-align:center;">'+title+'</h3>';
    if(parameter.report == 'holiday_roster'){

        header += '<h4 style="text-align:center;">Month: <b>'+parameter.month;
    }else{
        header += '<h4 style="text-align:center;">Date: <b>'+parameter.report_from;
        
        if(parameter.report_from != parameter.report_to){     
            header += '- '+parameter.report_to;
        }
    }
    header += '</b></h4>';

    /*common parameters*/
    if(parameter.unit){
        header += '<h5 style="text-align:center;">Unit: '+parameter.unit+'</h5>';
    }

    header += '<table style="width:100%";><tr><td>'; 
    if(parameter.area){
        header += 'Area: '+parameter.area;
    }
    header += '</td><td style="text-align:center;">';
    if(parameter.department){
        header += 'Department: '+parameter.department;
    }
    header += '</td><td style="text-align:right;">';
    if(parameter.floor_id){
        header += 'Floor: '+parameter.floor_id;
    }
    header += '</td></tr><tr><td>';
    if(parameter.section){
        header += 'Section: '+parameter.section;
    }
    header += '</td><td style="text-align:center;">';
    if(parameter.subSection){
        header += 'Sub-section: '+parameter.subSection;
    }
    header += '</td><td style="text-align:right;">';
    if(parameter.line_id){
        header += 'Line: '+parameter.line_id;
    }
    header += '</td></tr></table>'; 

    return header;
}

function rosterReportHeader(title, parameter)
{
    var header = '<h3 style="text-align:center;">'+title+'</h3>';
    if(parameter.month){
        header += '<h4 style="text-align:center;">Month: <b>'+parameter.month+'</b>';
    }
    if(parameter.date){
        header += ' Date: <b>'+parameter.date+'</b>';
    }
    if(parameter.day){
        header += ' Day: <b>'+parameter.day+'</b>';
    }
    header += '</h4>';

    /*common parameters*/
    if(parameter.unit){
        header += '<h5 style="text-align:center;">Unit: '+parameter.unit+'</h5>';
    }

    header += '<table style="width:100%";><tr><td>'; 
    if(parameter.area){
        header += 'Area: '+parameter.area;
    }
    header += '</td><td style="text-align:center;">';
    if(parameter.department){
        header += 'Department: '+parameter.department;
    }
    header += '</td><td style="text-align:right;">';
    if(parameter.floor_id){
        header += 'Floor: '+parameter.floor_id;
    }
    header += '</td></tr><tr><td>';
    if(parameter.section){
        header += 'Section: '+parameter.section;
    }
    header += '</td><td style="text-align:center;">';
    if(parameter.subSection){
        header += 'Sub-section: '+parameter.subSection;
    }
    header += '</td><td style="text-align:right;">';
    if(parameter.line_id){
        header += 'Line: '+parameter.line_id;
    }
    header += '</td></tr></table>'; 

    return header;
}


function printMe(el)
{ 
    var myWindow=window.open('','','width=800,height=800');
    myWindow.document.write('<html><head></head><body style="font-size:9px;">');
    myWindow.document.write(document.getElementById(el).innerHTML);
    myWindow.document.write('</body></html>');
    // myWindow.document.close();
    myWindow.focus();
    myWindow.print();
    myWindow.close();
}
function printDiv(divName)
{ 
    var myWindow=window.open('','','width=800,height=800');
    myWindow.document.write('<html><head><title></title>');
    myWindow.document.write('<style>h4{font-size: 9pt;}div,p,td,span,strong,th,b{line-height: 110%;padding: 0;margin: 0;font-size: 8pt;}p{padding: 0;margin: 0;}@import url(https://fonts.googleapis.com/css?family=Poppins:200,200i,300,400,500,600,700,800,900&amp;display=swap);body {font-family: Poppins,sans-serif;}.table{width: 100%;}a{text-decoration: none;}.table-bordered {border-collapse: collapse;}.table-bordered th,.table-bordered td {border: 1px solid #777 !important;padding:5px;}.no-border td, .no-border th{border:0 !important;vertical-align: top;}.f-16 th,.f-16 td, .f-16 td b{font-size: 16px !important;}</style>');
    myWindow.document.write('</head><body>');
    myWindow.document.write(document.getElementById(divName).innerHTML); 
    myWindow.document.close();
    myWindow.focus();
    myWindow.print();
    myWindow.close();
}

function printFullDiv(divName)
{ 
    var myWindow = window.open('', '', 'width=900,height=900');

    myWindow.document.write('<html><head><title>Employee Details Report</title>');

    myWindow.document.write(`
        <style>
            h4{font-size: 9pt;}
            div,p,td,span,strong,th,b{
                line-height: 110%;
                padding:0;
                margin:0;
                font-size: 8pt;
            }
            p{padding:0;margin:0;}

            @import url(https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700&display=swap);
            body{font-family:Poppins,sans-serif;}

            .table{width:100%;}
            a{text-decoration:none;}
            .table-bordered{border-collapse:collapse;}
            .table-bordered th,
            .table-bordered td{
                border:1px solid #777!important;
                padding:5px;
            }

            .no-border td,
            .no-border th{
                border:0!important;
                vertical-align:top;
            }

            .f-16 th,
            .f-16 td,
            .f-16 td b{
                font-size:16px!important;
            }

            /* ---------------- PRINT FIXES ---------------- */

            /* remove scrolling from employee table wrapper */
            .page-header{
                max-height:none !important;
                overflow:visible !important;
            }

            /* remove sticky headers/footers */
            .summary-sticky-header,
            .sticky-footer{
                position: static !important;
            }

            /* keep highlight cell look */
            .highlight-cell{
                background:#ffeaa7!important;
            }

            /* hide filter area while printing */
            #filterForm{
                display:none !important;
            }

            /* ensure report fits */
            .report_section{
                width:100%;
            }
        </style>
    `);

    myWindow.document.write('</head><body>');
    myWindow.document.write(document.getElementById(divName).innerHTML);
    myWindow.document.write('</body></html>');

    myWindow.document.close();
    myWindow.focus();
    myWindow.print();
    myWindow.close();
}

/*function exportXLSX(divName, reportName='Report') {

    const table = document.getElementById(divName);
    const wb = XLSX.utils.book_new();
    const ws = XLSX.utils.table_to_sheet(table);

    // get range
    const range = XLSX.utils.decode_range(ws['!ref']);

    for(let R = range.s.r; R <= range.e.r; ++R){
        for(let C = range.s.c; C <= range.e.c; ++C){
            const cell_address = XLSX.utils.encode_cell({ r:R, c:C });
            if(!ws[cell_address]) continue;

            ws[cell_address].s = {
                border: {
                    top:    {style: "thin"},
                    bottom: {style: "thin"},
                    left:   {style: "thin"},
                    right:  {style: "thin"}
                },
                font: {
                    bold: R === 0 ? false : false   // make header NOT bold if you want
                }
            };
        }
    }

    XLSX.utils.book_append_sheet(wb, ws, reportName);
    XLSX.writeFile(wb, reportName + ".xlsx");
}*/

function exportXLSX(tableId, fileName='Report', summaryId = null)
{
    const wb = XLSX.utils.book_new();
    const ws = XLSX.utils.aoa_to_sheet([[]]); // empty sheet

    let currentRow = 0;

    // -------- Summary Table (Optional) --------
    if(summaryId){
        const summaryTable = document.getElementById(summaryId);
        if(summaryTable){

            const data1 = XLSX.utils.table_to_sheet(summaryTable);
            const d = XLSX.utils.sheet_to_json(data1, { header: 1 });

            XLSX.utils.sheet_add_aoa(ws, d, { origin: { r: currentRow, c: 0 } });

            currentRow += d.length + 2;   // space after summary
        }
    }

    // -------- Employee Table (Required) --------
    const empTable = document.getElementById(tableId);
    if(empTable){

        const data2 = XLSX.utils.table_to_sheet(empTable);
        const d2 = XLSX.utils.sheet_to_json(data2, { header: 1 });

        XLSX.utils.sheet_add_aoa(ws, d2, { origin: { r: currentRow, c: 0 } });

        styleSheet(ws);
        freezeHeader(ws);
        autoWidth(ws);
    }

    XLSX.utils.book_append_sheet(wb, ws, "Report");
    XLSX.writeFile(wb, fileName + ".xlsx");
}

function styleSheet(ws){
    const range = XLSX.utils.decode_range(ws['!ref']);

    for(let R = range.s.r; R <= range.e.r; ++R){
        for(let C = range.s.c; C <= range.e.c; ++C){
            const cell = XLSX.utils.encode_cell({r:R,c:C});
            if(!ws[cell]) continue;

            ws[cell].s = {
                border:{
                    top:{style:"thin"},
                    bottom:{style:"thin"},
                    left:{style:"thin"},
                    right:{style:"thin"}
                },
                alignment:{
                    vertical:"center",
                    wrapText:true
                },
                font:{
                    bold: (R === 0) // only first header row bold
                }
            };
        }
    }
}

function autoWidth(ws){
    const range = XLSX.utils.decode_range(ws["!ref"]);
    ws["!cols"] = [];

    for(let C = range.s.c; C <= range.e.c; ++C){
        let max = 10;
        for(let R = range.s.r; R <= range.e.r; ++R){
            const cell = ws[XLSX.utils.encode_cell({r:R,c:C})];
            if(cell && cell.v){
                max = Math.max(max, cell.v.toString().length);
            }
        }
        ws["!cols"].push({ wch:max+2 });
    }
}

function freezeHeader(ws){
    ws["!freeze"] = { xSplit:0, ySplit:1 };
}



/*function exportXLSX(divName, reportName = 'Report') {
    const table = document.getElementById(divName);

    if(!table){
        alert("Table not found!");
        return;
    }

    const wb = XLSX.utils.table_to_book(table, {
        sheet: reportName
    });

    XLSX.writeFile(wb, `${reportName}.xlsx`);
}*/

function performanceApprisal(divName)
{ 
    var myWindow=window.open('','','width=800,height=800');
    myWindow.document.write('<html><head><title></title>');
    myWindow.document.write('<style></style>');
    myWindow.document.write('</head><body>');
    myWindow.document.write(document.getElementById(divName).innerHTML); 
    myWindow.document.close();
    myWindow.focus();
    myWindow.print();
    myWindow.close();
}
function printDiv1(divName)
{ 
    var myWindow=window.open('','','width=800,height=800');
    myWindow.document.write('<html><head><title></title>');
    myWindow.document.write('<style>h4{font-size: 10pt;}div,p,td,span,strong,th,b{line-height: 130%;padding: 0;margin: 0;font-size: 9pt;}p{padding: 2px;margin: 0;}@import url(https://fonts.googleapis.com/css?family=Poppins:200,200i,300,400,500,600,700,800,900&amp;display=swap);body {font-family: Poppins,sans-serif;}.table{width: 100%;}a{text-decoration: none;}.table-bordered {border-collapse: collapse;}.table-bordered th,.table-bordered td {border: 1px solid #777 !important;padding:5px;}.no-border td, .no-border th{border:0 !important;vertical-align: top;}.f-16 th,.f-16 td, .f-16 td b{font-size: 16px !important;}</style>');
    myWindow.document.write('</head><body>');
    myWindow.document.write(document.getElementById(divName).innerHTML); 
    myWindow.document.close();
    myWindow.focus();
    myWindow.print();
    myWindow.close();
}

function printLetter(divName, font = 9)
{ 
    var myWindow=window.open('','','width=800,height=800');
    myWindow.document.write('<html><head><title></title>');
    myWindow.document.write('<style>div,p,td,span,strong,th,b{font-size:'+font+'pt;padding: 0;margin: 0;}p{padding: 0;margin: 0;}@import url(https://fonts.googleapis.com/css?family=Poppins:200,200i,300,400,500,600,700,800,900&amp;display=swap);body {font-family: Poppins,sans-serif;}.table{width: 100%;}a{text-decoration: none;}.table-bordered {border-collapse: collapse;}.table-bordered th,.table-bordered td {border: 1px solid #777 !important;padding:5px;}.no-border td, .no-border th{border:0 !important;vertical-align: top;}.f-16 th,.f-16 td, .f-16 td b{font-size: 16px !important;}.text-center{text-align:center!important;}.text-justy{text-align: justify!important;}.page-break{page-break-after: always;}.mb-2{margin-bottom:10px!important;}</style>');
    myWindow.document.write('</head><body>');
    myWindow.document.write(document.getElementById(divName).innerHTML); 
    myWindow.document.close();
    myWindow.focus();
    myWindow.print();
    myWindow.close();
}

function printLetter1(letter)
{ 
    $('#bn_letter_name').text(letter.name);
    $('#bn_letter_designation').text(letter.prev_desg);
    $('#bn_letter_id').text(letter.associate_id);
    $('#bn_letter_section').text(letter.section);
    $('#prev_desg').text(letter.prev_desg);
    $('#curr_desg').text(letter.curr_desg);
    $('#effective_date').text(letter.effective_date);
    $('#name_head').text(letter.name_head);
    $('#bn_unit_name').text(letter.unit_name);
    
    var myWindow=window.open('','','width=800,height=800');
    myWindow.document.write('<html><head></head><body style="font-size:10px;">');
    myWindow.document.write(document.getElementById('promotion_letter_bn').innerHTML);
    myWindow.document.write('</body></html>');
    myWindow.focus();
    myWindow.print();
    myWindow.close();
}

function printEnLetter1(letter)
{ 
    $('#letter_name').text(letter.name);
    $('#letter_title').text(letter.title);
    $('#letter_doj').text(letter.doj);
    $('#letter_designation').text(letter.prev_desg);
    $('#letter_id').text(letter.associate_id);
    $('#letter_department').text(letter.department);
    $('#en_prev_desg').text(letter.prev_desg);
    $('#en_curr_desg').text(letter.curr_desg);
    $('#en_effective_date').text(letter.effective_date);
    $('#en_name_head').text(letter.name_head);
    $('#unit_name').text(letter.unit_name);
    
    var myWindow=window.open('','','width=800,height=800');
    myWindow.document.write('<html><head></head><body style="font-size:10px;">');
    myWindow.document.write(document.getElementById('promotion_letter_en').innerHTML);
    myWindow.document.write('</body></html>');
    myWindow.focus();
    myWindow.print();
    myWindow.close();
}

function printDivStyleProfile()
{ 
    window.print();
}


/*---------------------------------------------------------------------
   circle progress bar
-----------------------------------------------------------------------*/
$(function() {

    $(".progress-round").each(function() {

        var value = $(this).attr('data-value');
        var left = $(this).find('.progress-left .progress-bar');
        var right = $(this).find('.progress-right .progress-bar');

        if (value > 0) {
            if (value <= 50) {
                right.css('transform', 'rotate(' + percentageToDegrees(value) + 'deg)')
            } else {
                right.css('transform', 'rotate(180deg)')
                left.css('transform', 'rotate(' + percentageToDegrees(value - 50) + 'deg)')
            }
        }

    })

    function percentageToDegrees(percentage) {

        return percentage / 100 * 360

    }

});



/*---------------------------------------------------------------------
Form Validation
-----------------------------------------------------------------------*/


window.addEventListener('load', function() {
    var forms = document.getElementsByClassName('needs-validation');
    var validation = Array.prototype.filter.call(forms, function(form) {
        form.addEventListener('submit', function(event) {
            if (form.checkValidity() === false) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
}, false);



/*---------------------------------------------------------------------
    Form Wizard - 1
-----------------------------------------------------------------------*/

var current_fs, next_fs, previous_fs;
var opacity;
var current = 1;
var steps = jQuery("fieldset").length;

setProgressBar(current);

$(".next").click(function() {

    current_fs = $(this).parent();
    next_fs = $(this).parent().next();


    jQuery("#top-tab-list li").eq(jQuery("fieldset").index(next_fs)).addClass("active");
    jQuery("#top-tab-list li").eq(jQuery("fieldset").index(current_fs)).addClass("done");


    next_fs.show();
    current_fs.animate({
        opacity: 0
    }, {
        step: function(now) {
            opacity = 1 - now;

            current_fs.css({
                'display': 'none',
                'position': 'relative',

            });

            next_fs.css({
                'opacity': opacity
            });
        },
        duration: 500
    });
    setProgressBar(++current);
});

jQuery(".previous").click(function() {

    current_fs = $(this).parent();
    previous_fs = $(this).parent().prev();


    jQuery("#top-tab-list li").eq(jQuery("fieldset").index(current_fs)).removeClass("active");
    jQuery("#top-tab-list li").eq(jQuery("fieldset").index(previous_fs)).removeClass("done");


    previous_fs.show();

    current_fs.animate({
        opacity: 0
    }, {
        step: function(now) {
            opacity = 1 - now;

            current_fs.css({
                'display': 'none',
                'position': 'relative'
            });
            previous_fs.css({
                'opacity': opacity
            });
        },
        duration: 500
    });
    setProgressBar(--current);
});

function setProgressBar(curStep) {
    var percent = parseFloat(100 / steps) * curStep;
    percent = percent.toFixed();
    jQuery(".progress-bar")
        .css("width", percent + "%")
}



jQuery(".submit").click(function() {
    return false;
})


/*---------------------------------------------------------------------
   validate form wizard
-----------------------------------------------------------------------*/

var navListItems = jQuery('div.setup-panel div a'),
    allWells = jQuery('.setup-content'),
    allNextBtn = jQuery('.nextBtn');

allWells.hide();

navListItems.click(function(e) {
    e.preventDefault();
    var $target = jQuery(jQuery(this).attr('href')),
        $item = jQuery(this);

    if (!$item.hasClass('disabled')) {
        navListItems.addClass('active');
        $item.parent().addClass('active');
        allWells.hide();
        $target.show();
        $target.find('input:eq(0)').focus();
    }
});

allNextBtn.click(function() {
    var curStep = jQuery(this).closest(".setup-content"),
        curStepBtn = curStep.attr("id"),
        nextStepWizard = jQuery('div.setup-panel div a[href="#' + curStepBtn + '"]').parent().next().children("a"),
        curInputs = curStep.find("input[type='text'],input[type='email'],input[type='password'],input[type='url'],input[type='date'],textarea,select"),
        isValid = true;

    jQuery(".form-group").removeClass("has-error");
    for (var i = 0; i < curInputs.length; i++) {
        if (!curInputs[i].validity.valid) {
            isValid = false;
            jQuery(curInputs[i]).closest(".form-group").addClass("has-error");
        }
    }

    if (isValid){
        nextStepWizard.removeClass('disabled').trigger('click');
    }else{
        $.notify("Some field are required", {
          type: 'error',
          allow_dismiss: true,
          delay: 100,
          z_index: 1031,
          timer: 300
        });
    }
});

jQuery('div.setup-panel div a.active').trigger('click');

/*---------------------------------------------------------------------
   Vertical form wizard
-----------------------------------------------------------------------*/


var current_fs, next_fs, previous_fs; //fieldsets
var opacity;
var current = 1;
var steps = jQuery("fieldset").length;

setProgressBar(current);

$(".next").click(function() {

    current_fs = $(this).parent();
    next_fs = $(this).parent().next();


    jQuery("#top-tabbar-vertical li").eq(jQuery("fieldset").index(next_fs)).addClass("active");


    next_fs.show();
    current_fs.animate({
        opacity: 0
    }, {
        step: function(now) {
            opacity = 1 - now;

            current_fs.css({
                'display': 'none',
                'position': 'relative'
            });
            next_fs.css({
                'opacity': opacity
            });
        },
        duration: 500
    });
    setProgressBar(++current);
});

jQuery(".previous").click(function() {

    current_fs = $(this).parent();
    previous_fs = $(this).parent().prev();

    jQuery("#top-tabbar-vertical li").eq(jQuery("fieldset").index(current_fs)).removeClass("active");

    previous_fs.show();

    current_fs.animate({
        opacity: 0
    }, {
        step: function(now) {
            opacity = 1 - now;

            current_fs.css({
                'display': 'none',
                'position': 'relative'
            });
            previous_fs.css({
                'opacity': opacity
            });
        },
        duration: 500
    });
    setProgressBar(--current);
});

function setProgressBar(curStep) {
    var percent = parseFloat(100 / steps) * curStep;
    percent = percent.toFixed();
    jQuery(".progress-bar")
        .css("width", percent + "%")
}

jQuery(".submit").click(function() {
    return false;
})

