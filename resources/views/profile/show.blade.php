<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-5">
  <div class="card shadow-lg rounded-4">
    <div class="row g-0">
      <div class="col-md-4 text-center bg-light p-4 d-flex flex-column align-items-center justify-content-center">
        <img src="{{ asset($profile->profile_image) }}" alt="Profile Photo" class="rounded-circle mb-3" width="150">
        <h4>{{ $profile->full_name }}</h4>
        <p class="text-muted">{{ $profile->email }}</p>
      </div>
      <div class="col-md-8 p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h3>Your Profile Details</h3>
          <a href="{{ url('profiles') }}" class="btn   btn-warning " >← Back To List</a>
        </div>
        <dl class="row">
          <dt class="col-sm-4">User Name:</dt>
          <dd class="col-sm-8">{{ $profile->user->name }}</dd>   
          <dt class="col-sm-4">Phone:</dt>
          <dd class="col-sm-8">{{ $profile->phone }}</dd>
          <dt class="col-sm-4">Address</dt>
          <dd class="col-sm-8">{{ $profile->address }}</dd>
          <dt class="col-sm-4">Hobbies:</dt>
          <dd class="col-sm-8">{{ $profile->hobbies }}</dd>
          <dt class="col-sm-4">Date of Birth:</dt>
          <dd class="col-sm-8">{{ $profile->date_of_birth }}</dd>
          <dt class="col-sm-4">Bio:</dt>
          <dd class="col-sm-8">{{ $profile->bio }}</dd>
        </dl>
      </div>
    </div>
  </div>
</div>
