/**
 * Base URL for API (from env or current origin).
 * Used when calling fetch in api/*.
 */
export function getApiBase(): string {
  const env = import.meta.env.VITE_API_URL
  if (env && String(env).trim()) {
    return String(env).trim().replace(/\/$/, '')
  }
  return window.location.origin
}

const defaultHeaders: HeadersInit = {
  Accept: 'application/json',
}

export async function apiGet<T>(path: string): Promise<T> {
  const base = getApiBase()
  const res = await fetch(`${base}${path}`, { headers: defaultHeaders })
  const data = await res.json()
  if (!res.ok) {
    const msg = (data as { message?: string })?.message ?? `Request failed: ${path}`
    throw new Error(msg)
  }
  return data as T
}

export async function apiPostForm<T>(path: string, body: FormData): Promise<T> {
  const base = getApiBase()
  const res = await fetch(`${base}${path}`, {
    method: 'POST',
    headers: defaultHeaders,
    body,
  })
  const data = await res.json()
  if (!res.ok) {
    const errors = (data as { errors?: Record<string, string[]> })?.errors
    const msg = errors
      ? Object.values(errors).flat().join(' ')
      : (data as { message?: string })?.message ?? `Request failed: ${path}`
    throw new Error(msg)
  }
  return data as T
}

export async function apiDelete(path: string): Promise<void> {
  const base = getApiBase()
  const res = await fetch(`${base}${path}`, {
    method: 'DELETE',
    headers: defaultHeaders,
  })
  const data = await res.json().catch(() => ({}))
  if (!res.ok) {
    const msg = (data as { message?: string })?.message ?? `Request failed: ${path}`
    throw new Error(msg)
  }
}
