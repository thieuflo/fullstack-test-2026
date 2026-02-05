<script setup lang="ts">
import AdCreator from '../components/AdCreator.vue'
</script>

<template>
  <div class="admin-page">
    <p class="page-lead">Upload an image and add copy to generate embeddable ad code.</p>
    <div class="admin-card create-card">
      <div class="card-header">
        <h2 class="card-title">New Advertisement</h2>
      </div>
      <AdCreator />
    </div>
  </div>
</template>

<style scoped>
.admin-card.create-card {
  padding: 0;
  overflow: visible;
}
</style>
