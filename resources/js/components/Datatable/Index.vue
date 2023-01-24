<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel" style="margin-bottom: -1rem;">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select v-model="filter.department_id" :options="departments" label="department"
                                          :reduce="department=>department.department" id="designation_id" placeholder="Type to search department ...">
                                    <template slot="no-options">
                                        Type to search department ...
                                    </template>
                                </v-select>
                                <label for="designation_id">Department</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select v-model="filter.designation_id" :options="designations" label="hr_designation_name"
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
                                <v-select v-model="filter.section_id" :options="sections" label="hr_designation_name"
                                          :reduce="designation=>designation.hr_designation_id" id="designation_id" placeholder="Type to search sections ...">
                                    <template slot="no-options">
                                        Type to search sections ...
                                    </template>
                                </v-select>
                                <label for="designation_id">Section</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select v-model="filter.line_id" :options="lines" label="hr_designation_name"
                                          :reduce="designation=>designation.hr_designation_id" id="designation_id" placeholder="Type to search lines ...">
                                    <template slot="no-options">
                                        Type to search lines ...
                                    </template>
                                </v-select>
                                <label for="designation_id">Line</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control float-right" type="text" placeholder="Name..."
                                       v-model="filter.name" />
                                <label for="buyer">Name</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control float-right" type="text" placeholder="Contact..."
                                       v-model="filter.contact" />
                                <label for="buyer">Contact</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                <input type="radio" id="customRadio-2" name="customRadio-10" v-model="filter.status" class="custom-control-input bg-success">
                                <label class="custom-control-label" for="customRadio-2"> Active </label>
                            </div>
                            <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                <input type="radio" id="customRadio-3" name="customRadio-10" v-model="filter.status" class="custom-control-input bg-danger">
                                <label class="custom-control-label" for="customRadio-3"> In-Active </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <app-datatable :options="options"/>
    </div>
</template>

<script>
export default {
    name: "Index",
    components: {},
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
                    },
                    {
                        title: 'Name',
                        type: 'link',
                        key: 'as_name',
                        url: '/datatable',
                        isVisible: true,
                    },
                    {
                        title: 'Contact',
                        type: 'text',
                        key: 'as_contact',
                        isVisible: true,
                    },
                    {
                        title: 'Designation',
                        type: 'object',
                        key: 'designation',
                        isVisible: true,
                        modifier: (item, row) => {
                            return item?.hr_designation_name
                        }
                    },
                    {
                        title: 'Department',
                        type: 'object',
                        key: 'department',
                        isVisible: true,
                        modifier: (item, row) => {
                            return item?.hr_department_name
                        }
                    },
                    {
                        title: 'Section',
                        type: 'object',
                        key: 'section',
                        isVisible: true,
                        modifier: (item, row) => {
                            return item?.hr_section_name
                        }
                    },
                    {
                        title: 'Line',
                        type: 'object',
                        key: 'line',
                        isVisible: true,
                        modifier: (item, row) => {
                            return item?.hr_line_name
                        }
                    },
                    {
                        title: 'Avatar',
                        type: 'component',
                        key: 'as_pic',
                        isVisible: true,
                        componentName: 'thumbnail'
                    },
                    {
                        title: 'Status',
                        type: 'custom-html',
                        key: 'as_status',
                        isVisible: true,
                        modifier: (item, row) => {
                            return row.as_status === '1' ? '<span class="badge badge-info">Active</span>' : '<span class="badge badge-danger">In-active</span>'
                        }
                    },
                    {
                        title: 'Action',
                        type: 'action',
                        key: 'actions',
                        isVisible: true,
                        componentName: 'action-button'
                    }
                ],
                meta: {},
                links: {},
                request: {
                    per_page: 30,
                    search: ""
                },
                exports: {
                    csv: '/export-csv',
                    excel: '/export-excel',
                    pdf: '/export-pdf',
                    print: '/export-print',
                }
            },
            filter:{
                designation_id:''
            },
            designations:[],
            departments:[],
            sections:[],
            lines:[],
        }
    },
    mounted() {
        this.getListData()
    },
    methods: {
        async getListData(url) {
            this.options.loader = true
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            await axios.get(url ?? this.dataUrl, {params: this.options.request})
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
    },
}
</script>

