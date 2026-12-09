<template>
    <AppLayout title="Statistics">
        <div class="container">
            <div class="header">
                <h1 class="title">Statistics</h1>
                <Select v-model="period" @update:modelValue="fetchStatistics">
                    <option value="7">Last 7 days</option>
                    <option value="30">Last 30 days</option>
                    <option value="90">Last 90 days</option>
                </Select>
            </div>

            <div class="stats-grid">
                <Card>
                    <template #header>
                        <h3>Habits</h3>
                    </template>
                    <div class="stat">
                        <span class="stat__value">{{ statistics.habits.total_completions }}</span>
                        <span class="stat__label">Total Completions</span>
                    </div>
                    <div class="stat">
                        <span class="stat__value">{{ Math.round(statistics.habits.average_streak) }}</span>
                        <span class="stat__label">Average Streak</span>
                    </div>
                </Card>

                <Card>
                    <template #header>
                        <h3>Goals</h3>
                    </template>
                    <div class="stat">
                        <span class="stat__value">{{ statistics.goals.completed_goals }}</span>
                        <span class="stat__label">Completed Goals</span>
                    </div>
                    <div class="stat">
                        <span class="stat__value">{{ Math.round(statistics.goals.completion_rate) }}%</span>
                        <span class="stat__label">Completion Rate</span>
                    </div>
                </Card>

                <Card>
                    <template #header>
                        <h3>Journal</h3>
                    </template>
                    <div class="stat">
                        <span class="stat__value">{{ statistics.journal.total_entries }}</span>
                        <span class="stat__label">Total Entries</span>
                    </div>
                    <div class="stat">
                        <span class="stat__value">{{ statistics.journal.average_mood.toFixed(1) }}</span>
                        <span class="stat__label">Average Mood</span>
                    </div>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import Card from '@/Components/Card.vue';
import Select from '@/Components/Select.vue';

const props = defineProps({
    statistics: {
        type: Object,
        required: true,
    },
    period: {
        type: String,
        default: '30',
    },
});

const period = ref(props.period);

const fetchStatistics = () => {
    router.visit(`/statistics?period=${period.value}`, {
        preserveState: true,
    });
};
</script>

<style scoped>
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
}

.stat {
    display: flex;
    flex-direction: column;
    padding: 1rem 0;
}

.stat__value {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--primary);
}

.stat__label {
    font-size: 0.9rem;
    color: var(--text-soft);
}
</style>
