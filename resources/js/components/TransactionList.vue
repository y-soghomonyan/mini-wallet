<script setup>
import { ref, watch } from 'vue';
import axios from 'axios';
import TransactionItem from './TransactionItem.vue';

const props = defineProps({
    currentUserId: {
        type: Number,
        required: true
    },
    refreshTrigger: {
        type: Number,
        default: 0
    }
});

const transactions = ref([]);
const currentPage = ref(1);
const lastPage = ref(1);
const loading = ref(false);

const loadTransactions = async (page = 1) => {
    loading.value = true;
    try {
        const response = await axios.get(`/api/transactions?page=${page}`);
        transactions.value = response.data.data;
        currentPage.value = response.data.current_page;
        lastPage.value = response.data.last_page;
    } catch (err) {
        console.error('Failed to load transactions:', err);
    } finally {
        loading.value = false;
    }
};

const goToPage = (page) => {
    if (page >= 1 && page <= lastPage.value) {
        loadTransactions(page);
    }
};

// Watch for refresh trigger
watch(() => props.refreshTrigger, () => {
    loadTransactions(1);
});

// Initial load
loadTransactions();

// Expose method for parent component
defineExpose({
    loadTransactions
});
</script>

<template>
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <h3 class="text-2xl font-bold text-gray-900 mb-6">Transaction History</h3>

        <div v-if="loading" class="text-center py-8">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        </div>

        <div v-else-if="transactions.length === 0" class="text-center py-8 text-gray-500">
            No transactions yet
        </div>

        <div v-else class="space-y-4">
            <TransactionItem 
                v-for="transaction in transactions" 
                :key="transaction.id"
                :transaction="transaction"
                :current-user-id="currentUserId"
            />
        </div>

        <!-- Pagination -->
        <div v-if="lastPage > 1" class="mt-6 flex justify-center gap-2">
            <button @click="goToPage(currentPage - 1)"
                    :disabled="currentPage === 1"
                    class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                Previous
            </button>
            <span class="px-4 py-2 text-gray-700">
                Page {{ currentPage }} of {{ lastPage }}
            </span>
            <button @click="goToPage(currentPage + 1)"
                    :disabled="currentPage === lastPage"
                    class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                Next
            </button>
        </div>
    </div>
</template>

