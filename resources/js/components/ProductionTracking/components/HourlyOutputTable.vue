<template>
    <div style="margin-top: 0px;">
        <div class="headline">
            <div class="row">
                <div class="col-sm-3" style="width: 25%; float: left;"></div>
                <div class="col-sm-6" style="width: 50%; float: left;">
                    <h4 style="margin: 4px 10px; font-weight: bold; text-align: center; text-transform: capitalize;">Hourly Output <br /></h4>
                    <h5 style="text-align: center; margin: 4px 10px; font-weight: 500;">
                        Hourly '{{ heading.operation }}'' Operation Output for "{{ heading.unit }}" <br />
                        Current System Date : {{ heading.current_date }} | Production Date : {{ heading.production_date }}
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
        <div class="hourly-table">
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
                            <hourly-output-table-row :rowData="hourlyOutput" :index="index" :target="heading.per_hour_target" @update-total="updateTotal"></hourly-output-table-row>
                        </template>
                        <!-- <tr>
                            <td colspan="2" class="text-right">Total</td>
                            <td style="padding: 0.375rem 1.5rem;">{{ daily_production_out_total }}</td>
                        </tr> -->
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
                  
                    <template v-if="displayNewFormRow">
                        <tr>
                            <td>&nbsp;</td>
                            <td>
                                <input type="number" v-model="hour" step="any" class="form-control">
                            </td>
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
                            <td colspan="2" class="text-right">Total</td>
                            <td style="padding: 0.375rem 1.5rem;">{{ daily_production_out_total }}</td>
                            <td>
                                <a class="btn btn-xs btn-primary text-white" title="Add Hourly Output" @click="addRow">
                                    <i class="ace-icon fa fa-plus bigger-120"></i>
                                </a>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script>
import HourlyOutputTableRow from './HourlyOutputTableRow.vue';

export default {
    name: "HourlyOutputTable",
    props: [ 'hourlyOutputData', 'heading', 'hourlyModalData', 'hourOutputTotal' ],
    components: { HourlyOutputTableRow },
    data() {
        return {
            displayNewFormRow: false,
            newOutputCount: 0,
            hourlyOutputs: [],
            // hours: [],
            hour: 1,
            daily_production_out_total: this.hourOutputTotal
        }
    },
    // created() {
    //     console.log(this.data)
    //     console.log("daily production id: " + this.data.daily_production_id)
    //     console.log("prod date: " + this.data.prod_date);
    // },
    mounted() {
        // console.log(this.hourlyOutputData)
        // console.log(this.heading)
        // console.log(this.hourlyModalData)
        // console.log(this.isLast)

        this.hourlyOutputs = this.hourlyOutputData;
        // console.log('out');
        // console.log(this.hourlyOutputs);
        let currentHrs = moment().format('kk');
        let substructWith = 7;
        let selectedValue = currentHrs - substructWith;
        this.hour = selectedValue;
        // console.log(selectedValue);
        // this.hours = [];
        // for (let i = 1; i <= 14; i++) {
        //     let obj = {"value": i, "name": i};
        //     this.hours.push(obj);
        // } 
        this.checkTotal();
    },
    methods: {
        updateTotal(total) {
            console.log(total);
            this.daily_production_out_total = total;
        },
        addRow()
        {
            this.displayNewFormRow = true;
        },
        cancel() {
            this.newOutputCount = 0;
            this.displayNewFormRow = false;
        },
        saveRow()
        {
            if (parseInt(this.hour) > 23) {
                $.notify("The hour value can not be greater than 23", 'error');

                return ;
            }
            let dataToBeSent = { ...this.hourlyModalData, prod_qty: this.newOutputCount, nth_hour: this.hour }
            
            axios.post('/production-tracking/hourly-production-outputs/new', dataToBeSent)
                .then(response => {
                    $.notify(response.data.message, response.data.type);
                    if (response.data.prev_data) {
                        let prev_data = response.data.prev_data;

                        prev_data.forEach((data, index) => {
                            this.hourlyOutputs.push(data);
                        });

                    }
                    this.hourlyOutputs.push(response.data.data.hourly_data);
                    this.daily_production_out_total = response.data.data.daily_data.prod_qty;
                    this.displayNewFormRow = false;
                    this.newOutputCount = 0;
                })
                .catch((error) => {
                    if (error && error.response && error.response.status == 422) {
                        if (error.response.data.errors.nth_hour) {
                            $.notify(error.response.data.errors.nth_hour[0], 'error');
                        }
                        if (error.response.data.errors.prod_qty) {
                            $.notify(error.response.data.errors.prod_qty[0], 'error');
                        }
                    }
                    if (error && error.response && error.response.status == 400) {
                        $.notify(error.response.data.message, error.response.data.error);
                    }
                    if (error && error.response && error.response.status == 500) {
                        $.notify(error.response.data.message, error.response.data.error);
                    }
                })
        },
        checkTotal() {
            // console.log("checking start");
            let hourlyTotal = this.hourlyOutputs.reduce((a, b) => a + parseFloat(b.prod_qty), 0);
            let dailyTotal = parseFloat(this.daily_production_out_total);

            if (dailyTotal != hourlyTotal) {
                this.daily_production_out_total = hourlyTotal
                $.notify("Daily production quantity and total hourly production quantity mismatch. Please contact with ERP Dev team.");
                // $.notify("Something went wrong! Please try again.$$$", "error");
            }
            // console.log("checking end");
        }
    }
}
</script>

<style scoped>
.text-danger-40 {
    color: #e3342f;
}
.hourly-table{
    height:250px;
    overflow:auto;
}
.text-success-40 {
    color: #31c02c;
}
</style>