<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Card - {{ $reportCard->student->first_name }} {{ $reportCard->student->last_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @media print {
            body { margin: 0; }
            .no-print { display: none !important; }
            .page-break { page-break-before: always; }
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }
        
        .report-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            margin: 20px auto;
            max-width: 800px;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .header-content {
            position: relative;
            z-index: 1;
        }
        
        .school-logo {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 32px;
            font-weight: bold;
        }
        
        .student-info {
            background: #f8f9fc;
            padding: 25px;
            border-bottom: 3px solid #e3e6f0;
        }
        
        .performance-summary {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .subject-table {
            margin: 0;
        }
        
        .subject-table th {
            background: #4e73df;
            color: white;
            border: none;
            padding: 15px 10px;
            font-weight: 600;
            text-align: center;
        }
        
        .subject-table td {
            padding: 12px 10px;
            border-color: #e3e6f0;
            text-align: center;
            vertical-align: middle;
        }
        
        .subject-table tbody tr:nth-child(even) {
            background-color: #f8f9fc;
        }
        
        .grade-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .grade-A { background: #28a745; color: white; }
        .grade-B { background: #17a2b8; color: white; }
        .grade-C { background: #ffc107; color: #212529; }
        .grade-D { background: #fd7e14; color: white; }
        .grade-F { background: #dc3545; color: white; }
        
        .progress-bar-custom {
            height: 8px;
            border-radius: 4px;
            background: #e9ecef;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 0.3s ease;
        }
        
        .attendance-section {
            background: #fff3cd;
            border: 2px solid #ffeaa7;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
        
        .remarks-section {
            background: #f8f9fc;
            border-left: 4px solid #4e73df;
            padding: 20px;
            margin: 20px 0;
        }
        
        .signature-section {
            margin-top: 40px;
            padding: 20px;
            border-top: 2px solid #e3e6f0;
        }
        
        .signature-box {
            border: 1px solid #dee2e6;
            height: 60px;
            border-radius: 5px;
            margin-top: 10px;
        }
        
        .footer {
            background: #343a40;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 0.9rem;
        }
        
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }
    </style>
</head>
<body>
    <div class="print-button no-print">
        <button class="btn btn-primary btn-lg" onclick="window.print()">
            <i class="fas fa-print me-2"></i>Print Report Card
        </button>
        <button class="btn btn-secondary btn-lg ms-2" onclick="window.close()">
            <i class="fas fa-times me-2"></i>Close
        </button>
    </div>

    <div class="report-card">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div class="school-logo">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h2 class="mb-2">EduTrace School</h2>
                <h4 class="mb-0">Report Card</h4>
                <p class="mb-0 mt-2">{{ $reportCard->academicYear->year }} - {{ $reportCard->term }}</p>
            </div>
        </div>

        <!-- Student Information -->
        <div class="student-info">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-user me-2"></i>Student Information
                    </h5>
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Name:</strong></td>
                            <td>{{ $reportCard->student->first_name }} {{ $reportCard->student->last_name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Student ID:</strong></td>
                            <td>{{ $reportCard->student->student_id }}</td>
                        </tr>
                        <tr>
                            <td><strong>Class:</strong></td>
                            <td>{{ $reportCard->schoolStandard->name }} - {{ $reportCard->schoolSection->name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Academic Year:</strong></td>
                            <td>{{ $reportCard->academicYear->year }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5 class="text-success mb-3">
                        <i class="fas fa-chart-line me-2"></i>Performance Summary
                    </h5>
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="h3 text-primary mb-0">{{ number_format($reportCard->percentage, 1) }}%</div>
                            <small class="text-muted">Overall</small>
                        </div>
                        <div class="col-4">
                            <div class="h3 text-success mb-0">{{ $reportCard->grade }}</div>
                            <small class="text-muted">Grade</small>
                        </div>
                        <div class="col-4">
                            <div class="h3 text-info mb-0">
                                @if($reportCard->rank)
                                    #{{ $reportCard->rank }}
                                @else
                                    -
                                @endif
                            </div>
                            <small class="text-muted">Rank</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Performance Summary -->
        <div class="performance-summary">
            <div class="row">
                <div class="col-md-3">
                    <div class="h4 mb-0">{{ number_format($reportCard->obtained_marks, 1) }}</div>
                    <small>Obtained Marks</small>
                </div>
                <div class="col-md-3">
                    <div class="h4 mb-0">{{ number_format($reportCard->total_marks, 1) }}</div>
                    <small>Total Marks</small>
                </div>
                <div class="col-md-3">
                    <div class="h4 mb-0">{{ number_format($reportCard->attendance_percentage, 1) }}%</div>
                    <small>Attendance</small>
                </div>
                <div class="col-md-3">
                    <div class="h4 mb-0">{{ $reportCard->reportCardSubjects->count() }}</div>
                    <small>Subjects</small>
                </div>
            </div>
        </div>

        <!-- Subject Details -->
        <div class="p-4">
            <h5 class="text-dark mb-3">
                <i class="fas fa-book me-2"></i>Subject-wise Performance
            </h5>
            
            @if($reportCard->reportCardSubjects->count() > 0)
                <table class="table subject-table">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="25%">Subject</th>
                            <th width="10%">Code</th>
                            <th width="12%">Total</th>
                            <th width="12%">Obtained</th>
                            <th width="15%">Percentage</th>
                            <th width="10%">Grade</th>
                            <th width="11%">Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reportCard->reportCardSubjects as $index => $subject)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="text-start">
                                    <strong>{{ $subject->subject_name }}</strong>
                                </td>
                                <td>
                                    @if($subject->subject_code)
                                        <span class="badge bg-light text-dark">{{ $subject->subject_code }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ number_format($subject->total_marks, 1) }}</strong>
                                </td>
                                <td>
                                    <strong class="text-{{ $subject->percentage >= 80 ? 'success' : ($subject->percentage >= 60 ? 'warning' : 'danger') }}">
                                        {{ number_format($subject->obtained_marks, 1) }}
                                    </strong>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress-bar-custom me-2" style="width: 60px;">
                                            <div class="progress-fill bg-{{ $subject->status_color }}" 
                                                 style="width: {{ $subject->percentage }}%"></div>
                                        </div>
                                        <span class="fw-bold">{{ number_format($subject->percentage, 1) }}%</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="grade-badge grade-{{ substr($subject->grade, 0, 1) }}">
                                        {{ $subject->grade }}
                                    </span>
                                </td>
                                <td>
                                    @if($subject->remarks)
                                        <small class="text-muted">{{ Str::limit($subject->remarks, 20) }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-book fa-3x text-muted mb-3"></i>
                    <h6 class="text-muted">No subjects found</h6>
                </div>
            @endif
        </div>

        <!-- Attendance Section -->
        <div class="attendance-section mx-4">
            <h6 class="text-warning mb-3">
                <i class="fas fa-calendar-check me-2"></i>Attendance Record
            </h6>
            <div class="row">
                <div class="col-md-6">
                    <div class="text-center">
                        <div class="h3 text-{{ $reportCard->attendance_percentage >= 75 ? 'success' : 'warning' }} mb-0">
                            {{ number_format($reportCard->attendance_percentage, 1) }}%
                        </div>
                        <small class="text-muted">Overall Attendance</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar bg-{{ $reportCard->attendance_percentage >= 75 ? 'success' : 'warning' }}" 
                             style="width: {{ $reportCard->attendance_percentage }}%">
                            {{ number_format($reportCard->attendance_percentage, 1) }}%
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Remarks Section -->
        @if($reportCard->remarks)
            <div class="remarks-section mx-4">
                <h6 class="text-primary mb-3">
                    <i class="fas fa-comment me-2"></i>General Remarks
                </h6>
                <p class="mb-0">{{ $reportCard->remarks }}</p>
            </div>
        @endif

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="row">
                <div class="col-md-4">
                    <div class="text-center">
                        <p class="mb-1"><strong>Class Teacher</strong></p>
                        <div class="signature-box"></div>
                        <small class="text-muted">Signature & Date</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <p class="mb-1"><strong>Principal</strong></p>
                        <div class="signature-box"></div>
                        <small class="text-muted">Signature & Date</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <p class="mb-1"><strong>Parent/Guardian</strong></p>
                        <div class="signature-box"></div>
                        <small class="text-muted">Signature & Date</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p class="mb-0">
                <i class="fas fa-graduation-cap me-2"></i>
                EduTrace School - Academic Excellence Through Technology
            </p>
            <small class="text-muted">
                Generated on {{ now()->format('F d, Y \a\t H:i') }} | 
                Report Card ID: #{{ $reportCard->id }}
            </small>
        </div>
    </div>

    <script>
        // Auto-print when page loads
        window.onload = function() {
            // Uncomment the line below to auto-print
            // window.print();
        };
    </script>
</body>
</html>
