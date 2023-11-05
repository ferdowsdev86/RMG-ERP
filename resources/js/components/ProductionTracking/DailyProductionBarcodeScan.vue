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
                        <div class="row">
                            <div :class="attributes.line_id !== ''?'col-sm-12':'col-sm-9 pr-0'" >
                                <div class="barcode-scan-section">
                                    <div class="row justify-content-center">
                                        <div class="col-4">
                                            <div class="form-group has-float-label">
                                                <span style="font-size: 25px; margin-top:10px" class="text-danger" >Input: {{ po_info.total_prod_count }} / {{ po_info.target_qty }}</span>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="form-group has-float-label">
                                                <input type="text" class="form-control" id="barcode" @input="onInputCode" v-model="barcode" placeholder="Scan/Type Barcode" autocomplete="off" autofocus :readonly="line_id == ''" ref="barcode">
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
                            <div v-if="attributes.line_id === ''" class="col-sm-3">
                                <div class="panel panel-info p-0 m-0" style="height:100%;width:100%;">
                                    <div style="height:300px;">
                                        <qrcode-stream @init="onInit" :camera="camera" @decode="onDecode" :key="_uid" :track="paintBoundingBox" :torch="torchActive" v-if="attributes.line_id === ''">
                                            <div v-show="showScanConfirmation" class="scan-confirmation">
                                                <img :src="`${url}/assets/images/icons/checkmark.png`" alt="Checkmark" style="height:100px;" />
                                            </div>
                                            <div class="loading-indicator" v-if="loading">
                                                Loading...
                                            </div>
                                            <div class="icon-group">
                                                
                                                <a @click="switchCamera" style="margin: 0 15px;">
                                                    <img :src="`${url}/assets/images/icons/camera-switch.png`" alt="switch camera" >
                                                </a>
                                                <a @click="resetAll" style="margin-right:15px;">
                                                    <img :src="`${url}/assets/images/icons/refresh.png`" alt="switch camera" >
                                                </a>
                                                
                                            </div>
                                        </qrcode-stream>
                                    </div>
                                    <h4 v-if="line_id != ''" style="text-align: center; font-size: 30px;">Line: {{ attributes.fields.line_name }}</h4>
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
            result_data:[],
            line_id:'',
            camera: 'front',
            loading: false,
            destroyed: false,
            error: '',
            decodedString: '',
            torchActive: false,
            torchNotSupported: false,
            showScanConfirmation: false,
            noRearCamera: false,
            noFrontCamera: false,
            line_info: {}
        };
    },
    props:['attributes'],
    mounted() {        

    },
    created() {
        // this.$refs.barcode.focus();
        this.line_id = this.attributes.line_id;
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
        icon() {
            if (this.torchActive){
                return `${this.url}/assets/images/icons/torch-on.png`;
            }else{
                return `${this.url}/assets/images/icons/torch-off.png`;
            }    
        }
    },
    methods: {
        onInputCode(){
            if(this.barcode.length === 11){
                this.insertData();
            }
        },
        insertData(){
            axios.get(this.url+'/production/bundle-barcode-scan-data/',{
                params: {barcode:this.barcode,opr_id:this.attributes.fields.opr_id, status:this.attributes.fields.status, line_id: this.line_id}
            })
            .then(response => {
                // console.log(response.data)
                $.notify(response.data.message, response.data.type);
                this.last_code = this.barcode;
                this.barcode = '';
                if(response.data.type == 'success'){
                    this.result_data.push(response.data.value);
                    this.po_info.total_prod_count = response.data.total_prod_count;
                }
                this.$refs.barcode.focus();
            })
            .catch(error => {
                console.log(error)
                this.errors = true
            });
        },
        async onInit( promise ) {
            this.loading = true;
            try {
                const { capabilities } = await promise;

                this.torchNotSupported = !capabilities.torch
            // successfully initialized
            } catch (error) {
                if (error.name === 'NotAllowedError') {
                    this.error = "user denied camera access permisson"
                } else if (error.name === 'NotFoundError') {
                    this.error = "no suitable camera device installed"
                } else if (error.name === 'NotSupportedError') {
                    this.error = "page is not served over HTTPS (or localhost)"
                } else if (error.name === 'NotReadableError') {
                    this.error = "maybe camera is already in use"
                } else if (error.name === 'OverconstrainedError') {
                    this.error = " did you requested the front camera although there is none?"
                } else if (error.name === 'StreamApiNotSupportedError') {
                    this.error = "browser seems to be lacking features"
                }
            } finally {
                this.loading = false;
                this.showScanConfirmation = this.camera === "off"
            }
        },
        async onDecode(decodedString) {
            this.decodedString = decodedString;
            this.pause();
            // await this.timeout(500);
            // this.unpause();
            this.showScanConfirmation = true;
            // console.log(this.decodedString);
            // this.resetAll();
            await this.getLineData(this.decodedString);
        //window.location.replace(decodedString)
        },
        getLineData(data)
        {
            axios.get(this.url+'/production/line-qrcode-scan-data/',{
                params: {data:data,opr_id:this.attributes.fields.opr_id, status:this.attributes.fields.status}
            })
            .then(response => {
                console.log(response.data)
                $.notify(response.data.message,response.data.type);
                if(response.data.type == 'success')
                {
                    if(typeof response.data.value.fields.line_name != 'undefined'){
                        this.attributes.fields.line_name = response.data.value.fields.line_name;
                        this.line_id = response.data.value.fields.line_id;
                    }
                    if(typeof response.data.value.prod_data != 'undefined'){
                        this.po_info.total_prod_count = response.data.value.prod_data.prod_qty;
                        this.po_info.total_defect_count = response.data.value.prod_data.defect_qty;
                        this.po_info.total_reject_count = response.data.value.prod_data.reject_qty;
                        this.po_info.target_qty = response.data.value.prod_data.target_qty;
                        if(typeof response.data.value.cut_data != 'undefined'){
                            this.result_data = JSON.parse(JSON.stringify(response.data.value.cut_data));
                        }else{
                            this.result_data = [];
                        }
                    }
                }
                this.$refs.barcode.focus();
                this.resetAll();
            })
            .catch(error => {
                console.log(error)
                this.errors = true
            });
        },
        paintBoundingBox (detectedCodes, ctx) {
            for (const detectedCode of detectedCodes) {
                const { boundingBox: { x, y, width, height } } = detectedCode

                ctx.lineWidth = 2
                ctx.strokeStyle = '#007bff'
                ctx.strokeRect(x, y, width, height)
            }
        },
        async reload () {
            this.destroyed = true

            await this.$nextTick()

            this.destroyed = false
        },
        unpause () {
            this.camera = 'auto';
        },

        pause () {
            this.camera = 'off';
        },

        timeout (ms) {
            return new Promise(resolve => {
                window.setTimeout(resolve, ms)
            })
        },
        switchCamera () {
            switch (this.camera) {
                case 'auto':
                this.camera = 'front'
                break
                case 'front':
                this.camera = 'rear'
                break
                case 'rear':
                this.camera = 'front'
                break
            }
            console.log(this.camera)
        },
        resetAll()
        {
            this.defectFlag = false;
            // recognition.stop();
            this.decodedString = '';
            this.unpause();
            this.reload();
            this.viewModal = false;
        },
    }
};
window.addEventListener('keydown', function(e) {
    if(e.code === 'Escape'){
        $("#barcode").val('').focus();
    }
});
</script>

<style scoped>

.icon-group{
    position: absolute;
    bottom: 25px;
    margin:0 auto;
    display: flex;
    justify-content: center;
    align-items: center;
    left: 40%;
    width: 20%;
}
.icon-group a {
    background: rgba(255,255,255,0.8);
    border-radius: 5px;
    border: none;
    padding: 2px;
}
.icon-group img {
    width:40px;height:40px;
}
.loading-indicator {
  font-weight: bold;
  font-size: 2rem;
  text-align: center;
}
.scan-confirmation {
    position: absolute;
    top:0;left:0;
    width: 100%;
    height: 100%;
    background-color: rgba(255, 255, 255, .8);
    display: flex;
    flex-flow: row nowrap;
    justify-content: center;
    align-items: center;
}
.scan-confirmation img{
    align-items: center;
}

</style>