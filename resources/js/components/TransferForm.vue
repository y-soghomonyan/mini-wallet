<script setup>
import { ref } from 'vue';
import axios from 'axios';

const props = defineProps({
    error: String,
    success: String
});

const emit = defineEmits(['transfer-complete', 'update:error', 'update:success']);

const receiverId = ref('');
const amount = ref('');
const loading = ref(false);

const handleSubmit = async () => {
    if (!receiverId.value || !amount.value) {
        emit('update:error', 'Please fill in all fields');
        return;
    }

    loading.value = true;
    emit('update:error', '');
    emit('update:success', '');

    try {
        const response = await axios.post('/api/transactions', {
            receiver_id: parseInt(receiverId.value),
            amount: parseFloat(amount.value)
        });

        emit('update:success', response.data.message);
        emit('transfer-complete', response.data);
        
        // Clear form
        receiverId.value = '';
        amount.value = '';

        // Clear success message after 5 seconds
        setTimeout(() => {
            emit('update:success', '');
        }, 5000);
    } catch (err) {
        if (err.response && err.response.data && err.response.data.errors) {
            const errors = err.response.data.errors;
            emit('update:error', Object.values(errors).flat().join(' '));
        } else if (err.response && err.response.data && err.response.data.message) {
            emit('update:error', err.response.data.message);
        } else {
            emit('update:error', 'Transfer failed. Please try again.');
        }
    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <h3 class="text-2xl font-bold text-gray-900 mb-6">Send Money</h3>
        
        <!-- Alert Messages -->
        <div v-if="error" class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
            {{ error }}
        </div>
        <div v-if="success" class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ success }}
        </div>

        <form @submit.prevent="handleSubmit" class="space-y-4">
            <div>
                <label for="receiverId" class="block text-sm font-medium text-gray-700 mb-2">
                    Receiver ID
                </label>
                <input type="number" 
                       id="receiverId"
                       v-model="receiverId"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Enter user ID"
                       required>
            </div>

            <div>
                <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">
                    Amount
                </label>
                <input type="number" 
                       id="amount"
                       v-model="amount"
                       step="0.01"
                       min="0.01"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="0.00"
                       required>
                <p class="mt-2 text-sm text-gray-500">
                    Commission: 1.5% fee applies
                </p>
            </div>

            <button type="submit" 
                    :disabled="loading"
                    class="w-full px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                {{ loading ? 'Processing...' : 'Send Money' }}
            </button>
        </form>
    </div>
</template>

