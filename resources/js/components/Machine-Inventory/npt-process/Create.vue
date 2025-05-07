<template>
    <div class="panel">
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-11">
                    <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                        <li v-for="(process, k) in fields.processes" :key="k" class="nav-item" style="position:relative;margin-right: 20px;">
                            <a @click="activeTab = k" data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true"
                                :href="'#tab_' + k" :class="k === activeTab ? 'active' : ''">
                                <i class="green ace-icon fa fa-list bigger-120"></i>
                                NPT Process:
                                <span style="font-weight: 600;">{{ process.npl_id ? (npt_process_library.find(p => parseInt(p.id) === parseInt(process.npl_id))?.process_name)  : k+1 }}</span>
                            </a>
                            <button  type="button" class="btn btn-danger btn-sm" @click="removeProcess(k)" :title="`Remove Process: ${k}`" style="position: absolute;top: -10px; right: -10px;border-radius: 50%;padding: 0px;width: 25px;height: 25px;"><i class="fa fa-close"></i></button>
                        </li>
                    </ul>
                </div>
                <div class="col-md-1 text-right">
                    <button type="button" class="btn btn-success btn-sm" @click="addMoreProcess()" title="Add More Amend"><i class="fa fa-plus-circle"></i></button>
                </div>
                <hr />
                <div class="col-md-12">
                    <div class="tabbable">
                        <div class="tab-content no-border">
                            <div v-for="(process, k) in fields.processes" :key="k" :id="'tab_' + k" class="tab-pane" :class="k === activeTab ? ' in active' : ''">
                                <div class="panel-body p-0">
                                    <div class="row">
                                        <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group mb-0 m-0 has-float-label  has-required select-search-group">
                                                        <v-select v-model="process.unit_id" :disabled="process.id ? true : false"
                                                            :options="units" label="hr_unit_short_name" :reduce="u=>u.hr_unit_id" :id="`unit_id_${k}`"
                                                            placeholder="Type to search unit ...">
                                                        </v-select>
                                                        <label :for="`unit_id_${k}`">Unit</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 pt-0" style="position: relative;">
                                                    <label for="process_id" style="position: absolute;top: -10px;left: 35px;background: white;"><sup class="text-danger">*</sup>NPT Process</label>
                                                    <div class="process-input-div" style="min-height: 515px;">
                                                        <div class="chiller_cb" v-for="(npt_process, i) in npt_process_library" :key="`process_div_${i}_${k}`">
                                                            <input :id="`process_${i}_${k}`" type="checkbox" :value="npt_process.id"  :disabled="!!(process.id && parseInt(process.npl_id) !== parseInt(npt_process.id))"
                                                                :checked="process.npl_id === npt_process.id"
                                                                @change="toggleProcess(process,npt_process.id, $event)">
                                                            <label  :for="`process_${i}_${k}`">{{ npt_process.process_name }}</label>
                                                            <span></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                            <div class="row">
                                                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12 pb-0" style="position: relative;">
                                                    <label for="line_id" style="position: absolute;top: 0;left: 35px;background: white;"><sup class="text-danger">*</sup>Line</label>
                                                    <div class="process-input-div" v-if="process.unit_id" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.5rem;">
                                                        <div class="chiller_cb" v-for="(line, i) in Object.values(lines[process.unit_id]) || []" :key="`line_div_${i}_${k}`">
                                                            <input :id="`line_${i}_${k}`" type="checkbox" :value="line.id"  :disabled="!!(process.id && parseInt(process.line_id) !== parseInt(line.id))"
                                                                :checked="process.line_id === line.id"
                                                                @change="toggleLine(process,line.id, $event)">
                                                            <label  :for="`line_${i}_${k}`">{{ line.name }}</label>
                                                            <span></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12 pb-0">
                                                    <div class="form-group mb-0 m-0 has-float-label  has-required select-search-group">
                                                        <input type="text" class="form-control bg-white font-weight-bold text-right"  :disabled="process.id ? true : false" :id="`start_at_${k}`" v-model="process.start_at" readonly
                                                            autocomplete="off" />
                                                        <label :for="`start_at_${k}`">Start At</label>
                                                    </div>
                                                </div>
                                                <template v-if="process.npl_id && npt_process_library.filter(p => parseInt(p.elc_status) === 1 && parseInt(p.id) === parseInt(process.npl_id)).length > 0">
                                                    <div class="col-md-12 pb-0 d-flex justify-content-between">
                                                        <div class="form-group mb-0 m-0 has-float-label  has-required" style="width: 85%;">
                                                            <input type="text" readonly :value="`${process.machine_name ? process.machine_name+' ('+process.machine_code+')' : '' }`" :id="`machine_name_${k}`" class="form-control">
                                                            <label :for="`machine_name_${k}`">Machine</label>
                                                        </div>
                                                        <div class="camera-icon" v-if="!process.id" @click="qrCodeScanner=!qrCodeScanner;qrValue=1;">
                                                            <i class="fa" :class="qrCodeScanner && qrValue===1 ? 'fa-times' : 'fa-camera'" aria-hidden="true"></i>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12 pb-0  d-flex justify-content-between">
                                                        <div class="form-group mb-0 m-0 has-float-label  has-required" style="width: 85%;">
                                                            <input type="text" readonly :value="`${process.employee_name ? process.employee_name+' ('+process.employee_id+')' : ''}`" :id="`employee_id_${k}`" class="form-control">
                                                            <label :for="`employee_id_${k}`">Employee</label>
                                                        </div>
                                                        <div class="camera-icon" v-if="!process.id" @click="qrCodeScanner=!qrCodeScanner;qrValue=2;">
                                                            <i class="fa"  :class="qrCodeScanner && qrValue===2 ? 'fa-times' : 'fa-camera'" aria-hidden="true"></i>
                                                        </div>
                                                    </div>
                                                </template>
                                                <div class="col-md-12 pb-0">
                                                    <div class="form-group mb-0 m-0 has-float-label">
                                                        <input type="text" class="form-control" :id="`remarks_${k}`" :disabled="process.id ? true : false" v-model="process.remarks" />
                                                        <label :for="`remarks_${k}`">Remarks</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 pb-0 text-right" v-if="!process.id">
                                                    <div class="form-group mb-0 m-0 has-float-label has-required text-right">
                                                        <button type="button" class="btn btn-sm btn-primary" :disabled="btnDisable && activeTab === k" @click="save(k)"><i class="fa" :class="btnLoader && activeTab === k ? 'fa-spinner fa=spin' : 'fa-save'"></i> Save</button>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <template v-if="process.id && process.npl_id && npt_process_library.filter(p => parseInt(p.elc_status) === 1 && parseInt(p.id) === parseInt(process.npl_id)).length > 0">

                                                        <div class="card" style="z-index: 9 !important">
                                                            <div class="card-body bordered" style="padding:0 15px;">
                                                                <h5 class="floating-title">
                                                                    Electrician Information
                                                                </h5>
                                                                <div class="row" style="padding-bottom: 20px;">
                                                                    <div class="col-md-12 pb-0 d-flex justify-content-between pl-1">
                                                                        <div class="form-group mb-0 m-0 has-float-label  has-required" style="width: 85%;">
                                                                            <input type="text" readonly :value="`${process.electrician_name ? process.electrician_name+' ('+process.electrician_employee_id+')' : ''}`" :id="`electrician_employee_id_${k}`" class="form-control">
                                                                            <label :for="`electrician_employee_id_${k}`">Electrician</label>
                                                                        </div>
                                                                        <div class="camera-icon" @click="qrCodeScanner=!qrCodeScanner;qrValue=3;">
                                                                            <i class="fa"  :class="qrCodeScanner && qrValue===3 ? 'fa-times' : 'fa-camera'" aria-hidden="true"></i>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 pb-0 pl-1" v-if="process.electrician_name">
                                                                        <div class="form-group mb-0 m-0 has-float-label  has-required select-search-group">
                                                                            <input type="text" class="form-control bg-white font-weight-bold text-right"  :id="`arriving_at_${k}`" v-model="process.arriving_at" readonly
                                                                                autocomplete="off" />
                                                                            <label :for="`arriving_at_${k}`">Electrician Arriving At</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 pb-0 pr-1" v-if="process.electrician_name">
                                                                        <div class="form-group mb-0 m-0 has-float-label  has-required select-search-group">
                                                                            <input type="text" class="form-control bg-white font-weight-bold text-right"  :id="`end_at_${k}`" v-model="process.end_at" readonly
                                                                                autocomplete="off" />
                                                                            <label :for="`end_at_${k}`">Electrician Left At</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 pb-0 text-right" v-if="!process.status">
                                                                        <div class="form-group mb-0 m-0 has-float-label  has-required select-search-group text-right">
                                                                            <button type="button" class="btn btn-sm btn-primary" @click="updateProcessEndAt(k)" :disabled="btnDisable && activeTab === k"><i class="fa" :class="btnLoader && activeTab === k ? 'fa-spinner fa-spin' : 'fa-check-circle'"></i>Complete Process</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="right_modal_item" v-if="qrCodeScanner" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 d-flex p-0 m-0">
                            <div class="col-md-12 text-left d-flex p-0">
                                <a class="view prev_btn-job" @click="qrCodeScanner=false" >
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ qrValue === 1 ? 'Scan Machine QR Code' : (qrValue === 2 ? 'Scan Employee ID Card QR Code' : 'Scan Electrician ID Card QR Code') }}</h5>
                                <button type="button" class="close  text-white" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body p-0" style="padding-top: 0;">
                        <div class="col-md-12 p-0 m-0" >
                            <div class="panel panel-info p-0 m-0">
<!--
                                <div class="col-md-12 p-0" style="height: calc(100vh - 120px);">
                                    <qrcode-stream @init="onInit" :camera="camera" @decode="onDecode" :key="_uid" :track="paintBoundingBox" :torch="torchActive"  v-if="!destroyed">
                                        <div v-show="showScanConfirmation" class="scan-confirmation">
                                            <img :src="`${url}/assets/images/icons/checkmark.png`" alt="Checkmark" style="height:100px;" />
                                        </div>
                                        <div class="loading-indicator" v-if="loading">
                                            Loading...
                                        </div>
                                        <div class="icon-group">
                                            <a @click="torchActive = !torchActive" :disabled="torchNotSupported" >
                                                <img :src="icon" alt="toggle torch" >
                                            </a>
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
                                </div> -->

                                <div class="col-md-12 p-0" style="height: calc(100vh - 120px);">
                                    <qrcode-stream @init="onInit" :camera="camera" @decode="onDecode" :key="_uid" :track="paintBoundingBox" :torch="torchActive" v-if="!destroyed">

                                        <!-- Focus box -->
                                        <div v-show="showFocusBox" class="focus-box"></div>

                                        <div v-show="showScanConfirmation" class="scan-confirmation">
                                            <img :src="`${url}/assets/images/icons/checkmark.png`" alt="Checkmark" style="height:100px;" />
                                        </div>
                                        <div class="loading-indicator" v-if="loading">
                                            Loading...
                                        </div>
                                        <div class="icon-group">
                                            <a @click="torchActive = !torchActive" :disabled="torchNotSupported">
                                                <img :src="icon" alt="toggle torch" />
                                            </a>
                                            <a @click="switchCamera" style="margin: 0 15px;">
                                                <img :src="`${url}/assets/images/icons/camera-switch.png`" alt="switch camera" />
                                            </a>
                                            <a @click="resetAll" style="margin-right:15px;">
                                                <img :src="`${url}/assets/images/icons/refresh.png`" alt="switch camera" />
                                            </a>
                                            <a @click="showNavBar" class="showmenu">
                                                <img :src="`${url}/assets/images/icons/hamburger.png`" alt="hamburger menu" />
                                            </a>
                                        </div>
                                    </qrcode-stream>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import axios from 'axios';
import moment from 'moment-timezone';
import QrcodeVue from 'qrcode.vue';
import { QrcodeStream } from 'vue-qrcode-reader'
export default {
    name:'NptProcess',
    components: { QrcodeStream,QrcodeVue },
    data() {
        return {
            url: window.location.origin,
            loading:false,
            dialog:false,
            qrCodeScanner:false,
            btnLoader:false,
            btnDisable:false,
            camera: 'auto',
            destroyed: false,
            error: '',
            decodedString: '',
            machineAssetCode: '',
            employeeID: '',
            torchActive: false,
            torchNotSupported: false,
            showScanConfirmation: false,
            noRearCamera: false,
            noFrontCamera: false,
            qrValue: null,
            fields:{},
            employee:{},
            machine:{},
            electrician:{},
            activeTab:0,
            updateBtnFlag:false,
            intervalId: null,
            keepAliveInterval:null,
            intervalMap: {},
            showFocusBox: true,
        };
    },
    props:['units','npt_process_library','default_unit_id','lines'],
    created(){
        // this.resetForm();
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
    mounted() {
        this.currentDate = moment().format('YYYY-MM-DD');
        this.resetForm();
        // this.startClock();
        this.startKeepAlive();
        let touchStartY = 0;

        const onTouchStart = (e) => {
            touchStartY = e.touches[0].clientY;
        };

        const onTouchMove = (e) => {
            const currentY = e.touches[0].clientY;
            const scrollTop = document.body.scrollTop || document.documentElement.scrollTop;

            if (scrollTop <= 0 && currentY > touchStartY) {
                // User is pulling down from top — block it
                e.preventDefault();
            }
        };

        // Add listeners to the body, not just window
        document.body.addEventListener('touchstart', onTouchStart, { passive: false });
        document.body.addEventListener('touchmove', onTouchMove, { passive: false });

        // Clean up to avoid memory leaks
        this.$once('hook:beforeDestroy', () => {
            document.body.removeEventListener('touchstart', onTouchStart);
            document.body.removeEventListener('touchmove', onTouchMove);
        });
    },

    watch: {

    },

    methods: {
        toggleProcess(process,id, event) {
            if (event.target.checked) {
                process.npl_id = id;
                process.start_at = moment().tz("Asia/Dhaka").format("YYYY-MM-DD hh:mm:ss A");
            } else {
                process.npl_id = null;
                process.start_at = null;
            }
        },
        toggleLine(process,id, event) {
            if (event.target.checked) {
                process.line_id = id;
            } else {
                process.line_id = null;
            }
        },
        removeProcess(index){
            if(confirm("Are sure to close this tab?"))
            {
                this.fields.processes.splice(index, 1);
                if(this.fields.processes.length === 0)
                {
                    this.addMoreProcess();
                }
                this.activeTab = this.fields.processes.length - 1;
            }
        },
        addMoreProcess(){
            this.fields.processes.push({
                id:null,
                unit_id:this.default_unit_id.toString(),
                line_id:null,
                machine_id:null,
                machine_name:null,
                machine_code:null,
                employee_id:null,
                employee_name:null,
                remarks:null,
                npl_id:null,
                start_at:null,
                electrician_employee_id:null,
                electrician_name:null,
                arriving_at:null,
                end_at:null,
                status:false
            });
            this.activeTab = this.fields.processes.length - 1;
        },
        //Start :: QR Code Scanner
        async onInit( promise ) {
            this.loading = true;
            try {
                const { capabilities, stream } = await promise;
                this.torchNotSupported = !capabilities.torch;

                const [track] = stream.getVideoTracks();
                const supported = track.getCapabilities?.();

                const constraints = {
                    width: { ideal: 1280 },  // Adjust for mobile devices
                    height: { ideal: 720 },
                    advanced: []
                };
                // Add continuous focus if supported
                if (supported?.focusMode?.includes('continuous')) {
                    constraints.advanced.push({ focusMode: 'continuous' });
                }
                // Add zoom if supported
                if (supported?.zoom) {
                    constraints.advanced.push({ zoom: supported.zoom.max });
                }
                await track.applyConstraints(constraints);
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
        // async onDecode(decodedString) {
        //     this.decodedString = decodedString;
        //     this.pause();

        //     if(this.qrValue === 1)
        //     {
        //         this.machineAssetCode = this.decodedString.match(/Asset Code:\s*([A-Z0-9-]+)/);
        //         await this.getMachineData(this.machineAssetCode[1]);
        //     }else if(this.qrValue === 2){
        //         await this.getEmployeeData(this.decodedString);
        //     }else{
        //         await this.getElectricianData(this.decodedString);
        //     }

        // },
        async onDecode(decodedString) {
            this.decodedString = decodedString;
            this.pause();
            this.loading = true;  // Start loading state

            try {
                if (this.qrValue === 1) {
                    const match = this.decodedString.match(/Asset Code:\s*([A-Z0-9-]+)/);
                    if (match && match[1]) {
                        this.machineAssetCode = match[1];
                        await this.getMachineData(this.machineAssetCode);
                    } else {
                        this.showError("Invalid Asset Code format.");
                    }
                } else if (this.qrValue === 2) {
                    await this.getEmployeeData(this.decodedString);
                } else {
                    await this.getElectricianData(this.decodedString);
                }
            } catch (error) {
                this.showError("An error occurred while decoding the QR code.");
            } finally {
                this.loading = false;  // Stop loading state
                this.unpause();
            }
        },

        showError(message) {
            // Implement error message display logic (e.g., show a toast, or update a UI element)
            this.errorMessage = message;
            console.error(message);  // Log the error for debugging
        },

        // paintBoundingBox (detectedCodes, ctx) {
        //     for (const detectedCode of detectedCodes) {
        //         const { boundingBox: { x, y, width, height } } = detectedCode

        //         ctx.lineWidth = 2
        //         ctx.strokeStyle = '#007bff'
        //         ctx.strokeRect(x, y, width, height)
        //     }
        // },
        paintBoundingBox(detectedCodes, ctx) {
            for (const detectedCode of detectedCodes) {
                const { boundingBox: { x, y, width, height } } = detectedCode;

                ctx.lineWidth = 2;
                ctx.strokeStyle = '#007bff';  // Default blue color for bounding box

                // Optional: Change color or style if it's the active detected code
                if (detectedCode.active) {
                    ctx.strokeStyle = '#00ff00';  // Green for active QR code
                }

                ctx.strokeRect(x, y, width, height);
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
            this.decodedString = '';
            this.unpause();
            this.reload();
            // this.qrCodeScannerModal = false;
        },
        downloadImage()
        {
            var canvas = document.getElementsByTagName("canvas");
            // Convert the canvas to data
            var image = canvas.toDataURL("image/jpeg", 1.0);
            // Create a link
            var aDownloadLink = document.createElement('a');
            // Add the name of the file to the link
            aDownloadLink.download = 'canvas_image.png';
            // Attach the data to the link
            aDownloadLink.href = image;
            // Get the code to click the download link
            aDownloadLink.click();
        },
        showNavBar()
        {
            $('body').toggleClass('sidebar-main');
        },
        getMachineData(machineAssetCode)
        {
            this.machine = {};
            axios.get(`/industrial_engineering/machine-qrcode-scan-data/${machineAssetCode}`)
            .then(response => {
                if(response.data.status == 'success')
                {
                    this.machine = response.data.machine;
                    if(Object.keys(this.machine).length > 0)
                    {
                        this.fields.processes[this.activeTab].machine_id = this.machine.machine_id;
                        this.fields.processes[this.activeTab].machine_name = this.machine.machine_name;
                        this.fields.processes[this.activeTab].machine_code = this.machine.machine_code;
                        this.fields.processes[this.activeTab].line_id = this.machine.line_id.toString();
                        this.resetAll();
                        this.qrCodeScanner = false;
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
        getEmployeeData(employeeID)
        {
            this.employee = {};
            axios.get(`/employee-qrcode-scan-data/${employeeID}`)
            .then(response => {
                if(response.data.type == 'success')
                {
                    this.employee = response.data.master;
                    if(Object.keys(this.employee).length > 0)
                    {
                        this.fields.processes[this.activeTab].employee_id = this.employee.employee_id;
                        this.fields.processes[this.activeTab].employee_name = this.employee.as_name;
                        this.resetAll();
                        this.qrCodeScanner = false;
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

        getElectricianData(electricianID)
        {
            this.electrician = {};
            axios.get(`/industrial_engineering/electrician-qrcode-scan-data/${electricianID}`)
            .then(response => {
                if(response.data.status == 'success')
                {
                    this.electrician = response.data.electrician;
                    if(Object.keys(this.electrician).length > 0)
                    {
                        this.fields.processes[this.activeTab].electrician_employee_id = this.electrician.associate_id;
                        this.fields.processes[this.activeTab].electrician_name = this.electrician.as_name;
                        this.fields.processes[this.activeTab].arriving_at = moment().tz("Asia/Dhaka").format("YYYY-MM-DD hh:mm:ss A");
                        this.updateElectricianArrivingAt(this.activeTab);

                    }
                }else{
                    $.notify(response.data.message,response.data.status);
                    this.resetAll();
                }

            })
            .catch(error => {
                console.log(error)
                this.errors = true
            });
        },

        async updateElectricianArrivingAt(index)
        {
            await axios.post('/industrial_engineering/npt-process-update-electrician-data', {
                id:this.fields.processes[index].id,
                arriving_at:this.fields.processes[index].arriving_at,
                electrician_employee_id:this.fields.processes[index].electrician_employee_id
            })
            .then(response => {
                if(response.data.status == 'success')
                {
                    this.updateBtnFlag = true;
                    this.startClock(index);
                    this.resetAll();
                    this.qrCodeScanner = false;
                }
            });
        },
        async updateProcessEndAt(index)
        {
            if(confirm("Are you sure to complete this process?"))
            {
                if(this.btnDisable) return;
                this.btnDisable = this.btnLoader = true;
                await axios.post('/industrial_engineering/npt-process-update-close-data', {
                    id:this.fields.processes[index].id,
                    end_at:this.fields.processes[index].end_at
                })
                .then(response => {
                    this.btnDisable = this.btnLoader = false;
                    $.notify(response.data.message,response.data.status);
                    if(response.data.status == 'success')
                    {
                        this.updateBtnFlag = false;
                        this.fields.processes[index].end_at = this.fields.processes[index].end_at;
                        this.fields.processes[index].status = true;
                        this.stopClock(index);
                        if(this.fields.processes.length === 1)
                        {
                            this.fields.processes.unshift({
                                id:null,
                                unit_id:this.default_unit_id.toString(),
                                line_id:null,
                                machine_id:null,
                                machine_name:null,
                                machine_code:null,
                                employee_id:null,
                                employee_name:null,
                                remarks:null,
                                npl_id:null,
                                start_at:null,
                                electrician_employee_id:null,
                                electrician_name:null,
                                arriving_at:null,
                                end_at:null,
                                status:false
                            });
                            this.activeTab = this.fields.processes.length - 1;
                        }
                        // this.removeProcess(index);
                    }
                });
            }
        },
        //End :: QR Code Scanner


        resetForm()
        {
            this.qrCodeScanner= false;
            this.fields = {
                processes:[
                    {
                        id:null,
                        unit_id:this.default_unit_id.toString(),
                        line_id:null,
                        machine_id:null,
                        machine_name:null,
                        machine_code:null,
                        employee_id:null,
                        employee_name:null,
                        remarks:null,
                        npl_id:null,
                        start_at:null,
                        electrician_employee_id:null,
                        electrician_name:null,
                        arriving_at:null,
                        end_at:null,
                        status:false
                    }
                ]
            };
            this.activeTab = 0;
            // this.fields.start_time = moment().tz("Asia/Dhaka").format("hh:mm:ss A");
            // this.fields.unit_id = this.default_unit_id.toString();
            // this.dialog = true;
        },
        // addItem(){
        //     this.loading = false;
        //     this.btnLoader = this.btnDisable = false;
        //     this.resetForm();
        //     this.startClock();
        //     this.startKeepAlive();
        //     this.modalType = 'Add';
        //     this.modalTitle = `NPT Process Entry`;
        //     this.editIndex = '';
        // },
        startClock(index) {
            this.updateClock(index); // Initial update
            this.intervalMap[index] = setInterval(() => {
                this.updateClock(index);
            }, 1000);
        },

        stopClock(index) {
            clearInterval(this.intervalMap[index]);
            delete this.intervalMap[index];
        },
        updateClock(index) {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const timeString = `${hours}:${minutes}:${seconds}`;

            const currentDate = moment().format('YYYY-MM-DD');
            const dateTimeString = `${currentDate}T${timeString}`;

            const formattedTime = moment.tz(dateTimeString, "YYYY-MM-DDTHH:mm:ss", "Asia/Dhaka").format("YYYY-MM-DD hh:mm:ss A");
            this.fields.processes[index].end_at = formattedTime;
        },

        startKeepAlive() {
            // Send a request every 5 minutes (300000 ms) to keep the session alive
            this.keepAliveInterval = setInterval(() => {
                axios.post('/production/keep-alive')
                .then(response => {
                    console.log('Session kept alive:', response.data);
                })
                .catch(error => {
                    console.error('Error keeping session alive:', error);
                });
            }, 300000); // 5 minutes
        },

        async save(index)
        {
            if(this.btnDisable) return;

            if(this.fields.processes[index].unit_id === null || this.fields.processes[index].unit_id === '')
            {
                $.notify("Please select unit","error");
                return;
            }

            if(this.fields.processes[index].line_id === null || this.fields.processes[index].line_id === '')
            {
                $.notify("Please select line","error");
                return;
            }

            if(this.fields.processes[index].npl_id === null || this.fields.processes[index].npl_id === '')
            {
                $.notify("Please select NPT process","error");
                return;
            }

            if(this.fields.processes[index].npl_id && this.npt_process_library.filter(p => parseInt(p.elc_status) === 1 && parseInt(p.id) === parseInt(this.fields.processes[index].npl_id)).length > 0)
            {
                if(this.fields.processes[index].machine_id === null || this.fields.processes[index].machine_id === '')
                {
                    $.notify("Please select machine","error");
                    return;
                }
                if(this.fields.processes[index].employee_id === null || this.fields.processes[index].employee_id === '')
                {
                    $.notify("Please select employee","error");
                    return;
                }
            }

            this.btnLoader = this.btnDisable = true;
            await axios.post('/industrial_engineering/npt-process', this.fields.processes[index])
            .then(response => {
                this.btnLoader = this.btnDisable = false;
                $.notify(response.data.message,response.data.status);
                if(response.data.status == 'success')
                {
                    this.fields.processes[index].id = response.data.id;
                    if(this.npt_process_library.filter(p => parseInt(p.elc_status) === 1 && parseInt(p.id) === parseInt(this.fields.processes[index].npl_id)).length <= 0 && this.fields.processes.length === 1)
                    {
                        this.fields.processes.unshift({
                            id:null,
                            unit_id:this.default_unit_id.toString(),
                            line_id:null,
                            machine_id:null,
                            machine_name:null,
                            machine_code:null,
                            employee_id:null,
                            employee_name:null,
                            remarks:null,
                            npl_id:null,
                            start_at:null,
                            electrician_employee_id:null,
                            electrician_name:null,
                            arriving_at:null,
                            end_at:null,
                            status:false
                        });
                        this.activeTab = this.fields.processes.length - 1;
                    }

                }
            });


        }



    },
    beforeDestroy() {
        // this.stopScanner();
    }
}
</script>

<style scoped>
.custom-input{
    /* width: 35px;
    box-shadow: 0 0px 3px 0 rgba(0,0,0,0.5) !important;
    border-radius: 5px !important; */
    margin: 0;
    background: #f1f1f1;
    height: 27px;
    text-align: center;
    width: 100%;
}

#cut-table th,
#cut-table td{
    white-space: nowrap !important;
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
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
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
}
.v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
.v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
.v-data-table > .v-data-table__wrapper > table > thead > tr > td {
    font-size: 12px !important;
}
.delete_title {
    width: 400px;
    margin: 0 auto;
    font-weight: bold;
}
.action-btn::after {
    display: none !important;
}
.card {
    z-index: 0;
    border: none;
    position: relative;
    display: flex;
    flex-direction: column;
    min-width: 0;
    word-wrap: break-word;
    background-color: #fff;
    background-clip: border-box;
    border-radius: 0.25rem;
}
.card-body {
    flex: 1 1 auto;
    min-height: 1px;
    padding-top: 20px !important;
    padding-bottom: 0px !important;
}
.bordered {
    border: 1px #ccc solid;
}
.floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: white;
    padding: 0px 5px 5px 5px;
    font-weight: 500;
}
.form-group {
    margin-bottom: 0px !important;
}
.float-span {
    position: absolute;
    top: 0px;
    right: 16px;
    background: white;
    width: 35px;
    height: 35px;
    border-radius: 0 6px 6px 0;
    padding: 9px 0;
    font-size: 10px;
    text-align: center;
    border: 1px solid #d7dbda;
}
.w-80px {
    width: 80px !important;
}
.icon-input {
    position: relative;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
.remove-icon {
    position: absolute;
    left: -5px;
    top: -5px;
    z-index: 99;
    font-size: 17px;
    color: red;
    background: white;
    border-radius: 50%;
}

.tooltip-wrapper {
    position: relative;
}

.tooltip-wrapper .toolTip {
    background: #ff6f00;
    bottom: 100%;
    color: #fff;
    display: block;
    left: -65px;
    margin-bottom: 5px;
    opacity: 0;
    padding: 5px;
    pointer-events: none;
    position: absolute;
    width: 250px;
    transform: translateY(10px);
    transition: all 0.25s ease-out;
    -ms-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    -o-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    border-radius: 5px;
    text-align: center;
    z-index: 999;
}

.tooltip-wrapper .toolTip:before {
    bottom: -20px;
    content: " ";
    display: block;
    height: 20px;
    left: 0;
    position: absolute;
    width: 100%;
}

.tooltip-wrapper .toolTip:after {
    border-left: solid transparent 10px;
    border-right: solid transparent 10px;
    border-top: solid #ff6f00 10px;
    bottom: -10px;
    content: " ";
    height: 0;
    left: 50%;
    margin-left: -13px;
    position: absolute;
    width: 0;
}

.tooltip-wrapper:hover .toolTip {
    opacity: 1;
    pointer-events: auto;
    -webkit-transform: translateY(0px);
    -moz-transform: translateY(0px);
    -ms-transform: translateY(0px);
    -o-transform: translateY(0px);
    transform: translateY(0px);
}
.custom-bg {
    background: #e9ecef;
}
.sticky-head{
    position:sticky;
    top:0;
    background: #fff;
}
.c-table td{
    white-space:nowrap;
}
.custom-input-div{
    border: 1px solid #d7dbda;
    height: 35px;
    border-radius: 5px;
    display: flex;
    justify-content: flex-start;
    align-items: center;
    padding-left: 10px;
}
.icon-input {
    position: relative;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
.sticky-head{
    position:sticky;
    top:0;
    background: #fff;
}
.table-title {
    background-color: #089bab;
    color: #ffffff;
}

.per_page {
    border: 1px solid #089bab;
}

.has-search {
    margin-bottom: -5px !important;
}

.has-search .form-control-feedback {
    position: absolute;
    width: 25px;
    height: 25px;
    pointer-events: none;
    color: #aaa;
    background: white;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-top: 5px;
    margin-left: 2px;
    border-radius: 50%;
}

.has-search .form-control-clear {
    position: relative;
    /*z-index: 2;*/
    display: block;
    width: 27.375rem;
    height: 0;
    text-align: center;
    pointer-events: none;
    color: #aaa;
}

.search-input {
    border-radius: 5px !important;
    padding-left: 30px !important;
}

#per-page-dropdown:hover {
    background-color: #089bab !important;
    color: #ffffff !important;
}

.scroll {
    height: 140px;
    width: 100%;
    overflow-y: auto;
}

.scroll:active::-webkit-scrollbar-thumb,
.scroll:focus::-webkit-scrollbar-thumb,
.scroll:hover::-webkit-scrollbar-thumb {
    visibility: visible;
}

.scroll::-webkit-scrollbar-thumb {
    background-color: darkgrey;
    visibility: hidden;
}

.scroll::-webkit-scrollbar {
    width: 4px;
    height: 4px;
}

.row-pagination {
    margin-top: 0px;
}

.dropdown-button-menu {
    left: -50px !important;
}

/*Scrollable and fixed column table*/
.table-container {
    width: 100%;
    height: 550px;
    overflow: scroll;
}

table#app-table th,
table#app-table td {
    white-space: nowrap;
}

table#app-table tr th:last-child {
    position: sticky;
    width: 10px !important;
    right: 0;
    z-index: 11;
}

table#app-table td:last-child {
    position: sticky;
    width: 10px !important;
    right: 0;
    z-index: 10;
    background: #fff;
}

table#app-table tr th {
    position: sticky;
    top: 0;
    z-index: 10;
    background: #089bab;
}
.custom-label-warning {
    background: orange !important;
    color: #fff !important;
}
.custom-label-success {
    background: #2fa360 !important;
    color: #fff !important;
}

table.c-table thead th{
    white-space: nowrap !important;
    vertical-align: middle !important;
}

table.c-table thead th span{
    position: absolute;
    right: 0;
}
.top-breadcrumbs{
    position: absolute;
    top: -55px;
    left: -20px;
}
.dropdown-item{
    border-bottom: 1px solid #ccc;
}
.dropdown-item:hover{
    color: #f3f3f3;
}
.dropdown-item:last-child{
    border-bottom: 0px solid #ccc;
}

.back-success{
    background:#bce5ad;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px;
}
.custom-input-div input{height:25px !important;}



tr.sticky-1 td,tr.sticky-2 td,tr.sticky-3 td,tr.sticky-4 td,tr.sticky-1 th,tr.sticky-2 th,tr.sticky-3 th,tr.sticky-4 th {
    border: 1px solid #dee2e6 !important; /* Match Bootstrap's table border color */
}
.search-icon{
    padding: 10px;
    background: #dee2e6;
    border-radius: 50%;
}

.text-chery{
    color: #c7368d;
  }
.text-chocolate{
    color: #8D6E63;
  }
  .icon-input {
    position: relative;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
.camera-icon{
    width: 35px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 5px;
    color: white;
    margin-right: 5px;
}
.camera-icon:hover{
    background: #333;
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
.process-input-div{
    border: 1px solid #d7dbda;
    border-radius: 5px;
    padding: 10px;
}


.span_pseudo, .chiller_cb span:before, .chiller_cb span:after {
  content: "";
  display: inline-block;
  background: #fff;
  width: 0;
  height: 0.2rem;
  position: absolute;
  transform-origin: 0% 0%;
}

.chiller_cb {
  position: relative;
  height: 2rem;
  display: flex;
  align-items: center;
}
.chiller_cb input {
  display: none;
}
.chiller_cb input:checked ~ span {
  background: #0796a5;
  border-color: #0796a5;
}
.chiller_cb input:checked ~ span:before {
  width: 1rem;
  height: 0.15rem;
  transition: width 0.1s;
  transition-delay: 0.3s;
}
.chiller_cb input:checked ~ span:after {
  width: 0.4rem;
  height: 0.15rem;
  transition: width 0.1s;
  transition-delay: 0.2s;
}
.chiller_cb input:disabled ~ span {
  background: #ececec;
  border-color: #dcdcdc;
}
.chiller_cb input:disabled ~ label {
  color: #dcdcdc;
}
.chiller_cb input:disabled ~ label:hover {
  cursor: default;
}
.chiller_cb label {
  padding-left: 2rem;
  position: relative;
  z-index: 2;
  cursor: pointer;
  margin-bottom:0;
}
.chiller_cb span {
  display: inline-block;
  width: 1.2rem;
  height: 1.2rem;
  border: 2px solid #ccc;
  position: absolute;
  left: 0;
  transition: all 0.2s;
  z-index: 1;
  box-sizing: content-box;
}
.chiller_cb span:before {
  transform: rotate(-55deg);
  top: 1rem;
  left: 0.37rem;
}
.chiller_cb span:after {
  transform: rotate(35deg);
  bottom: 0.35rem;
  left: 0.2rem;
}
.focus-box {
    position: absolute;
    top: 40%;
    left: 50%;
    width: 200px;
    height: 200px;
    border: 3px solid #00ff00; /* Green border to highlight the focus area */
    transform: translateX(-50%);
    pointer-events: none; /* Ensure it doesn't block camera input */
    box-sizing: border-box;
    opacity: 0.8;
}
</style>
