<script setup lang="ts">
import { onMounted } from 'vue'
import { useAds } from '../composables/useAds'

const { ads, loading, error, stats, load } = useAds()

onMounted(() => {
  load()
})
</script>

<template>
  <div class="admin-page">
    <p class="page-lead">Overview of your advertisements and performance.</p>

    <div v-if="!error && !loading" class="stats-row">
      <div class="stat-card stat-card--primary">
        <span class="stat-value">{{ stats.total }}</span>
        <span class="stat-label">Total Ads</span>
      </div>
      <div class="stat-card stat-card--info">
        <span class="stat-value">{{ stats.impressions }}</span>
        <span class="stat-label">Impressions</span>
      </div>
      <div class="stat-card stat-card--success">
        <span class="stat-value">{{ stats.clicks }}</span>
        <span class="stat-label">Clicks</span>
      </div>
    </div>

    <div class="admin-card">
      <div class="card-header">
        <h2 class="card-title">Recent Advertisements</h2>
        <router-link to="/list-ad" class="card-action">View all</router-link>
      </div>
      <p v-if="error" class="admin-error">{{ error }}</p>
      <p v-else-if="loading" class="admin-loading">Loading...</p>
      <div v-else-if="ads.length === 0" class="admin-empty">No advertisements yet. Create one to get started.</div>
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
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<style scoped>
.stats-row {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
  gap: 1.25rem;
  margin-bottom: 1.5rem;
}

.stat-card {
  background: var(--color-bg-card);
  border: 1px solid var(--color-border);
  border-radius: var(--radius-lg);
  padding: 1.25rem 1.5rem;
  box-shadow: var(--shadow-card);
  border-left: 4px solid var(--color-border);
}

.stat-card--primary {
  border-left-color: var(--color-primary);
  background: linear-gradient(135deg, var(--color-bg-card) 0%, var(--color-bg-header) 100%);
}

.stat-card--info {
  border-left-color: var(--color-info);
  background: linear-gradient(135deg, var(--color-bg-card) 0%, #f0f9ff 100%);
}

.stat-card--success {
  border-left-color: var(--color-success);
  background: linear-gradient(135deg, var(--color-bg-card) 0%, #f0fdf4 100%);
}

.stat-value {
  display: block;
  font-size: 1.75rem;
  font-weight: 700;
  color: var(--color-text-strong);
  letter-spacing: -0.02em;
}

.stat-label {
  font-size: 0.8125rem;
  font-weight: 500;
  color: var(--color-text-muted);
  text-transform: uppercase;
  letter-spacing: 0.03em;
}
</style>
