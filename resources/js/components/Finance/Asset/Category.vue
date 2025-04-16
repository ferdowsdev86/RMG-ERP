<template>
    <div>
        <div class="row">
            <div class="col-md-4">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title mb-0">Major Category</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="col-lg-10">
                                <input type="text" v-model="majorFields.name" class="form-control" placeholder="Major Category Name">
                            </div>
                            <div class="col-lg-2">
                                <button class="btn btn-primary btn-block" @click="majorCategorySave">Save</button>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-lg-12">
                                <table class="table table-bordered mb-0">
                                    <thead>
                                        <tr class="text-center">
                                            <th>Sl</th>
                                            <th>Name</th>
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
            <div class="col-md-8">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title mb-0">Minor Category</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="col-lg-5">
                                <v-select v-model="minorFields.major_category_id">

                                </v-select>
                            </div>
                            <div class="col-lg-5">
                                <input type="text" v-model="minorFields.name" class="form-control" placeholder="Major Category Name">
                            </div>
                            <div class="col-lg-2">
                                <button class="btn btn-primary btn-block" @click="minorCategorySave">Save</button>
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
            this.majorFields.id = data.id;
            this.majorFields.name = data.name;
        },
        async majorCategorySave(){
            this.majorBtnDisable = this.majorBtnLoader = true;
            await axios.post('/accounting/asset-category-save', {params: this.majorFields})
                .then((rsp) => {
                    console.log(rsp);
                    this.majorBtnDisable = this.majorBtnLoader = false;
                    $.notify(rsp.data.message, rsp.data.status);
                    if (rsp.data.status === 'success') {
                        this.assetCateogryList('major');
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        async minorCategorySave(){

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