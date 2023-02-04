<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel" style="margin-bottom: -1rem;">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select v-model="options.filter.department_id" :options="departments" label="hr_department_name"
                                          :reduce="department=>department.hr_department_id" id="designation_id" placeholder="Type to search department ...">
                                    <template slot="no-options">
                                        Type to search department ...
                                    </template>
                                </v-select>
                                <label for="designation_id">Department</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select v-model="options.filter.designation_id" :options="designations" label="hr_designation_name"
                                          :reduce="designation=>designation.hr_designation_id" id="designation_id" placeholder="Type to search designation ...">
                                    <template slot="no-options">
                                        Type to search designation ...
                                    </template>
                                </v-select>
                                <label for="designation_id">Designation</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select v-model="options.filter.section_id" :options="sections" label="hr_section_name"
                                          :reduce="section=>section.hr_section_id" id="designation_id" placeholder="Type to search sections ...">
                                    <template slot="no-options">
                                        Type to search sections ...
                                    </template>
                                </v-select>
                                <label for="designation_id">Section</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select v-model="options.filter.line_id" :options="lines" label="hr_line_name"
                                          :reduce="line=>line.hr_line_id" id="designation_id" placeholder="Type to search lines ...">
                                    <template slot="no-options">
                                        Type to search lines ...
                                    </template>
                                </v-select>
                                <label for="designation_id">Line</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control float-right" type="text" placeholder="Type to search name..."
                                       v-model.lazy="options.filter.name" />
                                <label for="buyer">Name</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control float-right" type="text" placeholder="Type to search contact..."
                                       v-model.lazy="options.filter.contact" />
                                <label for="buyer">Contact</label>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 px-1">
                            <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                <input type="radio" id="customRadio-1" value="1"
                                       v-model="options.filter.status" checked="checked"
                                       class="custom-control-input bg-success">
                                <label class="custom-control-label" for="customRadio-1"> Active </label>
                            </div>
                            <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                <input type="radio" id="customRadio-2" value="2"
                                       v-model="options.filter.status"
                                       class="custom-control-input bg-danger">
                                <label class="custom-control-label" for="customRadio-2"> Resign </label>
                            </div>
                            <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                <input type="radio" id="customRadio-3"
                                       value="3"
                                       v-model="options.filter.status" class="custom-control-input bg-danger">
                                <label class="custom-control-label" for="customRadio-3"> Terminate </label>
                            </div>
                            <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                <input type="radio" id="customRadio-4"
                                       value="4"
                                       v-model="options.filter.status" class="custom-control-input bg-danger">
                                <label class="custom-control-label" for="customRadio-4"> Suspend </label>
                            </div>
                            <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                <input type="radio" id="customRadio-5"
                                       value="5"
                                       v-model="options.filter.status" class="custom-control-input bg-danger">
                                <label class="custom-control-label" for="customRadio-5"> Left </label>
                            </div>
                            <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                <input type="radio" id="customRadio-6"
                                       value="6"
                                       v-model="options.filter.status" class="custom-control-input bg-danger">
                                <label class="custom-control-label" for="customRadio-6"> Maternity </label>
                            </div>
                        </div>
                    </div>
                    <app-datatable :options="options"/>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "Index",
    components: {},
    props:[
        "departments",
        "designations",
        "sections",
        "lines",
    ],
    data() {
        return {
            dataUrl: "http://127.0.0.1:8000/get-datatable-data",
            options: {
                loader: false,
                title: 'Custom Datatable',
                responseData: [],
                columns: [
                    {
                        title: 'SL',
                        type: 'sl',
                        isVisible: false,
                        orderable:false
                    },
                    {
                        title: 'Name',
                        type: 'link',
                        key: 'as_name',
                        url: '/datatable',
                        isVisible: true,
                        orderable:true
                    },
                    {
                        title: 'Contact',
                        type: 'text',
                        key: 'as_contact',
                        isVisible: true,
                        orderable:true
                    },
                    {
                        title: 'Designation',
                        type: 'object',
                        key: 'designation',
                        isVisible: true,
                        orderable:false,
                        modifier: (item, row) => {
                            return item?.hr_designation_name
                        }
                    },
                    {
                        title: 'Department',
                        type: 'object',
                        key: 'department',
                        isVisible: true,
                        orderable:true,
                        modifier: (item, row) => {
                            return item?.hr_department_name
                        }
                    },
                    {
                        title: 'Section',
                        type: 'object',
                        key: 'section',
                        isVisible: true,
                        orderable:false,
                        modifier: (item, row) => {
                            return item?.hr_section_name
                        }
                    },
                    {
                        title: 'Line',
                        type: 'object',
                        key: 'line',
                        isVisible: true,
                        orderable:false,
                        modifier: (item, row) => {
                            return item?.hr_line_name
                        }
                    },
                    {
                        title: 'Avatar',
                        type: 'component',
                        key: 'as_pic',
                        isVisible: true,
                        orderable:true,
                        componentName: 'thumbnail'
                    },
                    {
                        title: 'Status',
                        type: 'component',
                        key: 'as_status',
                        isVisible: true,
                        orderable:true,
                        componentName: 'status',
                    },
                    {
                        title: 'Name',
                        type: 'link',
                        key: 'as_name',
                        url: '/datatable',
                        isVisible: true,
                        orderable:true
                    },
                    {
                        title: 'Contact',
                        type: 'text',
                        key: 'as_contact',
                        isVisible: true,
                        orderable:true
                    },
                    {
                        title: 'Designation',
                        type: 'object',
                        key: 'designation',
                        isVisible: true,
                        orderable:false,
                        modifier: (item, row) => {
                            return item?.hr_designation_name
                        }
                    },
                    {
                        title: 'Name',
                        type: 'link',
                        key: 'as_name',
                        url: '/datatable',
                        isVisible: true,
                        orderable:true
                    },
                    {
                        title: 'Contact',
                        type: 'text',
                        key: 'as_contact',
                        isVisible: true,
                        orderable:true
                    },
                    {
                        title: 'Designation',
                        type: 'object',
                        key: 'designation',
                        isVisible: true,
                        orderable:false,
                        modifier: (item, row) => {
                            return item?.hr_designation_name
                        }
                    },
                    {
                        title: 'Name',
                        type: 'link',
                        key: 'as_name',
                        url: '/datatable',
                        isVisible: true,
                        orderable:true
                    },
                    {
                        title: 'Contact',
                        type: 'text',
                        key: 'as_contact',
                        isVisible: true,
                        orderable:true
                    },
                    {
                        title: 'Designation',
                        type: 'object',
                        key: 'designation',
                        isVisible: true,
                        orderable:false,
                        modifier: (item, row) => {
                            return item?.hr_designation_name
                        }
                    },
                    {
                        title: 'Action',
                        type: 'action',
                        key: 'actions',
                        isVisible: true,
                        orderable:false,
                        componentName: 'action-button'
                    }
                ],
                meta: {},
                links: {},
                request: {
                    per_page: 30,
                    search: "",
                    orderBy: "",
                    orderDir: ""
                },
                exports: {
                    csv: '/export-csv',
                    excel: '/export-excel',
                    pdf: '/export-pdf',
                    print: '/export-print',
                },
                filter:{
                    department_id:'',
                    designation_id:'',
                    section_id:'',
                    line_id:'',
                    name:'',
                    contact:'',
                    status: 1,
                },
            },
        }
    },
    mounted() {
        this.getListData()
    },
    watch:{
        "options.filter.department_id" : function (){
            this.getListData()
        },
        "options.filter.designation_id" : function (){
            this.getListData()
        },
        "options.filter.section_id" : function (){
            this.getListData()
        },
        "options.filter.line_id" : function (){
            this.getListData()
        },
        "options.filter.name" : function (){
            this.getListData()
        },
        "options.filter.contact" : function (){
            this.getListData()
        },
        "options.filter.status" : function (){
            this.getListData()
        },
    },
    methods: {
        async getListData(url) {
            this.options.loader = true
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            await axios.get(url ?? this.dataUrl, {params: Object.assign(this.options.request, this.options.filter)})
                .then(res => {
                    this.options.responseData = res.data.data
                    this.options.links = res.data.links
                    this.options.meta = res.data.meta
                    this.options.loader = false
                })
                .catch(err => {
                    console.log(err)
                })
        },
        setOrderable(orderBy, orderDir) {
            this.options.request.orderBy = orderBy;
            this.options.request.orderDir = orderDir;
            this.getListData()
        }
    },
}
</script>

