<template>
    <div class="modal fade bd-example-modal-lg show" tabindex="-1" aria-modal="true" role="dialog" style="display: block; background-color: #00000078;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title">{{ attributes.title }}</h3>
                    <a v-if="attributes.download" :href="attributes.download" target="_blank" class="btn btn-sm btn-primary"><i class="las la-cloud-download-alt"></i> Download</a>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="$parent.openShadeShrinkageSaveAsFileModal = false"><i class="las la-times"></i></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-10">
                            <input type="text" class="form-control" v-model="file_name" placeholder="file name with no comma, slash or special character">
                        </div>
                        <div class="col-2">
                            <button type="button" class="btn btn-primary" @click="$parent.saveShadeShrinkageFile(file_name)" :disabled="attributes.disabledSaveBtn">Save</button>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: 'ShadeShrinkageFileSaveDialog',
        props: ['attributes'],
        data() {
            return {
                file_name: null
            }
        },
        watch: {
            file_name() {
                let regex = /([A-Za-z0-9]+(-[A-Za-z0-9]+)+)/i;
                // /[^a-zA-Z0-9]/g
                this.file_name = this.file_name.replace(/([A-Za-z0-9]+(-[A-Za-z0-9]+)+)/g, '');
            }
        }
    }
</script>