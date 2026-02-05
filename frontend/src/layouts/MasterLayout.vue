<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'

const route = useRoute()

const pageTitle = computed(() => {
  const name = route.name as string
  if (name === 'Dashboard') return 'Dashboard'
  if (name === 'ListAd') return 'Advertisements'
  if (name === 'CreateAd') return 'Create Ad'
  if (name === 'AdDetail') return `Ad #${route.params.id ?? ''}`
  return 'Admin'
})
</script>

<template>
  <div class="admin-layout">
    <aside class="admin-sidebar">
      <div class="sidebar-brand">
        <router-link to="/" class="sidebar-logo">
          <span class="logo-icon" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
          </span>
          <span>Ad Builder</span>
        </router-link>
      </div>
      <nav class="sidebar-nav">
        <router-link to="/" class="sidebar-link" active-class="sidebar-link--active">
          <span class="sidebar-link-icon" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
          </span>
          <span class="sidebar-link-text">Dashboard</span>
        </router-link>
        <router-link to="/list-ad" class="sidebar-link" active-class="sidebar-link--active">
          <span class="sidebar-link-icon" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" x2="21" y1="6" y2="6"/><line x1="8" x2="21" y1="12" y2="12"/><line x1="8" x2="21" y1="18" y2="18"/><line x1="3" x2="3.01" y1="6" y2="6"/><line x1="3" x2="3.01" y1="12" y2="12"/><line x1="3" x2="3.01" y1="18" y2="18"/></svg>
          </span>
          <span class="sidebar-link-text">List Ad</span>
        </router-link>
        <router-link to="/create-ad" class="sidebar-link" active-class="sidebar-link--active">
          <span class="sidebar-link-icon" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
          </span>
          <span class="sidebar-link-text">Create Ad</span>
        </router-link>
      </nav>
      <div class="sidebar-footer">
        <span class="sidebar-version">Admin Panel</span>
      </div>
    </aside>
    <div class="admin-body">
      <header class="admin-topbar">
        <h1 class="topbar-title">{{ pageTitle }}</h1>
      </header>
      <main class="admin-main">
        <div class="page-content">
          <slot />
        </div>
      </main>
    </div>
  </div>
</template>

<style scoped>
.admin-layout {
  min-height: 100vh;
  display: flex;
  background: #f1f5f9;
  font-family: 'Inter', system-ui, -apple-system, sans-serif;
}

.admin-sidebar {
  width: 260px;
  flex-shrink: 0;
  background: #0f172a;
  color: #e2e8f0;
  display: flex;
  flex-direction: column;
  box-shadow: 4px 0 24px rgba(0, 0, 0, 0.08);
}

.sidebar-brand {
  padding: 1.5rem 1.25rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.06);
}

.sidebar-logo {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  font-size: 1.25rem;
  font-weight: 700;
  color: #fff;
  text-decoration: none;
  letter-spacing: -0.02em;
}

.logo-icon {
  display: flex;
  color: #38bdf8;
}

.sidebar-logo:hover {
  color: #f1f5f9;
}

.sidebar-logo:hover .logo-icon {
  color: #7dd3fc;
}

.sidebar-nav {
  flex: 1;
  padding: 1rem 0.75rem;
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.sidebar-link {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.75rem 1rem;
  color: #94a3b8;
  text-decoration: none;
  font-size: 0.9375rem;
  font-weight: 500;
  border-radius: 8px;
  transition: background 0.15s, color 0.15s;
}

.sidebar-link-icon {
  display: flex;
  flex-shrink: 0;
  opacity: 0.9;
}

.sidebar-link:hover {
  background: rgba(255, 255, 255, 0.06);
  color: #e2e8f0;
}

.sidebar-link--active {
  background: rgba(56, 189, 248, 0.12);
  color: #7dd3fc;
}

.sidebar-link--active .sidebar-link-icon {
  color: #38bdf8;
}

.sidebar-footer {
  padding: 1rem 1.25rem;
  border-top: 1px solid rgba(255, 255, 255, 0.06);
}

.sidebar-version {
  font-size: 0.75rem;
  color: #64748b;
}

.admin-body {
  flex: 1;
  min-width: 0;
  display: flex;
  flex-direction: column;
}

.admin-topbar {
  flex-shrink: 0;
  height: 64px;
  padding: 0 2rem;
  display: flex;
  align-items: center;
  background: #fff;
  border-bottom: 1px solid #e2e8f0;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
}

.topbar-title {
  margin: 0;
  font-size: 1.25rem;
  font-weight: 600;
  color: #0f172a;
}

.admin-main {
  flex: 1;
  padding: 1.5rem 2rem 2rem;
  overflow: auto;
}

.page-content {
  width: 100%;
  max-width: 1200px;
  min-width: 0;
  box-sizing: border-box;
}
</style>
