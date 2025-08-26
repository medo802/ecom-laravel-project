@extends("dashboard.layout.main")


@section("content")

<a href="{{route('product.create')}}" class="btn btn-primary"> Add Product </a>








<div class="container-fluid page-body-wrapper full-page-wrapper ">



<table class="table w-100">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">name</th>
      <th scope="col">price</th>
      <th scope="col">sale</th>
      <th scope="col">count</th>
      <th scope="col">image</th>

      <th> Edit / delete </th>
    </tr>
  </thead>
  <tbody>


   @foreach ($products as $key => $value )


   <tr>
       <td scope="col">{{$value["id"]}}</td>
      <td scope="col">{{$value["name"]}}</td>
      <td scope="col">{{$value["price"]}}$</td>
      <td scope="col">{{$value["sale"]}}%</td>
      <td scope="col">{{$value['count']}}</td>
      <td scope="col">
         @foreach ($value['image'] as  $v )

         <img src="{{asset("storage/images/".$v['img'])}}" alt="" style="width: 90px">

         @endforeach
      </td>


      <td>

          <a href="{{route("product.show" , $value['id'])}}" class="btn btn-primary"> edit </a >

           <form action="{{route('product.destroy' , $value["id"])}}" method="post">
             @csrf
             @method("DELETE")
          <button class="btn btn-danger" >delete</button>

           </form>
        </td>
    </tr>

    @endforeach



  </tbody>
</table>


</div>












<!-- ================================ -->


@endsection
