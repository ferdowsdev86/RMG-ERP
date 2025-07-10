<template>
    <div>
        <div class="panel panel-info border-panel">
            <div class="panel-body">
                <div class="row">
                    <div class="col-sm-2 pr-0 pb-0">
                        <div class="form-group has-float-label has-required">
                            <v-select v-model="fields.unit_id" :options="unitList" label="hr_unit_short_name"
                                :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="unit"></v-select>
                            <label for="unit">Unit</label>
                        </div>
                    </div>

                    <div class="col-sm-1 pb-0">
                        <button type="button" class="btn btn-outline-success btn-sm" @click="getClaimedRolls"
                            :disabled="disableGetRollBtn"><i class="las la-search"></i></button>
                    </div>

                    <div class="col-sm-8 pb-0">
                    </div>

                    <div class="col-sm-1 pb-0">
                        <button type="button" class="btn btn-outline-success btn-sm pull-right" @click="download"
                            :disabled="disableGetRollBtn"><i class="las la-file-excel"></i></button>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-12">
                        <table data-v-34078e9d="" id="app-table" class="table table-striped table-hover table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center table-title">Serial</th>
                                    <th>
                                        <input type="text" class="form-control" v-model="fields.search.roll_no"
                                            @keyup.enter="getClaimedRolls" placeholder="Roll" />
                                    </th>
                                    <th class="text-center table-title">Supplier Roll</th>
                                    <th class="text-center table-title">Inv.Yds</th>
                                    <th>
                                        <input type="text" class="form-control" v-model="fields.search.challan_no"
                                            @keyup.enter="getClaimedRolls" placeholder="Challan No" />
                                    </th>
                                    <th class="text-center table-title">Gate IN Code</th>
                                    <th>
                                        <input type="text" class="form-control" v-model="fields.search.package"
                                            @keyup.enter="getClaimedRolls" placeholder="Package" />
                                    </th>
                                    <th class="text-center table-title">Claimed By</th>
                                    <th class="text-center table-title">Claimed At</th>
                                    <th class="text-center table-title">Claimed Source</th>
                                    <th class="text-center table-title" v-if="canAny(['Claim Roll Return'])">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="tableLoader">
                                    <tr>
                                        <td colspan="10" class="text-center"><i
                                                class="fa fa-spinner fa-spin text-primary fa-2x"></i></td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <template v-if="tableData.length > 0">
                                        <tr v-for="(x, k) in tableData" :key="k">
                                            <td class="text-center">{{ meta.current_page * meta.per_page - meta.per_page
                                                + k
                                                + 1 }}</td>
                                            <td class="text-center">{{ x.roll_no }}</td>
                                            <td class="text-center">{{ x.roll.sup_roll_no }}</td>
                                            <td class="text-center">{{ x.roll.inv_yds }}</td>
                                            <td class="text-center">{{ x.challan_no }}</td>
                                            <td class="text-center">{{ x.gate_in_code }}</td>
                                            <td class="text-center">{{ x.gate_in.package }}</td>
                                            <td class="text-center">{{ x.acted_by }}</td>
                                            <td class="text-center">{{ x.acted_at_formatted }}</td>
                                            <td class="text-center" style="text-transform: uppercase;">{{ x.source }}
                                            </td>
                                            <td v-if="canAny(['Claim Roll Return'])">
                                                <button type="button" class="btn btn-sm btn-warning"
                                                    @click="returnFromClaim(x.roll_no)"><i class="las la-undo-alt"></i>
                                                    Return</button>
                                            </td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <template v-if="tableData.length > 0">
                                            <tr v-for="(x, k) in tableData" :key="k">
                                                <td class="text-center">{{ meta.current_page * meta.per_page -
                                                    meta.per_page
                                                    + k
                                                    + 1 }}</td>
                                                <td class="text-center">{{ x.roll_no }}</td>
                                                <td class="text-center">{{ x.roll.sup_roll_no }}</td>
                                                <td class="text-center">{{ x.roll.inv_yds }}</td>
                                                <td class="text-center">{{ x.challan_no }}</td>
                                                <td class="text-center">{{ x.gate_in_code }}</td>
                                                <td class="text-center">{{ x.gate_in.package }}</td>
                                                <td class="text-center">{{ x.acted_by }}</td>
                                                <td class="text-center">{{ x.acted_at_formatted }}</td>
                                                <td class="text-center" style="text-transform: uppercase;">{{ x.source
                                                    }}
                                                </td>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td colspan="10" class="text-center">No Record Found!</td>
                                            </tr>
                                        </template>
                                    </template>
                                </template>
                            </tbody>
                        </table>

                        <pagination v-model="page" :records="meta.total" :per-page="meta.per_page"
                            @paginate="getClaimedRolls" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import Pagination from 'vue-pagination-2';
import { http } from '@/http';

export default {
    name: "CLAIMED_ROLLS",
    components: { Pagination },
    data() {
        return {
            disableGetRollBtn: false,
            disableSaveBtn: false,
            fields: {
                unit_id: null,
                search: {
                    roll_no: null,
                    challan_no: null,
                    package: null,
                }
            },
            tableData: [],
            links: {},
            meta: {
                per_page: 10,
                total: 0,
                current_page: 0
            },
            page: 1,
            tableLoader: false,
        };
    },
    props: ['attributes'],
    mounted() {
    },
    created() {
        this.unitList = this.attributes.unitList;
        this.fields.unit_id = this.attributes.unit_id;
    },
    methods: {
        download() {
            window.open(`${window.location.href}?unit_id=${this.fields.unit_id}&action=download&format=excel`, '_blank');
        },
        getClaimedRolls() {
            this.tableLoader = true;
            http.get('/store_inventory/claimed-rolls', { params: { ...this.fields, ...{ 'page': this.page } } })
                .then(res => {
                    this.tableLoader = false;
                    // console.log(res.data.data, res.data.links, res.data.meta)
                    this.tableData = Object.values(res.data.data);
                    this.links = res.data.links;
                    this.meta = res.data.meta;
                })
                .catch(err => { })
        },
        async returnFromClaim(rollNo) {
            if (confirm("Are you sure you want to return \"" + rollNo + "\" roll from claim")) {
                await http.patch(`/store_inventory/claimed-rolls/${rollNo}/return`)
                    .then(res => {
                        if (res.status == 200) {
                            let idx = this.tableData.findIndex(roll => roll.roll_no == rollNo)

                            if (idx !== -1) {
                                this.tableData.splice(idx, 1);  // Properly remove element from array
                            }

                            $.notify("Return from claimed list successful!", "success");

                            this.getClaimedRolls()
                        }
                    })
            }
        },
    }
};
</script>
<style scoped>
.panel {
    margin-bottom: 5px;
    margin-top: 5px;
}

.fixed_making {
    height: calc(60vh);
    overflow: auto;
}

.form-group {
    margin-bottom: 5px;
}

.type-active {
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
}

.top_fixed_area td {
    background: #e5e5e5;
    position: sticky;
    top: 28px;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
    z-index: 1;
}

.table-fiexed-section thead tr th {
    background: #ceebee;
    position: -webkit-sticky;
    position: sticky;
    top: -2px;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
    z-index: 5;
}

.table-fiexed-section.table th {
    padding: 7px 5px;
    padding-bottom: 2px;
}

.pa-5 {
    padding: 5px !important;
}

.pa-7 {
    padding: 7px !important;
}

.v-select-list {
    max-height: 300px;
    overflow-y: auto;
}

.v-select-list {
    z-index: 9999;
}

/* General modal styling */
.filter-modal {
    position: absolute;
    background-color: white;
    border: 1px solid #ccc;
    padding: 20px;
    width: 250px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    z-index: 1000;
    border-radius: 4px;
}

.filter-modal-content {
    display: flex;
    flex-direction: column;
}

.search-container {
    margin-bottom: 10px;
}

.search-input {
    width: 100%;
    padding: 6px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.filter-option {
    margin-bottom: 10px;
    display: flex;
    align-items: center;
}

.filter-option input {
    margin-right: 10px;
}

.select-all {
    margin-bottom: 10px;
}

.filter-action-buttons {
    display: flex;
    justify-content: space-between;
    margin-top: 15px;
}

.filter-option label {
    margin-bottom: 0px;
}
</style>
