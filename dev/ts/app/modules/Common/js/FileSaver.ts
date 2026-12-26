export const supportsSavePicker = 'showSaveFilePicker' in window;

/**
 * Build a safe file name: trims, removes an existing extension
 * and replaces characters forbidden in file names.
 */
export function sanitizeFileName(rawName: string, extension: string, fallbackBase: string): string {
    const base = rawName
        .trim()
        .replace(new RegExp(`\\.${extension}$`, 'i'), '')
        .replace(/[\\/:*?"<>|]/g, '_');
    return `${base || fallbackBase}.${extension}`;
}

function downloadWithAnchor(blob: Blob, fileName: string): void {
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = fileName;
    document.body.appendChild(link);
    link.click();
    link.remove();
    URL.revokeObjectURL(url);
}

export interface SaveFileOptions {
    fileName: string;
    description: string;
    mimeType: string;
    extension: string;
    getBlob: () => Promise<Blob>;
    onPicked?: () => void;
}

/**
 * Save a file chosen by the user.
 *
 * The save dialog is opened first (it must follow the user gesture),
 * then getBlob() is called, so the wait only covers the real work.
 * Throws an AbortError if the user closes the dialog.
 *
 * @param {object}   options
 * @param {string}   options.fileName    Suggested file name, extension included
 * @param {string}   options.description Label of the file type in the save dialog
 * @param {string}   options.mimeType    MIME type accepted by the save dialog
 * @param {string}   options.extension   Extension without the dot (e.g. 'zip')
 * @param {function} options.getBlob     Async function returning the Blob to save
 * @param {function} [options.onPicked]  Called once the dialog is closed, before getBlob()
 */
export async function saveFile({ fileName, description, mimeType, extension, getBlob, onPicked }: SaveFileOptions): Promise<void> {
    const handle = supportsSavePicker
        ? await window.showSaveFilePicker({
            suggestedName: fileName,
            types: [{
                description,
                accept: { [mimeType]: [`.${extension}`] },
            }],
        })
        : null;

    if (onPicked) {
        onPicked();
    }

    const blob = await getBlob();

    if (handle) {
        const writable = await handle.createWritable();
        await writable.write(blob);
        await writable.close();
    } else {
        downloadWithAnchor(blob, fileName);
    }
}
