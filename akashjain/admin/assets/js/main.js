/**
 * main.js
 * Shared front-end behaviors for the admin panel.
 */

document.addEventListener('DOMContentLoaded', () => {
  initSidebarToggle();
  initDeleteConfirmModal();
});

// ---------------------------------------------------------
// Sidebar toggle (mobile/tablet)
// ---------------------------------------------------------
function initSidebarToggle() {
  const toggleBtn = document.getElementById('sidebarToggle');
  const sidebar = document.getElementById('sidebar');
  if (!toggleBtn || !sidebar) return;

  toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('show');
  });

  document.addEventListener('click', (e) => {
    if (window.innerWidth > 991) return;
    if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
      sidebar.classList.remove('show');
    }
  });
}

// ---------------------------------------------------------
// Delete confirmation (Bootstrap modal, built dynamically)
// ---------------------------------------------------------
function initDeleteConfirmModal() {
  if (document.getElementById('deleteConfirmModal')) return;

  const modalHtml = `
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-body text-center p-4">
            <i class="fa-solid fa-triangle-exclamation text-danger mb-3" style="font-size:2.2rem"></i>
            <h5>Are you sure?</h5>
            <p class="text-muted mb-4">This action cannot be undone.</p>
            <div class="d-flex justify-content-center gap-2">
              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
              <form method="POST" id="deleteConfirmForm">
                <input type="hidden" name="csrf_token" id="deleteConfirmCsrf">
                <button type="submit" class="btn btn-danger">Yes, Delete</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>`;
  document.body.insertAdjacentHTML('beforeend', modalHtml);
}

/** Called by delete buttons across list pages. */
function confirmDelete(url) {
  const modalEl = document.getElementById('deleteConfirmModal');
  const form = document.getElementById('deleteConfirmForm');
  const csrfInput = document.getElementById('deleteConfirmCsrf');
  const metaToken = document.querySelector('meta[name="csrf-token"]');

  form.setAttribute('action', url);
  if (metaToken) {
    csrfInput.value = metaToken.getAttribute('content');
  }

  const modal = new bootstrap.Modal(modalEl);
  modal.show();
}

// ---------------------------------------------------------
// Toast helper
// ---------------------------------------------------------
function showToast(message, type = 'success') {
  const container = document.getElementById('toastContainer');
  if (!container) return;

  const toastEl = document.createElement('div');
  toastEl.className = `toast align-items-center text-white bg-${type} border-0`;
  toastEl.setAttribute('role', 'alert');
  toastEl.innerHTML = `
    <div class="d-flex">
      <div class="toast-body">${message}</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>`;
  container.appendChild(toastEl);

  const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
  toast.show();
  toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}

// ---------------------------------------------------------
// Generic AJAX form submit helper (used by optional enhancements)
// ---------------------------------------------------------
async function ajaxSubmit(form, onSuccess) {
  const formData = new FormData(form);
  try {
    const res = await fetch(form.action, { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    const data = await res.json();
    if (data.success) {
      showToast(data.message || 'Done.', 'success');
      if (onSuccess) onSuccess(data);
    } else {
      showToast(data.message || 'Something went wrong.', 'danger');
    }
  } catch (err) {
    showToast('Network error. Please try again.', 'danger');
  }
}
