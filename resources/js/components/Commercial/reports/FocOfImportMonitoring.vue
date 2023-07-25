<template>
    <div>
        <div class="row">
            <div
                class="pr-0"
                :class="availableColumnSection === true ? 'col-md-2' : ''"
                v-if="availableColumnSection"
            >
                <div class="panel" style="height: 98%">
                    <div class="panel-body">
                        <div
                            class="form-group mb-2 report-section-fixed"
                        >
                            <label for="" class="m-0 fwb"
                            ><h5>Available Column</h5></label
                            >
                            <hr class="mt-2" />
                            <div
                                class="custom-control custom-checkbox custom-checkbox-color-check"
                                v-for="column in availcolumn"
                                :key="column.sl"
                            >
                                <input
                                    type="checkbox"
                                    v-model="fields.columns"
                                    :value="column"
                                    :id="column.sl"
                                    checked="checked"
                                    class="custom-control-input bg-primary sta"
                                    @change="$parent.availableColumnChagne"
                                />
                                <label
                                    :for="column.sl"
                                    class="custom-control-label capitalize"
                                    v-html="columnName(column)"
                                ></label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="panel">
                    <div class="panel-body" id="printDad">
                        <div class="headline">
                            <div class="row">
                                <div class="col-sm-3">
                                    <!-- <button
                                        type="button"
                                        class="btn btn-sm btn-success hidden-print"
                                        @click="availableColumnSection = !availableColumnSection"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Available Column"
                                        style="font-size: 14px"
                                    >
                                        <i class="las la-bars"></i>
                                    </button> -->
                                    <button
                                        @click="downloadExcel(`${urldata}&foc=1`)"
                                        class="btn btn-sm btn-info hidden-print"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Excel Download"
                                        style="font-size: 14px;">
                                        <i
                                            class="fa fa-file-excel-o"
                                        ></i>
                                    </button>
                                    <!-- <a
                                        :href="urldata+'&print=true'"
                                        target="_blank"
                                        class="btn btn-sm btn-secondary hidden-print"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Excel Download"
                                        style="
                                                                font-size: 14px;
                                                            "
                                    >
                                        <i
                                            class="fa fa-print"
                                        ></i>
                                    </a>
                                    <a
                                        :href="urldata+'&pdf=true'"
                                        target="_blank"
                                        class="btn btn-sm btn-danger hidden-print"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Excel Download"
                                        style="
                                                                font-size: 14px;
                                                            "
                                    >
                                        <i
                                            class="fa fa-file-pdf-o"
                                        ></i>
                                    </a> -->
                                </div>
                                <div class="col-sm-6">
                                    <h4 style="margin: 4px 10px; font-weight: bold; text-align: center; text-transform: capitalize;">
                                        FOC Report <small>({{ monitoring_type === 'depz_wise_report' ? 'EPZ Wise Report' : tileMake(monitoring_type) }})</small>
                                    </h4>
                                </div>
                                <div class="col-sm-3">
                                </div>
                                <div class="col-md-12 d-flex justify-content-center pt-0">
                                    <div style="width: 20px;height: 20px;background-color:rgba(197, 225, 194, 0.6);box-shadow: 0 1px 2px 1px rgba(0,0,0,0.5);"></div><div class="ml-2 mr-3"> Delivered </div>
                                    <!-- <div style="width: 20px;height: 20px;background-color:rgb(115 175 255 / 50%);box-shadow: 0 1px 2px 1px rgba(0,0,0,0.5);"></div><div class="ml-2 mr-3"> Document Dispatch</div>
                                    <div style="width: 20px;height: 20px;background-color:rgb(245 255 123 / 50%);box-shadow: 0 1px 2px 1px rgba(0,0,0,0.5);"></div><div class="ml-2 mr-3"> Vessel Berth </div> -->
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div id="printArea">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div style="height: calc(100vh - 247px);padding-bottom: 10px;overflow: auto;top: 0;">
                                        <table class="table table-bordered table-head table-sm" style="white-space: nowrap;">
                                            <thead>
                                                <tr>
                                                    <th>File No.</th>
                                                    <th>Buyer</th>
                                                    <th>Supplier</th>
                                                    <th>Value</th>
                                                    <th>Package</th>
                                                    <th>MAWB</th>
                                                    <th>HAWB</th>
                                                    <th>Item</th>
                                                    <th>Weight</th>
                                                    <th>Quantity</th>
                                                    <th>Fac Arrive Date</th>
                                                    <th>Doc. Dispatch Date</th>
                                                    <th>ETA Cgt</th>
                                                    <th>Outer VSL</th>
                                                    <th>Conteiner Unstuff Date</th>
                                                    <th>Goods Unstuff Date</th>
                                                    <th>Noting Date</th>
                                                    <th>Assesment Date</th>
                                                    <th>Examine Date</th>
                                                    <th>Delivery Date</th>
                                                    <th>Country</th>
                                                    <!-- <th>CBM</th>
                                                    <th>Challan No.</th> -->
                                                    <th>Bl Date</th>
                                                    <th>Bank Sub Date</th>
                                                    <th>Berth Date</th>
                                                    <th>Doc. Date</th>
                                                    <th>Doc. Entry Date</th>
                                                    <th>Doc. Recv. Date</th>
                                                    <th>Doc. Type</th>
                                                    <th>Freight</th>
                                                    <th>Invoice Date</th>
                                                    <th>Invoice No.</th>
                                                    <th>Feeder Vessel Name</th>
                                                    <th>Feeder Voyage No</th>
                                                    <th>Mother Vessel Name</th>
                                                    <th>Mother Voyage No.</th>
                                                    <th>VSL Berth</th>
                                                    <th>Loading Port</th>
                                                    <th>Currency</th>
                                                    <th>Shipping Mode</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(item, key) in data" :key="key" :style="item.delivery_date?'background-color: rgba(197, 225, 194, 0.6)':''">
                                                    <td>{{ item.file_no }}</td>
                                                    <td>{{ item.b_shortname }}</td>
                                                    <td>{{ item.sup_name }}</td>
                                                    <td>{{ item.value }}</td>
                                                    <td>{{ item.package }}</td>
                                                    <td>{{ item.bl_no }}</td>
                                                    <td>{{ item.hbl_no }}</td>
                                                    <td>{{ item.item }}</td>
                                                    <td>{{ item.weight }}</td>
                                                    <td>{{ item.quantity }}</td>
                                                    <td>{{ item.fac_arrive_date }}</td>
                                                    <td>{{ item.doc_dispatch_date }}</td>
                                                    <td>{{ item.eta_ctg }}</td>
                                                    <td>{{ item.outer_vsl }}</td>
                                                    <td>{{ item.container_unstuff_date }}</td>
                                                    <td>{{ item.goods_unstuff_date }}</td>
                                                    <td>{{ item.noting_date }}</td>
                                                    <td>{{ item.assesment_date }}</td>
                                                    <td>{{ item.examine_date }}</td>
                                                    <td>{{ item.delivery_date }}</td>
                                                    <td>{{ item.country }}</td>
                                                    <!-- <td>{{ item.cbm }}</td>
                                                    <td>{{ item.challan_no }}</td> -->
                                                    <td>{{ item.bl_date }}</td>
                                                    <td>{{ item.bank_sub_date }}</td>
                                                    <td>{{ item.berth_date }}</td>
                                                    <td>{{ item.doc_date }}</td>
                                                    <td>{{ item.doc_entry_date }}</td>
                                                    <td>{{ item.doc_recv_date }}</td>
                                                    <td>{{ item.doc_type }}</td>
                                                    <td>{{ item.freight }}</td>
                                                    <td>{{ item.invoice_date }}</td>
                                                    <td>{{ item.invoice_no }}</td>
                                                    <td>{{ item.feeder_vessel_name }}</td>
                                                    <td>{{ item.feeder_voyage_no }}</td>
                                                    <td>{{ item.mother_vessel_name }}</td>
                                                    <td>{{ item.mother_voyage_no }}</td>
                                                    <td>{{ item.vsl_berth }}</td>
                                                    <td>{{ item.loading_port }}</td>
                                                    <td>{{ item.currency }}</td>
                                                    <td>{{ item.shipping_mode_name }}</td>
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
</template>

<script>
import axios from 'axios';
// import { xhrReq } from '../../../http';

export default {
    name: "FocOfImportMonitoring",
    data(){
      return {
          availableColumnSection: false,
          increment: 0,
          sort: {
              field: "",
              format: "text",
              desc: false,
          },
          columns_info: this.fields_columns
      }
    },
    props:["fields_columns", "data", "monitoring_type", "availcolumn", 'fields', "urldata"],
    computed: {
        columnSequence() {
            $(".app-loader").hide();
            return _.orderBy(this.fields.columns, "sl", "asc");
        },
        sortedData: function () {
            let self = this;
            let field = self.sort.field;
            $(".app-loader").hide();
            this.$nextTick(() => {
                $('[data-toggle="tooltip"]').tooltip();
            });
            try {
                let resultArray = $.map(
                    self.resultData,
                    function (value, index) {
                        return [value];
                    }
                );

                $(".app-loader").hide();
                return resultArray.sort((a, b) => {
                    let modifier = 1;
                    if (self.sort.desc) modifier = -1;
                    if (self.sort.format === "digit") {
                        if (self.sort.desc) {
                            return a[field] - b[field];
                        } else {
                            return b[field] - a[field];
                        }
                    } else {
                        if (a[field] < b[field]) return -1 * modifier;
                        if (a[field] > b[field]) return 1 * modifier;
                        return 0;
                    }
                });
            } catch (error) {
                console.log(error);
            }
        },
    },
    methods:{
        downloadExcel(url) {
            axios.get(url)
                .then(response => {
                    // console.log(response.status)
                    // console.log(response.data.download);
                    if (response.status == 200) {
                        window.open(response.data.download);
                    }
                })
                .catch(error => console.log(error));
        },
        tileMake(text) {
            return text.replace(/(?:_)/g, " ");
        },
        columnName(text) {
            return text.name.replace(/(?:_)/g, " ");
        },
        sortBy: function (field) {
            $(".app-loader").show();
            if (field == this.sort.field) {
                this.sort.desc = !this.sort.desc;
                $(".app-loader").hide();
            } else {
                this.sort.field = field;
                this.sort.desc = true;
                $(".app-loader").hide();
            }
        },
        getIndexNumber(value){
            let dataKeys = Object.keys(this.data);
            return dataKeys.findIndex(item => item === value)
        },
        countShipModeTotalContainer(ship_mode_data){
            let counter = 0;
            ship_mode_data.forEach(item => {
                counter += 1
                if (item.container.length > 0){
                    counter += (item.container.length - 1)
                }
            })
            return counter;
        },
        rowColor(report_info)
        {
            let rowColor = 'white';
            if(report_info.delivery_date)
            {
                rowColor = 'rgba(197, 225, 194, 0.6)';
            }else if(report_info.vsl_berth || report_info.document_dispatch)
            {
                if(report_info.document_dispatch && !report_info.vsl_berth)
                {
                    rowColor = 'rgb(115 175 255 / 50%)';
                }else if(report_info.vsl_berth && !report_info.document_dispatch)
                {
                    rowColor = 'rgb(245 255 123 / 50%)';
                }
            }
            return rowColor;
        }
    },
    mounted() {

    }
}
</script>

<style scoped>
    .td_color{
        background-color: #a5cace;
    }
    .doc_disp_color{
        background-color: #a9a4e3;
    }

    .vsl_berth_color{
        background-color: #8dc289;
    }
    .td_color td p{
        font-size: 18px;
    }
    .doc_disp_color td p{
        font-size: 18px;
    }
    .vsl_berth_color td p{
        font-size: 18px;
    }
</style>
