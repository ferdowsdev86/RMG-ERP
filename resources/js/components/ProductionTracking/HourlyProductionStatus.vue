<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active" v-if="displayForm">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col pb-0">
                            <span class="header-title"> Hourly Production Status</span>
                        </div>
                        <div class="col pb-0">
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
                        <div class="col pb-0">
                            <div class="form-group has-float-label has-required">
                                <input type="date"
                                    @input="getFloors" v-model="fields.production_date" class="form-control" id="incentive-date" required />
                                <label for="incentive-date">Production Date</label>
                            </div>
                        </div>
                        <div class="col pb-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select
                                    v-model="fields.floor_id"
                                    label="hr_floor_name"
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
                        <div class="col pb-0">
                            <div class="form-group text-center pull-right">
                                <button type="button" class="btn btn-success" @click="filter()"><i class="fa fa-search"></i> Generate</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr />
            <div class="accordion-details">
                <div class="panel">
                    <div class="panel-body">
                        
                    </div>
                </div>
            </div>
        </div>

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
        <div v-if="!displayForm" class="row">
            <div class="col-sm-12">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                
                                <div class="col-sm-3" style="width: 25%; float:left">
                                    <div class="panel-heading">
                                        <v-card-title class="custom-header">
                                            <button @click="displayForm = true; backgroundFetch = false; clearInterval(backgroundFetchInterval)" :disabled="!displayBackFlag">
                                                <i class="las la-chevron-circle-left" style="margin: 5px 2px; font-size: 30px;"></i>
                                            </button>
                                            <button @click="fullScreenBoard = !fullScreenBoard">
                                                <i class="las" :class="fullScreenBoard?'la-compress-arrows-alt':'la-expand-arrows-alt'" style="margin: 5px 2px; font-size: 30px;"></i>
                                            </button>
                                            <div class="ml-3 dropdown">
                                                <button class="btn btn-sm btn-outline-success dropdown-toggle"
                                                        type="button" data-toggle="dropdown" aria-expanded="false">
                                                    Choose Table Columns
                                                </button>
                                                <div class="dropdown-menu" style="overflow: auto; width: 100%; height: 300px; padding: 10px 20px;">
                                                    <div v-for="column in availcolumn" class="form-check">
                                                        <input type="checkbox" v-model="fields.columns" :value="column" :id="column.sl" checked="checked" class="custom-control-input bg-primary sta" @change="availableColumnChagne">
                                                        <label :for="column.sl" class="custom-control-label capitalize" v-html="columnName(column)"></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </v-card-title>
                                    </div>
                                </div>
                                <div class="col-sm-6" style="width: 50%; float:left">
                                    <h4 style="margin:4px 10px; font-weight: bold; text-align: center; text-transform:capitalize" class="h1 pb-2">Hourly Production Report </h4>
                                    
                                </div>
                                <div class="col-sm-3" style="width: 25%; float:left">
                                    <div class="text-center pb-3">
                                        <span class="clock" v-text="date"></span>
                                        <span class="clock" v-text="time"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="report-section-fixed" v-on:scroll="onScroll">
                            <table class="table table-bordered table-hover table-head" style="width:100%;border:0 !important;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">   
                                <thead>
                                    <tr>
                                      <th v-for="col in columnSequence" :style="nthColumns.includes(col.name) == false ? 'width: 100px;' : ''" class="capitalize cursor-pointer text-center"> 
                                            <span :class="nthColumns.includes(col.name) == false ? 'display-on-board2' : 'display-on-board1'" v-html="columnName(col).replace(' ', '<br />')"></span> 

                                        </th>
                                    </tr>
                                </thead>
                                <tbody>  
                                    <tr v-for="(d, i) in sortedData">
                                        <td v-for="col in columnSequence" style="vertical-align: middle; text-align: center;" :class="nthClass[i] && nthClass[i][col.name] ? nthClass[i][col.name] : 'table-light'">
                                            <span class="display-on-board1" style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;"  :title="d[col.name]" v-html="d[col.name]"></span>
                                        </td>
                                    </tr>
                                    <tr v-if="resultData.length === 0">
                                        <td :colspan="fields.columns.length"> <p class="text-center">No Data Found!</p> </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>  
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "HourlyProductionStatus",
        props: ["attributes"],
        data() {
            return {
                url: window.location.origin,
                loading: false,
                po_loading: false,
                fields: {
                    unit_id: null,
                    floor_id: null,
                    production_date: "",
                    columns:[
                        {'sl':1,'name':'line_no'},{'sl':2,'name':'daily_target'},{'sl':3,'name':'average_target'},{'sl':4,'name':'current_target'},{'sl':29,'name':'total_prod'},{'sl':10,'name':'balance_prod'}
                    ],
                },
                
                floors: [],
                tableData: [],
                largestNthHour: 0,
                totalProd: 0,
                lines: [],
                daily_target: [],
                headerData: [],
                urldata: "",
                floorWiseTotalVariationSum: 0,
                totalVariationSummary: 0,
                totalInSummary: 0,
                totalOutSummary: 0,
                totalTillTodayInSummary: 0,
                totalTillTodayOutSummary: 0,
                totalShortQtySummary: 0,

                showAvailableColumn: true,
                availableColumn:[],
                showAttributes:{
                    line_no:{'show':false},
                    daily_target:{'show':false},
                    average_target:{'show':false},
                    current_target:{'show':false},
                    current_prod:{'show':false},
                    balance_prod:{'show':false},
                    
                    desigConShow: true,
                    designationToShow: false,
                    availcolumn: []
                },
                getData:[],

                resultData:[],

                sort: {
                    field: '',
                    format: 'text',
                    desc: false       
                },
                nthColumns: [],
                nthClass: [],
                displayForm: true,
                fullScreenBoard: false,
                time: '',
                date: '',
                week: ['sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat'],
                backgroundFetch: false,
                backgroundFetchInterval: null,
                displayBackFlag: true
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

            this.availableColumn = [
                {'sl':1,'name':'line_no'},
                {'sl':2,'name':'daily_target'},
                {'sl':3,'name':'average_target'},
                {'sl':4,'name':'current_target'},
                {'sl':29,'name':'total_prod'},
                {'sl':30,'name':'balance_prod'}
            ];

            this.availcolumn = this.availableColumn;
            
        },
        methods: {
            timerId () {
                return setInterval(this.updateTime, 1000)
            },
            continuousCheckForUpdate() {
                this.backgroundFetchInterval = setInterval(() => {
                    console.log('log');
                    if (this.backgroundFetch) {
                        this.filter();
                    }
                }, 5000);
            },
            updateTime() {
                var cd = new Date();
                this.time = this.zeroPadding(cd.getHours(), 2) + ':' + this.zeroPadding(cd.getMinutes(), 2) + ':' + this.zeroPadding(cd.getSeconds(), 2);
                this.date = this.zeroPadding(cd.getFullYear(), 4) + '-' + this.zeroPadding(cd.getMonth()+1, 2) + '-' + this.zeroPadding(cd.getDate(), 2) + ' ' + this.week[cd.getDay()];
            },
            zeroPadding(num, digit) {
                var zero = '';
                for(var i = 0; i < digit; i++) {
                    zero += '0';
                }
                return (zero + num).slice(-digit);
            },
            availableColumnChagne(){
                $('.app-loader').show();
                let self = this;
                var query = $.param(self.fields);
                self.urldata = '/hr/reports/employees-report?'+query+'&export=excel';
            },

            columnName(text){
                return text.name.replace(/(?:_)/g, ' ');
            },

            onScroll: function (event){
                // let content = event.target;
                // let st = content.scrollTop;
                // let sh = content.scrollHeight;
                // let ch = content.clientHeight;
                // let scrollHeight = Math.ceil(st + ch);
                // if(scrollHeight >= sh && scrollHeight > this.clientHeight){
                //     this.clientHeight = scrollHeight;
                //     this.infinityScroll();
                // }
            },

            ordinal_suffix_of(i) {
                var j = i % 10,
                    k = i % 100;
                if (j == 1 && k != 11) {
                    return i + "st";
                }
                if (j == 2 && k != 12) {
                    return i + "nd";
                }
                if (j == 3 && k != 13) {
                    return i + "rd";
                }
                return i + "th";
            },
            filter() {
                this.displayBackFlag = false;
                if(!this.backgroundFetch){
                    this.loading = true;
                    setTimeout(function(){
                        $('html, body').animate({
                            scrollTop: $("#report-section-container").offset().top
                        }, 2000);
                    }, 500);
                }
                const query = $.param(this.fields);
                if (this.fields.unit_id === null || this.fields.floor_id === null) {
                    $.notify("Please Select Unit", "error");
                } else {

                    axios
                    .post(this.url + "/production-tracking/hourly-production-status", this.fields)
                        .then((response) => {
                            if (response.data.type === "success") {
                                this.tableData = response.data.value;
                
                                this.nthClass = [];
                                if(!this.backgroundFetch) { 
                                    // do the following operation in case of initial request and ignore in case of background fetch
                                    this.largestNthHour = response.data.largest_nth_hour;
                                    let pushAt = 5;
                                    let columns = [
                                        {'sl':1,'name':'line_no'},{'sl':2,'name':'daily_target'},{'sl':3,'name':'average_target'},{'sl':4,'name':'current_target'},{'sl':29,'name':'total_prod'},{'sl':30,'name':'balance_prod'}
                                    ];

                                    let columnsForFields = [
                                        {'sl':1,'name':'line_no'},{'sl':2,'name':'daily_target'},{'sl':3,'name':'average_target'},{'sl':4,'name':'current_target'},{'sl':29,'name':'total_prod'},{'sl':30,'name':'balance_prod'}
                                    ];

                                    this.nthColumns = [];

                                    // push the dynamic ordinal column till largest nth hour entry
                                    for (let i = 1; i <= this.largestNthHour; i++) {
                                        columns.push({'sl':pushAt,'name':this.ordinal_suffix_of(parseInt(i))})
                                        this.nthColumns.push(this.ordinal_suffix_of(parseInt(i)));
                                        pushAt++;
                                    }

                                    pushAt = 5;
                                    // only first ten hour will be active
                                    for (let i = 1; i <= this.largestNthHour; i++) {
                                        if (i > 10) break;
                                        columnsForFields.push({'sl':pushAt,'name':this.ordinal_suffix_of(parseInt(i))})
                                        pushAt++;
                                    }

                                    this.fields.columns = columnsForFields;
                                    this.availcolumn = columns;
                                    this.availableColumn = columns;
                                }

                                this.totalProd = response.data.total_prod;
                                this.lines = response.data.lines;
                                this.daily_target = response.data.daily_target;
                                let responseDataValues = Object.values(this.tableData);
                                
                                let responseDataKeys = Object.keys(this.tableData)

                                // .log(responseDataKeys)
                                this.resultData = [];
                                responseDataValues.map((data, index) => {

                                    let tableRow = {};
                                    tableRow.line_no = this.lines[responseDataKeys[index]];
                                    tableRow.daily_target = this.daily_target[responseDataKeys[index]].target_qty
                                    let averageTarget = (parseFloat(this.daily_target[responseDataKeys[index]].target_qty) / parseFloat(this.daily_target[responseDataKeys[index]].hour));
                                    tableRow.average_target = averageTarget.toFixed(0);
                                    let currentHourTarget = (parseFloat(parseInt(this.daily_target[responseDataKeys[index]].target_qty) - parseInt(this.totalProd[responseDataKeys[index]]))/parseFloat(this.daily_target[responseDataKeys[index]].hour - data.length));
                                    tableRow.current_target = currentHourTarget.toFixed(0);
                                    
                                    let newNthClass = [];
                                    // nth row
                                    for (let i = 0; i <= this.largestNthHour; i++) {
                                        tableRow[this.ordinal_suffix_of(parseInt(i+1))] = data[i] ? data[i].prod_qty : '-';

                                        if (data[i]) {
                                            // console.log("production qty: " + parseInt(data[i].prod_qty))
                                            // console.log("target qty: " + parseInt(this.daily_target[responseDataKeys[index]].target_qty))
                                            if (parseInt(data[i].prod_qty) < averageTarget) {
                                                newNthClass[this.ordinal_suffix_of(parseInt(i+1))] = 'bg-danger text-warning font-weight-bold';
                                            } else {
                                                newNthClass[this.ordinal_suffix_of(parseInt(i+1))] = 'table-success';
                                            }
                                        } else {
                                            newNthClass[this.ordinal_suffix_of(parseInt(i+1))] = 'table-light';
                                        }
                                        
                                    }
                                        // console.log(newNthClass)
                                    this.nthClass.push(newNthClass);
                                    tableRow.total_prod = this.totalProd[responseDataKeys[index]];
                                    tableRow.balance_prod = parseInt(this.daily_target[responseDataKeys[index]].target_qty) - parseInt(this.totalProd[responseDataKeys[index]])

                                    this.resultData.push(tableRow);
                                })

                                // total row calculation
                                let tableRow = {};
                                tableRow.line_no = this.attributes.floors[this.fields.floor_id]
                                tableRow.daily_target = Object.keys(this.daily_target).reduce((sum,key)=>sum+parseFloat(this.daily_target[key].target_qty||0),0)
                                
                                for (let i = 0; i <= this.largestNthHour; i++) {
                                    tableRow[this.ordinal_suffix_of(parseInt(i+1))] = Object.keys(responseDataValues).reduce((sum,key)=>sum+parseFloat(typeof responseDataValues[key][i]!='undefined'?responseDataValues[key][i].prod_qty:0||0),0);
                                }

                                tableRow.total_prod = Object.keys(this.totalProd).reduce((sum,key)=>sum+parseFloat(this.totalProd[key]||0),0);
                                tableRow.balance_prod = Object.keys(this.daily_target).reduce((sum,key)=>sum+parseFloat(this.daily_target[key].target_qty||0),0) - Object.keys(this.totalProd).reduce((sum,key)=>sum+parseFloat(this.totalProd[key]||0),0)

                                this.resultData.push(tableRow);

                                let newNthClass = [];
                                // nth row
                                
                                for (let i = 0; i <= this.availableColumn.length -1; i++) {
                                    newNthClass[this.availableColumn[i].name] = 'table-info';
                                }
                                    // console.log(newNthClass)
                                this.nthClass.push(newNthClass);
                            
                                this.loading = false;
                                this.displayForm = false;

                                if (!this.backgroundFetch) {
                                    this.backgroundFetch = true;
                                    this.continuousCheckForUpdate();
                                }
                                this.displayBackFlag = true;
                            } else {
                                $.notify(response.data.message, response.data.type);
                            }
                        })
                        .catch((error) => {
                            if (error && error.response && error.response.status == 400) {
                                $.notify(error.response.data.message, error.response.data.error);
                            }
                            if (error && error.response && error.response.status == 500) {
                                $.notify(error.response.data.message, error.response.data.error);
                            }
                            this.errors = true;
                        });      
                }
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
                            if(this.floors.length == 0)
                            {
                                $.notify("Floor Data Empty", "error");
                            }
                        })
                        .catch((err) => {
                            console.error(err);
                        });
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
                
            }
        },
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
    .report-section-fixed {
        height: calc(100vh - 260px);
    }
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

    .panel-heading {
        border-bottom: none;
    }

    span.clock {
        text-transform: uppercase;
        /* font-family: 'Orbitron', sans-serif; */
        font-size: 26px;
    }
</style>
