import type { ApiResponse } from '../../../../types/api';

export default class ApiClient {

    async get<T = unknown>(endpoint: string): Promise<ApiResponse<T>> {
        try {
            const response = await fetch(endpoint, {
                headers: { "Accept": "application/json" },
                credentials: "same-origin"
            });

            if (!response.ok) {
                const text = await response.text();
                console.error(`HTTP ${response.status}`, text);
                return { success: false, message: `HTTP ${response.status}` };
            }

            const contentType = response.headers.get("content-type");
            if (!contentType || !contentType.includes("application/json")) {
                const text = await response.text();
                console.error("Non-JSON response:", text);
                return { success: false, message: "Server response is not JSON" };
            }

            return await response.json();
        } catch (err) {
            console.error("GET error:", err);
            return { success: false, message: (err as Error).message };
        }
    }

    async getBlob(endpoint: string): Promise<Blob> {
        const response = await fetch(endpoint, { credentials: 'same-origin' });
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        return await response.blob();
    }

    async getHtml(endpoint: string): Promise<string> {
        try {
            const response = await fetch(endpoint, {
                headers: {
                    "Accept": "text/html"
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            return await response.text();

        } catch (err) {
            console.error("GET HTML error:", err);
            throw err;
        }
    }

    async post<T = unknown>(endpoint: string, payload?: unknown): Promise<ApiResponse<T>> {
        try {
            const response = await fetch(endpoint, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify(payload)
            });

            const contentType = response.headers.get("content-type");
            if (!contentType || !contentType.includes("application/json")) {
                const text = await response.text();
                console.error("Non-JSON response:", text);
                throw new Error("Réponse serveur non JSON");
            }

            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || "Erreur serveur");
            }

            return data;

        } catch (err) {
            console.error("POST error:", err);
            return { success: false, message: (err as Error).message };
        }
    }

    async postFormData<T = unknown>(endpoint: string, formData: FormData): Promise<ApiResponse<T>> {
        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                body: formData
            });

            const contentType = response.headers.get("content-type");
            if (!contentType || !contentType.includes("application/json")) {
                const text = await response.text();
                console.error("Non-JSON response:", text);
                throw new Error(`Réponse serveur non JSON (HTTP ${response.status})`);
            }

            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Erreur serveur');
            }

            return data;

        } catch (err) {
            console.error('POST FormData error:', err);
            return { success: false, message: (err as Error).message };
        }
    }
}
