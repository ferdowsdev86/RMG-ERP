<template>
    <div class="">
        <form @submit.prevent="saveStyleInfo()">
            <div class="row">
                <div class="col-sm-8">
                    <div class="row">
                        <div class="col-sm-5">
                            <div class="form-group has-float-label ">
                                <input type="text" id="category" name="category" v-model="styleInfo.category"
                                       placeholder="Enter category"
                                       class="col-xs-12 form-control" autocomplete="off" required/>
                                <label for="category"> Category </label>
                            </div>
                            <div class="form-group has-float-label ">
                                <input v-model="styleInfo.style_number" type="text" id="style_number"
                                       name="style_number"
                                       placeholder="Enter style number"
                                       class="col-xs-12 form-control" autocomplete="off" required/>
                                <label for="style_number"> Style Number </label>
                            </div>

                            <div class="form-group has-float-label ">
                                <input v-model="styleInfo.original_style_name" type="text" id="original_style_name"
                                       name="original_style_name"
                                       placeholder="Enter original style name"
                                       class="col-xs-12 form-control" autocomplete="off" required/>
                                <label for="original_style_name"> Original Style Name </label>
                            </div>

                            <div class="form-group has-float-label ">
                                <input v-model="styleInfo.end_customer" type="text" id="end_customer"
                                       name="end_customer"
                                       placeholder="Enter end customer"
                                       class="col-xs-12 form-control" autocomplete="off" required/>
                                <label for="end_customer"> End Customer </label>
                            </div>
                            <div class="form-group has-float-label ">
                                <input v-model="styleInfo.mill" type="text" id="mill" name="mill"
                                       placeholder="Enter mill"
                                       class="col-xs-12 form-control" autocomplete="off" required/>
                                <label for="mill"> Mill </label>
                            </div>

                            <div class="form-group has-float-label ">
                                <input v-model="styleInfo.description" type="text" id="description" name="description"
                                       placeholder="Enter description"
                                       class="col-xs-12 form-control" autocomplete="off" required/>
                                <label for="description"> Description </label>
                            </div>

                            <div class="form-group has-float-label ">
                                <textarea v-model="styleInfo.fabric_description" name="fabric_description"
                                          id="fabric_description" rows="2"
                                          placeholder="Enter Fabric Description" class="form-control"></textarea>
                                <label for="fabric_description"> Fabric Description </label>
                            </div>
                        </div>
                        <div class="col-sm-7 border-left border-right">
                            <div class="form-group has-float-label ">
                                <input v-model="styleInfo.fabric_price" type="number" id="fabric_price"
                                       name="fabric_price"
                                       step="any"
                                       placeholder="Enter Fabric Price"
                                       class="col-xs-12 form-control" autocomplete="off" required/>
                                <label for="fabric_price"> Fabric Price </label>
                            </div>
                            <div class="form-group has-float-label ">
                                <input v-model="styleInfo.fabric_coo" type="text" id="fabric_coo" name="fabric_coo"
                                       placeholder="Enter Fabric COO"
                                       class="col-xs-12 form-control" autocomplete="off" required/>
                                <label for="fabric_coo"> Fabric COO </label>
                            </div>
                            <div class="form-group has-float-label">
                                <input v-model="styleInfo.market_place" type="text" id="marketplace" name="marketplace"
                                       placeholder="Enter Marketplace"
                                       class="col-xs-12 form-control" autocomplete="off"/>
                                <label for="marketplace"> Marketplace </label>
                            </div>
                            <div class="form-group has-float-label ">
                                <input v-model="styleInfo.sam" type="number" id="sam" name="sam" placeholder="Enter SAM"
                                       step="any" class="col-xs-12 form-control" autocomplete="off" required/>
                                <label for="sam">SAM </label>
                            </div>
                            <div class="form-group has-float-label ">
                                <input v-model="styleInfo.min_value" type="number" id="min_value"
                                       name="min_value"
                                       step="any"
                                       placeholder="Enter min value"
                                       class="col-xs-12 form-control" autocomplete="off" required/>
                                <label for="min_value"> Min Value </label>
                            </div>
                            <div class="form-group has-float-label ">
                                <input v-model="styleInfo.cm" type="number" id="cm" name="cm" placeholder="Enter CM"
                                       step="any" class="col-xs-12 form-control" autocomplete="off" required/>
                                <label for="cm">CM </label>
                            </div>
                            <div class="form-group has-float-label ">
                                <input v-model="styleInfo.fob" type="number" id="fob" name="fob" placeholder="Enter FOB"
                                       step="any" class="col-xs-12 form-control" autocomplete="off" required/>
                                <label for="fob">FOB </label>
                            </div>
                            <div class="form-group has-float-label">
                                <v-select role="button" v-model="styleInfo.flx"
                                          :options="[{id : 0,option : 'Select priority...'},{id : 1,option : 'Low Priority'},{id : 2,option: 'High Priority'}]"
                                          :reduce="priority=>priority.id" label="option"
                                          id="priority">
                                </v-select>
                                <label for="priority">Priority </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="d-flex justify-content-between">
                        <h4> Features </h4>
                        <div class="mb-2">
                            <button type="button" @click="addMoreFeature()" class="btn btn-primary btn-sm bordered-0">
                                + ADD
                            </button>
                        </div>
                    </div>

                    <div class="feature-container border px-3 pt-4 pb-2 rounded">
                        <div v-for="(feature,index) in styleInfo.feature" class="d-flex justify-content-between">

                            <h5 class="mt-2 text-muted mr-2"> {{
                                styleInfo.feature.length < 10 ? 0 : ''
                                }}{{ index + 1 }}. </h5>

                            <div class="form-group has-float-label w-100 mr-1" :id="`style-form-${index}`">
                                <input v-model="feature.features" type="text" :id="`feature-${index}`" name="feature"
                                       :placeholder="`Enter feature ${ index + 1 }`"
                                       class="col-xs-12 form-control" autocomplete="off" required/>
                                <label :for="`feature-${index}`"> Feature {{ index + 1 }}</label>
                            </div>
                            <div v-if="index > 0" class="">
                                <div class="d-flex mt-1">
                                    <i type="button" @click="removeMoreFeature(index)" style="font-size: 15px"
                                       class="text-danger fa fa-times-circle fa-1x"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div v-if="imageUrl" class="w-100 mb-4">
                        <label> Image </label><br>
                        <img :src="imageUrl" alt="" width="200" height="200">
                    </div>
                    <div class="form-group file-zone ">
                        <label> Image </label>
                        <input @change="onImageChange" type="file" name="image" id="image" required
                               data-validation="mime size"
                               data-validation-allowing="jpg, png, jpeg"
                               data-validation-max-size="1M"
                               data-validation-error-msg-size="You can not upload file larger than 1MB"
                               data-validation-error-msg-mime="You can only upload docx, doc, pdf, jpeg, jpg or png type file">
                        <span id="upload_error" class="red" style="display: none; font-size: 14px;">You
                                    can only upload <strong>docx, doc, pdf, jpeg, jpg or png</strong> type file(
                                    <1 MB).</span>

                    </div>
                    <hr>

                    <div class="form-group">
                        <button id="reset" class="btn btn-secondary mr-2" type="reset">
                            <i class="fa fa-refresh"></i> Reset &nbsp;
                        </button>
                        <button style="width: 100px;" class="btn btn-success pull-right" type="submit">
                            <i class="fa fa-save"></i> Save &nbsp;
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</template>

<script>
export default {
    name: "StyleInfoSampleCreate",
    data() {
        return {
            url: window.location.origin,
            styleInfo: {
                category: "",
                style_number: "",
                original_style_name: "",
                end_customer: "",
                description: "",
                fabric_description: "",
                fabric_price: "",
                mill: "",
                fabric_coo: "",
                market_place: "",
                min_value: "",
                sam: "",
                cm: "",
                fob: "",
                image: "",
                flx: 0,
                feature: [
                    {
                        features: ""
                    }
                ]
            },
            imageUrl: null
        }
    },
    methods: {
        onImageChange(e) {
            this.styleInfo.image = e.target.files[0];
            this.imageUrl = URL.createObjectURL(e.target.files[0]);
        },
        addMoreFeature() {
            this.styleInfo.feature.push({
                features: ""
            })
        },
        removeMoreFeature(index) {
            if (this.styleInfo.feature.length > 1)
                this.styleInfo.feature.splice(index, 1)
        },

        saveStyleInfo() {
            document.getElementById('loading').style.display = "block"
            let formData = new FormData();
            for (let key of Object.keys(this.styleInfo)) {
                if (Array.isArray(this.styleInfo[key])) {
                    this.styleInfo[key].forEach(data => {
                        formData.append(`${key}[]`, data.features);
                    })
                } else {
                    formData.append(key, this.styleInfo[key]);
                }
            }
            const config = {
                headers: {'content-type': 'multipart/form-data'}
            }

            axios.post(this.url + '/mkt/style-sample/store', formData, config).then((res) => {
                if (res.data.status == 200) {
                    $.notify(res.data.message, 'success');
                    this.resetForm();
                }
            }).catch(error => {
                if (error.response.data.details) {
                    for (let key of Object.keys(error.response.data.details)) {
                        if (error.response.data.details[key]) {
                            error.response.data.details[key].forEach(errorMessage => {
                                console.log(errorMessage)
                                $.notify(errorMessage ? errorMessage : 'Invalid data send.', 'error')
                            })
                        }
                    }
                } else $.notify('Invalid data send.', 'error')

            }).finally(() => {
                    document.getElementById('loading').style.display = "none"
                }
            )
        },

        resetForm() {
            document.getElementById('reset').click();
            this.styleInfo = {
                category: "",
                style_number: "",
                original_style_name: "",
                end_customer: "",
                description: "",
                fabric_description: "",
                fabric_price: "",
                mill: "",
                fabric_coo: "",
                market_place: "",
                min_value: "",
                sam: "",
                cm: "",
                fob: "",
                image: "",
                feature: [
                    {
                        features: ""
                    }
                ]
            }
        }

    }
}
</script>

<style scoped>

</style>
