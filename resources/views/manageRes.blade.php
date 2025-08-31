<!doctype html>
<html lang="en">
  <head>
    <title>Manage Residents</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <style>
      body {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100vh;
        background-color: #f8f9fa;
      }
      .container {
        background-color: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      }
      table {
        width: 100%;
        margin-top: 20px;
      }
      th, td {
        text-align: center;
        padding: 10px;
      }
      th {
        background-color: #343a40;
        color: white;
      }
      td {
        background-color: #f8f9fa;
      }
    </style>
  </head>
  <body>
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
    
    <div class="container">
      <h3 class="text-center"><strong>Manage Residents</strong></h3>

      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Contact</th>
            <th>Address</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($residents as $resident)
          <tr>
            <td>{{ $resident->name }}</td>
            <td>{{ $resident->email }}</td>
            <td>{{ $resident->contact }}</td>
            <td>{{ $resident->address }}</td>
            <td>
              <form action="{{ route('delete-res', $resident) }}" method="POST">
                <button type="submit" class="btn-sm btn-danger">Delete</button>
                @csrf
              </form>
              <a href="{{ route('edit-res', $resident->id) }}" class="btn btn-primary mt-2">Edit</a>
            </td>
            {{-- <td>
              <a href="{{ route('edit-patient', $patient->id) }}" class="btn btn-primary">Edit</a>
            </td> --}}
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>
