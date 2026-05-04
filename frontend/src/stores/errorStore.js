import { computed, ref } from "vue";

const error = ref(null);
const setError = function (err) {
     error.value = err;
}
const isError = computed(() => !!error.value);

export const errorStore = () => {

     return {error,setError,isError};
}
