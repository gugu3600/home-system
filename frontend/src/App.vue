<script setup>
import { RouterView } from 'vue-router';
import { onMounted } from 'vue';
import { csrfStore } from './stores/csrfStore';


onMounted(async () => {

  await csrfStore();
})
</script>

<template>

  <div class="container">

    <div class="header">

    </div>

    <main>
      <div class="container">
        <RouterView />
      </div>
    </main>
  </div>

</template>

<style scoped></style>
