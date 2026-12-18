@extends('layouts.admin')
@section('content')
<div class="py-5">
<div style="width: 100%; text-align: right; margin-bottom: 10px;">
    <a href="{{url('/categories/create')}}" class="btn btn-secondary">
        أضف صنف جديد
    </a>
</div>
     <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">اسم الصنف</th>

                <th scope="col">الاحداث</th>

            </tr>
        </thead>
        <tbody>
            <tr>
                @foreach ($categories as $category )

             
                <th scope="row">1</th>
                <td>{{$category->name}}</td>

                  <td>
                  <a href="{{ url('categories/delete/'.$category->id) }}" class="btn btn-danger"> حذف </a>

                  <a href="{{ url('categories/edit/'.$category->id) }}" class="btn btn-info"> تعديل </a>

                    </td>
            </tr>
            @endforeach

        </tbody>
    </table>
</div>

@endsection
