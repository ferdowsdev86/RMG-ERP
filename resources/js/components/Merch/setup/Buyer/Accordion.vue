<template>
  <div>
    <button type="button"
      @click="toggleAccordion()"
      class="accordion-btn"
      :aria-expanded="isOpen"
      :aria-controls="`collapse${_uid}`"
    >
      <slot name="title" />
      <i :class="isOpen ? 'fa fa-chevron-up' : 'fa fa-chevron-down'"></i>
    </button>

    <div v-show="isOpen" :id="`collapse${_uid}`">
      <slot name="content" />
    </div>
  </div>
</template>

<script>

export default {
    name:"Accordion",
  data() {
    return {
      isOpen: false,
    };
  },

  methods: {
    toggleAccordion() {
      this.isOpen = !this.isOpen;
    },
  },
};
</script>
<style scoped>
.accordion-btn {
    width: 100%;
background: #f4f9fa;
padding: 5px 13px;
display: flex;
justify-content: space-between;
align-items: center;
}
</style>