@extends('layouts.admin')

@section('content')

<div class="py-2">
    <form action="{{url('categories/update/'.$category->id)}}" method="post">
        @csrf
        @method('patch')

        <div class="mb-3">
            <label for="nameFormControlInput" class="form-label">اسم الصنف</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="اسم المنتج" value="{{$category->name}}">
        </div>

     <div class="mb-3">
        <input type="submit"value=" اضافة الصنف" class="btn btn-primary">

     </div>


    </form>
</div>

@endsection
