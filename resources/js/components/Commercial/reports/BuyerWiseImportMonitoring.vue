<template>
    <div>
        <div class="row">
            <div class="pr-0" :class="availableColumnSection === true ? 'col-md-2' : ''" v-if="availableColumnSection">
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
                                        Consignment Monitoring Report <small>({{ tileMake(monitoring_type) }})</small>
                                    </h4>
                                </div>
                                <div class="col-sm-3">
                                </div>
                                <div class="col-md-12 d-flex justify-content-center pt-0">
                                    <div style="width: 20px;height: 20px;background-color:rgba(197, 225, 194, 0.6);box-shadow: 0 1px 2px 1px rgba(0,0,0,0.5);"></div><div class="ml-2 mr-3"> Delivered </div>
                                </div>
                                <div style="width: 100%;">
                                    <div style="width:50%;float:left;text-align: left;"><b>Generated At: </b> {{$parent.currentDateTime()}}</div>
                                    <div style="width:50%;float:right;text-align: right;"><b>Generated By: </b> {{$parent.attributes.user}}</div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div style="width:100%; height: 810px; overflow: scroll" id="printArea">
                            <div class="row">
                                    <div class="col-sm-12" v-for="(report_data, index) in data" :key="index">
                                        <h3>Buyer: {{ index }}</h3>
                                        <table class="table table-bordered table-sm">
                                            <thead>
                                            <tr>
                                                <!-- <th class="capitalize text-center bg-primary text-white">Sl</th> -->
                                                <th v-for="(col, colIndex) in columnSequence"
                                                    :key="colIndex" class="capitalize cursor-pointer text-center bg-primary text-white sticky-head"
                                                    @click="sortBy(col.name)">
                                                    {{ columnName(col) }}
<!--                                                    <span class="dataTables_filter">
                                                        <i :class="sort.field === col.name && sort.desc ? 'las la-sort-amount-down' : 'las la-sort-amount-up' " ></i>
                                                    </span>-->
                                                </th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <template v-for="(report, report_data_index) in report_data">
                                                <template v-if="report.container_and_size.length > 0">
                                                    <template v-for="(container, container_index) in report.container_and_size">
                                                        <tr :style="report.delivery_date ? 'background:rgba(197, 225, 194, 0.6);' : ''" :key="report_data_index+' '+container_index">
                                                            <template v-for="(col, colIndex) in columnSequence">
                                                                <template v-if="col.name !== 'container_and_size'">
                                                                    <td class="text-center" style="white-space:nowrap;" :rowspan="report.container_and_size.length" v-if="container_index === 0">
                                                                        <p>
                                                                            {{ report[col.name] }}
                                                                        </p>
                                                                    </td>
                                                                </template>
                                                                <template v-else>
                                                                    <td class="text-center" style="white-space:nowrap;">
                                                                        <p>
                                                                            {{ container.name }}/{{ container.size }}
                                                                        </p>
                                                                    </td>
                                                                </template>
                                                            </template>
                                                        </tr>
                                                    </template>
                                                </template>
                                                <template v-else>
                                                    <tr :style="report.delivery_date ? 'background:rgba(197, 225, 194, 0.6);' : ''" :key="report_data_index">
                                                        <template v-for="(col, colIndex) in columnSequence">
                                                            <template v-if="col.name !== 'container_and_size'">
                                                                <td class="text-center" style="white-space:nowrap;">
                                                                    <p>
                                                                        {{ report[col.name] }}
                                                                    </p>
                                                                </td>
                                                            </template>
                                                            <template v-else>
                                                                <td class="text-center" style="white-space:nowrap;">
                                                                    <p>

                                                                    </p>
                                                                </td>
                                                            </template>
                                                        </template>
                                                    </tr>
                                                </template>
                                            </template>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td v-for="(col, colIndex) in columnSequence" style="text-align: center">
                                                        <template v-if="col.name === 'file_no'">
                                                            <b>Total: {{ report_data.length }}</b>
                                                        </template>
                                                        <template v-else-if="col.name === 'consignment_value'">
                                                            <b>$ {{ calculateTotalValue(report_data).total_consignment_value }}</b>
                                                        </template>
                                                        <template v-else-if="col.name === 'cbm'">
                                                            <b> {{ calculateTotalValue(report_data).total_cmb }} M3</b>
                                                        </template>
                                                        <template v-else-if="col.name === 'weight'">
                                                            <b> {{ calculateTotalValue(report_data).total_weight }} kg</b>
                                                        </template>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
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
    name: "BuyerWiseImportMonitoring",
    data(){
        return {
            availableColumnSection: false,
            sort: {
                field: "",
                format: "text",
                desc: false,
            },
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
        calculateTotalValue(report_data){
            let total_consignment_value = (report_data.map(item => item.consignment_value !== null ? parseFloat(item.consignment_value) : 0).reduce((prev, next) => prev + next)).toFixed(2)
            let total_cmb = (report_data.map(item => item.cbm !== null ? parseFloat(item.cbm) : 0).reduce((prev, next) => prev + next)).toFixed(2)
            let total_weight = (report_data.map(item => item.weight !== null ? parseFloat(item.weight) : 0).reduce((prev, next) => prev + next)).toFixed(2)
            return {
                total_consignment_value,
                total_cmb,
                total_weight
            }
        }
    },
}
</script>

<style scoped>

</style>
