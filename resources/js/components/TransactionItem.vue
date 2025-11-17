<script setup>
import { computed } from 'vue';

const props = defineProps({
    transaction: {
        type: Object,
        required: true
    },
    currentUserId: {
        type: Number,
        required: true
    }
});

const isReceived = computed(() => {
    return props.transaction.receiver_id === props.currentUserId;
});

const formatCurrency = (value) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(value);
};

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>

<template>
    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <div class="flex items-center gap-2">
                    <span :class="isReceived ? 'text-green-600' : 'text-red-600'"
                          class="font-semibold text-lg">
                        {{ isReceived ? '+' : '-' }}{{ formatCurrency(transaction.amount) }}
                    </span>
                    <span v-if="!isReceived" 
                          class="text-sm text-gray-500">
                        (Fee: {{ formatCurrency(transaction.commission_fee) }})
                    </span>
                </div>
                <p class="text-gray-700 mt-1">
                    {{ isReceived ? 'From' : 'To' }}: 
                    <span class="font-medium">
                        {{ isReceived ? transaction.sender.name : transaction.receiver.name }}
                    </span>
                </p>
                <p class="text-sm text-gray-500 mt-1">
                    {{ formatDate(transaction.created_at) }}
                </p>
            </div>
            <div>
                <span :class="isReceived ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                      class="px-3 py-1 rounded-full text-sm font-medium">
                    {{ isReceived ? 'Received' : 'Sent' }}
                </span>
            </div>
        </div>
    </div>
</template>

