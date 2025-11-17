<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import Pusher from 'pusher-js';
import axios from 'axios';
import BalanceCard from '../components/BalanceCard.vue';
import ConnectionStatus from '../components/ConnectionStatus.vue';
import TransferForm from '../components/TransferForm.vue';
import TransactionList from '../components/TransactionList.vue';

// State
const user = ref(null);
const balance = ref(0);
const error = ref('');
const success = ref('');
const pusherConnected = ref(false);
const csrfToken = ref('');
const refreshTrigger = ref(0);

// Pusher
let pusher = null;
let channel = null;

// Transaction list ref
const transactionListRef = ref(null);

// Methods
const loadUser = async () => {
    try {
        const response = await axios.get('/api/user');
        user.value = response.data;
        balance.value = parseFloat(response.data.balance);
    } catch (err) {
        console.error('Failed to load user:', err);
    }
};

const handleTransferComplete = (data) => {
    balance.value = parseFloat(data.new_balance);
    refreshTrigger.value++;
};

const formatCurrency = (value) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(value);
};

const initPusher = () => {
    if (!user.value) return;

    const pusherKey = import.meta.env.VITE_PUSHER_APP_KEY;
    const pusherCluster = import.meta.env.VITE_PUSHER_APP_CLUSTER;

    pusher = new Pusher(pusherKey, {
        cluster: pusherCluster,
        authEndpoint: '/broadcasting/auth',
        auth: {
            headers: {
                'X-CSRF-TOKEN': csrfToken.value,
            },
        },
    });

    pusher.connection.bind('connected', () => {
        pusherConnected.value = true;
        console.log('Pusher connected');
    });

    pusher.connection.bind('disconnected', () => {
        pusherConnected.value = false;
        console.log('Pusher disconnected');
    });

    channel = pusher.subscribe(`private-user.${user.value.id}`);
    
    channel.bind('pusher:subscription_succeeded', () => {
        console.log('Successfully subscribed to channel:', `private-user.${user.value.id}`);
    });
    
    channel.bind('pusher:subscription_error', (error) => {
        console.error('Subscription error:', error);
    });

    channel.bind('transaction.completed', async (data) => {
        console.log('Transaction completed event received:', data);
        
        // Update balance
        await loadUser();
        
        // Reload transactions
        refreshTrigger.value++;
        
        // Show notification
        if (data.transaction && user.value) {
            if (data.transaction.receiver_id === user.value.id) {
                success.value = `Received ${formatCurrency(data.transaction.amount)} from ${data.transaction.sender.name}`;
            } else {
                success.value = `Sent ${formatCurrency(data.transaction.amount)} to ${data.transaction.receiver.name}`;
            }
            
            // Clear notification after 5 seconds
            setTimeout(() => {
                success.value = '';
            }, 5000);
        }
    });
};

// Lifecycle
onMounted(async () => {
    // Get CSRF token
    const tokenMeta = document.head.querySelector('meta[name="csrf-token"]');
    if (tokenMeta) {
        csrfToken.value = tokenMeta.content;
    }
    
    await loadUser();
    initPusher();
});

onUnmounted(() => {
    if (channel) {
        channel.unbind_all();
        pusher.unsubscribe(channel.name);
    }
    if (pusher) {
        pusher.disconnect();
    }
});
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-4xl font-bold text-gray-900">Mini Wallet</h1>
                        <p class="text-gray-600 mt-1">Welcome, {{ user?.name }}</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <ConnectionStatus :connected="pusherConnected" />
                        <form action="/logout" method="POST" class="inline">
                            <input type="hidden" name="_token" :value="csrfToken">
                            <button type="submit" 
                                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Balance Card -->
            <div class="mb-8">
                <BalanceCard :balance="balance" />
            </div>

            <!-- Two Column Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Transfer Form -->
                <div class="lg:col-span-1">
                    <TransferForm 
                        v-model:error="error"
                        v-model:success="success"
                        @transfer-complete="handleTransferComplete"
                    />
                </div>

                <!-- Transaction History -->
                <div class="lg:col-span-2">
                    <TransactionList 
                        ref="transactionListRef"
                        :current-user-id="user?.id || 0"
                        :refresh-trigger="refreshTrigger"
                    />
                </div>
            </div>
        </div>
    </div>
</template>
