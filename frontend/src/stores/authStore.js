import { computed, ref } from "vue";

const user = ref(null);
const setUser = (auth) => user.value = auth;
const isLoggedIn = computed(() => !!user.value);
export const authStore = () => ({user,setUser,isLoggedIn});