<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addItem">
                        <i class="las la-plus-circle"></i> Add New
                    </button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->

                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Incentive Port List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify"
                                            label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>

                                <div class="panel-body">

                                    <v-data-table :headers="headers" :items="filteredData" :items-per-page="15"
                                        :search="search" :class="
                                            tableClass ? 'v-data-table' : ''
                                        " class="elevation-2 table table-bordered masterTable">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>
                                        <template v-slot:item.actions="{ item }" class="hidden-print">
                                            <div class="btn-group">
                                                <a type="button" class="action-btn dropdown-toggle"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                                    title="Action">
                                                    <i class="las la-cog action-icon-group"></i>
                                                </a>
                                                <div class="dropdown-menu">
                                                    <a type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        @click="
                                                            editItem(
                                                                item,
                                                                tableData.indexOf(
                                                                    item
                                                                )
                                                            )
                                                        "><i class="ace-icon fa fa-pencil bigger-120"></i>
                                                        <span class="text-black">Edit</span>
                                                    </a>
                                                    
                                                </div>
                                            </div>
                                        </template>
                                    </v-data-table>
                                </div>

                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                </v-app>
            </div>
        </div>
        <!-- modal -->

        <div id="right_modal_item" v-if="addModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="addModal = false" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            Add Incentive Eligible Port
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0">
                                <div class="container-fluid pt-3" style="position: relative">
                                    
                                    <div class="row py-3">
                                        <div class="col-md-4 col-sm-4 px-1 pt-0 pb-3">
                                            <div class="form-group has-required has-float-label">
                                                <v-select v-model="
                                                        fields.country_id
                                                    " @input="
                                                        setPorts
                                                    " :options="
                                                        countries
                                                    " id="country_id" label="cnt_name" :reduce="
                                                        (
                                                            country
                                                        ) =>
                                                            country.cnt_id
                                                    " placeholder="Select Country">
                                                </v-select>
                                                <label for="country_id">Country</label>
                                                <small v-if="
                                                        errors.country_id
                                                    " class="text-danger">{{
                                                        errors
                                                            .country_id[0]
                                                    }}</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row" v-for="(port,i) in fields.ports" :key="i">
                                        <div class="col-md-3 col-sm-12 px-1 pt-0 pb-3">
                                            <div class="form-group has-required has-float-label">
                                                <v-select v-model="
                                                        port.port_id
                                                    " :options="
                                                        ports
                                                    " :id="`port_id_${i}`" label="port_name" :reduce="
                                                        (
                                                            port
                                                        ) =>
                                                            port.id
                                                    " placeholder="Select Port">
                                                </v-select>
                                                <label for="mr_port_id">Port</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-12 px-1 pt-0 pb-3">
                                            <div class="form-group has-required has-float-label">
                                                <v-select v-model="
                                                        port.is_eligible
                                                    " :options="
                                                        is_eligible
                                                    " :id="`is_eligible_${i}`" label="key" :reduce="
                                                        (
                                                            e
                                                        ) =>
                                                            e.value
                                                    " placeholder="Select Please">
                                                </v-select>
                                                <label for="mr_port_id">Is Eligible</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-12 px-1 pt-0 pb-3">
                                            <div class="form-group has-float-label" v-if="parseInt(i) === 0">
                                                <button type="button" class="btn btn-success btn-sm" @click="addPort()"><i class="fa fa-plus-circle"></i></button>
                                            </div>
                                            <div class="form-group has-float-label" v-if="parseInt(i) !== 0">
                                                <button type="button" class="btn btn-danger btn-sm" @click="removePort(i)"><i class="fa fa-minus-circle"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                                
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                    @click="addModal = false">
                                    <i class="las la-times"></i> Close
                                </button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                    @click="save()">
                                    <i class="las la-check"></i>Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- edit-modal -->

        <!-- Edit PO Table Row Data Modal -->
        <div id="splTrack-modal" v-if="editModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            " aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">
                            Edit Data
                        </h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px">
                            <div class="container">

                            </div>
                        </div>
                        <div style="
                                border-top: 1px solid #d7dbda;
                                padding: 10px 30px;
                                text-align: right;
                            ">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="editModal = false">
                                Close
                            </button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                @click="update()">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    </div>
    <!-- /.page-content -->
</template>

<script>
export default {
    name: "IncentivePort",
    data() {
        return {
            filterLCNumberInput: "",

            addModal: false,
            editModal: false,

            searchValue: "",
            fields: {},
            countries: [],
            ports: [],
            is_eligible: [{key:'Yes',value:1},{key:'No',value:0}],
            errors: {},
            editData: [],
            editIndex: "",
            tableData: [],
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    // width: "7%",
                    divider: true,
                    class: "custom-header font12",
                },
                {
                    text: "Country.",
                    value: "cnt_name",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "Port",
                    value: "port_name",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
                {
                    text: "Is Eligible",
                    value: "status",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class: "font12",
                },
               
                {
                    text: "Actions",
                    value: "actions",
                    // width: "20%",
                    align: "center",
                    sortable: false,
                    divider: true,
                    class: "hidden-print font12",
                },
            ],

            
            
        };
    },
    props: ["attributes"],

    created() {
        this.tableData = this.attributes.incentive_ports;
        this.countries = this.attributes.countries;
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterLCNumberInput) {
                conditions.push(this.filterLCNumber);
            }

            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                    return conditions.every((condition) => {
                        return condition(data);
                    });
                });
            }

            return this.tableData;
        },

    },

    methods: {
        filterLCNumber(item) {
            return item.lc_number
                ?.toLowerCase()
                .includes(this.filterLCNumberInput.toLowerCase());
        },

        addItem() {
            this.ports = [];
            this.fields = {
                country_id: "",
                ports: [{port_id:'',is_eligible:1}],
            };
            this.addModal = true;
            this.errors = {};
        },
        editItem(item,index)
        {

        },
        setPorts() {
            if (this.fields.country_id) {
                this.ports = [];
                this.fields.ports =  [{port_id:'',is_eligible:1}];
                if (
                    this.countries.filter(
                        (cnt) =>
                            parseInt(cnt.cnt_id) ==
                            parseInt(this.fields.country_id)
                    )[0].ports.length > 0
                ) {
                    this.ports = this.countries.filter((cnt) => {
                        return (
                            parseInt(cnt.cnt_id) ==
                            parseInt(this.fields.country_id)
                        );
                    })[0].ports;
                }

            } else {
                this.fields.country_id = "";
                $.notify("Please select country first", "error");
            }
        },
        addPort()
        {
            this.fields.ports.push({port_id:'',is_eligible:1});
        },
        removePort(i)
        {
            if (this.fields.ports.length > 1) {
                this.fields.ports.splice(i, 1); 
            }
        },
        save()
        {
            if(this.fields.country_id)
            {
                let count = 0;
                if (this.fields.ports.length > 0) {
                    Object.values(this.fields.ports).forEach((item) => {
                        if(!item.port_id)
                        {
                            count++;
                        }
                    });
                }
                if(parseInt(count) === 0)
                {
                    axios
                    .post("/commercial/setup/incentive-port", this.fields)
                    .then((res) => {
                        if (res.data.type == 'success') {
                            $.notify(
                                res.data.message,
                                res.data.type
                            );
                            this.addModal = false;
                            window.location.reload();
                            
                        } else {
                            this.errors = res.data.errors;
                        }
                    })
                    .catch((err) => {
                        console.log(err);
                    });
                }else{
                    $.notify('Please select port','error');
                }
            }else{
                $.notify('Please select country','error');
            }
            
        },
        update()
        {

        }

    },
};
</script>

<style scoped>
.report-header {
    display: none;
}
.wd100 {
    width: 100px !important;
}
.form-control {
    height: 35px !important;
}
.form-group label {
    color: black !important;
}

.vs__search {
    height: 16px !important;
}
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}
.modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}
.modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}
#amendment_section td {
    vertical-align: middle !important;
}
#amendment_section th,
#amendment_section td {
    font-size:11px;
}
#amendment_section th,
#charge_section td {
    vertical-align: baseline !important;
}
.cancel_section {
    border: 1px solid #eee;
}
.cursor-pointer {
    cursor: pointer;
}
.font12 {
    font-size: 12px !important;
}
.v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
.v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
.v-data-table > .v-data-table__wrapper > table > thead > tr > td {
    font-size: 12px !important;
}
.delete_title {
    width: 400px;
    margin: 0 auto;
    font-weight: bold;
}
.action-btn::after {
    display: none !important;
}
.card {
    z-index: 0;
    border: none;
    position: relative;
    display: flex;
    flex-direction: column;
    min-width: 0;
    word-wrap: break-word;
    background-color: #fff;
    background-clip: border-box;
    border-radius: 0.25rem;
}
.card-body {
    flex: 1 1 auto;
    min-height: 1px;
    padding-top: 20px !important;
    padding-bottom: 0px !important;
}
.bordered {
    border: 1px #ccc solid;
}
.floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: white;
    padding: 0px 5px 5px 5px;
    font-weight: 500;
}
.form-group {
    margin-bottom: 0px !important;
}
.float-span {
    position: absolute;
    top: 0px;
    right: 16px;
    background: white;
    width: 35px;
    height: 35px;
    border-radius: 0 6px 6px 0;
    padding: 9px 0;
    font-size: 10px;
    text-align: center;
    border: 1px solid #d7dbda;
}
.w-80px {
    width: 80px !important;
}
.icon-input {
    position: relative;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
.remove-icon {
    position: absolute;
    left: -5px;
    top: -5px;
    z-index: 99;
    font-size: 17px;
    color: red;
    background: white;
    border-radius: 50%;
}

/* This bridges the gap so you can mouse into the tooltip without it disappearing */
.tooltip-wrapper {
    position: relative;
}

.tooltip-wrapper .toolTip {
    background: #ff6f00;
    bottom: 100%;
    color: #fff;
    display: block;
    left: 0;
    margin-bottom: 5px;
    opacity: 0;
    padding: 5px;
    pointer-events: none;
    position: absolute;
    width: 100%;
    transform: translateY(10px);
    transition: all 0.25s ease-out;
    -ms-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    -o-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    border-radius: 5px;
    text-align: center;
    z-index: 999;
}

.tooltip-wrapper .toolTip:before {
    bottom: -20px;
    content: " ";
    display: block;
    height: 20px;
    left: 0;
    position: absolute;
    width: 100%;
}

/* CSS Triangles - see Trevor's post */
.tooltip-wrapper .toolTip:after {
    border-left: solid transparent 10px;
    border-right: solid transparent 10px;
    border-top: solid #ff6f00 10px;
    bottom: -10px;
    content: " ";
    height: 0;
    left: 50%;
    margin-left: -13px;
    position: absolute;
    width: 0;
}

.tooltip-wrapper:hover .toolTip {
    opacity: 1;
    pointer-events: auto;
    -webkit-transform: translateY(0px);
    -moz-transform: translateY(0px);
    -ms-transform: translateY(0px);
    -o-transform: translateY(0px);
    transform: translateY(0px);
}
.custom-bg {
    background: #e9ecef;
}
.sticky-head{
    position:sticky;
    top:0;
    background: #fff;
}
</style>
