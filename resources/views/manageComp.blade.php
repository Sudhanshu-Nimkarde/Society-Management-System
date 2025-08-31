<!doctype html>
<html lang="en">
  <head>
    <title>Manage Complaints</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  </head>
  <div class="container mt-5">
    <h3 class="text-center">Complaints List</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>ID</th>
                <th>Complaint</th>
                <th>Complaint Type</th>
                <th>Resident Name</th>
                <th>Date</th>
                <th>Description</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($complaints as $complaint)
            <tr>
                <td>{{ $complaint->id }}</td>
                <td>{{ $complaint->complaint }}</td>
                <td>{{ $complaint->complaint_type }}</td>
                <td>{{ $complaint->user->name }}</td>
                <td>{{ $complaint->date }}</td>
                <td>{{ $complaint->description }}</td>
                <td>{{ $complaint->status }}</td>
                <td>
                    @if($complaint->status == 'Pending')
                        <form action="{{ route('change-status', $complaint->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary">Change Status</button>
                        </form>
                    @else
                        <span>Already Solved</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Optional JavaScript -->
<!-- jQuery first, then Popper.js, then Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>