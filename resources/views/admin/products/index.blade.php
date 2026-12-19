@extends('layouts.admin')
@section('content')
    <div class="py-5">
        <a href="{{route('admin.products.create')}}" class="btn btn-primary mb-3">اضافة منتج جديد</a>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">اسم المنتج</th>
                    <th scope="col">الصنف</th>
                    <th scope="col">السعر</th>
                    <th scope="col">الكمية</th>
                    <th scope="col">الوصف</th>
                    <th scope="col">الاحداث</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product )
                <tr>
                    <th scope="row">{{$product->id}}</th>
                    <td>{{ $product->name}}</td>
                    <td>{{$product->category->name ??'-'}}</td>
                    <td>{{$product->price}}</td>
                    <td>{{$product->quantity}}</td>
                    <td>{{$product->description}}</td>
                    <td>
                        <form action="{{route('admin.products.destroy', $product->id)}}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('تأكيد الحذف')">حذف</button>
                        </form>
                        <a href="{{route('admin.products.edit', $product->id)}}" class="btn btn-primary">تعديل</a>
                    </td>
                </tr>

                @endforeach
            </tbody>
        </table>
    </div>
@endsection
