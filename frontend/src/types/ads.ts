/** Ad model from API (list + dashboard) */
export interface AdItem {
  id: number
  image_url: string
  text: string
  url?: string | null
  created_at: string
  impressions_count: number
  clicks_count: number
}

/** Response when ad is created successfully */
export interface AdCreateResult {
  id: number
  image_url: string
  text: string
  url?: string | null
  index_html: string
  scripts_js: string
}

/** Response endpoint GET /api/ads/:id/code */
export interface AdCodeResult {
  index_html: string
  scripts_js: string
}
