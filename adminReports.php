<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (!isset($_SESSION["id"]) || $_SESSION["role"] !== "admin") {
    header("Location: index.php");
    exit();
}

require_once "includes/dbh.inc.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports | CCS Sit-in Monitoring System</title>
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
</head>
<body>

<nav>
    <span class="nav-brand">Admin Dashboard</span>
    <ul class="nav-links">
        <li><a href="admin.php">Home</a></li>     
        <li><a href="adminStudent.php">Students</a></li>
        <li><a href="sitin.php">Sit-in</a></li>
        <li><a href="sitinRecord.php">View Sit-in Records</a></li>
        <li><a href="adminReports.php">Sit-in Reports</a></li>
        <li><a href="adminFeedbackReports.php">Feedback Reports</a></li>
        <li><a href="adminLeaderboard.php">Leaderboard</a></li>
        <li><a href="adminReservation.php">Reservation</a></li>
        <li><a href="logout.php">LOG OUT</a></li>
    </ul>
</nav>

<div class="full-width-content">
    <div class="panel-header">📋 Sit-in Reports</div>

    <!-- Filter Panel -->
    <div class="dashboard-panel" style="margin-bottom: 20px;">
        <div class="panel-header">Report Filters</div>
        <div class="panel-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 15px;">
                
                <div class="modal-field">
                    <label class="modal-label">From Date</label>
                    <input type="date" id="fromDate" class="modal-input">
                </div>

                <div class="modal-field">
                    <label class="modal-label">To Date</label>
                    <input type="date" id="toDate" class="modal-input">
                </div>

                <div class="modal-field">
                    <label class="modal-label">Purpose</label>
                    <input type="text" id="filterPurpose" class="modal-input" placeholder="e.g., C Programming">
                </div>

                <div class="modal-field">
                    <label class="modal-label">Lab Number</label>
                    <input type="text" id="filterLab" class="modal-input" placeholder="e.g., 525">
                </div>

                <div class="modal-field">
                    <label class="modal-label">Status</label>
                    <select id="filterStatus" class="modal-select">
                        <option value="">-- All Status --</option>
                        <option value="COMPLETED">Completed</option>
                        <option value="ACTIVE">Active</option>
                        <option value="CANCELLED">Cancelled</option>
                    </select>
                </div>

            </div>

            <div style="display: flex; gap: 10px;">
                <button class="btn-primary" onclick="generateReport()">Generate Report</button>
                <button class="btn-secondary" onclick="exportToCSV()">📥 Export CSV</button>
                <button class="btn-secondary" onclick="exportToExcel()">📥 Export Excel</button>
                <button class="btn-secondary" onclick="exportToPDF()">📥 Export PDF</button>
                <button class="btn-secondary" onclick="clearFilters()">Clear Filters</button>
            </div>
        </div>
    </div>

    <!-- Results Table -->
    <div class="panel-header">Report Results</div>
    <div style="overflow-x: auto;">
        <table class="data-table" id="reportTable">
            <thead>
                <tr>
                    <th>ID Number</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Year</th>
                    <th>Purpose</th>
                    <th>Lab</th>
                    <th>Date</th>
                    <th>Login</th>
                    <th>Logout</th>
                    <th>Duration</th>
                    <th>Points</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="reportBody">
                <tr>
                    <td colspan="12" class="no-data">Click "Generate Report" to view results</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

<script>
    let currentReportData = [];

    function generateReport() {
        const fromDate = document.getElementById('fromDate').value;
        const toDate = document.getElementById('toDate').value;
        const purpose = document.getElementById('filterPurpose').value;
        const lab = document.getElementById('filterLab').value;
        const status = document.getElementById('filterStatus').value;

        const formData = new FormData();
        formData.append('action', 'generate_report');
        if (fromDate) formData.append('from_date', fromDate);
        if (toDate) formData.append('to_date', toDate);
        if (purpose) formData.append('purpose', purpose);
        if (lab) formData.append('lab_number', lab);
        if (status) formData.append('status', status);

        fetch('includes/reportHandler.inc.php', {
            method: 'POST',
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                currentReportData = data.data;
                renderReport(data.data);
            } else {
                alert('Error generating report');
            }
        });
    }

    function renderReport(data) {
        const tbody = document.getElementById('reportBody');
        tbody.innerHTML = '';

        if (data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="12" class="no-data">No results found</td></tr>';
            return;
        }

        data.forEach(row => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${row.id_number}</td>
                <td>${row.name}</td>
                <td>${row.course}</td>
                <td>${row.year}</td>
                <td>${row.purpose}</td>
                <td>${row.lab}</td>
                <td>${row.date}</td>
                <td>${row.time_in}</td>
                <td>${row.time_out}</td>
                <td>${row.duration}</td>
                <td>${row.points}</td>
                <td><span class="status-pill ${row.status.toLowerCase()}">${row.status}</span></td>
            `;
            tbody.appendChild(tr);
        });
    }

    function exportToCSV() {
        if (currentReportData.length === 0) {
            alert('Generate a report first');
            return;
        }

        let csv = 'ID Number,Name,Course,Year,Purpose,Lab,Date,Login,Logout,Duration,Points,Status\n';
        
        currentReportData.forEach(row => {
            csv += `"${row.id_number}","${row.name}","${row.course}",${row.year},"${row.purpose}","${row.lab}","${row.date}","${row.time_in}","${row.time_out}","${row.duration}",${row.points},"${row.status}"\n`;
        });

        const blob = new Blob([csv], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'sit-in-report-' + new Date().toISOString().split('T')[0] + '.csv';
        a.click();
        window.URL.revokeObjectURL(url);
    }

    function exportToExcel() {
        if (currentReportData.length === 0) {
            alert('Generate a report first');
            return;
        }

        const headers = ['ID Number','Name','Course','Year','Purpose','Lab','Date','Login','Logout','Duration','Points','Status'];
        const rows = currentReportData.map(r => [
            r.id_number || '',
            r.name || '',
            r.course || '',
            r.year || '',
            r.purpose || '',
            r.lab || '',
            r.date || '',
            r.time_in || '',
            r.time_out || '',
            r.duration || '',
            (r.points !== undefined ? r.points : ''),
            r.status || ''
        ]);

        const aoa = [headers, ...rows];
        const ws = XLSX.utils.aoa_to_sheet(aoa);
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, 'Report');
        const wbout = XLSX.write(wb, { bookType: 'xlsx', type: 'array' });
        const blob = new Blob([wbout], { type: 'application/octet-stream' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        const dateStr = new Date().toISOString().split('T')[0];
        a.href = url;
        a.download = `sit-in-report-${dateStr}.xlsx`;
        document.body.appendChild(a);
        a.click();
        a.remove();
        window.URL.revokeObjectURL(url);
    }

    function exportToPDF() {
        if (currentReportData.length === 0) {
            alert('Generate a report first');
            return;
        }

        const headers = ['ID Number','Name','Course','Year','Purpose','Lab','Date','Login','Logout','Duration','Points','Status'];
        const rows = currentReportData.map(r => [
            r.id_number || '',
            r.name || '',
            r.course || '',
            r.year || '',
            r.purpose || '',
            r.lab || '',
            r.date || '',
            r.time_in || '',
            r.time_out || '',
            r.duration || '',
            (r.points !== undefined ? r.points : ''),
            r.status || ''
        ]);

        const dateStr = new Date().toISOString().split('T')[0];
        const { jsPDF } = window.jspdf || {};
        if (!jsPDF || !document) {
            alert('PDF library not available');
            return;
        }

        const doc = new jsPDF('l', 'pt', 'a4');
        doc.setFontSize(14);
        doc.text('CCS Sit-in History Report', 40, 40);
        doc.setFontSize(10);
        doc.text('Generated: ' + dateStr, 40, 58);

        doc.autoTable({
            head: [headers],
            body: rows,
            startY: 72,
            styles: { fontSize: 8 },
            headStyles: { fillColor: [33, 150, 243] },
            alternateRowStyles: { fillColor: [245, 245, 245] },
            margin: { left: 20, right: 20 }
        });

        doc.save(`sit-in-report-${dateStr}.pdf`);
    }

    function clearFilters() {
        document.getElementById('fromDate').value = '';
        document.getElementById('toDate').value = '';
        document.getElementById('filterPurpose').value = '';
        document.getElementById('filterLab').value = '';
        document.getElementById('filterStatus').value = '';
        currentReportData = [];
        document.getElementById('reportBody').innerHTML = '<tr><td colspan="12" class="no-data">Click "Generate Report" to view results</td></tr>';
    }
</script>

<?php include 'includes/modals.php'; ?>

<style>
    .btn-secondary {
        background-color: #6c757d;
        color: white;
        padding: 8px 12px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
    }
    .btn-secondary:hover {
        background-color: #5a6268;
    }
</style>

</body>
</html>
