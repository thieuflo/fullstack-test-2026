<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { fetchAd, fetchAdCode, deleteAd } from '../api/ads'
import { getApiBase } from '../api/client'
import { downloadFile } from '../utils/download'
import type { AdItem } from '../types/ads'

type EmbedMode = 'download' | 'host'

const router = useRouter()

const route = useRoute()
const adId = computed(() => Number(route.params.id))

const ad = ref<AdItem | null>(null)
const indexHtml = ref('')
const scriptsJs = ref('')
const loading = ref(true)
const error = ref('')
const embedMode = ref<EmbedMode>('download')

const scriptHostUrl = computed(() => {
  if (!adId.value) return ''
  return `${getApiBase()}/api/ads/${adId.value}/scripts.js`
})

const indexHtmlForDisplay = computed(() => {
  if (!indexHtml.value) return ''
  if (embedMode.value === 'host') {
    return indexHtml.value.replace(
      /<script\s+src=["']scripts\.js["']\s*><\/script>/i,
      () => `<script src="${scriptHostUrl.value}"><\/script>`
    )
  }
  return indexHtml.value
})

const previewSrcdoc = computed(() => {
  if (!indexHtml.value || !scriptsJs.value) return ''
  return indexHtml.value.replace(
    /<script\s+src=["']scripts\.js["']\s*><\/script>/i,
    () => `<script>${scriptsJs.value}<\/script>`
  )
})

async function load() {
  if (!adId.value || !Number.isInteger(adId.value)) {
    error.value = 'Invalid ad ID'
    loading.value = false
    return
  }
  loading.value = true
  error.value = ''
  try {
    const [adRes, codeRes] = await Promise.all([
      fetchAd(adId.value),
      fetchAdCode(adId.value),
    ])
    ad.value = adRes
    indexHtml.value = codeRes.index_html
    scriptsJs.value = codeRes.scripts_js
  } catch (e) {
    error.value = e instanceof Error ? e.message : 'Failed to load ad'
  } finally {
    loading.value = false
  }
}

function downloadIndexHtml() {
  if (indexHtmlForDisplay.value) downloadFile('index.html', indexHtmlForDisplay.value, 'text/html')
}

function downloadScriptsJs() {
  if (scriptsJs.value) downloadFile('scripts.js', scriptsJs.value, 'application/javascript')
}

const deleting = ref(false)
async function removeAd() {
  if (!ad.value) return
  if (!confirm(`Delete ad #${ad.value.id}? This cannot be undone.`)) return
  deleting.value = true
  try {
    await deleteAd(ad.value.id)
    router.push('/list-ad')
  } catch (e) {
    error.value = e instanceof Error ? e.message : 'Delete failed'
  } finally {
    deleting.value = false
  }
}

onMounted(() => load())
watch(adId, () => load())
</script>

<template>
  <div class="admin-page ad-detail-page">
    <p v-if="error" class="admin-error">{{ error }}</p>
    <p v-else-if="loading" class="admin-loading">Loading...</p>
    <template v-else-if="ad">
      <header class="page-header page-header--row">
        <div>
          <h1 class="detail-title">Ad #{{ ad.id }}</h1>
          <p class="page-lead">Preview and embed code. Clicks in the preview are tracked.</p>
        </div>
        <div class="header-actions">
          <router-link to="/list-ad" class="btn btn-secondary">Back to list</router-link>
          <button type="button" class="btn btn-danger" :disabled="deleting" @click="removeAd">Delete</button>
        </div>
      </header>

      <div class="admin-card preview-card">
        <div class="card-header">
          <h2 class="card-title">Preview</h2>
        </div>
        <div class="preview-frame-wrap">
          <iframe
            v-if="previewSrcdoc"
            class="preview-iframe"
            title="Ad preview"
            :srcdoc="previewSrcdoc"
            sandbox="allow-scripts allow-same-origin"
          />
        </div>
      </div>

      <div class="admin-card code-card">
        <div class="card-header">
          <h2 class="card-title">Embed code</h2>
          <div class="downloads">
            <button type="button" class="btn btn-primary btn-sm" @click="downloadIndexHtml">Download index.html</button>
            <button type="button" class="btn btn-secondary btn-sm" @click="downloadScriptsJs">Download scripts.js</button>
          </div>
        </div>
        <div class="embed-mode">
          <span class="embed-mode-label">JS source:</span>
          <label class="embed-mode-option">
            <input type="radio" :value="'download'" v-model="embedMode" />
            Download scripts.js and host it yourself
          </label>
          <label class="embed-mode-option">
            <input type="radio" :value="'host'" v-model="embedMode" />
            Load scripts.js from this host
          </label>
        </div>
        <p v-if="embedMode === 'download'" class="hint">Place both files in the same folder or host them together.</p>
        <p v-else class="hint">Use the index.html below; the script loads from <code class="inline-code">{{ scriptHostUrl }}</code></p>
        <div class="preview-grid">
          <div class="preview-block">
            <span class="preview-label">index.html</span>
            <pre><code>{{ indexHtmlForDisplay }}</code></pre>
          </div>
          <div class="preview-block">
            <span class="preview-label">scripts.js</span>
            <pre v-if="embedMode === 'download'"><code>{{ scriptsJs }}</code></pre>
            <p v-else class="script-url-hint">Loaded from host. URL: <a :href="scriptHostUrl" target="_blank" rel="noopener">{{ scriptHostUrl }}</a></p>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<style scoped>
.ad-detail-page {
  max-width: 900px;
}

.detail-title {
  margin: 0 0 0.25rem;
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--color-text-strong);
}

.page-header--row {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 1rem;
  flex-wrap: wrap;
  margin-bottom: 1.5rem;
}

.header-actions {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.page-lead {
  margin: 0;
  font-size: 0.9375rem;
  color: var(--color-text-muted);
}

.preview-card {
  margin-bottom: 1.5rem;
}

.preview-frame-wrap {
  padding: 1rem;
  min-height: 280px;
  background: var(--color-bg-header);
  border-top: 1px solid var(--color-border);
}

.preview-iframe {
  display: block;
  width: 100%;
  min-height: 260px;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-md);
  background: #fff;
}

.code-card .card-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 0.5rem;
}

.downloads {
  display: flex;
  gap: 0.5rem;
}

.embed-mode {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 0.75rem 1.5rem;
  margin: 0 0 0.75rem;
  padding: 0 1.5rem;
}

.embed-mode-label {
  font-size: 0.875rem;
  font-weight: 600;
  color: var(--color-text-strong);
}

.embed-mode-option {
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
  font-size: 0.875rem;
  color: var(--color-text-body);
  cursor: pointer;
}

.embed-mode-option input {
  margin: 0;
}

.hint {
  margin: 0 0 1rem;
  padding: 0 1.5rem;
  font-size: 0.875rem;
  color: var(--color-text-muted);
}

.inline-code {
  font-size: 0.8125rem;
  background: var(--color-bg-header);
  padding: 0.15em 0.4em;
  border-radius: var(--radius-sm);
  word-break: break-all;
}

.script-url-hint {
  margin: 0;
  padding: 0.5rem 0;
  font-size: 0.875rem;
  color: var(--color-text-muted);
}

.script-url-hint a {
  color: var(--color-primary);
  word-break: break-all;
}

.preview-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
  padding: 0 1.5rem 1.5rem;
}

@media (max-width: 768px) {
  .preview-grid {
    grid-template-columns: 1fr;
  }
}

.preview-block {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.preview-label {
  font-size: 0.6875rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: var(--color-text-muted);
}

.preview-block pre {
  margin: 0;
  padding: 0.875rem;
  background: var(--color-bg-header);
  border: 1px solid var(--color-border);
  border-radius: var(--radius-md);
  overflow: auto;
  max-height: 280px;
  font-size: 0.75rem;
  white-space: pre-wrap;
  word-break: break-all;
  color: var(--color-text-body);
}
</style>
