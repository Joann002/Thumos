<template>
    <div v-if="loading" class="loading-bar">
        <div class="loading-bar__progress" :style="{ width: `${progress}%` }"></div>
    </div>
</template>

<script setup>
import { ref, watch, onMounted } from 'vue';

const props = defineProps({
    loading: {
        type: Boolean,
        default: false,
    },
});

const progress = ref(0);
let interval;

watch(() => props.loading, (newValue) => {
    if (newValue) {
        progress.value = 0;
        startProgress();
    } else {
        progress.value = 100;
        setTimeout(() => {
            progress.value = 0;
            clearInterval(interval);
        }, 300);
    }
});

const startProgress = () => {
    clearInterval(interval);
    interval = setInterval(() => {
        if (progress.value < 90) {
            progress.value += Math.random() * 10;
        }
    }, 500);
};

onMounted(() => {
    if (props.loading) {
        startProgress();
    }
});
</script>

<style scoped>
.loading-bar {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: transparent;
    z-index: 9999;
}

.loading-bar__progress {
    height: 100%;
    background: var(--primary);
    transition: width 0.3s ease;
}
</style>
