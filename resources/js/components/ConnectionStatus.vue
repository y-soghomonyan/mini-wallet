<script setup>
defineProps({
    connected: {
        type: Boolean,
        required: true
    }
});
</script>

<template>
    <div class="flex items-center gap-2">
        <div :class="connected ? 'bg-green-500' : 'bg-red-500'" 
             class="w-3 h-3 rounded-full animate-pulse"></div>
        <span class="text-sm text-gray-600">
            {{ connected ? 'Real-time updates active' : 'Connecting...' }}
        </span>
    </div>
</template>

