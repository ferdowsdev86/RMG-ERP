<template>
    <div class="col-md-12">
        <div class="card mb-3" style="margin-bottom: 0;">
            <div class="card-header">
                <h1 class="display-6" style="font-size: 24px; display: inline-block;">ITEM: {{ data.item_name }}</h1>
                <span class="pull-right" @click="toggleOpen" v-if="open">
                    <i class="las la-chevron-circle-up" style="font-size: 30px;"></i>
                </span>
                <span class="pull-right" @click="toggleOpen" v-else>
                    <i class="las la-chevron-circle-down" style="font-size: 30px;"></i>
                </span>
                
                <span class="badge border mr-5 pull-right" style="min-width: 128px; line-height: 29px;">{{ currencyFormat(parseFloat(data.total_duty_amount), 'BDT', 'en-US') }}</span>
                <span class="badge border mr-5 pull-right" style="min-width: 42.84px; line-height: 29px;">{{ parseFloat(data.total_duty_rate).toFixed(2) }}%</span>
            </div>
            <div class="card-body" v-if="open" style="padding-bottom: 0;">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <td class="p-2">
                                <div class="form-group m-0 has-float-label mt-2">
                                    <input type="text" id="dec_unit_price" class="form-control text-right" v-model="data.dec_unit_price" autocomplete="off" required />
                                    <label for="dec_unit_price">Dec Unit Price</label>
                                </div>
                            </td>
                            <td class="p-2">
                                <div class="form-group m-0 has-float-label mt-2">
                                    <input type="text" id="dec_unit_price" class="form-control text-right" v-model="data.ass_unit_price" autocomplete="off" required />
                                    <label for="dec_unit_price">Ass Unit Price</label>
                                </div>
                            </td>
                            <td class="p-2">
                                <div class="form-group m-0 has-float-label mt-2">
                                    <input type="text" id="adjustment" class="form-control text-right" v-model="data.adjustment" autocomplete="off" required />
                                    <label for="adjustment">Adjustment</label>
                                </div>
                            </td>
                            <td class="p-2">
                                <div class="form-group m-0 has-float-label mt-2">
                                    <input type="text" id="ass_value" class="form-control text-right" v-model="data.ass_value" autocomplete="off" required />
                                    <label for="ass_value">Ass Value</label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="p-2">
                                <div class="form-group m-0 has-float-label mt-2">
                                    <input type="text" id="additional_price" class="form-control text-right" v-model="data.additional_price" autocomplete="off" required />
                                    <label for="additional_price">Additional Price</label>
                                </div>
                            </td>
                            <td class="p-2">
                                <div class="form-group m-0 has-float-label mt-2">
                                    <input type="text" id="df_vat" class="form-control text-right" v-model="data.df_vat" autocomplete="off" required />
                                    <label for="df_vat">DF VAT</label>
                                </div>
                            </td>
                            <td class="p-2" colspan="2">
                                <div class="form-group m-0 has-float-label mt-2">
                                    <input type="text" id="item_value" class="form-control text-right" v-model="data.item_value" autocomplete="off" required />
                                    <label for="item_value">Item Value</label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>Item Taxes</th>
                            <th>Tax Base</th>
                            <th>Rate</th>
                            <th>Amount</th>
                        </tr>
                        <tr :key="`${index}_1`">
                            <td>Custom Duty (CD)</td>
                            <td class="text-right">{{ currencyFormat(parseFloat(data.duties[0].base), 'BDT', 'en-US') }}</td>
                            <td>
                                <div class="form-group m-0 has-float-label mt-2">
                                    <input type="number" :id="`rate_${index}_1`" class="form-control text-right" v-model="data.duties[0].rate" @input="performCalculation" autocomplete="off" required />
                                    <label :for="`rate_${index}_1`">Rate</label>
                                </div>
                            </td>
                            <td class="text-right">{{ currencyFormat(parseFloat(data.duties[0].amount), 'BDT', 'en-US') }}</td>
                        </tr>
                        <tr :key="`${index}_2`">
                            <td>Regulatory Duty (RD)</td>
                            <td class="text-right">{{ currencyFormat(parseFloat(data.duties[1].base), 'BDT', 'en-US') }}</td>
                            <td>
                                <div class="form-group m-0 has-float-label mt-2">
                                    <input type="number" :id="`rate_${index}_2`" class="form-control text-right" v-model="data.duties[1].rate" @input="performCalculation" autocomplete="off" required />
                                    <label :for="`rate_${index}_2`">Rate</label>
                                </div>
                            </td>
                            <td class="text-right">{{ currencyFormat(parseFloat(data.duties[1].amount), 'BDT', 'en-US') }}</td>
                        </tr>
                        <tr :key="`${index}_3`">
                            <td>Supplimentory Duty (SD)</td>
                            <td class="text-right">{{ currencyFormat(parseFloat(data.duties[2].base), 'BDT', 'en-US') }}</td>
                            <td>
                                <div class="form-group m-0 has-float-label mt-2">
                                    <input type="number" :id="`rate_${index}_3`" class="form-control text-right" v-model="data.duties[2].rate" @input="performCalculation" autocomplete="off" required />
                                    <label :for="`rate_${index}_3`">Rate</label>
                                </div>
                            </td>
                            <td class="text-right">{{ currencyFormat(parseFloat(data.duties[2].amount), 'BDT', 'en-US') }}</td>
                        </tr>
                        <tr :key="`${index}_4`">
                            <td>Value Added Tax (VAT)</td>
                            <td class="text-right">{{ currencyFormat(parseFloat(data.duties[3].base), 'BDT', 'en-US') }}</td>
                            <td>
                                <div class="form-group m-0 has-float-label mt-2">
                                    <input type="number" :id="`rate_${index}_4`" class="form-control text-right" v-model="data.duties[3].rate" @input="performCalculation" autocomplete="off" required />
                                    <label :for="`rate_${index}_4`">Rate</label>
                                </div>
                            </td>
                            <td class="text-right">{{ currencyFormat(parseFloat(data.duties[3].amount), 'BDT', 'en-US') }}</td>
                        </tr>
                        <tr :key="`${index}_5`">
                            <td>Advance Income Tax (AIT)</td>
                            <td class="text-right">{{ currencyFormat(parseFloat(data.duties[4].base), 'BDT', 'en-US') }}</td>
                            <td>
                                <div class="form-group m-0 has-float-label mt-2">
                                    <input type="number" :id="`rate_${index}_5`" class="form-control text-right" v-model="data.duties[4].rate" @input="performCalculation" autocomplete="off" required />
                                    <label :for="`rate_${index}_5`">Rate</label>
                                </div>
                            </td>
                            <td class="text-right">{{ currencyFormat(parseFloat(data.duties[4].amount), 'BDT', 'en-US') }}</td>
                        </tr>
                        <tr :key="`${index}_6`">
                            <td>Advance Tax (AT)</td>
                            <td class="text-right">{{ currencyFormat(parseFloat(data.duties[5].base), 'BDT', 'en-US') }}</td>
                            <td>
                                <div class="form-group m-0 has-float-label mt-2">
                                    <input type="number" :id="`rate_${index}_6`" class="form-control text-right" v-model="data.duties[5].rate" @input="performCalculation" autocomplete="off" required />
                                    <label :for="`rate_${index}_6`">Rate</label>
                                </div>
                            </td>
                            <td class="text-right">{{ currencyFormat(parseFloat(data.duties[5].amount), 'BDT', 'en-US') }}</td>
                        </tr>
                        <tr :key="`${index}_7`">
                            <td>Advance Tax (ATV)</td>
                            <td class="text-right">{{ currencyFormat(parseFloat(data.duties[6].base), 'BDT', 'en-US') }}</td>
                            <td>
                                <div class="form-group m-0 has-float-label mt-2">
                                    <input type="number" :id="`rate_${index}_7`" class="form-control text-right" v-model="data.duties[6].rate" @input="performCalculation" autocomplete="off" required />
                                    <label :for="`rate_${index}_7`">Rate</label>
                                </div>
                            </td>
                            <td class="text-right">{{ currencyFormat(parseFloat(data.duties[6].amount), 'BDT', 'en-US') }}</td>
                        </tr>
                        <tr>
                            <th>Total Item Taxes</th>
                            <td>&nbsp;</td>
                            <td class="text-right">{{ parseFloat(data.total_duty_rate).toFixed(2) }}%</td>
                            <td class="text-right">{{ currencyFormat(parseFloat(data.total_duty_amount), 'BDT', 'en-US') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- <table class="table table-bordered">
            <tr>
                <th colspan="4">
                    ITEM: {{ data.item_name }}
                    <span class="pull-right" @click="toggleOpen" v-if="open">
                        <i class="las la-chevron-circle-up" style="font-size: 30px;"></i>
                    </span>
                    <span class="pull-right" @click="toggleOpen" v-else>
                        <i class="las la-chevron-circle-down" style="font-size: 30px;"></i>
                    </span>
                    
                    <span class="badge border mr-5 pull-right" style="min-width: 128px; line-height: 29px;">{{ currencyFormat(parseFloat(data.total_duty_amount), 'BDT', 'en-US') }}</span>
                    <span class="badge border mr-5 pull-right" style="min-width: 42.84px; line-height: 29px;">{{ parseFloat(data.total_duty_rate).toFixed(2) }}%</span>
                </th>
            </tr>
            <template v-if="this.open">
                <tr>
                    <td class="p-2">
                        <div class="form-group m-0 has-float-label mt-2">
                            <input type="text" id="dec_unit_price" class="form-control text-right" v-model="data.dec_unit_price" autocomplete="off" required />
                            <label for="dec_unit_price">Dec Unit Price</label>
                        </div>
                    </td>
                    <td class="p-2">
                        <div class="form-group m-0 has-float-label mt-2">
                            <input type="text" id="dec_unit_price" class="form-control text-right" v-model="data.ass_unit_price" autocomplete="off" required />
                            <label for="dec_unit_price">Ass Unit Price</label>
                        </div>
                    </td>
                    <td class="p-2">
                        <div class="form-group m-0 has-float-label mt-2">
                            <input type="text" id="adjustment" class="form-control text-right" v-model="data.adjustment" autocomplete="off" required />
                            <label for="adjustment">Adjustment</label>
                        </div>
                    </td>
                    <td class="p-2">
                        <div class="form-group m-0 has-float-label mt-2">
                            <input type="text" id="ass_value" class="form-control text-right" v-model="data.ass_value" autocomplete="off" required />
                            <label for="ass_value">Ass Value</label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <th>Item Taxes</th>
                    <th>Tax Base</th>
                    <th>Rate</th>
                    <th>Amount</th>
                </tr>
                <tr :key="`${index}_1`">
                    <td>Custom Duty (CD)</td>
                    <td class="text-right">{{ currencyFormat(parseFloat(data.duties[0].base), 'BDT', 'en-US') }}</td>
                    <td>
                        <div class="form-group m-0 has-float-label mt-2">
                            <input type="number" :id="`rate_${index}_1`" class="form-control text-right" v-model="data.duties[0].rate" @input="performCalculation" autocomplete="off" required />
                            <label :for="`rate_${index}_1`">Rate</label>
                        </div>
                    </td>
                    <td class="text-right">{{ currencyFormat(parseFloat(data.duties[0].amount), 'BDT', 'en-US') }}</td>
                </tr>
                <tr :key="`${index}_2`">
                    <td>Regulatory Duty (RD)</td>
                    <td class="text-right">{{ currencyFormat(parseFloat(data.duties[1].base), 'BDT', 'en-US') }}</td>
                    <td>
                        <div class="form-group m-0 has-float-label mt-2">
                            <input type="number" :id="`rate_${index}_2`" class="form-control text-right" v-model="data.duties[1].rate" @input="performCalculation" autocomplete="off" required />
                            <label :for="`rate_${index}_2`">Rate</label>
                        </div>
                    </td>
                    <td class="text-right">{{ currencyFormat(parseFloat(data.duties[1].amount), 'BDT', 'en-US') }}</td>
                </tr>
                <tr :key="`${index}_3`">
                    <td>Supplimentory Duty (SD)</td>
                    <td class="text-right">{{ currencyFormat(parseFloat(data.duties[2].base), 'BDT', 'en-US') }}</td>
                    <td>
                        <div class="form-group m-0 has-float-label mt-2">
                            <input type="number" :id="`rate_${index}_3`" class="form-control text-right" v-model="data.duties[2].rate" @input="performCalculation" autocomplete="off" required />
                            <label :for="`rate_${index}_3`">Rate</label>
                        </div>
                    </td>
                    <td class="text-right">{{ currencyFormat(parseFloat(data.duties[2].amount), 'BDT', 'en-US') }}</td>
                </tr>
                <tr :key="`${index}_4`">
                    <td>Value Added Tax (VAT)</td>
                    <td class="text-right">{{ currencyFormat(parseFloat(data.duties[3].base), 'BDT', 'en-US') }}</td>
                    <td>
                        <div class="form-group m-0 has-float-label mt-2">
                            <input type="number" :id="`rate_${index}_4`" class="form-control text-right" v-model="data.duties[3].rate" @input="performCalculation" autocomplete="off" required />
                            <label :for="`rate_${index}_4`">Rate</label>
                        </div>
                    </td>
                    <td class="text-right">{{ currencyFormat(parseFloat(data.duties[3].amount), 'BDT', 'en-US') }}</td>
                </tr>
                <tr :key="`${index}_5`">
                    <td>Advance Income Tax (AIT)</td>
                    <td class="text-right">{{ currencyFormat(parseFloat(data.duties[4].base), 'BDT', 'en-US') }}</td>
                    <td>
                        <div class="form-group m-0 has-float-label mt-2">
                            <input type="number" :id="`rate_${index}_5`" class="form-control text-right" v-model="data.duties[4].rate" @input="performCalculation" autocomplete="off" required />
                            <label :for="`rate_${index}_5`">Rate</label>
                        </div>
                    </td>
                    <td class="text-right">{{ currencyFormat(parseFloat(data.duties[4].amount), 'BDT', 'en-US') }}</td>
                </tr>
                <tr :key="`${index}_6`">
                    <td>Advance Tax (AT)</td>
                    <td class="text-right">{{ currencyFormat(parseFloat(data.duties[5].base), 'BDT', 'en-US') }}</td>
                    <td>
                        <div class="form-group m-0 has-float-label mt-2">
                            <input type="number" :id="`rate_${index}_6`" class="form-control text-right" v-model="data.duties[5].rate" @input="performCalculation" autocomplete="off" required />
                            <label :for="`rate_${index}_6`">Rate</label>
                        </div>
                    </td>
                    <td class="text-right">{{ currencyFormat(parseFloat(data.duties[5].amount), 'BDT', 'en-US') }}</td>
                </tr>
                <tr :key="`${index}_7`">
                    <td>Advance Tax (ATV)</td>
                    <td class="text-right">{{ currencyFormat(parseFloat(data.duties[6].base), 'BDT', 'en-US') }}</td>
                    <td>
                        <div class="form-group m-0 has-float-label mt-2">
                            <input type="number" :id="`rate_${index}_7`" class="form-control text-right" v-model="data.duties[6].rate" @input="performCalculation" autocomplete="off" required />
                            <label :for="`rate_${index}_7`">Rate</label>
                        </div>
                    </td>
                    <td class="text-right">{{ currencyFormat(parseFloat(data.duties[6].amount), 'BDT', 'en-US') }}</td>
                </tr>
                <tr>
                    <th>Total Item Taxes</th>
                    <td>&nbsp;</td>
                    <td class="text-right">{{ parseFloat(data.total_duty_rate).toFixed(2) }}%</td>
                    <td class="text-right">{{ currencyFormat(parseFloat(data.total_duty_amount), 'BDT', 'en-US') }}</td>
                </tr>
            </template>
            
        </table> -->
    </div>
</template>

<script>
import { parse } from 'dotenv';

    export default {
        name: 'BillOfEntryItemDutyTable',
        props: { data: Object, index: Number },

        data() {
            return {
                open: false,
            }
        },

        mounted() {
            // Perform Calculation
            this.performCalculation();
        },
        methods: {
            toggleOpen() {
                this.open = !this.open
            },
            performCalculation()
            {
                // perform calculation
                this.data.duties[0].base = parseFloat(this.data.ass_value);
                this.data.duties[0].amount = (this.data.duties[0].base / 100) * parseFloat(this.data.duties[0].rate);
                console.log(this.data.duties[0].base, this.data.duties[0].rate);

                this.data.duties[1].base = parseFloat(this.data.ass_value);
                this.data.duties[1].amount = (this.data.duties[1].base / 100) * parseFloat(this.data.duties[1].rate);

                this.data.duties[2].base = parseFloat(this.data.ass_value) + this.data.duties[0].amount + this.data.duties[1].amount
                this.data.duties[2].amount = (this.data.duties[2].base / 100) * parseFloat(this.data.duties[2].rate);

                this.data.duties[3].base = parseFloat(this.data.ass_value) + this.data.duties[0].amount + this.data.duties[1].amount + this.data.duties[2].amount
                this.data.duties[3].amount = (this.data.duties[3].base / 100) * parseFloat(this.data.duties[3].rate);

                this.data.duties[4].base = parseFloat(this.data.ass_value);
                this.data.duties[4].amount = (this.data.duties[4].base / 100) * parseFloat(this.data.duties[4].rate);
                
                this.data.duties[5].base = parseFloat(this.data.ass_value) + this.data.duties[0].amount + this.data.duties[1].amount + this.data.duties[2].amount
                this.data.duties[5].amount = (this.data.duties[5].base / 100) * parseFloat(this.data.duties[5].rate);

                this.data.duties[6].base = (parseFloat(this.data.ass_value) + this.data.duties[0].amount + this.data.duties[1].amount + this.data.duties[2].amount) * 1.3334
                this.data.duties[6].amount = (this.data.duties[6].base / 100) * parseFloat(this.data.duties[6].rate);

                //DF VAT
                // this.data.duties[7].base = parseFloat(this.data.df_vat);
                // this.data.duties[7].amount = parseFloat(this.data.df_vat);
                console.log(this.data.df_vat);
                this.data.total_duty_amount = this.data.duties[0].amount + this.data.duties[1].amount + this.data.duties[2].amount + this.data.duties[3].amount + this.data.duties[4].amount + this.data.duties[5].amount + this.data.duties[6].amount + parseFloat(this.data.df_vat)

                this.data.total_duty_rate = (this.data.total_duty_amount) / parseFloat(this.data.ass_value) * 100
            }
        }
    }
</script>

<style>
    .card-body {
        padding: 0;
    }
</style>