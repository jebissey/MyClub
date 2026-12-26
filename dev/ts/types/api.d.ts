// Envelope of the JSON responses, also built by ApiClient when a request fails.
export interface ApiResponse<T = unknown> {
    success: boolean;
    data?: T;
    message?: string;
    error?: string;
}
