<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                        data-original-title="Back to Report" @click="$emit('hideModal')">
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h6 class="modal-title right-modal-title text-center" id="modal-title-right-group">
                        DHL Forwarding
                    </h6>
                    <div class="form-group has-float-label select-search-group">
                        <!-- search code will be added here-->
                    </div>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        @click="$emit('hideModal')">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="modal-content-result content-result" id="body_result_section">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group has-float-label pb-0">
                                    <input type="text" class="form-control" id="so_no" v-model="fields.so_no">
                                    <label for="so_no">SO NO</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label pb-0">
                                    <input type="text" class="form-control" id="asn_no" v-model="fields.asn_no">
                                    <label for="asn_no">ASN NO</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label pb-0">
                                    <input type="date" class="form-control" id="cut_off_date" v-model="fields.cut_off_date">
                                    <label for="cut_off_date">CUT OFF DATE</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label pb-0">
                                    <input type="text" class="form-control" id="mode" v-model="fields.mode">
                                    <label for="mode">MODE</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label pb-0">
                                   <button type="button" class="btn btn-sm btn-primary" @click="saveForwardingData"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i> Save</button>
                                </div>
                            </div>
                        </div>
                        <div class="panel">
                            <div class="panel-body pb-left-1 pb-right-1" id="printArea">

                                <table border=0 cellpadding=0 cellspacing=0 width=1165 class=xl6924916
                                    style='border-collapse:collapse;table-layout:fixed;width:100%;'>
                                    <col class="xl6924916">
                                    <col class="xl6924916">
                                    <col class="xl6924916">
                                    <col class="xl6924916">
                                    <col class="xl6924916">
                                    <col class="xl6924916">
                                    <tr style='height:19.9pt'>
                                        <td class="xl6924916" style='height:19.9pt;width:123pt'>&nbsp;</td>
                                        <td class="xl6924916" style='width:58pt'>&nbsp;</td>
                                        <td class="xl6924916" style='width:167pt'>&nbsp;</td>
                                        <td class="xl6924916" style='width:196pt'>&nbsp;</td>
                                        <td class="xl6924916" style='width:217pt'>&nbsp;</td>
                                        <td class="xl6924916" style='width:114pt'>&nbsp;</td>
                                    </tr>
                                    <tr height=26 style='mso-height-source:userset;height:19.9pt'>
                                        <td colspan=3 rowspan=3 height=78 class=xl20324916 width=463
                                            style='height:59.7pt;width:348pt'><a name="RANGE!A2:F104">
                                                <font class="font524916">DHL Global Forwarding (Bangladesh) Limited
                                                </font>
                                                <font class="font624916"><br>
                                                    Abedin Tower, Level 3 &amp; 4, House No. 35, Kemal Ataturk
                                                    Avenue<br>
                                                    Banani C/A, Dhaka 1213, Bangladesh<br>
                                                    Tel: +88-02-9821234, Fax: +88-02-9821242</font>
                                            </a></td>
                                        <td class="xl7224916" style="border-top:1px solid black;">&nbsp;</td>
                                        <td  valign="top" style="border-top:1px solid black;">&nbsp;</td>
                                        <td class="xl7324916" align="left" style="padding:1px;"><img style="width:100%;" height="46"
                                                    :src="url+'/assets/commercial/images/dhl-logo.png'"
                                                    v:shapes="Picture_x0020_1"/></td>
                                    </tr>
                                    <tr height=26 style='mso-height-source:userset;height:19.9pt'>
                                        <td height=26 class="xl6924916" style='height:19.9pt'>&nbsp;</td>
                                        <td class="xl6924916">&nbsp;</td>
                                        <td class="xl8424916" style="text-align:right;">BOOKING FORM</td>
                                    </tr>
                                    <tr height=26 style='mso-height-source:userset;height:19.9pt'>
                                        <td colspan=3 height=26 class=xl21324916 style='border-right:.5pt solid black;height:19.9pt'></td>
                                    </tr>
                                    <tr height=13 style='mso-height-source:userset;height:10.2pt'>
                                        <td height=13 class=xl8524916 style='height:10.2pt'>&nbsp;</td>
                                        <td class=xl6924916>&nbsp;</td>
                                        <td class=xl6924916>&nbsp;</td>
                                        <td class=xl6924916>&nbsp;</td>
                                        <td class=xl6924916>&nbsp;</td>
                                        <td class=xl8424916>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td height=23 class=xl7124916 style='height:18.0pt'>SO NO#</td>
                                        <td colspan=2 class=xl19924916 style='border-right:.5pt solid black'>{{ fields.so_no }}
                                        </td>
                                        <td class=xl7124916 style='border-left:none'>ASN NO#</td>
                                        <td colspan=2 class=xl19924916 style='border-right:.5pt solid black'>{{fields.asn_no}}
                                        </td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=3 height=23 class=xl18624916 style='border-right:1.0pt solid black; height:18.0pt'>SHIPPER (NAME &amp; ADDRESS) :</td>
                                        <td colspan=3 class=xl18624916 style='border-right:1.0pt solid black'>Shipment Remarks (lLocal Bank Details)</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=3 height=23 class=xl14824916 style='height:18.0pt'>&nbsp;</td>
                                        <td colspan=3 class=xl14824916 style='border-right:.5pt solid black'>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=3 height=23 class=xl15324916 width=463 style='height:18.0pt;width:348pt;text-transform:uppercase;'>{{ item.hr_unit_name }}</td>
                                        <td colspan=3 class=xl15124916 style='border-right:.5pt solid black'>TO THE ORDER OF:</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=3 height=23 class=xl15124916 style='height:18.0pt'>{{ item.hr_unit_address }}</td>
                                        <td colspan=3 class=xl15124916 style='border-right:.5pt solid black;text-transform:uppercase;'>
                                            {{ item.negotiating_bank }}
                                        </td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=3 height=23 class=xl15124916 style='height:18.0pt'></td>
                                        <td colspan=3 class=xl15124916 style='border-right:.5pt solid black;text-transform:uppercase;'>{{ item.lc_bank_branch_address }}</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=3 height=23 class=xl19724916 style='height:18.0pt'>&nbsp;</td>
                                        <td colspan=3 class=xl18624916 style='border-right:1.0pt solid black'> NOTIFY PARTY (NAME &amp; ADDRESS) :</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=3 height=23 class=xl16224916 style='height:18.0pt'>&nbsp;</td>
                                        <td colspan=3 class=xl18924916 style='border-right:1.0pt solid black'>&nbsp;
                                        </td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=3 height=23 class=xl15424916 style='border-right:1.0pt solid black;height:18.0pt'>CONSIGNEE (NAME &amp; ADDRESS) :</td>
                                        <td colspan=3 class=xl15724916 style='border-right:1.0pt solid black;border-left:none;text-transform:uppercase;' v-html="item.np_address"></td>
                                    </tr>
                                    <!-- <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=3 height=23 class=xl18924916 style='border-right:1.0pt solid black;height:18.0pt'>&nbsp;</td>
                                        <td class=xl13824916></td>
                                    </tr> -->
                                    <!-- <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=3 height=23 class=xl15724916 style='border-right:1.0pt solid black;height:18.0pt'>{{ item.b_name }}</td>
                                        <td colspan=3 class=xl15724916 style='border-right:.5pt solid black;border-left:none'></td>
                                    </tr> -->
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=3 height=23 class=xl15724916 style='border-right:1.0pt solid black;height:18.0pt;text-transform:uppercase;' v-html="item.address"></td>
                                        <td colspan=3 class=xl12624916 style='border-right:.5pt solid black'>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=3 height=23 class=xl15724916 style='border-right:1.0pt solid black;height:18.0pt'></td>
                                        <td colspan=3 class=xl19224916 style='border-right:1.0pt solid black'>Also Notify :<span style='mso-spacerun:yes'> </span></td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=3 height=23 class=xl15724916 style='border-right:1.0pt solid black;height:18.0pt'>&nbsp;</td>
                                        <td colspan=3 class=xl19424916 style='border-right:.5pt solid black'>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=3 height=23 class=xl15724916 style='border-right:1.0pt solid black; height:18.0pt'>&nbsp;</td>
                                        <td colspan=3 class=xl12624916 style='border-right:.5pt solid black'>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=3 height=23 class=xl16424916 style='border-right:1.0pt solid black;height:18.0pt'>&nbsp;</td>
                                        <td colspan=3 class=xl16424916 style='border-right:.5pt solid black;border-left:none'>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=3 height=23 class=xl16424916 style='border-right:1.0pt solid black;height:18.0pt'>&nbsp;</td>
                                        <td colspan=3 class=xl16424916 style='border-right:.5pt solid black;border-left:none'>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=3 height=23 class=xl21024916 style='border-right:1.0pt solid black;height:18.0pt'>PORT OF DISCHARGE</td>
                                        <td colspan=3 class=xl12624916 style='border-right:.5pt solid black'>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=3 height=23 class=xl20724916 style='border-right:1.0pt solid black;height:18.0pt'>{{ item.port_name }}</td>
                                        <td class=xl9624916>CUSTOMER CFS/CY cut-off date</td>
                                        <td class=xl9724916>TERM OF SHIPMENT :</td>
                                        <td class=xl9724916 style='border-left:none'>SERVICE TYPE :</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=2 height=23 class=xl15924916 style='border-right:1.0pt solid black;height:18.0pt'>PORT OF LOADING (Origin)</td>
                                        <td class=xl9324916 style='border-left:none'>PLACE OF DELIVERY (Destination)
                                        </td>
                                        <td class=xl13724916>{{ fields.cut_off_date ? dateFormat(fields.cut_off_date) : '' }}</td>
                                        <td class=xl9824916 style='border-left:none'>FC2</td>
                                        <td class=xl9824916 style='border-left:none'>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=2 height=23 class=xl17424916 style='border-right:.5pt solid black;height:18.0pt;text-transform:uppercase;'>{{ item.port_of_loading }} - BD</td>
                                        <td class=xl9424916 width=222 style='border-left:none;width:167pt;text-transform:uppercase;'>{{ item.destination }}</td>
                                        <td class=xl9924916>Package Type</td>
                                        <td class=xl10124916 style='border-left:none'>H-BL TYPE</td>
                                        <td class=xl10124916 style='border-left:none'>Mode</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=2 height=23 class=xl17224916 style='border-right:1.0pt solid black;height:18.0pt'>Commodity Code</td>
                                        <td class=xl9524916 width=222 style='border-left:none;width:167pt'>HS CODE</td>
                                        <td class=xl10024916>CTN</td>
                                        <td class=xl10224916 style='border-left:none'>OBR - Original BL Required at Destination</td>
                                        <td class=xl12124916>{{ fields.mode }}</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=2 rowspan=2 height=46 class=xl17424916 style='border-right:.5pt solid black;  height:36.0pt'>GEN-General Cargo</td>
                                        <td rowspan=2 class=xl17624916 width=222 style='border-right:.5pt solid black;width:167pt'>{{ item.hs_code }}</td>
                                        <td class=xl12424916 width=261 style='border-left:none;width:196pt'>Inner Package</td>
                                        <td class=xl12324916 width=289 style='width:217pt'>Cargo Handover Date</td>
                                        <td class=xl12224916 width=152 style='width:114pt'>EQUIPMENT TYPE</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td height=23 class=xl10324916 width=261 style='height:18.0pt;border-left:none;width:196pt'>CTN</td>
                                        <td class=xl10324916 width=289 style='width:217pt'>&nbsp;</td>
                                        <td class=xl12524916 width=152 style='border-top:none;width:114pt'>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=2 rowspan=2 height=36 class=xl15424916 style='border-right:1.0pt solid black;border-bottom:1.0pt solid black;height:28.2pt'>MARKS &amp; NUMBERS :</td>
                                        <td colspan=4 rowspan=2 class=xl15424916 style='border-right:1.0pt solid black;border-bottom:1.0pt solid black'>DESCRIPTION OF GOODS :</td>
                                    </tr>
                                    <tr height=13 style='mso-height-source:userset;height:10.2pt'></tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td class="xl13624916" style='height:18.0pt;border-top:none;text-align:left;'>
                                            BENETTON<br/>
                                            ARTICLE :	 <br/>
                                            ART. CODE :	 <br/>
                                            COLOR :	 	<br/>
                                            SIZE :	 	<br/>
                                            QTY :	 	 <br/>
                                            ORDER NO :
                                        </td>
                                        <td class="xl12924916" style='border-top:none;'>&nbsp;</td>
                                        <td class="xl13624916" colspan="4" style='text-wrap:balance;border-top:none;border-left:none;text-align:left;border-right:1.0pt solid black;'>
                                            SN NO: {{ fields.asn_no }}<br/>
                                            <span style="text-transform:uppercase;">{{ item.garment_description }}</span><br/>
                                            <span style="text-transform:uppercase;">{{ item.fabric_description }}</span><br/>
                                            PO NO.- {{ [...new Set(item.po_info.map(item => item.po_no))].join(', ') }} <br/>
                                            JOB NO.- {{ [...new Set(item.po_info.map(item => item.job_no))].join(', ') }}<br/>
                                            STYLE NO.- {{ [...new Set(item.po_info.map(item => item.stl_no))].join(', ') }}<br/>
                                            HS CODE- {{ item.hs_code }}
                                        </td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td class="xl13624916" style='height:18.0pt;border-top:none;text-align:left;border-bottom:1.0pt solid black'>

                                        </td>
                                        <td class="xl12924916" style='border-top:none;border-bottom:1.0pt solid black'>&nbsp;</td>
                                        <td class="xl13624916" style='text-wrap:balance;border-top:none;border-left:none;text-align:left;border-bottom:1.0pt solid black'>
                                            INVOICE NO.: {{ item.invoice_no }}<br/>
                                            EXP NO.: {{ item.exp_no }}<br/>
                                            {{ parseInt(item.lc_type) === 2 ? 'ELC' : 'S/C' }} NO.: {{ item.elc_no }}
                                        </td>
                                        <td class="xl13624916" colspan="3" style='text-wrap:balance;border-top:none;border-left:none;text-align:left;border-right:1.0pt solid black;border-bottom:1.0pt solid black'>
                                        DATE: {{ item.invoice_date }}<br/>
                                            DATE: {{ item.exp_date }}<br/>
                                            DATE: {{ item.elc_date }}
                                        </td>
                                    </tr>
                                    <!-- <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td height=23 class=xl13024916 style='height:18.0pt'>&nbsp;</td>
                                        <td class=xl13224916>&nbsp;</td>
                                        <td class=xl13024916 style='border-left:none'>GIRLS DRESS &amp; GIRLS SHIRT</td>
                                        <td class=xl13124916></td>
                                        <td class=xl13124916></td>
                                        <td class=xl13224916>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td height=23 class=xl13024916 style='height:18.0pt'>&nbsp;</td>
                                        <td class=xl13224916>&nbsp;</td>
                                        <td class=xl13024916 style='border-left:none'>100%<span
                                                style='mso-spacerun:yes'> </span>COTTON</td>
                                        <td class=xl13124916></td>
                                        <td class=xl13124916></td>
                                        <td class=xl13224916>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td height=23 class=xl13024916 style='height:18.0pt'>&nbsp;</td>
                                        <td class=xl13224916>&nbsp;</td>
                                        <td class=xl13024916 colspan=2>PO NO.- 460300808, 460300936, 460300937,
                                            460300938, 460300939, 460300940</td>
                                        <td class=xl13924916></td>
                                        <td class=xl13224916>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td height=23 class=xl13024916 style='height:18.0pt'>BENETTON</td>
                                        <td class=xl13224916>&nbsp;</td>
                                        <td class=xl13024916 colspan=2>JOB NO.- {{ item.po_info.map(item => item.job_no).join(', ').toString() }}<span style='display:none'>4</span>
                                        </td>
                                        <td class=xl13924916></td>
                                        <td class=xl13224916>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td height=23 class=xl13024916 style='height:18.0pt'>ARTICLE :</td>
                                        <td class=xl13224916>&nbsp;</td>
                                        <td class=xl13024916 style='border-left:none'>STYLE NO.- 4T2ZCV024, 5T2ZCQ02O</td>
                                        <td class=xl13124916></td>
                                        <td class=xl13924916></td>
                                        <td class=xl13224916>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td height=23 class=xl13024916 style='height:18.0pt'>ART. CODE :</td>
                                        <td class=xl13224916>&nbsp;</td>
                                        <td class=xl13024916 style='border-left:none'>HS CODE- 620442, 620630</td>
                                        <td class=xl13124916></td>
                                        <td class=xl13924916></td>
                                        <td class=xl13224916>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td height=23 class=xl13024916 style='height:18.0pt'>COLOR :</td>
                                        <td class=xl13224916>&nbsp;</td>
                                        <td class=xl13024916 style='border-left:none'>&nbsp;</td>
                                        <td class=xl13124916></td>
                                        <td class=xl13924916></td>
                                        <td class=xl13224916>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td height=23 class=xl13024916 style='height:18.0pt'>SIZE :</td>
                                        <td class=xl13224916>&nbsp;</td>
                                        <td class=xl13024916 style='border-left:none'>&nbsp;</td>
                                        <td class=xl13124916></td>
                                        <td class=xl13924916></td>
                                        <td class=xl13224916>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td height=23 class=xl13024916 style='height:18.0pt'>QTY :</td>
                                        <td class=xl13224916>&nbsp;</td>
                                        <td class=xl13024916 style='border-left:none'>&nbsp;</td>
                                        <td class=xl13124916></td>
                                        <td class=xl13924916></td>
                                        <td class=xl13224916>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td height=23 class=xl13024916 style='height:18.0pt'>ORDER NO :</td>
                                        <td class=xl13224916>&nbsp;</td>
                                        <td class=xl13024916 style='border-left:none'>&nbsp;</td>
                                        <td class=xl13124916></td>
                                        <td class=xl13124916></td>
                                        <td class=xl13224916>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td height=23 class=xl13024916 style='height:18.0pt'>&nbsp;</td>
                                        <td class=xl13224916>&nbsp;</td>
                                        <td class=xl13024916 style='border-left:none'>&nbsp;</td>
                                        <td class=xl13124916></td>
                                        <td class=xl13124916></td>
                                        <td class=xl13224916>&nbsp;</td>
                                    </tr>
                                    <tr height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td height=23 class=xl13324916 style='height:18.0pt'>&nbsp;</td>
                                        <td class=xl13524916>&nbsp;</td>
                                        <td class=xl13324916 style='border-left:none'>&nbsp;</td>
                                        <td class=xl13424916>&nbsp;</td>
                                        <td class=xl13424916>&nbsp;</td>
                                        <td class=xl13524916>&nbsp;</td>
                                    </tr> -->
                                    <tr class=xl7024916 height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td height=23 class=xl8624916 style='height:18.0pt;border-top:none'>PURCHASE ORDER (PON)</td>
                                        <td class=xl8624916 style='border-top:none;border-left:none'>STYLE#</td>
                                        <td class=xl8624916 style='border-top:none;border-left:none'>QUANTITY (PCS)</td>
                                        <td class=xl8724916 style='border-top:none;border-left:none'>PACKAGES (CTNS)</td>
                                        <td class=xl8824916 style='border-top:none;border-left:none'>GROSS WEIGHT(KGS)</td>
                                        <td class=xl8924916 style='border-top:none;border-left:none'>VOLUME (CBM)</td>
                                    </tr>
                                    <tr height=22 style='mso-height-source:userset;height:16.3pt' v-for="(po,i) in item.po_info" :key="i">
                                        <td height=22 class=xl14024916 style='height:16.3pt'>{{ po.job_no }}</td>
                                        <td class=xl14024916 style='border-left:none'>{{ po.stl_no }}</td>
                                        <td class=xl14024916 style='border-left:none'>{{ po.inv_qty }}</td>
                                        <td class=xl14024916 style='border-left:none'>{{ po.carton_qty }}</td>
                                        <td class=xl14124916 style='border-left:none'>{{ po.gross_weight }}</td>
                                        <td class=xl11224916 style='border-left:none'>{{ po.cbm }}</td>
                                    </tr>
                                    <!-- <tr height=22 style='mso-height-source:userset;height:16.3pt'>
                                        <td height=22 class=xl10424916 style='height:16.3pt;border-top:none'>&nbsp;</td>
                                        <td class=xl10424916 style='border-top:none;border-left:none'>&nbsp;</td>
                                        <td class=xl10624916 style='border-top:none;border-left:none'>&nbsp;</td>
                                        <td class=xl11424916 style='border-top:none;border-left:none'>&nbsp;</td>
                                        <td class=xl11024916 style='border-top:none;border-left:none'>&nbsp;</td>
                                        <td class=xl11324916 style='border-top:none;border-left:none'>&nbsp;</td>
                                    </tr> -->

                                    <tr class=xl7024916 height=23 style='mso-height-source:userset;height:18.0pt'>
                                        <td colspan=2 height=23 class=xl18424916 style='height:18.0pt'>TOTAL =</td>
                                        <td class=xl9024916 style='border-top:none'>{{ new Intl.NumberFormat('en-IN').format(item.total_invoice_qty) }}</td>
                                        <td class=xl11824916>{{ new Intl.NumberFormat('en-IN').format(item.total_ctn_qty) }}</td>
                                        <td class=xl9124916 style='border-left:none'>{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(item.total_gross_weight) }}</td>
                                        <td class=xl9224916 style='border-left:none'>{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(item.total_cbm) }}</td>
                                    </tr>
                                    <tr height=22 style='mso-height-source:userset;height:16.3pt'>
                                        <td height=22 class=xl7124916 style='height:16.3pt'>&nbsp;</td>
                                        <td class=xl7224916>&nbsp;</td>
                                        <td class=xl7224916>&nbsp;</td>
                                        <td class=xl6924916>&nbsp;</td>
                                        <td class=xl6924916>&nbsp;</td>
                                        <td class=xl8424916>&nbsp;</td>
                                    </tr>
                                    <tr height=22 style='mso-height-source:userset;height:16.3pt'>
                                        <td colspan=6 height=22 class=xl14524916 style='border-right:.5pt solid black;height:16.3pt'>THIS SEGMENT IS FOR DGF'S TO FILL-IN</td>
                                    </tr>
                                    <tr height=22 style='mso-height-source:userset;height:16.3pt'>
                                        <td colspan=2 height=22 class=xl18224916 style='border-right:.5pt solid black;height:16.3pt'>A. Delivery Agent</td>
                                        <td colspan=4 class=xl14224916 style='border-right:.5pt solid black;border-left:none'>No</td>
                                    </tr>
                                    <tr height=22 style='mso-height-source:userset;height:16.3pt'>
                                        <td colspan=2 height=22 class=xl17824916 style='border-right:.5pt solid black;height:16.3pt'>B. Export Broker</td>
                                        <td colspan=4 class=xl14224916 style='border-right:.5pt solid black;border-left:none'>No</td>
                                    </tr>
                                    <tr height=22 style='mso-height-source:userset;height:16.3pt'>
                                        <td colspan=2 height=22 class=xl17824916 style='border-right:.5pt solid black;height:16.3pt'>C. Pick Up Transport Company</td>
                                        <td colspan=4 class=xl14224916 style='border-right:.5pt solid black;border-left:none'>No</td>
                                    </tr>
                                    <tr height=22 style='mso-height-source:userset;height:16.3pt'>
                                        <td colspan=2 height=22 class=xl18024916 width=241 style='height:16.3pt;width:181pt'>D. Controlling Customer</td>
                                        <td colspan=4 class=xl14224916 style='border-right:.5pt solid black'>&nbsp;</td>
                                    </tr>
                                    <tr height=22 style='mso-height-source:userset;height:16.3pt'>
                                        <td colspan=2 height=22 class=xl18024916 width=241 style='height:16.3pt;width:181pt'>E. Controlling Agent</td>
                                        <td colspan=4 class=xl14224916 style='border-right:.5pt solid black'>&nbsp;</td>
                                    </tr>
                                    <tr height=22 style='mso-height-source:userset;height:16.3pt'>
                                        <td colspan=2 height=22 class=xl16724916 width=241 style='height:16.3pt;width:181pt;border-bottom:.5pt solid black;'>&nbsp;</td>
                                        <td colspan=4 class=xl16924916 style='border-right:.5pt solid black;border-bottom:.5pt solid black;'>&nbsp;</td>
                                    </tr>
                                    <!-- <tr class=xl7424916 height=22 style='mso-height-source:userset;height:16.3pt'>
                                        <td colspan=2 height=22 class=xl16724916 width=241 style='height:16.3pt;width:181pt;border-bottom:.5pt solid black;'>&nbsp;</td>
                                        <td colspan=4 class=xl16924916 style='border-right:.5pt solid black;border-bottom:.5pt solid black;'>&nbsp;</td>
                                    </tr> -->
                                    <!-- <tr height=22 style='mso-height-source:userset;height:16.3pt'>
                                        <td height=22 class=xl7624916 style='height:16.3pt'>&nbsp;</td>
                                        <td class=xl7724916>&nbsp;</td>
                                        <td class=xl7724916>&nbsp;</td>
                                        <td class=xl7824916>&nbsp;</td>
                                        <td class=xl7824916>&nbsp;</td>
                                        <td class=xl7924916>&nbsp;</td>
                                    </tr>
                                    <tr height=22 style='mso-height-source:userset;height:16.3pt'>
                                        <td height=22 class=xl7624916 style='height:16.3pt'>&nbsp;</td>
                                        <td class=xl7724916>&nbsp;</td>
                                        <td class=xl7724916>&nbsp;</td>
                                        <td class=xl7824916>&nbsp;</td>
                                        <td class=xl7824916>&nbsp;</td>
                                        <td class=xl7924916>&nbsp;</td>
                                    </tr>
                                    <tr height=22 style='mso-height-source:userset;height:16.3pt'>
                                        <td height=22 class=xl8024916 style='height:16.3pt'>&nbsp;</td>
                                        <td class=xl8124916>&nbsp;</td>
                                        <td class=xl8124916>&nbsp;</td>
                                        <td class=xl8224916>&nbsp;</td>
                                        <td class=xl8224916>&nbsp;</td>
                                        <td class=xl8324916>&nbsp;</td>
                                    </tr> -->
                                </table>
                            </div>
                            <!-- /.end panel body -->
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a class="prev_btn btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"
                        @click="$emit('hideModal')"><i class="las la-times"></i> Close
                    </a>
                    <button type="button" class="btn btn-primary btn-sm" @click="printFunction()" tabindex="0">
                        <i class="fa fa-print"></i> Print
                    </button>
                    <!-- <button type="button" class="btn btn-primary btn-sm" @click="excelDownload()" tabindex="0">
                        <i class="fa fa-file-excel-o"></i> Excel
                    </button> -->
                    <!-- <a type="button" class="btn btn-success btn-sm"
                        :href="'/commercial/export/export-document/bill-of-lading/' + item.id + '?export=excel'"
                        tabindex="0">
                        <i class="fa fa-file-excel-o"></i> Excel
                    </a> -->
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: 'DHLForwarding',
        data() {
            return {
                url: window.location.origin,
                btnLoader:false,
                fields:{
                    id:'',
                    so_no:'',
                    asn_no:'',
                    cut_off_date:'',
                    mode:'CFS/CY'
                }
            }
        },
        props: ['item'],
        created() {
            this.fields.id = this.item.id;
            if(this.item.forwarding_data)
            {
                const forwarding_date = JSON.parse(this.item.forwarding_data);
                this.fields.so_no = forwarding_date.so_no;
                this.fields.asn_no = forwarding_date.asn_no;
                this.fields.cut_off_date = forwarding_date.cut_off_date;
                this.fields.mode = forwarding_date.mode ? forwarding_date.mode : 'CFS/CY';
            }
        },
        methods: {
            saveForwardingData()
            {
                this.btnLoader = true;
                axios
                .post("/commercial/export/export-document/forwarding-data-store", this.fields)
                .then((res) => {
                    this.btnLoader = false;
                    $.notify(res.data.message, res.data.status);
                })
                .catch((err) => {
                    console.log(err);
                });
            },
            printFunction() {
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/dhl-forwarding.css",
                    ],
                });

                print.render(document.getElementById("printArea"));
            },
            excelDownload() {
                // step-1
                // var result =
                //     "data:application/vnd.ms-excel," +
                //     encodeURIComponent($("#printarea").html());
                // var link = document.createElement("a");
                // document.body.appendChild(link);
                // link.download = "download.xls"; //You need to change file_name here.
                // link.href = result;
                // link.click();
                // step-2
                // var myWindow = window.open(
                //     "data:application/vnd.ms-excel," + $("#printarea").html()
                // );
                // myWindow.document.title = "mywindow";
                // e.preventDefault();
                // step-3
                // var url =
                //     "data:application/vnd.ms-excel," +
                //     encodeURIComponent($("#printarea").html());
                // location.href = url;
                // return false;

                // step-4
                var tab_text =
                    '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
                tab_text =
                    tab_text +
                    "<head><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet>";
                tab_text = tab_text + "<x:Name>Test Sheet</x:Name>";
                tab_text =
                    tab_text +
                    "<x:WorksheetOptions><x:Panes></x:Panes></x:WorksheetOptions></x:ExcelWorksheet>";
                tab_text =
                    tab_text +
                    "</x:ExcelWorksheets></x:ExcelWorkbook></xml></head><body>";
                tab_text = tab_text + "<table border='1px'>";
                var exportTable = $("#printArea").clone();
                exportTable.find("input").each(function (index, elem) {
                    $(elem).remove();
                });
                tab_text = tab_text + exportTable.html();
                tab_text = tab_text + "</table></body></html>";
                var fileName =
                    name + "_" + parseInt(Math.random() * 10000000000) + ".xlsx";

                //Save the file
                var blob = new Blob([tab_text], {
                    type: "application/vnd.ms-excel;charset=utf-8",
                });

                var link = window.URL.createObjectURL(blob);
                window.location = link;
            },
            dateFormat(date)
            {
                return moment(date).format('DD-MMM-YYYY');
            },
        },
    }
</script>

<style scoped>
.font524916
	{color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;}
.font624916
	{color:#632523;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;}
.xl6924916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	background:white;
	mso-pattern:black none;
	white-space:nowrap;}
.xl7024916
	{padding:0px;
	mso-ignore:padding;
	color:#000099;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	background:white;
	mso-pattern:black none;
	white-space:nowrap;}
.xl7124916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	white-space:nowrap;}
.xl7224916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:none;
	border-bottom:none;
	border-left:none;
	background:white;
	mso-pattern:black none;
	white-space:nowrap;}
.xl7324916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:white;
	mso-pattern:black none;
	white-space:nowrap;}
.xl7424916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:bottom;
	background:white;
	mso-pattern:black none;
	white-space:nowrap;}
.xl7524916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	background:white;
	mso-pattern:black none;
	white-space:nowrap;}
.xl7624916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	white-space:nowrap;}
.xl7724916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	background:white;
	mso-pattern:black none;
	white-space:nowrap;}
.xl7824916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:right;
	vertical-align:middle;
	background:white;
	mso-pattern:black none;
	white-space:nowrap;}
.xl7924916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:right;
	vertical-align:middle;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:white;
	mso-pattern:black none;
	white-space:nowrap;}
.xl8024916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:.5pt solid windowtext;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	white-space:nowrap;}
.xl8124916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:.5pt solid windowtext;
	border-left:none;
	background:white;
	mso-pattern:black none;
	white-space:nowrap;}
.xl8224916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:right;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:.5pt solid windowtext;
	border-left:none;
	background:white;
	mso-pattern:black none;
	white-space:nowrap;}
.xl8324916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:right;
	vertical-align:middle;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:.5pt solid windowtext;
	border-left:none;
	background:white;
	mso-pattern:black none;
	white-space:nowrap;}
.xl8424916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:white;
	mso-pattern:black none;
	white-space:nowrap;}
.xl8524916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	white-space:nowrap;}
.xl8624916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border:1.0pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl8724916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:.5pt solid windowtext;
	border-bottom:1.0pt solid windowtext;
	border-left:1.0pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl8824916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:.5pt solid windowtext;
	border-bottom:1.0pt solid windowtext;
	border-left:.5pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl8924916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:1.0pt solid windowtext;
	border-bottom:1.0pt solid windowtext;
	border-left:.5pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl9024916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:"_\(* \#\,\#\#0\.00_\)\;_\(* \\\(\#\,\#\#0\.00\\\)\;_\(* \0022-\0022??_\)\;_\(\@_\)";
	text-align:center;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl9124916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:"_\(* \#\,\#\#0\.00_\)\;_\(* \\\(\#\,\#\#0\.00\\\)\;_\(* \0022-\0022??_\)\;_\(\@_\)";
	text-align:center;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:.5pt solid windowtext;
	border-bottom:1.0pt solid windowtext;
	border-left:1.0pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl9224916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:"_\(* \#\,\#\#0\.00_\)\;_\(* \\\(\#\,\#\#0\.00\\\)\;_\(* \0022-\0022??_\)\;_\(\@_\)";
	text-align:center;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:1.0pt solid windowtext;
	border-bottom:1.0pt solid windowtext;
	border-left:.5pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl9324916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:1.0pt solid windowtext;
	border-bottom:1.0pt solid windowtext;
	border-left:1.0pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl9424916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:normal;}
.xl9524916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	border:1.0pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:normal;}
.xl9624916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:1.0pt solid windowtext;
	border-bottom:1.0pt solid windowtext;
	border-left:none;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl9724916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border:1.0pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl9824916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl9924916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	border:1.0pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl10024916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:bottom;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl10124916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border:1.0pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl10224916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl10324916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:normal;}
.xl10424916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:"0\;\[Red\]0";
	text-align:center;
	vertical-align:middle;
	border:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl10524916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:"0\;\[Red\]0";
	text-align:general;
	vertical-align:middle;
	border:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl10624916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:"_\(* \#\,\#\#0_\)\;_\(* \\\(\#\,\#\#0\\\)\;_\(* \0022-\0022??_\)\;_\(\@_\)";
	text-align:center;
	vertical-align:middle;
	border:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl10724916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:"_\(* \#\,\#\#0\.00_\)\;_\(* \\\(\#\,\#\#0\.00\\\)\;_\(* \0022-\0022??_\)\;_\(\@_\)";
	text-align:general;
	vertical-align:middle;
	border:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl10824916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:"_\(* \#\,\#\#0\.00_\)\;_\(* \\\(\#\,\#\#0\.00\\\)\;_\(* \0022-\0022??_\)\;_\(\@_\)";
	text-align:center;
	vertical-align:middle;
	border:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl10924916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:"_\(* \#\,\#\#0\.00_\)\;_\(* \\\(\#\,\#\#0\.00\\\)\;_\(* \0022-\0022??_\)\;_\(\@_\)";
	text-align:center;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl11024916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:"_\(* \#\,\#\#0\.00_\)\;_\(* \\\(\#\,\#\#0\.00\\\)\;_\(* \0022-\0022??_\)\;_\(\@_\)";
	text-align:right;
	vertical-align:middle;
	border:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl11124916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:"_\(* \#\,\#\#0\.00_\)\;_\(* \\\(\#\,\#\#0\.00\\\)\;_\(* \0022-\0022??_\)\;_\(\@_\)";
	text-align:general;
	vertical-align:middle;
	border:.5pt solid windowtext;
	mso-background-source:auto;
	mso-pattern:auto;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl11224916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:"0\.00\;\[Red\]0\.00";
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:.5pt solid windowtext;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl11324916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:"0\.00\;\[Red\]0\.00";
	text-align:center;
	vertical-align:middle;
	border:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl11424916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:0;
	text-align:center;
	vertical-align:middle;
	border:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl11524916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:0;
	text-align:general;
	vertical-align:middle;
	border:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl11624916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:0;
	text-align:center;
	vertical-align:middle;
	border:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl11724916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:0;
	text-align:center;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl11824916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:"\#\,\#\#0_\)\;\\\(\#\,\#\#0\\\)";
	text-align:center;
	vertical-align:middle;
	border:1.0pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl11924916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border:1.0pt solid windowtext;
	mso-background-source:auto;
	mso-pattern:auto;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl12024916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:"0\;\[Red\]0";
	text-align:general;
	vertical-align:middle;
	border:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:normal;}
.xl12124916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl12224916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	white-space:normal;}
.xl12324916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:none;
	border-bottom:1.0pt solid windowtext;
	border-left:none;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:normal;}
.xl12424916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	border:.5pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:normal;}
.xl12524916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:normal;}
.xl12624916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl12724916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:1.0pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl12824916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:top;
	border-top:1.0pt solid windowtext;
	border-right:none;
	border-bottom:none;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl12924916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:top;
	border-top:1.0pt solid windowtext;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl13024916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:top;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	mso-background-source:auto;
	mso-pattern:auto;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl13124916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:top;
	mso-background-source:auto;
	mso-pattern:auto;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl13224916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:top;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl13324916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:top;
	border-top:none;
	border-right:none;
	border-bottom:1.0pt solid windowtext;
	border-left:.5pt solid windowtext;
	mso-background-source:auto;
	mso-pattern:auto;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl13424916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:top;
	border-top:none;
	border-right:none;
	border-bottom:1.0pt solid windowtext;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl13524916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:top;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:1.0pt solid windowtext;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl13624916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:top;
	border-top:1.0pt solid windowtext;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	mso-background-source:auto;
	mso-pattern:auto;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl13724916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:"dd\\-mmm\\-yyyy";
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl13824916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl13924916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:top;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl14024916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:top;
	border:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl14124916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:"_\(* \#\,\#\#0\.00_\)\;_\(* \\\(\#\,\#\#0\.00\\\)\;_\(* \0022-\0022??_\)\;_\(\@_\)";
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:.5pt solid windowtext;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl14224916
	{padding:0px;
	mso-ignore:padding;
	color:#3F3F76;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:none;
	border-bottom:.5pt solid windowtext;
	border-left:.5pt solid windowtext;
	background:#D9D9D9;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl14324916
	{padding:0px;
	mso-ignore:padding;
	color:#3F3F76;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:none;
	border-bottom:.5pt solid windowtext;
	border-left:none;
	background:#D9D9D9;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl14424916
	{padding:0px;
	mso-ignore:padding;
	color:#3F3F76;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:.5pt solid windowtext;
	border-bottom:.5pt solid windowtext;
	border-left:none;
	background:#D9D9D9;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl14524916
	{padding:0px;
	mso-ignore:padding;
	color:white;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:none;
	border-bottom:.5pt solid windowtext;
	border-left:.5pt solid windowtext;
	background:black;
	mso-pattern:black none;
	white-space:nowrap;}
.xl14624916
	{padding:0px;
	mso-ignore:padding;
	color:white;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:none;
	border-bottom:.5pt solid windowtext;
	border-left:none;
	background:black;
	mso-pattern:black none;
	white-space:nowrap;}
.xl14724916
	{padding:0px;
	mso-ignore:padding;
	color:white;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:.5pt solid windowtext;
	border-bottom:.5pt solid windowtext;
	border-left:none;
	background:black;
	mso-pattern:black none;
	white-space:nowrap;}
.xl14824916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:#DCE6F1;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl14924916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	background:#DCE6F1;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl15024916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:#DCE6F1;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl15124916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl15224916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl15324916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:normal;}
.xl15424916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:none;
	border-bottom:none;
	border-left:1.0pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl15524916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:none;
	border-bottom:none;
	border-left:none;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl15624916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:1.0pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl15724916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:1.0pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl15824916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:1.0pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl15924916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:1.0pt solid windowtext;
	border-left:1.0pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl16024916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:1.0pt solid windowtext;
	border-left:none;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl16124916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:1.0pt solid windowtext;
	border-bottom:1.0pt solid windowtext;
	border-left:none;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl16224916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl16324916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl16424916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:1.0pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl16524916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl16624916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl16724916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:top;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:#D9D9D9;
	mso-pattern:black none;
	white-space:normal;}
.xl16824916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:top;
	background:#D9D9D9;
	mso-pattern:black none;
	white-space:normal;}
.xl16924916
	{padding:0px;
	mso-ignore:padding;
	color:#3F3F76;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:.5pt solid #7F7F7F;
	border-bottom:.5pt solid windowtext;
	border-left:.5pt solid windowtext;
	background:#D9D9D9;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl17024916
	{padding:0px;
	mso-ignore:padding;
	color:#3F3F76;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:.5pt solid #7F7F7F;
	border-bottom:.5pt solid windowtext;
	border-left:.5pt solid #7F7F7F;
	background:#D9D9D9;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl17124916
	{padding:0px;
	mso-ignore:padding;
	color:#3F3F76;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:.5pt solid windowtext;
	border-bottom:.5pt solid windowtext;
	border-left:.5pt solid #7F7F7F;
	background:#D9D9D9;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl17224916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:.5pt solid windowtext;
	border-bottom:1.0pt solid windowtext;
	border-left:1.0pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl17324916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:1.0pt solid windowtext;
	border-bottom:1.0pt solid windowtext;
	border-left:.5pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl17424916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl17524916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl17624916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:normal;}
.xl17724916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:normal;}
.xl17824916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:#D9D9D9;
	mso-pattern:black none;
	white-space:nowrap;}
.xl17924916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:#D9D9D9;
	mso-pattern:black none;
	white-space:nowrap;}
.xl18024916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:#D9D9D9;
	mso-pattern:black none;
	white-space:normal;}
.xl18124916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	background:#D9D9D9;
	mso-pattern:black none;
	white-space:normal;}
.xl18224916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:#D9D9D9;
	mso-pattern:black none;
	white-space:nowrap;}
.xl18324916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:#D9D9D9;
	mso-pattern:black none;
	white-space:nowrap;}
.xl18424916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:"0\;\[Red\]0";
	text-align:center;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl18524916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:"0\;\[Red\]0";
	text-align:center;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:none;
	border-bottom:none;
	border-left:none;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl18624916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:none;
	border-bottom:1.0pt solid windowtext;
	border-left:1.0pt solid windowtext;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl18724916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:none;
	border-bottom:1.0pt solid windowtext;
	border-left:none;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl18824916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:1.0pt solid windowtext;
	border-bottom:1.0pt solid windowtext;
	border-left:none;
	background:#EEECE1;
	mso-pattern:black none;
	white-space:nowrap;}
.xl18924916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:none;
	border-bottom:none;
	border-left:1.0pt solid windowtext;
	background:#DCE6F1;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl19024916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:none;
	border-bottom:none;
	border-left:none;
	background:#DCE6F1;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl19124916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:1.0pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:#DCE6F1;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl19224916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:none;
	border-bottom:1.0pt solid windowtext;
	border-left:none;
	background:#DDD9C4;
	mso-pattern:black none;
	white-space:nowrap;}
.xl19324916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:1.0pt solid windowtext;
	border-bottom:1.0pt solid windowtext;
	border-left:none;
	background:#DDD9C4;
	mso-pattern:black none;
	white-space:nowrap;}
.xl19424916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	background:#DCE6F1;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl19524916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:#DCE6F1;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl19624916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:1.0pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl19724916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl19824916
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl19924916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:none;
	border-bottom:none;
	border-left:none;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl20024916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl20124916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:bottom;
	border-top:.5pt solid windowtext;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	mso-background-source:auto;
	mso-pattern:auto;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl20224916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:bottom;
	border-top:.5pt solid windowtext;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl20324916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	white-space:normal;}
.xl20424916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:none;
	border-bottom:none;
	border-left:none;
	background:white;
	mso-pattern:black none;
	white-space:normal;}
.xl20524916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	background:white;
	mso-pattern:black none;
	white-space:normal;}
.xl20624916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	background:white;
	mso-pattern:black none;
	white-space:normal;}
.xl20724916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:1.0pt solid windowtext;
	border-left:1.0pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl20824916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:1.0pt solid windowtext;
	border-left:none;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl20924916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:1.0pt solid windowtext;
	border-bottom:1.0pt solid windowtext;
	border-left:none;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl21024916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:none;
	border-bottom:1.0pt solid windowtext;
	border-left:1.0pt solid windowtext;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl21124916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:none;
	border-bottom:1.0pt solid windowtext;
	border-left:none;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl21224916
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:1.0pt solid windowtext;
	border-right:1.0pt solid windowtext;
	border-bottom:1.0pt solid windowtext;
	border-left:none;
	background:white;
	mso-pattern:black none;
	mso-protection:unlocked visible;
	white-space:nowrap;}
.xl21324916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:400;
	font-style:italic;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:right;
	vertical-align:middle;
	background:white;
	mso-pattern:black none;
	white-space:nowrap;}
.xl21424916
	{padding:0px;
	mso-ignore:padding;
	color:#632523;
	font-size:10.0pt;
	font-weight:400;
	font-style:italic;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:right;
	vertical-align:middle;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:none;
	background:white;
	mso-pattern:black none;
	white-space:nowrap;}
    .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}
.modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}
.modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}
</style>
