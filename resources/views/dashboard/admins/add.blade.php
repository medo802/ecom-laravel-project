@extends("dashboard.layout.main")

@section("content")




<form class="row g-3" action="{{route('admin.store')}}" method="post" >

   @csrf

  <div class="col-md-4">



        @error("name")

    <p style="color: red"> {{$message}}</p>
    @enderror


    <label for="validationDefault01" class="form-label"> name</label>
    <input type="text" class="form-control" id="validationDefault01" value="{{old("name")}}" name="name"  >

  </div>





  <div class="col-md-4">


       @error("email")

    <p style="color: red"> {{$message}}</p>
    @enderror


    <label for="validationDefaultUsername" class="form-label">Email</label>
    <div class="input-group">
      <span class="input-group-text" id="inputGroupPrepend2">@</span>
      <input type="text" class="form-control" id="validationDefaultUsername"  aria-describedby="inputGroupPrepend2" name="email" value="{{old("email")}}">
    </div>


  </div>
  <div class="col-md-3">


       @error("password")

    <p style="color: red"> {{$message}}</p>
    @enderror


    <label for="validationDefault03" class="form-label">Password</label>
    <input type="text" class="form-control" id="validationDefault03" name="password" value='{{old('password')}}'>
  </div>



    <div class="col-md-3 ">

           @error("gender")

    <p style="color: red"> {{$message}}</p>
    @enderror
    <label for="validationDefault04" class="form-label">gender</label>
    <select class="form-control" name="gender" id="validationDefault04" >
      <option @selected(old("gender") == "male") value="male">male</option>
      <option value="female" @selected(old("gender") == "female")>female</option>
    </select>



    <h6>permisstion</h6>

   @error("permisstion")

    <p style="color: red"> {{$message}}</p>
    @enderror


    @foreach (config("per.permisstion") as $key => $value )
    <div class="mb-1 form-check">

    <input


    <?php

  if(gettype(old("permisstion")) == "array"){

    if (in_array($value , old("permisstion"))) {

        echo "checked" ;
    }

  }

?>

    type="checkbox" name="permisstion[]" id="" class="form-check-input" id="exampleCheck1" value="{{$value}}">
    <label class="form-check-lable" for="exampleCheck1">{{$key}}</label>
    <br>
   </div>
    @endforeach



  </div>










  <div class="col-12 mt-3">
    <button class="btn btn-primary" type="submit">Add User</button>
  </div>
</form>

@endsection
