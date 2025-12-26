<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; font-size: 12px; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table, th, td {
            border: 1px solid #777;
        }

        th {
            background: #f1f1f1;
            padding: 5px;
            font-weight: bold;
            background-color: royalblue;
        }

        td { padding: 5px; }
    </style>
</head>

<body>

<h2 style="text-align:center;">Trip Request Report</h2>
<p style="text-align:center;">Generated: {{ now() }}</p>

<table>
<thead>
<tr>
    <th>ID</th>
    <th>Dept</th>
    <th>Date</th>
    <th>Time</th>
    <th>Req</th>
    <th>Out</th>
    <th>Return</th>
    <th>Purpose</th>
    <th>Remark</th>
    <th>Status</th>
</tr>
</thead>

<tbody>
@foreach($tripRequests as $r)
<tr>
    <td>{{ $r->id }}</td>
    <td>{{ $r->department }}</td>
    <td>{{ $r->request_date }}</td>
    <td>{{ $r->request_time }}</td>
    <td>{{ $r->request_in }}</td>
        <td>{{ $r->request_out }}</td>
    <td>{{ $r->purpose }}</td>
    <td>{{ $r->remark }}</td>
    <td>{{ ucfirst($r->status) }}</td>
</tr>
@endforeach
</tbody>

</table>

</body>
</html>
