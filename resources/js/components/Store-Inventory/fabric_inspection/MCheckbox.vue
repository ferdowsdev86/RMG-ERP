<template>
    <input type="checkbox" v-model="checked" :value="value"  />
</template>

<script>
    export default {
        name: 'MCheckbox',
        props: ['value', 'data'],
        data() {
            return {
                checked: this.value
            }
            
        },
        watch: {
            checked(oldVal, newVal) {
                if (newVal) {
                   window.eventBus.$emit('checked', this.data);
                }
                if (!newVal) {
                    window.eventBus.$emit('unchecked', this.data);
                }
                
            }
        }
    }
</script>