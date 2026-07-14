<template>
    <div >
        <h1>Quotes</h1>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <label>Total Records: {{ totalRecords  }}</label>
            <input type="text" class="quote-search" v-model="quoteSearch" placeholder="Search quote id..." />
        </div>
        <div v-if="error" class="alert">{{ error }} <span v-if="retryAfter>0">Retry after {{ retryAfter }} seconds</span></div>
        <QuoteTable :quotes="quotes" />
        <Paginate v-if="!isSearching && totalPage > 1" :reqInprogress :current-page="currentPage" :total-page="totalPage" @go-to-page="goToPage" />
    </div>
</template>
<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'; 
import { watchDebounced } from '@vueuse/core';
import QuoteTable from './components/QuoteTable.vue';
import Paginate from './components/Paginate.vue';
import type { Quote, QuotesResponse } from './types/QuoteInterFace';
import '../css/app.css';

const itemPerPage = 30;
const totalPage = ref(0)
const totalRecords = ref(0)
const retryAfter = ref(0)
const quotes = ref<Quote[]>([]);
const currentPage = ref(1);
const quoteSearch = ref(''); 
const error = ref<string>('');
const reqInprogress = ref<Boolean>(false)

const isSearching = computed(() => quoteSearch.value.trim() !== '');
onMounted(() => {
    fetchQuotes(currentPage.value)
})
 
const fetchQuotes = async (page:number, id: string = '') => {
    currentPage.value = page;
    error.value = ''
    retryAfter.value = 0
    reqInprogress.value = true
    const params = new URLSearchParams({
            page: page.toString(),
        });

    if (id.trim()) {
        params.append('id', id.trim());
    }
    try {
        const response = await fetch(`get-quotes?${params}`);
        const result = await response.json() as QuotesResponse;
        if (!response.ok) {
        if (response.status === 429) {
            error.value = 'Rate limited — try again shortly.';
            retryAfter.value = result.retryAfter || 0;
        }
        else if (response.status === 404) { quotes.value = []; error.value = `No quote with id ${id}.`; }
        else error.value = 'Something went wrong fetching quotes.';
        return;
        }
        quotes.value = result.quotes
        totalPage.value = Math.ceil(result.total / itemPerPage)
        totalRecords.value = result.total
        reqInprogress.value = false

    } catch(e) {
        error.value = 'Something went wrong fetching quotes.';
        reqInprogress.value = false
    }
}
const goToPage = (page: number) => fetchQuotes(page)
watchDebounced(
    quoteSearch,
    () => fetchQuotes(1, quoteSearch.value),
    {
        debounce: 500,
        maxWait: 1000,
    }
);
</script>
<style>
table {
  width: 100%;
  border-collapse: collapse;
  border: 1px solid #333;
}

th,
td {
  border: 1px solid #333;
  padding: 8px 12px;
  text-align: left;
}

th {
  background-color: #f4f4f4;
}
.quote-search{
    height: 30px;
    max-width: 200px;

}

.disabled{
    pointer-events: none;
    opacity: 0.5;
}
</style>