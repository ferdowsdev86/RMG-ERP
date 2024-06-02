<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active" style="margin-top: -105px; width: 100%;">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col pb-0">
                            <span class="header-title"> Hourly Production Status</span>
                        </div>
                        <div class="col pb-0">
                            <div class="form-group has-float-label has-required">
                                <input type="date"
                                    v-model="fields.production_date" class="form-control" id="incentive-date" required />
                                <label for="incentive-date">Production Date</label>
                            </div>
                        </div>
                        <div class="col pb-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select
                                    v-model="fields.unit_id"
                                    label="hr_unit_short_name"
                                    :reduce="hr_unit_short_name => hr_unit_short_name.hr_unit_id"
                                    :filterable="false"
                                    :options="attributes.units"
                                    @input="genFloorGrid()"
                                    id="unit"
                                    placeholder="Type to search unit ..."
                                >
                                </v-select>
                                <label for="unit"> Unit</label>
                            </div>
                        </div>
                        <div class="col pb-0">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="new_method" v-model="fields.new" checked="">
                                <label class="custom-control-label" for="new_method">New Method</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr />
            <div class="accordion-details">
                <div class="panel">
                    <div class="panel-body">
                        <div class="row">
                            <template v-if="this.floors">
                                <div class="col-md-3">
                                    <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                                        
                                        <div class="iq-card-body P-0 rounded" style="min-height: 146px; border: 1px solid #0797a7; cursor: pointer;" @click="openScreen('all')">
                                            <span>All Floors</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" v-for="(f, k) in this.floors" :key="k">
                                    <div class="iq-card iq-card-block iq-card-stretch iq-card-height">

                                        <div class="iq-card-body P-0 rounded" style="min-height: 146px; border: 1px solid #0797a7; cursor: pointer;" @click="openScreen(f.hr_floor_id)">
                                            <span>{{ f.hr_floor_name }}</span>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>

export default {
        name: "RTP-Index",
        props: ["attributes"],
        data() {
            return {
                floors: [],
                fields: {
                    unit_id: null,
                    floor_id: null,
                    production_date: "",
                    new: true
                }
            }
        },
        mounted() {
            this.fields.production_date = this.attributes.current_date;
        },
        methods: {
            genFloorGrid() {
                this.floors = this.attributes.floors[this.fields.unit_id]
            },
            openScreen(floor) {
                let url = `${window.location.href}-details?date=${this.fields.production_date}&unit_id=${this.fields.unit_id}&floor=${floor}&new=${this.fields.new}`
                console.log(url);
                window.open(url, '_blank');
            }
        }
    };
</script>
<style scoped>
    
    .add-new-line {
        padding-top: 4px !important;
    }
    .prod-relative {
        position: relative;
    }
    .prod-relative button {
        position: absolute;
        left: -8px;
        top: 7px;
        color: #089bab;
        cursor: pointer;
    }

    .table-quick thead tr th {
        position: sticky;
        top: 0;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
    }
    .auto_fixed_sec {
        position: sticky;
        top: 45px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        background: #f9f9f9;
        z-index: 1;
        border-bottom: 1px solid #ccc;
    }
    .cost_making {
        height: calc(100vh - 305px);
        overflow: auto;
    }
    /* .report-section-fixed {
        height: calc(100vh - 260px);
    } */
    th, td {
        white-space: wrap !important;
    }

    table thead tr, table tbody tr {
        font-size: inherit;
    }

    table {
        font-size: 15px !important;
    }

    .display-on-board1 {
        font-size: 10px;
    }

    .display-on-board2 {
        font-size: 10px;
    }

    .panel-heading {
        border-bottom: none;
    }

    span.clock {
        text-transform: uppercase;
        /* font-family: 'Orbitron', sans-serif; */
        font-size: 13px;
    }
    table.table-head th {
        background: #089aa9;
        color: white;
    }

    th {
        line-height: 10px;
    }
    .bg-danger {
        background-color: crimson;
        background: crimson;
    }
    .table-success {
        background-color: #0ad061;
        font-weight: 700;
        color: white;
    }

    .bg-warning {
        background-color: yellow !important;
        background: yellow !important;
    }
</style>
