<template>
  <div class="modal fade show" style="display: block; z-index: 2000;">
      <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
              <div class="modal-header bg-primary text-white">
                  <h5 class="modal-title text-white font-weight-bold">Upload & Preview Files</h5>
                  <button type="button" class="close text-white" @click="$emit('close')">
                      <span>&times;</span>
                  </button>
              </div>

              <div class="modal-body">
                  <div class="upload-box text-center p-4 border rounded border-dashed" @click="$refs.fileInput.click()"
                      @dragover.prevent @drop.prevent="handleDrop">

                      <i class="fa fa-cloud-upload fa-2x mb-2 text-primary"></i>
                      <p class="text-muted small mb-3">
                          <span>Click or drag files here</span><br>
                          <small>(Multiple files allowed)</small>
                      </p>

                      <div v-if="internalFiles.length" class="d-flex flex-wrap justify-content-center">
                          <div v-for="(file, index) in internalFiles" :key="index" class="position-relative m-2">
                              <img v-if="isImage(file)" :src="getPreview(file)" class="img-thumbnail"
                                  style="width: 100px; height: 100px; object-fit: cover;" />
                              <div v-else class="d-flex align-items-center justify-content-center border rounded"
                                  style="width: 100px; height: 100px; background:#f8f9fa;">
                                  <i class="fa fa-file fa-lg text-muted"></i>
                              </div>

                              <button type="button" class="btn btn-sm btn-link text-danger position-absolute"
                                  style="top:-5px; right:-5px;" @click.stop="removeFile(index)">
                                  <i class="fa fa-times-circle"></i>
                              </button>
                          </div>
                      </div>

                      <input type="file" ref="fileInput" class="d-none" multiple @change="handleFilesUpload" />
                  </div>
              </div>

              <div class="modal-footer">
                  <button type="button" class="btn btn-danger btn-sm" @click="$emit('close')">Close</button>
              </div>
          </div>
      </div>
  </div>
</template>

<script>
export default {
  name: "FileUploadModal",
  props: {
    value: { type: Array, default: () => [] },
  },
  data() {
    return {
      internalFiles: []
    };
  },
  watch: {
    value: {
      handler(val) {
        this.internalFiles = Array.isArray(val) ? [...val] : [];
      },
      immediate: true
    }
  },
  methods: {
    handleFilesUpload(event) {
      const files = Array.from(event.target.files || []);

      files.forEach(file => {
        // OPTIONAL: prevent duplicate files
        const exists = this.internalFiles.some(
          f => f.name === file.name && f.file.size === file.size
        );
        if (exists) return;

        const previewUrl = URL.createObjectURL(file);
        this.internalFiles.push({
          file,
          name: file.name,
          type: file.type,
          previewUrl
        });
      });

      // emit NEW reference
      this.$emit("input", [...this.internalFiles]);

      event.target.value = null;
    },

    handleDrop(e) {
      const files = Array.from(e.dataTransfer.files || []);

      files.forEach(file => {
        const exists = this.internalFiles.some(
          f => f.name === file.name && f.file.size === file.size
        );
        if (exists) return;

        const previewUrl = URL.createObjectURL(file);
        this.internalFiles.push({
          file,
          name: file.name,
          type: file.type,
          previewUrl
        });
      });

      this.$emit("input", [...this.internalFiles]);
    },

    removeFile(index) {
      const file = this.internalFiles[index];

      // cleanup memory
      if (file?.previewUrl) {
        URL.revokeObjectURL(file.previewUrl);
      }

      this.internalFiles.splice(index, 1);
      this.$emit("input", [...this.internalFiles]);
    },

    isImage(fileObj) {
      return fileObj.type && fileObj.type.startsWith("image/");
    },

    getPreview(fileObj) {
      return fileObj.previewUrl;
    }
  },
   beforeDestroy() {
    // cleanup all previews
    this.internalFiles.forEach(f => {
      if (f.previewUrl) {
        URL.revokeObjectURL(f.previewUrl);
      }
    });
  }
};
</script>

<style scoped>
.border-dashed {
  border: 2px dashed #cfd8dc !important;
}
.modal {
  background: rgba(0, 0, 0, 0.4);
}
.upload-box {
  cursor: pointer;
  border: 2px dashed #cfd8dc;
  background-color: #fafafa;
  transition: all 0.25s ease;
}
.upload-box:hover {
  border-color: #0cafc2 !important;
  box-shadow: 0 0 6px rgba(0, 123, 255, 0.2);
}
</style>
