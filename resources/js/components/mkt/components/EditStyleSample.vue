<template>
    <div class="">
        <!-- Button trigger modal -->
        <button id="edit-style-sample-modal" hidden type="button" class="btn btn-primary" data-toggle="modal"
                data-target="#static-edit-style-sample-modal"></button>

        <!-- Modal -->
        <div class="modal fade" id="static-edit-style-sample-modal" data-backdrop="static" data-keyboard="false" tabindex="-1"
             aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl shadow border-0" style="min-width: 900px">
                <div class="modal-content">
                    <div class="modal-header bg-primary shadow">
                        <h5 class="modal-title text-white" id="staticBackdropLabel">Edit Style Sample</h5>
                        <button id="update-style-close-btn" type="button" class="close" data-dismiss="modal"
                                aria-label="Close">
                            <span>Close</span>
                        </button>
                    </div>
                    <div class="modal-body">
                      <div class="mt-3">
                          <form @submit.prevent="updateStyleSample()">
                              <div class="row">
                                  <div class="col-sm-8">
                                      <div class="row">
                                          <div class="col-sm-5">
                                              <div class="form-group has-float-label ">
                                                  <input type="text" id="category" name="category" v-model="$parent.editableStyleSample.category"
                                                         placeholder="Enter category"
                                                         class="col-xs-12 form-control" autocomplete="off" required/>
                                                  <label for="category"> Category </label>
                                              </div>
                                              <div class="form-group has-float-label ">
                                                  <input v-model="$parent.editableStyleSample.style_number" type="text" id="style_number"
                                                         name="style_number"
                                                         placeholder="Enter style number"
                                                         class="col-xs-12 form-control" autocomplete="off" required/>
                                                  <label for="style_number"> Style Number </label>
                                              </div>

                                              <div class="form-group has-float-label ">
                                                  <input v-model="$parent.editableStyleSample.original_style_name" type="text" id="original_style_name"
                                                         name="original_style_name"
                                                         placeholder="Enter original style name"
                                                         class="col-xs-12 form-control" autocomplete="off" required/>
                                                  <label for="original_style_name"> Original Style Name </label>
                                              </div>

                                              <div class="form-group has-float-label ">
                                                  <input v-model="$parent.editableStyleSample.end_customer" type="text" id="end_customer"
                                                         name="end_customer"
                                                         placeholder="Enter end customer"
                                                         class="col-xs-12 form-control" autocomplete="off" required/>
                                                  <label for="end_customer"> End Customer </label>
                                              </div>
                                              <div class="form-group has-float-label ">
                                                  <input v-model="$parent.editableStyleSample.mill" type="text" id="mill" name="mill"
                                                         placeholder="Enter mill"
                                                         class="col-xs-12 form-control" autocomplete="off" required/>
                                                  <label for="mill"> Mill </label>
                                              </div>

                                              <div class="form-group has-float-label ">
                                                  <input v-model="$parent.editableStyleSample.description" type="text" id="description" name="description"
                                                         placeholder="Enter description"
                                                         class="col-xs-12 form-control" autocomplete="off" required/>
                                                  <label for="description"> Description </label>
                                              </div>

                                              <div class="form-group has-float-label ">
                                <textarea v-model="$parent.editableStyleSample.fabric_description" name="fabric_description"
                                          id="fabric_description" rows="2"
                                          placeholder="Enter Fabric Description" class="form-control"></textarea>
                                                  <label for="fabric_description"> Fabric Description </label>
                                              </div>
                                          </div>
                                          <div class="col-sm-7 border-left border-right">
                                              <div class="form-group has-float-label ">
                                                  <input v-model="$parent.editableStyleSample.fabric_price" type="number" id="fabric_price"
                                                         name="fabric_price"
                                                         step="any"
                                                         placeholder="Enter Fabric Price"
                                                         class="col-xs-12 form-control" autocomplete="off" required/>
                                                  <label for="fabric_price"> Fabric Price </label>
                                              </div>
                                              <div class="form-group has-float-label ">
                                                  <input v-model="$parent.editableStyleSample.fabric_coo" type="text" id="fabric_coo" name="fabric_coo"
                                                         placeholder="Enter Fabric COO"
                                                         class="col-xs-12 form-control" autocomplete="off" required/>
                                                  <label for="fabric_coo"> Fabric COO </label>
                                              </div>
                                              <div class="form-group has-float-label">
                                                  <input v-model="$parent.editableStyleSample.market_place" type="text" id="marketplace" name="marketplace"
                                                         placeholder="Enter Marketplace"
                                                         class="col-xs-12 form-control" autocomplete="off"/>
                                                  <label for="marketplace"> Marketplace </label>
                                              </div>
                                              <div class="form-group has-float-label ">
                                                  <input v-model="$parent.editableStyleSample.sam" type="number" id="sam" name="sam" placeholder="Enter SAM"
                                                         step="any" class="col-xs-12 form-control" autocomplete="off" required/>
                                                  <label for="sam">SAM </label>
                                              </div>
                                              <div class="form-group has-float-label ">
                                                  <input v-model="$parent.editableStyleSample.min_value" type="number" id="min_value"
                                                         name="min_value"
                                                         step="any"
                                                         placeholder="Enter min value"
                                                         class="col-xs-12 form-control" autocomplete="off" required/>
                                                  <label for="min_value"> Min Value </label>
                                              </div>
                                              <div class="form-group has-float-label ">
                                                  <input v-model="$parent.editableStyleSample.cm" type="number" id="cm" name="cm" placeholder="Enter CM"
                                                         step="any" class="col-xs-12 form-control" autocomplete="off" required/>
                                                  <label for="cm">CM </label>
                                              </div>
                                              <div class="form-group has-float-label ">
                                                  <input v-model="$parent.editableStyleSample.fob" type="number" id="fob" name="fob" placeholder="Enter FOB"
                                                         step="any" class="col-xs-12 form-control" autocomplete="off" required/>
                                                  <label for="fob">FOB </label>
                                              </div>
                                              <div class="form-group has-float-label">
                                                  <v-select role="button" v-model="$parent.editableStyleSample.flx"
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
                                          <div v-for="(feature,index) in $parent.editableStyleSample.feature" class="d-flex justify-content-between">

                                              <h5 class="mt-2 text-muted mr-2"> {{
                                                      $parent.editableStyleSample.feature.length < 10 ? 0 : ''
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
                                      <div v-if="$parent.editableStyleSample.imageUrl" class="w-100 mb-4">
                                          <label> Image </label><br>
                                          <img :src="$parent.editableStyleSample.imageUrl" alt="" width="200" height="200">
                                      </div>
                                      <div class="form-group file-zone ">
                                          <label> Image </label>
                                          <input @change="onImageChange" type="file" name="image" id="image"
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
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "EditStyleSample",
    data() {
        return {
            url: window.location.origin,
        }
    },

    methods: {
        onImageChange(e) {
            this.$parent.editableStyleSample.image = e.target.files[0];
            this.$parent.editableStyleSample.imageUrl = URL.createObjectURL(e.target.files[0]);
        },
        addMoreFeature() {
            this.$parent.editableStyleSample.feature.push({
                features: ""
            })
        },
        removeMoreFeature(index) {
            if (this.$parent.editableStyleSample.feature.length > 1)
                this.$parent.editableStyleSample.feature.splice(index, 1)
        },
        updateStyleSample() {
            document.getElementById('loading').style.display = "block"
            let formData = new FormData();
            for (let key of Object.keys(this.$parent.editableStyleSample)) {
                if (Array.isArray(this.$parent.editableStyleSample[key])) {
                    this.$parent.editableStyleSample[key].forEach(data => {
                        formData.append(`${key}[]`, data.features);
                    })
                } else {
                    if(this.$parent.editableStyleSample[key] != ""){
                        formData.append(key, this.$parent.editableStyleSample[key]);
                    }
                }
            }

            const config = {
                headers: {'content-type': 'multipart/form-data'}
            }

            axios.post(this.url + '/mkt/style-sample/update/' +  this.$parent.editableStyleSample.id, formData, config).then((res) => {
                if (res.data.status == 200) {
                    this.$parent.getStyleSample()
                    this.resetForm()
                    $.notify(res.data.message, 'success');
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
            document.getElementById('edit-style-sample-modal').click();
            document.getElementById('update-style-close-btn').click();
            this.$parent.editableStyleSample = {}
        }
    }
}
</script>

<style scoped>

</style>
