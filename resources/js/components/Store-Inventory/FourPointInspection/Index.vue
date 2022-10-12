<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Four Point Inspection List
                                        <v-spacer></v-spacer>
                                        <v-text-field
                                            class="search-modify"
                                            v-model="search"
                                            append-icon="mdi-magnify"
                                            label="Search"
                                            single-line
                                            hide-details
                                        ></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table
                                        :headers="headers"
                                        :items="filteredData"
                                        :options.sync="options"
                                        :items-per-page="10"
                                        :search="search"
                                        :server-items-length="totalDesserts"
                                        :loading="loading"
                                        class="elevation-2"
                                    >
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>
                                        <template
                                            #item.inspection_result="{ item }"
                                        >
                                            <span
                                                class="bg-success p-2 text-white"
                                                v-if="parseInt(item.inspection_result) == 1">
                                                Pass
                                            </span>
                                            <span
                                                class="bg-danger p-2 text-white"
                                                v-if="parseInt(item.inspection_result) == 2">
                                                Fail
                                            </span>
                                            <span class="p-2" v-else></span>
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a class="btn btn-xs btn-primary text-white"
                                                @click="showRollList(item,tableData.indexOf(item))" title="Show ROll List"><i class="fa fa-eye"></i></a>
                                        </template>
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>

                </v-app>
            </div>
        </div>

        <!-- Start :: Roll List Modal -->
         <div id="right_modal_item" v-if="rollListModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="rollListModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ inspection_master.challan_no }} Fabric Inspection</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row" v-if="loading">
                                        <div class="col">
                                            <div class="panel">
                                                <div class="panel-body pt-5">
                                                    <div class="pageload report-section-fixed">
                                                        <div class="animationLoading">
                                                            <div id="container-loader">
                                                                <div id="one"></div>
                                                                <div id="two"></div>
                                                                <div id="three"></div>
                                                            </div>
                                                            <div id="four"></div>
                                                            <div id="five"></div>
                                                            <div id="six"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" v-else>
                                        <div class="col-md-12 table-responsive">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr><td style="height:40px;verticle-align:top;border:0;text-align:center;" colspan="4"><b style="font-size:16px;">{{ inspection_master.unit_name }}</b></td></tr>
                                                    <tr>
                                                        <td><b>Challan No.</b></td>
                                                        <td><b>: </b>{{ inspection_master.challan_no }}</td>
                                                        <td><b>Invoice No.</b></td>
                                                        <td><b>: </b>{{ inspection_master.invoice_no }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Mill</b></td>
                                                        <td><b>: </b>{{ inspection_master.supplier }}</td>
                                                        <td><b>Buyer</b></td>
                                                        <td><b>: </b>{{ inspection_master.buyer }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Style No.</b></td>
                                                        <td><b>: </b>{{ inspection_master.style }}</td>
                                                        <td><b>Fabric Construction</b></td>
                                                        <td><b>: </b>{{ inspection_master.fabric_construction }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Fabric Content</b></td>
                                                        <td><b>: </b>{{ inspection_master.fabric_content }}</td>
                                                        <td><b>Finishing Width</b></td>
                                                        <td><b>: </b>{{ inspection_master.finishing_width }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Finishing Weight</b></td>
                                                        <td><b>: </b>{{ inspection_master.finishing_weight }}</td>
                                                        <td><b>Total Rolls</b></td>
                                                        <td><b>: </b>{{ inspection_master.total_rolls }} Rolls</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Total Yds</b></td>
                                                        <td><b>: </b>{{ inspection_master.total_yds }} {{ inspection_master.uom }}</td>
                                                        <td><b>Sample Roll</b></td>
                                                        <td><b>: </b>{{ inspection_master.sample_roll }} Rolls, {{ inspection_master.sample_yds }} {{ inspection_master.uom }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- Start :: Fabric Roll List -->
                                        <div class="col-md-12 table-responsive pt-0" style="height:60vh;">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr class="bg-primary text-white">
                                                        <td class="sticky_head text-center">Sl</td>
                                                        <td class="sticky_head text-center">Color</td>
                                                        <td class="sticky_head text-center">Lot No.</td>
                                                        <td class="sticky_head text-center">Roll</td>
                                                        <td class="sticky_head text-center">Yds</td>
                                                        <td class="sticky_head text-center">Inv Width</td>
                                                        <td class="sticky_head text-center">Act. Width</td>
                                                        <td class="sticky_head text-center">Total Point</td>
                                                        <td class="sticky_head text-center">Point/100sq.yds</td>
                                                        <td class="sticky_head text-center">Status</td>
                                                        <td class="sticky_head text-center">Res. Person</td>
                                                        <td class="sticky_head text-center">Action</td>
                                                    </tr>

                                                    <tr v-for="(fabric,i) in inspection_master.fabric_roll_list" :key="i">
                                                        <td class="text-center">{{ i+1 }}</td>
                                                        <td class="text-center">{{ fabric.clr_name }}</td>
                                                        <td class="text-center">{{ fabric.lot_no }}</td>
                                                        <td class="text-center">{{ fabric.roll_no }}</td>
                                                        <td class="text-center">{{ fabric.act_yds }}</td>
                                                        <td class="text-center">{{ fabric.inv_width }}</td>
                                                        <td class="text-center">{{ fabric.act_width }}</td>
                                                        <td class="text-center">{{ fabric.total_point }}</td>
                                                        <td class="text-center">{{ fabric.avg_point }}</td>
                                                        <td class="text-center">{{ fabric.lock_status_text }}</td>
                                                        <td class="text-center">{{ fabric.name }}</td>
                                                        <td class="text-center">
                                                            <template  v-if="parseInt(fabric.lock_status) !== 2">
                                                                <template>
                                                                    
                                                                </template>
                                                                <button v-if="parseInt(fabric.lock_by) !== 2" type="button" class="btn btn-xs btn-primary text-white"
                                                                @click="editFabricRollData(fabric,i)" title="Edit Data"><i class="fa fa-edit"></i></button>
                                                            </template>
                                                            
                                                            <button v-if="parseInt(fabric.lock_status) !== 0" type="button" class="btn btn-xs btn-warning text-white"
                                                                @click="viewFabricRollData(fabric,i)" title="Edit Data"><i class="fa fa-eye"></i></button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- End :: Fabric Roll List -->
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="rollListModal = false"><i class="las la-times"></i> Close</button>
                                <!-- <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="modalType === 'Add' ? save() : update()">
                                <i class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }} -->
                            </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Roll List Modal -->

        <!-- Start :: Roll List Modal -->
         <div id="right_modal_item" v-if="fabricEditModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="fabricEditModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ fabricInputs.roll }} Fabric Defect Form</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row" v-if="loading">
                                        <div class="col">
                                            <div class="panel">
                                                <div class="panel-body pt-5">
                                                    <div class="pageload report-section-fixed">
                                                        <div class="animationLoading">
                                                            <div id="container-loader">
                                                                <div id="one"></div>
                                                                <div id="two"></div>
                                                                <div id="three"></div>
                                                            </div>
                                                            <div id="four"></div>
                                                            <div id="five"></div>
                                                            <div id="six"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" v-else>
                                        <div class="col-md-12">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <td width="30%"><b>Color</b></td>
                                                        <td width="70%" colspan="2">{{ fabricInputs.clr_name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Lot No</b></td>
                                                        <td colspan="2" class="text-center">{{ fabricInputs.lot_no }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Roll</b></td>
                                                        <td colspan="2" class="text-center">{{ fabricInputs.roll_no }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Invoice</b></td>
                                                        <td class="text-right">{{ fabricInputs.inv_yds }} y</td>
                                                        <td class="text-right">{{ fabricInputs.inv_width }} width</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Actual</b></td>
                                                        <td class="text-right">{{ fabricInputs.act_yds }} y</td>
                                                        <td class="text-right">{{ fabricInputs.act_width }} width</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- Start :: Fabric Roll List -->
                                        <div class="col-md-12 pt-0"  style="min-height:60vh;">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <td class="sticky_head text-left bg-primary text-white font-weight-bold" width="40%">Defect Point</td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="15%" style="padding:3px 0 !important;"><ul class="heading-list"><li>0-3"</li><li>1p</li></ul></td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="15%" style="padding:3px 0 !important;"><ul class="heading-list"><li>3-6"</li><li>2p</li></ul></td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="15%" style="padding:3px 0 !important;"><ul class="heading-list"><li>6-9"</li><li>3p</li></ul></td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="15%" style="padding:3px 0 !important;"><ul class="heading-list"><li>9-A"</li><li>4p</li></ul></td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold">Action</td>
                                                    </tr>

                                                    <tr v-for="(fabric_defect,i) in fabricInputs.defects" :key="i">
                                                        <td class="text-center">
                                                            <v-select :id="`defect_point_id_${i}`"  class="select-data" v-model="fabric_defect.defect_point_id"
                                                            :options="defect_points"
                                                            label="name" :reduce="(df) => df.id"
                                                            placeholder="Choose Defect Point ..."
                                                        ></v-select>
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" :id="`1p_${i}`" class="form-control text-center" v-model="fabric_defect.first_point" min="0" @keyup="sum_first_point(fabric_defect)">
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" :id="`2p_${i}`" class="form-control text-center" v-model="fabric_defect.second_point" min="0" @keyup="sum_second_point(fabric_defect)">
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" :id="`3p_${i}`" class="form-control text-center" v-model="fabric_defect.third_point" min="0" @keyup="sum_third_point(fabric_defect)">
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" :id="`4p_${i}`" class="form-control text-center" v-model="fabric_defect.fourth_point" min="0" @keyup="sum_fourth_point(fabric_defect)">
                                                        </td>
                                                        <td class="text-center">
                                                        <button v-if="parseInt(i) !== 0" type="button" data-toggle="tooltip"
                                                            data-placement="top" title="Remove"
                                                            data-original-title="Remove"
                                                            class="btn btn-xs btn-danger text-white" @click="
                                                                removeRow(
                                                                    i
                                                                )
                                                            ">
                                                            <i class="ace-icon fa fa-trash">
                                                            </i>
                                                        </button>
                                                    </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Total Point</b></td>
                                                        <td colspan="4" class="text-center">{{ inspection_master.total_point }}</td>
                                                        <td class="text-center" rowspan="2">
                                                            <button type="button" data-toggle="tooltip"
                                                            data-placement="top" title="Add More"
                                                            data-original-title="Add More"
                                                            class="btn btn-xs btn-success text-white" @click="
                                                                addRow()
                                                            ">
                                                            <i class="ace-icon fa fa-plus-circle">
                                                            </i>
                                                        </button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Point/100sq.yds</b></td>
                                                        <td  class="text-center" colspan="4">{{ inspection_master.avg_point }}%</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- End :: Fabric Roll List -->
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="fabricEditModal = false"><i class="fa fa-times-circle-o"></i> Close</button>
                                 <button type="button" id="splTrackDone" class="btn btn-warning btn-sm text-white" @click="save(1)">
                                <i class="fa fa-file-o"></i> Save To Draft</button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="save(2)">
                                <i class="fa fa-check-circle"></i> Confirm &amp; Save</button>
                               
                            
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Roll List Modal -->

    </div>
</template>
<script>
export default {
    name: "FourPointInspectionList",
    props:['attributes'],
    data() {
        return {
            url: window.location.origin,
            loading: true,
            totalDesserts: 0,
            options: {},
            // filterNameInput: "",
            // filterPhoneInput: "",
            // filterShortCodeInput: "",
            // filterEmailInput: "",
            // filterTypeInput: "",
            // bankModal: false,
            // tags: [],
            rollListModal: false,
            fabricEditModal:false,
            inspection_master:{
                id:'',
                unit_name:'',
                challan_no:'',
                invoice_no:'',
                buyer:'',
                style:'',
                supplier:'',
                total_rolls:'',
                total_yds:'',
                finishing_width:'',
                finishing_weight:'',
                sample_roll:'',
                sample_yds:'',
                fabric_construction:'',
                fabric_content:'',
                fabric_roll_list:[]
            },
            fabricInputs: {},
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    //   width: "7%",
                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "Challan No",
                    value: "challan_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Invoice No",
                    value: "inv_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Buyer",
                    value: "b_shortname",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Style",
                    value: "stl_no",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Supplier",
                    value: "sup_name",
                    align: "center",
                    // width: "60px",
                    filterable: false,
                    divider: true,
                },
                {
                    text: "Rolls Qty",
                    value: "total_receive_qty",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Qty",
                    value: "qty",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Total Avg Point",
                    value: "total_avg_point",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Result",
                    value: "inspection_result",
                    align: "center",
                    // width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Actions",
                    value: "actions",
                    //   width: "25%",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData: [],
            errors: {},
            editIndex:'',
            editFabricIndex:'',
            defect_points:[]
        };
    },
    created() {
        this.tableData = this.data;
        this.defect_points = this.attributes.defect_points;
    },
    watch: {
        options: {
            handler() {
                this.getDataLoad();
            },
            deep: true,
        },
        search() {
            this.getDataLoad();
        },
    },
    computed: {
        filteredData() {
            // let conditions = [];

            // if (this.filterNameInput) {
            //     conditions.push(this.filterName);
            // }
            // if (this.filterPhoneInput) {
            //     conditions.push(this.filterPhone);
            // }
            // if (this.filterShortCodeInput) {
            //     conditions.push(this.filterShortCode);
            // }
            // if (this.filterEmailInput) {
            //     conditions.push(this.filterEmail);
            // }
            // if (this.filterTypeInput) {
            //     conditions.push(this.filterType);
            // }
            // if (conditions.length > 0) {
            //     return this.tableData.filter((data) => {
            //         return conditions.every((condition) => {
            //             return condition(data);
            //         });
            //     });
            // }
            return this.tableData;
        },
    },
    methods: {
        getDataLoad() {
            this.loading = true;
            let self = this;
            const { sortBy, sortDesc, page, itemsPerPage } = this.options;
            axios
                .get(this.url + "/store_inventory/inspection/four-point-inspection-table-data", {
                    params: {
                        search: self.search,
                        columns: self.headers,
                        sortBy: sortBy[0],
                        sortDesc: sortDesc[0],
                        page: page,
                        itemsPerPage: itemsPerPage,
                    },
                })
                .then((response) => {
                    // console.log(response.data);
                    self.tableData = response.data.data;
                    self.totalDesserts = response.data.total;
                    self.loading = false;
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },

        showRollList(item,index)
        {
            this.loading = true;
            this.editIndex = index;
            this.inspection_master={
                id:'',
                unit_name:'',
                challan_no:'',
                invoice_no:'',
                buyer:'',
                style:'',
                supplier:'',
                total_rolls:'',
                total_yds:'',
                finishing_width:'',
                finishing_weight:'',
                sample_roll:'',
                sample_yds:'',
                fabric_construction:'',
                fabric_content:'',
                fabric_roll_list:[]
            };

            axios.get("/store_inventory/inspection/four-point-inspection/roll-list/"+item.id)
                    .then((res) => {
                        if (res.data.type == 'success') {
                            const inspection_master = res.data.inspection_master;
                            this.inspection_master={
                                id:inspection_master.id,
                                unit_name:inspection_master.hr_unit_name,
                                challan_no:inspection_master.challan_no,
                                invoice_no:inspection_master.inv_no,
                                buyer:inspection_master.b_shortname,
                                style:inspection_master.stl_no,
                                supplier:inspection_master.sup_name,
                                total_rolls:inspection_master.total_receive_qty,
                                total_yds:inspection_master.qty,
                                uom:inspection_master.uom,
                                finishing_width:inspection_master.width,
                                finishing_weight:inspection_master.weight,
                                sample_roll:inspection_master.sample_roll,
                                sample_yds:inspection_master.sample_yds,
                                fabric_construction:inspection_master.construction,
                                fabric_content:inspection_master.stl_description,
                                fabric_roll_list:res.data.inspection_fabrics
                            };
                            this.rollListModal = true;
                            this.loading = false;
                        }else{
                            $.notify(res.data.message, res.data.type);
                        }
                        
                    })
                    .catch((err) => {
                        console.log(err);
                    });

        },
        editFabricRollData(fabric,index)
        {
            this.editFabricIndex = index;
            this.fabricInputs = fabric;
            this.fabricEditModal = true;

        },
        viewFabricRollData(fabric,index)
        {
            this.editFabricIndex = index;
            this.fabricInputs = fabric;
            this.fabricEditModal = true;

        },
        addRow()
        {
            const fabric = this.fabricInputs.defects[0];
            this.fabricInputs.defects.push({
                    id: '',
                    inspection_id: fabric.inspection_id, 
                    ins_fab_id: fabric.ins_fab_id, 
                    defect_point_id: '', 
                    first_point: 0, 
                    second_point: 0, 
                    third_point: 0, 
                    fourth_point: 0
                });
        },
        removeRow(index) {
            if (this.fabricInputs.defects.length > 1) {
                this.fabricInputs.defects.splice(index, 1);
            }
        },
        sum_first_point(fabric_defect)
        {

        },
        sum_second_point(fabric_defect)
        {

        },
        sum_third_point(fabric_defect)
        {

        },
        sum_fourth_point(fabric_defect)
        {

        },
        // filterName(item) {
        //     return item.bank_name
        //         ?.toLowerCase()
        //         .includes(this.filterNameInput.toLowerCase());
        // },
        // filterShortCode(item) {
        //     return item.short_code
        //         ?.toLowerCase()
        //         .includes(this.filterShortCodeInput.toLowerCase());
        // },
        // filterType(item) {
        //     return item.type
        //         ?.toLowerCase()
        //         .includes(this.filterTypeInput.toLowerCase());
        // },

    },
};
</script>
<style>
.sticky_head{
    position: sticky;
    top: 0;
    background: #0796a5;
    color: white;
    z-index: 1055;
}
.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 999999999;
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
  width:100%;
  background-color: inherit;
  z-index: 1055;
  background: #fff;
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
  z-index: 99999;
}
.heading-list{
    list-style:none;
    margin:0;
    padding:0;
}
.heading-list li:first-child {
    border-bottom:1px solid #dee2e6;
    color:white;
    font-weight:bold;
}
.heading-list li{
    color:white;
    font-weight:bold;
}
</style>
