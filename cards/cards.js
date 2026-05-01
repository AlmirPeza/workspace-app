// cards.js

// Pull workspace_id from URL (if editing an existing workspace)
const urlParams = new URLSearchParams(window.location.search);
let workspaceId = urlParams.has('workspace_id')
  ? Number(urlParams.get('workspace_id'))
  : null;

// In‐memory store of your dynamically added cards
let customCards = [];

// Block concurrent saves
let pendingSave = false;

// Bootstrap toast element for “saved” feedback
const toastEl = document.getElementById('saveToast');
const toast = toastEl ? new bootstrap.Toast(toastEl) : null;

// Simple debounce helper to coalesce rapid changes
function debounce(fn, delay = 500) {
  let timeout;
  return (...args) => {
    clearTimeout(timeout);
    timeout = setTimeout(() => fn(...args), delay);
  };
}
const debouncedSave = debounce(saveWorkspace, 1000);

// Once DOM is ready, wire up our controls
document.addEventListener('DOMContentLoaded', () => {
  // “Go to Pinned” button scrolls to first .custom-card.pinned
  document.getElementById('goToPinnedBtn')?.addEventListener('click', () => {
    const pinned = document.querySelector('.custom-card.pinned');
    if (pinned) pinned.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });

  // Renaming workspace title auto-saves
  document.getElementById('workspaceTitle')?.addEventListener('change', debouncedSave);

  // If editing an existing workspace, load its data
  if (workspaceId) loadWorkspace();
});

// Adds a new custom card
function addNewCard() {
  const id = Date.now(); // simple unique id
  customCards.push({
    id,
    title: 'New Card',
    text: '',
    status: 'todo',
    isPinned: false
  });
  renderCustomCards();
  debouncedSave();
}

// Prompts to rename the workspace
function renameWorkspace() {
  const input = document.getElementById('workspaceTitle');
  const nt = prompt('Enter new workspace title:', input.value);
  if (nt && nt.trim()) {
    input.value = nt.trim();
    debouncedSave();
  }
}

// Re-renders all custom cards under #customCardsContainer
function renderCustomCards() {
  const container = document.getElementById('customCardsContainer');
  container.innerHTML = '';

  customCards.forEach(card => {
    const el = document.createElement('div');
    el.className = 'card-wrapper custom-card' + (card.isPinned ? ' pinned' : '');
    el.setAttribute('data-id', card.id);
    el.innerHTML = `
      <div class="card-header d-flex justify-content-between align-items-center">
        <span class="card-title">${card.title}</span>
        <div class="btn-group">
          <button class="btn btn-sm btn-outline-secondary rename-btn">Rename</button>
          <button class="btn btn-sm btn-outline-warning pin-btn">${
            card.isPinned ? '📌 Pinned' : '📌'
          }</button>
          <button class="btn btn-sm btn-outline-danger remove-btn">Remove</button>
        </div>
      </div>
      <textarea class="task-textarea" placeholder="Task details...">${card.text}</textarea>
      <div class="card-actions">
        <select class="form-select w-auto status-select">
          <option>Status</option>
          <option value="todo" ${card.status === 'todo' ? 'selected' : ''}>To Do</option>
          <option value="doing" ${card.status === 'doing' ? 'selected' : ''}>Doing</option>
          <option value="done" ${card.status === 'done' ? 'selected' : ''}>Done</option>
        </select>
        <button class="btn btn-outline-primary btn-sm attach-btn">Attach</button>
      </div>
    `;

    // Rename this card
    el.querySelector('.rename-btn').addEventListener('click', () => {
      const nt = prompt('Enter new card title:', card.title);
      if (nt && nt.trim()) {
        card.title = nt.trim();
        renderCustomCards();
        debouncedSave();
      }
    });

    // Pin / Unpin
    el.querySelector('.pin-btn').addEventListener('click', e => {
      card.isPinned = !card.isPinned;
      renderCustomCards();
      debouncedSave();
    });

    // Remove
    el.querySelector('.remove-btn').addEventListener('click', () => {
      if (confirm('Remove this card?')) {
        customCards = customCards.filter(c => c.id !== card.id);
        renderCustomCards();
        debouncedSave();
      }
    });

    // Text edits
    el.querySelector('.task-textarea').addEventListener('input', e => {
      card.text = e.target.value;
      debouncedSave();
    });

    // Status changes
    el.querySelector('.status-select').addEventListener('change', e => {
      card.status = e.target.value;
      debouncedSave();
    });

    // “Attach” just appends placeholder text
    el.querySelector('.attach-btn').addEventListener('click', () => {
      const inp = document.createElement('input');
      inp.type = 'file';
      inp.accept = '.pdf,.doc,.docx,.txt';
      inp.onchange = ev => {
        const f = ev.target.files[0];
        if (f) {
          card.text += `\n[Attached: ${f.name}]`;
          renderCustomCards();
          debouncedSave();
        }
      };
      inp.click();
    });

    container.appendChild(el);
  });
}

// POST the current workspace (default + custom cards) to save_workspace.php
async function saveWorkspace() {
  if (pendingSave) return;
  pendingSave = true;

  // 1) Workspace title
  const titleInput = document.getElementById('workspaceTitle');
  const title = (titleInput.value.trim() || 'Untitled Workspace');

  // 2) Collect the three “default” columns
  const defaultTasks = { todo: [], doing: [], done: [] };
  ['todo', 'doing', 'done'].forEach(status => {
    document
      .querySelectorAll(`.card-wrapper.default-card[data-status="${status}"] .task-textarea`)
      .forEach(ta => {
        defaultTasks[status].push({
          status,
          text: ta.value.trim(),
          attachments: []
        });
      });
  });

  // 3) Build payload
  const payload = {
    workspace_id: workspaceId,
    name: title,
    title,
    template_type: 'cards',
    tasks: JSON.stringify({
      default: defaultTasks,
      custom: customCards.map(c => ({
        id: c.id,
        title: c.title,
        tasks: [{ text: c.text, status: c.status }],
        isPinned: c.isPinned
      })),
      pinned: customCards.filter(c => c.isPinned)
    })
  };

  try {
    const resp = await fetch('../php/save_workspace.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const result = await resp.json();
    if (result.success) {
      // On first save, grab the new id
      if (!workspaceId && result.workspace_id) {
        workspaceId = result.workspace_id;
      }
      toast?.show();
    } else {
      alert('Error saving: ' + result.message);
    }
  } catch (err) {
    console.error(err);
    alert('An error occurred while saving.');
  } finally {
    pendingSave = false;
  }
}

// Load an existing workspace and populate both default & custom cards
async function loadWorkspace() {
  try {
    const resp = await fetch(`../php/load_workspace.php?workspace_id=${workspaceId}`);
    const { success, workspace } = await resp.json();
    if (!success) throw new Error('Load failed');

    // Title
    document.getElementById('workspaceTitle').value = workspace.title || '';
    
    // Default columns
    const data = workspace.tasks || { default: { todo: [], doing: [], done: [] }, custom: [] };
    ['todo','doing','done'].forEach(status => {
      const texts = (data.default[status] || []).map(t => t.text);
      document
        .querySelectorAll(`.card-wrapper.default-card[data-status="${status}"] .task-textarea`)
        .forEach((ta, i) => (ta.value = texts[i] || ''));
    });

    // Custom cards
    customCards = (data.custom || []).map(c => ({
      id: c.id,
      title: c.title,
      text: (c.tasks[0]?.text || ''),
      status: c.tasks[0]?.status || 'todo',
      isPinned: !!c.isPinned
    }));
    renderCustomCards();
  } catch (err) {
    console.error(err);
  }
}
