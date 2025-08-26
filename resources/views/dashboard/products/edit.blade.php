@extends("dashboard.layout.main")

@section("content")




<form class="row g-3" action="{{route('product.update' , $product->id)}}" method="post" enctype="multipart/form-data" >

   @csrf
   @method("PUT")

  <div class="col-md-12">




    <label for="validationDefault01" class="form-label"> name</label>
    <input type="text" class="form-control" id="validationDefault01" value="{{$product->name}}" name="name"  >

  </div>





  <div class="col-md-12">




    <label for="validationDefaultUsername" class="form-label">price</label>
    <div class="input-group">
      <input type="text" class="form-control" id="validationDefaultUsername"  aria-describedby="inputGroupPrepend2" name="price" value="{{$product->price}}">
    </div>


  </div>



  <div class="col-md-12">




    <label for="validationDefaultUsername" class="form-label">sale</label>
    <div class="input-group">
      <input type="text" class="form-control" id="validationDefaultUsername"  aria-describedby="inputGroupPrepend2" name="sale" value="{{$product->sale}}">
    </div>


  </div>



    <div class="col-md-12">




    <label for="validationDefaultUsername" class="form-label">count</label>
    <div class="input-group">
      <input type="text" class="form-control" id="validationDefaultUsername"  aria-describedby="inputGroupPrepend2" name="count" value="{{$product->count}}">
    </div>


  </div>




      <div class="col-md-12">




    <label for="validationDefaultUsername" class="form-label">image</label>
    <div class="input-group">
      <input type="file" class="form-control" id="validationDefaultUsername"  aria-describedby="inputGroupPrepend2" name="img[]" multiple>
    </div>


  </div>







  <div class="col-12 mt-3">
    <button class="btn btn-primary" type="submit">update User</button>
  </div>
</form>

@endsection
