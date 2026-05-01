<?php
header('Content-Type: application/javascript');
?>

// JavaScript for Table Template (table.php)

const urlParams = new URLSearchParams(window.location.search);
let workspaceId = urlParams.has('workspace_id') ? Number(urlParams.get('workspace_id')) : null;
let customRows = [];
let pendingSave = false;
let saveTimeout = null;

// Default tasks for the three built-in rows
const defaultTasks = {
  todo:  { text: "", status: "todo", attachments: [], isPinned: false },
  doing: { text: "", status: "doing", attachments: [], isPinned: false },
  done:  { text: "", status: "done", attachments: [], isPinned: false }
};

let toast = null;

// Debounce helper to batch save calls
function debounceSave() {
  clearTimeout(saveTimeout);
  saveTimeout = setTimeout(saveWorkspace, 1000);
}

document.addEventListener('DOMContentLoaded', () => {
  // Initialize Bootstrap toast
  const toastEl = document.getElementById('saveToast');
  if (toastEl) toast = new bootstrap.Toast(toastEl);

  // If we have an existing workspace, load it from server
  if (workspaceId !== null) loadWorkspace();

  // Wire up workspace title editing
  document.getElementById('workspaceTitle')?.addEventListener('change', debounceSave);
  document.getElementById('renameWorkspaceBtn')?.addEventListener('click', editWorkspaceTitle);
  document.getElementById('saveWorkspaceBtn')?.addEventListener('click', saveWorkspace);
  document.getElementById('addNewRowBtn')?.addEventListener('click', addNewRow);

  // Add "Go to Pinned" button above the other controls
  const goBtn = document.createElement('button');
  goBtn.id = 'goToPinnedBtn';
  goBtn.className = 'btn btn-warning my-2';
  goBtn.textContent = 'Go to Pinned';
  document.querySelector('.control-div .card-body')
          .insertBefore(goBtn, document.getElementById('renameWorkspaceBtn'));
  goBtn.addEventListener('click', () => {
    const pinned = document.querySelector('.custom-row.pinned');
    if (pinned) pinned.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });

  // Wire up the default rows (To Do, Doing, Done)
  ['todo','doing','done'].forEach(status => {
    const row = document.querySelector(`.default-row[data-status="${status}"]`);
    if (!row) return;
    // Save text changes
    row.querySelector('.task-textarea')
       .addEventListener('input', e => {
         defaultTasks[status].text = e.target.value;
         debounceSave();
       });
    // Changing status label
    row.querySelector('.status-select')
       .addEventListener('change', e => {
         defaultTasks[status].status = e.target.value;
         row.setAttribute('data-status', e.target.value);
         row.querySelector('.default-title').textContent = e.target.value;
         debounceSave();
       });
    // Attach file button
    row.querySelector('.attach-btn')
       .addEventListener('click', e => attachFile(e.target, status));
  });

  // Search/filter input for table rows
  document.getElementById('searchInput')
          ?.addEventListener('input', searchTables);
});

// Prompt user to rename the workspace
function editWorkspaceTitle() {
  const inp = document.getElementById('workspaceTitle');
  const newTitle = prompt('Enter new workspace title:', inp.value);
  if (newTitle) {
    inp.value = newTitle;
    debounceSave();
  }
}

// Add a new custom row
function addNewRow() {
  const id = customRows.length;
  customRows.push({
    id,
    title: 'New Row',
    text: '',
    status: 'todo',
    attachments: [],
    isPinned: false
  });
  renderCustomRows();
  debounceSave();
}

// Render all custom rows, pinned first
function renderCustomRows() {
  const container = document.getElementById('customRows');
  if (!container) return;
  container.innerHTML = '';

  // Pinned rows come first
  const pinned   = customRows.filter(r => r.isPinned);
  const unpinned = customRows.filter(r => !r.isPinned);
  const allRows  = [...pinned, ...unpinned];

  allRows.forEach(r => {
    const wrapper = document.createElement('div');
    wrapper.className = 'custom-row mt-3' + (r.isPinned ? ' pinned' : '');
    wrapper.dataset.rowId = r.id;

    wrapper.innerHTML = `
      <div class="card">
        <div class="row g-0">
          <div class="col-md-2 d-flex align-items-center justify-content-center">
            <input type="text" class="form-control title-input" value="${r.title}" />
          </div>
          <div class="col-md-4">
            <div class="card-body">
              <textarea class="task-textarea">${r.text}</textarea>
              <div class="attachments" id="attachments-${r.id}"></div>
              <button class="btn btn-sm btn-outline-primary attach-btn">Attach</button>
            </div>
          </div>
          <div class="col-md-2 d-flex align-items-center justify-content-center">
            <select class="form-select status-select">
              <option value="todo"  ${r.status==='todo'  ? 'selected':''}>To Do</option>
              <option value="doing" ${r.status==='doing' ? 'selected':''}>Doing</option>
              <option value="done"  ${r.status==='done'  ? 'selected':''}>Done</option>
            </select>
          </div>
          <div class="col-md-4 d-flex align-items-center justify-content-center gap-2">
            <button class="btn btn-sm btn-outline-secondary pin-btn">${r.isPinned?'📌 Pinned':'📌 Pin'}</button>
            <button class="btn btn-sm btn-outline-danger remove-btn">Remove</button>
            <button class="btn btn-sm btn-outline-primary rename-btn">Rename</button>
          </div>
        </div>
      </div>
    `;

    // Wire up title change
    wrapper.querySelector('.title-input')
           .addEventListener('change', e => {
             r.title = e.target.value;
             debounceSave();
           });
    // Wire up textarea input
    wrapper.querySelector('.task-textarea')
           .addEventListener('input', e => {
             r.text = e.target.value;
             debounceSave();
           });
    // Status select
    wrapper.querySelector('.status-select')
           .addEventListener('change', e => {
             r.status = e.target.value;
             debounceSave();
           });
    // Attach file
    wrapper.querySelector('.attach-btn')
           .addEventListener('click', e => attachFile(e.target, r.id));
    // Pin/unpin
    wrapper.querySelector('.pin-btn')
           .addEventListener('click', function() {
             r.isPinned = !r.isPinned;
             this.textContent = r.isPinned ? '📌 Pinned' : '📌 Pin';
             renderCustomRows();
             debounceSave();
           });
    // Remove row
    wrapper.querySelector('.remove-btn')
           .addEventListener('click', () => {
             customRows = customRows.filter(x => x.id !== r.id);
             renderCustomRows();
             debounceSave();
           });
    // Rename row
    wrapper.querySelector('.rename-btn')
           .addEventListener('click', () => {
             const nt = prompt('New title:', r.title);
             if (nt) {
               r.title = nt;
               renderCustomRows();
               debounceSave();
             }
           });

    // Render any existing attachments
    r.attachments.forEach(att => {
      const box = document.createElement('div');
      box.className = 'attachment-box';
      box.textContent = att.filename;
      wrapper.querySelector(`#attachments-${r.id}`).appendChild(box);
    });

    container.appendChild(wrapper);
  });

  searchTables();
}

// File attach dialogue, uploads to server, then updates attachments array
function attachFile(btn, identifier) {
  const input = document.createElement('input');
  input.type = 'file';
  input.accept = '.pdf,.doc,.docx,.txt';
  input.onchange = e => {
    const file = e.target.files[0];
    const fd   = new FormData();
    fd.append('file', file);
    fd.append('workspace_id', workspaceId);
    fd.append('task_id', identifier);

    fetch(`../php/upload_attachment.php?workspace_id=${workspaceId}&task_id=${identifier}`, {
      method: 'POST',
      body: fd
    })
    .then(res => res.json())
    .then(data => {
      if (!data.success) throw data.message;
      const att = { attachment_id: data.attachment_id, filename: data.filename };
      // If it's a custom row, push to its attachments
      const row = customRows.find(r => r.id === identifier);
      if (row) {
        row.attachments.push(att);
        renderCustomRows();
      }
      debounceSave();
    })
    .catch(console.error);
  };
  input.click();
}

// Filter default and custom rows by search term
function searchTables() {
  const q = document.getElementById('searchInput').value.toLowerCase();

  ['todo','doing','done'].forEach(s => {
    const row = document.querySelector(`.default-row[data-status="${s}"]`);
    if (row) {
      row.style.display = defaultTasks[s].text.toLowerCase().includes(q) ? '' : 'none';
    }
  });

  document.querySelectorAll('.custom-row').forEach(cr => {
    const t = cr.querySelector('.task-textarea').value.toLowerCase();
    cr.style.display = !t || t.includes(q) ? '' : 'none';
  });
}

// Send complete workspace data to server to save or update
async function saveWorkspace() {
  if (pendingSave) return;
  pendingSave = true;

  const title = document.getElementById('workspaceTitle').value;
  const payload = {
    workspace_id: workspaceId,
    name: title,
    title: title,
    template_type: 'tables',
    tasks: JSON.stringify({ default: defaultTasks, custom: customRows })
  };

  try {
    const res    = await fetch('../php/save_workspace.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const result = await res.json();
    if (result.success && toast) toast.show();
  } catch (err) {
    console.error(err);
  } finally {
    pendingSave = false;
  }
}

// Load workspace JSON from server and merge into local state
async function loadWorkspace() {
  try {
    const res    = await fetch(`../php/load_workspace.php?workspace_id=${workspaceId}`);
    const result = await res.json();
    if (!result.success) return;

    const ws = result.workspace;
    document.getElementById('workspaceTitle').value = ws.title;

    // Load default tasks
    Object.keys(defaultTasks).forEach(s => {
      const entry = ws.tasks.default?.[s]?.[0];
      if (entry) {
        defaultTasks[s] = entry;
        const row = document.querySelector(`.default-row[data-status="${s}"]`);
        if (row) {
          row.querySelector('.task-textarea').value = entry.text;
          row.querySelector('.default-title').textContent = entry.status;
        }
      }
    });

    // Load custom rows
    customRows = ws.tasks.custom || [];
    renderCustomRows();
  } catch (err) {
    console.error(err);
  }
}
