import axios from "axios";

export const api = axios.create({
     baseURL : import.meta.env.VITE_APP,
     withCredentials : true,
     xsrfCookieName : "XSRF-TOKEN",
     xsrfHeaderName : "X-XSRF-TOKEN",
     headers : {
          "Content-Type" : "application/json",
          "Accept" : "application/json",
     }
});

api.interceptors.response.use(
     res => res.data,
     error => Promise.reject(error)
)