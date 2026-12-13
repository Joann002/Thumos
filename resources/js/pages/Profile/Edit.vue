<template>
    <AppLayout title="Profile">
        <div class="container">
            <h1 class="title">Profile Settings</h1>

            <Card>
                <template #header>
                    <h2>Profile Information</h2>
                </template>

                <form @submit.prevent="submit">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            required
                            class="input"
                        />
                        <span v-if="form.errors.name" class="error">{{ form.errors.name }}</span>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            required
                            class="input"
                        />
                        <span v-if="form.errors.email" class="error">{{ form.errors.email }}</span>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn--primary" :disabled="form.processing">
                            Save Changes
                        </button>
                    </div>
                </form>
            </Card>

            <Card class="mt-6">
                <template #header>
                    <h2>Delete Account</h2>
                </template>

                <p class="text-soft mb-4">
                    Once your account is deleted, all of its resources and data will be permanently deleted.
                </p>

                <button type="button" @click="confirmDelete" class="btn btn--danger">
                    Delete Account
                </button>
            </Card>
        </div>
    </AppLayout>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Card from '@/Components/Card.vue';

const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    name: props.user.name,
    email: props.user.email,
});

const submit = () => {
    form.put('/profile', {
        preserveScroll: true,
    });
};

const confirmDelete = () => {
    if (confirm('Are you sure you want to delete your account?')) {
        form.delete('/profile');
    }
};
</script>

<style scoped>
.container {
    max-width: 800px;
    margin: 0 auto;
    padding: 2rem;
}

.title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 2rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    font-weight: 500;
    margin-bottom: 0.5rem;
    color: var(--text);
}

.input {
    width: 100%;
    padding: 0.75rem 1rem;
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    color: var(--text);
}

.error {
    color: var(--danger);
    font-size: 0.875rem;
    margin-top: 0.25rem;
    display: block;
}

.form-actions {
    margin-top: 2rem;
}

.mt-6 {
    margin-top: 3rem;
}

.mb-4 {
    margin-bottom: 1.5rem;
}

.text-soft {
    color: var(--text-soft);
}
</style>
