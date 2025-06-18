<template>
    <div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="panel panel-info border-panel">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-3 pr-0 pb-0">
                            <div class="form-group has-float-label">
                                <v-select v-model="fields.unit_id" :options="attributes.unitList" @input="getFloors" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="unit"></v-select>
                                <label for="unit">Unit</label>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            Scan Mode: 
                            <span class="" v-for="(scan, i) in scan_option" :key="i">
                                <a @click="selectCamera(scan.key)" class="nav-year nowrap mt-0 mb-0" :class="fields.scan_category == scan.key?'nav-year-active':'nav-year'" data-toggle="tooltip" data-placement="top" title="" :data-original-title="'Mode - '+scan.label">
                                   <i :class="scan.icon"></i> {{ scan.label }}
                                </a>
                            </span>
                        </div>
                        <!-- <div class="col-sm-3 pr-0 pb-0">
                            <div class="form-group has-float-label">
                                <v-select v-if="fields.unit_id != null && attributes.floorList[fields.unit_id] != undefined" v-model="fields.floor_id" :options="attributes.floorList[fields.unit_id]" label="hr_floor_name" :reduce="(floor) => floor.hr_floor_id" @input="onChangeGenerate()" placeholder="Choose floor..." id="floor"></v-select>
                                <label for="floor">Floor</label>
                            </div>
                        </div> -->
                        <!-- <div class="col-sm-3 pr-0 pb-0">
                            <div class="form-group has-float-label">
                                <v-select v-model="fields.scan_category" :options="scan_option" label="label" :reduce="(scan) => scan.key" placeholder="Choose Scan Mode..." id="scan_category"></v-select>
                                <label for="scan_category">Scan Mode</label>
                            </div>
                        </div> -->
                        
                    </div>
                </div>
            </div>
            <div class="panel panel-info border-panel" v-if="fields.unit_id != null && fields.unit_id != undefined && attributes.floorList[fields.unit_id] != undefined">
                <div class="panel-heading">Unit Wise Floor List</div>
                <div class="panel-body">
                    <span class="" v-for="(floor, i) in attributes.floorList[fields.unit_id]" :key="i">
                        <a @click="selectFloor(floor.hr_floor_id)" class="nav-year nowrap" :class="fields.floor_id == floor.hr_floor_id?'nav-year-active':'nav-year'" data-toggle="tooltip" data-placement="top" title="" :data-original-title="'Floor - '+floor.hr_floor_name">
                           {{ floor.hr_floor_name }}
                        </a>
                    </span>
                </div>
            </div>
            <div class="panel panel-info border-panel" v-if="fields.unit_id != null && fields.floor_id != null && attributes.lineList[fields.floor_id] != undefined">
                <div class="panel-heading">Floor Wise Line List</div>
                <div class="panel-body">
                    <span class="" v-for="(line, i) in attributes.lineList[fields.floor_id]" :key="i">
                        <a class="nav-year nowrap" :href="url+'/production/production-scan-process?opr_id=2&status=In&scan_category='+fields.scan_category+'&line_id='+line.hr_line_id+'&floor_id='+fields.floor_id" data-toggle="tooltip" data-placement="top" title="" :data-original-title="'Line - '+line.hr_line_name">
                            Line - {{ line.hr_line_name }}
                        </a>
                    </span>
                </div>
            </div>
            <div v-else class="panel panel-info border-panel">
                <div class="panel-body">
                    <h4 v-if="fields.unit_id === ''" class="text-center text-red">Please Select Unit </h4>
                    <h4 v-else-if="attributes.floor_id === ''" class="text-center text-red">Please Select Floor </h4>
                </div>
            </div>
            
        </div>
    </div>
</template>
<script>

export default {
    name: "ProductionBarCodeScanInput",
    components: { },
    data() {
        return {
            url: window.location.origin,
            pageLoader: false,
            fields: {
                unit_id: '',
                floor_id: '',
                line_id: '',
                scan_category: 'machine'
            },
            lineList:[],
            unitList: [],
            scan_option: [
                { key: 'machine', label: "Scanner", icon: "fa fa-barcode" },
                { key: 'camera', label: "Camera", icon: "fa fa-camera" },
            ]
        };
    },
    props:['attributes'],
    mounted() { 
        this.fields.unit_id = this.attributes.unit_id;
        if(typeof this.attributes.floor_id !== 'undefined' && this.attributes.floor_id != null && this.attributes.floor_id != 'undefined') {
            this.fields.floor_id = this.attributes.floor_id;
        } 
        if(typeof this.attributes.scan_category !== 'undefined' && this.attributes.scan_category != null && this.attributes.scan_category != 'undefined') {
            this.fields.scan_category = this.attributes.scan_category;
        }      
        this.getFloors();
    },
    created() {
        // 
    },
    watch: {

    },
    computed: {
        
    },
    methods: {
        getFloors() {
            
        },
        selectFloor(floorId) {
            this.fields.floor_id = floorId;
        },
        selectCamera(mode) {
            this.fields.scan_category = mode;
        },
        onChangeGenerate() {
            console.log(this.attributes);
        }
    }
};

</script>

<style scoped>
    .nav-year{
        width: 125px;
        text-align: center;
        margin: 10px 14px;
        padding: 6px;

    }
    .line-box{
        display: inline;
        width: 100%;
        height: 100%;
        overflow: auto;
    }
    .nav-year-active {
        background: #0db5c8;
        background: -moz-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: -webkit-gradient(left top,right top,color-stop(0,#0db5c8),color-stop(100%,#089bab));
        background: -webkit-linear-gradient(left, #0db5c8 0, #089bab 100%);
        background: -o-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: -ms-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: linear-gradient(to right, #0db5c8 0, #089bab 100%) !important;
        color: #fff !important;
    }
</style>