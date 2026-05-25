<!-- SEARCH MODAL removed: replaced by table search controls -->

<!-- SIT-IN MODAL -->
<div id="sitinModal" class="modal-overlay">
    <div class="modal-box" style="width:420px;">
        <button class="modal-close" onclick="closeSitin()">&times;</button>
        <h3 class="modal-title">Sit In Form</h3>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
            <div class="modal-field">
                <label class="modal-label">ID Number</label>
                <input type="text" id="show_id" class="modal-input-readonly" readonly>
            </div>
            <div class="modal-field">
                <label class="modal-label">Student Name</label>
                <input type="text" id="show_name" class="modal-input-readonly" readonly>
            </div>
            <div class="modal-field">
                <label class="modal-label">Purpose</label>
                <input id="purpose" class="modal-input" list="purpose_list_modal" placeholder="Select or type purpose" required>
                <datalist id="purpose_list_modal">
                    <option value="C Programming"></option>
                    <option value="Java Programming"></option>
                    <option value="Research"></option>
                    <option value="Project Work"></option>
                    <option value="Assignments"></option>
                    <option value="Others"></option>
                </datalist>
            </div>
            <div class="modal-field">
                <label class="modal-label">Lab</label>
                <select id="lab" class="modal-select" onchange="loadAvailablePcs(this.value)">
                    <option value="">-- Loading labs --</option>
                </select>
            </div>
            <div class="modal-field">
                <label class="modal-label">PC</label>
                <select id="pc" class="modal-select">
                    <option value="">-- Select Lab First --</option>
                </select>
            </div>
            <div class="modal-field">
                <label class="modal-label">Remaining Session</label>
                <input type="text" id="show_session" class="modal-input-readonly" readonly>
            </div>
            <p id="sitinMsg" class="modal-error"></p>
            <div class="modal-footer" style="grid-column:1/-1; display:flex; justify-content:flex-end; gap:12px;">
                <button class="modal-btn-close" onclick="closeSitin()">Close</button>
                <button class="modal-btn-primary" onclick="submitSitin()">Sit In</button>
            </div>
        </div>
    </div>

            <!-- LAB VIEW MODAL -->
            <div id="labViewModal" class="modal-overlay">
                <div class="modal-box" style="width:520px;">
                    <button class="modal-close" onclick="closeLabViewModal()">&times;</button>
                    <h3 class="modal-title">Lab Details</h3>
                    <div style="display:flex; flex-direction:column; gap:12px;">
                        <div class="modal-field">
                            <label class="modal-label">Lab Number</label>
                            <input id="view_lab_number" class="modal-input-readonly" readonly>
                        </div>
                        <div class="modal-field">
                            <label class="modal-label">Max Computers</label>
                            <input id="view_lab_max" class="modal-input-readonly" readonly>
                        </div>
                        <div>
                            <h4 style="margin:0 0 8px 0;">PCs</h4>
                            <div id="viewLabPcsList" style="max-height:260px; overflow:auto;"></div>
                        </div>
                        <div class="modal-footer" style="justify-content:space-between; gap:12px; flex-wrap:wrap;">
                            <button type="button" class="modal-btn-close" onclick="closeLabViewModal()">Close</button>
                            <button type="button" class="modal-btn-secondary" onclick="deleteLabFromView()">Delete</button>
                            <button type="button" class="modal-btn-primary" id="labViewEditBtn">Edit</button>
                        </div>
                    </div>
                </div>
            </div>
</div>

<!-- EDIT MODAL -->
<div id="editModal" class="modal-overlay">
    <div class="modal-box" style="width:500px;">
        <button class="modal-close" onclick="closeEditModal()">&times;</button>
        <h3 class="modal-title">Edit Student Profile</h3>
        <div id="editFormContent"></div>
    </div>
</div>

<!-- ADD MODAL -->
<div id="addModal" class="modal-overlay">
    <div class="modal-box" style="width:620px; max-width:95%;">
        <button class="modal-close" onclick="closeAddModal()">&times;</button>
        <h3 class="modal-title">Add New Student</h3>
        <form action="includes/adminStudentHandler.inc.php" method="POST">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                <div class="modal-field">
                    <label class="modal-label">ID Number</label>
                    <input type="text" name="id" class="modal-input" required>
                </div>
                <div class="modal-field">
                    <label class="modal-label">First Name</label>
                    <input type="text" name="first_name" class="modal-input" required>
                </div>
                <div class="modal-field">
                    <label class="modal-label">Last Name</label>
                    <input type="text" name="last_name" class="modal-input" required>
                </div>
                <div class="modal-field">
                    <label class="modal-label">Course</label>
                    <select name="course" class="modal-select" required>
                        <option value="" disabled selected>-- Select Course --</option>
                        <option value="BSIT">BSIT - Bachelor of Science in Information Technology</option>
                        <option value="BSCS">BSCS - Bachelor of Science in Computer Science</option>
                        <option value="BSA">BSA - Bachelor of Science in Accountancy</option>
                        <option value="BSMA">BSMA - Bachelor of Science in Management Accounting</option>
                        <option value="BSBA">BSBA - Bachelor of Science in Business Administration</option>
                        <option value="BSOA">BSOA - Bachelor of Science in Office Administration</option>
                        <option value="BSCE">BSCE - Bachelor of Science in Civil Engineering</option>
                        <option value="BSECE">BSECE - Bachelor of Science in Electronics Engineering</option>
                        <option value="BSME">BSME - Bachelor of Science in Mechanical Engineering</option>
                        <option value="BSEE">BSEE - Bachelor of Science in Electrical Engineering</option>
                        <option value="BSCrim">BSCrim - Bachelor of Science in Criminology</option>
                        <option value="BEED">BEED - Bachelor of Elementary Education</option>
                        <option value="BSED">BSED - Bachelor of Secondary Education</option>
                        <option value="BSHM">BSHM - Bachelor of Science in Hospitality Management</option>
                        <option value="BSTM">BSTM - Bachelor of Science in Tourism Management</option>
                        <option value="ABCOMM">ABCOMM - AB Communication</option>
                        <option value="ABPolSci">ABPolSci - AB Political Science</option>
                        <option value="BSN">BSN - Bachelor of Science in Nursing</option>
                    </select>
                </div>
                <div class="modal-field">
                    <label class="modal-label">Password</label>
                    <input type="password" name="password" class="modal-input" required>
                    <small class="field-hint">Minimum 8 characters</small>
                </div>
                <div class="modal-field">
                    <label class="modal-label">Repeat Password</label>
                    <input type="password" name="repeat_password" class="modal-input" required>
                </div>
                <div class="modal-field">
                    <label class="modal-label">Year Level</label>
                    <select name="course_level" class="modal-select" required>
                        <option value="" disabled selected>-- Select Course Level --</option>
                        <option value="1">1st Year</option>
                        <option value="2">2nd Year</option>
                        <option value="3">3rd Year</option>
                        <option value="4">4th Year</option>
                    </select>
                </div>
                <div class="modal-footer" style="grid-column:1/-1; display:flex; justify-content:flex-end; gap:12px;">
                    <button type="button" class="modal-btn-close" onclick="closeAddModal()">Cancel</button>
                    <button type="submit" name="add_student" class="modal-btn-primary">Add Student</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>

/* ═══════════════════════════════════════
   TABLE: PAGINATION, SEARCH, SORT
═══════════════════════════════════════ */

let currentPage = 1;
let entriesPerPage = 10;
let sortCol = -1;
let sortAsc = true;
let allRows = [];

// Grab all rows once on load
window.addEventListener('DOMContentLoaded', () => {
    const tbody = document.getElementById('studentTableBody');
    allRows = Array.from(tbody.querySelectorAll('tr'));
    renderTable();
    // Load labs for sit-in form selects
    if (typeof loadLabs === 'function') loadLabs();
});

function changeEntries(val) {
    entriesPerPage = parseInt(val);
    currentPage = 1;
    renderTable();
}

function filterTable() {
    currentPage = 1;
    renderTable();
}

function sortTable(col) {
    if (sortCol === col) {
        sortAsc = !sortAsc;
    } else {
        sortCol = col;
        sortAsc = true;
    }

    // Update sort icons
    document.querySelectorAll('.sort-icon').forEach((el, i) => {
        el.textContent = i === col ? (sortAsc ? '↑' : '↓') : '↕';
    });

    allRows.sort((a, b) => {
        const aText = a.cells[col].textContent.trim().toLowerCase();
        const bText = b.cells[col].textContent.trim().toLowerCase();
        const aNum = parseFloat(aText);
        const bNum = parseFloat(bText);
        if (!isNaN(aNum) && !isNaN(bNum)) {
            return sortAsc ? aNum - bNum : bNum - aNum;
        }
        return sortAsc ? aText.localeCompare(bText) : bText.localeCompare(aText);
    });

    renderTable();
}

function getFilteredRows() {
    const query = document.getElementById('tableSearch').value.toLowerCase();
    if (!query) return allRows;
    return allRows.filter(row => row.textContent.toLowerCase().includes(query));
}

function renderTable() {
    const filtered = getFilteredRows();
    const total = filtered.length;
    const totalPages = Math.max(1, Math.ceil(total / entriesPerPage));
    if (currentPage > totalPages) currentPage = totalPages;

    const start = (currentPage - 1) * entriesPerPage;
    const end = start + entriesPerPage;

    const tbody = document.getElementById('studentTableBody');
    tbody.innerHTML = '';
    filtered.slice(start, end).forEach(row => tbody.appendChild(row));

    // Info text
    const showing = total === 0 ? 0 : start + 1;
    const showingEnd = Math.min(end, total);
    document.getElementById('tableInfo').textContent =
        `Showing ${showing} to ${showingEnd} of ${total} entries`;

    // Pagination buttons
    const pc = document.getElementById('paginationControls');
    pc.innerHTML = '';

    const prevBtn = document.createElement('button');
    prevBtn.className = 'pagination-btn';
    prevBtn.textContent = 'Previous';
    prevBtn.disabled = currentPage === 1;
    prevBtn.onclick = () => { currentPage--; renderTable(); };
    pc.appendChild(prevBtn);

    // Page number buttons (show up to 5)
    const range = 2;
    for (let i = 1; i <= totalPages; i++) {
        if (i === 1 || i === totalPages || (i >= currentPage - range && i <= currentPage + range)) {
            const btn = document.createElement('button');
            btn.className = 'pagination-btn' + (i === currentPage ? ' active' : '');
            btn.textContent = i;
            btn.onclick = ((p) => () => { currentPage = p; renderTable(); })(i);
            pc.appendChild(btn);
        } else if (
            (i === currentPage - range - 1 || i === currentPage + range + 1)
        ) {
            const ellipsis = document.createElement('span');
            ellipsis.className = 'pagination-ellipsis';
            ellipsis.textContent = '…';
            pc.appendChild(ellipsis);
        }
    }

    const nextBtn = document.createElement('button');
    nextBtn.className = 'pagination-btn';
    nextBtn.textContent = 'Next';
    nextBtn.disabled = currentPage === totalPages;
    nextBtn.onclick = () => { currentPage++; renderTable(); };
    pc.appendChild(nextBtn);
}

// Load available labs into the sit-in form select
function loadLabs() {
    fetch('includes/labHandler.inc.php?action=get_labs')
        .then(res => res.json())
        .then(data => {
            const labSel = document.getElementById('lab');
            if (!labSel) return;
            labSel.innerHTML = '<option value="">-- Select Lab --</option>';
            if (data && data.success && Array.isArray(data.labs)) {
                data.labs.forEach(l => {
                    const opt = document.createElement('option');
                    opt.value = l.lab_number;
                    opt.textContent = l.lab_number + (l.max_pcs ? (' (PCs: ' + l.max_pcs + ')') : '');
                    labSel.appendChild(opt);
                });
            } else {
                labSel.innerHTML = '<option value="">No labs available</option>';
            }
        })
        .catch(() => {
            const labSel = document.getElementById('lab');
            if (labSel) labSel.innerHTML = '<option value="">Failed to load labs</option>';
        });
}

function loadAvailablePcs(labNumber) {
    const pcSel = document.getElementById('pc');
    if (!pcSel) return;
    pcSel.innerHTML = '<option value="">-- Loading PCs --</option>';
    if (!labNumber) { pcSel.innerHTML = '<option value="">-- Select Lab First --</option>'; return; }
    fetch('includes/labHandler.inc.php?action=get_available_pcs&lab_number=' + encodeURIComponent(labNumber))
        .then(res => res.json())
        .then(data => {
            pcSel.innerHTML = '<option value="">-- Select PC --</option>';
            if (data && data.success && Array.isArray(data.pcs) && data.pcs.length>0) {
                data.pcs.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.pc_number;
                    opt.textContent = p.pc_number;
                    pcSel.appendChild(opt);
                });
            } else {
                pcSel.innerHTML = '<option value="">No available PCs</option>';
            }
        })
        .catch(() => {
            pcSel.innerHTML = '<option value="">Failed to load PCs</option>';
        });
}

/* ═══════════════════════════════════════
   SEARCH MODAL
═══════════════════════════════════════ */

// Search modal removed — use table search input instead

/* ═══════════════════════════════════════
   SIT-IN MODAL
═══════════════════════════════════════ */

function openSitin() {
    document.getElementById('sitinModal').style.display = 'flex';
}

function closeSitin() {
    document.getElementById('sitinModal').style.display = 'none';
}

// searchStudent removed; table search handles filtering on students pages

function submitSitin() {
    let student_id = document.getElementById('show_id').value;
    let purpose    = document.getElementById('purpose').value;
    let lab        = document.getElementById('lab').value;
    let pc         = document.getElementById('pc').value;
    let msg        = document.getElementById('sitinMsg');

    if (!student_id || !purpose || !lab) {
        msg.style.color = "#f87171";
        msg.textContent = "Please complete all fields.";
        return;
    }

    fetch('includes/sitinHandler.inc.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'student_id=' + encodeURIComponent(student_id) +
              '&purpose='   + encodeURIComponent(purpose) +
              '&lab='       + encodeURIComponent(lab) +
              (pc ? ('&pc=' + encodeURIComponent(pc)) : '')
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                msg.style.color = "lightgreen";
                msg.textContent = "Sit-in recorded successfully!";
                setTimeout(() => location.reload(), 800);
            } else {
                msg.style.color = "#f87171";
                msg.textContent = data.message;
            }
        })
        .catch(err => { console.log(err); msg.textContent = "Server error (sitinHandler)"; });
}

/* ═══════════════════════════════════════
   DELETE
═══════════════════════════════════════ */

function deleteStudent(id) {
    if (confirm('Are you sure you want to delete this student?')) {
        fetch('includes/adminStudentHandler.inc.php?delete_id=' + id)
            .then(res => res.text())
            .then(() => location.reload());
    }
}

/* ═══════════════════════════════════════
   EDIT MODAL
═══════════════════════════════════════ */

function openEditModal(id) {
    document.getElementById('editModal').style.display = 'flex';
    document.getElementById('editFormContent').innerHTML =
        '<p style="color:rgba(255,255,255,0.5); font-size:14px;">Loading...</p>';

    fetch('includes/adminStudentHandler.inc.php?get_student=' + id)
        .then(res => res.json())
        .then(data => {
            if (!data || !data.id) {
                document.getElementById('editFormContent').innerHTML =
                    '<p style="color:#f87171;">Failed to load student data.</p>';
                return;
            }
            document.getElementById('editFormContent').innerHTML = `
                <form action="includes/adminStudentHandler.inc.php" method="POST">
                    <input type="hidden" name="id" value="${data.id}">
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                        <div class="modal-field">
                            <label class="modal-label">ID Number</label>
                            <input type="text" class="modal-input-readonly" value="${data.id}" readonly>
                        </div>
                        <div class="modal-field">
                            <label class="modal-label">First Name</label>
                            <input type="text" name="first_name" class="modal-input" value="${data.first_name}" required>
                        </div>
                        <div class="modal-field">
                            <label class="modal-label">Last Name</label>
                            <input type="text" name="last_name" class="modal-input" value="${data.last_name}" required>
                        </div>
                        <div class="modal-field">
                            <label class="modal-label">Course</label>
                            <input type="text" name="course" class="modal-input" value="${data.course}" required>
                        </div>
                        <div class="modal-field">
                            <label class="modal-label">Year Level</label>
                            <input type="text" name="course_level" class="modal-input" value="${data.course_level}" required>
                        </div>
                        <div class="modal-footer" style="grid-column:1/-1; display:flex; justify-content:flex-end; gap:12px;">
                            <button type="button" class="modal-btn-close" onclick="closeEditModal()">Cancel</button>
                            <button type="submit" name="edit_student" class="modal-btn-primary">Save Changes</button>
                        </div>
                    </div>
                </form>`;
        })
        .catch(err => {
            console.log(err);
            document.getElementById('editFormContent').innerHTML =
                '<p style="color:#f87171;">Server error loading student.</p>';
        });
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

/* ═══════════════════════════════════════
   ADD MODAL
═══════════════════════════════════════ */

function openAddModal() {
    document.getElementById('addModal').style.display = 'flex';
}

function closeAddModal() {
    document.getElementById('addModal').style.display = 'none';
}

/* ═══════════════════════════════════════
   LOGOUT SIT-IN
═══════════════════════════════════════ */

function logoutSitin(sitId) {
    // Open the points-assignment modal first. Actual sign-out and session decrement
    // will be performed only when admin clicks Save Points.
    openPointsModal(sitId);
}

</script>

<!-- POINTS ASSIGNMENT MODAL (after logout) -->
<div id="pointsModal" class="modal-overlay" style="display:none;">
    <div class="modal-box" style="width:380px;">
        <button class="modal-close" onclick="closePointsModal()">&times;</button>
        <h3 class="modal-title">Assign Reward Points</h3>
        <div style="display:flex; flex-direction:column; gap:12px;">
            <div style="display:flex; gap:12px;">
                <div class="points-card" data-points="1" onclick="selectPointsCard(this)" style="flex:1; padding:12px; border:1px solid rgba(255,255,255,0.08); border-radius:8px; cursor:pointer; background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));">
                    <div style="font-size:18px; font-weight:600;">1 Point</div>
                    <div style="color:rgba(255,255,255,0.6); font-size:13px; margin-top:6px;">Award one reward point</div>
                </div>
                <div class="points-card" data-points="0" onclick="selectPointsCard(this)" style="flex:1; padding:12px; border:1px solid rgba(255,255,255,0.08); border-radius:8px; cursor:pointer; background:transparent;">
                    <div style="font-size:18px; font-weight:600;">0 Point</div>
                    <div style="color:rgba(255,255,255,0.6); font-size:13px; margin-top:6px;">Do not award a point</div>
                </div>
            </div>
            <input type="hidden" id="points_sit_id" value="">
            <div class="modal-footer" style="justify-content:flex-end; gap:12px;">
                <button type="button" class="modal-btn-primary" onclick="submitPoints()">Save Points</button>
            </div>
        </div>
    </div>
</div>

<script>
function openPointsModal(sitId, studentId) {
    const modal = document.getElementById('pointsModal');
    document.getElementById('points_sit_id').value = sitId || '';
    // default select 1 point card
    const cards = modal.querySelectorAll('.points-card');
    cards.forEach(c => c.classList.remove('selected'));
    const one = modal.querySelector('.points-card[data-points="1"]');
    if (one) selectPointsCard(one);
    modal.style.display = 'flex';
}

function closePointsModal() {
    const modal = document.getElementById('pointsModal');
    modal.style.display = 'none';
}

function selectPointsCard(el) {
    const modal = document.getElementById('pointsModal');
    modal.querySelectorAll('.points-card').forEach(c => {
        c.classList.remove('selected');
        c.style.border = '1px solid rgba(255,255,255,0.08)';
        c.style.background = 'transparent';
    });
    el.classList.add('selected');
    el.style.border = '2px solid #60A5FA';
    el.style.background = 'linear-gradient(180deg, rgba(96,165,250,0.08), rgba(96,165,250,0.02))';
}

function submitPoints() {
    const sitId = document.getElementById('points_sit_id').value;
    const selected = document.querySelector('.points-card.selected');
    const points = selected ? selected.dataset.points : '0';
    const msgBtn = document.querySelector('#pointsModal .modal-btn-primary');
    msgBtn.disabled = true;

    const fd = new URLSearchParams();
    fd.append('action', 'award_points');
    fd.append('sit_in_id', sitId);
    fd.append('points', points);

    fetch('includes/rewardPointsHandler.inc.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: fd.toString()
    })
    .then(res => res.json())
    .then(data => {
        if (!(data && data.success)) {
            msgBtn.disabled = false;
            alert('Error assigning points: ' + (data.message || 'Unknown'));
            return;
        }

        // After awarding points, mark sit-in as completed and decrement session
        const fd2 = new URLSearchParams();
        fd2.append('action', 'complete_sitin');
        fd2.append('sit_in_id', sitId);

        return fetch('includes/rewardPointsHandler.inc.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: fd2.toString()
        }).then(r => r.json());
    })
    .then(res2 => {
        msgBtn.disabled = false;
        if (res2 && res2.success) {
            closePointsModal();
            alert('Points assigned and sit-in completed');
            location.reload();
        } else {
            alert('Points saved but failed to complete sit-in: ' + (res2 && res2.message ? res2.message : 'Unknown'));
        }
    })
    .catch(err => { msgBtn.disabled = false; console.log(err); alert('Server error'); });
}
</script>

<!-- LAB MANAGEMENT MODAL -->
<div id="labModal" class="modal-overlay">
    <div class="modal-box" style="width:520px;">
        <button class="modal-close" onclick="closeLabModal()">&times;</button>
        <h3 class="modal-title">Add / Edit Lab</h3>
        <div style="display:flex; flex-direction:column; gap:12px;">
            <form id="labForm">
                <input type="hidden" id="original_lab_number" value="">
                <div class="modal-field">
                    <label class="modal-label">Lab Number</label>
                    <input type="text" id="lab_number_input" class="modal-input" placeholder="e.g., 525" required>
                </div>
                <div class="modal-field">
                    <label class="modal-label">Max Computers</label>
                    <input type="number" id="max_pcs_input" class="modal-input" min="1" value="20" required>
                </div>
                <div class="modal-footer" style="justify-content:space-between; gap:12px; flex-wrap:wrap;">
                    <button type="button" class="modal-btn-close" onclick="closeLabModal()">Cancel</button>
                    <button type="button" class="modal-btn-primary" onclick="submitLabForm()">Save Lab</button>
                </div>
            </form>
            <hr>
            <div style="display:flex; gap:12px; align-items:flex-start;">
                <div id="labListContainer" style="flex:1;">
                    <h4 style="margin:0 0 8px 0;">Existing Labs</h4>
                    <div id="labList" style="max-height:200px; overflow:auto; border:1px solid rgba(255,255,255,0.04); padding:8px;"></div>
                </div>
                <div id="labPcsContainer" style="width:240px; display:none;">
                    <h4 style="margin:0 0 8px 0;">Selected Lab PCs</h4>
                    <div id="labPcsList" style="max-height:240px; overflow:auto;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SOFTWARE MANAGEMENT MODAL -->
<div id="softwareModal" class="modal-overlay">
    <div class="modal-box" style="width:640px;">
        <button class="modal-close" onclick="closeSoftwareModal()">&times;</button>
        <h3 class="modal-title">Add New Software</h3>
        <div style="display:flex; gap:16px;">
            <div style="flex:1;">
                <form id="softwareForm">
                    <div class="modal-field">
                        <label class="modal-label">Lab</label>
                        <select id="software_lab_select" class="modal-select" required>
                            <option value="">Select lab</option>
                        </select>
                    </div>
                    <div class="modal-field">
                        <label class="modal-label">Software Name</label>
                        <input id="software_name" class="modal-input" required>
                    </div>
                    <div class="modal-field">
                        <label class="modal-label">Version</label>
                        <input id="software_version" class="modal-input">
                    </div>
                    <div class="modal-field">
                        <label class="modal-label">Category</label>
                        <input id="software_category" class="modal-input">
                    </div>
                    <div class="modal-field">
                        <label class="modal-label">Description (optional)</label>
                        <textarea id="software_description" class="modal-textarea" rows="3"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="modal-btn-close" onclick="closeSoftwareModal()">Close</button>
                        <button type="button" class="modal-btn-primary" onclick="submitSoftwareForm()">Add Software</button>
                    </div>
                </form>
            </div>
            <div style="width:320px;">
                <h4 style="margin-top:0;">Existing Software</h4>
                <div id="softwareListArea" style="max-height:360px; overflow:auto;"></div>
            </div>
        </div>
    </div>
</div>

<script>
// Lab modal handlers
function openLabModal() {
    document.getElementById('labModal').style.display = 'flex';
    document.getElementById('lab_number_input').value = '';
    document.getElementById('max_pcs_input').value = 20;
    document.getElementById('original_lab_number').value = '';
    document.getElementById('labPcsList').innerHTML = '';
    // show labs list and hide PCs initially
    const listC = document.getElementById('labListContainer');
    const pcsC = document.getElementById('labPcsContainer');
    if (listC) listC.style.display = 'block';
    if (pcsC) pcsC.style.display = 'none';
    window.labsCache = window.labsCache || [];
    loadLabList();
}
function closeLabModal() { document.getElementById('labModal').style.display = 'none'; }

function submitLabForm() {
    const lab = document.getElementById('lab_number_input').value.trim();
    const maxPcs = parseInt(document.getElementById('max_pcs_input').value, 10);
    const originalLab = document.getElementById('original_lab_number').value.trim();
    if (!lab || !maxPcs || maxPcs <= 0) { alert('Provide lab number and valid max PCs'); return; }
    const fd = new FormData();
    if (originalLab) {
        fd.append('action', 'update_lab');
        fd.append('old_lab_number', originalLab);
    } else {
        fd.append('action', 'add_lab');
    }
    fd.append('lab_number', lab);
    fd.append('max_pcs', maxPcs);

    fetch('includes/labHandler.inc.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
            alert(data.message || 'Saved');
            if (data.success) {
                document.getElementById('labListContainer').style.display = 'block';
                document.getElementById('labPcsContainer').style.display = 'block';
                document.getElementById('original_lab_number').value = lab;
                document.getElementById('deleteLabBtn').style.display = 'inline-flex';
                loadLabPcs(lab);
                loadLabList();
            }
        });
}

function deleteLab() {
    const lab = document.getElementById('original_lab_number').value.trim();
    if (!lab) { alert('Select a lab to delete'); return; }
    if (!confirm('Delete lab ' + lab + ' and all its PCs?')) return;
    const fd = new FormData();
    fd.append('action', 'delete_lab');
    fd.append('lab_number', lab);

    fetch('includes/labHandler.inc.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
            alert(data.message || 'Deleted');
            if (data.success) {
                closeLabModal();
                loadLabList();
            }
        });
}

function loadLabPcs(labNumber) {
    if (!labNumber) return;
    fetch('includes/labHandler.inc.php?action=get_lab_pcs&lab_number=' + encodeURIComponent(labNumber))
        .then(r => r.json())
        .then(data => {
            const container = document.getElementById('labPcsList');
            container.innerHTML = '';
            if (!data.success) { container.textContent = 'No PCs'; return; }
            data.pcs.forEach(pc => {
                const row = document.createElement('div');
                row.style.display = 'flex';
                row.style.justifyContent = 'space-between';
                row.style.alignItems = 'center';
                row.style.padding = '6px 0';
                const left = document.createElement('div');
                left.textContent = pc.pc_number + ' — ' + pc.status;
                const btn = document.createElement('button');
                btn.textContent = pc.status === 'MAINTENANCE' ? 'Set Available' : 'Set Maintenance';
                btn.className = 'btn-reset';
                btn.onclick = () => {
                    const newStatus = pc.status === 'MAINTENANCE' ? 'AVAILABLE' : 'MAINTENANCE';
                    const fd = new FormData();
                    fd.append('action','update_pc_status');
                    fd.append('lab_number', pc.lab_number);
                    fd.append('pc_number', pc.pc_number);
                    fd.append('status', newStatus);
                    fetch('includes/labHandler.inc.php', { method: 'POST', body: fd })
                        .then(r => r.json())
                        .then(res => {
                            alert(res.message || 'Updated');
                            loadLabPcs(pc.lab_number);
                            loadLabList();
                        });
                };
                row.appendChild(left);
                row.appendChild(btn);
                container.appendChild(row);
            });
        });
}

function loadLabList() {
    fetch('includes/labHandler.inc.php?action=get_labs')
        .then(r => r.json())
        .then(data => {
            const list = document.getElementById('labList');
            list.innerHTML = '';
            if (!data.success || !data.labs || data.labs.length === 0) {
                list.textContent = 'No labs configured';
                return;
            }
            data.labs.forEach(l => {
                const item = document.createElement('div');
                item.className = 'lab-item';
                item.style.display = 'flex';
                item.style.justifyContent = 'space-between';
                item.style.alignItems = 'center';
                item.style.padding = '8px';
                item.style.borderBottom = '1px solid rgba(255,255,255,0.03)';
                item.style.cursor = 'pointer';
                item.innerHTML = `
                    <div>
                        <strong style="color:#fff">${l.lab_number}</strong>
                        <div style="font-size:12px;color:rgba(255,255,255,0.6);">PCs: ${l.max_pcs}</div>
                    </div>
                    <div style="display:flex; gap:6px;">
                        <button type="button" class="btn-reset lab-edit-btn">Edit</button>
                        <button type="button" class="btn-reset lab-delete-btn">Delete</button>
                    </div>
                `;
                const btnEdit = item.querySelector('.lab-edit-btn');
                const btnDelete = item.querySelector('.lab-delete-btn');
                if (btnEdit) {
                    btnEdit.addEventListener('click', e => {
                        e.stopPropagation();
                        editLab(l.lab_number, l.max_pcs);
                    });
                }
                if (btnDelete) {
                    btnDelete.addEventListener('click', e => {
                        e.stopPropagation();
                        deleteLabFromList(l.lab_number);
                    });
                }
                item.addEventListener('click', () => {
                    document.getElementById('lab_number_input').value = l.lab_number;
                    document.getElementById('max_pcs_input').value = l.max_pcs;
                    loadLabPcs(l.lab_number);
                });
                list.appendChild(item);
            });
            // cache lab numbers for new-checks
            window.labsCache = data.labs.map(x => x.lab_number);
        });
}

// Lab view modal handlers
function deleteLabFromList(labNumber) {
    if (!labNumber) { alert('No lab selected'); return; }
    if (!confirm('Delete lab ' + labNumber + ' and all its PCs?')) return;
    const fd = new FormData();
    fd.append('action', 'delete_lab');
    fd.append('lab_number', labNumber);

    fetch('includes/labHandler.inc.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
            alert(data.message || 'Deleted');
            if (data.success) {
                loadLabList();
            }
        });
}

function openLabViewModalWith(labNumber, maxPcs) {
    openLabViewModal({ lab_number: labNumber, max_pcs: maxPcs });
}

function editLab(labNumber, maxPcs) {
    document.getElementById('labModal').style.display = 'flex';
    document.getElementById('lab_number_input').value = labNumber;
    document.getElementById('max_pcs_input').value = maxPcs;
    document.getElementById('original_lab_number').value = labNumber;
    document.getElementById('labPcsContainer').style.display = 'block';
    document.getElementById('labListContainer').style.display = 'block';
    loadLabPcs(labNumber);
    document.getElementById('lab_number_input').focus();
}

function openLabViewModal(lab) {
    document.getElementById('labViewModal').style.display = 'flex';
    document.getElementById('view_lab_number').value = lab.lab_number;
    document.getElementById('view_lab_max').value = lab.max_pcs;
    loadLabViewPcs(lab.lab_number);
    // wire edit button
    const editBtn = document.getElementById('labViewEditBtn');
    if (editBtn) {
        editBtn.onclick = () => {
            closeLabViewModal();
            editLab(lab.lab_number, lab.max_pcs);
        };
    }
}

function closeLabViewModal() { document.getElementById('labViewModal').style.display = 'none'; }

function deleteLabFromView() {
    const lab = document.getElementById('view_lab_number').value.trim();
    if (!lab) { alert('No lab selected'); return; }
    if (!confirm('Delete lab ' + lab + ' and all its PCs?')) return;
    const fd = new FormData();
    fd.append('action', 'delete_lab');
    fd.append('lab_number', lab);

    fetch('includes/labHandler.inc.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
            alert(data.message || 'Deleted');
            if (data.success) {
                closeLabViewModal();
                loadLabList();
            }
        });
}

function loadLabViewPcs(labNumber) {
    const container = document.getElementById('viewLabPcsList');
    container.innerHTML = '';
    fetch('includes/labHandler.inc.php?action=get_lab_pcs&lab_number=' + encodeURIComponent(labNumber))
        .then(r => r.json())
        .then(data => {
            if (!data.success) { container.textContent = 'No PCs'; return; }
            data.pcs.forEach(pc => {
                const row = document.createElement('div');
                row.style.display = 'flex';
                row.style.justifyContent = 'space-between';
                row.style.alignItems = 'center';
                row.style.padding = '6px 0';
                row.style.borderBottom = '1px solid rgba(255,255,255,0.08)';
                const left = document.createElement('div');
                left.textContent = `${pc.pc_number} — ${pc.status}`;
                left.style.color = pc.status === 'MAINTENANCE' ? '#ffc107' : '#7fff7f';
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'btn-reset';
                btn.textContent = pc.status === 'MAINTENANCE' ? 'Mark Available' : 'Mark Maintenance';
                btn.onclick = () => {
                    const newStatus = pc.status === 'MAINTENANCE' ? 'AVAILABLE' : 'MAINTENANCE';
                    const fd = new FormData();
                    fd.append('action','update_pc_status');
                    fd.append('lab_number', pc.lab_number);
                    fd.append('pc_number', pc.pc_number);
                    fd.append('status', newStatus);
                    fetch('includes/labHandler.inc.php', { method: 'POST', body: fd })
                        .then(r => r.json())
                        .then(res => {
                            alert(res.message || 'Updated');
                            loadLabViewPcs(pc.lab_number);
                            loadLabList();
                        });
                };
                row.appendChild(left);
                row.appendChild(btn);
                container.appendChild(row);
            });
        });
}

// Software modal handlers
function openSoftwareModal() {
    document.getElementById('softwareModal').style.display = 'flex';
    loadLabsForSoftware();
}
function closeSoftwareModal() { document.getElementById('softwareModal').style.display = 'none'; }

function loadLabsForSoftware() {
    fetch('includes/softwareHandler.inc.php?action=get_all_labs_software')
        .then(r => r.json())
        .then(data => {
            const sel = document.getElementById('software_lab_select');
            sel.innerHTML = '<option value="">Select lab</option><option value="ALL_LABS" style="font-weight: bold; background-color: rgba(139, 92, 246, 0.2);">✓ All Labs</option>';
            if (data.success && data.labs) {
                data.labs.forEach(l => {
                    const o = document.createElement('option'); o.value = l.lab_number; o.textContent = l.lab_number; sel.appendChild(o);
                });
            }
            document.getElementById('softwareListArea').innerHTML = '';
        });
}

function submitSoftwareForm() {
    const lab = document.getElementById('software_lab_select').value;
    const name = document.getElementById('software_name').value.trim();
    const version = document.getElementById('software_version').value.trim();
    const category = document.getElementById('software_category').value.trim();
    const desc = document.getElementById('software_description').value.trim();
    if (!lab || !name) { alert('Lab and software name required'); return; }
    const fd = new FormData();
    fd.append('action', 'add_software');
    fd.append('lab_number', lab);
    fd.append('software_name', name);
    fd.append('version', version);
    fd.append('category', category);
    fd.append('description', desc);
    fetch('includes/softwareHandler.inc.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
            alert(data.message || 'Saved');
            if (data.success) {
                if (lab === 'ALL_LABS') {
                    closeSoftwareModal();
                    loadSoftwareList('');
                } else {
                    loadSoftwareList(lab);
                }
            }
        });
}

function loadSoftwareList(labNumber) {
    if (!labNumber) return;
    fetch('includes/softwareHandler.inc.php?action=get_lab_software&lab_number=' + encodeURIComponent(labNumber))
        .then(r => r.json())
        .then(data => {
            const area = document.getElementById('softwareListArea');
            area.innerHTML = '';
            if (!data.success) { area.textContent = 'No software'; return; }
            data.software.forEach(s => {
                const row = document.createElement('div');
                row.style.display = 'flex';
                row.style.justifyContent = 'space-between';
                row.style.alignItems = 'center';
                   row.style.padding = '10px';
                   row.style.marginBottom = '8px';
                   row.style.background = 'rgba(255, 255, 255, 0.04)';
                   row.style.border = '1px solid rgba(255, 255, 255, 0.08)';
                   row.style.borderRadius = '12px';
                   row.style.transition = 'all 0.2s ease';
                   row.onmouseover = () => {
                       row.style.background = 'rgba(255, 255, 255, 0.08)';
                       row.style.borderColor = 'rgba(255, 255, 255, 0.12)';
                   };
                   row.onmouseout = () => {
                       row.style.background = 'rgba(255, 255, 255, 0.04)';
                       row.style.borderColor = 'rgba(255, 255, 255, 0.08)';
                   };
                const left = document.createElement('div');
                   left.innerHTML = `<strong style="color: #f8f8ff; font-size: 15px;">${s.software_name}</strong><div style="font-size:12px;color:rgba(248, 248, 255, 0.6); margin-top: 4px;">v${s.version||'N/A'} • ${s.category||'General'}</div>`;
                const del = document.createElement('button');
                   del.textContent = '✕ Delete';
                   del.style.background = 'rgba(220, 38, 38, 0.2)';
                   del.style.color = '#ff6b6b';
                   del.style.border = '1px solid rgba(220, 38, 38, 0.4)';
                   del.style.padding = '6px 12px';
                   del.style.borderRadius = '8px';
                   del.style.fontSize = '12px';
                   del.style.fontWeight = '600';
                   del.style.cursor = 'pointer';
                   del.style.transition = 'all 0.2s ease';
                   del.onmouseover = () => {
                       del.style.background = 'rgba(220, 38, 38, 0.4)';
                       del.style.borderColor = 'rgba(220, 38, 38, 0.6)';
                   };
                   del.onmouseout = () => {
                       del.style.background = 'rgba(220, 38, 38, 0.2)';
                       del.style.borderColor = 'rgba(220, 38, 38, 0.4)';
                   };
                del.onclick = () => {
                    if (!confirm('Delete this software?')) return;
                    const fd = new FormData(); fd.append('action','delete_software'); fd.append('software_id', s.id);
                    fetch('includes/softwareHandler.inc.php', { method:'POST', body: fd })
                        .then(r=>r.json()).then(res=>{ alert(res.message||'Deleted'); loadSoftwareList(labNumber); loadLabsForSoftware(); });
                };
                row.appendChild(left);
                row.appendChild(del);
                area.appendChild(row);
            });
        });
}

// Bind change to lab select inside software modal to load list
document.addEventListener('change', function(e){
    if (e.target && e.target.id === 'software_lab_select') {
        loadSoftwareList(e.target.value);
    }
    if (e.target && e.target.id === 'lab_number_input') {
        // optional: show pcs when lab number input changes
    }
});

</script>