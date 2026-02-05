import { ref, computed } from 'vue'
import { fetchAds } from '../api/ads'
import type { AdItem } from '../types/ads'

/**
 * Composable for ad list: fetch list, loading, error, stats.
 * Used in DashboardView and ListAdView.
 */
export function useAds() {
  const ads = ref<AdItem[]>([])
  const loading = ref(true)
  const error = ref('')

  const stats = computed(() => ({
    total: ads.value.length,
    impressions: ads.value.reduce((s, a) => s + a.impressions_count, 0),
    clicks: ads.value.reduce((s, a) => s + a.clicks_count, 0),
  }))

  async function load() {
    loading.value = true
    error.value = ''
    try {
      ads.value = await fetchAds()
    } catch (e) {
      error.value = e instanceof Error ? e.message : 'Failed to load ads'
    } finally {
      loading.value = false
    }
  }

  return { ads, loading, error, stats, load }
}
