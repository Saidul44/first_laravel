
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Customer List</h4>
        </div>

        <div class="card-body">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    
                    @php
                        $count = 0;
                    @endphp

                    @foreach ($customers as $customer)
                        <tr>
                            <td>{{ ++$count }}</td>
                            <td>{{ $customer->name }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td>Dhaka</td>
                            <td>
                                <a href="/customers/{{ $customer->id }}/edit" class="btn btn-sm btn-primary">Edit</a>
                                <a href="/customers/{{ $customer->id }}/delete" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>

                    @endforeach
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
