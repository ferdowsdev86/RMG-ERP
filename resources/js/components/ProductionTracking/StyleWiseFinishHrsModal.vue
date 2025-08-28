<template>
    <div>
        <div class="modal fade show" tabindex="-1" aria-modal="true" role="dialog" style="display: block; background-color: #00000090;">
            <div class="modal-dialog modal-dialog-scrollable" style="background-color: white;">
                <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Hourly Production</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered" style="font-size: 22px;">
                        <thead>
                            <tr>
                                <th style="font-size: 22px;">Style</th>
                                <td style="font-size: 22px;" :colspan="data.data.length">: {{ data.style_data?.values?.e_stl_no ?? '-' }}</td>
                            </tr>
                            <!-- <tr>
                                <th style="font-size: 22px;">PO</th>
                                <td style="font-size: 22px;">: {{ data.style_data?.values?.e_po_no ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th style="font-size: 22px;">Color</th>
                                <td style="font-size: 22px;">: {{ data.style_data?.values?.e_clr_name ?? '-' }}</td>
                            </tr> -->
                            <tr>
                                <th>&nbsp;</th>
                                <template v-for="(shiftProd, k) in data.data">
                                    <th class="text-center" :key="k">{{ shiftProd.shift == 1 ? 'Day' : 'Night' }}</th>
                                </template>
                            </tr>
                            
<!--                             
                            <tr v-if="data.data.length == 2">
                                <th>&nbsp;</th>
                                <th class="text-center">Day</th>
                                <th class="text-center">Night</th>
                            </tr>
                            <tr v-else>
                                <th>&nbsp;</th>
                                <th class="text-center">{{ data.data[0].shift == 1 ? 'Day' : 'Night' }}</th>
                            </tr> -->
                        </thead>
                        <tbody>
                            <tr v-for="n in 18" :key="'v' + n">
                                <th style="font-size: 22px;">{{ n }}{{ n == 1 ? 'st' : n == 2 ? 'nd' : n == 3 ? 'rd' : 'th' }}</th>
                                <template v-for="(shiftProd, k) in data.data">
                                    <td style="font-size: 22px;" :key="k">
                                        <input
                                            style="font-size: 22px;"
                                            type="number"
                                            class="form-control form-control-sm"
                                            v-model="data.data[k].hourly_prod_data[n-1].prod_qty"
                                            :placeholder="`${n} hour qty`"
                                            />
                                    </td>
                                </template>
                                <!-- <td style="font-size: 22px;" v-if="data.data[0].shift == '1'">
                                    <input
                                        style="font-size: 22px;"
                                        type="number"
                                        class="form-control form-control-sm"
                                        v-model="data.data[0].hourly_prod_data[n-1].prod_qty"
                                        :placeholder="`${n} hour qty`"
                                        />
                                </td>
                                <td style="font-size: 22px;" v-if="data.data[0].shift == '2'">
                                    <input
                                        style="font-size: 22px;"
                                        type="number"
                                        class="form-control form-control-sm"
                                        v-model="data.data[1].hourly_prod_data[n-1].prod_qty"
                                        :placeholder="`${n} hour qty`"
                                        />
                                </td> -->
                            </tr>
                        </tbody>
                    </table>

                    <!-- <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Unit</th>
                                <td>: -</td>
                                <th>Prod Date</th>
                                <td colspan="2">: {{ data.data.date }}</td>
                            </tr>
                            <tr>
                                <th>Style</th>
                                <td colspan="2">: {{ data.style_data.values.e_stl_no }}</td>
                                <th>Order</th>
                                <td colspan="2">: {{ data.style_data.values.e_order_code }}</td>
                            </tr>
                            <tr>
                                <th>PO</th>
                                <td colspan="2">: {{ data.style_data.values.e_po_no }}</td>
                                <th>Color</th>
                                <td colspan="2">: {{ data.style_data.values.e_clr_name }}</td>
                            </tr>
                            <tr>
                                <th>Prod. Qty</th>
                                <td colspan="2">: {{ data.data.daily_prod_qty }}</td>
                                <th>Color</th>
                                <td colspan="2">: {{ data.style_data.values.clr_qty }}</td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th>1st</th>
                                <th>2nd</th>
                                <th>3rd</th>
                                <th>4th</th>
                                <th>5th</th>
                                <th>6th</th>
                                <th>7th</th>
                                <th>8th</th>
                                <th>9th</th>
                                <th>10th</th>
                                <th>11th</th>
                                <th>12th</th>
                            </tr>
                            <tr>
                                <td :data-hourly-prod-id="_data.hourly_prod_id" v-for="(_data, dk) in data.data.hourly_prod_data" :key="dk">{{ _data.prod_qty }}</td>
                            </tr>
                        </tbody>
                    </table> -->
                </div>
                <div class="modal-footer" style="position: relative;">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" @click="$emit('closeModal')">Close</button>
                    <button type="button" class="btn btn-success" @click="saveHourlyProduction">
                        <i v-if="saving" class="las la-spinner la-spin"></i>
                        Save Changes
                    </button>
                </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { data } from 'jquery';

export default {
    'name': 'StyleWiseFinishHrsModal',
    props: ['data'],
    data() {
        return {
            hourlyInputs: {},
            saving: false,
        }
    },

    mounted() {
        this.prefillHourlyInputs();
        this.saving = false;
    },
    methods: {
    prefillHourlyInputs() {
        // Prefill from existing data
        for (let i = 1; i <= 18; i++) {
        const hourData = this.data.data[0].hourly_prod_data.find(h => parseInt(h.nth_hour) === i);
        this.hourlyInputs[i] = hourData?.prod_qty ?? '';
        }
    },
    async saveHourlyProduction() {
        try {
        const payload = {
            date: this.data.date,
            unit_id: this.data.unit,
            clr_qty: this.data.style_data?.values?.clr_qty,
            clr_id: this.data.style_data?.values?.clr_id, // or adapt as needed
            po_id: this.data.style_data?.values?.po_id, // or adapt as needed
            order_id: this.data.style_data?.values?.order_id, // or adapt as needed
            stl_id: this.data.style_data?.values?.stl_id, // or adapt as needed
            e_clr_name: this.data.style_data?.values?.e_clr_name, // or adapt as needed
            e_po_no: this.data.style_data?.values?.e_po_no, // or adapt as needed
            e_order_code: this.data.style_data?.values?.e_order_code, // or adapt as needed
            e_stl_no: this.data.style_data?.values?.e_stl_no, // or adapt as needed
            line_id: this.data.style_data.values.hr_line_id,
            floor_id: this.data.style_data.values.hr_line_floor_id,
            // hourly_prod_data: this.data.data.hourly_prod_data,
            data: this.data.data,
            opr_id: this.data.opr_id,
            with_color: this.data.with_color,
            os_order_id: this.data.style_data.values.os_order_id
        };

        this.saving = true;
        const response = await axios.post('/production-tracking/sws-finish-hourly-productions', payload);
        if (response.data.type === 'success') {
            this.$emit('saveSuccess', response.data.data);
            $.notify('Hourly production saved successfully', 'success');
        } else {
            $.notify(response.data.message || 'Something went wrong', 'error');
        }
        } catch (error) {
            console.error(error);
            $.notify('Failed to save hourly production', 'error');
        }
    }
    }

}
</script>