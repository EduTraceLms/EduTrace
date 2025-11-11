@extends('layouts.app')

@section('content')
<script>
    // Set page title for breadcrumb override
    document.addEventListener('DOMContentLoaded', function(){
        document.body.setAttribute('data-page-title', 'School Standards');
    });
    </script>

    <div class="card">
        <div class="card-header d-flex flex-wrap gap-2 align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <select id="schoolSelect" class="form-select" style="min-width: 260px;"></select>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#standardModal">Add Standard</button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="standardsTable">
                    <thead>
                        <tr>
                            <th>Sl.No</th>
                            <th>Standard</th>
                            <th>Seq</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td colspan="5" class="text-center py-4">Select a school</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="standardModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="standardModalTitle">Add Standard</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="standardForm">
                    <input type="hidden" name="id" id="standard_id">
                    <div class="mb-3">
                        <label class="form-label">Standard Name</label>
                        <input type="text" class="form-control" name="standard_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sequence No</label>
                        <input type="number" class="form-control" name="sequence_no" min="1" placeholder="Auto if empty">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveStandardBtn">Save</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const API_BASE_URL = 'http://127.0.0.1:8000/api';
let currentSchoolId = null;

function loadSchoolsOptions() {
    fetch(`${API_BASE_URL}/schools`)
        .then(r => r.json())
        .then(res => {
            const select = document.getElementById('schoolSelect');
            select.innerHTML = '<option value="">Select a school</option>';
            (res.data || []).forEach(s => {
                const opt = document.createElement('option');
                opt.value = s.school_id;
                opt.textContent = s.school_name;
                select.appendChild(opt);
            });
        });
}

function loadStandards() {
    const tbody = document.querySelector('#standardsTable tbody');
    if (!currentSchoolId) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4">Select a school</td></tr>';
        return;
    }
    fetch(`${API_BASE_URL}/standards?school_id=${currentSchoolId}`)
        .then(r => r.json())
        .then(res => {
            const list = res.data || [];
            if (list.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4">No standards found</td></tr>';
                return;
            }
            tbody.innerHTML = '';
            list.forEach((st, i) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${i + 1}</td>
                    <td>${st.standard_name}</td>
                    <td>${st.sequence_no ?? '-'}</td>
                    <td>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" ${st.status ? 'checked' : ''} onchange="toggleStandardStatus(${st.id})">
                        </div>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary me-1" onclick="editStandard(${st.std_id || st.id})">Edit</button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteStandard(${st.std_id || st.id})">Delete</button>
                    </td>`;
                tbody.appendChild(tr);
            });
        });
}

function saveStandard() {
    if (!currentSchoolId) return;
    const form = document.getElementById('standardForm');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    data.school_id = currentSchoolId;
    axios.post(`${API_BASE_URL}/standards`, data)
        .then(() => {
            form.reset();
            bootstrap.Modal.getInstance(document.getElementById('standardModal')).hide();
            loadStandards();
        })
        .catch(err => console.error(err));
}

function deleteStandard(id) {
    axios.delete(`${API_BASE_URL}/standards/${id}`)
        .then(() => loadStandards())
        .catch(err => console.error(err));
}

function editStandard(id) {
    axios.get(`${API_BASE_URL}/standards/${id}`).then(res => {
        const d = res.data.data;
        document.getElementById('standardModalTitle').textContent = 'Edit Standard';
        document.getElementById('standard_id').value = d.std_id || d.id;
        document.querySelector('#standardForm [name="standard_name"]').value = d.standard_name;
        document.querySelector('#standardForm [name="sequence_no"]').value = d.sequence_no ?? '';
        document.querySelector('#standardForm [name="status"]').value = d.status ? '1' : '0';
        new bootstrap.Modal(document.getElementById('standardModal')).show();
    });
}

function toggleStandardStatus(id) {
    axios.patch(`${API_BASE_URL}/standards/${id}/toggle`).then(() => loadStandards());
}

document.addEventListener('DOMContentLoaded', () => {
    loadSchoolsOptions();
    document.getElementById('schoolSelect').addEventListener('change', (e) => {
        currentSchoolId = e.target.value || null;
        loadStandards();
    });
    document.getElementById('saveStandardBtn').addEventListener('click', function() {
        const id = document.getElementById('standard_id').value;
        if (id) {
            // update
            const form = document.getElementById('standardForm');
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());
            axios.put(`${API_BASE_URL}/standards/${id}`, data)
                .then(() => {
                    bootstrap.Modal.getInstance(document.getElementById('standardModal')).hide();
                    form.reset();
                    document.getElementById('standardModalTitle').textContent = 'Add Standard';
                    document.getElementById('standard_id').value = '';
                    loadStandards();
                });
        } else {
            saveStandard();
        }
    });
    document.getElementById('standardModal').addEventListener('hidden.bs.modal', () => {
        document.getElementById('standardForm').reset();
        document.getElementById('standardModalTitle').textContent = 'Add Standard';
        document.getElementById('standard_id').value = '';
    });
});
</script>
@endsection


