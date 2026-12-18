
@extends('layouts.admin')
@section('content')
<div class="py-5">
     <div style="width: 100%; text-align: right; margin-bottom: 10px;">
    <a href="{{route('product_create')}}" class="btn btn-secondary">
        أضف المنتج
    </a>
</div>
     <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">اسم المنتج</th>
                <th scope="col">الصنف</th>
                <th scope="col">السعر</th>
                <th scope="col">الكمية</th>
                <th scope="col">الاحداث</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product )
            <tr>
                <th scope="row">{{$product->id}}</th>
                <td>{{$product->name}}</td>
                 {{-- <td>{{$product->category_id}}</td> --}}
                <td>{{$product->category->name}}</td>
                <td>{{$product->price}}</td>
                <td>{{$product->quantity}}</td>
                <td>
                    <a href="{{ url('products/delete/'.$product->id)}}" class="btn btn-danger"> حذف </a>
                    <a href="{{url('products/edit/'.$product->id)}}" class="btn btn-info"> تعديل</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{$products->links()}}
</div>
@endsection
