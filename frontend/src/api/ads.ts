import { apiGet, apiPostForm, apiDelete } from './client'
import type { AdItem, AdCreateResult, AdCodeResult } from '../types/ads'

export async function fetchAds(): Promise<AdItem[]> {
  return apiGet<AdItem[]>('/api/ads')
}

export async function fetchAd(adId: number): Promise<AdItem> {
  return apiGet<AdItem>(`/api/ads/${adId}`)
}

export async function fetchAdCode(adId: number): Promise<AdCodeResult> {
  return apiGet<AdCodeResult>(`/api/ads/${adId}/code`)
}

export async function createAd(formData: FormData): Promise<AdCreateResult> {
  return apiPostForm<AdCreateResult>('/api/ads', formData)
}

export async function deleteAd(adId: number): Promise<void> {
  return apiDelete(`/api/ads/${adId}`)
}
