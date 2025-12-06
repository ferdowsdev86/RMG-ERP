<template>
    <div class="container-fluid p-0 report-section">
        <div class="col-md-12 p-0">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">

                        <div class="col-md-2">
                            <div class="form-group has-float-label select-search-group has-required">
                                <label for="unit"> Unit </label>
                                <div class="unit-input-div">
                                    <template v-for="(unit,i) in attributes.units">
                                        <input type="radio" :id="`unit_${i}`"
                                            :style="i !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                            v-model="fields.unit_id" :value="unit.hr_unit_id" :key="`unit_${i}`">
                                        {{ unit.hr_unit_short_name }}
                                    </template>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 px-1 ">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.product_id"
                                    :options="Object.values(attributes.products)" label="name"
                                    :reduce="item=>item.id" id="product_id"
                                    placeholder="Type to search product ...">
                                </v-select>
                                <label for="product_id">Item</label>
                            </div>
                        </div>
                        <div class="col-md-2 px-1 ">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.major_category_id"
                                    :options="Object.values(attributes.major_categories)" label="name"
                                    :reduce="item=>item.id" id="major_category_id"
                                    placeholder="Type to search major category ...">
                                </v-select>
                                <label for="major_category_id">Major Category</label>
                            </div>
                        </div>
                        <div class="col-md-2 px-1 ">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.minor_category_id"
                                    :options="fields.major_category_id ? Object.values(attributes.minor_categories).filter(item => Number(item.major_category_id) === Number(fields.major_category_id)) : Object.values(attributes.minor_categories)"
                                    label="name" :reduce="item=>item.id" id="minor_category_id"
                                    placeholder="Type to search minor category ...">
                                </v-select>
                                <label for="minor_category_id">Minor Category</label>
                            </div>
                        </div>
                        <div class="col-md-2 px-1 ">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.floor_id"
                                    :options="fields.unit_id && fields.unit_id !== -1 ? Object.values(attributes.floors).filter(item => Number(item.hr_floor_unit_id) === Number(fields.unit_id)) : Object.values(attributes.floors)"
                                    label="hr_floor_name" :reduce="item=>item.hr_floor_id" id="floor_id"
                                    placeholder="Type to search floor ...">
                                </v-select>
                                <label for="floor_id">Floor</label>
                            </div>
                        </div>
                        <div class="col-md-2 px-1 ">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.line_id"
                                    :options="fields.floor_id ? Object.values(attributes.lines).filter(item => Number(item.hr_line_floor_id) === Number(fields.floor_id)) : Object.values(attributes.lines)"
                                    label="hr_line_name" :reduce="item=>item.hr_line_id" id="line_id"
                                    placeholder="Type to search line ...">
                                </v-select>
                                <label for="line_id">Line No</label>
                            </div>
                        </div>
                        <div class="col-md-2 px-1 ">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <input type="text" class="form-control" v-model="fields.model_no" id="model">
                                <label for="model">Model</label>
                            </div>
                        </div>
                        <div class="col-md-2 px-1 ">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <input type="text" class="form-control" v-model="fields.brand" id="brand">
                                <label for="brand">Brand</label>
                            </div>
                        </div>


                        <div class="col-md-12 text-right">
                            <div class="form-group">
                                <button type="button" class="btn btn-sm btn-primary mr-2" @click="getData()"
                                    title="Search"><i class="fa fa-search"></i></button>
                                <button type="button" class="btn btn-sm btn-danger" @click="refreshTable()"
                                    title="Reset"><i class="fa fa-undo"></i></button>
                            </div>
                        </div>
                        <div class="col-md-12" id="report-section-container">
                            <div v-if="loader">
                                <div class="col">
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
                            <div v-else>
                                <AssetMonitoring v-if="report_data.length" :item="report_data" :fields="fields"/>
                            </div>
                        </div>
                         

                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import AssetMonitoring from './AssetMonitoring.vue';
export default {
    name: 'AssetMonitoringReport',
    components:{AssetMonitoring},
    data() {
        return {
            loader:false,
            report_data:{},
            fields:{
                product_id:null,
                unit_id:null,
                major_category_id:null,
                minor_category_id:null,
                floor_id:null,
                line_id:null,
                model_no:null,
                brand:null,
            },

        };
    },
    props: ['attributes'],

    mounted() {
        this.refreshTable();
    },

    computed:{
        unit_list()
        {
            const arr = [ ...this.attributes.units ];
            return arr.reduce((acc, item) => {
                acc[item.hr_unit_id] = item.hr_unit_short_name;
                return acc;
            }, {});

        },
    },
    methods: {
        refreshTable()
        {
            this.fields = {
                product_id:null,
                unit_id:null,
                major_category_id:null,
                minor_category_id:null,
                floor_id:null,
                line_id:null,
                model_no:null,
                brand:null,
            };
            this.report_data        = {};
            this.fields.unit_id     = this.attributes.default_unit_id;
        },

        async getData() {
            if(!this.fields.unit_id)
            {
                $.notify('Please select unit!','error');
                return;
            }
            this.loader = true;
            this.report_data = {};
            $("html, body").animate(
                {
                    scrollTop: $("#report-section-container").offset().top,
                },
                2000
            );
            await axios
                .get('/accounting/asset-monitoring-report-data', {params:this.fields})
                .then((res) => {
                    this.loader = false;
                    this.report_data = res.data;
                    
                })
                .catch((err) => {
                    this.loader = false;
                    console.log(err);
                });

        },
        // printReport() {
        //     var base_url = window.location.origin;
        //     var print = new SimplePrint({
        //         styles: [
        //             base_url + "/assets/css/print/commercial/dynamic-report.css",
        //         ],
        //     });

        //     print.render(document.getElementById("report-section"));
        // },
        // excelDownload() {
        //     var myBlob =  new Blob( [$("#report-section").html()] , {type:'application/vnd.ms-excel'});
        //     var url = window.URL.createObjectURL(myBlob);
        //     var a = document.createElement("a");
        //     document.body.appendChild(a);
        //     a.href = url;
        //     a.download = "Shipment-Cost-Analysis-Report.xls";
        //     a.click();
        //     setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        // },
    },

};
</script>

<style scoped>

th, td{
    vertical-align: middle !important;
}
/* place in your component stylesheet or global CSS */


.unit-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px;
    width: 240px;
}
.amount-head{
    position: absolute;
    top: -2px;
    left: 1px !important;
    height: 15px;
    width: 30px;
    background: white;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
}
.custom-table th,
.custom-table td{
    font-size: 11px !important;
    white-space: nowrap !important;
}
.sticky-head
{
    position: sticky;
    top: 0;
    z-index: 999;
    color: black;
}
.sticky-head2
{
    position: sticky;
    top: 30px;
    z-index: 999;
    color: black;
}
.sticky-head3
{
    position: sticky;
    top: 60px;
    z-index: 999;
    color: black;
    background-color: #fff;
}
.sticky-head4
{
    position: sticky;
    top: 90px;
    z-index: 999;
    color: black;
    background-color: #fff;
}
.sticky-footer
{
    position: sticky;
    bottom: 0;
    z-index: 999;
    color: black;
    background-color: #fff;
}

</style>
