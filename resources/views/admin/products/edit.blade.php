@extends('layouts.admin')
@section('content')
<div class="py-3">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow p-4">
                <h3 class="text-center mb-4">تعديل منتج</h3>

                   <form action="{{route('admin.products.update', $product->id)}}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">اسم المنتج</label>
                    <input type="text" name="name" class="form-control" value="{{$product->name}}">
                </div>

                <div class="mb-3">
                     <label class="form-label"> الصنف</label>
                      <select name="category_id" class="form-control">
                        @foreach ($categories as $category )
                        <option value="{{$category->id}}" {{$product->category_id == $category->id ? 'selected':''}}>{{$category->name}}</option>
                        @endforeach
                      </select>
                </div>

                <div class="mb-3">
                     <label class="form-label"> السعر</label>
                      <input type="text" name="price" class="form-control" value="{{$product->price}}">
                </div>

                <div class="mb-3">
                     <label class="form-label"> الكمية</label>
                      <input type="text" name="quantity" class="form-control" value="{{$product->quantity}}">
                </div>

                <div class="mb-3">
                     <label class="form-label"> الوصف</label>
                      <textarea name="description" class="form-control" rows="3">{{$product->description}}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">تحديث</button>
                <a href="{{route('admin.products.index')}}" class="btn btn-secondary">رجوع</a>
            </div>
            </form>
            </div>
        </div>
    </div>
</div>
@endsection
