<template>
    <div>
        <div class="panel">
            <div class="panel-body pb-0">
                <div class="row">
                    <div class="col-sm-12" style="width: 50%; float: left">
                        <h4 style="
                                margin: 4px 10px;
                                font-weight: bold;
                                text-align: center;
                                text-transform: capitalize;
                            ">
                            Sub Store Requisition
                        </h4>
                    </div>
                </div>
                <div class="row">
                    <!-- Left Side Start:: Search Input Fileds -->
                    <div class="col-sm-4">
                        <div class="form-group has-float-label has-required select-search-group">
                            <v-select v-model="fields.unit_id" label="hr_unit_short_name"
                                :reduce="unit => unit.hr_unit_id" :filterable="false"
                                :options="attributes.units" id="unit"
                                @input="getAvailableLine()"
                                placeholder="Type to search unit ...">
                            </v-select>
                            <label for="unit"> Unit</label>
                        </div>

                    </div>
                    <div class="col-sm-2" v-show="false">
                        <div class="form-group has-float-label has-required select-search-group">
                            <v-select v-model="fields.opr_id" label="opr_name" :reduce="opr => opr.opr_id"
                                :filterable="false" :options="data.operations"
                                @input="getAvailableLine()"
                                id="operation-type" placeholder="Type to search operation ...">
                            </v-select>
                            <label for="operation-type"> Operation Type</label>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group has-float-label has-required">
                            <input type="date" v-model="fields.production_date"
                                @input="getAvailableLine()"
                                class="form-control" id="incentive-date" required>
                            <label for="incentive-date">Production Date</label>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group has-float-label has-required">
                            <v-select v-model="fields.line_id" label="hr_line_name" :reduce="line => line.hr_line_id"
                                :filterable="false" :options="data.lines"
                                id="line" placeholder="Type to search operation ...">
                            </v-select>
                            <label for="line"> Line</label>
                        </div>
                    </div>
                    <div class="col-sm-1">
                        <button
                                type="button"
                                class="btn btn-success"
                                @click="getRequisitionables()"
                            >
                                <i class="fa fa-search"></i> Generate
                            </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="report-section" id="report-section-container">
            <template v-if="showReqitionables">
                <Requisitionables v-if="showReqitionables" :data="data.requisitionables" @save="save" />
            </template>
            <template v-else>
                <div v-if="loading" class="animationLoading" style="width: 100%;">
                    <div id="container-loader">
                        <div id="one"></div>
                        <div id="two"></div>
                        <div id="three"></div>
                    </div>
                    <div id="four"></div>
                    <div id="five"></div>
                    <div id="six"></div>
                    <div id="seven"></div>
                </div>
            </template>
        </div>
    </div>
</template>
<script>
import Requisitionables from "./Requisitionables.vue";

export default {
    name: "SubStoreRequisition",
    data() {
        return {
            fields: {
                unit_id: null,
                opr_id: 2,
                production_date: null,
                line_id: null,
            },
            data: {
                units: [],
                operations: [],
                lines: [],
                requisitionables: []
            },
            showReqitionables: false,
            loading: false,
            errors: [],
        };
    },
    props: ["attributes"],
    components: { Requisitionables },
   
    methods: {
        getAvailableLine() {
            this.fields.line_id = null;
            this.data.requisitionables = [];
            this.showReqitionables = false;

            let requestable = true;

            if (this.fields.unit_id == null ) requestable = false;

            if (this.fields.opr_id == null ) requestable = false;

            if (this.fields.production_date == null ) requestable = false;

            if (requestable) {
                axios
                    .post('/store_inventory/requisition/sub-store/get-available-lines', { 
                        unit_id: this.fields.unit_id,
                        opr_id: this.fields.opr_id,
                        production_date: this.fields.production_date
                    })
                    .then(response => {
                        this.data.lines = response.data
                    })
                    .catch(error => {
                        if (error && error.response && error.response.status == 400 && error.response.data && error.response.data.message) {
                            $.notify(error.response.data.message, "error");
                        }
                        if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                            $.notify("Your session has expired. Redirect to login in 3 second.", "error");
                            setTimeout(() => {
                                window.location.replace(`${window.location.origin}/login`);
                            }, 3000);
                        }
                    });
            }
        },
        getRequisitionables() {
            let requestable = true;

            this.showReqitionables = false;
            this.data.requisitionables = [];

            if (this.fields.unit_id == null ) requestable = false;

            if (this.fields.opr_id == null ) requestable = false;

            if (this.fields.production_date == null ) requestable = false;

            if (this.fields.line_id == null ) requestable = false;

            if (!requestable) $.notify("Please select all the input.", "error");

            if (requestable) {
                this.loading = true;
                axios.post('/store_inventory/requisition/sub-store/get-requisitionables', { 
                        unit_id: this.fields.unit_id,
                        opr_id: this.fields.opr_id,
                        production_date: this.fields.production_date,
                        line_id: this.fields.line_id
                    }).then(response => {
                        this.data.requisitionables = response.data
                        this.showReqitionables = true;
                        this.loading = false;
                    })
                    .catch(error => {
                        if (error && error.response && error.response.status == 400 && error.response.data && error.response.data.message) {
                            $.notify(error.response.data.message, "error");
                        }
                        if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                            $.notify("Your session has expired. Redirect to login in 3 second.", "error");
                            setTimeout(() => {
                                window.location.replace(`${window.location.origin}/login`);
                            }, 3000);
                        }

                        this.loading = false;
                    });
            }
        },

        save() {
            this.loading = true;
            this.showReqitionables = false;
            
            let requisitionables = [];
            Object.values(this.data.requisitionables).map(req => {
                req.map(r => {
                    if (r.checked && parseInt(r.new_issue) > 0) {
                        requisitionables.push(r)
                    }
                })
            });

            axios.post('/store_inventory/requisition/sub-store', {
                        'unit_id': this.fields.unit_id,
                        'opr_id': this.fields.opr_id,
                        'production_date': this.fields.production_date,
                        'line_id': this.fields.line_id,
                        'requisitionables': requisitionables
                    }).then(response => {
                        this.data.requisitionables = response.data
                        this.showReqitionables = true;
                        this.loading = false;

                        $.notify("Requisition data has been saved.", "success");
                    })
                    .catch(error => {
                        this.showReqitionables = true;
                        if (error && error.response && error.response.status == 400 && error.response.data && error.response.data.message) {
                            $.notify(error.response.data.message, "error");
                        }
                        if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                            $.notify("Your session has expired. Redirect to login in 3 second.", "error");
                            setTimeout(() => {
                                window.location.replace(`${window.location.origin}/login`);
                            }, 3000);
                        }

                        this.loading = false;
                    });
        },
    },
};
</script>
<style scoped>

.custom-control-label {
    min-width: 45px;
}
.sidepanel {
    width: auto;
    position: absolute;
    z-index: 1;
    height: auto;
    top: 0;
    left: 0;
    display: inline-block;
}
.form-control {
    height: 28px;
}
.custom-control {
    padding-top: 4px;
}
.report-top-section {
    border-right: 1px solid #ccc;
}
.input-col {
    z-index: 0;
}
.z-index-1 {
    z-index: 1;
}
.z-index-2 {
    z-index: 2;
}
.z-index-3 {
    z-index: 3;
}
.column_section_content {
    height: 355px;
    overflow: auto;
    width: auto;
}
.scolumn_section_content {
    height: 278px;
    overflow: auto;
    width: auto;
}
.v-expansion-panel-header {
    background: white;
    border: 1px solid #ccc;
    width: 100%;
    display: flex;
    justify-content: space-between;
    padding: 10px;
    margin-bottom: 20px;
}
.form-group.required label::after {
    content: "*";
    color: red;
}
</style>
