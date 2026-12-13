<template>
    <div
        :class="['file-upload', { 'file-upload--dragging': isDragging }]"
        @drop.prevent="handleDrop"
        @dragover.prevent="isDragging = true"
        @dragleave.prevent="isDragging = false"
    >
        <input
            ref="fileInput"
            type="file"
            :accept="accept"
            :multiple="multiple"
            @change="handleFileChange"
            class="file-upload__input"
        />
        
        <div class="file-upload__content" @click="$refs.fileInput.click()">
            <svg class="file-upload__icon" width="48" height="48" viewBox="0 0 24 24" fill="none">
                <path d="M12 15V3m0 12l-4-4m4 4l4-4M2 17l.621 2.485A2 2 0 004.561 21h14.878a2 2 0 001.94-1.515L22 17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <p class="file-upload__text">
                <span class="file-upload__primary">Click to upload</span> or drag and drop
            </p>
            <p v-if="accept" class="file-upload__hint">{{ accept }}</p>
        </div>

        <div v-if="files.length > 0" class="file-upload__list">
            <div v-for="(file, index) in files" :key="index" class="file-upload__item">
                <span class="file-upload__filename">{{ file.name }}</span>
                <button type="button" @click.stop="removeFile(index)" class="file-upload__remove">
                    ×
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const props = defineProps({
    accept: {
        type: String,
        default: '',
    },
    multiple: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['update:files']);

const fileInput = ref(null);
const files = ref([]);
const isDragging = ref(false);

const handleFileChange = (event) => {
    const selectedFiles = Array.from(event.target.files);
    if (props.multiple) {
        files.value = [...files.value, ...selectedFiles];
    } else {
        files.value = selectedFiles;
    }
    emit('update:files', files.value);
};

const handleDrop = (event) => {
    isDragging.value = false;
    const droppedFiles = Array.from(event.dataTransfer.files);
    
    if (props.multiple) {
        files.value = [...files.value, ...droppedFiles];
    } else {
        files.value = droppedFiles;
    }
    emit('update:files', files.value);
};

const removeFile = (index) => {
    files.value.splice(index, 1);
    emit('update:files', files.value);
};
</script>

<style scoped>
.file-upload {
    border: 2px dashed var(--border);
    border-radius: var(--radius);
    transition: all 0.2s ease;
}

.file-upload--dragging {
    border-color: var(--primary);
    background: rgba(99, 102, 241, 0.05);
}

.file-upload__input {
    display: none;
}

.file-upload__content {
    padding: 2rem;
    text-align: center;
    cursor: pointer;
}

.file-upload__icon {
    margin: 0 auto 1rem;
    color: var(--text-soft);
}

.file-upload__text {
    color: var(--text);
    margin-bottom: 0.5rem;
}

.file-upload__primary {
    color: var(--primary);
    font-weight: 600;
}

.file-upload__hint {
    color: var(--text-soft);
    font-size: 0.875rem;
}

.file-upload__list {
    padding: 1rem;
    border-top: 1px solid var(--border);
}

.file-upload__item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem;
    background: var(--surface-2);
    border-radius: var(--radius);
    margin-bottom: 0.5rem;
}

.file-upload__filename {
    font-size: 0.875rem;
    color: var(--text);
}

.file-upload__remove {
    background: none;
    border: none;
    color: var(--danger);
    font-size: 1.5rem;
    cursor: pointer;
    padding: 0;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
