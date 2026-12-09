<template>
    <div class="progress">
        <div
            class="progress__bar"
            :style="{ width: `${value}%`, backgroundColor: color }"
        ></div>
    </div>
</template>

<script setup>
defineProps({
    value: {
        type: Number,
        required: true,
        validator: (val) => val >= 0 && val <= 100,
    },
    color: {
        type: String,
        default: 'var(--primary)',
    },
});
</script>

<style scoped>
.progress {
    width: 100%;
    height: 8px;
    background: var(--surface-2);
    border-radius: 999px;
    overflow: hidden;
}

.progress__bar {
    height: 100%;
    transition: width 0.3s ease;
    border-radius: 999px;
}
</style>
