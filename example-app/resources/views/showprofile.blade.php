<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Profile Card</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
          integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
          crossorigin="anonymous">
</head>
<body class="bg-light">

<div class="container vh-100 d-flex justify-content-center align-items-center">
    @isset($msg)
    <div class="card shadow-sm" style="width: 18rem;">
        <img src="{{ asset('upload/' . $msg->Image) }}" 
             class="card-img-top" 
             alt="{{ $msg->Name }}" 
             style="height: 200px; object-fit: cover;">

        <div class="card-body text-center">
            <h5 class="card-title">{{ $msg->Name }}</h5>
            <p class="card-text text-left">
                <strong>ID:</strong> {{ $msg->Id }} <br>
                <strong>Phone:</strong> {{ $msg->Phone }} <br>
                <strong>Email:</strong> {{ $msg->Email }}
            </p>

            <div class="d-flex justify-content-between">
                <a href="{{ url('edit/' . $msg->Id) }}" class="btn btn-primary btn-sm">Edit</a>

                <form action="{{ url('delete/' . $msg->Id) }}" method="POST" 
                      onsubmit="return confirm('Are you sure you want to delete this user?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </div>
        </div>
    </div>
    @endisset
</div>

</body>
</html>
