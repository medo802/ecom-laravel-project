@extends("dashboard.layout.main")



@section("content")





<div class="container-fluid page-body-wrapper full-page-wrapper ">



<table class="table w-100">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">name</th>
      <th scope="col">email</th>
      <th scope="col">phone</th>
      <th scope="col">subject</th>
      <th scope="col">message</th>
      <th scope="col">  status </th>

      <th>  delete </th>
    </tr>
  </thead>
  <tbody>

  @foreach ($messages as $key => $value )



    <tr>
      <td scope="col">{{++$key}}</td>
      <td scope="col">{{$value->name}}</td>
      <td scope="col">{{$value->email}}</td>
      <td scope="col">{{$value->phone}}</td>
      <td scope="col">{{$value->subject}}</td>
      <td scope="col" >  @include("dashboard.messages.model") </td>
      <td scope="col" class="td"> {{ ($value->status == 0 ) ? "unread" : "read" }} </td>
      <td>
        <a href="delete_ms/{{$value->id}}" class="btn btn-danger" >delete</a>
      </td>
    </tr>



  @endforeach



  </tbody>
</table>


</div>












<!-- ================================ -->








@endsection





