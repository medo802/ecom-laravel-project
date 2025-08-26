@extends("dashboard.layout.main")

@section("content")




<form class="row g-3" action="{{route('admin.update' , $admin->id)}}" method="post" >

   @csrf
   @method("PUT")

  <div class="col-md-12">




    <label for="validationDefault01" class="form-label"> name</label>
    <input type="text" class="form-control" id="validationDefault01" value="{{$admin->name}}" name="name"  >

  </div>





  <div class="col-md-12">




    <label for="validationDefaultUsername" class="form-label">Email</label>
    <div class="input-group">
      <span class="input-group-text" id="inputGroupPrepend2">@</span>
      <input type="text" class="form-control" id="validationDefaultUsername"  aria-describedby="inputGroupPrepend2" name="email" value="{{$admin->email}}">
    </div>


  </div>





    <div class="col-md-12 ">

    <label for="validationDefault04" class="form-label">gender</label>
    <select class="form-control" name="gender" id="validationDefault04" >
      <option @selected($admin->gender == "male") value="male">male</option>
      <option value="female" @selected($admin->gender == "female")>female</option>
    </select>



    <h6>permisstion</h6>

   @error("permisstion")

    <p style="color: red"> {{$message}}</p>
    @enderror


    @foreach (config("per.permisstion") as $key => $value )
    <div class="mb-1 form-check">

    <input


    <?php

  if(gettype($admin['permisstion']) == "array"){

    if (in_array($value , $admin['permisstion'])) {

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
    <button class="btn btn-primary" type="submit">update User</button>
  </div>
</form>

@endsection
