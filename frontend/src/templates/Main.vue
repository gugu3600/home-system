<script setup>
import { authStore } from '@/stores/authStore';
import { onMounted, ref } from 'vue';


const userStore = authStore();
const name = ref(userStore?.user?.value?.name);

onMounted(() => {
     console.log(userStore.user.value);
})
</script>


<template>
     <div v-if="userStore.isLoggedIn">
          <p class="text-success">Hello Welcome {{ name }}</p>
     </div>

     <div v-else>
          <p class="text-danger">Hello Welcome Guest</p>
     </div>
</template>