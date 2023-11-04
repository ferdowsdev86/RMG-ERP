<template>
    <div >
        <p>You can scan the <a style="color:#3490dc;text-decoration: underline; cursor:pointer;" @click="onClickModal">QR Code</a></p>
        <!-- modal -->
        <div class="modal fade apps-modal" id="file-details" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="width: 85%; left: 15%; top: -20px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;">
                    
                    <div class="panel">
                        <div class="panel-heading">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                            <h4 class="font-weight-bold text-left mt-2"> Scan - <span :class="res.type">{{ res.message }} </span></h4>
                        </div>
                        <div class="panel-body">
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
                                        <a @click="onClickClose" style="margin-right:15px;">
                                            <img :src="`${url}/assets/images/icons/refresh.png`" alt="switch camera" >
                                        </a>
                                        
                                    </div>
                                </qrcode-stream>
                            </div>
                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </div><!-- /.page-content -->
</template>
<script>
// 

import QrcodeVue from 'qrcode.vue';
import { QrcodeStream } from 'vue-qrcode-reader'
export default {
    name: "ProductionQRCodeScan",
    components: { QrcodeStream,QrcodeVue },
    data() {
        return {
            url: window.location.origin,
            camera: 'front',
            loading: false,
            destroyed: true,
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
            isRecording:false,
            res: {}
        };
    },
    props:[],
    mounted() {        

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
        onClickModal(){
            $('#file-details').modal('show');
            this.destroyed = false;

        },
        onClickClose(){
            this.destroyed = true;
            $('#file-details').modal('hide');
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
        async getPoData(data)
        {
            this.res = {};
            // console.log(data);
            await axios.post('/login-qr-code', {
                associate: data
            })
            .then(response => {
                console.log(response.data)
                // $.notify(response.data.message,response.data.type);
                this.res.message = response.data.message
                this.res.type = response.data.type
                if(response.data.type == 'text-success')
                {
                    window.location.replace(`${window.location.origin}`);
                }else{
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