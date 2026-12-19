@extends('layouts.admin')
@section('content')
<div class="card shadow p-4">
    <div class="d-flex justify-content-between mb-3">
        <h3>الأصناف</h3>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-success">إضافة صنف جديد</a>
    </div>
    <table class="table">
        <thead><tr><th>#</th><th>اسم الصنف</th><th>الاحداث</th></tr></thead>
        <tbody>
            @foreach($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td>
                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-primary btn-sm">تعديل</a>
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('متأكد؟')">حذف</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection