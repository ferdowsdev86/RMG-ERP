<template>
    <div>
        <div class="container-fluid p-0 report-section">
            <div class="col-md-12 p-0">
                <div class="panel panel-info">
                    <div class="panel-header bg-azure">
                        <h2 class="panel-title py-2 px-4 font-weight-bold">Cash Budget Report</h2>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group has-float-label select-search-group">
                                    <v-select
                                        v-model="fields.unit_id"
                                        :options="units" multiple
                                        label="hr_unit_short_name"
                                        :reduce="(unit) => unit.hr_unit_id"
                                        placeholder="Choose Unit..."
                                    ></v-select>
                                    <label for="unit"> Unit </label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label select-search-group">
                                    <input type="date" class="form-control" v-model="fields.from_date">
                                    <label>From Date</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label select-search-group">
                                    <input type="date" class="form-control" v-model="fields.to_date">
                                    <label>To Date</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-primary btn-sm" @click="getData">
                                    <i class="fa fa-search"></i>
                                    <!-- <i class="fa fa-spin fa-spinner"></i> -->
                                </button>
                            </div>
                            <div class="col-md-4 text-right">
                                <!-- <button type="button" class="btn btn-md btn-warning mr-2 hidden-print" @click="printReport">
                                    <i class="fa fa-print"></i>
                                </button> -->
                                <button type="button" class="btn btn-md btn-success mr-2 hidden-print" @click="excelDownload">
                                    <i class="fa fa-file-excel-o"></i>
                                </button>
                            </div>
                        </div>
                        <template v-if="data_loader">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="panel">
                                        <div class="panel-body pt-5">
                                            <div class="pageload report-section-fixed">
                                                <div class="animationLoading">
                                                    <div id="container-loader">
                                                        <div id="one"></div>
                                                        <div id="two"></div>
                                                        <div id="three"></div>
                                                    </div>
                                                    <div id="four"></div>
                                                    <div id="five"></div>
                                                    <div id="six"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <div class="row" v-else>                            
                            <div class="col-lg-12">
                                <table class="table table-bordered" id="report-section">
                                    <thead>
                                        <tr class="text-center bg-primary">
                                            <th>Sl</th>
                                            <th>Unit</th>
                                            <th>Cost Center</th>
                                            <th>COA</th>
                                            <th>Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(dt, i) in report_data" :key="i">
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td class="text-center">{{ dt.unit }}</td>
                                            <td>{{ dt.cost_center }}</td>
                                            <td>{{ dt.coa_name }}</td>
                                            <td class="text-right">{{ numberFormat(dt.credit) }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" class="text-right font-weight-bold">Total</td>
                                            <td class="text-right font-weight-bold">{{ numberFormat(get_total) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import * as XLSX from 'xlsx';
import moment from 'moment';
export default {
    name:'MonthlyBudgetReport',
    data() {
        return {
            data_loader:false,
            report_data:{},
            fields:{
                unit_id: [],
                from_date:'',
                to_date:''
            },
        };
    },
    props: ['units'],
    created() {
        this.units.push({hr_unit_id:-1,hr_unit_name:'All Unit'});
        this.getData();
    },
    computed:{
        get_total() {
            if(this.report_data && parseInt(this.report_data.length) > 0){
                return this.report_data.reduce((total, item) => {
                    return total + parseFloat(item.credit);
                }, 0);    
            }

            return 0;
        }
    },
    methods: {
        async getData() {
            let flag = false;
            // if(!this.fields.unit_id){
            //     flag = true;
            //     $.notify('Please select unit!','error');
            // }

            // if(!flag){
                this.data_loader = true;
                this.report_data = {};
                // $("html, body").animate(
                //     {
                //         scrollTop: $("#report-section-container").offset().top,
                //     },
                //     2000
                // );
                await axios.get('/accounting/cash-budget-data', {params: this.fields})
                .then((res) => {
                    console.log(res);
                    this.report_data = res.data;                    
                    this.data_loader = false;
                })
                .catch((err) => {
                    console.log(err);
                });
            // }
        },

        refreshTable() {
            this.fields.unit_id = null;
            this.report_data = {};
        },

        dateFormat(date){
            return moment(date).format('DD-MMM-YYYY');
        },
        numberFormat(value){
            return new Intl.NumberFormat('en-IN').format(value);
        },
        printReport(){
            window.print();
        },
        excelDownload(){
            //Prepare the sheet data (2D array)
            const sheetData = [];

            //Custom Title Row
            sheetData.push(['Cash Budget Report']);

            //Empty Row
            sheetData.push([]);

            //Header Row (from object keys)
            const headers = Object.keys(this.report_data[0]);
            sheetData.push(headers);

            //Data Rows
            this.report_data.forEach(row => {
                sheetData.push(Object.values(row));
            });
            
            sheetData.push(['', '', '', 'Total', this.get_total]);
            
            // 1. Convert JSON to worksheet
            // const worksheet = XLSX.utils.json_to_sheet(this.report_data);
            const worksheet = XLSX.utils.aoa_to_sheet(sheetData);

            // 2. Create workbook
            const workbook = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');

            // 3. Generate Excel buffer
            const excelBuffer = XLSX.write(workbook, {
                bookType: 'xlsx',
                type: 'array'
            });

            // 4. Create Blob from buffer
            const blob = new Blob([excelBuffer], {
                type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            });

            // 5. Create a temporary link to trigger download
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'cash-budget-report.xlsx';
            document.body.appendChild(link);
            link.click();

            // 6. Clean up
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        }
    }
}
</script>

<style scoped>
.sticky-head{
    position:sticky;
    top:0;
    background: #fff;
}
.sticky-head2{
    position:sticky;
    bottom:0;
    background: #fff;
}
th, td{
    vertical-align: middle !important;
}
.p-top-30{
    top: 30px !important;
}
.bg-azure{
    background: azure;
}
</style>