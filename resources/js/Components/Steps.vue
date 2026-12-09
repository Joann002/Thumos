<template>
    <div class="steps">
        <div
            v-for="(step, index) in steps"
            :key="index"
            :class="['step', getStepClass(index)]"
        >
            <div class="step__indicator">
                <span v-if="index < currentStep" class="step__check">✓</span>
                <span v-else class="step__number">{{ index + 1 }}</span>
            </div>
            <div class="step__content">
                <div class="step__title">{{ step }}</div>
            </div>
            <div v-if="index < steps.length - 1" class="step__line"></div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    steps: {
        type: Array,
        required: true,
    },
    currentStep: {
        type: Number,
        default: 0,
    },
});

const getStepClass = (index) => {
    if (index < props.currentStep) return 'step--completed';
    if (index === props.currentStep) return 'step--active';
    return 'step--pending';
};
</script>

<style scoped>
.steps {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 1;
    position: relative;
}

.step__indicator {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    margin-bottom: 0.5rem;
    transition: all 0.3s ease;
}

.step--pending .step__indicator {
    background: var(--surface-2);
    color: var(--text-soft);
}

.step--active .step__indicator {
    background: var(--primary);
    color: white;
}

.step--completed .step__indicator {
    background: var(--success);
    color: white;
}

.step__title {
    font-size: 0.875rem;
    color: var(--text);
    text-align: center;
}

.step__line {
    position: absolute;
    top: 20px;
    left: 50%;
    right: -50%;
    height: 2px;
    background: var(--border);
}

.step--completed .step__line {
    background: var(--success);
}
</style>
