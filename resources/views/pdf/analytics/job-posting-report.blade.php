<!DOCTYPE html>
<html lang="en">
<head>
    <title>Export PDF</title>

    <style>
        table, th, td {
           border: 1px solid;
        }
    </style>
</head>
<body>
    <div>    
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Publish Date</th>
                    <th>Vacancy</th>
                    <th>Viewer</th>
                    <th>Apply</th>
                    <th>Application Ratio</th>
                    <th>Duration</th>
                    
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $key => $item)
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td>{{ date('Y-m-d', strtotime($item->publish_date)) }}</td>
                        <td>
                            <span>{{ $item->vacancy_name }}</span><br>
                            <span style="font-size: small">{{ $item->job_func_desc }}</span>
                        </td>
                        <td>{{ $item->total_view }}</td>
                        <td>{{ $item->total_apply }}</td>
                        <td>{{ ($item->application_ratio ? (int) $item->application_ratio : '0') . '%' }}</td>
                        <td>{{ $item->duration . ' day(s)' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>