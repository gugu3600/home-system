<template>
  <form @submit.prevent="handleSubmit">
    <slot></slot>
  </form>
</template>

<script setup>
import { defineEmits } from 'vue';

const emit = defineEmits(['submit']);

const handleSubmit = () => {
  emit('submit');
};
</script>