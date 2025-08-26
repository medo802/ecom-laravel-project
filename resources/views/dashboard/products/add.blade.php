@extends("dashboard.layout.main")

@section("content")




<form class="row g-3" action="{{route('product.store')}}" method="post" enctype="multipart/form-data">

   @csrf

  <div class="col-md-4">



        @error("name")

    <p style="color: red"> {{$message}}</p>
    @enderror


    <label for="validationDefault01" class="form-label"> name</label>
    <input type="text" class="form-control" id="validationDefault01" value="{{old("name")}}" name="name"  >

  </div>





  <div class="col-md-4">


       @error("price")

    <p style="color: red"> {{$message}}</p>
    @enderror


    <label for="validationDefaultUsername" class="form-label">price</label>
    <div class="input-group">
      <input type="text" class="form-control" id="validationDefaultUsername"  aria-describedby="inputGroupPrepend2" name="price" value="{{old("price")}}">
    </div>


  </div>


  <div class="col-md-3">


       @error("sale")

    <p style="color: red"> {{$message}}</p>
    @enderror


    <label for="validationDefault03" class="form-label">sale</label>
    <input type="text" class="form-control" id="validationDefault03" name="sale" value='{{old('sale')}}'>
  </div>




  <div class="col-md-3">


       @error("count")

    <p style="color: red"> {{$message}}</p>
    @enderror


    <label for="validationDefault03" class="form-label">count</label>
    <input type="text" class="form-control" id="validationDefault03" name="count" value='{{old('count')}}'>
  </div>







<div class="col-md-3">
   @error("img")
      <p style="color: red"> {{$message}}</p>
   @enderror

    @error("img.*")
      <p style="color: red"> {{$message}}</p>
   @enderror

   <label for="validationDefault03" class="form-label">img</label>
   <input type="file" class="form-control" id="validationDefault03" name="img[]" multiple >
</div>






  <div class="col-12 mt-3">
    <button class="btn btn-primary" type="submit">Add product </button>
  </div>
</form>

@endsection
