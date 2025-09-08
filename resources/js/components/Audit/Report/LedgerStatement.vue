<template>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">Supplier Ledger Statement</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-2">
                    <div class="form-group has-float-label select-search-group">
                        <v-select v-model="filter.unit_ids" multiple :options="units" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose Unit..." @input="getCostCenter"></v-select>
                        <label for="unit">Unit</label>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group has-float-label select-search-group">
                        <v-select v-model="filter.cost_center" :options="unit_cost_centers" label="name" placeholder="Choose Cost Center..." @input="getSubCostCenter"></v-select>
                        <label>Cost Center</label>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group has-float-label select-search-group">
                        <v-select v-model="filter.sub_cost_center" :options="unit_sub_cost_centers" label="name" placeholder="Choose Sub Cost Center..."></v-select>
                        <label>Sub Cost Center</label>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="form-group has-float-label select-search-group">
                        <v-select v-model="filter.coa_id" :options="coas" label="coa_name" placeholder="Choose Ledger..."></v-select>
                        <label>Ledger</label>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="form-group" id="get_ledger_suppliers">
                        <select class='form-control' name="supplier_id" id='supplier_id'></select>
                        <label class="custom-input-label"><strong>Supplier</strong></label>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group">
                        <input type="date" name="from" id="from" class="form-control">
                        <label for="from" class="custom-input-label"><strong>Start Date</strong></label>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group">
                        <input type="date" name="to" id="to" class="form-control">
                        <label for="to" class="custom-input-label"><strong>End Date</strong></label>
                    </div>
                </div>
                <div class="col-lg-5">
                    
                </div>
            </div>
        </div>
    </div>
</template>
<script>
export default {
    name: "AuditLedgerStatement",
    data() {
        return {
            loader: false,
            units: [],
            cost_centers: [],
            unit_cost_centers: [],
            unit_sub_cost_centers: [],
            groups: [],
            coas: [],
            filter: {
                unit_ids: [],
                cost_center: {},
                sub_cost_center: {},
                coa_id: ''
            }
        }
    },
    created() {
        this.loadAttributes();
    },
    methods: {
        async loadAttributes(){
            await axios.get("/audit/get-attributes")
            .then((rsp) => {
                this.units          = Object.values(rsp.data.units);
                this.coas           = Object.values(rsp.data.coas);
                this.groups         = Object.values(rsp.data.groups);
                this.cost_centers   = Object.values(rsp.data.cost_centers);
            })
            .catch((err) => {
                console.log(err);
            });
        },
        getCostCenter(){
            this.unit_cost_centers= [];
            this.unit_sub_cost_centers = [];

            this.unit_cost_centers = this.cost_centers.filter(item =>
                this.filter.unit_ids.includes(parseInt(item.hr_unit_id))
            );
        },
        getSubCostCenter(){
            this.unit_sub_cost_centers = this.unit_cost_centers.filter(item =>
                this.filter.cost_center.name == 'COMMON' && item.name != 'COMMON'
            );
        }
    }
}
</script>