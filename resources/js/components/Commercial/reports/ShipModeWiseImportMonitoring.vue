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
                                    <a
                                        :href="urldata"
                                        target="_blank"
                                        class="btn btn-sm btn-info hidden-print"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Excel Download"
                                        style="
                                                                font-size: 14px;
                                                            "
                                    >
                                        <i
                                            class="fa fa-file-excel-o"
                                        ></i>
                                    </a>
                                    <a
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
                                    </a>
                                </div>
                                <div class="col-sm-6">
                                    <h4 style="margin: 4px 10px; font-weight: bold; text-align: center; text-transform: capitalize;">
                                        Consignment Monitoring Report <small>({{ monitoring_type === 'depz_wise_report' ? 'EPZ Wise Report' : tileMake(monitoring_type) }})</small>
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
                                        <table class="table table-bordered table-head table-sm" style="white-space: nowrap;">
                                            <thead>
                                                <th class="capitalize text-center bg-primary text-white">Sl</th>
                                            <template v-if="monitoring_type === 'sea_ship_wise_report' || monitoring_type === 'air_wise_report' || monitoring_type === 'land_road_wise_report'">
                                                <template v-for="(col, key) in columnSequence">
                                                    <template v-if="col.name !== 'epz'">
                                                        <th :key="key"
                                                            class="capitalize text-center bg-primary text-white"
                                                            @click="sortBy(col.name)">
                                                            <span class="header_column">{{ columnName(col) }}</span>
                                                        </th>
                                                    </template>
                                                </template>
                                            </template>
                                            <template v-else>
                                                <template v-for="(col, key) in columnSequence">
                                                    <template>
                                                        <th :key="key"
                                                            class="capitalize text-center bg-primary text-white"
                                                            @click="sortBy(col.name)">
                                                            <span class="header_column">{{ columnName(col) }}</span>
                                                        </th>
                                                    </template>
                                                </template>
                                            </template>
                                            </thead>
                                            <tbody>

                                            <!--Start Ship-mode Section-->

                                            <template v-if="monitoring_type === 'sea_ship_wise_report' || monitoring_type === 'air_wise_report' || monitoring_type === 'land_road_wise_report'">
                                                <template v-for="(ship_mode_data, ship_mode_name) in data">
                                                    <template v-for="(report_info, index) in ship_mode_data">
                                                        <template v-if="report_info.container.length > 0">
                                                            <template v-for="(container, container_index) in report_info.container">
                                                                <template v-if="report_info.vsl_berth || report_info.document_dispatch">
                                                                    <!-- <tr :class="report_info.vsl_berth && report_info.document_dispatch ? 'td_color' : (report_info.vsl_berth ? 'vsl_berth_color' : 'doc_disp_color')"> -->
                                                                    <tr :style="`background: ${rowColor(report_info)};`">
                                                                        <td style="text-align: center;">{{index+1}}</td>
                                                                        <template v-for="(col, key2) in columnSequence">
                                                                        <template v-if="col.name === 'ship_mode'">
                                                                            <td
                                                                                class="text-center"
                                                                                :rowspan="countShipModeTotalContainer(ship_mode_data)"
                                                                                v-if="(getIndexNumber(ship_mode_name) + container_index + index) === getIndexNumber(ship_mode_name)"
                                                                            >
                                                                                {{ ship_mode_name }}

                                                                            </td>
                                                                        </template>
                                                                        <template v-else-if="col.name === 'container'">
                                                                            <td class="text-center">
                                                                                {{ container.name }}/{{ container.size }}
                                                                            </td>
                                                                        </template>
                                                                        <template v-else-if="col.name === 'epz'">

                                                                        </template>
                                                                        <template v-else>
                                                                            <td class="text-center"
                                                                                :rowspan="report_info.container.length"
                                                                                v-if="container_index === 0">
                                                                                {{ report_info[col.name] }}
                                                                            </td>
                                                                        </template>
                                                                    </template>
                                                                    </tr>
                                                                </template>
                                                                <template v-else>
                                                                    <tr :style="`background: ${rowColor(report_info)};`">
                                                                        <td style="text-align: center;">{{index+1}}</td>
                                                                        <template v-for="(col, key2) in columnSequence">
                                                                            <template v-if="col.name === 'ship_mode'">
                                                                                <td
                                                                                    class="text-center"
                                                                                    :rowspan="countShipModeTotalContainer(ship_mode_data)"
                                                                                    v-if="(getIndexNumber(ship_mode_name) + container_index + index) === getIndexNumber(ship_mode_name)"
                                                                                >
                                                                                    {{ ship_mode_name }}


                                                                                </td>
                                                                            </template>
                                                                            <template v-else-if="col.name === 'container'">
                                                                                <td class="text-center">
                                                                                    {{ container.name }}/{{ container.size }}
                                                                                </td>
                                                                            </template>
                                                                            <template v-else-if="col.name === 'epz'">

                                                                            </template>
                                                                            <template v-else>
                                                                                <td class="text-center"
                                                                                    :rowspan="report_info.container.length"
                                                                                    v-if="container_index === 0">
                                                                                    {{ report_info[col.name] }}
                                                                                </td>
                                                                            </template>
                                                                        </template>
                                                                    </tr>
                                                                </template>
                                                            </template>
                                                        </template>
                                                        <template v-else>
                                                            <template v-if="report_info.vsl_berth || report_info.document_dispatch">
                                                                <!-- <tr :class="report_info.vsl_berth && report_info.document_dispatch ? 'td_color' : (report_info.vsl_berth ? 'vsl_berth_color' : 'doc_disp_color')"> -->

                                                                <tr :style="`background: ${rowColor(report_info)};`">
                                                                    <td style="text-align: center;">{{index+1}}</td>
                                                                    <template v-for="(col, key2) in columnSequence">
                                                                        <template v-if="col.name === 'ship_mode'">
                                                                            <td
                                                                                :rowspan="countShipModeTotalContainer(ship_mode_data)"
                                                                                v-if="(getIndexNumber(ship_mode_name) + index) === getIndexNumber(ship_mode_name)"
                                                                            >{{ ship_mode_name }}</td>
                                                                        </template>
                                                                        <template v-else-if="col.name === 'container'">
                                                                            <td>

                                                                            </td>
                                                                        </template>
                                                                        <template v-else-if="col.name === 'epz'">

                                                                        </template>
                                                                        <template v-else>
                                                                            <td class="text-center">
                                                                                {{ report_info[col.name] }}
                                                                            </td>
                                                                        </template>
                                                                </template>
                                                            </tr>
                                                            </template>
                                                            <template v-else>
                                                                <tr :style="`background: ${rowColor(report_info)};`">
                                                                    <td style="text-align: center;">{{index+1}}</td>
                                                                    <template v-for="(col, key2) in columnSequence">
                                                                        <template v-if="col.name === 'ship_mode'">
                                                                            <td
                                                                                :rowspan="countShipModeTotalContainer(ship_mode_data)"
                                                                                v-if="(getIndexNumber(ship_mode_name) + index) === getIndexNumber(ship_mode_name)"
                                                                            >{{ ship_mode_name }}</td>
                                                                        </template>
                                                                        <template v-else-if="col.name === 'container'">
                                                                            <td>

                                                                            </td>
                                                                        </template>
                                                                        <template v-else-if="col.name === 'epz'">

                                                                        </template>
                                                                        <template v-else>
                                                                            <td class="text-center">
                                                                                {{ report_info[col.name] }}
                                                                            </td>
                                                                        </template>
                                                                    </template>
                                                                </tr>
                                                            </template>
                                                        </template>
                                                    </template>
                                                </template>
                                            </template>

                                            <!--                                        End Ship-mode Section-->




                                            <template v-else>
                                                <template v-for="(ship_mode_data, ship_mode_name) in data">
                                                        <template v-for="(report_info, index) in ship_mode_data">
                                                            <template v-if="report_info.container.length > 0">
                                                                <template v-for="(container, container_index) in report_info.container">
                                                                    <template v-if="report_info.vsl_berth || report_info.document_dispatch">
                                                                        <!-- <tr :class="report_info.vsl_berth && report_info.document_dispatch ? 'td_color' : (report_info.vsl_berth ? 'vsl_berth_color' : 'doc_disp_color')"> -->
                                                                        <tr>
                                                                            <td style="text-align: center;">{{index+1}}</td>
                                                                        <template v-for="(col, key2) in columnSequence">
                                                                            <template
                                                                                class="text-center"
                                                                                v-if="col.name === 'epz'">
                                                                                <td class="text-center"
                                                                                    :rowspan="countShipModeTotalContainer(ship_mode_data)"
                                                                                    v-if="(getIndexNumber(ship_mode_name) + index + container_index) === getIndexNumber(ship_mode_name)"
                                                                                >
                                                                                    {{ ship_mode_name }}
                                                                                </td>
                                                                            </template>
                                                                            <template
                                                                                class="text-center"
                                                                                v-else-if="col.name === 'container'">
                                                                                <td class="text-center">
                                                                                    {{ container.name }}/{{ container.size }}
                                                                                </td>
                                                                            </template>
                                                                            <template v-else>
                                                                                <td
                                                                                    class="text-center"
                                                                                    :rowspan="report_info.container.length"
                                                                                    v-if="container_index === 0">
                                                                                    {{ report_info[col.name] }}
                                                                                </td>
                                                                            </template>
                                                                        </template>
                                                                    </tr>
                                                                    </template>
                                                                    <template>
                                                                        <tr>
                                                                            <td style="text-align: center;">{{index+1}}</td>
                                                                            <template v-for="(col, key2) in columnSequence">
                                                                                <template
                                                                                    class="text-center"
                                                                                    v-if="col.name === 'epz'">
                                                                                    <td class="text-center"
                                                                                        :rowspan="countShipModeTotalContainer(ship_mode_data)"
                                                                                        v-if="(getIndexNumber(ship_mode_name) + index + container_index) === getIndexNumber(ship_mode_name)"
                                                                                    >
                                                                                        {{ ship_mode_name }}
                                                                                    </td>
                                                                                </template>
                                                                                <template
                                                                                    class="text-center"
                                                                                    v-else-if="col.name === 'container'">
                                                                                    <td class="text-center">
                                                                                        {{ container.name }}/{{ container.size }}
                                                                                    </td>
                                                                                </template>
                                                                                <template v-else>
                                                                                    <td
                                                                                        class="text-center"
                                                                                        :rowspan="report_info.container.length"
                                                                                        v-if="container_index === 0">
                                                                                        {{ report_info[col.name] }}
                                                                                    </td>
                                                                                </template>
                                                                            </template>
                                                                        </tr>
                                                                    </template>
                                                                </template>
                                                            </template>
                                                            <template v-else>
                                                                <template v-if="report_info.vsl_berth || report_info.document_dispatch">
                                                                    <!-- <tr :class="report_info.vsl_berth && report_info.document_dispatch ? 'td_color' : (report_info.vsl_berth ? 'vsl_berth_color' : 'doc_disp_color')"> -->
                                                                        <tr>
                                                                            <td style="text-align: center;">{{index+1}}</td>
                                                                        <template v-for="(col, key2) in columnSequence">
                                                                            <template v-if="col.name === 'epz'">
                                                                                <td class="text-center"
                                                                                    :rowspan="countShipModeTotalContainer(ship_mode_data)"
                                                                                    v-if="(getIndexNumber(ship_mode_name) + index) === getIndexNumber(ship_mode_name)"
                                                                                >
                                                                                    {{ ship_mode_name }}
                                                                                </td>
                                                                            </template>
                                                                            <template v-else-if="col.name === 'container'">
                                                                                <td class="text-center"> </td>
                                                                            </template>
                                                                            <template v-else>
                                                                                <td class="text-center">
                                                                                    {{ report_info[col.name] }}
                                                                                </td>
                                                                            </template>
                                                                        </template>
                                                                    </tr>
                                                                </template>
                                                                <template v-else>
                                                                    <tr>
                                                                        <td style="text-align: center;">{{index+1}}</td>
                                                                        <template v-for="(col, key2) in columnSequence">
                                                                            <template v-if="col.name === 'epz'">
                                                                                <td class="text-center"
                                                                                    :rowspan="countShipModeTotalContainer(ship_mode_data)"
                                                                                    v-if="(getIndexNumber(ship_mode_name) + index) === getIndexNumber(ship_mode_name)"
                                                                                >
                                                                                    {{ ship_mode_name }}
                                                                                </td>
                                                                            </template>
                                                                            <template v-else-if="col.name === 'container'">
                                                                                <td class="text-center"></td>
                                                                            </template>
                                                                            <template v-else>
                                                                                <td class="text-center">
                                                                                    {{ report_info[col.name] }}
                                                                                </td>
                                                                            </template>
                                                                        </template>
                                                                    </tr>
                                                                </template>
                                                            </template>
                                                        </template>
                                                    </template>
                                            </template>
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
export default {
    name: "ShipModeWiseImportMonitoring",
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
