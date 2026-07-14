<template>
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Id</th>
                <th scope="col">Quote</th>
                <th scope="col">Author</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="(quote, index) in quotes" :key="index">
                <th scope="row">{{ index + 1 }}</th>
                <td>{{ quote.id }}</td>
                <td>{{ quote.quote }}</td>
                <td>{{ quote.author }}</td>
            </tr>
        </tbody>
    </table>
</template>
<script setup lang="ts">
import { Quote } from '../types/QuoteInterFace';

interface Props {
  quotes: Quote[];
}

defineProps<Props>();
</script>