<template>
    <div>
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title mb-0">Journal Edit#{{ entryInfo.code }}</h3>
            </div>
            <div class="card-body">
                <div class="form-group row">
                    <div class="col-lg-2" v-if="entryInfo.code != entryInfo.number">
                        <label class="custom-form-label">Ref No</label>
                        <input type="text" class="form-control" v-model="fields.number">
                    </div>
                    <div class="col-lg-2">
                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                            <v-select v-model="fields.unit_id" :options="items.units"
                                label="hr_unit_short_name" :reduce="units=>units.hr_unit_id"
                                :id="'unit_id'"></v-select>
                            <label :for="'unit_id'">Unit</label>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <label class="custom-form-label" for="date">Date</label>
                        <input type="date" id="date" v-model="fields.date" class="form-control">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-lg-2">
                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                            <v-select v-model="fields.cost_center_id" :options="items.costCentres"
                                label="name" :reduce="cost_centers=>cost_centers.id"
                                :id="'cost_center'"></v-select>
                            <label :for="'cost_center'">Cost Center</label>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                            <v-select v-model="fields.cost_center_id" :options="items.costCentres"
                                label="name" :reduce="cost_centers=>cost_centers.id"
                                :id="'ledger'"></v-select>
                            <label :for="'ledger'">Ledger</label>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                            <v-select v-model="fields.journal_type"
                                :options="journalTypes" label="key" :reduce="(t) => t.value"
                                placeholder="Select Please..."
                            ></v-select>
                            <label>Type</label>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <label class="custom-form-label" for="date">Amount</label>
                        <input type="number" step="0.01" v-model="fields.amount" class="form-control">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-lg-12">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr class="text-center">
                                    <th>Sl</th>
                                    <th>Cost Centers</th>
                                    <th>Ledger</th>
                                    <th>Supplier/Employee</th>
                                    <th>Debit</th>
                                    <th>Credit</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(entry, i) in entryData" :key="i">
                                    <td class="text-center">{{ i+1 }}</td>
                                    <td>
                                        [{{ entry.cost_centre.code }}] {{ entry.cost_centre.name }}
                                    </td>
                                    <td>[{{ entry.chart_of_account.code }}] {{ entry.chart_of_account.name }}</td>
                                    <td>
                                        <template v-if="entryInfo.supplier_ledger">
                                            <span v-if="parseFloat(entryInfo.supplier_ledger.debit) > 0 && entry.debit_credit == 'D'">
                                                {{ entryInfo.supplier_ledger.supplier.name }}
                                            </span>
                                            <span v-if="parseFloat(entryInfo.supplier_ledger.credit) > 0 && entry.debit_credit == 'C'">
                                                {{ entryInfo.supplier_ledger.supplier.name }}
                                            </span>
                                        </template>
                                    </td>
                                    <td class="text-right">{{ entry.debit_credit == 'D' ? entry.amount : 0 }}</td>
                                    <td class="text-right">{{ entry.debit_credit == 'C' ? entry.amount : 0 }}</td>
                                    <td class="text-center">
                                        <a class="btn btn-primary btn-sm" @click="getEdit(entry)"><i class="fa fa-edit"></i></a>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th class="text-center">Total</th>
                                    <th class="text-right">0</th>
                                    <th class="text-right">0</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-lg-12">
                        <label class="custom-form-label">Narration</label>
                        <textarea class="form-control" v-model="fields.notes"></textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-lg-12 text-right">
                        <button class="btn btn-primary">Submit</button>
                        <button class="btn btn-danger">Cancel</button>
                    </div>
                </div>
            </div>
        </div>        
    </div>
</template>
<script>
export default {
    name: "EntryEdit",
    components: {

    },
    props: ['items'],
    created() {
        
    },
    mounted() {
        this.entryData = this.items.entries.items;
        this.entryInfo = this.items.entries;
        this.fields.unit_id = parseInt(this.entryInfo.unit_id);
        this.fields.code = this.items.entries.code;
        this.fields.number = this.items.entries.number;
        this.fields.date = this.items.entries.date;
        this.fields.notes = this.items.entries.notes;
    },
    data() {
        return {
            base_url: window.location.origin,
            loader: false,
            dialog: false,
            btnDisable: false,
            btnLoader: false,
            entryData: [],
            entryInfo: {},
            journalTypes:[
                {key:'Debit',value:'dr'},
                {key:'Credit',value:'cr'}
            ],
            fields: {
                id          : "",
                unit_id     : "",
                code        : "",
                number      : "",
                debit       : "",
                credit      : "",
                date        : "",
                notes       : "",
                cost_center_id: "",
                journal_type: "",
                amount: 0,
            },            
        }
    },
    computed: {
        
    },
    methods: {
        getEdit(val){
            console.log(val);
            this.fields.cost_center_id = parseFloat(val.cost_centre.id);
            this.fields.journal_type = val.debit_credit == 'D' ? 'dr' : 'cr';
            this.fields.amount = val.amount;
        }
    }
}
</script>
<style scoped>
.custom-form-label{
    position: absolute;
    top: -10px;
    left: 25px;
    background: #FFF;
}
</style>