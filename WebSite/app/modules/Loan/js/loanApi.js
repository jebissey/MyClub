import { t } from '/app/modules/Common/js/i18n.js';
import ApiClient from '../../Common/js/ApiClient.js';
const client = new ApiClient();
/**
 * Calls the loan API and returns the "data" part of the response.
 * ApiClient never throws, so failures are turned back into exceptions here
 * to let callers use a plain try/catch.
 *
 * @param {string}      url
 * @param {string}      method  'GET' or 'POST'
 * @param {object|null} body    JSON payload for POST requests
 * @returns {Promise<*>}
 */
export async function api(url, method = 'GET', body = null) {
    const json = method === 'GET'
        ? await client.get(url)
        : await client.post(url, body ?? {});
    if (!json.success)
        throw new Error(json.message || json.error || t('loan.msg.error'));
    return json.data;
}
