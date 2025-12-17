<!DOCTYPE html>
<html>
<head>
    <title>Employees Table</title>

    <link rel="stylesheet"
        href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet"
        href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
</head>

<body>
<div class="container mt-4">

    <a href="{{ route('export.excel') }}" class="btn btn-success mb-3">Download Excel</a>

    <table id="employeeTable" class="display nowrap" style="width:100%">
        <thead>
        <tr>
            <th>Name</th>
            <th>Position</th>
            <th>Office</th>
            <th>Age</th>
            <th>Start date</th>
            <th>Salary</th>
        </tr>
        </thead>
        <tbody>
        @foreach($employees as $emp)
            <tr>
                <td>{{ $emp->name }}</td>
                <td>{{ $emp->position }}</td>
                <td>{{ $emp->office }}</td>
                <td>{{ $emp->age }}</td>
                <td>{{ $emp->start_date }}</td>
                <td>{{ $emp->salary }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<script>
$(document).ready(function () {
    $('#employeeTable').DataTable({
        pageLength: 14,   // show exactly 14 entries
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'print']
    });
});
</script>
</body>
</html>
