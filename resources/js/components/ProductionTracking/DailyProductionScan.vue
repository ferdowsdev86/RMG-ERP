<template>
    <div class="container-fluid" style="z-index: 99;">
        <div class="row">
            <div class="col-sm-5 col-xs-12">
                <div class="panel iq-card-block iq-card-stretch iq-card-height">
                    <div class="panel-heading d-flex justify-content-between">
                        <h4 class="card-title text-primary">Last Product PO Info</h4>
                    </div> 
                    <div class="panel-body">
                        <table class="table table-bordered" style="width: 100%;" v-if="po_info !== null && po_info !== ''">
                            <tbody>
                                <tr style="background-color: inherit;">
                                    <th scope="row" style="width: 20%; font-size: 18px;">Style </th>
                                    <td>
                                        <span style="font-size: 24px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ po_info.stl_no }} </span>
                                    </td>
                                </tr>
                                <tr style="background-color: inherit;">
                                    <th scope="row" style="width: 20%; font-size: 18px;">Order </th>
                                    <td>
                                        <span style="font-size: 24px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ po_info.order_code }} </span>
                                    </td>
                                </tr>
                                <tr style="background-color: inherit;">
                                    <th scope="row" style="font-size: 18px;">
                                        PO
                                    </th>
                                    <td>
                                        <span class="text-success" style="font-size: 26px;">{{ po_info.po_no }}</span>
                                    </td>
                                </tr>
                                <tr style="background-color: inherit;">
                                    <th scope="row" style="font-size: 18px;">Color</th>
                                    <td>
                                        <span style="font-size: 22px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ po_info.color_name }} </span>
                                    </td>
                                </tr>
                                <tr style="background-color: inherit;">
                                    <th scope="row" style="font-size: 18px;">Production</th>
                                    <td>
                                        <span style="font-size: 40px;" class="text-danger" >{{ po_info.prod_count }} / {{ po_info.po_qty }}</span>
                                    </td>
                                </tr>
                                <tr style="background-color: inherit;">
                                    <th scope="row" style="font-size: 18px;">Defect</th>
                                    <td>
                                        <span style="font-size: 40px;" class="text-danger" >{{ po_info.defect_count }}</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div> 
            </div>
            <div class="col-sm-7 col-xs-12">
                <div class="panel panel-info p-0 m-0" style="height:100%;width:100%;">
                    <qrcode-stream @init="onInit" :camera="camera" @decode="onDecode" :key="_uid" :track="paintBoundingBox" :torch="torchActive"  v-if="!destroyed">
                        <div v-show="showScanConfirmation" class="scan-confirmation">
                            <img :src="`${url}/assets/images/icons/checkmark.png`" alt="Checkmark" style="height:100px;" />
                        </div>
                        <div class="loading-indicator" v-if="loading">
                            Loading...
                        </div>
                        <div class="icon-group">
                            <!-- <a @click="torchActive = !torchActive" :disabled="torchNotSupported" >
                                <img :src="icon" alt="toggle torch" >
                            </a> -->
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
                </div>
            </div>
        </div>
        <!-- modal -->
        <div class="modal fade apps-modal" id="file-details" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="min-height: 100px; width: 85%; left: 15%; top: -20px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;">
                    
                    <div class="panel">
                        <div class="panel-heading">
                            <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button> -->
                            <h4 class="font-weight-bold text-left mt-2">PO Info</h4>
                        </div>
                        <div class="panel-body">
                            <form>
                                <div class="alert alert-danger alert-dismissible" role="alert" id="alert-section" style="display:none;"><button type="button" class="close text-black" data-dismiss="alert" aria-label="Close" style="top:0"><span aria-hidden="true">&times;</span></button> <p id="alert-message"></p></div>
                                
                                <div class="row justify-content-center">
                                    <div class="col pb-0 pt-1">
                                        <!-- po information -->
                                        <div class="po_section invoiceBody">
                                            <div class="invoice-details mt25 row">
                                                <div class="well col-6 pb-0">
                                                    <ul class="list-unstyled mb0">
                                                        <li><h4><strong class="fz-20">Style :</strong> {{ po_info.stl_no }}</h4></li>
                                                        <li><h4><strong class="fz-20">PO :</strong> {{ po_info.po_no }}</h4></li>
                                                        <li><h4><strong class="fz-20">Color :</strong> {{ po_info.color_name }}</h4></li>
                                                    </ul>
                                                </div>
                                                <div class="col-6 pb-0">
                                                    <ul class="list-unstyled mb0 pull-right issue-right">
                                                        <li><h4><strong class="fz-20">Order :</strong> {{ po_info.order_code }}</h4></li>
                                                        <li><h4><strong class="fz-20">Ex-factory :</strong> {{ po_info.po_ex_fty }}</h4></li>
                                                        <li><h4><strong class="fz-20">Qty :</strong> {{ po_info.prod_count }} / {{ po_info.po_qty }}</h4></li>
                                                        
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="other_section_content">
                                            <!-- other -->
                                            <div class="action_section mt-3" v-if="!defectFlag">
                                                <a class="btn btn-md btn-outline-danger pull-left ml-2" @click="defectBtn" style="width:20%"><i class="fa fa-exclamation-circle"></i> Defect &nbsp; </a>
                                                <a class="btn btn-md btn-outline-success pull-right mr-2" style="width:20%" @click="increment"><i class="fa fa-check-circle"></i> Pass &nbsp; &nbsp;</a>
                                            </div>
                                            <div class="defect_section" v-if="defectFlag">
                                                <div class="mb-2" style="overflow: auto;">
                                                    <a class="btn btn-sm btn-primary pull-left" @click="prevBtn"><i class="fa fa-angle-double-left"></i> Prev </a>
                                                </div>
                                                <hr>
                                                <div class="defect_list" style="overflow: auto; height: calc(100vh - 350px);">
                                                    <div class="row" style="width:99%">
                                                        <div class="col-sm-6 pt-2 pb-0" v-for="(lis,k) in causes_defect">
                                                            <!-- <a @change="onChangeList(lis)">
                                                                <li class="list-group-item d-flex align-items-center p-0" style="font-size: 25px;">
                                                                <span class="badge badge-pill br-1" style="border-radius: 1px;"><input type="checkbox" class="form-control" style="width: 27px; height: 25px;"></span> &nbsp; &nbsp; {{ lis }}
                                                              </li>
                                                            </a> -->

                                                            <div class="form-check list-group-item align-items-center pt-1 pb-1" style="padding-left: 30px;">
                                                                <input class="form-check-input" type="checkbox" :id="'gridCheck'+k" style="width: 27px; height: 27px;" v-model="select_issue" :value="lis">
                                                                <label class="form-check-label" :for="'gridCheck'+k" style="padding-left: 5px;font-size: 25px;">
                                                                  <i class="las la-grip-lines-vertical" style="font-size: 30px;"></i>{{ lis }}
                                                                </label>
                                                              </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- <div class="row">
                                                        <div class="col">
                                                            <table class="table table-bordered">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <input type="checkbox" class="form-control" style="height:20px;">
                                                                        </td>
                                                                        <td style="font-size: 25px;">Hem Pleat </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <input type="checkbox" class="form-control" style="height:20px;">
                                                                        </td>
                                                                        <td style="font-size: 25px;">Cuff Pleat </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <input type="checkbox" class="form-control" style="height:20px;">
                                                                        </td>
                                                                        <td style="font-size: 25px;">Wrong Grain Line </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <input type="checkbox" class="form-control" style="height:20px;">
                                                                        </td>
                                                                        <td style="font-size: 25px;">Process Missing </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <input type="checkbox" class="form-control" style="height:20px;">
                                                                        </td>
                                                                        <td style="font-size: 25px;">Lob Uneven</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <input type="checkbox" class="form-control" style="height:20px;">
                                                                        </td>
                                                                        <td style="font-size: 25px;">Nose up down</td>
                                                                    </tr>
                                                                    
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div class="col">
                                                            <table class="table table-bordered">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <input type="checkbox" class="form-control" style="height:20px;">
                                                                        </td>
                                                                        <td style="font-size: 25px;">Slanted Bartack</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <input type="checkbox" class="form-control" style="height:20px;">
                                                                        </td>
                                                                        <td style="font-size: 25px;">Hi-low</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <input type="checkbox" class="form-control" style="height:20px;">
                                                                        </td>
                                                                        <td style="font-size: 25px;">Raw Edge</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <input type="checkbox" class="form-control" style="height:20px;">
                                                                        </td>
                                                                        <td style="font-size: 25px;">Skip Stitch</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding-top:10px;padding-bottom:10px;">
                                                                            <input type="checkbox" class="form-control" style="height:20px;">
                                                                        </td>
                                                                        <td style="font-size: 25px;">Collar Downstitch</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div> -->
                                                    
                                                </div>
                                                <div class="defect_action text-center pt-3">
                                                    <button @click="saveDefect" class="btn btn-success" id="upload" type="button">
                                                        <i class="fa fa-save"></i> Submit
                                                    </button>
                                                </div>
                                            </div>
                                            
                                        </div>
                                         
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </div><!-- /.page-content -->
</template>
<script>
// 
var start = 0;
// voice system
try {
    var SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    var recognition = new SpeechRecognition();
}
catch(e) {
    console.log(e);
}

import QrcodeVue from 'qrcode.vue';
import { QrcodeStream } from 'vue-qrcode-reader'
export default {
    name: "ProductionQRCodeScan",
    components: { QrcodeStream,QrcodeVue },
    data() {
        return {
            url: window.location.origin,
            camera: 'auto',
            loading: false,
            destroyed: false,
            error: '',
            decodedString: '',
            torchActive: false,
            torchNotSupported: false,
            showScanConfirmation: false,
            noRearCamera: false,
            noFrontCamera: false,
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
        };
    },

    mounted() {        
        recognition.continuous = true
        recognition.interimResults = true
        recognition.onstart = () => {
            // console.log('SR Started')
            this.isRecording = true
        }

        recognition.onend = () => {
            // console.log('SR Stopped')
            this.isRecording = false
        }

        recognition.onresult = (event) => {
            /*for (let i = 0; i < evt.results.length; i++) {
                const result = evt.results[i]

                if (result.isFinal) CheckForCommand(result)
            }

            const t = Array.from(evt.results)
                .map(result => result[0])
                .map(result => result.transcript)
                .join('')
            
            transcript.value = t*/
            var current = event.resultIndex;
            var transcript = event.results[current][0].transcript;
            var mobileRepeatBug = (current == 1 && transcript == event.results[0][0].transcript);
            if(!mobileRepeatBug) {
                // this.noteContent = transcript;
                if(transcript == 'okay' || transcript == 'ok' || transcript == 'oky'){
                    this.increment();
                    
                }
                // console.log(transcript)
            }
        }

    },
    created() {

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
        async increment() {
            if(this.check_rec === this.po_info.po_id){
                // console.log('duplicate');
                return ;
            }else{
                this.check_rec = this.po_info.po_id;
                $(".app-loader").show();
                axios.post(`${this.url}/production-tracking/hourly-production-outputs/increment`, { daily_production_id: this.po_info.daily_production_id, production_date: this.po_info.production_date, line_id: this.po_info.line_id })
                    .then(response => {
                        $(".app-loader").hide();
                        console.log(response.data)
                        if (response.data.type && response.data.type == 'success') {
                            
                            this.po_info.prod_count = response.data.prod_count;
                            this.resetAll();
                            $.notify("Increment operation successful!", "success");
                            $('#file-details').modal('hide');
                        }
                        
                    })
                    .catch(err => {
                        if (err.response && err.response.status == 400) {
                            $.notify(err.response.data.message, "error");
                            
                            // console.log("Increment operation failed!")
                        }

                        this.isRequestOpen = true;
                    })
            }
            
            
        },
        saveDefect(){
            let flag = 0;
            if(this.select_issue.length === 0){
                $.notify('No Defect Point foun!', 'error');
                flag = 1;
            }
            if(flag === 1){
                return ;
            }
            $(".app-loader").show();
            axios.post(`${this.url}/production-tracking/hourly-production-outputs/defect`, { daily_production_id: this.po_info.daily_production_id, production_date: this.po_info.production_date, po_id: this.po_info.po_id, defect_point: this.select_issue })
                .then(response => {
                    $(".app-loader").hide();
                    // console.log(response.data)
                    if (response.data.type && response.data.type == 'success') {
                        this.po_info.defect_count = response.data.defect_count;
                        this.select_issue = [];
                        this.check_rec = '';
                        this.resetAll();
                        $.notify("Defect operation successful!", "success");
                        $('#file-details').modal('hide');
                    }
                    
                })
                .catch(err => {
                    if (err.response && err.response.status == 400) {
                        $.notify(err.response.data.message, "error");
                        
                        // console.log("Increment operation failed!")
                    }

                    this.isRequestOpen = true;
                })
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
            await this.getPoData(this.decodedString);
        //window.location.replace(decodedString)
        },
        getPoData(data)
        {
            // console.log(data);
            axios.get(this.url+'/production/po-qrcode-scan-data/',{
                params: data
            })
            .then(response => {
                if(response.data.type == 'success')
                {
                    this.po_info = response.data.value;
                    if(this.check_rec === this.po_info.po_id){
                        $.notify('Duplicate Entry!','error');
                        this.resetAll();
                    }else{
                        $('#file-details').modal('show');
                        recognition.start();
                    }
                    
                }else{
                    $.notify(response.data.message,response.data.type);
                    this.resetAll();
                }
                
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
                this.camera = 'rear'
                break
                case 'front':
                this.camera = 'rear'
                break
                case 'rear':
                this.camera = 'front'
                break
            }
        },
        resetAll()
        {
            this.defectFlag = false;
            recognition.stop();
            this.decodedString = '';
            this.unpause();
            this.reload();
            this.viewModal = false;
        },
        showNavBar()
        {
            $('body').toggleClass('sidebar-main');
        }

    }
};
</script>

<style scoped>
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