@extends("dashboard.layout.main")



@section("content")



<a href="{{route('user.create')}}" class="btn btn-primary">Add User  </a>








<div class="container-fluid page-body-wrapper full-page-wrapper ">



<table class="table w-100">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">name</th>
      <th scope="col">email</th>
      <th scope="col">created_at</th>
      <th> Edit / delete </th>
    </tr>
  </thead>
  <tbody>


   @foreach ($users as $key => $value )


      <tr>
      <td scope="col">{{++$key}}</td>
      <td scope="col">{{$value->name}}</td>
      <td scope="col">{{$value->email}}</td>
      <td scope="col">{{$value->created_at}}</td>
      <td>
        <a href="{{route('user.edit' , $value->id)}}" class="btn btn-primary" >edit</a>
        <form action="{{route('user.destroy' , $value->id)}}" method="post">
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
