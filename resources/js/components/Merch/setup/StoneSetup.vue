<template>
    <div>
        <div class="row">
            <div class="col-md-5">
                <div class="card card-info">
                    <div class="card-header d-flex align-items-center justify-content-between py-2">
                        <h3 class="card-title mb-0 font-weight-bold">Stone Category</h3>
                        <div class="card-tools">
                            <button class="btn btn-sm btn-primary" @click="stoneCategory"><i class="fa fa-plus-circle"></i></button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="form-group row" v-if="addStoneCategory">
                            <div class="col-lg-8 pr-0">
                                <input type="text" v-model="stoneCategoryFields.category_name" class="form-control" placeholder="Category Name">
                            </div>
                            <div class="col-lg-4">
                                <button type="button" class="btn btn-primary" @click="stoneCategorySave" :disabled="stoneCatBtnDisable">
                                    <i v-if="stoneCatBtnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i>
                                </button>
                                <button class="btn btn-danger" @click="addStoneCategory = false">
                                    <i class="fa fa-times-circle"></i>
                                </button>
                            </div>
                        </div>
                        <div class="form-group row mb-0">
                            <div class="col-lg-12">
                                <table class="table table-bordered mb-0">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="py-1">Sl</th>
                                            <th class="py-1">Category Name</th>
                                            <th class="py-1">#</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(dt, k) in stoneCategoryData" :key="k">
                                            <td class="text-center">{{ k+1 }}</td>
                                            <td>{{ dt.category_name }}</td>
                                            <td class="text-center">
                                                <a class="btn btn-xs btn-primary" @click="editCategory(dt)"><i class="fa fa-edit"></i></a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stone Type Section Start-->
            <div class="col-md-7">
                <div class="card card-info">
                    <div class="card-header d-flex align-items-center justify-content-between py-2">
                        <h3 class="card-title mb-0 font-weight-bold">Stone Types</h3>
                        <div class="card-tools">
                            <button class="btn btn-sm btn-primary" @click="newStoneType"><i class="fa fa-plus-circle"></i></button>
                        </div>
                    </div>
                    <div class="card-body">
                        <template v-if="addStoneType">
                            <div class="form-group row">
                                <div class="col-lg-4">
                                    <v-select v-model="stoneTypeFields.mr_stone_category_id" :options="stoneCategoryData" :reduce="(m) => m.id" label="category_name" placeholder="Select Please..."></v-select>
                                    <label class="custom-label">Category</label>
                                </div>
                                <div class="col-lg-4">
                                    <input type="text" v-model="stoneTypeFields.stone_name" class="form-control" placeholder="Stone Name">
                                    <label class="custom-label">Stone Name</label>
                                </div>
                                <div class="col-lg-4">
                                    <button type="button" class="btn btn-primary" @click="stoneTypeSave" :disabled="stoneTypeBtnDisable"><i v-if="stoneTypeBtnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i></button>
                                    <button class="btn btn-danger" @click="addStoneType = false"><i class="fa fa-times-circle"></i></button>
                                </div>
                                <!-- <div class="col-lg-4">
                                    <input type="text" v-model="stoneTypeFields.process_time" class="form-control" placeholder="Process Time">
                                    <label class="custom-label">Process Time</label>
                                </div> -->
                            </div>
                            <!-- 
                            <div class="form-group row">                                
                                <div class="col-lg-4">
                                    <input type="text" v-model="stoneTypeFields.chemical" class="form-control" placeholder="Chemical">
                                    <label class="custom-label">Chemical</label>
                                </div>
                                <div class="col-lg-4">
                                    <input type="text" v-model="stoneTypeFields.consumption_rate" class="form-control" placeholder="Consumption">
                                    <label class="custom-label">Consumption</label>
                                </div>
                            </div> -->
                        </template>

                        <div class="form-group row mb-0">
                            <div class="col-lg-4 mb-2">
                                <v-select v-model="dataFilter.mr_stone_category_id" :options="stoneCategoryData" :reduce="(m) => m.id" label="category_name" placeholder="Select Please..."></v-select>
                                <label class="custom-label">Category Filter</label>
                            </div>
                            <div class="col-lg-12">
                                <table class="table table-bordered mb-0">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="py-1">Sl</th>
                                            <th class="py-1">Category</th>
                                            <th class="py-1">Type Name</th>
                                            <!-- <th>Process Time</th>
                                            <th>Chemical</th>
                                            <th>Consumption Rate</th> -->
                                            <th class="py-1">#</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(dt, k) in stoneTypeList" :key="k">
                                            <td class="text-center">{{ k+1 }}</td>
                                            <td>{{ dt.mr_stone_category?.category_name }}</td>
                                            <td>{{ dt.stone_name }}</td>
                                            <!-- <td class="text-right">{{ dt.process_time }}</td>
                                            <td>{{ dt.chemical }}</td>
                                            <td class="text-right">{{ dt.consumption_rate }}</td> -->
                                            <td class="text-center">
                                                <a class="btn btn-xs btn-primary" @click="editStoneType(dt)"><i class="fa fa-edit"></i></a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Stone Type Section End -->
        </div>
    </div>
</template>

<script>
export default {
    name: "StoneSetup",
    data() {
        return {
            addStoneCategory: false,
            addStoneType: false,
            majorLoader: false,
            minorLoader: false,
            stoneCatBtnDisable: false,
            stoneCatBtnLoader: false,
            stoneTypeBtnDisable: false,
            stoneTypeBtnLoader: false,            
            stoneTypeList: [],

            stoneCategoryData: [],
            stoneCategoryFields:{
                category_name: null,
                id: null
            },

            stoneTypeFields:{
                id: null,
                mr_stone_category_id: null,
                stone_name: null,
                process_time: null,
                chemical: null,
                consumption_rate: null
            },
            dataFilter:{
                mr_stone_category_id: null,
            }
        };
    },
    created() {
        this.getStoneCategoryList();
        this.getStoneTypeList();
    },
    computed: {

    },
    watch: {
        "dataFilter.mr_stone_category_id": function () {
            this.getStoneTypeList();
        },
    },
    methods: {
        //stone category section start
        stoneCategory(){
            this.addStoneCategory = true;
            this.stoneCategoryFields = {
                id: null,
                category_name: null
            };
        },
        editCategory(data){
            this.addStoneCategory = true;
            this.stoneCategoryFields = {
                id: data.id,
                category_name: data.category_name
            }
        },
        async stoneCategorySave(){
            this.stoneCatBtnDisable = this.stoneCatBtnLoader = true;
            await axios.post('/merch/setup/stone/category-save', {params: this.stoneCategoryFields})
                .then((rsp) => {
                    console.log(rsp);
                    this.stoneCatBtnDisable = this.stoneCatBtnLoader = false;
                    // $.notify(rsp.data.message, rsp.data.status);
                    if (rsp.data.error == false) {
                        this.getStoneCategoryList();
                        this.stoneCategoryFields = {
                            id: null,
                            category_name: null
                        };
                        this.addStoneCategory = false;
                    } else {

                    }
                })
                .catch((err) => {
                    let errors = err.errors;
                    let errorsHtml = "";

                    // $.notify(err.message, 'error');
                    console.log(err);
                });
        },
        async getStoneCategoryList(){
            this.stoneCategoryData = [];
            await axios.get(`/merch/setup/stone/category-list`)
            .then((rsp) => {
                console.log(rsp);
                this.stoneCategoryData = rsp.data;
            })
            .catch((err) => {
                console.log(err);
            });
        },
        //stone category section end

        //stone type section start
        async getStoneTypeList(){
            this.stoneTypeList = [];
            await axios.get(`/merch/setup/stone/type-list`, { params: Object.assign(this.dataFilter) })
            .then((rsp) => {
                console.log(rsp);
                this.stoneTypeList = rsp.data;
            })
            .catch((err) => {
                console.log(err);
            });
        },

        newStoneType(){
            this.addStoneType = true;
            this.stoneTypeFields = {
                id: null,
                mr_stone_category_id: null,
                stone_name: null,
                process_time: null,
                chemical: null,
                consumption_rate: null
            };
        },
        
        editStoneType(data){
            this.addStoneType = true;
            this.stoneTypeFields = {
                id: parseInt(data.id),
                mr_stone_category_id: parseInt(data.mr_stone_category_id),
                stone_name: data.stone_name,
                process_time: data.process_time,
                chemical: data.chemical,
                consumption_rate: data.consumption_rate
            }

            console.log(this.stoneTypeFields);
        },
        
        async stoneTypeSave(){
            this.stoneTypeBtnDisable = this.stoneTypeBtnLoader = true;
            await axios.post('/merch/setup/stone/type-save', {params: this.stoneTypeFields})
                .then((rsp) => {
                    console.log(rsp);
                    this.stoneTypeBtnDisable = this.stoneTypeBtnLoader = false;
                    // $.notify(rsp.data.message, rsp.data.status);
                    if (rsp.data.error == false) {
                        this.getStoneTypeList();
                        this.stoneTypeFields = {
                            id: null,
                            mr_stone_category_id: null,
                            stone_name: null,
                            process_time: null,
                            chemical: null,
                            consumption_rate: null
                        },
                        this.addStoneType = false;
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        //stone type section end
    }
};
</script>

<style scoped>
.custom-label{
    position: absolute;
    top: -10px;
    left: 25px;
    background: #FFF;
    color: cadetblue;
    font-weight: bold;
}
</style>