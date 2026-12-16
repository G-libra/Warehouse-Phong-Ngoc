// ---------------------------------------------------------------------
// Thin fetch() wrapper shared by every page. Every backend JSON response
// follows { success, data, message } — this unwraps it and throws a
// normal Error (with .data and .status attached) on failure so callers
// can just `try { await api.post(...) } catch (e) { showError(e.message) }`.
// ---------------------------------------------------------------------

function csrfToken() {
  return document.querySelector('meta[name="csrf-token"]')?.content || '';
}

async function request(method, url, body = null) {
  const headers = {
    'X-CSRF-Token': csrfToken(),
    'X-Requested-With': 'XMLHttpRequest',
  };

  const opts = {
    method,
    headers,
    credentials: 'same-origin',
  };

  if (body instanceof FormData) {
    opts.body = body;
  } else if (body !== null) {
    headers['Content-Type'] = 'application/json';
    opts.body = JSON.stringify(body);
  }

  let res;

  try {
    res = await fetch(url, opts);
  } catch (networkErr) {
    console.error('[API] network error:', networkErr);
    throw new Error(
      'Không thể kết nối đến máy chủ. Vui lòng kiểm tra mạng.'
    );
  }

  let json;

  try {
    json = await res.json();
  } catch (parseErr) {
    console.error('[API] response không phải JSON:', parseErr);
    console.error('[API] HTTP status:', res.status);

    const err = new Error(
      `Phản hồi không hợp lệ từ máy chủ (mã ${res.status}).`
    );

    err.status = res.status;
    throw err;
  }

  console.log('[API]', method, url, 'HTTP:', res.status, 'JSON:', json);

  if (!json.success) {
    const err = new Error(
      json.message || 'Có lỗi xảy ra.'
    );

    err.data = json.data;
    err.status = res.status;

    throw err;
  }

  return json.data;
}

const api = {
  get: (url) => request('GET', url),
  post: (url, body = {}) => request('POST', url, body),
  put: (url, body = {}) => request('PUT', url, body),
  del: (url) => request('DELETE', url),

  /**
   * Multipart upload. PHP only auto-parses $_FILES on real POST requests,
   * so a "PUT-like" update with a file is sent as POST + a `_method` field
   * that Request::method() reads to route it to the PUT handler anyway.
   */
  upload: (url, formData, logicalMethod = 'POST') => {
    if (logicalMethod !== 'POST') {
      formData.append('_method', logicalMethod);
    }
    return request('POST', url, formData);
  },
};

window.api = api;
export default api;
