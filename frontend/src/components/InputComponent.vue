<template>
  <div>
    <label :for="id">{{ label }}</label>
    <input :id="id" v-bind="$attrs" :value="modelValue" @input="$emit('update:modelValue',$event.target.value)"/>
  </div>
</template>

<script setup>
import { defineProps } from 'vue';

const props = defineProps({
  id: {
    type: String,
    required: true
  },
  label: {
    type: String,
    required: true
  },

  modelValue : {
     type : String,
     required : true
  }
});
// const model = defineModel(); can use this with v-model modern way
defineEmits("update:modelValue");
</script>