<template>
  <div class="d-flex mb-3 mt-3">
      <a href="javascript:void(0)" class="mx-1"
          :class="{ disabled: currentPage === 1 || reqInprogress}"
          @click="goToPage(currentPage - 1)">Prev</a>

      <span class="mx-1">Page {{ currentPage }} of {{ totalPage }}</span>

      <a href="javascript:void(0)" class="mx-1"
          :class="{ disabled: currentPage === totalPage || reqInprogress }"
          @click="goToPage(currentPage + 1)">Next</a>
  </div>
</template>
<script setup lang="ts">
interface Props {
  currentPage: number;
  totalPage: number;
  reqInprogress: boolean
}

defineProps<Props>();

const emit = defineEmits<{
  (e: 'goToPage', page: number): void;    
}>();

const goToPage = (page: number) => {
  emit('goToPage', page);    
};
</script>
 
 