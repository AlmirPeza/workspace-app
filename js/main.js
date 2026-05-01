// Shared and template-specific JavaScript for the workspace app

// Redirects to the selected template page (index.php “Select” buttons)
function loadTemplate(template) {
    window.location.href = `${template}.html`; // Navigate browser to "cards.html" or "tables.html"
}

// --------------------------------------------------------------------------------------
// Cards Template Functions (used in cards/cards.php)
// --------------------------------------------------------------------------------------

let cardCounter = 0; // Tracks number of cards created to give each a unique label

function addNewCard() {
    const container = document.getElementById('cards-container'); // The grid container for dynamic cards
    const newCard = document.createElement('div');               // Create a new column wrapper
    newCard.className = 'col-lg-3 col-md-6 mb-3 dynamic-card';   // Bootstrap classes for responsive layout

    // Inner HTML for the new card: header with editable title and status dropdown, plus body
    newCard.innerHTML = `
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span contenteditable="true">New Card ${++cardCounter}</span>  <!-- Editable card title -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                            data-bs-toggle="dropdown">Mark As</button>       <!-- Status dropdown trigger -->
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">To Do</a></li>
                        <li><a class="dropdown-item" href="#">Doing</a></li>
                        <li><a class="dropdown-item" href="#">Done</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body">
                <div class="task-container">
                    <div class="task" contenteditable="true">Click to add task...</div> <!-- Editable task text -->
                    <button class="btn btn-sm btn-link mt-2">+ Add Attachment</button>  <!-- Attachment placeholder -->
                </div>
            </div>
        </div>
    `;
    container.appendChild(newCard); // Append the new card into the grid
}

// --------------------------------------------------------------------------------------
// Table Template Functions (used in tables/table.php)
// --------------------------------------------------------------------------------------

function addTableRow() {
    const tbody = document.getElementById('table-body'); // The <tbody> element of the tasks table
    const newRow = document.createElement('tr');         // Create a new table row

    // Inner HTML for the new row: editable task cell, status select, and action buttons
    newRow.innerHTML = `
        <td contenteditable="true">New Task</td>            <!-- Editable task description -->
        <td>
            <select class="form-select">                   <!-- Status dropdown -->
                <option>To Do</option>
                <option>Doing</option>
                <option>Done</option>
            </select>
        </td>
        <td>
            <button class="btn btn-sm btn-link">Attachment</button> <!-- Placeholder for attach -->
            <button class="btn btn-sm btn-link">Add Title</button>  <!-- Placeholder for add title -->
        </td>
    `;
    tbody.appendChild(newRow); // Insert the new row at the end of the table
}

// --------------------------------------------------------------------------------------
// Common Functions (used across templates)
// --------------------------------------------------------------------------------------

// Placeholder save function; in cards.php/table.php, connected to “Save Workspace” buttons
function saveWorkspace() {
    alert('Workspace saved!'); // Temporary user feedback; replace with actual save call
}

// Initialize components when the page DOM is fully loaded (applies to all pages)
document.addEventListener('DOMContentLoaded', () => {
    // No-op for now; can initialize tooltips or other Bootstrap JS components here
});
