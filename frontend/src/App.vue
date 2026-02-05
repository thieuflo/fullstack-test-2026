<script setup lang="ts">
import MasterLayout from './layouts/MasterLayout.vue'
</script>

<template>
  <MasterLayout>
    <router-view />
  </MasterLayout>
</template>

<style>
* {
  box-sizing: border-box;
}
body {
  margin: 0;
  background: #f3f4f6;
  color: #111;
}
</style>
