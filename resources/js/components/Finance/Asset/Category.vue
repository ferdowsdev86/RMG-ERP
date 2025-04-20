<template>
    <div>
        <div class="row">
            <div class="col-md-6">
                <div class="card card-info">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h3 class="card-title mb-0">Major Category</h3>
                        <div class="card-tools">
                            <button class="btn btn-sm btn-primary" @click="newMajorCategory"><i class="fa fa-plus-circle"></i> Add New</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="form-group row" v-if="addMajorCategory">
                            <div class="col-lg-5 pr-0">
                                <input type="text" v-model="majorFields.name" class="form-control" placeholder="Major Category Name">
                            </div>
                            <div class="col-lg-2 pr-0">
                                <input type="text" v-model="majorFields.depreciation_rate" class="form-control" placeholder="Depreciation Rate">
                            </div>
                            <div class="col-lg-2 pr-0">
                                <input type="text" v-model="majorFields.code" class="form-control" placeholder="Code">
                            </div>
                            <div class="col-lg-3">
                                <button type="button" class="btn btn-primary" @click="majorCategorySave" :disabled="majorBtnDisable"><i v-if="majorBtnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i> Save</button>
                                <button class="btn btn-danger" @click="addMajorCategory = false">Cancel</button>
                            </div>
                        </div>
                        <div class="form-group row mb-0">
                            <div class="col-lg-12">
                                <table class="table table-bordered mb-0">
                                    <thead>
                                        <tr class="text-center">
                                            <th>Sl</th>
                                            <th>Category Code/Name</th>
                                            <th>Deprciation Rate</th>
                                            <th>#</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(mjr, k) in majorData" :key="k">
                                            <td class="text-center">{{ k+1 }}</td>
                                            <td>[{{ mjr.code }}] {{ mjr.name }}</td>
                                            <td class="text-center">{{ mjr.depreciation_rate }}</td>
                                            <td class="text-center">
                                                <a class="btn btn-xs btn-primary" @click="editMajor(mjr)"><i class="fa fa-edit"></i></a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-info">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h3 class="card-title mb-0">Minor Category</h3>
                        <div class="card-tools">
                            <button class="btn btn-sm btn-primary" @click="newMinorCategory"><i class="fa fa-plus-circle"></i> Add New</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="form-group row" v-if="addMinorCategory">
                            <div class="col-lg-3 pr-0">
                                <v-select v-model="minorFields.major_category_id" :options="majorData" :reduce="(m) => m.id" label="name" placeholder="Select Please..."></v-select>
                            </div>
                            <div class="col-lg-4 pr-0">
                                <input type="text" v-model="minorFields.name" class="form-control" placeholder="Minor Category Name">
                            </div>
                            <div class="col-lg-2 pr-0">
                                <input type="text" v-model="minorFields.code" class="form-control" placeholder="Code">
                            </div>
                            <div class="col-lg-3">
                                <button type="button" class="btn btn-primary" @click="minorCategorySave" :disabled="minorBtnDisable"><i v-if="minorBtnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i>Save</button>
                                <button class="btn btn-danger" @click="addMinorCategory = false">Cancel</button>
                            </div>
                        </div>
                        <div class="form-group row mb-0">
                            <div class="col-lg-4 mb-2">
                                <v-select v-model="dataFilter.major_category_id" :options="majorData" :reduce="(m) => m.id" label="name" placeholder="Select Please..."></v-select>
                            </div>
                            <div class="col-lg-12">
                                <table class="table table-bordered mb-0">
                                    <thead>
                                        <tr class="text-center">
                                            <th>Sl</th>
                                            <th>Major Category Code/Name</th>
                                            <th>Category Code/Name</th>
                                            <th>#</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(mnr, k) in minorData" :key="k">
                                            <td class="text-center">{{ k+1 }}</td>
                                            <td>[{{ mnr.major?.code }}] {{ mnr.major?.name }}</td>
                                            <td>[{{ mnr.code }}] {{ mnr.name }}</td>
                                            <td class="text-center">
                                                <a class="btn btn-xs btn-primary" @click="editMinor(mnr)"><i class="fa fa-edit"></i></a>
                                            </td>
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
</template>
<script>
export default {
    name: "AssetCategory",
    data() {
        return {
            addMajorCategory: false,
            addMinorCategory: false,
            majorLoader: false,
            minorLoader: false,
            majorBtnDisable: false,
            majorBtnLoader: false,
            minorBtnDisable: false,
            minorBtnLoader: false,
            majorData: [],
            minorData: [],
            majorFields:{
                name: null,
                id: null,
                depreciation_rate: null,
                code: null
            },
            minorFields:{
                major_category_id: null,
                name: null,
                id: null,
                code: null
            },
            dataFilter:{
                major_category_id: null,
            }
        };
    },
    created() {
        this.assetCateogryList();
    },
    computed: {

    },
    watch: {
        "dataFilter.major_category_id": function () {
            this.assetCateogryList('minor');
        },
    },
    methods: {
        newMajorCategory(){
            this.addMajorCategory = true;
            this.majorFields = {
                id: null,
                name: null,
                depreciation_rate: null,
                code: null
            };
        },
        newMinorCategory(){
            this.addMinorCategory = true;
            this.minorFields = {
                major_category_id: null,
                id: null,
                name: null,
                code: null
            };
        },
        editMajor(data){
            this.addMajorCategory = true;
            this.majorFields = {
                id: data.id,
                name: data.name,
                depreciation_rate: data.depreciation_rate,
                code: data.code
            }            
        },
        editMinor(data){
            this.addMinorCategory = true;
            this.minorFields = {
                id: parseInt(data.id),
                name: data.name,
                major_category_id: parseInt(data.major_category_id),
                code: data.code
            }
        },
        async majorCategorySave(){
            this.majorBtnDisable = this.majorBtnLoader = true;
            await axios.post('/accounting/major-category-save', {params: this.majorFields})
                .then((rsp) => {
                    console.log(rsp);
                    this.majorBtnDisable = this.majorBtnLoader = false;
                    $.notify(rsp.data.message, rsp.data.status);
                    if (rsp.data.status === 'success') {
                        this.assetCateogryList('major');
                        this.majorFields = {
                            id: null,
                            name: null,
                            depreciation_rate: null,
                            code: null
                        };
                        this.addMajorCategory = false;
                    }
                })
                .catch((err) => {
                    let errors = err.errors;
                    let errorsHtml = "";

                    $.notify(err.message, 'error');
                    console.log(err);
                });
        },
        async minorCategorySave(){
            if(this.minorFields.name == null || this.minorFields.name == ''){
                return $.notify('Name is required', 'error');
            }

            if(this.minorFields.code == null || this.minorFields.code == ''){
                return $.notify('Code is required', 'error');
            }

            this.minorBtnDisable = this.minorBtnLoader = true;
            await axios.post('/accounting/minor-category-save', {params: this.minorFields})
                .then((rsp) => {
                    console.log(rsp);
                    this.minorBtnDisable = this.minorBtnLoader = false;
                    $.notify(rsp.data.message, rsp.data.status);
                    if (rsp.data.status === 'success') {
                        this.assetCateogryList('minor');
                        this.minorFields = {
                            major_category_id: null,
                            id: null,
                            name: null,
                            code: null
                        };
                        this.addMinorCategory = false;
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        async assetCateogryList(type = null){
            if(type && type == 'major'){
                this.majorData = [];
            } else if(type && type == 'minor'){
                this.minorData = [];
            } else {
                this.majorData = [];
                this.minorData = [];
            }
            
            await axios.get(`/accounting/asset-category-list`, { params: Object.assign({type}, this.dataFilter) })
            .then((rsp) => {
                console.log(rsp);
                if(type && type == 'major'){
                    this.majorData = rsp.data.major;
                } else if(type && type == 'minor'){
                    this.minorData = rsp.data.minor;
                } else {
                    this.majorData = rsp.data.major;
                    this.minorData = rsp.data.minor;
                }
            });
        },
    }
};
</script>