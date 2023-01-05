<template>
<div class="">
    <!-- Button trigger modal -->
    <button type="button" id="delete-modal" hidden=""  class="btn btn-primary" data-toggle="modal" data-target="#deleteModal">
    </button>

    <!-- Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                    <button type="button" class="close text-right pr-3 pt-2" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                <div class="modal-body">
                    <h4 class="my-4 ml-3"><i class="fa fa-exclamation text-danger mr-2"></i> Are you want to Delete this Style Sample ?</h4>
                   <div class="text-right">
                       <button id="close-model" type="button" class="btn btn-sm  btn-outline-secondary mr-2" data-dismiss="modal">No</button>
                       <button @click="$parent.deleteStyleSample" type="button" class="btn btn-sm  btn-primary">Yes</button>
                   </div>
                </div>
            </div>
        </div>
    </div>
</div>
</template>

<script>
export default {
    name: "DeleteStyleSmapleModal"
}
</script>

<style scoped>

</style>
