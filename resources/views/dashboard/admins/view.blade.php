@extends("dashboard.layout.main")


@section("content")

<a href="{{route("admin.create")}}" class="btn btn-primary"> Add User</a>





<div class="container-fluid page-body-wrapper full-page-wrapper ">



<table class="table w-100">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">name</th>
      <th scope="col">email</th>
      <th scope="col">gender</th>
      <th scope="col">permisstion</th>

      <th> Edit / delete </th>
    </tr>
  </thead>
  <tbody>



    @foreach ($admins as $key => $value )


    <tr>
        <td scope="col">{{++$key}}</td>
        <td scope="col">{{$value['name']}}</td>
        <td scope="col">{{$value['email']}}</td>
        <td scope="col">{{$value["gender"]}}</td>
        <td scope="col">

            @foreach ( $value["permisstion"] as $val )
                {{$val . "  "}}
            @endforeach
        </td>
        <td>

            <a href="{{route('admin.show' , $value->id)}}" class="btn btn-primary" >edit</a>


            <!-- Button trigger modal -->
<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#exampleModal{{$value['id']}}">
   Delete
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal{{$value['id']}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Are you sure delete {{$value["name"]}}
      </div>
      <div class="modal-footer">

           <form action="{{route('admin.destroy' , $value->id)}}" method="post">
                @csrf
                @method("DELETE")
                <button  class="btn btn-danger" >delete</button>

            </form>


      </div>
    </div>
  </div>
</div>





        </td>
    </tr>




    @endforeach



  </tbody>
</table>


</div>








@endsection




















