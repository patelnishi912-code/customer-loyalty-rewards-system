// Small AJAX helper: POST form data + CSRF token, expect JSON back.
async function postJSON(url, data) {
  const fd = new FormData();
  for (const k in data) fd.append(k, data[k]);
  fd.append('csrf', document.querySelector('meta[name=csrf]').content);
  try {
    const r = await fetch(url, {method: 'POST', body: fd, credentials: 'same-origin'});
    return await r.json();
  } catch (err) {
    return {ok: false, message: 'Request failed. Please reload the page and try again.'};
  }
}
function showAlert(el, ok, text) {
  el.className = 'alert alert-' + (ok ? 'success' : 'danger');
  el.textContent = text;
}
