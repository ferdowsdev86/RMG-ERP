<template>
    <div>
        <div class="panel m-0 border-bottom">
            <div class="row px-3 pb-4" style="display: grid; grid-template-columns: repeat(6, 1fr);">

                <div class="col pb-0">
                    <div class="form-group mb-0 has-float-label has-required">
                        <input type="date" v-model="fields.production_date" class="form-control" id="incentive-date" required />
                        <label for="incentive-date">Date</label>
                    </div>
                </div>

                <div class="col pb-0">
                    <div class="form-group mb-0 has-float-label has-required select-search-group">
                        <v-select v-model="fields.unit_id" label="hr_unit_short_name" :options="Object.values(attributes.units)" :reduce="u=>u.hr_unit_id" id="from_unit"
                            placeholder="Type to search unit ...">
                        </v-select>
                        <label for="from_unit">Unit</label>
                    </div>
                </div>
                <div class="col pb-0">
                    <div class="form-group mb-0 m-0 has-float-label select-search-group">
                        <v-select  v-model="fields.buyer_id" :options="attributes.buyers" label="b_name" :reduce="b=>b.b_id" id="b_id" placeholder="Type to search buyer ...">
                        </v-select>
                        <label for="b_id">Buyer</label>
                    </div>
                </div>

                <div class="col pb-0">
                    <div class="form-group mb-0 has-float-label select-search-group">
                        <v-select v-model="style_items" multiple :options="Object.values(style_list)"
                            label="stl_no" @search="onStyleSearch" :filterable="true" @close="style_list = style_items"
                            placeholder="Choose Style..." :close-on-select="true" clear-search-on-select></v-select>
                        <label for="style">Style</label>
                    </div>
                </div>
                <div class="col pb-0">
                    <div class="form-group mb-0 has-float-label select-search-group">
                        <v-select v-model="order_items" multiple :options="Object.values(order_list)" :filterable="true"
                            label="order_code" @search="onOrderSearch"  @close="order_list = order_items"
                            placeholder="Choose Order..." :close-on-select="true" clear-search-on-select></v-select>
                        <label for="order">Order</label>
                    </div>
                </div>
                <div class="col pb-0">
                    <div class="form-group mb-0 has-float-label select-search-group">
                        <v-select v-model="po_items" multiple :options="Object.values(po_list)" :filterable="true"
                            label="po_text"  @search="onPOSearch" @close="po_list = po_items"
                            placeholder="Choose PO..." :close-on-select="true" clear-search-on-select></v-select>
                        <label for="po_id">PO No.</label>
                    </div>
                </div>
                <div class="col pb-0">
                    <div class="form-group mb-0 has-float-label select-search-group">
                        <input type="checkbox" v-model="fields.with_wip_zero" /> With WIP Zero
                    </div>
                </div>

                <div class="col pb-0" style="grid-column: 6/6;">
                    <div class="form-group mb-0 pull-right">
                        <button type="button" class="btn btn-primary" @click="filter()">
                            <i class="fa fa-search"></i> Generate
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="report-section bg-white">
            <div class="section border-top mt-1 pt-3">
                <div v-if="loading" class="animationLoading w-100" id="report">
                    <div id="container-loader">
                        <div id="one"></div>
                        <div id="two"></div>
                        <div id="three"></div>
                    </div>
                    <div id="four"></div>
                    <div id="five"></div>
                    <div id="six"></div>
                    <div id="seven"></div>
                </div>
                <div v-else >
                    <div class="report-section" id="report-section-container">
                        <div class="row">
                            <div class="col-sm-12 pt-0" id="printarea">
                                <div class="panel">
                                    <div class="panel-body" id="report-section" v-if="Object.keys(report_data).length > 0">
                                        <div class="col-md-12 py-0" >
                                            <table class="table table-sm table-borderless" style="width:100%;">
                                                <tbody>
                                                    <tr>
                                                        <td style="width:25%;text-align: left;;">
                                                            <!-- <button type="button" class="btn btn-sm btn-primary hidden-print mr-2" @click="editReport = !editReport"><i class="fa" :class="!editReport ? 'fa-edit' : 'fa-times'" aria-hidden="true"></i></button> -->
                                                            <button type="button" class="btn btn-sm btn-warning hidden-print mr-2" @click="printReport()"><i class="fa fa-print"></i></button>
                                                            <button type="button" class="btn btn-sm btn-success hidden-print mr-2" @click="downloadExcel()"><i class="fa fa-file-excel-o"></i></button>
                                                        </td>
                                                        <td style="width:50%;text-align: center;">
                                                            <b>{{ attributes.units[report_data.unit_id]?.hr_unit_name }}</b><br>
                                                            <b>Daily Wash Send & Receive Report</b><br>
                                                            <b>Date: {{report_data.report_date}}</b>
                                                        </td>
                                                        <td style="width:25%;text-align: right;"></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-md-12 pt-0 table-responsive report-section-fixed"  v-if="Object.values(report_data.po_list).length > 0">
                                            <table class="table table-bordered table-sm w-100 datatable custom-table" >
                                                <thead>
                                                    <tr class="text-center sticky-head1">
                                                        <th class="bg-primary text-white" rowspan="2">Sl</th>
                                                        <th class="bg-primary text-white" rowspan="2">Unit</th>
                                                        <th class="bg-primary text-white" rowspan="2">Buyer Name</th>
                                                        <th class="bg-primary text-white" rowspan="2">Style</th>
                                                        <th class="bg-primary text-white" rowspan="2">Order No</th>
                                                        <th class="bg-primary text-white" rowspan="2">Color</th>
                                                        <th class="bg-primary text-white" rowspan="2">PO No</th>
                                                        <th class="bg-primary text-white" rowspan="2">Country</th>
                                                        <th class="bg-primary text-white" rowspan="2">Delivery Date</th>
                                                        <th class="bg-primary text-white" rowspan="2">PO Qty</th>
                                                        <th class="bg-primary text-white" rowspan="2">Cutting Qty</th>
                                                        <th class="bg-primary text-white" rowspan="2">Sewing Qty</th>
                                                        <th class="bg-primary text-white" colspan="7">Wash</th>
                                                        <th class="bg-primary text-white" colspan="7" v-if="report_data.reinstone_exist">Rhinestone</th>
                                                    </tr>
                                                    <tr class="text-center sticky-head2">
                                                        <th class="bg-primary text-white">Prev. Send</th>
                                                        <th class="bg-primary text-white">{{ report_data.report_date }} Send</th>
                                                        <th class="bg-primary text-white">Total Send</th>
                                                        <th class="bg-primary text-white">Prev. Receive</th>
                                                        <th class="bg-primary text-white">{{ report_data.report_date }} Receive</th>
                                                        <th class="bg-primary text-white">Total Receive</th>
                                                        <th class="bg-primary text-white">Balance</th>

                                                        <th class="bg-primary text-white"  v-if="report_data.reinstone_exist">Prev. Send</th>
                                                        <th class="bg-primary text-white"  v-if="report_data.reinstone_exist">{{ report_data.report_date }} Send</th>
                                                        <th class="bg-primary text-white"  v-if="report_data.reinstone_exist">Total Send</th>
                                                        <th class="bg-primary text-white"  v-if="report_data.reinstone_exist">Prev. Receive</th>
                                                        <th class="bg-primary text-white"  v-if="report_data.reinstone_exist">{{ report_data.report_date }} Receive</th>
                                                        <th class="bg-primary text-white"  v-if="report_data.reinstone_exist">Total Receive</th>
                                                        <th class="bg-primary text-white"  v-if="report_data.reinstone_exist">Balance</th>
                                                    </tr>
                                                    <tr style="text-align: center;" class="sticky-head3 table-success">
                                                        <td colspan="9"  style="text-align: left;"><b>Grand Total</b></td>
                                                        <td><b>{{ Object.values(report_data.po_list).reduce((total,{po_qty}) => Number(total) + Number(po_qty||0),0)  }}</b></td>
                                                        <td><b>{{ Object.values(report_data.po_list).reduce((total,{cutting_qty}) => Number(total) + Number(cutting_qty||0),0)  }}</b></td>
                                                        <td><b>{{ Object.values(report_data.po_list).reduce((total,{sewing_qty}) => Number(total) + Number(sewing_qty||0),0)  }}</b></td>
                                                        
                                                        <td><b>{{ Object.values(report_data.po_list).reduce((total,{prev_send}) => Number(total) + Number(prev_send||0),0)  }}</b></td>
                                                        <td><b>{{ Object.values(report_data.po_list).reduce((total,{today_send}) => Number(total) + Number(today_send||0),0)  }}</b></td>
                                                        <td><b>{{ Object.values(report_data.po_list).reduce((total,{wash_send_qty}) => Number(total) + Number(wash_send_qty||0),0)  }}</b></td>
                                                        <td><b>{{ Object.values(report_data.po_list).reduce((total,{prev_rcv}) => Number(total) + Number(prev_rcv||0),0)  }}</b></td>
                                                        <td><b>{{ Object.values(report_data.po_list).reduce((total,{today_rcv}) => Number(total) + Number(today_rcv||0),0)  }}</b></td>
                                                        <td><b>{{ Object.values(report_data.po_list).reduce((total,{wash_receive_qty}) => Number(total) + Number(wash_receive_qty||0),0)  }}</b></td>
                                                        <td><b>{{ Object.values(report_data.po_list).reduce((total,{wash_wip}) => Number(total) + Number(wash_wip||0),0)  }}</b></td>
                                                        
                                                        <td v-if="report_data.reinstone_exist"><b>{{ Object.values(report_data.po_list).reduce((total,{prev_stone_send}) => Number(total) + Number(prev_stone_send||0),0)  }}</b></td>
                                                        <td v-if="report_data.reinstone_exist"><b>{{ Object.values(report_data.po_list).reduce((total,{today_stone_send}) => Number(total) + Number(today_stone_send||0),0)  }}</b></td>
                                                        <td v-if="report_data.reinstone_exist"><b>{{ Object.values(report_data.po_list).reduce((total,{reinstone_send_qty}) => Number(total) + Number(reinstone_send_qty||0),0)  }}</b></td>
                                                        <td v-if="report_data.reinstone_exist"><b>{{ Object.values(report_data.po_list).reduce((total,{prev_stone_rcv}) => Number(total) + Number(prev_stone_rcv||0),0)  }}</b></td>
                                                        <td v-if="report_data.reinstone_exist"><b>{{ Object.values(report_data.po_list).reduce((total,{today_stone_rcv}) => Number(total) + Number(today_stone_rcv||0),0)  }}</b></td>
                                                        <td v-if="report_data.reinstone_exist"><b>{{ Object.values(report_data.po_list).reduce((total,{reinstone_receive_qty}) => Number(total) + Number(reinstone_receive_qty||0),0)  }}</b></td>
                                                        <td v-if="report_data.reinstone_exist"><b>{{ Object.values(report_data.po_list).reduce((total,{stone_wip}) => Number(total) + Number(stone_wip||0),0)  }}</b></td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(po,m) in report_data.po_list" :key="`${m}`" class="text-center">
                                                        <td>{{ m+1  }}</td>
                                                        <td>{{ attributes.units[report_data.unit_id]?.hr_unit_short_name  }}</td>
                                                        <td>{{ po.buyer  }}</td>
                                                        <td>{{ po.stl_no  }}</td>
                                                        <td>{{ po.order_code  }}</td>
                                                        <td>{{ po.clr_name  }}</td>

                                                        <td>{{ po.po_no  }}</td>
                                                        <td>{{ po.cnt_name  }}</td>
                                                        <td>{{ po.po_ex_fty  }}</td>
                                                        <td>{{ po.po_qty  }}</td>
                                                        <td>{{ po.cutting_qty  }}</td>
                                                        <td>{{ po.sewing_qty  }}</td>
                                                        
                                                        <td>{{ po.prev_send  }}</td>
                                                        <td>{{ po.today_send  }}</td>
                                                        <td>{{ po.wash_send_qty  }}</td>
                                                        <td>{{ po.prev_rcv  }}</td>
                                                        <td>{{ po.today_rcv  }}</td>
                                                        <td>{{ po.wash_receive_qty  }}</td>
                                                        <td>{{ po.wash_wip  }}</td>

                                                        <td v-if="report_data.reinstone_exist">{{ po.prev_stone_send  }}</td>
                                                        <td v-if="report_data.reinstone_exist">{{ po.today_stone_send  }}</td>
                                                        <td v-if="report_data.reinstone_exist">{{ po.reinstone_send_qty  }}</td>
                                                        <td v-if="report_data.reinstone_exist">{{ po.prev_stone_rcv  }}</td>
                                                        <td v-if="report_data.reinstone_exist">{{ po.today_stone_rcv  }}</td>
                                                        <td v-if="report_data.reinstone_exist">{{ po.reinstone_receive_qty  }}</td>
                                                        <td v-if="report_data.reinstone_exist">{{ po.stone_wip  }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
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
import * as XLSX from "xlsx-js-style";
export default {
    name: "DailyWashSendReceiveReport",
    data() {
        return {
            base_url: window.location.origin,
            errors: [],
            reportShow: true,
            loading:false,
            searchSection:true,
            editReport:false,
            btnLoader:false,
            btnCheckLoader:false,
            report_data:{},
            closed_po:[],
            fields: {
                unit_id: null,
                production_date: null,
                with_wip_zero:false,
                stl_ids:[],
                order_ids:[],
                buyer_ids:[],
                po_ids:[]
            },
            style_items:[],
            order_items:[],
            po_items:[],
            delayTimeout:null,
            style_list:[],
            order_list:[],
            po_list: [],
        };
    },
    props: ["attributes"],
    computed: {


    },
    created() {
        this.fields.production_date = this.attributes.current_date;
    },
    methods: {
      

        async filter() {
            if(this.btnLoader) return;
            if(!this.fields.unit_id)
            {
                $.notify('Please select from unit','error');
            }

            if(!this.fields.production_date)
            {
                flag = true;
                $.notify('Please select date','error');
            }
            
            this.loading            = true;
            const url               = "/production-tracking/daily-wash-send-receive-report-data";
            this.report_data        = {};
            this.closed_po          = [];
            this.editReport         = false;
            this.btnCheckLoader     = false;
            this.checkALl           = false;
            this.fields.stl_ids     = this.style_items.length ? Object.values(this.style_items).map(st => st.stl_id) : [];
            this.fields.order_ids   = this.order_items.length ? Object.values(this.order_items).map(ord => ord.order_id) : [];
            this.fields.po_ids      = this.po_items.length ? Object.values(this.po_items).map(po => po.po_id) : [];
            await axios.get(url, {params:this.fields})
                .then((response) => {
                    this.loading=false;
                    this.report_data = response.data;
                }).catch((error) => {
                    console.log(error);
                    this.loading = false;
                    this.errors = true;
                });
        },


        onStyleSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.styleList = [];
                    axios.get(`/production/ind-style-list?search_text=${search}`)
                        .then((response) => {
                            this.styleList = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },

        onOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.order_list = [];
                    axios.get(`/production/buyer-order-list?search_text=${search}&b_id=`)
                        .then((response) => {
                            this.order_list = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },

         onPOSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    axios.get(`/production/newchallan/buyer-po-list?po_no=${search}&b_id=`)
                        .then((response) => {

                            const selected = Array.isArray(this.po_items)
                                ? this.po_items
                                : [];

                            const results = Array.isArray(response.data)
                                ? response.data
                                : Object.values(response.data);

                            const map = new Map();

                            selected.forEach(item => map.set(item.po_id, item));
                            results.forEach(item => map.set(item.po_id, item));

                            this.po_list = Array.from(map.values());
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },

        downloadExcel(){

            const wb = XLSX.utils.book_new();
            const wsData = [];
            const merges = [];

            const rows = Object.values(this.report_data.po_list);

            const sum = (field)=>rows.reduce((t,r)=>t+Number(r[field]||0),0);

            /* HEADER ROW 1 */
            const hasStone = this.report_data.reinstone_exist === true;
            wsData.push([
                "Sl","Unit","Buyer Name","Style","Order No","Color","PO No","Country",
                "Delivery Date","PO Qty","Cutting Qty","Sewing Qty",
                "Wash","","","","","","",
                 ...(hasStone ? ["Rhinestone","","","","","",""] : [])
            ]);

            merges.push(
                {s:{r:0,c:0},e:{r:1,c:0}},
                {s:{r:0,c:1},e:{r:1,c:1}},
                {s:{r:0,c:2},e:{r:1,c:2}},
                {s:{r:0,c:3},e:{r:1,c:3}},
                {s:{r:0,c:4},e:{r:1,c:4}},
                {s:{r:0,c:5},e:{r:1,c:5}},
                {s:{r:0,c:6},e:{r:1,c:6}},
                {s:{r:0,c:7},e:{r:1,c:7}},
                {s:{r:0,c:8},e:{r:1,c:8}},
                {s:{r:0,c:9},e:{r:1,c:9}},
                {s:{r:0,c:10},e:{r:1,c:10}},
                {s:{r:0,c:11},e:{r:1,c:11}},
                {s:{r:0,c:12},e:{r:0,c:18}}
            );

            if(hasStone){
                merges.push({s:{r:0,c:19},e:{r:0,c:25}});
            }

            /* HEADER ROW 2 */

            wsData.push([
                "","","","","","","","","","","","",
                "Prev Send","Today Send","Total Send","Prev Receive","Today Receive","Total Receive","Balance",
                ...(hasStone ? [
                    "Prev Send","Today Send","Total Send","Prev Receive","Today Receive","Total Receive","Balance"
                ] : [])
            ]);

            /* GRAND TOTAL */

            wsData.push([
                "Grand Total","","","","","","","","",
                sum('po_qty'),
                sum('cutting_qty'),
                sum('sewing_qty'),

                sum('prev_send'),
                sum('today_send'),
                sum('wash_send_qty'),
                sum('prev_rcv'),
                sum('today_rcv'),
                sum('wash_receive_qty'),
                sum('wash_wip'),

                ...(hasStone ? [
                    sum('prev_stone_send'),
                    sum('today_stone_send'),
                    sum('reinstone_send_qty'),
                    sum('prev_stone_rcv'),
                    sum('today_stone_rcv'),
                    sum('reinstone_receive_qty'),
                    sum('stone_wip')
                ] : [])
            ]);

            merges.push({s:{r:2,c:0},e:{r:2,c:8}});

            /* BODY */
            const unit_name = this.attributes.units[this.report_data.unit_id]?.hr_unit_short_name;
            rows.forEach((po,i)=>{

                wsData.push([
                    i+1,
                    unit_name ,
                    po.buyer,
                    po.stl_no,
                    po.order_code,
                    po.clr_name,
                    po.po_no,
                    po.cnt_name,
                    po.po_ex_fty,
                    po.po_qty,
                    po.cutting_qty,
                    po.sewing_qty,

                    po.prev_send,
                    po.today_send,
                    po.wash_send_qty,
                    po.prev_rcv,
                    po.today_rcv,
                    po.wash_receive_qty,
                    po.wash_wip,

                    ...(hasStone ? [
                        po.prev_stone_send,
                        po.today_stone_send,
                        po.reinstone_send_qty,
                        po.prev_stone_rcv,
                        po.today_stone_rcv,
                        po.reinstone_receive_qty,
                        po.stone_wip
                    ] : [])

                ]);

            });

            const ws = XLSX.utils.aoa_to_sheet(wsData);
            ws["!merges"] = merges;

            /* STYLES */

            const border = {
                top:{style:"thin",color:{rgb:"000000"}},
                bottom:{style:"thin",color:{rgb:"000000"}},
                left:{style:"thin",color:{rgb:"000000"}},
                right:{style:"thin",color:{rgb:"000000"}}
            };

            const range = XLSX.utils.decode_range(ws["!ref"]);

            for(let r=0;r<=range.e.r;r++){
                for(let c=0;c<=range.e.c;c++){

                    const ref = XLSX.utils.encode_cell({r,c});
                    let cell = ws[ref];

                    if(!cell){
                        ws[ref]={t:"s",v:""};
                        cell=ws[ref];
                    }

                    let style = {
                        alignment:{horizontal:"center",vertical:"center"},
                        border
                    };

                    /* HEADER + SUBHEADER */

                    if(r===0 || r===1){
                        style.font={bold:true};
                    }

                    /* GRAND TOTAL */

                    if(r===2){
                        style.font={bold:true};

                        if(c===0){
                            style.alignment={horizontal:"right",vertical:"center"};
                        }
                    }

                    cell.s = style;
                }
            }

            ws["!cols"] = Array(hasStone ? 26 : 19).fill({wch:14});

            XLSX.utils.book_append_sheet(wb,ws,"Wash Report");
            XLSX.writeFile(wb,`Daily_Wash_Send_Receive_Report_${unit_name}_${this.report_data.report_date}.xlsx`);
        },

        printReport()
        {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/production/wash-report.css",
                ],
            });

            print.render(document.getElementById("printarea"));
        },


        selectAll()
        {
            this.checkALl = !this.checkALl;
            this.closed_po = this.checkALl ? Object.values(this.tableData.value).flatMap(item => item).map(item => item.po_id) : [];
        },

        closeSelectedPO()
        {
            if(this.closed_po.length > 0)
            {
                if(confirm(`Are you sure to closed ${this.closed_po.length} selected PO?`))
                {
                    this.btnCheckLoader = true;
                    axios.post('/production-tracking/wash-po-closed',{po_ids:this.closed_po})
                    .then(res => {
                        this.btnCheckLoader = false;
                        $.notify(res.data.message,res.data.status);
                        if(res.data.status === 'success')
                        {
                            this.filter();
                            this.editReport = false;
                            this.closed_po = [];
                        }
                    })
                    .catch(err=>{
                        console.log(err);
                    });
                }
            }

        }

    },

};
</script>
<style scoped>
body {
    font-family: Poppins, sans-serif;
        }
.custom-control-label {
    min-width: 45px;
}
.sidepanel {
    width: auto;
    position: absolute;
    z-index: 1;
    height: auto;
    top: 0;
    left: 0;
    display: inline-block;
}
.custom-control {
    padding-top: 4px;
}
.report-top-section {
    border-right: 1px solid #ccc;
}
.input-col {
    z-index: 0;
}
.z-index-1 {
    z-index: 1;
}
.z-index-2 {
    z-index: 2;
}
.z-index-3 {
    z-index: 3;
}
.column_section_content {
    height: 355px;
    overflow: auto;
    width: auto;
}
.scolumn_section_content {
    height: 278px;
    overflow: auto;
    width: auto;
}
.v-expansion-panel-header {
    background: white;
    border: 1px solid #ccc;
    width: 100%;
    display: flex;
    justify-content: space-between;
    padding: 10px;
}
.form-group.required label::after {
    content: "*";
    color: red;
}
.nav-pills .nav-link {
    color: #089bab;
    background: #ceebee;
    border-radius: 25px;
}
.nav-pills .nav-link.active, .nav-pills .show>.nav-link,.nav-pills .nav-link:hover {
    color: #ffffff;
    background: #099fb0;
    border-radius: 25px;
    box-shadow: 0px 0px 5px rgba(0,0,0,0.5);
}
#pills-tab li{
    min-width: 220px;
}
#pills-tab li a{
    text-align: center;
}
#cutting-report table{
    font-size: 10px !important;
}
.sticky-header{
    position: sticky;
    top: 0;
}
.filter-div{
    position: fixed;
    top: 80px;
    right: 0px;
    width: 30px;
    height: 30px;
    background: #2fa360;
    box-shadow: 0 0px 1px rgba(0, 0, 0, 0.5);
    text-align: center;
    padding-top: 0px;
    box-sizing: border-box;
    font-size: 18px;
    color: white;
    border-radius: 3px;
    z-index: 9999;
}
.report-section-fixed {
    height: calc(100vh - 200px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
.datatable th,
.datatable td,
.datatable td b{font-size: 11px !important;white-space: nowrap;}
.sticky-head1{
    position: sticky;
    top: 0;
    z-index: 999;
    
}
.sticky-head2{
    position: sticky;
    top: 30px;
    z-index: 999;

}
.sticky-head3{
    position: sticky;
    top: 60px;
    z-index: 999;

}
</style>
