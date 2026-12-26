// Globals provided by the Latte templates (CDN or classic scripts).
// Type-only file: it produces no JavaScript.
import type * as Bootstrap from 'bootstrap';
import type { Chart as ChartConstructor } from 'chart.js';
import type { TinyMCE } from 'tinymce';
import 'leaflet.markercluster';

declare global {
    const bootstrap: typeof Bootstrap;
    const Chart: typeof ChartConstructor;
    const tinymce: TinyMCE;

    interface Window {
        bootstrap?: typeof Bootstrap;
        i18n?: Record<string, string>;
        t: (key: string, params?: Record<string, string | number>) => string;
        appendAlert: (message: string, type: string) => void;
        initTinyMCE: typeof import('../app/modules/Common/js/tinymce-config').initTinyMCE;
        showSaveFilePicker(options?: {
            suggestedName?: string;
            types?: { description?: string; accept: Record<string, string[]> }[];
        }): Promise<FileSystemFileHandle>;
        webkitAudioContext?: typeof AudioContext;
    }

    interface Navigator {
        // Non-standard, iOS Safari only
        readonly standalone?: boolean;
    }
}
