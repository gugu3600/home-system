import Login from "@/pages/Login.vue";
import Main from "@/templates/Main.vue";
import { createWebHistory,createRouter } from "vue-router";;


const routes = [
     {path : "/" , component : Main},
     {path : "/register"},
     {path : "/login",component : Login}
]


export const router = createRouter({
     history : createWebHistory(),
     routes
});