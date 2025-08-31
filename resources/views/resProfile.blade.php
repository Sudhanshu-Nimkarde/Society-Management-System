<!doctype html>
<html lang="en">
  <head>
    <title>Profile</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <style>
      .sidebar {
        height: 100vh;
        position: fixed;
        top: 56px; /* Height of the navbar */
        left: 0;
        width: 200px;
        background-color: #343a40;
        padding-top: 20px;
      }
      .sidebar a {
        color: white;
        padding: 15px;
        text-decoration: none;
        display: block;
      }
      .sidebar a:hover {
        background-color: #575d63;
      }
      .content {
        margin-left: 220px;
        padding: 20px;
      }
      .profile-info {
        text-align: center;
        margin-top: 20px;
      }
    </style>
  </head>
  <body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container-fluid">
              <a class="navbar-brand" href="#">Society Management</a>
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                  <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="#">Home</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="#">Link</a>
                  </li>
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                      Dropdown
                    </a>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="#">Action</a></li>
                      <li><a class="dropdown-item" href="#">Another action</a></li>
                      <li><hr class="dropdown-divider"></li>
                      <li><a class="dropdown-item" href="#">Something else here</a></li>
                    </ul>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link disabled" aria-disabled="true">Disabled</a>
                  </li>
                  @if(Auth::user()->role == 'admin')
                    <a href="{{ route('admin-dash') }}" class="btn btn-outline-primary me-2" type="submit">Admin</a>
                  @elseif(Auth::user()->role == 'staff')
                    <a href="" class="btn btn-outline-primary me-2" type="submit">Staff</a>
                  @else
                    <a href="{{ route('res-profile') }}" class="btn btn-outline-primary me-2" type="submit">Account</a>
                  @endif
              
                </ul>
                
              </div>
            </div>
          </nav>
    </header>

    <div class="sidebar">
      <a href="#">Dashboard</a>
      <a href="{{ route('res-profile') }}">Profile</a>
      <a href="{{ route('res-complaint') }}">Register Complaint</a>
      <a href="{{ route('my-complaint') }}">My Complaints</a>
      <a href="{{ route('logout') }}">Logout</a>
    </div>

    <section class="content">
      <div class="profile-info">
        
      </div>
      <h2>Resident Profile</h2>

      <div class="container">
          <p><strong>Name: </strong>{{ $resident->name }}</p>
          <p><strong>Email: </strong>{{ $resident->email }}</p>
          <p><strong>Contact: </strong>{{ $resident->contact }}</p>
          <p><strong>Address: </strong>{{ $resident->address }}</p>
      </div>
    </section>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>
