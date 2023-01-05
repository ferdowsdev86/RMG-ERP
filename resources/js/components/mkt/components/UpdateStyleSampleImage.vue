<template>
    <div class="">
        <!-- Button trigger modal -->
        <button id="update-style-sample-image-modal" hidden type="button" class="btn btn-primary" data-toggle="modal"
                data-target="#static-update"></button>

        <!-- Modal -->
        <div class="modal fade" id="static-update" data-backdrop="static" data-keyboard="false" tabindex="-1"
             aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl shadow border-0">
                <div class="modal-content">
                    <div class="modal-header bg-primary shadow">
                        <h5 class="modal-title text-white" id="staticBackdropLabel">Update Style Sample Image</h5>
                        <button id="update-image-close-btn" type="button" class="close" data-dismiss="modal"
                                aria-label="Close">
                            <span>Close</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div v-if="imageUrl" class="w-100 mb-4">
                            <label> Image </label><br>
                            <img :src="imageUrl" alt="" width="300" height="300">
                        </div>
                        <form @submit.prevent="updateImage()" action="">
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
                                <button @click="resetForm()" id="upload-reset" class="btn btn-secondary mr-2" type="reset">
                                    <i class="fa fa-refresh"></i> Reset &nbsp;
                                </button>
                                <button style="width: 100px;" class="btn btn-success pull-right" type="submit">
                                    <i class="fa fa-save"></i> Save &nbsp;
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "UpdateStyleSampleImage",
    data() {
        return {
            url: window.location.origin,
            imageUrl: ''
        }
    },

    methods: {
        onImageChange(e) {
            this.$parent.updateImage.image = e.target.files[0];
            this.imageUrl = URL.createObjectURL(this.$parent.updateImage.image);
        },
        updateImage() {
            document.getElementById('loading').style.display = "block"
            let formData = new FormData();
            formData.append('image', this.$parent.updateImage.image);

            const config = {
                headers: {'content-type': 'multipart/form-data'}
            }

            axios.post(this.url + '/mkt/style-sample/update-image/' + this.$parent.updateImage.id, formData, config).then((res) => {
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
            document.getElementById('upload-reset').click();
            document.getElementById('update-image-close-btn').click();
            this.$parent.updateImage = {
                id: "",
                image: "",
            }
            this.imageUrl = null
        }
    }
}
</script>

<style scoped>

</style>
