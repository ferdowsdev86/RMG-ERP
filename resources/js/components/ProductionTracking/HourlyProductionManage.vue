<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active" v-if="displayForm">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col pb-0">
                            <span class="header-title"> Hourly Production Manage</span>
                        </div>
                    </div>
                    <div class="row">
                        
                        <div class="col pb-0 pr-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select
                                    v-model="fields.unit_id"
                                    @input="getFloors"
                                    label="hr_unit_short_name"
                                    :reduce="hr_unit_short_name => hr_unit_short_name.hr_unit_id"
                                    :filterable="false"
                                    :options="attributes.units"
                                    id="unit"
                                    placeholder="Type to search unit ..."
                                >
                                </v-select>
                                <label for="unit"> Unit</label>
                            </div>
                        </div>
                        <div class="col pb-0 pr-0">
                            <div class="form-group has-float-label has-required text-left">
                                <input type="date" @input="getFloors" v-model="fields.production_date" class="form-control" id="incentive-date" required />
                                <label for="incentive-date">Production Date</label>
                            </div>
                        </div>
                        <div class="col pb-0 pr-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select
                                    v-model="fields.floor_id"
                                    label="hr_floor_name"
                                    @input="getLines"
                                    :reduce="floor => floor.hr_floor_id"
                                    :filterable="false"
                                    :options="floors"
                                    id="unit_floor"
                                    placeholder="Type to search unit floor..."
                                >
                                </v-select>
                                <label for="unit_floor"> Floors</label>
                            </div>
                        </div>
                        <div class="col pb-0 pr-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select
                                    v-model="fields.line_id"
                                    label="hr_line_name"
                                    :reduce="line => line.hr_line_id"
                                    :filterable="false"
                                    :options="lines"
                                    id="unit_line"
                                    placeholder="Type to search line..."
                                >
                                </v-select>
                                <label for="unit_line"> Line</label>
                            </div>
                        </div>
                        <div class="col pb-0">
                            <div class="form-group text-center pull-right">
                                <button type="button" class="btn btn-success" @click="getDailyProductionInfo()"><i class="fa fa-search"></i> Generate</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <template>
            <div class="row" v-if="loading" id="report-section-container">
                <div class="col">
                    <div class="panel">
                        <div class="panel-body pt-5">
                            <div class="pageload report-section-fixed">
                                <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div v-if="!loading && !displayForm" class="row">
                <div class="col-sm-12">
                    <div class="panel">
                        <div class="panel-body" :class="{'screenNag':screenZoom}">
                            <span id="player" style="z-index: -3; position: absolute; left: 0;"></span>
                            <div class="report-section-fixed" v-on:dblclick="dbClick()">
                                <table class="table table-sm table-bordered" v-if="!screenZoom">
                                    <tr>
                                        <td style="width: 0%;">
                                            <button @click="displayForm = true">
                                                <i class="las la-caret-square-left" style="font-size: 90px;"></i>
                                            </button>
                                        </td>
                                        <td><span style="font-size: 24px;" v-html="`Unit: ${summery.unit}`"></span><br><span style="font-size: 24px;" v-html="`${date} ${time}`"></span></td>
                                        <td class="text-center"><span style="font-size: 24px;" v-html="`Line <br>${summery.line}`"></span></td>
                                        <td class="text-center"><span style="font-size: 40px;" class="text-danger" v-html="`${summery.total_qty}/${summery.target_qty}`"></span></td>
                                    </tr>
                                </table>
                                
                                <table class="table table-sm table-bordered table-striped">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th style="font-size: 24px; width: 20%;">&nbsp;</th>
                                            <th class="text-center" style="width: 60%;">
                                                <span style="font-size: 24px;">Process Info.</span>
                                            </th>
                                            <th style="font-size: 24px; width: 20%;" class="text-center">Out/Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="dailyData.length > 0">
                                            <tr v-for="(data, index) in dailyData" :key="index">
                                                <th scope="row" style="font-size: 24px;" class="iq-waves-effect">
                                                    <button class="iq-icons-list" @click="decrement(data, index)"><i class="las la-minus-circle text-danger" style="font-size: 90px;"></i></button>
                                                </th>
                                                <td>
                                                    <table style="width: 100%;">
                                                        <tbody>
                                                            <tr style="background-color: inherit;">
                                                                <th scope="row" style="width: 20%; font-size: 18px;">Style (Order)</th>
                                                                <td>
                                                                    <span style="font-size: 24px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;" :title="`${data.stl_no } (${data.order_code})`">{{ data.stl_no }} <em style="font-size: 22px;">({{ data.order_code }})</em></span>
                                                                </td>
                                                            </tr>
                                                            <tr style="background-color: inherit;">
                                                                <th scope="row" style="font-size: 18px;">
                                                                    PO
                                                                </th>
                                                                <td>
                                                                    <span class="text-success" style="font-size: 26px;" v-html="data.po_no"></span>
                                                                </td>
                                                            </tr>
                                                            <tr style="background-color: inherit;">
                                                                <th scope="row" style="font-size: 18px;">Color</th>
                                                                <td>
                                                                    <span style="font-size: 22px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ data.clr_name }} <em v-if="data.add_clr" style="font-size: 20px;">({{ data.add_clr }})</em></span>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    
                                                </td>
                                                <td style="padding-top: 20px; padding-bottom: 20px; position: relative; text-align:center" class="iq-waves-effect text-center">
                                                    <button @click="increment(data, index)"><i class="las la-plus-circle txt-success" style="font-size: 90px; color:#27b3456b"></i></button>
                                                    <!-- <div style="font-size: 24px;" class="text-center;" v-html="`${data.prod_qty}/${data.po_qty}`"></div> -->
                                                    <div style="font-size: 24px" class="text-center;" v-html="`${data.prod_qty}`"></div>
                                                </td>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td colspan="3" class="text-center">
                                                    <span>No Data Found</span>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>

                            </div>  
                        </div>
                    </div>
                </div>
            </div>
        </template>
        <!-- Show Hourly Output Modal -->
        <v-app>
            <div class="modal fade" id="decrement-concent-modal" tabindex="-1" aria-labelledby="decrementConcentModal" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="decrementConcentModal">Decrement Consent!</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <span>Are you sure you want to decrement?</span>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal" @click="cancelDecrement">No</button>
                        <button type="button" class="btn btn-success" @click="confirmDecrement">Yes</button>
                    </div>
                    </div>
                </div>
            </div>
        </v-app>
    </div>
</template>

<script>

    export default {
        name: "HourlyProductionManage",
        props: ["attributes"],
        data() {
            return {
                url: window.location.origin,
                loading: false,
                po_loading: false,
                screenZoom: false,
                fields: {
                    unit_id: null,
                    floor_id: null,
                    line_id: null,
                    production_date: ""
                },
                
                floors: [],
                lines: [],
                dailyData: [],
                summery: {},

                displayForm: true,
                time: '',
                date: '',
                isRequestOpen: true,
                decrementable_id: null, // daily production id
                decrementable_index: null,
            };
        },
        computed: {
            columnSequence(){
                $('.app-loader').hide();
                return _.orderBy(this.fields.columns, 'sl', 'asc');
            },
            sortedData: function() {
                
                let self = this;
                let field = self.sort.field;
                
                $('.app-loader').hide();
                this.$nextTick(() => {
                    $('[data-toggle="tooltip"]').tooltip()
                });
                try {
                    let resultArray = $.map(self.resultData, function(value, index) { return [value]; });
                    $('.app-loader').hide();
                    return resultArray.sort((a,b) => {
                        let modifier = 1;
                        if(self.sort.desc) modifier = -1;
                        if(self.sort.format === 'digit'){
                            if(self.sort.desc){
                                return a[field] - b[field];
                            }else{
                                return b[field] - a[field];
                            }
                            
                        }else{
                            if(a[field] < b[field]) return -1 * modifier;
                            if(a[field] > b[field]) return 1 * modifier;
                            return 0;
                        }
                    });

                } catch (error) {
                    console.log(error)
                }
            }
        },
        created() {
            this.timerId();
            this.fields.production_date = this.attributes.current_date;
        },
        methods: {
            timerId () {
                return setInterval(this.updateTime, 1000)
            },
            updateTime() {
                var cd = new Date();
                this.time = this.zeroPadding(cd.getHours(), 2) + ':' + this.zeroPadding(cd.getMinutes(), 2) + ':' + this.zeroPadding(cd.getSeconds(), 2);
                this.date = this.zeroPadding(cd.getFullYear(), 4) + '-' + this.zeroPadding(cd.getMonth()+1, 2) + '-' + this.zeroPadding(cd.getDate(), 2);
            },
            zeroPadding(num, digit) {
                var zero = '';
                for(var i = 0; i < digit; i++) {
                    zero += '0';
                }
                return (zero + num).slice(-digit);
            },

            getFloors() {
                this.floors = [];
                this.fields.floor_id = null;
                let unit_id = this.fields.unit_id;
                let production_date = this.fields.production_date;
                this.floors = [];
                // this.loading = true;
                if (unit_id !== null && production_date !== null) {
                    axios
                        .get(this.url + "/production-tracking/date-wise-floors?unit_id=" + unit_id + "&production_date=" + production_date+"&operation=2")
                        .then((response) => {
                            this.floors = response.data;
                            
                            /*if(this.floors.length == 0)
                            {
                                $.notify("Floor Data Empty", "error");
                            }*/
                        })
                        .catch((err) => {
                            console.error(err);
                        });
                }
            },

            getLines() {
                this.fields.line_id = null;
                let floorId = this.fields.floor_id;
                let unitId = this.fields.unit_id;
                let productionDate = this.fields.production_date;
                this.lines = [];

                if (unitId != null && productionDate != null && floorId != null) {
                    axios.get(`${this.url}/production-tracking/date-and-floor-wise-lines?unit_id=${unitId}&floor_id=${floorId}&production_date=${productionDate}`)
                        .then((response) => {
                            this.lines = response.data;

                            if (this.lines.length == 0) {
                                $.notify("Line Data Empty", "error");
                            }
                        })
                        .catch((err) => {
                            console.error(err);
                        })
                }
            },

            getDailyProductionInfo() {
                this.loading = true;
                this.displayForm = true;   

                let unitId = this.fields.unit_id;
                let floorId = this.fields.floor_id;
                let lineId = this.fields.line_id;
                let productionDate = this.fields.production_date;

                if (unitId !== null && floorId !== null && lineId !== null && productionDate !== null) {
                    axios.get(`${this.url}/production-tracking/hourly-production-outputs/get-line-targets?production_date=${productionDate}&unit_id=${unitId}&floor_id=${floorId}&line_id=${lineId}`)
                        .then((response) => {
                            this.summery = response.data.summery;
                            this.dailyData = response.data.data;
                            this.loading = false;
                            this.displayForm = false;
                        })
                        .catch((err) => {
                            this.loading = false;
                            this.displayForm = true;
                            console.log(err);
                        });
                } else {
                    this.loading = false;
                    $.notify("Please fill up the form", "warning");
                }
            },

            increment(dailyProduction, index) {
                if (this.isRequestOpen) {
                    this.isRequestOpen = false;
                    $(".app-loader").show();
                    axios.post(`${this.url}/production-tracking/hourly-production-outputs/increment`, { daily_production_id: dailyProduction.daily_production_id, production_date: this.fields.production_date, line_id: this.fields.line_id, total_qty:this.summery.total_qty })
                        .then(response => {
                            $(".app-loader").hide();
                            // console.log(response.data);
                            if(response.data.player !== undefined){
                                $("#player").html(response.data.player);
                            }
                            if (response.data.type && response.data.type == 'success') {
                                this.summery.total_qty = parseInt(this.summery.total_qty) + 1;
                                this.dailyData[index].prod_qty = parseInt(this.dailyData[index].prod_qty) + 1;
                                
                                $.notify("Increment operation successful!", "success");
                                // console.log(response.data)
                                this.isRequestOpen = true;
                            }
                            
                        })
                        .catch(err => {
                            if (err.response && err.response.status == 400) {
                                $.notify(err.response.data.message, "error");
                                
                                // console.log("Increment operation failed!")
                            }

                            this.isRequestOpen = true;
                        })
                } else {
                    $.notify("Please wait for the server response.", "error");
                }
                
            },

            decrement(dailyProduction, index) {
                this.decrementable_id = dailyProduction.daily_production_id;
                this.decrementable_index = index;

                $("#decrement-concent-modal").modal('show');
                // let yesIAm = confirm(`Are you sure you wants to decrement the output quantity by 1 for PO: ${dailyProduction.po_no}.`);
                // if (yesIAm) {
                //     axios.post(`${this.url}/production-tracking/hourly-production-outputs/decrement`, { daily_production_id: dailyProduction.daily_production_id, production_date: this.fields.production_date, line_id: this.fields.line_id })
                //         .then(response => {
                //             if (response.data.type && response.data.type == 'success') {
                //                 this.summery.total_qty = (parseInt(this.summery.total_qty) - 1) < 0 ? 0 : parseInt(this.summery.total_qty) - 1 ;
                //                 this.dailyData[index].prod_qty = (parseInt(this.dailyData[index].prod_qty) - 1) < 0 ? 0 : parseInt(this.dailyData[index].prod_qty) - 1;
                            
                //                 $.notify("Decrement operation successful!", "success");
                                
                                
                //                 // console.log(response.data)
                //             }
                            
                //         })
                //         .catch(err => {
                //             console.log(err)
                //             if (err.response && err.response.status == 400) {
                //                 $.notify(err.response.data.message, "error");
                                
                //                 // console.log("Decrement operation failed!")
                //             }
                //         })
                // }
            },

            cancelDecrement() {
                this.decrementable_id = null;

                $("#decrement-concent-modal").modal('hide');
            },

            confirmDecrement() {
                if (this.decrementable_id) {
                    let index = this.decrementable_index;
                    $(".app-loader").show();
                    axios.post(
                        `${this.url}/production-tracking/hourly-production-outputs/decrement`, { 
                            daily_production_id: this.decrementable_id, 
                            production_date: this.fields.production_date, 
                            line_id: this.fields.line_id 
                        })
                        .then(response => {
                            $(".app-loader").hide();
                            if (response.data.type && response.data.type == 'success') {
                                this.summery.total_qty = (parseInt(this.summery.total_qty) - 1) < 0 ? 0 : parseInt(this.summery.total_qty) - 1 ;
                                this.dailyData[index].prod_qty = (parseInt(this.dailyData[index].prod_qty) - 1) < 0 ? 0 : parseInt(this.dailyData[index].prod_qty) - 1;
                            
                                this.decrementable_id = null;

                                $.notify("Decrement operation successful!", "success");
                                $("#decrement-concent-modal").modal('hide');
                            }
                            
                        })
                        .catch(err => {
                            console.log(err)
                            if (err.response && err.response.status == 400) {
                                this.decrementable_id = null;

                                $.notify(err.response.data.message, "error");
                                $("#decrement-concent-modal").modal('hide');
                            }
                        })
                }
            },

            floorWiseTotalVariation(floorData) {
                return Object.values(floorData).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.variation) && value.variation != null && value.variation != "" ? value.variation : 0), 0);
            },
            floorWiseTotalIn(floorData) {
                var floorWiseTotalInSum = Object.values(floorData).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.in_qty) && value.in_qty != null && value.in_qty != "" ? value.in_qty : 0), 0);
                // this.totalInSummary = parseInt(this.totalInSummary) + parseInt(floorWiseTotalInSum);
                return floorWiseTotalInSum;
            },
            floorWiseTotalOut(floorData) {
                var floorWiseTotalOutSum = Object.values(floorData).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.out_qty) && value.out_qty != null && value.out_qty != "" ? value.out_qty : 0), 0);
                // this.totalOutSummary = parseInt(this.totalOutSummary) + parseInt(floorWiseTotalOutSum);
                return floorWiseTotalOutSum;
            },
            floorWiseTotalTillTodayIn(floorData) {
                var floorWiseTotalTillTodayInSum = Object.values(floorData).reduce(
                    (total, value) => parseInt(total) + parseInt(!isNaN(value.total_in_qty) && value.total_in_qty != null && value.total_in_qty != "" ? value.total_in_qty : 0),
                    0
                );
                // this.totalTillTodayInSummary = parseInt(this.totalTillTodayInSummary) + parseInt(floorWiseTotalTillTodayInSum);
                return floorWiseTotalTillTodayInSum;
            },
            floorWiseTotalTillTodayOut(floorData) {
                var floorWiseTotalTillTodayOutSum = Object.values(floorData).reduce(
                    (total, value) => parseInt(total) + parseInt(!isNaN(value.total_out_qty) && value.total_out_qty != null && value.total_out_qty != "" ? value.total_out_qty : 0),
                    0
                );
                // this.totalTillTodayOutSummary = parseInt(this.totalTillTodayOutSummary) + parseInt(floorWiseTotalTillTodayOutSum);
                return floorWiseTotalTillTodayOutSum;
            },
            floorWiseTotalShortQty(floorData) {
                var floorWiseTotalShortQtySum = Object.values(floorData).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.short_qty) && value.short_qty != null && value.short_qty != "" ? value.short_qty : 0), 0);
                // this.totalShortQtySummary = parseInt(this.totalShortQtySummary) + parseInt(floorWiseTotalShortQtySum);
                return floorWiseTotalShortQtySum;
            },
            sum_calculation(k){
                let value = 0;
                Object.values(this.tableData).forEach(val=>{
                    if(typeof val[k] != 'undefined'){
                        value += parseInt(val[k].prod_qty);
                    }
                })
                return value;
            },
            clearInterval(val){
                
            },
            dbClick(){
                this.screenZoom = !this.screenZoom;
                if(this.screenZoom){
                    $('.iq-sidebar').hide();
                    $('.iq-top-navbar').hide();
                    $('body.sidebar-main .content-page').css({'margin-left':'0px'});
                }else{
                    $('.iq-sidebar').show();
                    $('.iq-top-navbar').show();
                    $('body.sidebar-main .content-page').removeAttr('style');
                }
            }
        },
    };
</script>
<style scoped>
    .screenNag{
        margin-top: -65px;
        transition: all 0.3s ease-in-out;
        transition: all 0.3s ease-in-out;
        -moz-transition: all 0.3s ease-in-out;
        -ms-transition: all 0.3s ease-in-out;
        -o-transition: all 0.3s ease-in-out;
        -webkit-transition: all 0.3s ease-in-out;
    }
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
        font-size: 30px !important;
    }

    .display-on-board1 {
        font-size: 30px;
    }

    .display-on-board2 {
        font-size: 20px;
    }

    .display-on-board3 {
        font-size: 18px;
    }

    .panel-heading {
        border-bottom: none;
    }

    span.clock {
        text-transform: uppercase;
        /* font-family: 'Orbitron', sans-serif; */
        font-size: 26px;
    }
</style>
