<template>
  <div class="d-flex">
      <a href="javascript:void(0)" class="mx-1"
          :class="{ disabled: currentPage === 1 }"
          @click="goToPage(currentPage - 1)">Prev</a>

      <span class="mx-1">Page {{ currentPage }} of {{ totalPage }}</span>

      <a href="javascript:void(0)" class="mx-1"
          :class="{ disabled: currentPage === totalPage }"
          @click="goToPage(currentPage + 1)">Next</a>
  </div>
</template>
<script setup lang="ts">
interface Props {
  currentPage: number;
  totalPage: number;
}

defineProps<Props>();

const emit = defineEmits<{
  (e: 'goToPage', page: number): void;    
}>();

const goToPage = (page: number) => {
  emit('goToPage', page);    
};
</script>
<style>
</style>

 