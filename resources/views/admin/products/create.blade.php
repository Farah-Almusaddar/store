@extends('layouts.admin')

@section('content')

<div class="py-2">
    <form action="{{url('products/store')}}" method="post">

        <div class="mb-3">
            <label for="nameFormControlInput" class="form-label">اسم المنتج</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="اسم المنتج">
        </div>

        <div class="mb-3">
            <label for="quantityFormControlInput" class="form-label">كمية المنتج</label>
            <input type="number" class="form-control text-start" id="quantity" name="quantity" placeholder="الكمية">
        </div>

        <div class="mb-3">
            <label for="priceFormControlInput" class="form-label">سعر المنتج</label>
            <input type="number" class="form-control text-start" id="price" name="price" placeholder="سعر المنتج">
        </div>

        <div class="mb-3">
            <label for="descriptionFormControlTextarea" class="form-label">وصف المنتج</label>
            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
        </div>
        <div class="mb-3">
              <label for="descriptionFormControlTextarea" class="form-label">اختر الصنف</label>
            <select  class="form-control" name="category_id" id ="category">
                 @foreach ($categories as $category)
            <option value="{{$category->id}}">{{$category->name}}</option>
        @endforeach

            </select>

        </div>
     <div class="mb-3">
        <input type="submit"value=" اضافة المنتج" class="btn btn-primary">

     </div>


    </form>
</div>

@endsection
