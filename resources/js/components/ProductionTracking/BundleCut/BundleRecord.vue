<template>
    <div>
        <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
            aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div v-if="pageloader" class="panel modal-content">
                    <div class="panel-body">
                        <div class="pageload report-section-fixed">
                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                        </div>
                    </div>
                </div>
                <div v-else class="modal-content">
                    <div class="modal-header">
                        <div class="row">
                            <div class="col-md-8 text-left d-flex">
                                <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip"
                                    data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> Bundle
                                    Record - {{ item.stl_remark }} | {{ item.po_remarks }}</h5>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> Cut No. {{ item.cut_no }} / CL#{{ bundle_recode.st_ls }}, &nbsp; &nbsp;{{ item.sg }}</h5>
                                <button v-if="item.laysheet_status == 2" class="btn btn-sm btn-info ml-3" @click="isEdit = true;"><i class="las la-save"></i> Edit</button>
                                <span class="ml-2 text-red" v-else>Laysheet Pending</span>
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
                    <div class="modal-body">
                        <div class="statement_list mb-2" v-if="statement_list.length > 0">
                            <span class="" v-for="(statement, i) in statement_list" :key="i">
                                <a @click="st_view(statement)" class="nav-year nav-year-active nowrap" data-toggle="tooltip" data-placement="top" :title="'ST - '+statement.code" :data-original-title="'ST - '+statement.code">
                                   Statement - {{ ++i }}
                                </a>
                            </span>
                        </div>
                        <div v-if="typeof attributes.unitList !== 'undefined' && fields.bundle_ids.length > 0">
                            <div class="row">
                                <div class="col-2 p-1 pl-3">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="fields.unit_id" :options="attributes.unitList" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="unit"></v-select>
                                        <label for="unit">Unit</label>
                                    </div>
                                </div>
                                <div class="col-10 p-1">
                                    <span class="" v-for="(floor, i) in attributes.floorList[fields.unit_id]" :key="i">
                                        <a @click="selectAtt(floor.hr_floor_id, 'floor_id')" class="nav-year nowrap" :class="fields.floor_id == floor.hr_floor_id?'nav-year-active':'nav-year'" data-toggle="tooltip" data-placement="top" title="" :data-original-title="'Floor - '+floor.hr_floor_name">
                                           {{ floor.hr_floor_name }}
                                        </a>
                                    </span>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-8 p-1">
                                    <div class="p-1" v-if="fields.unit_id != null && fields.floor_id != null && attributes.lineList[fields.floor_id] != undefined">
                                        <span class="" v-for="(line, i) in attributes.lineList[fields.floor_id]" :key="i">
                                            <a @click="selectAtt(line.hr_line_id, 'line_id')" class="nav-year nowrap" :class="fields.line_id == line.hr_line_id?'nav-year-active':'nav-year'" data-toggle="tooltip" data-placement="top" title="" :data-original-title="'Line - '+line.hr_line_name">
                                                Line - {{ line.hr_line_name }}
                                            </a>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-1 pl-0">
                                    <h4>Total Qty: {{ fields.total_qty }} ({{ fields.bundle_ids.length }})</h4>
                                    <!-- <input type="date" v-model="fields.prod_date"> -->
                                </div>
                                <div class="col-1 pl-0">
                                    <div class="form-group has-float-label has-required mb-0" v-if="fields.line_id != null">
                                        <v-select 
                                            v-model="fields.production_type" 
                                            :options="[
                                                {'value': 1, 'label': 'Initial'}, 
                                                {'value': 2, 'label': 'Bulk'},
                                                {'value': 3, 'label': 'Size Set'},
                                                {'value': 4, 'label': 'FTL/Shade Sample'}, 
                                                {'value': 5, 'label': 'Pilot Run'}
                                            ]" 
                                            label="label" 
                                            :reduce="(item) => item.value" id="production_type"> </v-select>
                                        <label for="production_type">Production Type</label>
                                    </div>
                                </div>
                                <div class="col-2 mt-2 p-1">
                                    <button v-if="fields.line_id != null" class="btn btn-sm btn-outline-success" @click="dialogConfirm = true"><i class="las la-save"></i> Approve</button>
                                </div>
                            </div>
                        </div>
                        <div class="mt-2" id="printArea">
                            <div class="fixed_making">
                                <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList">
                                    <!-- <tr>
                                        <th colspan="9" class="p-0">
                                            <div style="display: inline-flex; padding:5px;">
                                                <span>Cut No. {{ item.cut_no }} &nbsp; &nbsp;</span>
                                                <template v-if="!isEdit">
                                                    <span style="border: 1px solid #cccccc; width: 100px; border-radius: 4px; text-align: center; padding: 0.200rem 0.75rem;">{{ numberOfItem }}</span>
                                                </template>
                                                <template v-else>
                                                    <span><input type="text" style="width: 100px;" v-model="numberOfItem" class="form-control"/></span>
                                                    <button class="btn btn-sm btn-success" @click="saveNumOfItem(item.id)"><i class="las la-save"></i> Save</button>
                                                </template>

                                            </div>
                                        </th>
                                        <th class="p-0">
                                            <div style="padding:5px;">
                                                
                                            </div>
                                        </th>
                                        <th>
                                            
                                        </th>
                                    </tr> -->
                                    <thead class="top_fixed_area">
                                        <tr>
                                            <th class="vertical-align text-center">
                                                <input v-if="isEdit" type="checkbox" id="check_all" v-model="isCheckAll" style="width:20px; height: 20px;" @click="checkAll($event)">
                                            </th>
                                            <th class="vertical-align">Bundle No</th>
                                            <th class="vertical-align">Size</th>
                                            <th class="vertical-align">Start Ply</th>
                                            <th class="vertical-align">End Ply</th>
                                            <th class="vertical-align">No of PCS</th>
                                            <th class="vertical-align">Shade</th>
                                            <th class="vertical-align" nowrap>Prod Line</th>
                                            <th class="vertical-align" nowrap>Input Date</th>
                                            <th class="vertical-align" nowrap>Input By</th>
                                            <th class="vertical-align"><button class="btn btn-sm btn-primary" @click="printAllPo(item)">All <i class="fa fa-qrcode"></i></button></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-for="(size,sk) in Object.values(item.records)">
                                            <template v-for="row in size">
                                                <template v-for="(_row, _r) in row">
                                                    <tr :class="_row.printed">
                                                        <td class="text-center">
                                                            <input v-if="isEdit && _row.prod_info == null" type="checkbox" v-model="_row.checked" :id="'checkbox_'+_row.bundle_no" @change="onChangeBundle($event, _row)" style="width:20px; height: 20px;">    
                                                        </td>
                                                        <td>{{ _row.bundle_no }}</td>
                                                        <td>
                                                            {{ _row.size }} ({{ _row.size_group }}) 
                                                            <span v-if="_row.bundle_category == 1">
                                                                ({{ _row.ref_po_no != null?_row.ref_po_no:_row.po_no }}) - {{ _row.country_name }}
                                                            </span>
                                                            - Group: {{ item.group_list && item.group_list[sk] ? item.group_list[sk] : '' }}
                                                            
                                                        </td>
                                                        <td>{{ _row.start_ply }}</td>
                                                        <td>{{ _row.end_ply }}</td>
                                                        <td>{{ _row.qty }}</td>
                                                        <td>{{ _row.shade }} {{ _row.shade_remarks }}</td>
                                                        <td>
                                                            <!-- <input type="text" class="form-control" style="width: 100px;" v-model="_row.line_name"> -->
                                                            {{ _row.line_name }}
                                                        </td>
                                                        <td>{{ _row.created_at }}</td>
                                                        <td>{{ _row.created_by }}</td>
                                                        <td><button class="btn btn-sm btn-primary" @click="printPo(item, _row)"><i class="fa fa-qrcode"></i></button></td>
                                                    </tr>
                                                </template>

                                                <tr>
                                                    <td></td>
                                                    <td colspan="4"></td>
                                                    <td><strong>{{ row.reduce((a, b) =>  parseInt(a) + parseInt(b.qty), 0) }}</strong></td>
                                                    <td ></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>
                                                        <!-- <button class="btn btn-sm btn-success pull-right" @click="printGrpPo(item, row)">QR Generate Group Wise</button> -->
                                                    </td>
                                                </tr>
                                            </template>
                                        </template>
                                        
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="5"></td>
                                            <td style="font-weight: 700; font-size: 20px;">{{ item.total_qty }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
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
        <div id="splTrack-modal" v-if="dialogConfirm" tabindex="-1" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-md ">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="container text-center">

                            <div class="col-md-12">
                                <h5 v-if="fields.line_id" class="delete_title font-weight-bold text-primary">
                                    Are you sure to Sewing Input {{ fields.total_qty }} quantity in Line - {{ lineName }}?
                                </h5>
                            </div>
                            <div class="col-md-12 pt-3">
                                <button text @click="dialogConfirm = false" class="btn btn-danger btn-sm text-white mr-5"><i class="fa fa-times-circle"></i> Cancel</button>
                                <button text @click="sewingInput()" class="btn btn-primary btn-sm text-white"><i class="fa fa-check-circle"></i>Yes</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <StatementView v-if="statementModal" :statement="single_statement" @hideModal="statementModal = false" />
    </div>
</template>

<script>
import moment from 'moment';
import StatementView from './StView.vue';
export default {
    name: "BundleRecord",
    components: {
        StatementView
    },
    props: ['bundle_recode'],
    data() {
        return {
            url: window.location.origin,
            pageloader: false,
            statementModal: false,
            single_statement: {},
            attributes: {},
            dialogConfirm: false,
            fields: {
                unit_id: '',
                floor_id: null,
                line_id: null,
                bundle_ids: [],
                total_qty: 0,
                opr_id: 2,
                status: 'In',
                prod_date: '',
                production_type: 2,
            },
            isEdit: false,
            numberOfItem: '--',
            print_po: {},
            panelFlag: 1,
            po_info: [],
            // isBlukPoProcess: false,
            isGrpPoProcess: false,
            isCheckAll: false,
            bundle_data: [],
            item: {},
            statement_list: []
        }
    },
    created() {
        this.bundle_info();
        this.loadAttributes();
        var now = moment(new Date());
        this.fields.prod_date = moment(now).format('YYYY-MM-DD');
        this.numberOfItem = this.item.num_of_item ?? '--';
    },
    computed: {
        lineName() {
            /*const floorLines = this.attributes.lineList?.[this.fields.floor_id];
            if (!floorLines) return 'N/A';
            const line = floorLines.find(l => l.hr_line_id === this.fields.line_id);
            return line?.hr_line_name || 'N/A';*/
            const floor = this.attributes.lineList?.[this.fields.floor_id];
            const line = floor?.[this.fields.line_id];
            return line?.hr_line_name || 'N/A';
        }
    },
    methods: {
        bundle_info() {
            this.pageloader = true;
            this.loadStatementList();
            axios.get(this.url+'/production/bundle-cut-data-list/'+this.bundle_recode.id+'/records')
                .then(res => {
                    this.item = res.data;
                    this.reset_prod();
                    this.pageloader = false;
                })
                .catch(err => console.log(err));
        },
        loadAttributes() {
            axios.get(this.url+'/production/bundle-cut-production-attributes')
            .then((response) => {
                this.attributes = response.data;
                this.fields.unit_id = this.attributes.unit_id || 1;
            })
            .catch((error) => {
                console.log(error);
            })
        },
        loadStatementList() {
            axios.get(this.url+'/production/bundle-wise-statement-list/'+this.bundle_recode.id)
                .then(res => {
                    if(res.data.type == 'success') {
                        this.statement_list = res.data.data;
                    }
                })
                .catch(err => console.log(err));    
        },
        reset_prod() {
            this.fields.line_id = null;
            this.fields.bundle_ids = [];
            this.fields.total_qty = 0;
        },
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
        onChangeBundle(event, bundle){
            if (event.target.checked) {
                this.fields.bundle_ids.push(bundle.ssid);
                this.fields.total_qty += parseInt(bundle.qty)
            }else{
                const index = this.fields.bundle_ids.indexOf(bundle.ssid);
                if (index !== -1) {
                    this.fields.bundle_ids.splice(index, 1); // Remove unchecked item from this.bundles
                    this.fields.total_qty -= parseInt(bundle.qty)
                }
            }
            this.checkStatus()
        },
        checkAll(event) {
            const isChecked = event.target.checked;
            this.isCheckAll = isChecked;
            this.fields.bundle_ids = [];

            const recordSizes = this.item.records;
            let total = 0;
            Object.values(recordSizes).forEach(size => {
                // size might be an object of rows
                Object.values(size).forEach(row => {
                    // row should be an array of items
                    row.forEach(item => {
                        if (item.prod_info === null) {
                            item.checked = isChecked;
                            if (isChecked) {
                                total += parseInt(item.qty)
                                this.fields.bundle_ids.push(item.ssid);
                            }
                        }
                    });
                });
            });
            this.fields.total_qty = total;
        },
        checkStatus() {
            // Flatten all nested items into a single array
            const allItems = [];

            Object.values(this.item.records).forEach(size => {
                Object.values(size).forEach(row => {
                  row.forEach(item => {
                    allItems.push(item);
                  });
                });
            });

            // Check if every item.checked is true
            this.isCheckAll = allItems.every(item => item.checked === true);
        },
        selectAtt(fieldId, field) {
            if(field == 'floor_id') {
                this.fields.line_id = null;
            }
            this.fields[field] = fieldId;
        },
        sewingInput() {
            this.dialogConfirm = false;
            $('.app-loader').show();
            axios.post(this.url+'/production/bundle-wise-production', this.fields)
            .then((response) => {
                $.notify(response.data.message, response.data.type);
                $('.app-loader').hide();
                if(response.data.type == 'success') {
                    this.bundle_info();
                }
            })
            .catch((error) => {
                console.log(error);
            })
        },
        st_view(row) {
            this.single_statement = row;
            this.statementModal = true;   
        }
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
    .right-modal-width {
        width: 95% !important;
    }
    .fixed_making{
        height: calc(70vh);
        overflow: auto;
    }
    .top_fixed_area td{
        background: #e5e5e5;
        position: sticky;
        top: 28px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 1;
    }
    .table-fiexed-section thead tr th{
        background: #ceebee;
        position: -webkit-sticky;
        position: sticky;
        top: -2px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 5;
    }
    .table-fiexed-section.table th {
        padding: 7px 5px;
        padding-bottom: 2px;
    }
    .modal.left .modal-body, .modal.right .modal-body {
        padding: 15px;
    }
    .nav-year{
        width: 105px;
        text-align: center;
        margin: 7px;
        padding: 5px;
        margin-top: 1px;
    }
    .nav-year-active {
        background: #0db5c8;
        background: -moz-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: -webkit-gradient(left top,right top,color-stop(0,#0db5c8),color-stop(100%,#089bab));
        background: -webkit-linear-gradient(left, #0db5c8 0, #089bab 100%);
        background: -o-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: -ms-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: linear-gradient(to right, #0db5c8 0, #089bab 100%) !important;
        color: #fff !important;
    }
</style>
