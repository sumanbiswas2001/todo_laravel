<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Form Details Table</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
</head>

<body>
   
@if(session('error'))
    <div style="color: red; background: #ffe6e6; padding: 10px; margin-bottom: 10px;">
        {{ session('error') }}
    </div>
@endif

    <div class="container mt-4">
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @isset($msg)
                    @foreach ($msg as $item)
                        <tr>
                            <td>{{ $item->Id }}</td>
                            <td>{{ $item->Name }}</td>
                            <td>{{ $item->Phone }}</td>
                            <td>{{ $item->Email }}</td>
                            <td>
                                <img src="{{ asset('upload/' . $item->Image) }}" alt="Image" width="80"
                                    height="80">
                            </td>

                            <td>
                                <a href="{{ url('profileshow/' . $item->Id) }}" class="btn btn-outline-primary btn-sm">Show</a>

                            </td>
                        </tr>
                    @endforeach
                @endisset
            </tbody>
        </table>
    </div>
</body>

</html>
