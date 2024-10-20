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
                                <th colspan="8">{{ item.stl_remark }} | {{ item.po_remarks }}</th>
                            </tr>
                            <tr>
                                <th colspan="7">Cut No. {{ item.cut_no }}</th>
                                <th>
                                    <button class="btn btn-sm btn-primary" @click="printAllPo(item)">Generate All QR Code</button>
                                </th>
                            </tr>
                            <tr>
                                <th colspan="7">
                                    <div style="display: inline-flex;">
                                        <!-- <span>Number of Layers: {{ item.total_layers }}</span> -->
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
                                <th width="20">Line&nbsp;Name</th>
                                <th>Action</th>
                            </tr>
                            <template v-for="size in item.records">
                                <template v-for="row in size">
                                    <template v-for="(_row, _r) in row">
                                        <tr :class="_row.printed">
                                            <td>{{ _row.bundle_no }}</td>
                                            <td>
                                                {{ _row.size }} ({{ _row.size_group }}) 
                                                <span v-if="_row.bundle_category == 1">
                                                    ({{ _row.ref_po_no != null?_row.ref_po_no:_row.po_no }})
                                                </span>
                                                
                                            </td>
                                            <td>{{ _row.start_ply }}</td>
                                            <td>{{ _row.end_ply }}</td>
                                            <td>{{ _row.qty }}</td>
                                            <td>{{ _row.shade }} {{ _row.shade_remarks }}</td>
                                            <td>
                                                <input type="text" class="form-control" style="width: 100px;" v-model="_row.line_name">
                                            </td>
                                            <td><button class="btn btn-sm btn-primary" @click="printPo(item, _row)">QR Generate</button></td>
                                        </tr>
                                    </template>

                                    <tr>
                                        <td style="height: 28.56px;" colspan="4"></td>
                                        <td style="height: 28.56px;"><strong>{{ row.reduce((a, b) =>  parseInt(a) + parseInt(b.qty), 0) }}</strong></td>
                                        <td style="height: 28.56px;"></td>
                                        <td></td>
                                        <td>
                                            <!-- <button class="btn btn-sm btn-success pull-right" @click="printGrpPo(item, row)">QR Generate Group Wise</button> -->
                                        </td>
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
                        <!-- onclick="printMe('print-po-scan')" -->
                        <button class="btn btn-md btn-success" @click="printReportGd()" id="printMe" style="margin-right: 100px;"><i class="fa fa-print"></i> QR Code</button>
                        <!-- <h4 id="modal-title-right-extra" class="modal-title right-modal-title text-center"> Purchase Order</h4>  -->
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    </div>
                    <div class="modal-body">

                        <div class="content-area pl-2 pr-2 pt-0">
                            <div class="item_section quick-bom-table row justify-content-center" id="print-po-scan">
                                <template v-if="!isGrpPoProcess">
                                    <div v-for="(p, k) in po_info" class="col-2 p-0 border-1" style="margin-top:2px; margin-left:0px; page-break-after: always; border-bottom: 1px dashed #000; width:70px;">
                                        <div class="text-center" style="width:70px; text-align:center;">
                                            <p style="font-size:9px; padding-top:0; margin-bottom: 0; margin-top:0;text-align:center">{{ p.po_no }}</p>
                                            <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;text-align:center">
                                                {{ p.clr_name.length >= 11 ? p.clr_name.substring(0,11) + ".." : p.clr_name }}
                                            </p>

                                            <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;margin-left:0px;text-align:center;line-height:1">
                                                {{ p.stl_no.length >= 9 ? p.stl_no.substring(0,9) + ".." : p.stl_no }}
                                            </p>
                                            <p style="font-size:10px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;text-align:center;line-height:1">{{ p.size }}({{ k+1 }})</p>
                                            <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;margin-left:0px;text-align:center;text-transform:uppercase;line-height:1">
                                                {{ p.cut_no }}-B#{{ p.bundle_no }}
                                            </p>
                                            <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;margin-left:0px;text-align:center;line-height:1">
                                                Line: {{ p.line_name == ''?'21':p.line_name }}
                                            </p>
                                            <img :src="p.url" rel="nofollow" alt="qr code" style="height: 60px;text-align:center;margin:0 auto; width: 60px;">
                                            <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-top:0;margin-left:0px;text-align:center;text-transform:uppercase;">
                                                {{ p.shrinkage }}-{{ p.shade }}
                                            </p>
                                        </div>
                                    </div>
                                </template>
                                
                                <template v-else>
                                    <!-- <template v-for="(p, pik) in po_info"> -->
                                        <div v-for="(p, k) in po_info" class="col-2 p-0 border-1" style="margin-top:2px; margin-left:0px; page-break-after: always; border-bottom: 1px dashed #000; width:70px;">
                                            <template v-if="p._cut_no != undefined">
                                                <div class="text-center" style="width:70px; text-align:center;">
                                                    <p style="font-size:11px; font-weight:bold;"><strong>{{ p._size }}</strong></p>
                                                    <p style="font-size:11px; font-weight:bold;"><strong>{{ p._shade }}</strong></p>
                                                    <p style="font-size:11px; font-weight:bold;"><strong>B#{{ p._bundle_no }} | {{ p._cut_no }}</strong></p>
                                                    <p style="font-size:11px; font-weight:bold;"><strong>END HERE</strong></p>
                                                </div>
                                            </template>
                                            <template v-else>
                                                <div class="text-center" style="width:70px; text-align:center;">
                                                    <p style="font-size:9px; padding-top:0; margin-bottom: 0; margin-top:0;text-align:center">{{ p.po_no }}</p>
                                                    <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;text-align:center">
                                                        {{ p.clr_name.length >= 11 ? p.clr_name.substring(0,11) + ".." : p.clr_name }}
                                                    </p>

                                                    <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;margin-left:0px;text-align:center;line-height:1">
                                                        {{ p.stl_no.length >= 9 ? p.stl_no.substring(0,9) + ".." : p.stl_no }}
                                                    </p>
                                                    <p style="font-size:10px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;text-align:center;line-height:1">{{ p.size }}({{ k+1 }})</p>
                                                    <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;margin-left:0px;text-align:center;text-transform:uppercase;line-height:1">
                                                        {{ p.cut_no }}-B#{{ p.bundle_no }}
                                                    </p>
                                                    <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;margin-left:0px;text-align:center;line-height:1">
                                                        Line: {{ p.line_name == ''?'21':p.line_name }}
                                                    </p>
                                                    <img :src="p.url" rel="nofollow" alt="qr code" style="height: 60px;text-align:center;margin:0 auto; width: 60px; display:block;">
                                                    <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-top:0;margin-left:0px;text-align:center;text-transform:uppercase;">
                                                        {{ p.shrinkage }}-{{ p.shade }}
                                                    </p>
                                                </div>
                                            </template>
                                        </div>
                                    <!-- </template> -->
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
            // console.log('oops');
            window.open(`${this.$parent.dataUrl}/${masterId}/records?action=print`, '_blank');
            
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
        async printAllPo(item) {
            this.isBlukPoProcess = true;
            this.isGrpPoProcess = true;
            this.po_info = [];
            let autoInc = 1;
            const records = Object.values(item.records);
            records.map(size => {
                let _size = Object.values(size);
                // console.log(_size);
                _size.map(row => {
                    let _r = Object.values(row);
                    _r.map(row => {
                        
                        if(row.bundle_category == 2){
                            let po_info = [];
                            let po_size = Object.values(row.po_info);
                            po_size.map(po => {
                                let noRange = _.range(parseInt(po.qty));
                                const today = new Date();
                                
                                // let timekey = today.getMonth()+1 + '' +today.getDate() + '' +today.getHours() + '' + today.getMinutes() + '' + today.getSeconds();
                                
                                let timekey = row.ssid + '' +today.getDate() + ''+ today.getHours()+'' + today.getMinutes() + '' + today.getSeconds();
                                
                                var data = '';
                                for (let i = 0; i < noRange.length; i++) {
                                    let d = [];
                                    d['master_id'] = row.id;
                                    d['ssid'] = row.ssid;
                                    d['po_no'] = po.po_no; //po.po_no;
                                    d['code'] = row.code;
                                    d['clr_name'] = row.po_remarks; //row.clr_name;
                                    d['stl_no'] = row.stl_no;
                                    d['cut_no'] = row.cut_no;
                                    d['bundle_no'] = row.bundle_no;
                                    d['line_name'] = row.line_name;
                                    d['size'] = row.size;
                                    d['shade'] = row.shade;
                                    d['shrinkage'] = row.shrinkage;
                                    let random = Math.floor(100 + Math.random() * 999);
                                    data = 'ID%3A'+po.po_id+'%0Asl%3A'+timekey+''+i+''+autoInc+''+random;
                                    autoInc++;
                                    // console.log(autoInc);
                                    // d['url'] = "https://chart.googleapis.com/chart?cht=qr&chl="+data+"&chs=70x70&choe=UTF-8&chld=L|2";
                                    d['url'] = "https://api.qrserver.com/v1/create-qr-code/?size=60x60&data="+data;
                                    this.po_info.push(d)
                                }
                            });
                            let d = [];
                            d['_bundle_no'] = row.bundle_no;
                            d['_shade'] = row.shade;
                            d['_size'] = row.size;
                            d['_cut_no'] = item.cut_no;
                            this.po_info.push(d)
                        }else{
                            let po_info = [];
                            let noRange = _.range(parseInt(row.qty));
                            const today = new Date();
                            let timekey = row.ssid + '' +today.getDate() + ''+ today.getHours()+'' + today.getMinutes() + '' + today.getSeconds();
                            var data = '';
                            for (let i = 0; i < noRange.length; i++) {
                                let d = [];
                                d['master_id'] = row.id;
                                d['ssid'] = row.ssid;
                                d['po_no'] = row.po_no; //po.po_no;
                                d['code'] = row.code;
                                d['clr_name'] = row.po_remarks; //row.clr_name;
                                d['stl_no'] = row.stl_no;
                                d['cut_no'] = row.cut_no;
                                d['bundle_no'] = row.bundle_no;
                                d['line_name'] = row.line_name;
                                d['size'] = row.size;
                                d['shade'] = row.shade;
                                d['shrinkage'] = row.shrinkage;
                                let random = Math.floor(100 + Math.random() * 999);
                                data = 'ID%3A'+row.po_id+'%0Asl%3A'+timekey+''+i+''+autoInc+''+random;
                                autoInc++;
                                // d['url'] = "https://chart.googleapis.com/chart?cht=qr&chl="+data+"&chs=70x70&choe=UTF-8&chld=L|2";
                                d['url'] = "https://api.qrserver.com/v1/create-qr-code/?size=60x60&data="+data;
                                this.po_info.push(d)
                                // console.log(d)
                            }
                            let d = [];
                            d['_bundle_no'] = row.bundle_no;
                            d['_shade'] = row.shade;
                            d['_size'] = row.size;
                            d['_cut_no'] = item.cut_no;
                            this.po_info.push(d)
                        }
                    });
                });
            });
            // console.log(this.po_info)
            if(this.po_info.length > 0){
                $("#poPrintModal").modal('show');
                /*setTimeout(() => {
                   $("#poPrintModal").modal('hide');
                   $("#printMe").click();
                }, 1500);*/
            }else{
                $.notify('No Record Found!', 'error');
            }
        },
        async printGrpPo (item, _row) {
            // it's off
            // this.isBlukPoProcess = false;
            this.isGrpPoProcess = true;
            let _r = Object.values(_row);
            // console.log(_r);
            _r.map(row => {
                let po_info = [];
                let noRange = _.range(parseInt(row.qty));
                let today = new Date();
                let timekey = today.getMonth()+1 + '' +today.getDate() + '' +today.getHours() + '' + today.getMinutes() + '' + today.getSeconds();
                let data = '';

                // console.log(noRange)
                noRange.forEach(i => {
                    let d = [];
                    d['master_id'] = item.id;
                    d['ssid'] = item.ssid;
                    d['po_no'] = row.po_no; //po.po_no;
                    d['code'] = item.code;
                    d['clr_name'] = row.po_remarks; //item.clr_name;
                    d['stl_no'] = row.stl_no;
                    d['cut_no'] = item.cut_no;
                    d['bundle_no'] = row.bundle_no;
                    d['line_name'] = row.line_name;
                    d['size'] = row.size;
                    d['shade'] = row.shade;
                    d['shrinkage'] = row.shrinkage;
                    data = 'ID%3A'+item.po_id+'%0Asl%3A'+timekey+''+i+'%0Ass%3A'+item.ssid;
                    // d['url'] = "https://chart.googleapis.com/chart?cht=qr&chl="+data+"&chs=70x70&choe=UTF-8&chld=L|2";
                    d['url'] = "https://api.qrserver.com/v1/create-qr-code/?size=60x60&data="+data;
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
            // console.log(item, row)
            // console.log(key, item);
            this.print_po = {};
            // this.shade_info = [];
            this.panelFlag = 1;
            // if(parseInt(po.in_qty) == 0){
            //     $.notify('In Quantity less than 1!', 'error');
            //     return ;
            // }
            let autoInc = 1;
            this.print_po = item;

            this.po_info = [];
            if(row.bundle_category == 2){
                let po_size = Object.values(row.po_info);
                po_size.map(po => {
                    let noRange = _.range(parseInt(po.qty));
                    // console.log(noRange);
                    const today = new Date();
                    // let timekey = today.getHours()+''+today.getMinutes()+''+today.getSeconds();
                    let timekey = row.ssid + '' +today.getDate() + '' + today.getHours()+''+today.getMinutes() + '' + today.getSeconds();
                    var data = '';
                    for (let i = 0; i < noRange.length; i++) {
                        let d = [];
                        d['master_id'] = row.id;
                        d['ssid'] = row.ssid;
                        d['po_no'] = po.po_no; //po.po_no;
                        d['code'] = row.code;
                        d['clr_name'] = row.po_remarks; //row.clr_name;
                        d['stl_no'] = row.stl_no;
                        d['cut_no'] = row.cut_no;
                        d['bundle_no'] = row.bundle_no;
                        d['line_name'] = row.line_name;
                        d['size'] = row.size;
                        d['shade'] = row.shade;
                        d['shrinkage'] = row.shrinkage;
                        // data = 'ID%3A'+po.po_id+'%0Asl%3A'+timekey+''+i+'%0Ass%3A'+row.ssid;
                        let random = Math.floor(100 + Math.random() * 999);
                        data = 'ID%3A'+po.po_id+'%0Asl%3A'+timekey+''+i+''+autoInc+''+random;
                        autoInc++;
                        // d['url'] = "https://chart.googleapis.com/chart?cht=qr&chl="+data+"&chs=70x70&choe=UTF-8&chld=L|2";
                        d['url'] = "https://api.qrserver.com/v1/create-qr-code/?size=60x60&data="+data;
                        this.po_info.push(d)
                    }
                });
            }else{
                let noRange = _.range(parseInt(row.qty));
                // console.log(noRange);
                const today = new Date();
                // let timekey = today.getHours()+''+today.getMinutes()+''+today.getSeconds();
                let timekey = row.ssid + '' +today.getDate() + '' + today.getHours()+''+ today.getMinutes() + '' + today.getSeconds();
                var data = '';
                for (let i = 0; i < noRange.length; i++) {
                    let d = [];
                    d['master_id'] = row.id;
                    d['ssid'] = row.ssid;
                    d['po_no'] = row.po_no; //po.po_no;
                    d['code'] = row.code;
                    d['clr_name'] = row.po_remarks; //row.clr_name;
                    d['stl_no'] = row.stl_no;
                    d['cut_no'] = row.cut_no;
                    d['bundle_no'] = row.bundle_no;
                    d['line_name'] = row.line_name;
                    d['size'] = row.size;
                    d['shade'] = row.shade;
                    d['shrinkage'] = row.shrinkage;
                    // data = 'ID%3A'+row.po_id+'%0Asl%3A'+timekey+''+i+'%0Ass%3A'+row.ssid;
                    let random = Math.floor(100 + Math.random() * 999);
                    data = 'ID%3A'+row.po_id+'%0Asl%3A'+timekey+''+i+''+autoInc+''+random;
                    autoInc++;
                    // d['url'] = "https://chart.googleapis.com/chart?cht=qr&chl="+data+"&chs=70x70&choe=UTF-8&chld=L|2";
                    d['url'] = "https://api.qrserver.com/v1/create-qr-code/?size=60x60&data="+data;
                    this.po_info.push(d)
                }
            }
            
            row.printed = 'bg-printed';
            // console.log(this.po_info)
            if(this.po_info.length > 0){
               $("#poPrintModal").modal('show');
               setTimeout(() => {
                   $("#poPrintModal").modal('hide');
                   $("#printMe").click();
                }, 1500);
            }else{
                $.notify('No Record Found!', 'error');
            }
        },
        printReportGd(){
           var base_url = window.location.origin;
            var print = new SimplePrint({
              styles: [
                  base_url + "/assets/css/print/production/bundle_slip.css",
              ],
            });
            print.render(document.getElementById("print-po-scan"));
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
.bg-printed{
    background: #dbfe9e;
}
</style>
