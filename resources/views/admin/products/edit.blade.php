@extends('layouts.admin')

@section('content')

<div class="py-2">
    <form action="{{url('products/update/' .$product->id)}}" method="post">
        @csrf
        @method('patch')

        <div class="mb-3">
            <label for="nameFormControlInput" class="form-label">اسم المنتج</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="اسم المنتج" value="{{$product->name}}">
        </div>

        <div class="mb-3">
            <label for="quantityFormControlInput" class="form-label">كمية المنتج</label>
            <input type="number" class="form-control text-start" id="quantity" name="quantity" placeholder="الكمية" value="{{$product->quantity}}">
        </div>

        <div class="mb-3">
            <label for="priceFormControlInput" class="form-label">سعر المنتج</label>
            <input type="number" class="form-control text-start" id="price" name="price" placeholder="سعر المنتج" value="{{$product->price}}">
        </div>

        <div class="mb-3">
            <label for="descriptionFormControlTextarea" class="form-label">وصف المنتج</label>
              <textarea class="form-control" name="description" id="description" rows="3">{{$product->description}}</textarea>
        <div class="mb-3">
              <label for="descriptionFormControlTextarea" class="form-label">اختر الصنف</label>

              <select  class="form-control" name="category" id ="category">
                <option value="{{$category_name->id}}"> {{$category_name->name}}</option>
                {{-- 
           <option value="{{$categories[$product->category_id-1]->id}}">
           {{$categories[$product->category_id-1]->name}}
            </option>
             --}}
                  @foreach ($categories as $category )
                <option value="{{$category->id}}"> {{$category->name}}</option>
                @endforeach

            </select>

        </div>
     <div class="mb-3">
        <input type="submit"value=" تعديل المنتج " class="btn btn-primary">

     </div>


    </form>
</div>

@endsection
