<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-md-8 text-left d-flex">
                            <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip"
                                data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> Bundle
                                Record</h5>
                        </div>
                        <div class="col-md-4 text-right" style="display: flex;justify-content: end;align-items: center;">
                            
                            <span type="button" class="btn btn-sm btn-primary hidden-print" @click="printReport(item.id)"
                                data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report"
                                style="font-size: 14px;margin-left: 10px;margin-right: 10px;">
                                <i class="las la-print"></i> Print
                            </span>

                        </div>
                    </div>

                </div>
                <div class="modal-body" id="printArea">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th colspan="7">{{ item.stl_remark }} | {{ item.po_remarks }}</th>
                            </tr>
                            <tr>
                                <th colspan="7">Cut No. {{ item.cut_no }}</th>
                            </tr>
                            <tr>
                                <th colspan="6">
                                    <div style="display: inline-flex;">
                                        <span>Number of Layers: </span>
                                        <template v-if="!isEdit">
                                            <span style="border: 1px solid #cccccc; width: 100px; border-radius: 4px; text-align: center; padding: 0.200rem 0.75rem;">{{ numberOfItem }}</span>
                                            <button class="btn btn-sm btn-info" @click="isEdit = true;"><i class="las la-edit"></i> Edit</button>
                                        </template>
                                        <template v-else>
                                            <span><input type="text" style="width: 100px;" v-model="numberOfItem" class="form-control"/></span>
                                            <button class="btn btn-sm btn-success" @click="saveNumOfItem(item.id)"><i class="las la-save"></i> Save</button>
                                        </template>
                                        
                                    </div>
                                </th>
                                <th>{{ item.sg }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th>Bundle No.</th>
                                <th>Size</th>
                                <th>Start Ply</th>
                                <th>End Ply</th>
                                <th>No of Pieces</th>
                                <th>Shade</th>
                                <th>Action</th>
                            </tr>
                            <template v-for="size in item.records">
                                <template v-for="row in size">
                                    <template v-for="(_row, _r) in row">
                                        <tr>
                                            <td>{{ _row.bundle_no }}</td>
                                            <td>{{ _row.size }} ({{ _row.size_group }})</td>
                                            <td>{{ _row.start_ply }}</td>
                                            <td>{{ _row.end_ply }}</td>
                                            <td>{{ _row.qty }}</td>
                                            <td>{{ _row.shade }}</td>
                                            <td><button class="btn btn-sm btn-primary" @click="printPo(item, _row)">QR Generate</button></td>
                                        </tr>
                                    </template>
                                    
                                    <tr>
                                        <td style="height: 28.56px;" colspan="7"></td>
                                    </tr>
                                </template>
                            </template>
                            <tr>
                                <td colspan="4"></td>
                                <td style="font-weight: 700; font-size: 20px;">{{ item.total_qty }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="modal fade apps-modal" id="poPrintModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel"
            aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto; width: 90%; left: 0; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 400px;">
                    <div class="modal-header">
                        
                        <a> Bundle Cut </a>
                        <button class="btn btn-md btn-success" onclick="printMe('print-po-scan')" style="margin-right: 100px;"><i class="fa fa-print"></i> QR Code</button>
                        <!-- <h4 id="modal-title-right-extra" class="modal-title right-modal-title text-center"> Purchase Order</h4>  -->
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    </div>
                    <div class="modal-body">
                        
                        <div class="content-area p-4">
                            <div class="item_section quick-bom-table row justify-content-center" id="print-po-scan">

                                <div v-for="p in po_info" class="col-2 p-0 border-1" style="margin-top:15px;page-break-after: always;">
                                    <div class="text-center" style="width:120px">
                                        <p style="font-size:14px; font-weight:bold;letter-spacing: 2px; letter-space padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;text-align:center">{{ p.po_no }}</p>
                                        <p style="font-size:14px; font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;text-align:center">{{ p.clr_name }}</p>
                                        <!-- <p style="font-size:13px; letter-spacing: 2px; font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;text-align:center">Qty: {{ p.clr_qty }}</p> -->
                                        <p style="font-size:12px; font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;margin-left:0px;text-align:center">
                                            {{ p.stl_no.length >= 13 ? p.stl_no.substring(0,13) + ".." : p.stl_no }}
                                        </p>
                                        <p style="font-size:13px; letter-spacing: 2px; font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;text-align:center">Line: {{ p.line_name }}</p>
                                        <img :src="p.url" rel="nofollow" alt="qr code" style=" height: 115px;text-align:center">
                                        <p style="font-size:23px; font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;margin-left:0px;text-align:center;text-transform:uppercase">
                                            {{ p.shade }}-{{ p.shrinkage }}-{{ p.size }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import moment from 'moment';
export default {
    name: "BundleRecord",
    props: ['item'],
    data() {
        return {
            isEdit: false,
            numberOfItem: '--',
            print_po: {},
            panelFlag: 1,
            po_info: []
        }
    },
    created() {
        this.numberOfItem = this.item.num_of_item ?? '--';
    },
    methods: {
        printReport(masterId) {
            console.log('oops');
            window.open(`${this.$parent.dataUrl}/${masterId}/records?action=print`, '_blank');
            // console.log('invoke print');
            // var base_url = window.location.origin;
            // var print = new SimplePrint({
            //     styles: [
            //         // base_url + "/assets/css/bootstrap-5-2-0.css",
            //         base_url + "/assets/css/print/commercial/" + (parseInt(this.item.mr_buyer_b_id) === 49 ? "gstar-export-invoice.css" : "export-invoice.css"),
            //     ],
            // });
            // print.render(document.getElementById("printArea"));
        },
        saveNumOfItem(masterId) {
            axios.patch(`${this.$parent.dataUrl}/${masterId}/records`, { 'num_of_item': this.numberOfItem })
                .then(res => {
                    console.log(res);
                    this.isEdit = false;
                    // this.viewData = res.data;
                    // this.bundleRecordModal = true;
                })
                .catch(err => console.log(err));

            // this.$parent.saveNumOfItem(masterId, this.numberOfItem);
            this.isEdit = false;
        },
        async printPo(item, row){
            // console.log(key, item);
            this.print_po = {};
            // this.shade_info = [];
            this.panelFlag = 1;
            // if(parseInt(po.in_qty) == 0){
            //     $.notify('In Quantity less than 1!', 'error');
            //     return ;
            // }
            // if(typeof po.hr_line_id === 'undefined'){
            //     $.notify('This line is not sewing-in, please save and try again!', 'error');
            //     return ;
            // }
            // $("#poPrintModal").modal('show');
            // let emptySh = JSON.parse(JSON.stringify(this.empty_shade));
            // emptySh.qty = po.in_qty;
            // this.shade_info.push(emptySh)
            this.print_po = item;
            this.print_po.line_name = 'line_name';
            // console.log(this.print_po)
            // this.shade = '';
            // this.shrinkage = '';
            // let po = JSON.parse(JSON.stringify(item));
            this.po_info = [];
            let noRange = _.range(parseInt(row.qty));
            console.log(noRange);
            const today = new Date();
            let timekey = today.getHours()+''+today.getMinutes()+''+today.getSeconds();
            var data = '';
            noRange.forEach(i=>{
                let d = [];
                d['master_id'] = item.id;
                d['ssid'] = item.ssid;
                d['po_no'] = item.po_id; //po.po_no;
                d['code'] = item.code;
                // d['sl'] = value.shade+i;
                // let serial = timekey+''+i;
                // d['clr_name'] = 1; //po.clr_name;
                // d['clr_qty'] = 1; //po.clr_qty;
                d['stl_no'] = item.stl_id;
                // d['line_name'] = 1; //po.line_name;
                d['size'] = row.size;
                d['shade'] = row.shade
                d['shrinkage'] = item.sg
                // data = 'ID%3A'+po.po_id+'%0APO%3A%20'+po.po_no+'%0AOrder%3A'+po.order_code+'%0Astyle%3A'+po.stl_no+'%0Astlid%3A'+po.stl_id+'%0Asl%3A'+i;
                data = 'ID%3A'+item.po_id+'%0Asl%3A'+timekey+''+i+'%0Ass%3A'+item.ssid+'%0As%3A'+row.size;
                d['url'] = "https://chart.googleapis.com/chart?cht=qr&chl="+data+"&chs=100x100&choe=UTF-8&chld=L|2";
                this.po_info.push(d)
            });
            // console.log(this.po_info)
            // if(parseInt(po.in_qty) > 0){
               $("#poPrintModal").modal('show'); 
            // }
        },
    },


}
</script>

<style scoped>
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
</style>
