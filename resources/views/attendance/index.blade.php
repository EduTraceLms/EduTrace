@extends('layouts.app')

@section('content')
<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }

        
        h1 {
            font-size: 2.2rem;
            margin-bottom: 10px;
        }
        
        .date-controls {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            background-color: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        .date-controls input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        
        .attendance-summary {
            display: flex;
            justify-content: space-between;
            background-color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        .summary-item {
            text-align: center;
            flex: 1;
        }
        
        .summary-value {
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .present {
            color: #2ecc71;
        }
        
        .absent {
            color: #e74c3c;
        }
        
        .total {
            color: #3498db;
        }
        
        .unmarked {
            color: #f39c12;
        }
        
        .attendance-controls {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .control-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        

        
        .btn-mark-all {
            background-color: #2ecc71;
            color: white;
        }
        
        .btn-mark-all:hover {
            background-color: #27ae60;
        }
        
        .btn-unmark-all {
            background-color: #e74c3c;
            color: white;
        }
        
        .btn-unmark-all:hover {
            background-color: #c0392b;
        }
        
        .btn-reset {
            background-color: #f39c12;
            color: white;
        }
        
        .btn-reset:hover {
            background-color: #d35400;
        }
        
        .btn-save {
            background-color: #3498db;
            color: white;
        }
        
        .btn-save:hover {
            background-color: #2980b9;
        }
        
        .students-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 15px;
        }
        
        .student-card {
            background-color: white;
            border-radius: 8px;
            padding: 15px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .student-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .student-info {
            flex: 1;
        }
        
        .student-name {
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }
        
        .student-id {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        .attendance-toggle {
            display: flex;
            gap: 10px;
        }
        
        .toggle-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        
        .present-btn {
            background-color: #e8f8ef;
            color: #2ecc71;
        }
        
        .present-btn.active {
            background-color: #2ecc71;
            color: white;
        }
        
        .absent-btn {
            background-color: #fdedec;
            color: #e74c3c;
        }
        
        .absent-btn.active {
            background-color: #e74c3c;
            color: white;
        }
        
        .status-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 8px;
            display: inline-block;
        }
        
        .status-present {
            background-color: #2ecc71;
        }
        
        .status-absent {
            background-color: #e74c3c;
        }
        
        .status-unmarked {
            background-color: #f39c12;
        }
        
        footer {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 5px;
            color: white;
            font-weight: 600;
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 1000;
        }
        
        .notification.show {
            opacity: 1;
        }
        
        .notification.success {
            background-color: #2ecc71;
        }
        
        .notification.error {
            background-color: #e74c3c;
        }
        
        .notification.warning {
            background-color: #f39c12;
        }
        
        @media (max-width: 768px) {
            .students-grid {
                grid-template-columns: 1fr;
            }
            
            .attendance-controls {
                flex-direction: column;
            }
            
            .control-group {
                justify-content: center;
            }
            
        }
    </style>
    
        
        <div class="attendance-summary">
            <div class="summary-item">
                <div class="summary-value present" id="present-count">0</div>
                <div>Present</div>
            </div>
            <div class="summary-item">
                <div class="summary-value absent" id="absent-count">0</div>
                <div>Absent</div>
            </div>
            <div class="summary-item">
                <div class="summary-value unmarked" id="unmarked-count">{{ count($students) }}</div>
                <div>Unmarked</div>
            </div>
            <div class="summary-item">
                <div class="summary-value total" id="total-count">{{ count($students) }}</div>
                <div>Total Students</div>
            </div>
        </div>
        
        <div class="attendance-controls">
            <div class="control-group">
                <button class="btn btn-mark-all" id="mark-all-present">
                    <span>✓</span> Mark All Present
                </button>
                <button class="btn btn-unmark-all" id="mark-all-absent">
                    <span>✗</span> Mark All Absent
                </button>
            </div>
            <div class="col-4">
                    <input class="form-control"
                        type="date" 
                        id="attendance-date" 
                        value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}"
                    >
                </div>
            <div class="col-4 d-flex justify-content-end">
                <input type="text" class="search-box form-control" id="search-student" placeholder="Search student...">
            </div>
        </div>
        
        <div class="students-grid" id="students-container">
            <!-- Student cards will be generated here -->
        </div>
        
        <footer>
            <p>EduTrace &copy; 2025</p>
        </footer>
    </div>

    <div id="notification" class="notification"></div>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        // Get students from backend (passed from controller)
        const students = [
            @foreach($students as $student)
                { id: {{ $student->student_id }}, name: @json($student->first_name) }@if(!$loop->last),@endif
            @endforeach
        ];

        // Get attendances from backend (passed from controller)
        // We'll only use the date part (YYYY-MM-DD) for matching
        const attendances = [
            @foreach($attendances as $attendance)
                {
                    student_id: {{ $attendance->student_id }},
                    date: "{{ \Illuminate\Support\Str::of($attendance->date)->substr(0, 10) }}",
                    status: "{{ $attendance->status }}"
                }@if(!$loop->last),@endif
            @endforeach
        ];

        // Set today's date as default
        document.getElementById('attendance-date').valueAsDate = new Date();

        // Initialize attendance status for all students for the selected date
        let attendanceStatus = {};

        // Helper to get date string in YYYY-MM-DD
        function getSelectedDate() {
            const dateInput = document.getElementById('attendance-date');
            if (!dateInput.value) return null;
            return dateInput.value;
        }

        // Populate attendanceStatus for the selected date
        function initializeAttendanceStatus() {
            const selectedDate = getSelectedDate();
            students.forEach(student => {
                // Find attendance for this student and date
                const record = attendances.find(a => a.student_id === student.id && a.date === selectedDate);
                if (record) {
                    attendanceStatus[student.id] = record.status === 'present' ? true : (record.status === 'absent' ? false : null);
                } else {
                    attendanceStatus[student.id] = null;
                }
            });
        }

        // Function to show notification
        function showNotification(message, type) {
            const notification = document.getElementById('notification');
            notification.textContent = message;
            notification.className = `notification ${type} show`;
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }

        // Function to render student cards
        function renderStudents() {
            const container = document.getElementById('students-container');
            container.innerHTML = '';
            students.forEach(student => {
                const status = attendanceStatus[student.id];
                let statusClass = 'status-unmarked';
                let statusText = 'Unmarked';
                if (status === true) {
                    statusClass = 'status-present';
                    statusText = 'Present';
                } else if (status === false) {
                    statusClass = 'status-absent';
                    statusText = 'Absent';
                }
                const card = document.createElement('div');
                card.className = 'student-card';
                card.innerHTML = `
                    <div class="student-info">
                        <div class="student-name">
                            <span class="status-indicator ${statusClass}"></span>
                            ${student.name.charAt(0).toUpperCase() + student.name.slice(1)}
                        </div>
                        <div class="student-id">ID: ${student.id.toString().padStart(2, '0')} | Status: ${statusText}</div>
                    </div>
                    <div class="attendance-toggle">
                        <button class="toggle-btn present-btn ${status === true ? 'active' : ''}" 
                                data-id="${student.id}" data-status="present">P</button>
                        <button class="toggle-btn absent-btn ${status === false ? 'active' : ''}" 
                                data-id="${student.id}" data-status="absent">A</button>
                    </div>
                `;
                container.appendChild(card);
            });
            updateSummary();
            addToggleListeners();
        }

        // Function to add event listeners to toggle buttons
        function addToggleListeners() {
            document.querySelectorAll('.toggle-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const studentId = parseInt(this.getAttribute('data-id'));
                    const status = this.getAttribute('data-status');
                    const date = getSelectedDate();
                    attendanceStatus[studentId] = (status === 'present');
                    // Send AJAX request to store attendance for this student
                    fetch('/attendance/store-single', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            student_id: studentId,
                            status: status,
                            date: date
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        const student = students.find(s => s.id === studentId);
                        if (data.success) {
                            showNotification(`${student.name} marked as ${status} and saved`, 'success');
                        } else {
                            showNotification(`Failed to save attendance for ${student.name}`, 'error');
                        }
                        // Update attendances array for this student/date
                        let found = false;
                        for (let i = 0; i < attendances.length; i++) {
                            if (attendances[i].student_id === studentId && attendances[i].date === date) {
                                attendances[i].status = status;
                                found = true;
                                break;
                            }
                        }
                        if (!found) {
                            attendances.push({student_id: studentId, date: date, status: status});
                        }
                        renderStudents();
                    })
                    .catch(() => {
                        const student = students.find(s => s.id === studentId);
                        showNotification(`Error saving attendance for ${student.name}`, 'error');
                        renderStudents();
                    });
                });
            });
        }

        // Function to update the summary counters
        function updateSummary() {
            const presentCount = Object.values(attendanceStatus).filter(status => status === true).length;
            const absentCount = Object.values(attendanceStatus).filter(status => status === false).length;
            const unmarkedCount = Object.values(attendanceStatus).filter(status => status === null).length;
            document.getElementById('present-count').textContent = presentCount;
            document.getElementById('absent-count').textContent = absentCount;
            document.getElementById('unmarked-count').textContent = unmarkedCount;
        }

        // Mark all students as present (bulk update)
        document.getElementById('mark-all-present').addEventListener('click', function() {
            const date = getSelectedDate();
            // Set all in UI immediately
            students.forEach(student => {
                attendanceStatus[student.id] = true;
            });
            renderStudents();
            showNotification('All students marked as present', 'success');

            // Send bulk AJAX request to update all as present in DB
            fetch('/attendance/store-bulk', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    date: date,
                    status: 'present',
                    student_ids: students.map(s => s.id)
                })
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    showNotification('Failed to save all as present in database', 'error');
                }
            })
            .catch(() => {
                showNotification('Error saving all as present in database', 'error');
            });
        });

        // Mark all students as absent (bulk update)
        document.getElementById('mark-all-absent').addEventListener('click', function() {
            const date = getSelectedDate();
            // Set all in UI immediately
            students.forEach(student => {
                attendanceStatus[student.id] = false;
            });
            renderStudents();
            showNotification('All students marked as absent', 'warning');

            // Send bulk AJAX request to update all as absent in DB
            fetch('/attendance/store-bulk', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    date: date,
                    status: 'absent',
                    student_ids: students.map(s => s.id)
                })
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    showNotification('Failed to save all as absent in database', 'error');
                }
            })
            .catch(() => {
                showNotification('Error saving all as absent in database', 'error');
            });
        });

        // Search functionality
        document.getElementById('search-student').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const studentCards = document.querySelectorAll('.student-card');
            studentCards.forEach(card => {
                const studentName = card.querySelector('.student-name').textContent.toLowerCase();
                if (studentName.includes(searchTerm)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // When date changes, reload attendanceStatus for that date
        document.getElementById('attendance-date').addEventListener('change', function() {
            initializeAttendanceStatus();
            renderStudents();
        });

        // Initial load
        initializeAttendanceStatus();
        renderStudents();
    </script>
    @endsection
