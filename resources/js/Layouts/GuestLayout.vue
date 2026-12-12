<template>
    <div class="guest-layout">
        <div class="guest-layout__container">
            <div class="guest-layout__logo">
                <h1>Thumos</h1>
            </div>
            <div class="guest-layout__content">
                <slot />
            </div>
        </div>
    </div>
</template>

<script setup>
// Guest layout for login/register pages
</script>

<style scoped>
.guest-layout {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--surface-0);
}

.guest-layout__container {
    width: 100%;
    max-width: 450px;
    padding: 2rem;
}

.guest-layout__logo {
    text-align: center;
    margin-bottom: 2rem;
}

.guest-layout__logo h1 {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--primary);
}

.guest-layout__content {
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 2rem;
}
</style>
