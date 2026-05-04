import { api } from "../api";

export default class Auth 
{
     static async login(data)
     {
          try{
               const res = await api.post("/auth/login", data);

               if(!res.success){
                    console.log(res.message);
                    throw new Error(res.message);
               }

               return res.data;
          }

          catch(error){
               console.log(error.message);
               throw new Error(error.message);
          }
          
     }

     static async verify ()
     {
          try {
               const res = await api.get("/auth/verify");

               if (!res.success) {
                    console.log(res.message);
                    throw new Error(res.message);
               }

               return res.data;
          }

          catch (error) {
               console.log(error.message);
               throw new Error(error.message);
          }
     }
}