<template>
    <div style="margin-top: 50px;">
        <div class="headline">
            <div class="row">
                <div class="col-sm-3" style="width: 25%; float: left;"></div>
                <div class="col-sm-6" style="width: 50%; float: left;">
                    <h4 style="margin: 4px 10px; font-weight: bold; text-align: center; text-transform: capitalize;">Hourly Output <br /></h4>
                    <h5 style="text-align: center; margin: 4px 10px; font-weight: 500;">
                        Hourly '{{ heading.operation }}'' Operation Output for "{{ heading.unit }}" <br />
                        Date : {{ heading.current_date }}
                    </h5>
                </div>
            </div>
        </div>

        <table class="table table-bordered table-hover table-fixed table-head item-table-head table-quick">
            <thead>
                <tr>
                    <th style="vertical-align: middle;" width="5%">Floor</th>
                    <th style="vertical-align: middle;" width="5%">Line</th>
                    <th style="vertical-align: middle;" width="5%">Order No.</th>
                    <th style="vertical-align: middle;" width="5%">PO No.</th>
                    <th style="vertical-align: middle;" width="5%">Color Code</th>
                    <th style="vertical-align: middle;" width="5%">Color Qty</th>
                    <th style="vertical-align: middle;" width="5%">Hourly Target Qty</th>
                </tr>
            </thead>
            <tbody>
                <td>{{ heading.floor }}</td>
                <td>{{ heading.line }}</td>
                <td>{{ heading.order_code }}</td>
                <td>{{ heading.po_no }}</td>
                <td>{{ heading.clr_name }}</td>
                <td>{{ heading.clr_qty }}</td>
                <td>{{ heading.per_hour_target }}</td>
            </tbody>
        </table>

        <hr />
        <h5>Hour Table</h5>
        <table class="table table-bordered table-hover table-fixed table-head item-table-head table-quick">
            <thead>
                <tr>
                    <th style="vertical-align: middle;" width="5%">Serial</th>
                    <th style="vertical-align: middle;" width="35%">N<sup>th</sup> Hour</th>
                    <th style="vertical-align: middle;" width="35%">Output</th>
                    <th style="vertical-align: middle;" width="25%">Action</th>
                </tr>
            </thead>
            <tbody>
                <template v-if="hourlyOutputs.length > 0">
                    <template v-for="(hourlyOutput, index) in hourlyOutputs">
                        <hourly-output-table-row :rowData="hourlyOutput" :index="index" :target="heading.per_hour_target"></hourly-output-table-row>
                        <!-- <tr :key="index">
                            <td v-text="index+1"></td>
                            <td v-text="hourlyOutput.nth_hour">
                            </td>
                            <td :class="hourlyOutput.prod_qty >= heading.per_hour_target ? 'text-success-40' : 'text-danger-40'">
                                <input :id="`output_${index}`" type="number" step="any" disabled="disabled" class="form-control" :value="hourlyOutput.prod_qty">
                              
                            </td>
                            <td>
                                <a @click="editHourlyOutput(hourlyOutput, index)" class="btn btn-xs btn-secondary text-white" title="Edit hourly output">
                                    <i class="ace-icon fa fa-pencil bigger-120"></i>
                                </a>
                       
                            </td>
                        </tr> -->
                    </template>
                </template>
                
                <template v-else>
                    <tr>
                        <td colspan="5">
                            <div class="alert bg-white alert-warning" role="alert">
                              <div class="iq-alert-icon">
                                 <i class="ri-alert-fill"></i>
                              </div>
                              <div class="iq-alert-text text-center">No hourly record found</div>
                           </div>
                        </td>
                    </tr>
                </template>
                <template v-if="isLast">
                    <template v-if="displayNewFormRow">
                        <tr>
                            <td>&nbsp;</td>
                            <td></td>
                            <td><input type="number" v-model="newOutputCount" step="any" class="form-control"></td>
                            <td>
                                <a @click="saveRow" href="javascript:void(0)" title="Save" class="btn btn-sm btn-primary">
                                    Save
                                </a>
                                <a href="javascript:void(0)" @click="cancel" title="Cancel" class="btn btn-sm btn-danger">
                                    Cancel
                                </a>
                            </td>

                        </tr>
                    </template>
                    <template v-else>
                        <tr>
                            <td colspan="3">&nbsp;</td>
                            <td>
                                <a class="btn btn-xs btn-primary text-white" title="Add Hourly Output" @click="addRow">
                                    <i class="ace-icon fa fa-plus bigger-120"></i>
                                </a>
                            </td>
                        </tr>
                    </template>
                </template>
            </tbody>
        </table>
    </div>
</template>

<script>
import HourlyOutputTableRow from './HourlyOutputTableRow.vue';

export default {
    name: "HourlyOutputTable",
    props: [ 'hourlyOutputData', 'heading', 'hourlyModalData', 'isLast' ],
    components: { HourlyOutputTableRow },
    data() {
        return {
            displayNewFormRow: false,
            newOutputCount: 0,
            hourlyOutputs: [],
        }
    },
    // created() {
    //     console.log(this.data)
    //     console.log("daily production id: " + this.data.daily_production_id)
    //     console.log("prod date: " + this.data.prod_date);
    // },
    mounted() {
        this.hourlyOutputs = this.hourlyOutputData;
    },
    methods: {
        addRow()
        {
            this.displayNewFormRow = true
        },
        cancel() {
            this.displayNewFormRow = false
        },
        saveRow()
        {
            let dataToBeSent = { ...this.hourlyModalData, prod_qty: this.newOutputCount }
            console.log(dataToBeSent);
            axios.post('/production-tracking/hourly-production-outputs/new', dataToBeSent)
                .then(response => {
                    $.notify(response.data.message, response.data.type);
                    this.hourlyOutputs.push(response.data.data);
                    this.displayNewFormRow = false;
                    this.newOutputCount = 0;
                })
        },
        editHourlyOutput(hourlyOutput, outputIndex) {
            // $("#hourlyOutputEditModal").modal('show');
            // document.getElementById(`output_${outputIndex}`).removeAttribute("disabled");
            // document.getElementById(`editSave_${outputIndex}`).display = 'block';
            // document.getElementById(`editCancel_${outputIndex}`).display = 'block';
            
        },
        // saveEditRow() {},
        // cancelEditRow(outputIndex) {
        //     document.getElementById(`editSave_${outputIndex}`).display = 'none';
        //     document.getElementById(`editCancel_${outputIndex}`).display = 'none';
        // }
    }
}
</script>

<style scoped>
.text-danger-40 {
    color: #e3342f;
}

.text-success-40 {
    color: #31c02c;
}
</style>