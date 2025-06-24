<template>
    <div class="container-fluid" style="z-index: 99;">
        <div class="row">
            <div class="col-sm-12">
                <div class="panel iq-card-block iq-card-stretch iq-card-height">
                    <div class="panel-heading d-flex justify-content-between pb-0">
                        <h4 class="card-title text-primary mb-1">
                            <a v-if="attributes.fields.opr_id == '2' && attributes.fields.status == 'In'" :href="url+'/production/production-scan-input?opr_id=2&floor_id='+attributes.fields.floor_id+'&scan_category='+attributes.fields.scan_category" class="btn btn-sm btn-outline-danger"> <i class="fa fa-angle-double-left"></i> Back </a>
                            <em style="font-size: 18px; font-weight:bold" v-if="attributes.fields.opr_id == '2'">Sewing</em>
                            <em style="font-size: 18px; font-weight:bold" v-if="attributes.fields.opr_id == '3'">Finishing</em>
                            <em style="font-size: 18px; font-weight:bold" v-if="attributes.fields.status == 'Out'"> Production</em>
                            <em style="font-size: 18px; font-weight:bold" v-if="attributes.fields.status == 'In'"> In</em>
                            <span style="font-size: 20px;" class="text-success" > - Line {{ attributes.fields.line_name }}</span>
                            &nbsp;
                            <a 
                              v-if="attributes.fields.scan_category == 'camera'" 
                              class="btn btn-sm btn-outline-success" 
                              @click="toggleCameraFacing"
                            >
                              <i :class="currentFacingMode === 'user' ? 'fa fa-camera' : 'fa fa-camera-retro'"></i>
                            </a>
                            <b class="fwb ml-5" :class="bundle_error.type == 'success'?'text-success':'text-danger'">{{ bundle_error.msg }}</b>
                        </h4>
                    </div> 
                    <div class="panel-body">
                        <div class="row">
                            <div :class="attributes.line_id !== ''?'col-sm-12':'col-sm-9 pr-0'" >
                                <div class="barcode-scan-section">
                                    <div class="row">
                                        <div class="col-4 pr-0 pb-0">
                                            <div class="form-group has-float-label">
                                                <span style="font-size: 22px; margin-top:10px" class="text-danger" >Input: {{ po_info.total_prod_count }} / {{ po_info.target_qty }}</span>
                                            </div>
                                        </div>
                                        <div class="col-5 pr-0 pb-0">
                                            <div class="form-group has-float-label">
                                                <input type="text" class="form-control qrcode-box" id="barcode" @keyup.enter="insertData" v-model="barcode" placeholder="Scan/Type Barcode" autocomplete="off" autofocus :readonly="line_id == ''" ref="barcode">
                                                <label for="barcode">Barcode</label>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group has-float-label">
                                                <p><a @click="onClickShowQR()">{{ last_code }}</a></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row justify-content-center" v-if="attributes.fields.scan_category == 'camera'">
                                      <div class="col-auto p-0">
                                        <div
                                          v-show="isScanning"
                                          id="scanner"
                                          class="scanner-box qr-frame"
                                        ></div>
                                      </div>
                                    </div>
                                </div>
                                <div class="list_section">
                                    <div class="row justify-content-center">
                                        <div class="col">
                                            <div class="list_table" style="min-height: calc(100vh - 250px); overflow:auto;">
                                                <table class="table table-bordered table-hover table-fixed table-head item-table-head table-quick">
                                                    <thead>
                                                        <tr>
                                                            <th style="vertical-align: middle;" width="5%">SL </th>
                                                            <th style="vertical-align: middle;" width="5%">Shade </th>
                                                            <th style="vertical-align: middle;" width="7%">Cut No</th>
                                                            <th style="vertical-align: middle;" width="7%">Bundle No</th>
                                                            <th style="vertical-align: middle;" width="12%">PO</th>
                                                            <th style="vertical-align: middle;" width="12%">Style</th>
                                                            <th style="vertical-align: middle;" width="12%">Color</th>
                                                            <th style="vertical-align: middle;" width="10%">Body</th>
                                                            <th style="vertical-align: middle;" width="7%">Start Ply</th>
                                                            <th style="vertical-align: middle;" width="7%">End Ply</th>
                                                            <th style="vertical-align: middle;" width="10%">Qty</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="">
                                                        <tr v-for="(bundle,k) in result_data">
                                                            <td>{{ ++k }}</td>
                                                            <td>{{ bundle.shade.toUpperCase().replace("SHADE", "") }}</td>
                                                            <td>{{ bundle.cut_no }}</td>
                                                            <td>{{ bundle.bundle_no }}</td>
                                                            <td>{{ bundle.po_no }}</td>
                                                            <td>{{ bundle.stl_remarks }}</td>
                                                            <td>{{ bundle.po_remarks }}</td>
                                                            <td>{{ bundle.body }}</td>
                                                            <td>{{ bundle.start_ply }}</td>
                                                            <td>{{ bundle.end_ply }}</td>
                                                            <td><a class="font-weight-bold" @click="onClickShowQR(bundle)">{{ bundle.qty }}</a></td>
                                                        </tr>
                                                        <tr v-if="result_data.length === 0">
                                                            <td colspan="11" class="text-center">No data found!</td>
                                                        </tr>
                                                    </tbody>     
                                                </table>
                                            </div>   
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
        <div class="modal fade apps-modal" id="poPrintModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel"
            aria-hidden="true" data-backdrop="static" data-keyboard="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto; width: 90%; left: 0; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 400px;">
                    <div class="modal-header">
                        <button class="btn btn-md btn-success" id="printMe" onclick="printMe('print-po-scan')" style="margin-right: 100px;"><i class="fa fa-print"></i> QR Code</button>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="onClickClose"><i class="fa fa-times"></i></button>
                    </div>
                    <div class="modal-body">
                        <div class="content-area pl-2 pr-2 pt-0">
                            <div class="item_section quick-bom-table row justify-content-center" id="print-po-scan">
                                <template>
                                    
                                    <div v-for="(p, k) in qr_info" class="col-2 p-0 border-1" style="margin-top:0px; margin-left:0px; page-break-after: always; border-bottom: 1px dashed #000;width:70px;">
                                        <div class="text-center" style="width:70px;">
                                            <p style="font-size:9px; padding-top:0; margin-bottom: 0; margin-top:0;text-align:center">{{ p.po_no }}</p>
                                            <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;text-align:center">
                                                {{ p.clr_name.length >= 11 ? p.clr_name.substring(0,11) + ".." : p.clr_name }}
                                            </p>
                                            
                                            <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;margin-left:0px;text-align:center;line-height:1">
                                                {{ p.stl_no.length >= 9 ? p.stl_no.substring(0,9) + ".." : p.stl_no }}
                                            </p>
                                            <p style="font-size:10px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;text-align:center;line-height:1">{{ p.size }}({{ k+1 }})</p>
                                            <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;margin-left:0px;text-align:center;text-transform:uppercase;line-height:1">
                                                {{ p.cut_no }}-B#{{ p.bundle_no }}
                                            </p>
                                            <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;margin-left:0px;text-align:center;line-height:1">
                                                Line: {{ p.line_name }}
                                            </p>
                                            <img :src="p.url" rel="nofollow" alt="qr code" style=" height: 70px;text-align:center">
                                            <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-top:0;margin-left:0px;text-align:center;text-transform:uppercase;">
                                                {{ p.shrinkage }}-{{ p.shade }}
                                            </p>
                                        </div>
                                    </div>
                                    <div v-if="typeof bundle_head !== 'undefined' && bundle_head !== ''" class="col-2 p-0 border-1" style="margin-top:0px; margin-left:0px; page-break-after: always; border-bottom: 1px dashed #000;width:70px;">
                                        <div class="text-center" style="width:70px;">
                                            <p>&nbsp;</p>
                                            <p>&nbsp;</p>
                                            <p>&nbsp;</p>
                                            <p style="font-size:9px; padding-top:0; margin-bottom: 0; margin-top:0;text-align:center">{{ bundle_head.po_no }}</p>
                                            
                                            <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;text-align:center;line-height:1">{{ bundle_head.size }}({{ qr_info.length }})</p>
                                            <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;margin-left:0px;text-align:center;text-transform:uppercase;line-height:1">
                                                {{ bundle_head.cut_no }}-{{ bundle_head.bundle_no }}
                                            </p>
                                            <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0;margin-left:0px;text-align:center;line-height:1">
                                                Line: {{ bundle_head.line_name }}
                                            </p>
                                            <p style="font-size:9px; padding-bottom: 0; padding-top:0; margin-top:0;margin-left:0px;text-align:center;text-transform:uppercase;">
                                                {{ bundle_head.shrinkage }}-{{ bundle_head.shade }}
                                            </p>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- /.page-content -->
</template>
<script>
import { Html5Qrcode } from "html5-qrcode";
export default {
    name: "ProductionBarCodeScan",
    components: { },
    data() {
        return {
            url: window.location.origin,
            barcode: '',
            last_code: '',
            po_info:{},
            qr_info: [],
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
            line_info: {},
            bundle_head:{},
            isScanning: false,
            bundle_error: {
                type: '',
                msg: ''
            },
            html5QrCode: null,
            currentFacingMode: 'environment', //'user',
        };
    },
    props:['attributes'],
    mounted() {        

    },
    created() {
        // this.$refs.barcode.focus();
        // console.log(this.attributes.cut_data)
        this.line_id = this.attributes.line_id;
        if(typeof this.attributes.prod_data != 'undefined'){
            this.po_info.total_prod_count = this.attributes.prod_data.prod_qty;
            this.po_info.total_defect_count = this.attributes.prod_data.defect_qty;
            this.po_info.total_reject_count = this.attributes.prod_data.reject_qty;
            this.po_info.target_qty = this.attributes.prod_data.target_qty;
            if(typeof this.attributes.cut_data != 'undefined' && this.attributes.cut_data != ''){
                this.result_data = JSON.parse(JSON.stringify(this.attributes.cut_data));
            }else{
                this.result_data = [];
            }
        }
        if(typeof this.attributes.fields.scan_category !== 'undefined' && this.attributes.fields.scan_category == 'camera') {
            this.isScanning = true;
            this.$nextTick(() => {
                    this.startScanner();
                });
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
        /*startScanner() {
            const scannerId = "scanner";
            this.html5QrCode = new Html5Qrcode(scannerId);
            // this.currentFacingMode = this.currentFacingMode === 'user' || this.currentFacingMode === 'environment' ? 'environment' : 'user';
            const config = {
                fps: 30, // Adjusted for optimal performance
                qrbox: (viewfinderWidth, viewfinderHeight) => {
                const minEdgePercentage = 1; // 70% of the smaller edge
                const minEdgeSize = Math.min(viewfinderWidth, viewfinderHeight);
                const qrboxSize = Math.floor(minEdgeSize * minEdgePercentage);
                return {
                    width: qrboxSize,
                    height: qrboxSize
                };
                },
                aspectRatio: 16 / 9,
                videoConstraints: {
                    facingMode: this.currentFacingMode // Use "environment" for back camera
                }
            };

            this.html5QrCode
                .start(
                { facingMode: this.currentFacingMode },
                config,
                (decodedText) => {
                    this.barcode = decodedText;
                    if(this.barcode != null && this.barcode.length > 8) {
                        this.insertData();
                    }
                },
                (error) => {
                    // console.warn("QR Scan Error:", error);
                }
                )
                .catch((err) => {
                    console.error("Scanner start failed:", err);
                });
        },*/
        startScanner() {
            const scannerId = "scanner";

            if (this.html5QrCode) {
                try {
                  this.html5QrCode.clear(); // clear any old canvas/video if needed
                } catch (e) {
                  console.warn("Clear failed", e);
                }
            }
            this.html5QrCode = new Html5Qrcode(scannerId);
            /*const config = {
                fps: 35,
                qrbox: (viewfinderWidth, viewfinderHeight) => {
                    const minEdgePercentage = 1;
                    const minEdgeSize = Math.min(viewfinderWidth, viewfinderHeight);
                    const qrboxSize = Math.floor(minEdgeSize * minEdgePercentage);
                    return {
                        width: qrboxSize,
                        height: qrboxSize
                    };
                },
                aspectRatio: 16 / 9,
                videoConstraints: {
                    facingMode: this.currentFacingMode
                }
            };*/
            /*const scannerElement = document.getElementById(scannerId);
            const containerWidth = scannerElement.offsetWidth || 300;
            const containerHeight = scannerElement.offsetHeight || 300;

              // Make QR box about 80–90% of container height
            const qrboxSize = Math.floor(containerHeight * 0.85); // ~255px for 300px container

            const config = {
                fps: 30,
                qrbox: {
                  width: Math.floor(containerWidth * 0.9),
                  // height: qrboxSize
                  height: 250
                },
                aspectRatio: containerWidth / containerHeight,
                videoConstraints: {
                  facingMode: this.currentFacingMode
                }
            };*/
            const scannerElement = document.getElementById("scanner");
            const containerWidth = scannerElement?.offsetWidth || 300;
            const containerHeight = scannerElement?.offsetHeight || 300;

            const qrboxSize = Math.max(Math.floor(containerHeight * 0.85), 100); // never below 100px

            const config = {
              fps: 30,
              qrbox: {
                width: qrboxSize,
                height: qrboxSize
              },
              aspectRatio: containerWidth / containerHeight,
              videoConstraints: {
                facingMode: this.currentFacingMode
              }
            };
            this.html5QrCode
                .start(
                    { facingMode: this.currentFacingMode },
                    config,
                    (decodedText) => {
                        // Prevent repeated scan
                        if (decodedText && decodedText.length > 8 && decodedText !== this.last_code) {
                            // this.scanInProgress = true;
                            this.barcode = decodedText;
                            this.insertData();
                        }
                    },
                    (error) => {
                        // Optional: handle scan errors
                        // console.log('scan error: '+error);
                    }
                )
                .catch((err) => {
                    console.error("Scanner start failed:", err);
                });
        },
        stopScanner() {
            if (this.html5QrCode) {
                this.html5QrCode.stop().then(() => {
                this.html5QrCode.clear();
                }).catch((err) => {
                console.error("Failed to stop scanner", err);
                });
            }
        },
        onClickShowQR(line=null){
            return '';
            if(line === null){
                line = this.line_info;
            }
            this.qr_info = [];
            this.bundle_head = {};
            this.bundle_head.po_no = line.po_no; 
            this.bundle_head.size = line.size_no; 
            this.bundle_head.bundle_no = line.bundle_no; 
            this.bundle_head.cut_no = line.cut_no; 
            this.bundle_head.shade = line.shade; 
            this.bundle_head.shrinkage = line.shrinkage;
            this.bundle_head.line_name = this.attributes.fields.line_name; 
            let noRange = _.range(parseInt(line.qty));
            // console.log(noRange);
            const today = new Date();
            let timekey = today.getHours()+''+today.getMinutes()+''+today.getSeconds();
            var data = '';
            noRange.forEach(i=>{
                let d = [];
                d['ssid'] = line.ssid;
                d['po_no'] = line.po_no;
                d['clr_name'] = line.clr_name;
                d['stl_no'] = line.stl_no;
                d['cut_no'] = line.cut_no;
                d['bundle_no'] = line.bundle_no;
                d['line_name'] = this.attributes.fields.line_name;
                d['size'] = line.size_no;
                d['shade'] = line.shade;
                d['shrinkage'] = line.shrinkage;
                data = 'ID%3A'+line.po_id+'%0Asl%3A'+timekey+''+i+'%0Ass%3A'+line.ssid;
                d['url'] = "https://chart.googleapis.com/chart?cht=qr&chl="+data+"&chs=70x70&choe=UTF-8&chld=L|2";
                this.qr_info.push(d)
            });
            // console.log(this.qr_info)
            if(this.qr_info.length > 0){
                $("#poPrintModal").modal('show');
                setTimeout(() => {
                   $("#poPrintModal").modal('hide');
                   $("#printMe").click();
                   this.$refs.barcode.focus();
                }, 1000);
                
            }else{
                $.notify('No Record Found!', 'error');
            }
        },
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
                
                this.bundle_error.type = response.data.type;
                this.bundle_error.msg = response.data.message;
                if(response.data.type == 'success'){
                    // this.bundle_error_msg = '';
                    this.line_info = response.data.value[0];
                    response.data.value.forEach(i=>{
                        if(this.result_data !== ''){
                            this.result_data.unshift(i);
                        }else{
                            this.result_data = i;
                        }
                    })
                    // this.result_data.unshift(response.data.value);
                    this.po_info.total_prod_count = response.data.total_prod_count;
                    // this.onClickShowQR();
                }else {
                    // this.bundle_error_msg = response.data.message;
                }
                if(this.attributes.fields.scan_category == 'camera') {
                    this.resetCameraFacing();
                }
                this.$refs.barcode.focus();
            })
            .catch(error => {
                console.log(error)
                this.errors = true
            });
        },
        onClickClose(){
            setTimeout(() => {
                this.$refs.barcode.focus();
            }, 500);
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
        async toggleCameraFacing() {
            try {
                await this.stopScanner();
                this.currentFacingMode = this.currentFacingMode === 'user' ? 'environment' : 'user';
                this.$nextTick(() => {
                    this.startScanner();
                });
            } catch (err) {
                this.bundle_error.type = 'error';
                this.bundle_error.msg = 'Something wrong!, please reload this page, - '+err;
            }
        },
        /*async resetCameraFacing() {
            try {
                await this.stopScanner();
                this.$nextTick(() => {
                    this.startScanner();
                });
            } catch (err) {
                this.bundle_error.type = 'error';
                this.bundle_error.msg = 'Something wrong!, please reload this page, - '+err;
            }
        },*/
        resetCameraFacing() {
          this.currentFacingMode = this.currentFacingMode === 'environment' ? 'user' : 'environment';

          // Stop the scanner safely
          this.html5QrCode.stop()
            .then(() => {
              this.html5QrCode.clear(); // VERY important: clears video + overlay canvas

              // Then restart scanner
              this.$nextTick(() => {
                this.startScanner();
              });
            })
            .catch((err) => {
              console.error("Error stopping QR scanner:", err);
              // Even if stop fails, try restarting
              this.$nextTick(() => {
                this.startScanner();
              });
            });
        }
    }
};
window.addEventListener('keydown', function(e) {
    // console.log(e.code);
    if(e.code === 'Escape' || e.code === 'Enter' || e.code === 'Tab'){
        $("#barcode").val('').focus();
    }
});
</script>

<style scoped>
.qrcode-box:focus{
    outline: none !important;
    border: 2px solid #3ae702;
    box-shadow: 0 0 30px #53c823;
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
.scanner-box {
  width: 80vw;        /* 90% of viewport width */
  height: 300px;
  background-color: #000;
  border: 2px solid #ccc;
  border-radius: 8px;
  position: relative;
  z-index: 10;
  margin: 0 auto;
  overflow: hidden;
}
#scanner video {
  width: 100% !important;
  height: 100% !important;
  object-fit: cover;
}

.qr-frame {
    /*position: absolute;*/
    top: 0%;
    left: 12%;
    width: 30vw;
    height: 250px;
    /*margin-top: -70px;
    margin-left: -100px;*/
    /* border: 2px dashed #00ff00; */
    z-index: 11;
    pointer-events: none;
}

</style>