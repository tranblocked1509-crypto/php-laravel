
<h2>Danh sách sản phẩm</h2>

<a href="{{ route('products.create') }}">Thêm sản phẩm</a>

<table>
<tr>
    <th>ID</th>
    <th>Tên</th>
    <th>Danh mục</th>
    <th>Giá</th>
    <th>Hành động</th>
</tr>

@foreach($products as $p)
<tr>
    <td>{{ $p->id }}</td>
    <td>{{ $p->name }}</td>
    <td>{{ $p->category->name }}</td>
    <td>{{ $p->price }}</td>
    <td>
        <a href="{{ route('products.edit',$p->id) }}">Sửa</a>

        <form action="{{ route('products.destroy',$p->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button>Xóa</button>
        </form>
    </td>
</tr>
@endforeach

</table>