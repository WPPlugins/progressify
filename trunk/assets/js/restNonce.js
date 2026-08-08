/**
 * Fresh REST nonces for frontend scripts.
 *
 * The nonce localized into a page cannot be trusted on a cached site: page
 * caches and the service worker replay that HTML to other visitors and for
 * longer than a nonce stays valid, and WordPress rejects a request carrying a
 * stale nonce with a 403 before the route ever runs. So: fetch a current one,
 * and when that is not possible send no nonce at all rather than one that is
 * guaranteed to fail (WordPress then treats the request as anonymous).
 */
window.progressifyRestNonce = (function () {
  const jsVars = window['progressify_rest_nonce_js_vars'] || {};

  let cachedNonce = null;

  async function getNonce() {
    if (cachedNonce !== null) {
      return cachedNonce;
    }

    try {
      const response = await fetch(`${jsVars.restUrl}progressify/v1/nonce?_=${Date.now()}`, {
        method: 'GET',
        credentials: 'include',
        cache: 'no-store',
      });

      if (response.ok) {
        const data = await response.json();
        cachedNonce = data && data.nonce ? data.nonce : '';
      } else {
        cachedNonce = '';
      }
    } catch (error) {
      cachedNonce = '';
    }

    return cachedNonce;
  }

  async function getHeaders(extraHeaders) {
    const headers = Object.assign({ 'Content-Type': 'application/json' }, extraHeaders || {});
    const nonce = await getNonce();

    if (nonce) {
      headers['X-WP-Nonce'] = nonce;
    }

    return headers;
  }

  /**
   * JSON request with the nonce attached. A 403 buys exactly one retry with a
   * newly issued nonce, which covers a tab left open long enough for the
   * original to age out.
   */
  async function request(route, options) {
    const settings = options || {};

    const send = async () =>
      fetch(`${jsVars.restUrl}${route}`, {
        method: settings.method || 'POST',
        credentials: 'include',
        headers: await getHeaders(settings.headers),
        body: settings.body === undefined ? undefined : JSON.stringify(settings.body),
      });

    const response = await send();

    if (response.status === 403 && cachedNonce) {
      cachedNonce = null;
      return send();
    }

    return response;
  }

  return {
    getNonce,
    getHeaders,
    request,
    reset() {
      cachedNonce = null;
    },
  };
})();
