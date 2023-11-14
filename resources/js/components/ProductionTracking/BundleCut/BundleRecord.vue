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
                                <!-- <th><button class="btn btn-sm btn-primary" @click="printAllPo(item)">Generate All QR Code</button></th> -->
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
                                        <td style="height: 28.56px;" colspan="4"></td>
                                        <td style="height: 28.56px;"><strong>{{ row.reduce((a, b) =>  parseInt(a) + parseInt(b.qty), 0) }}</strong></td>
                                        <td style="height: 28.56px;"></td>
                                        <td><button class="btn btn-sm btn-success pull-right" @click="printGrpPo(item, row)">QR Generate Group Wise</button></td>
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
                        
                        <div class="content-area pl-2 pr-2 pt-0">
                            <div class="item_section quick-bom-table row justify-content-center" id="print-po-scan">
                                <template v-if="!isGrpPoProcess">
                                    <div v-for="(p, k) in po_info" class="col-2 p-0 border-1" style="margin-top:0px; margin-left:0px; page-break-after: always; border-bottom: 1px dashed #000;padding-bottom:13px;width:70px;">
                                        <div class="text-center" style="width:70px;">
                                            <p style="font-size:10px; padding-top:0; margin-bottom: 0; margin-top:0;text-align:center">{{ p.po_no }}</p>
                                            <p style="font-size:10px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;text-align:center">
                                                <!-- {{ p.clr_name }} -->
                                                {{ p.clr_name.length >= 11 ? p.clr_name.substring(0,11) + ".." : p.clr_name }}
                                            </p>
                                            
                                            <p style="font-size:10px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;margin-left:0px;text-align:center;line-height:1">
                                                {{ p.stl_no.length >= 9 ? p.stl_no.substring(0,9) + ".." : p.stl_no }}
                                            </p>
                                            <p style="font-size:10px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;text-align:center;line-height:1">{{ p.size }}({{ k+1 }})</p>
                                            <p style="font-size:10px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;margin-left:0px;text-align:center;text-transform:uppercase;line-height:1">
                                                {{ p.cut_no }}-B#{{ p.bundle_no }}
                                            </p>
                                            <p style="font-size:10px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;margin-left:0px;text-align:center;line-height:1">
                                                Line: 21
                                            </p>
                                            <img :src="p.url" rel="nofollow" alt="qr code" style=" height: 70px;text-align:center">
                                            <p style="font-size:10px; padding-bottom: 0; padding-top:0; margin-bottom: 5px; margin-top:0;margin-left:0px;text-align:center;text-transform:uppercase;">
                                                {{ p.shrinkage }}-{{ p.shade }}
                                            </p>
                                        </div>
                                    </div>
                                </template>
                                <!-- <template v-else-if="isBlukPoProcess">
                                    <template v-for="(_p_i, pk) in po_info">
                                        <template v-for="(_po_info, pik) in _p_i">
                                            <div v-for="(p, k) in _po_info" class="col-2 p-0 border-1" style="margin-top:0px;page-break-after: always; border-bottom: 1px dashed #000;padding-bottom:13px;">
                                                <template v-if="p._cut_no != undefined">
                                                    <p style="text-align:center; font-size:24px; font-weight:bold;"><strong>{{ p._size }}</strong></p>
                                                    <p style="text-align:center; font-size:20px; font-weight:bold;"><strong>{{ p._shade }}</strong></p>
                                                    <p style="text-align:center; font-size:30px; font-weight:bold;"><strong>{{ p._bundle_no }}</strong></p>
                                                    <p style="text-align:center; font-size:18px; font-weight:bold;"><strong>{{ p._cut_no }}</strong></p>
                                                    <p style="text-align:center; font-size:18px; font-weight:bold;"><strong>--- END HERE ---</strong></p>
                                                </template>
                                                <template v-else>
                                                    <div class="text-center" style="width:120px;">
                                                        <p style="font-size:13px; font-weight:bold;letter-spacing: 2px; letter-space padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;text-align:center">{{ p.po_no }}</p>
                                                        <p style="font-size:12px; font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;text-align:center">
                                                            
                                                            {{ p.clr_name.length >= 13 ? p.clr_name.substring(0,13) + ".." : p.clr_name }}
                                                        </p>
                                                        
                                                        <p style="font-size:12px; font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;margin-left:0px;text-align:center;line-height:1">
                                                            {{ p.stl_no.length >= 13 ? p.stl_no.substring(0,13) + ".." : p.stl_no }}
                                                        </p>
                                                        <p style="font-size:12px;font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;text-align:center;line-height:1">{{ p.size }}({{ k+1 }})</p>
                                                        <p style="font-size:15px; font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;margin-left:0px;text-align:center;text-transform:uppercase;line-height:1">
                                                            C#{{ p.cut_no }}-B#{{ p.bundle_no }}
                                                        </p>
                                                        <img :src="p.url" rel="nofollow" alt="qr code" style=" height: 105px;text-align:center">
                                                        <p style="font-size:18px; font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;margin-left:0px;text-align:center;text-transform:uppercase;">
                                                            {{ p.shade }}-{{ p.shrinkage }}
                                                        </p>
                                                    </div>
                                                </template>
                                            </div>
                                        </template>
                                    </template>
                                </template> -->
                                <template v-else>
                                    <template v-for="(_po_info, pik) in po_info">
                                        <div v-for="(p, k) in _po_info" class="col-2 p-0 border-1" style="margin-top:0px;page-break-after: always; border-bottom: 1px dashed #000;padding-bottom:13px;">
                                            <template v-if="p._cut_no != undefined">
                                                <p style="font-size:11px; font-weight:bold;"><strong>{{ p._size }}</strong></p>
                                                <p style="font-size:11px; font-weight:bold;"><strong>{{ p._shade }}</strong></p>
                                                <p style="font-size:11px; font-weight:bold;"><strong>{{ p._bundle_no }} | {{ p._cut_no }}</strong></p>
                                                <p style="font-size:11px; font-weight:bold;"><strong>END HERE</strong></p>
                                            </template>
                                            <template v-else>
                                                <div class="text-center" style="width:70px;">
                                                    <p style="font-size:11px; font-weight:bold; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;text-align:center">{{ p.po_no }}</p>
                                                    <p style="font-size:11px; font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;text-align:center">
                                                        <!-- {{ p.clr_name }} -->
                                                        {{ p.clr_name.length >= 11 ? p.clr_name.substring(0,11) + ".." : p.clr_name }}
                                                    </p>
                                                    
                                                    <p style="font-size:11px; font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;margin-left:0px;text-align:center;line-height:1">
                                                        {{ p.stl_no.length >= 9 ? p.stl_no.substring(0,9) + ".." : p.stl_no }}
                                                    </p>
                                                    <p style="font-size:11px;font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;text-align:center;line-height:1">{{ p.size }}({{ k+1 }})</p>
                                                    <p style="font-size:11px; font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;margin-left:0px;text-align:center;text-transform:uppercase;line-height:1">
                                                        {{ p.cut_no }}-B#{{ p.bundle_no }}
                                                    </p>
                                                    <!-- <p style="font-size:10px; font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;margin-left:0px;text-align:center;line-height:1">
                                                        Line: 21
                                                    </p> -->
                                                    <img :src="p.url" rel="nofollow" alt="qr code" style=" height: 70px;text-align:center">
                                                    <p style="font-size:11px; font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;margin-left:0px;text-align:center;text-transform:uppercase;">
                                                        {{ p.shrinkage }}-{{ p.shade }}
                                                    </p>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </template>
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
            po_info: [],
            // isBlukPoProcess: false,
            isGrpPoProcess: false,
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
        // async printAllPo(item) {
        //     this.isBlukPoProcess = true;
        //     this.isGrpPoProcess = false;
        //     const records = Object.values(item.records);
        //     records.map(size => {
        //         let _size = Object.values(size);
        //         this.po_info = [];
        //         _size.map(row => {
        //             let _r = Object.values(row);
        //             _r.map(row => {
        //                 let po_info = [];
        //                 let noRange = _.range(parseInt(row.qty));
        //                 let today = new Date();
        //                 let timekey = today.getHours() + '' + today.getMinutes() + '' + today.getSeconds();
        //                 let data = '';

        //                 // console.log(noRange)
        //                 noRange.forEach(i => {
        //                     let d = [];
        //                     d['master_id'] = item.id;
        //                     d['ssid'] = item.ssid;
        //                     d['po_no'] = row.po_no; //po.po_no;
        //                     d['code'] = item.code;
        //                     d['clr_name'] = item.clr_name;
        //                     d['stl_no'] = row.stl_no;
        //                     d['cut_no'] = item.cut_no;
        //                     d['bundle_no'] = row.bundle_no;
        //                 //     // d['line_name'] = 1; //po.line_name;
        //                     d['size'] = row.size;
        //                     d['shade'] = row.shade;
        //                     d['shrinkage'] = row.shrinkage;
        //                     data = 'ID%3A'+item.po_id+'%0Asl%3A'+timekey+''+i+'%0Ass%3A'+item.ssid;
        //                     d['url'] = "https://chart.googleapis.com/chart?cht=qr&chl="+data+"&chs=100x100&choe=UTF-8&chld=L|2";
        //                     po_info.push(d)
        //                 });
        //                 let d = [];
        //                 d['_bundle_no'] = row.bundle_no;
        //                 d['_shade'] = row.shade;
        //                 d['_size'] = row.size;
        //                 d['_cut_no'] = item.cut_no;
        //                 // console.log(d)
        //                 po_info.push(d)
        //                 this.po_info.push(po_info)
        //                 // console.log(this.po_info)
        //             });
        //             if(this.po_info.length > 0){
        //             $("#poPrintModal").modal('show'); 
        //             } else {
        //                 $.notify('No Record Found!', 'error');
        //             }
        //         });
        //     });
        // },
        async printGrpPo (item, _row) {
            // this.isBlukPoProcess = false;
            this.isGrpPoProcess = true;
            let _r = Object.values(_row);
            // console.log(_r);
            _r.map(row => {
                let po_info = [];
                let noRange = _.range(parseInt(row.qty));
                let today = new Date();
                let timekey = today.getHours() + '' + today.getMinutes() + '' + today.getSeconds();
                let data = '';

                // console.log(noRange)
                noRange.forEach(i => {
                    let d = [];
                    d['master_id'] = item.id;
                    d['ssid'] = item.ssid;
                    d['po_no'] = row.po_no; //po.po_no;
                    d['code'] = item.code;
                    d['clr_name'] = item.clr_name;
                    d['stl_no'] = row.stl_no;
                    d['cut_no'] = item.cut_no;
                    d['bundle_no'] = row.bundle_no;
                    // d['line_name'] = 1; //po.line_name;
                    d['size'] = row.size;
                    d['shade'] = row.shade;
                    d['shrinkage'] = row.shrinkage;
                    data = 'ID%3A'+item.po_id+'%0Asl%3A'+timekey+''+i+'%0Ass%3A'+item.ssid;
                    d['url'] = "https://chart.googleapis.com/chart?cht=qr&chl="+data+"&chs=100x100&choe=UTF-8&chld=L|2";
                    po_info.push(d)
                });
                let d = [];
                d['_bundle_no'] = row.bundle_no;
                d['_shade'] = row.shade;
                d['_size'] = row.size;
                d['_cut_no'] = item.cut_no;
                // console.log(d)
                po_info.push(d)
                this.po_info.push(po_info)
                // console.log(this.po_info)
            });
            if(this.po_info.length > 0){
               $("#poPrintModal").modal('show'); 
            } else {
                $.notify('No Record Found!', 'error');
            }
        },
        async printPo(item, row){
            // this.isBlukPoProcess = false;
            this.isGrpPoProcess = false;
            // console.log(row)
            // console.log(key, item);
            this.print_po = {};
            // this.shade_info = [];
            this.panelFlag = 1;
            // if(parseInt(po.in_qty) == 0){
            //     $.notify('In Quantity less than 1!', 'error');
            //     return ;
            // }
            
            this.print_po = item;
            
            this.po_info = [];
            let noRange = _.range(parseInt(row.qty));
            // console.log(noRange);
            const today = new Date();
            let timekey = today.getHours()+''+today.getMinutes()+''+today.getSeconds();
            var data = '';
            noRange.forEach(i=>{
                let d = [];
                d['master_id'] = item.id;
                d['ssid'] = item.ssid;
                d['po_no'] = row.po_no; //po.po_no;
                d['code'] = item.code;
                d['clr_name'] = item.clr_name;
                d['stl_no'] = row.stl_no;
                d['cut_no'] = item.cut_no;
                d['bundle_no'] = row.bundle_no;
                // d['line_name'] = 1; //po.line_name;
                d['size'] = row.size;
                d['shade'] = row.shade;
                d['shrinkage'] = row.shrinkage;
                data = 'ID%3A'+item.po_id+'%0Asl%3A'+timekey+''+i+'%0Ass%3A'+item.ssid;
                d['url'] = "https://chart.googleapis.com/chart?cht=qr&chl="+data+"&chs=100x100&choe=UTF-8&chld=L|2";
                this.po_info.push(d)
            });
            // console.log(this.po_info)
            if(this.po_info.length > 0){
               $("#poPrintModal").modal('show'); 
            }else{
                $.notify('No Record Found!', 'error');
            }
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
