import { api } from "@/services/api";

export const csrfStore = async () => {
     return await api.get(import.meta.env.VITE_CSRF);
}