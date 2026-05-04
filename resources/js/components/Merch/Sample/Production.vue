<template>
    <div>
        <div v-if="!fields.stage" class="operation-page">
            <div class="operation-wrapper">
                <div class="operation-header">
                    <h4>Sample Production</h4>
                    <p>Select an operation type to continue</p>
                </div>

                <div class="operation-grid">
                    <a
                        v-for="item in operations"
                        :key="item.type"
                        class="operation-card"
                        :class="item.className"
                        :href="url+'/merch/sample/daily_production?stage='+item.title"
                    >
                        <!-- <div class="icon-box">
                            <img :src="url + item.icon" :alt="item.title">
                        </div> -->
                        <div class="icon-box">
                            <i :class="item.icon"></i>
                        </div>

                        <div class="operation-info">
                            <h5>{{ item.title }}</h5>
                            <span class="badge">{{ item.subtitle }}</span>
                        </div>

                        <i class="fa fa-angle-right arrow-icon"></i>
                    </a>
                </div>
            </div>
        </div>
        <div v-else class="container-fluid p-0" style="z-index: 99;">
            <div v-if="pageLoader" class="panel">
                <div class="panel-body">
                    <div class="pageload report-section-fixed">
                        <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                    </div>
                </div>
            </div>
            <div v-else>
                <div class="row">
                    <div :class="scan_category === 'camera'?'col-sm-5':'col-sm-7'">
                        <div class="panel iq-card-block iq-card-stretch iq-card-height">
                            <div class="panel-heading d-flex justify-content-between pb-2">
                                <a class="btn btn-sm btn-outline-success pull-left" :href="url+'/merch/sample/daily_production'"><i class="fa fa-angle-double-left"></i> Back </a>
                                <h4 class="card-title text-primary mb-1 text-center">
                                    <em style="font-size: 18px; font-weight:bold">{{ fields.stage }}</em>
                                </h4>
                                <a v-if="['Sewing Completed', 'Finishing'].includes(fields.stage)" class="btn btn-sm btn-outline-primary pull-right" @click="singleDefect()"><i class="fa fa-exclamation-circle"></i> Defect / Reject </a>
                            </div> 
                            <div class="panel-body">
                                <table class="table table-bordered mb-0" style="width: 100%;" v-if="po_info !== null && po_info !== '' && scan_category === 'camera'">
                                    <tbody>
                                        <tr style="background-color: inherit;">
                                            <th scope="row" style="width: 20%; font-size: 15px;">SRF </th>
                                            <td>
                                                <span style="font-size: 24px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ po_info.order_code }} </span>
                                            </td>
                                        </tr>
                                        <tr style="background-color: inherit;">
                                            <th scope="row" style="width: 20%; font-size: 15px;">Style </th>
                                            <td>
                                                <span style="font-size: 24px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ po_info.stl_no }} </span>
                                            </td>
                                        </tr>
                                        <tr style="background-color: inherit;">
                                            <th scope="row" style="width: 20%; font-size: 15px;">Order </th>
                                            <td>
                                                <span style="font-size: 24px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ po_info.stl_no }} </span>
                                            </td>
                                        </tr>
                                        <tr style="background-color: inherit;">
                                            <th scope="row" style="font-size: 15px;">Color</th>
                                            <td>
                                                <span style="font-size: 22px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ po_info.color_name }} </span>
                                            </td>
                                        </tr>
                                        
                                    </tbody>
                                </table>
                                <table class="table table-bordered mb-0" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th> &nbsp; </th>
                                            <th style="font-size: 13px;">Today</th>
                                            <th style="font-size: 13px;"> Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td style="font-size: 15px;">Production</td>
                                            <td>
                                                <span style="font-size: 25px;" class="text-danger" >{{ requisition_info?.data?.today_prod }}</span>
                                            </td>
                                            <td>
                                                <span style="font-size: 25px;" class="text-danger" >{{ requisition_info?.data?.total_prod }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="font-size: 15px;">Defect</td>
                                            <td>
                                                <span style="font-size: 25px;" class="text-danger" >{{ requisition_info?.data?.today_defect }}</span>
                                            </td>
                                            <td>
                                                <span style="font-size: 25px;" class="text-danger" >{{ requisition_info?.data?.total_defect }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="font-size: 15px;">Reject</td>
                                            <td>
                                                <span style="font-size: 25px;" class="text-danger" >{{ requisition_info?.data?.today_reject }}</span>
                                            </td>
                                            <td>
                                                <span style="font-size: 25px;" class="text-danger" >{{ requisition_info?.data?.total_reject }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div> 
                    </div>
                    <div :class="scan_category === 'camera'?'col-sm-7':'col-sm-5'">
                        <div class="panel panel-info p-0 m-0" style="height:100%;width:100%;">
                            <qrcode-stream @init="onInit" :camera="camera" @decode="onDecode" :key="_uid" :track="paintBoundingBox" :torch="torchActive"  v-if="!destroyed && scan_category === 'camera'">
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
                                    <a @click="showNavBar" class="showmenu">
                                        <img :src="`${url}/assets/images/icons/hamburger.png`" alt="hamburger menu" >
                                    </a>
                                </div>
                            </qrcode-stream>
                            <div v-else-if="scan_category === 'machine'" class="p-5" style="    padding-top: 15px !important;">
                                <div class="form-group has-float-label mb-0">
                                    <input v-model="qrcodedata" id="qrcode-box" v-on:keyup.enter="onEnterQrcode" class="form-control qrcode-box" autofocus  ref="qrcodedata">
                                    <label for="qrcode-box"> QrCode Input </label>
                                </div>
                                <table class="table table-bordered mb-0 mt-1" style="width: 100%;" v-if="po_info !== null && po_info !== ''">
                                    <tbody>
                                        <tr style="background-color: inherit;">
                                            <th scope="row" style="font-size: 13px; padding: 5px;">
                                                SRF
                                            </th>
                                            <td>
                                                <span class="text-success" style="font-size: 26px;">{{ requisition_info?.info?.req_no }}</span>
                                            </td>
                                        </tr>
                                        <tr style="background-color: inherit;">
                                            <th scope="row" style="width: 20%; font-size: 13px; padding: 5px;">Style </th>
                                            <td>
                                                <span style="font-size: 16px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ requisition_info?.info?.style_code }} </span>
                                            </td>
                                        </tr>
                                        <tr style="background-color: inherit;">
                                            <th scope="row" style="width: 20%;  font-size: 13px; padding: 5px;">Order </th>
                                            <td>
                                                <span style="font-size: 24px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ requisition_info?.info?.order_code }} </span>
                                            </td>
                                        </tr>
                                        
                                        <tr style="background-color: inherit;">
                                            <th scope="row" style="font-size: 13px; padding: 5px;">Color</th>
                                            <td>
                                                <span style="font-size: 22px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ requisition_info?.info?.color_name }}</span>
                                            </td>
                                        </tr>
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- modal for defect -->
                <div class="modal fade apps-modal" id="defect-details" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content" style="min-height: 100px; width: 98%; left: 1%; top: 0px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;">
                            <div class="panel">
                                <div class="panel-heading">
                                    
                                    <div class="row">
                                        <div class="col-4 pr-0">
                                            <div class="form-group has-float-label mb-0">
                                                <input v-model="modalqrcodedata" id="qrcode-box-modal" @keyup.enter="onEnterQrcodeModal" class="form-control qrcode-box" autofocus ref="modalqrcodedata">
                                                <label for="qrcode-box-moal"> QrCode Input </label>
                                            </div>
                                        </div>
                                        <div class="col-7 pr-0">
                                            <div class="po_section invoiceBody">
                                                <div class="po_invoice-details mt25 row">
                                                    
                                                    <div class="col-6 pb-0">
                                                        <ul class="list-unstyled mb0 pull-right issue-right">
                                                            <li><h4><strong class="fz-12">SRF :</strong> {{ requisition_info?.info?.req_no }}</h4></li>
                                                            <li><h4><strong class="fz-12">Order :</strong> {{ requisition_info?.info?.order_code }}</h4></li>
                                                        </ul>
                                                    </div>
                                                    <div class="well col-6 pb-0">
                                                        <ul class="list-unstyled mb0">
                                                            <li><h4><strong class="fz-12">Style :</strong>  {{ requisition_info?.info?.style_code }}</h4></li>
                                                            <li><h4><strong class="fz-12">Color :</strong>  {{ requisition_info?.info?.color_name }}</h4></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-1">
                                            <button type="button" class="btn btn-sm btn-danger close text-black" data-dismiss="alert" aria-label="Close" @click="onClickClose" style="font-size: 15px; padding: 5px 10px;"><span aria-hidden="true">&times;</span></button>
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="panel-body">
                                    <form>
                                        <div class="alert alert-danger alert-dismissible" role="alert" id="alert-section" style="display:none;"><button type="button" class="close text-black" data-dismiss="alert" aria-label="Close" @click="onClickClose" style="top:0"><span aria-hidden="true">&times;</span></button> <p id="alert-message"></p></div>
                                        
                                        <div class="row justify-content-center">
                                            <div class="col pb-0 pt-1 defect-section-part">
                                                <div class="non-scan-part">
                                                    
                                                    <div class="other_defect_section">
                                                        <div class="mb-2" style="overflow: auto;">
                                                            <a class="btn btn-sm btn-success pull-left ml-2" @click="increment('2')"><i class="fa fa-exclamation-circle"></i> Defect &nbsp; </a>
                                                            <button type="button" class="btn btn-sm ml-5 iq-bg-primary text-center pull-center">
                                                               Defect Count <span class="badge badge-primary ms-2">{{ select_issue.length }}</span>
                                                               </button>
                                                            <a class="btn btn-sm btn-danger pull-right mr-2" @click="increment('3')"><i class="fa fa-times-circle"></i> Reject &nbsp; &nbsp;</a>
                                                        </div>
                                                        
                                                        <hr>
                                                        <div class="defect_list" style="overflow: auto; height: calc(100vh - 300px);">
                                                            
                                                            <div class="row" style="width:99%">
                                                              <div class="col-2">
                                                                <div class="list-group" id="list-tab" role="tablist" style="height: calc(100vh - 315px); overflow:auto;">
                                                                  <a v-for="(lis,lk) in attributes?.defect_process" class="list-group-item list-group-item-action" :class="lk===0?'active':''" :id="'list-'+lk+'-list'" data-toggle="list" :href="'#list-'+lk" role="tab" :aria-controls="lk" style="padding: 4px;">{{ lis.name }}</a>
                                                                </div>
                                                              </div>
                                                              <div class="col-10">
                                                                <div class="tab-content" id="nav-tabContent">
                                                                    <div v-for="(lis,lk) in attributes?.defect_process" class="tab-pane fade" :class="lk===0?'show active':''" :id="'list-'+lk" role="tabpanel" :aria-labelledby="'list-'+lk+'-list'">
                                                                        <div class="row">
                                                                            <div class="col-3 mb-0 pb-0" v-for="(p,lpk) in attributes?.defect_parts">
                                                                                <ul class="list-group">
                                                                                    <li class="list-group-item" style="padding: 8px; padding-right: 0px;">
                                                                                        <div class="custom-control custom-checkbox">
                                                                                            <input type="checkbox" class="custom-control-input" :id="'grid'+lk+'_'+lpk" v-model="select_issue" :value="lis.id+'-'+p.id">
                                                                                            <label class="custom-control-label w-100" :for="'grid'+lk+'_'+lpk">{{ p.name }}</label>
                                                                                        </div>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>  
                                                                    </div>
                                                                </div>
                                                              </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div v-if="modal_po" class="overlay-defect"></div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div> 
                        </div>
                    </div>
                </div>
            </div><!-- /.page-content -->
        </div>   
    </div>
</template>

<script>
export default {
    name: "SampleProduction",
    // props: ['attributes'],
    data() {
        return {
            url: window.location.origin,
            pageLoader: true,
            stage: null,
            attributes: null,
            fields: {
                unit_id: '',
                stage: null
            },
            operations: [
                {
                    type: 1,
                    title: 'Cutting',
                    subtitle: 'Cutting production entry',
                    icon: 'fa fa-scissors',
                    className: 'cutting-card'
                },
                {
                    type: 2,
                    title: 'Sewing In',
                    subtitle: 'Input to sewing line',
                    icon: 'fa fa-sign-in',
                    className: 'sewing-in-card'
                },
                {
                    type: 3,
                    title: 'Sewing Completed',
                    subtitle: 'Output from sewing line',
                    icon: 'fa fa-check',
                    className: 'sewing-complete-card'
                },
                {
                    type: 4,
                    title: 'Wash Send',
                    subtitle: 'Send to washing',
                    icon: 'fa fa-share',
                    className: 'wash-send-card'
                },
                {
                    type: 5,
                    title: 'Wash Receive',
                    subtitle: 'Receive from washing',
                    icon: 'fa fa-reply',
                    className: 'wash-receive-card'
                },
                {
                    type: 6,
                    title: 'Finishing',
                    subtitle: 'Finish process',
                    icon: 'fa fa-cube',
                    className: 'finishing-card'
                },
                {
                    type: 7,
                    title: 'Buyer Submission',
                    subtitle: 'Final process',
                    icon: 'fa fa-bold',
                    className: 'buyer-submission-card'
                }
            ],
            camera: 'front',
            loading: false,
            destroyed: false,
            error: '',
            qrcodedata: '',
            modalqrcodedata:'',
            decodedString: '',
            torchActive: false,
            torchNotSupported: false,
            showScanConfirmation: false,
            noRearCamera: false,
            noFrontCamera: false,
            requisition_info:{
                info: null,
                data: null
            },
            po_info:{},
            info:[],
            viewModal:false,
            QRValue: null,
            defectFlag: false,
            causes_defect:['Hem Pleat', 'Cuff Pleat', 'Wrong Grain Line', 'Process Missing', 'Lob Uneven', 'Nose up down', 'Slanted Bartack', 'Hi-low', 'Raw Edge', 'Skip Stitch', 'Collar Downstitch'],
            select_issue:[],
            noteContent: '',
            isRecording:false,
            check_rec: '',
            opr_id: 2,
            status: 'Out',
            scan_category: 'machine',
            select_category: 'front',
            modal_po: true
        };
    },
    created() {
        const params = new URLSearchParams(window.location.search);
        this.fields.stage = params.get('stage');
        if(this.fields.stage !== null) {
            this.loadAttributes();
        }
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
        loadAttributes() {
            this.pageLoader = true;
            axios.get(this.url+'/merch/sample/load-attributes')
            .then(response => {
                this.attributes = response.data;
                this.pageLoader = false;
            })
            .catch(error => {
                console.log(error)
            });
        },
        operatioType(type) {
            console.log('Selected Operation:', type);
        },
        defectBtn(){
            this.defectFlag = true;
        },
        prevBtn(){
            this.defectFlag = false;
        },
        onChangeList(data){
            console.log(data)
            // this.select_issue.push(data)
        },

        async onInit( promise ) {
            this.loading = true;
            try {
                const { capabilities } = await promise;

                this.torchNotSupported = !capabilities.torch
            // successfully initialized
            } catch (error) {
                if (error.name === 'NotAllowedError') {
                    this.error = "user denied camera access permission"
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
            await this.getPoData(this.decodedString, 'camera', 'front');
        //window.location.replace(decodedString)
        },
        async singleDefect() {
            // console.log('defect');
            $('#defect-details').modal('show');
            this.select_category = 'modal';
            this.modal_po = true;
            // this.modalqrcodedata
            this.po_info = {};
            setTimeout(() => {
                this.$refs.modalqrcodedata.focus();
            }, 800);
            
        },
        async onEnterQrcodeModal() {
            // console.log(this.modalqrcodedata);
            let qrCodeX = this.modalqrcodedata;
            if(this.modalqrcodedata !== null && this.modalqrcodedata !== ''){
                await this.getSrfData(qrCodeX, 'machine', 'modal');
            }
            this.modalqrcodedata = '';
        },
        async onEnterQrcode() {
            // console.log(this.qrcodedata);
            let qrCode = this.qrcodedata;
            if(this.qrcodedata !== null && this.qrcodedata !== ''){
                $('.app-loader').show();
                await this.getSrfData(qrCode, 'machine', 'front');
            }
            this.qrcodedata = '';
        },
        getSrfData(data, type, cat)
        {
            axios.get(this.url+'/merch/sample/srf-qrcode-scan-data',{
                params: {data:data,stage:this.fields.stage}
            })
            .then(response => {
                $('.app-loader').hide();
                if(cat != 'front' || response.data.type != 'success') {
                    $.notify(response.data.message, response.data.type);
                }
                if(response.data.type == 'success')
                {
                    this.requisition_info = response.data.values;
                    if(cat == 'front') {
                        this.increment(1)
                    } else{
                        this.modal_po = false;
                    }
                    this.qrcodedata = null;
                    this.modalqrcodedata = null;
                }
                
            })
            .catch(error => {
                console.log(error)
                this.errors = true
            });
        },
        async increment(action_type) {
            let flag = 0;
            if(action_type == 3){
                if (!confirm("Are you sure you rejected the product?")) {
                    flag = 1;
                }
            }
            let defect_point = null;
            if(action_type == 2){
                if(this.select_issue.length === 0){
                    $.notify('No Defect Point found!', 'error');
                    flag = 1;
                }

                defect_point = this.select_issue;
            }
            if(flag == 0){
                $(".app-loader").show();
                await axios.post(`${this.url}/merch/sample/daily_production_entry`, { req_id: this.requisition_info.info.req_id, serial: this.requisition_info.info.serial,stage:this.fields.stage, type: action_type, defect_point: defect_point })
                    .then(response => {
                        $(".app-loader").hide();
                        // console.log(response.data)
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type && response.data.type == 'success') {
                            this.select_issue = null;
                            this.requisition_info = response.data.values;
                            this.resetAll();
                            $('#defect-details').modal('hide');
                            if(this.scan_category === 'machine'){
                                this.resetQrCode();
                            }
                        }
                    })
                    .catch(err => {
                        if (err.response && err.response.status == 400) {
                            $.notify(err.response.data.message, "error");
                            
                            // console.log("Increment operation failed!")
                        }
                        this.resetAll();
                        $(".app-loader").hide();
                        
                        $('#defect-details').modal('hide');
                        this.isRequestOpen = true;
                        if(this.scan_category === 'machine'){
                            this.resetQrCode();
                        }
                    })
            }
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
        resetQrCode()
        {
            this.reload();
            this.viewModal = false;
            this.qrcodedata = '';
            this.modalqrcodedata = '';
            this.$refs.qrcodedata.focus();
        },
        onClickClose(){
            $("#defect-details").modal('hide');
            setTimeout(() => {
                this.resetQrCode();
            }, 500);
        },
        showNavBar()
        {
            $('body').toggleClass('sidebar-main');
        }
    },
    mounted() {
      if (this.fields.stage !== null && this.scan_category === 'machine') {
        this.$nextTick(() => {
          if (this.$refs.qrcodedata) {
            this.$refs.qrcodedata.focus();
          }
        });
      }
    }
};
window.addEventListener('keydown', function(e) {
    // console.log(e.code);
    if(e.code === 'Escape' || e.code === 'Tab'){
        $("#qrcode-box").val('').focus();
    }
});
</script>

<style scoped>
.operation-page {
    min-height: calc(100vh - 80px);
    background: #f4f7fb;
    padding: 25px 15px;
    padding-top: 0px;
}

.operation-wrapper {
    max-width: 1050px;
    margin: 0 auto;
}

.operation-header {
    text-align: center;
    margin-bottom: 25px;
}

.operation-header h4 {
    font-size: 26px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 5px;
}

.operation-header p {
    font-size: 14px;
    color: #6b7280;
    margin: 0;
}

.operation-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
}

.operation-card {
    position: relative;
    display: flex;
    align-items: center;
    gap: 16px;
    min-height: 125px;
    padding: 22px;
    border-radius: 14px;
    background: #fff;
    cursor: pointer;
    overflow: hidden;
    border: 1px solid rgba(0,0,0,0.05);
    box-shadow: 0 8px 22px rgba(15, 23, 42, 0.08);
    transition: all 0.25s ease;
}

.operation-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 35px rgba(15, 23, 42, 0.14);
}

.icon-box {
    width: 72px;
    height: 72px;
    border-radius: 18px;
    background: rgba(255,255,255,0.65);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.icon-box img {
    width: 52px;
    height: 52px;
    object-fit: contain;
}

.operation-info h5 {
    font-size: 20px;
    font-weight: 800;
    color: #111827;
    margin: 0 0 6px;
    letter-spacing: .5px;
}

.operation-info span {
    font-size: 13px;
    color: #4b5563;
}

.arrow-icon {
    position: absolute;
    right: 18px;
    font-size: 26px;
    color: rgba(17,24,39,.45);
}



@media (max-width: 768px) {
    .operation-grid {
        grid-template-columns: 1fr;
    }

    .operation-card {
        min-height: 110px;
        padding: 18px;
    }

    .operation-header h4 {
        font-size: 22px;
    }

    .operation-info h5 {
        font-size: 18px;
    }
}
.icon-box i {
    font-size: 28px;
}
.cutting-card .icon-box i { color: #0ea5a4; }
.sewing-in-card .icon-box i { color: #3b82f6; }
.sewing-complete-card .icon-box i { color: #8b5cf6; }
.wash-send-card .icon-box i { color: #ef4444; }
.wash-receive-card .icon-box i { color: #06b6d4; }
.finishing-card .icon-box i { color: #22c55e; }
.buyer-submission-card .icon-box i { color: #c5c222; }

.cutting-card {
    background: linear-gradient(135deg, #c7f0f2, #ffffff);
    border-left: 5px solid #0ea5a4;
}

.sewing-in-card {
    background: linear-gradient(135deg, #dbeafe, #ffffff);
    border-left: 5px solid #3b82f6;
}

.sewing-complete-card {
    background: linear-gradient(135deg, #e9d5ff, #ffffff);
    border-left: 5px solid #8b5cf6;
}

.wash-send-card {
    background: linear-gradient(135deg, #fee2e2, #ffffff);
    border-left: 5px solid #ef4444;
}

.wash-receive-card {
    background: linear-gradient(135deg, #cffafe, #ffffff);
    border-left: 5px solid #06b6d4;
}

.finishing-card {
    background: linear-gradient(135deg, #dcfce7, #ffffff);
    border-left: 5px solid #22c55e;
}
.buyer-submission-card {
    background: linear-gradient(135deg, #f8fcdc, #ffffff);
    border-left: 5px solid #c5c222;
}
.operation-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 35px rgba(0,0,0,0.12);
    border-left-width: 8px;
}
.badge {
    background: rgba(0,0,0,0.05);
    font-size: 11px;
    padding: 2px 6px;
    border-radius: 6px;
    margin-left: 6px;
}
.table.item-table-head th {
    background: #eaeaea;
}
.fz-9{
    font-size:9px;
}
.fz-8{
    font-size:8px;
}
.defect-section-part{
    position: relative;
}
.overlay-defect{
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: .7;
    background: #767676;
    border-radius: 10px;
    z-index: 2;
}
.modal-open .apps-modal .modal-dialog{
    max-width:100%;
}
.qrcode-box{
    height:70px !important;
}
.qrcode-box:focus{
    outline: none !important;
    border: 2px solid #3ae702;
    box-shadow: 0 0 30px #53c823;
}
.fz-20{
    font-size:20px;
}
.modal-open .apps-modal .modal-dialog {
    left: unset;
}
.invoiceBody {
    background: #eee;
    padding: 10px;
}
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
.floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: white;
    padding: 0px 5px 5px 5px;
    font-weight: 500;
}
.bordered {
    border: 1px #ccc solid;
}
.sticky-head{
    position: sticky;
    top: 0;
    background: #0796a5;
    color: white;
    z-index: 1055;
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
  width:100%;
  background-color: inherit;
  z-index: 1055;
  background: #fff;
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
  z-index: 99999;
}
</style>