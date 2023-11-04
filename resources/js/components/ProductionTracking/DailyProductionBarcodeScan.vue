<template>
    <div class="container-fluid" style="z-index: 99;">
        <div class="row">
            <div class="col-sm-12">
                <div class="panel iq-card-block iq-card-stretch iq-card-height">
                    <div class="panel-heading d-flex justify-content-between pb-0">
                        <h4 class="card-title text-primary mb-1">
                            <em style="font-size: 18px; font-weight:bold" v-if="attributes.fields.opr_id == '2'">Sewing</em>
                            <em style="font-size: 18px; font-weight:bold" v-if="attributes.fields.opr_id == '3'">Finishing</em>
                            <em style="font-size: 18px; font-weight:bold" v-if="attributes.fields.status == 'Out'"> Production</em>
                            <em style="font-size: 18px; font-weight:bold" v-if="attributes.fields.status == 'In'"> In</em>
                            <span style="font-size: 20px;" class="text-success" > - Line {{ attributes.fields.line_name }} </span>
                        </h4>
                    </div> 
                    <div class="panel-body">
                        <div class="barcode-scan-section">
                            <div class="row justify-content-center">
                                <div class="col-4">
                                    <div class="form-group has-float-label">
                                        <span style="font-size: 25px; margin-top:10px" class="text-danger" >Input: {{ po_info.total_prod_count }} / {{ po_info.target_qty }}</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group has-float-label">
                                        <input type="text" class="form-control" id="barcode" @input="onInputCode" v-model="barcode" placeholder="Scan/Type Barcode" autocomplete="off" autofocus>
                                        <label for="barcode">Barcode</label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group has-float-label">
                                        <p>{{ last_code }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="list_section">
                            <div class="row justify-content-center">
                                <div class="col">
                                    <table class="table table-bordered table-hover table-fixed table-head item-table-head table-quick">
                                        <thead>
                                            <tr>
                                                <th style="vertical-align: middle;" width="5%">SL </th>
                                                <th style="vertical-align: middle;" width="5%">Shade </th>
                                                <th style="vertical-align: middle;" width="7%">Cut No</th>
                                                <th style="vertical-align: middle;" width="7%">Bundle No</th>
                                                <th style="vertical-align: middle;" width="15%">Style</th>
                                                <th style="vertical-align: middle;" width="15%">Color</th>
                                                <th style="vertical-align: middle;" width="10%">Body</th>
                                                <th style="vertical-align: middle;" width="10%">Start Ply</th>
                                                <th style="vertical-align: middle;" width="10%">End Ply</th>
                                                <th style="vertical-align: middle;" width="10%">Qty</th>
                                            </tr>
                                        </thead>
                                        <tbody class="">
                                            <tr v-for="(bundle,k) in result_data">
                                                <td>{{ ++k }}</td>
                                                <td>{{ bundle.shade.toUpperCase().replace("SHADE", "") }}</td>
                                                <td>{{ bundle.cut_no }}</td>
                                                <td>{{ bundle.bundle_no }}</td>
                                                <td>{{ bundle.stl_remarks }}</td>
                                                <td>{{ bundle.po_remarks }}</td>
                                                <td>{{ bundle.body }}</td>
                                                <td>{{ bundle.start_ply }}</td>
                                                <td>{{ bundle.end_ply }}</td>
                                                <td>{{ bundle.qty }}</td>
                                            </tr>
                                            <tr v-if="result_data.length === 0">
                                                <td colspan="9" class="text-center">No data found!</td>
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
        
    </div><!-- /.page-content -->
</template>
<script>

export default {
    name: "ProductionBarCodeScan",
    components: { },
    data() {
        return {
            url: window.location.origin,
            barcode: '',
            last_code: '',
            po_info:{},
            result_data:[]
        };
    },
    props:['attributes'],
    mounted() {        

    },
    created() {
       if(typeof this.attributes.prod_data != 'undefined'){
            this.po_info.total_prod_count = this.attributes.prod_data.prod_qty;
            this.po_info.total_defect_count = this.attributes.prod_data.defect_qty;
            this.po_info.total_reject_count = this.attributes.prod_data.reject_qty;
            this.po_info.target_qty = this.attributes.prod_data.target_qty;
            this.result_data = JSON.parse(JSON.stringify(this.attributes.cut_data));
        } 
    },
    watch: {

    },
    computed: {

    },
    methods: {
        onInputCode(){
            if(this.barcode.length === 11){
                this.insertData();
            }
        },
        insertData(){
            axios.get(this.url+'/production/bundle-barcode-scan-data/',{
                params: {barcode:this.barcode,opr_id:this.attributes.fields.opr_id, status:this.attributes.fields.status}
            })
            .then(response => {
                console.log(response.data)
                $.notify(response.data.message, response.data.type);
                this.last_code = this.barcode;
                this.barcode = '';
                if(response.data.type == 'success'){
                    this.result_data.push(response.data.value);
                    this.po_info.total_prod_count = response.data.total_prod_count;
                }
                
            })
            .catch(error => {
                console.log(error)
                this.errors = true
            });
        }
    }
};
</script>

<style scoped>

</style>