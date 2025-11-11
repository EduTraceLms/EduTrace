@extends('layouts.app')

@section('content')
<script>
document.addEventListener('DOMContentLoaded', function(){
    document.body.setAttribute('data-page-title', 'School Sections');
});
</script>

<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <select id="schoolSelect" class="form-select" style="min-width: 220px;"></select>
            <select id="standardSelect" class="form-select" style="min-width: 220px;"></select>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#sectionModal">Add Section</button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="sectionsTable">
                <thead>
                    <tr>
                        <th>Sl.No</th>
                        <th>Section</th>
                        <th>Seq</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="5" class="text-center py-4">Select school and standard</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="sectionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="sectionModalTitle">Add Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="sectionForm">
                    <input type="hidden" name="id" id="section_id">
                    <div class="mb-3">
                        <label class="form-label">Section Name</label>
                        <input type="text" class="form-control" name="section_name" id="section_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sequence No</label>
                        <input type="number" class="form-control" name="sequence_no" id="sequence_no" min="1" placeholder="Auto if empty">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" id="status">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveSectionBtn">Save</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
const API_BASE_URL = 'http://127.0.0.1:8000/api';
let currentSchoolId = null;
let currentStandardId = null;
let editId = null;

function loadSchools() {
    fetch(`${API_BASE_URL}/schools`).then(r=>r.json()).then(res => {
        const sel = document.getElementById('schoolSelect');
        sel.innerHTML = '<option value="">Select a school</option>';
        (res.data||[]).forEach(s => {
            const o = document.createElement('option');
            o.value = s.school_id; o.textContent = s.school_name; sel.appendChild(o);
        });
    });
}

function loadStandardsForSchool() {
    const stdSel = document.getElementById('standardSelect');
    stdSel.innerHTML = '<option value="">Select standard</option>';
    if (!currentSchoolId) { renderEmpty(); return; }
    fetch(`${API_BASE_URL}/standards?school_id=${currentSchoolId}`).then(r=>r.json()).then(res => {
        (res.data||[]).forEach(st => {
            const o = document.createElement('option');
            o.value = st.std_id || st.id; o.textContent = st.standard_name; stdSel.appendChild(o);
        });
    });
}

function loadSections() {
    const tbody = document.querySelector('#sectionsTable tbody');
    if (!currentSchoolId || !currentStandardId) { renderEmpty(); return; }
    fetch(`${API_BASE_URL}/sections?school_id=${currentSchoolId}&standard_id=${currentStandardId}&only_active=1`)
        .then(r=>r.json()).then(res => {
            const list = res.data || [];
            if (list.length === 0) { tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4">No sections found</td></tr>'; return; }
            tbody.innerHTML = '';
            list.forEach((it, i) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${i+1}</td>
                    <td>${it.section_name}</td>
                    <td>${it.sequence_no ?? '-'}</td>
                    <td>${it.status ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>'}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary me-1" onclick="openEdit(${it.sec_id})">Edit</button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteSection(${it.sec_id})">Delete</button>
                    </td>`;
                tbody.appendChild(tr);
            });
        });
}

function renderEmpty() {
    document.querySelector('#sectionsTable tbody').innerHTML = '<tr><td colspan="5" class="text-center py-4">Select school and standard</td></tr>';
}

function openEdit(id) {
    editId = id;
    axios.get(`${API_BASE_URL}/sections/${id}`).then(res => {
        const d = res.data.data;
        document.getElementById('sectionModalTitle').textContent = 'Edit Section';
        document.getElementById('section_id').value = d.id;
        document.getElementById('section_name').value = d.section_name;
        document.getElementById('sequence_no').value = d.sequence_no ?? '';
        document.getElementById('status').value = d.status ? '1' : '0';
        new bootstrap.Modal(document.getElementById('sectionModal')).show();
    });
}

function saveSection() {
    if (!currentSchoolId || !currentStandardId) return;
    const data = {
        school_id: currentSchoolId,
        standard_id: currentStandardId,
        section_name: document.getElementById('section_name').value,
        sequence_no: document.getElementById('sequence_no').value || undefined,
        status: document.getElementById('status').value
    };
    if (editId) {
        axios.put(`${API_BASE_URL}/sections/${editId}`, data).then(()=>{
            bootstrap.Modal.getInstance(document.getElementById('sectionModal')).hide();
            editId = null; document.getElementById('sectionForm').reset(); loadSections();
        });
    } else {
        axios.post(`${API_BASE_URL}/sections`, data).then(()=>{
            bootstrap.Modal.getInstance(document.getElementById('sectionModal')).hide();
            document.getElementById('sectionForm').reset(); loadSections();
        });
    }
}

function deleteSection(id) {
    axios.delete(`${API_BASE_URL}/sections/${id}`).then(()=> loadSections());
}

document.addEventListener('DOMContentLoaded', () => {
    loadSchools();
    document.getElementById('schoolSelect').addEventListener('change', e => {
        currentSchoolId = e.target.value || null;
        currentStandardId = null;
        loadStandardsForSchool();
        renderEmpty();
    });
    document.getElementById('standardSelect').addEventListener('change', e => {
        currentStandardId = e.target.value || null;
        loadSections();
    });
    document.getElementById('saveSectionBtn').addEventListener('click', saveSection);
    document.getElementById('sectionModal').addEventListener('hidden.bs.modal', () => {
        document.getElementById('sectionModalTitle').textContent = 'Add Section';
        editId = null; document.getElementById('sectionForm').reset();
    });
});
</script>
@endsection


