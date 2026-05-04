<script setup>
import ButtonComponent from '@/components/ButtonComponent.vue';
import FormComponent from '@/components/FormComponent.vue';
import InputComponent from '@/components/InputComponent.vue';
import { ref } from 'vue';
import { router } from '@/router/routes';
import { errorStore } from '@/stores/errorStore';
import Auth from '@/services/api/Auth';
import { authStore } from '@/stores/authStore';

const userInfo = ref({
     email: "",
     password: ""
});

const store = errorStore();
const userStore = authStore();

const handleLogin = async () => {

     const user = {
          email: userInfo.value.email,
          password: userInfo.value.password
     }

     if (!user.email || !user.password) {
          return store.setError("Email or Password required");
     }

     try {
          const res = await Auth.login(user);
          userStore.setUser(res.user);
          return router.push("/");
     }

     catch (error) {
         return store.setError(error.message);
          
     }
}
</script>


<template>

     <div class="mx-auto p-0">

          <div v-if="store.isError">
               <p>{{ store.error }}</p>
          </div>
          <FormComponent @submit="handleLogin">

               <InputComponent id="email" type="email" label="Email" placeholder="email" v-model="userInfo.email" />
               <InputComponent id="password" type="password" label="Pasword" placeholder="password" v-model="userInfo.password" />
               <ButtonComponent class="btn btn-success" type="submit">Login</ButtonComponent>
          </FormComponent>
     </div>

</template>