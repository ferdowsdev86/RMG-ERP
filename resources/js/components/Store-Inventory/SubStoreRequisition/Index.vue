<template>
    <div>
        <div class="panel">
            <div class="panel-body pb-0">
                <!-- <div class="row">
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
                </div> -->
                <div class="row">
                    <!-- Left Side Start:: Search Input Fields -->
                    <div class="col-sm-2 pr-0">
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
                    <!-- <div class="col-sm-2 pr-0">
                        <div class="form-group has-float-label has-required select-search-group">
                            <v-select v-model="fields.category" label="name" :reduce="cat => cat.id"
                                :filterable="false" :options="categories"
                                id="operation-category" placeholder="Type to search category ...">
                            </v-select>
                            <label for="operation-category"> Category</label>
                        </div>
                    </div> -->
                    <div class="col-sm-2 pr-0" v-show="false">
                        <div class="form-group has-float-label has-required select-search-group">
                            <v-select v-model="fields.opr_id" label="opr_name" :reduce="opr => opr.opr_id"
                                :filterable="false" :options="data.operations"
                                @input="getAvailableLine()"
                                id="operation-type" placeholder="Type to search operation ...">
                            </v-select>
                            <label for="operation-type"> Operation Type</label>
                        </div>
                    </div>
                    <div class="col-sm-2 pr-0">
                        <div class="form-group has-float-label has-required">
                            <input type="date" v-model="fields.production_date"
                                @input="getAvailableLine()"
                                class="form-control" id="prod-input-date" required>
                            <label for="prod-input-date">Sewing Input Date</label>
                        </div>
                    </div>

                    <div class="col-sm-2 pr-0">
                        <div class="form-group has-float-label has-required">
                            <v-select v-model="fields.line_id" label="hr_line_name" :reduce="line => line.hr_line_id"
                                :filterable="false" :options="data.lines"
                                id="line" placeholder="Type to search operation ...">
                            </v-select>
                            <label for="line"> Line</label>
                        </div>
                    </div>
                    <div class="col-sm-2 pr-0">
                        <!-- <div class="form-group has-float-label">
                            <input type="text" v-model="fields.statement_no" class="form-control" id="statement-no" placeholder="Type statement no ...">
                            <label for="statement-no"> Statement No</label>
                        </div> -->
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text" id="statement-no">ST-</span>
                          </div>
                          <input type="text"  v-model="fields.statement_no" class="form-control" placeholder="Type statement no ..." aria-label="Statement" aria-describedby="statement-no" @keyup.enter="getRequisitionables">
                        </div>
                    </div>
                    <div class="col-sm-2">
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

        <v-app>
            <v-dialog v-model="dialog" transition="dialog-bottom-transition" max-width="600" height="600">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">Received By</h6>
                    </v-card-title>
                    <v-card-text class="card-padding">
                        <v-container>
                            <v-row>
                                <v-col style="margin-bottom: 100px;">
                                    <v-select v-model="fields.received_by" label="text"
                                        :reduce="item => item.value" :filterable="false"
                                        :options="data.users" id="received_by"
                                        @search="searchUser"
                                        placeholder="Type to search user ...">
                                    </v-select>
                                </v-col>
                            </v-row>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text @click="cancelReceive">
                            Close
                        </v-btn>
                        <v-btn color="blue darken-1" @click="receive">
                            Done
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>

        </v-app>
        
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
                category: null,
                line_id: null,
                received_by: null,
                statement_no: null,
            },
            data: {
                units: [],
                operations: [],
                lines: [],
                requisitionables: [],
                users: [],
            },
            categories:[{id: 1, name: 'Sewing Input'}, {id: 2, name: 'Order'}],
            showReqitionables: false,
            requisitionables: [],
            loading: false,
            errors: [],
            dialog: false,
        };
    },
    props: ["attributes"],
    components: { Requisitionables },
    created() {
        this.data.users = this.attributes.users;
        // this.getUsers();
    },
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
                $('.app-loader').show();
                axios
                    .post('/store_inventory/requisition/sub-store/get-available-lines', { 
                        unit_id: this.fields.unit_id,
                        opr_id: this.fields.opr_id,
                        production_date: this.fields.production_date
                    })
                    .then(response => {
                        $('.app-loader').hide();
                        this.data.lines = response.data
                    })
                    .catch(error => {
                        $('.app-loader').hide();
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

            if (this.fields.statement_no != null ) requestable = true;

            if (!requestable) $.notify("Please select all the input.", "error");

            if (requestable) {
                this.loading = true;
                axios.post('/store_inventory/requisition/sub-store/get-requisitionables', { 
                        unit_id: this.fields.unit_id,
                        opr_id: this.fields.opr_id,
                        production_date: this.fields.production_date,
                        line_id: this.fields.line_id,
                        statement_no: this.fields.statement_no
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
        searchUser(search, loading) {
            let self  = this;
            if (search.length > 2 || search.length == 0) {
                this.fields.received_by = null;

                loading(true);

                let formData = {};
                if (search != null && search.length > 2) {
                    formData.s = search;
                    
                    axios.post('/xhr-get-users', formData)
                        .then(response => {
                            // self.$nextTick(() => {
                                this.data.users = [];
                                this.data.users =  response.data
                            // })
                            // this.data.users = [];
                            // this.data.users =  response.data
                        })
                        .finally(() => {
                            if (loading != null) {
                                loading(false);
                            }
                        });
                }

                loading(false);
                
            }
        },
        // getUsers(search, loading=null) {
        //     let formData = {};
        //     if (search != null && search.length > 2) {
        //         formData.s = search;
        //     }
        //     axios.post('/xhr-get-users', formData)
        //         .then(response => {
        //             // console.log(response.data)
        //             this.data.users = [];
        //             this.data.users =  response.data
        //             console.log(this.data.users);
        //         })
        //         .finally(() => {
        //             if (loading != null) {
        //                 loading(false);
        //             }
        //         });
        // },

        cancelReceive() {
            this.loading = false;
            this.showReqitionables = true;
            this.dialog = false;
            this.fields.received_by = null;
        },

        receive() {
            if (parseInt(this.fields.received_by) > 0) {
                axios.post('/store_inventory/requisition/sub-store', {
                        'unit_id': this.fields.unit_id,
                        'opr_id': this.fields.opr_id,
                        'production_date': this.fields.production_date,
                        'line_id': this.fields.line_id,
                        'received_by': this.fields.received_by,
                        'requisitionables': this.requisitionables
                    }).then(response => {
                        this.data.requisitionables = response.data
                        this.showReqitionables = true;
                        this.loading = false;

                        $.notify("Requisition data has been saved.", "success");

                        this.showReqitionables = true;
                        this.dialog = false;
                        this.fields.received_by = null;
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

                        this.showReqitionables = true;
                        this.dialog = false;
                        this.fields.received_by = null;
                    });
            } else {
                $.notify("Please select the receiver name", "error");
            }
            
        },

        save() {
            this.requisitionables = [];
            Object.values(this.data.requisitionables).map(req => {
                req.details.map(r => {
                    if (r.checked && parseInt(r.new_issue) > 0) {
                        this.requisitionables.push(r)
                    }
                })
            });

            if (this.requisitionables.length == 0) {
                $.notify("Please select requisitionables or your selected requisitionables doesn't have issue quantity.");
            }

            if (this.requisitionables.length > 0) {
                this.loading = true;
                this.showReqitionables = false;
                this.dialog = true;
                this.fields.received_by = null;

                // this.getUsers(null);
            }

            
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
