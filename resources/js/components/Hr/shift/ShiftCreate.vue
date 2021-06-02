<template>
    <div>
        <a href="#" @click.prevent="showModal" class="btn btn-light bg-white border">
            {{ 'Create Shift' }}
        </a>

        <base-modal v-show="modalCreate" @close="hideModal">
            <template v-slot:header>
                <p class="mb-0" >Create</p>
            </template>

            <template v-slot:body>
                
            </template>

            <template v-slot:footer>
                <button @click="hideModal" type="button" class="btn btn-light border">
                    <span v-text="{{'Close'}}"></span>
                </button>
                <button @click="create" :disabled="isInvalid || isUpdating"
                    type="button" class="btn btn-action border px-5">
                    <div v-if="isUpdating" class="spinner-border spinner-border-sm text-white">
                        <span class="sr-only" v-text="{{'Loading....'}}"></span>
                    </div>
                    <span v-else v-text="{{'Create'}}"></span>
                </button>
            </template>
        </base-modal>
    </div>
</template>

<script type="text/javascript">
/*import Wysiwyg from './../../Common/Wysiwyg.vue';
*/
export default {
    //components: { Wysiwyg},

    data () {
        return {
            modalCreate: false,
            title: '',
            url: '',
            body: '',
            started_at: '',
            end_at: ''
        }
    },

    computed: {
        isInvalid () {
            return (
                this.title.length < 3 || this.body.length < 5 ||
                this.title.length > 50 || this.body.length > 5000
            );
        },
    },

    methods: {
        showModal () {
            this.modalCreate = true;
        },
        hideModal () {
            this.modalCreate = false;
        },
        create () {
            //this.startUpdating();

            let data = new FormData();
            data.append('title', this.title);
            data.append('body', this.body);
            data.append('url', this.url);
            data.append('started_at', this.started_at);
            data.append('end_at', this.end_at);

            axios.post('/admin/announcements', data).then(res => {
                //this.runToast(this.__('Success!'), 'Announcement created successfully', 'success');
                location.reload();
            }).catch(error => {
                var errors = "";
                if(error.response.data.errors.title) {
                    errors += error.response.data.errors.title+"\r\n\t";
                }
                if(error.response.data.errors.body) {
                    errors += error.response.data.errors.body;
                }
                //this.runToast(this.__('Error!'), errors, 'danger');
                //this.stopUpdating();
            });
        },
        updateBody (newValue) {
            this.body = newValue;
        }
    }
}
</script>
