<template>
    <div class="card">
        <div class="card-header py-1">
            <h3 class="card-title mb-0">Ledger Statement</h3>
        </div>
        <div class="card-body pb-0">
            <div class="row">
                <div class="col-lg-2">
                    <div class="form-group has-float-label select-search-group">
                        <v-select v-model="filter.unit_ids" multiple :options="units" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose Unit..." @input="getCostCenter"></v-select>
                        <label for="unit"><strong>Unit</strong></label>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group has-float-label select-search-group">
                        <v-select v-model="filter.cost_center" :options="unit_cost_centers" label="name" placeholder="Choose Cost Center..." @input="getSubCostCenter"></v-select>
                        <label><strong>Cost Center</strong></label>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group has-float-label select-search-group">
                        <v-select v-model="filter.sub_cost_center" :options="unit_sub_cost_centers" label="name" placeholder="Choose Sub Cost Center..."></v-select>
                        <label><strong>Sub Cost Center</strong></label>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="form-group has-float-label select-search-group">
                        <v-select
                             v-model="filter.coa_id"
                            :items="coaOptions"
                            item-text="name"
                            item-value="id"
                            label="Select COA"
                            :menu-props="{ maxHeight: '400' }"
                            dense
                        >
                            <template v-slot:selection="{ item }">
                                {{ item.name }} ({{ item.code }})
                            </template>

                            <template v-slot:item="{ item, on, attrs }">
                            <v-list-item
                                v-if="item.header"
                                :key="item.header"
                                class="font-weight-bold"
                            >{{ item.header }}</v-list-item>
                            <v-list-item
                                v-else
                                v-bind="attrs"
                                v-on="on"
                                :key="item.id"
                            >
                                <v-list-item-content>
                                <v-list-item-title>
                                    {{ item.name }} ({{ item.code }})
                                </v-list-item-title>
                                </v-list-item-content>
                            </v-list-item>
                            </template>
                        </v-select>
                        <label><strong>Ledger</strong></label>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="form-group has-float-label select-search-group">
                        <v-select v-model="filter.supplier_id" :options="suppliers" label="name" placeholder="Choose Supplier..."></v-select>
                        <label><strong>Supplier</strong></label>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group has-float-label select-search-group">
                        <input type="date" name="from" id="from" class="form-control">
                        <label><strong>Start Date</strong></label>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group has-float-label select-search-group">
                        <input type="date" name="to" id="to" class="form-control">
                        <label><strong>End Date</strong></label>
                    </div>
                </div>
                <div class="col-lg-5">
                    <button class="btn btn-primary">
                        <i class="fa fa-search"></i>
                    </button>
                    <button class="btn btn-danger">
                        <i class="fa fa-refresh"></i>
                    </button>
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
            suppliers: [],
            groups: [],
            coaOptions: [],
            filter: {
                unit_ids: [],
                cost_center: {},
                sub_cost_center: {},
                coa_id: '',
                supplier_id: ''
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
                this.coaOptions     = Object.values(rsp.data.coas);
                console.log(this.coaOptions);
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