<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useAds } from '../composables/useAds'
import { fetchAdCode, deleteAd } from '../api/ads'
import { downloadFile } from '../utils/download'
import type { AdItem } from '../types/ads'

const { ads, loading, error, load } = useAds()
const downloadingId = ref<number | null>(null)
const deletingId = ref<number | null>(null)

async function downloadCode(ad: AdItem) {
  downloadingId.value = ad.id
  try {
    const data = await fetchAdCode(ad.id)
    downloadFile('index.html', data.index_html, 'text/html')
    downloadFile('scripts.js', data.scripts_js, 'application/javascript')
  } catch (e) {
    error.value = e instanceof Error ? e.message : 'Download failed'
  } finally {
    downloadingId.value = null
  }
}

async function removeAd(ad: AdItem) {
  if (!confirm(`Delete ad #${ad.id}? This cannot be undone.`)) return
  deletingId.value = ad.id
  try {
    await deleteAd(ad.id)
    await load()
  } catch (e) {
    error.value = e instanceof Error ? e.message : 'Delete failed'
  } finally {
    deletingId.value = null
  }
}

onMounted(() => {
  load()
})
</script>

<template>
  <div class="admin-page">
    <header class="page-header page-header--row">
      <p class="page-lead">Manage ads and download embed code.</p>
      <router-link to="/create-ad" class="btn btn-primary">
        <span class="btn-icon" aria-hidden="true">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
        </span>
        New Ad
      </router-link>
    </header>

    <div class="admin-card">
      <div class="card-header">
        <h2 class="card-title">All Advertisements</h2>
      </div>
      <p v-if="error" class="admin-error">{{ error }}</p>
      <p v-else-if="loading" class="admin-loading">Loading...</p>
      <div v-else-if="ads.length === 0" class="admin-empty">No ads yet. Create one to get started.</div>
      <div v-else class="table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Image</th>
              <th class="col-text">Text</th>
              <th>Impressions</th>
              <th>Clicks</th>
              <th>Created</th>
              <th class="col-actions">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="ad in ads" :key="ad.id">
              <td><span class="cell-id">{{ ad.id }}</span></td>
              <td>
                <a :href="ad.image_url" target="_blank" rel="noopener" class="thumb-link">
                  <img :src="ad.image_url" alt="" class="thumb-img" loading="lazy" />
                </a>
              </td>
              <td class="col-text" :title="ad.text">{{ ad.text }}</td>
              <td>{{ ad.impressions_count }}</td>
              <td>{{ ad.clicks_count }}</td>
              <td class="cell-muted">{{ new Date(ad.created_at).toLocaleString() }}</td>
              <td class="col-actions">
                <router-link :to="`/ad/${ad.id}`" class="btn btn-secondary btn-sm">View</router-link>
                <button
                  type="button"
                  class="btn btn-secondary btn-sm"
                  :disabled="downloadingId === ad.id"
                  @click="downloadCode(ad)"
                >
                  {{ downloadingId === ad.id ? '...' : 'Download code' }}
                </button>
                <button
                  type="button"
                  class="btn btn-danger btn-sm"
                  :disabled="deletingId === ad.id"
                  @click="removeAd(ad)"
                >
                  {{ deletingId === ad.id ? '...' : 'Delete' }}
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<style scoped>
.page-lead {
  margin: 0;
}
.col-actions {
  width: 260px;
}
.col-actions .btn {
  margin-right: 0.25rem;
  margin-bottom: 0.25rem;
}
</style>
