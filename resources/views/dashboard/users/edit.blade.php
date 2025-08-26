@extends("dashboard.layout.main")

@section("content")




<form class="row g-3" action="{{route('user.update', $user->id)}}" method="post" enctype="multipart/form-data">

   @csrf

   @method("PUT")

  <div class="col-md-4">



        @error("name")

    <p style="color: red"> {{$message}}</p>
    @enderror


    <label for="validationDefault01" class="form-label"> name</label>
    <input type="text" class="form-control" id="validationDefault01" value="{{$user->name}}" name="name"  >

  </div>





  <div class="col-md-4">


       @error("email")

    <p style="color: red"> {{$message}}</p>
    @enderror


    <label for="validationDefaultUsername" class="form-label">email</label>
    <div class="input-group">
      <input type="text" class="form-control" id="validationDefaultUsername"  aria-describedby="inputGroupPrepend2" name="email"  value="{{$user->email}}" >
    </div>


  </div>






  <div class="col-md-3">


       @error("gender")

    <p style="color: red"> {{$message}}</p>
    @enderror


    <label for="validationDefault03" class="form-label">gender</label>
    <select  class="form-control" id="validationDefault03" name="gender" value='{{old('gender')}}'>

        <option value="male">male</option>
        <option value="female">female</option>
    </select>
  </div>














  <div class="col-12 mt-3">
    <button class="btn btn-primary" type="submit">Update  User </button>
  </div>
</form>

@endsection
