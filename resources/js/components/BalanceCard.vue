<script setup>
import { computed } from 'vue';

const props = defineProps({
    balance: {
        type: Number,
        required: true
    }
});

const formattedBalance = computed(() => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(props.balance);
});
</script>

<template>
    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl shadow-xl p-8">
        <div class="text-white">
            <p class="text-lg opacity-90">Current Balance</p>
            <h2 class="text-5xl font-bold mt-2">{{ formattedBalance }}</h2>
        </div>
    </div>
</template>

