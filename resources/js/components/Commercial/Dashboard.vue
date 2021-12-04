<template>
    <div class="content">
        <button type="button" :id="xys" @click="xyz()">Ferdows</button>
        <input type="text" v-if="flag" />
    </div>
</template>

<script>
export default {
    name: "Dashboard",
    data() {
        return {
            flag:false
        };
    },

    computed: {},
    methods: {
        xyz(){
            this.flag = true;
        }

    },
    mounted() {
        console.log("hoi");
    }
};
</script>
