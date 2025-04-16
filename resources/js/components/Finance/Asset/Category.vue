<template>
    <div>
        <div class="row">
            <div class="col-md-5">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title mb-0">Major Category</h3>
                        <div class="card-tools">
                            <!-- <button class="btn btn-sm btn-primary" @click="newMajorCategory"><i class="fa fa-plus-circle"></i> Add New</button> -->
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="col-lg-10">
                                <input type="text" v-model="majorFields.name" class="form-control" placeholder="Major Category Name">
                            </div>
                            <div class="col-lg-2">
                                <button type="button" class="btn btn-primary btn-block" @click="majorCategorySave" :disabled="majorBtnDisable"><i v-if="majorBtnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i>Save</button>
                            </div>
                        </div>
                        <div class="form-group row mb-0">
                            <div class="col-lg-12">
                                <table class="table table-bordered mb-0">
                                    <thead>
                                        <tr class="text-center">
                                            <th>Sl</th>
                                            <th>Category Name</th>
                                            <th>#</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(mjr, k) in majorData" :key="k">
                                            <td class="text-center">{{ k+1 }}</td>
                                            <td>{{ mjr.name }}</td>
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
            <div class="col-md-7">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title mb-0">Minor Category</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="col-lg-5">
                                <v-select v-model="minorFields.major_category_id" :options="majorData" :reduce="(m) => m.id" label="name" placeholder="Select Please..."></v-select>
                            </div>
                            <div class="col-lg-5">
                                <input type="text" v-model="minorFields.name" class="form-control" placeholder="Minor Category Name">
                            </div>
                            <div class="col-lg-2">
                                <button type="button" class="btn btn-primary btn-block" @click="minorCategorySave" :disabled="minorBtnDisable"><i v-if="minorBtnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i>Save</button>
                            </div>
                        </div>
                        <div class="form-group row mb-0">
                            <div class="col-lg-12">
                                <table class="table table-bordered mb-0">
                                    <thead>
                                        <tr class="text-center">
                                            <th>Sl</th>
                                            <th>Major Category</th>
                                            <th>Category Name</th>
                                            <th>#</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(mnr, k) in minorData" :key="k">
                                            <td class="text-center">{{ k+1 }}</td>
                                            <td>{{ mnr.major?.name }}</td>
                                            <td>{{ mnr.name }}</td>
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
                id: null
            },
            minorFields:{
                major_category_id: null,
                name: null,
                id: null
            },
        };
    },
    created() {
        this.assetCateogryList();
    },
    computed: {

    },
    methods: {
        editMajor(data){
            this.majorFields = {
                id: data.id,
                name: data.name
            }
        },
        editMinor(data){
            this.minorFields = {
                id: parseInt(data.id),
                name: data.name,
                major_category_id: parseInt(data.major_category_id)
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
                            name: null
                        }
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        async minorCategorySave(){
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
                            name: null
                        }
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
            
            await axios.get(`/accounting/asset-category-list`, {param: type})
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