import Auth from "@/services/api/Auth";
import { authStore } from "@/stores/authStore";

export const routeGuard = async (router) => {
     const userStore = authStore();

     router.beforeEach(async (from,to) => {
          
          if(to.meta.auth && !userStore.isLoggedIn.value){
               try {
                    const res = Auth.verify();
                    userStore.setUser(res);
                    return true;
               }
               catch (error){
                    console.log(error.message);
                    return false   
               }
          }
     }) 
}