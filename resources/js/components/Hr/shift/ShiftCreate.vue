<template>
    <div>
        <form>
            <div class="row">
                <div class="col-sm-4">
                    <div class="form-group">
                        <select2 :options="units" v-model="unit">
                            <option disabled value="0">Select one</option>
                        </select2>
                    </div>
                </div>
            </div>
        </form>
    </div>
</template>

<script type="text/javascript">
/*import Wysiwyg from './../../Common/Wysiwyg.vue';
*/
export default {
    //components: { Wysiwyg},
    data () {
        return {
            units: [{ id: 1, text: "Hello" }, { id: 2, text: "World" }]
        }
    },

    computed: {
    },

    methods: {
        
    },
    mounted:{
        console.log(this.units)
    }
}
</script>
