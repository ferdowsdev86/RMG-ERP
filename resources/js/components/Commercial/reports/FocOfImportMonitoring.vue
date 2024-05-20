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
                                    v-model="fields.focColumns"
                                    :value="column"
                                    :id="column.sl"
                                    checked="checked"
                                    class="custom-control-input bg-primary sta"
                                    @change="$parent.availableFocColumnChagne"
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
            <div :class="availableColumnSection === true ? 'col-md-10' : 'col-md-12'">
                <div class="panel">
                    <div class="panel-body" id="printDad">
                        <div class="headline">
                            <div class="row">
                                <div class="col-sm-3">
                                    <button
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
                                    </button>
                                    <a :href="`${urldata}&foc=1`" class="btn btn-sm btn-info hidden-print"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Excel Download"
                                        style="font-size: 14px;">
                                        <i
                                            class="fa fa-file-excel-o"
                                        ></i>
                                    </a>
                                    <a
                                        :href="urldata+'&print=true&foc=1'"
                                        target="_blank"
                                        class="btn btn-sm btn-secondary hidden-print"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print"
                                        style="font-size: 14px;"
                                    >
                                        <i
                                            class="fa fa-print"
                                        ></i>
                                    </a>
                                    <a
                                        :href="urldata+'&pdf=true&foc=1'"
                                        target="_blank"
                                        class="btn btn-sm btn-danger hidden-print"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="PDF Download"
                                        style="font-size: 14px;"
                                    >
                                        <i
                                            class="fa fa-file-pdf-o"
                                        ></i>
                                    </a>
                                </div>
                                <div class="col-sm-6">
                                    <h4 style="margin: 4px 10px; font-weight: bold; text-align: center; text-transform: capitalize;">
                                        Consignment Monitoring FOC Report <small>({{ monitoring_type === 'depz_wise_report' ? 'EPZ Wise Report' : tileMake(monitoring_type) }})</small>
                                    </h4>
                                </div>
                                <div class="col-sm-3">
                                </div>
                                <div class="col-md-12 d-flex justify-content-center pt-0">
                                    <div style="width: 20px;height: 20px;background-color:rgba(197, 225, 194, 0.6);box-shadow: 0 1px 2px 1px rgba(0,0,0,0.5);"></div><div class="ml-2 mr-3"> Delivered </div>
                                    <div style="width: 20px;height: 20px;background-color:rgb(115 175 255 / 50%);box-shadow: 0 1px 2px 1px rgba(0,0,0,0.5);"></div><div class="ml-2 mr-3"> Document Dispatch</div>
                                    <div style="width: 20px;height: 20px;background-color:rgb(245 255 123 / 50%);box-shadow: 0 1px 2px 1px rgba(0,0,0,0.5);"></div><div class="ml-2 mr-3"> Vessel Berth </div>
                                </div>
                                <div style="width: 100%;">
                                    <div style="width:50%;float:left;text-align: left;"><b>Generated At: </b> {{$parent.currentDateTime()}}</div>
                                    <div style="width:50%;float:right;text-align: right;"><b>Generated By: </b> {{$parent.attributes.user}}</div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div id="printArea">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div style="height: calc(100vh - 247px);padding-bottom: 10px;overflow: auto;top: 0;">
                                        <template v-if="!isBuyerWise">
                                            <table class="table table-bordered table-head table-sm" style="white-space: nowrap;">
                                                <thead>
                                                    <tr>
                                                        <th class="capitalize text-center bg-primary text-white">Sl</th>
                                                        <template v-for="(col, key) in columnSequence">
                                                            <th :key="key"
                                                                class="capitalize text-center bg-primary text-white"
                                                                @click="sortBy(col.name)">
                                                                <span class="header_column">{{ columnName(col) }}</span>
                                                            </th>
                                                        </template>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(item, key) in Object.values(data)" :key="key"
                                                        :style="item.delivery_date?'background-color: rgba(197, 225, 194, 0.6)':item.doc_dispatch_date?'background-color: rgb(115 175 255 / 50%)':item.vsl_berth?'background-color: rgb(245 255 123 / 50%)':''">
                                                        <td style="text-align:center;">{{ key+1 }}</td>
                                                        <template v-for="(col, key2) in columnSequence">
                                                            <td class="text-center">
                                                                {{ item[col.name] }}
                                                            </td>
                                                        </template>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </template>
                                        <template v-else>
                                            <template  v-for="(buyerItem, buyerKey) in data">
                                                <h3 v-text="buyerKey"></h3>
                                                <table class="table table-bordered table-head table-sm" style="white-space: nowrap;" :key="buyerKey">
                                                    <thead>
                                                        <tr>
                                                            <!-- <th class="capitalize text-center bg-primary text-white">Sl</th> -->
                                                            <template v-for="(col, key) in columnSequence">
                                                                <th :key="key"
                                                                    class="capitalize text-center bg-primary text-white"
                                                                    @click="sortBy(col.name)">
                                                                    <span class="header_column">{{ columnName(col) }}</span>
                                                                </th>
                                                            </template>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(item, key) in buyerItem" :key="key"
                                                            :style="item.delivery_date?'background-color: rgba(197, 225, 194, 0.6)':item.doc_dispatch_date?'background-color: rgb(115 175 255 / 50%)':item.vsl_berth?'background-color: rgb(245 255 123 / 50%)':''">
                                                            <!-- <td style="text-align:center;">{{ key+1 }}</td> -->
                                                            <template v-for="(col, key2) in columnSequence">
                                                                <td class="text-center">
                                                                    {{ item[col.name] }}
                                                                </td>
                                                            </template>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </template>
                                        </template>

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
    props:["fields_columns", "data", "monitoring_type", "availcolumn", 'fields', "urldata", "isBuyerWise"],
    computed: {
        columnSequence() {
            $(".app-loader").hide();
            return _.orderBy(this.fields.focColumns, "sl", "asc");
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
            console.log(url);
            // axios.get(url)
            //     .then(response => {
            //         // console.log(response.status)
            //         // console.log(response.data.download);
            //         if (response.status == 200) {
            //             window.open(response.data.download);
            //         }
            //     })
            //     .catch(error => console.log(error));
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
