<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { createAd } from '../api/ads'

const router = useRouter()
const imageFile = ref<File | null>(null)
const text = ref('')
const url = ref('')
const loading = ref(false)
const error = ref('')

function onImageChange(e: Event) {
  const target = e.target as HTMLInputElement
  imageFile.value = target.files?.[0] ?? null
}

async function submit() {
  error.value = ''
  if (!imageFile.value || !text.value.trim()) {
    error.value = 'Please select an image and enter text.'
    return
  }
  loading.value = true
  try {
    const form = new FormData()
    form.append('image', imageFile.value)
    form.append('text', text.value.trim())
    if (url.value.trim()) form.append('url', url.value.trim())
    const data = await createAd(form)
    router.push(`/ad/${data.id}`)
  } catch (e) {
    error.value = e instanceof Error ? e.message : 'Network error'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="ad-creator">
    <form @submit.prevent="submit" class="form">
      <div class="field">
        <label for="image">Image</label>
        <input
          id="image"
          type="file"
          accept="image/jpeg,image/png,image/gif,image/webp"
          @change="onImageChange"
          class="input"
        />
        <span v-if="imageFile" class="file-name">{{ imageFile.name }}</span>
      </div>
      <div class="field">
        <label for="text">Ad text</label>
        <textarea id="text" v-model="text" rows="4" placeholder="Enter ad text..." required class="input textarea"></textarea>
      </div>
      <div class="field">
        <label for="url">Link URL (optional)</label>
        <input
          id="url"
          v-model="url"
          type="url"
          placeholder="https://example.com"
          class="input"
        />
        <span class="field-hint">If set, clicking the image or text opens this link in a new tab.</span>
      </div>
      <p v-if="error" class="error">{{ error }}</p>
      <button type="submit" class="btn btn-primary" :disabled="loading">
        {{ loading ? 'Creating...' : 'Create & get code' }}
      </button>
    </form>
  </div>
</template>

<style scoped>
.ad-creator {
  width: 100%;
  max-width: 640px;
  padding: 1.5rem 1.5rem 2rem;
}

.form {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
}

.field {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.field label {
  font-size: 0.875rem;
  font-weight: 500;
  color: var(--color-text-strong, #334155);
}

.input {
  padding: 0.625rem 0.875rem;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-md);
  font-size: 0.9375rem;
  color: var(--color-text-strong, #334155);
  background: var(--color-bg-card);
  transition: border-color 0.15s, box-shadow 0.15s;
}

.input:focus {
  outline: none;
  border-color: var(--color-primary);
  box-shadow: 0 0 0 3px var(--color-primary-light);
}

.textarea {
  resize: vertical;
  min-height: 100px;
}

.file-name,
.field-hint {
  font-size: 0.8125rem;
  color: var(--color-text-muted);
}

.error {
  color: var(--color-error);
  font-size: 0.875rem;
  margin: 0;
}

.btn {
  display: inline-flex;
  align-items: center;
  padding: 0.5rem 1rem;
  font-size: 0.9375rem;
  font-weight: 500;
  border-radius: var(--radius-md);
  border: none;
  cursor: pointer;
  transition: background 0.15s, box-shadow 0.15s;
}

.btn-primary {
  background: var(--color-primary);
  color: #fff;
  align-self: flex-start;
  box-shadow: 0 1px 2px rgba(37, 99, 235, 0.2);
}

.btn-primary:hover:not(:disabled) {
  background: var(--color-primary-hover);
  box-shadow: 0 2px 4px rgba(37, 99, 235, 0.25);
}

.btn-primary:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.btn-secondary {
  background: var(--color-bg-header);
  color: #475569;
}

.btn-secondary:hover {
  background: var(--color-border-light);
  color: #334155;
}
</style>
