@extends('layouts.giao_dien')

@section('title', 'Quan ly san pham')

@section('sidebar')
    <div class="card">
        <div class="card-hd">Danh muc</div>
        <div class="card-bd">
            <ul>
                <li><a href="{{ route('sanpham.index') }}">Tat ca</a></li>
                @foreach ($danhMuc as $dm)
                    <li>
                        @if ((int)$categoryId === $dm->id)
                            <strong>{{ $dm->name }}</strong>
                        @else
                            <a href="{{ route('sanpham.index', ['category_id' => $dm->id]) }}">{{ $dm->name }}</a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection

@section('content')
    <div class="actions" style="justify-content: space-between;">
        <h3 style="margin:0;">San pham</h3>
        <a class="btn" href="{{ route('sanpham.index') }}">Lam moi</a>
    </div>

    @if ($dangSua)
        <div class="card" style="margin-top: 12px;">
            <div class="card-hd">Sua san pham</div>
            <div class="card-bd">
                <form method="POST" action="{{ route('sanpham.update', $dangSua) }}">
                    @csrf
                    @method('PUT')
                    <div class="field">
                        <label>Ten san pham</label>
                        <input type="text" name="name" value="{{ old('name', $dangSua->name ?? '') }}" required>
                    </div>
                    <div class="field">
                        <label>Danh muc</label>
                        <select name="category_id" required>
                            <option value="">-- Chon --</option>
                            @foreach ($danhMuc as $dm)
                                <option value="{{ $dm->id }}"
                                    @selected((int)old('category_id', $dangSua->category_id ?? 0) === $dm->id)>
                                    {{ $dm->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="actions">
                        <button class="btn btn-primary" type="submit">Cap nhat</button>
                        <a class="btn" href="{{ route('sanpham.index') }}">Huy</a>
                    </div>
                </form>
            </div>
        </div>
    @else
        <div class="card" style="margin-top: 12px;">
            <div class="card-hd">Them san pham</div>
            <div class="card-bd">
                <form method="POST" action="{{ route('sanpham.store') }}">
                    @csrf
                    <div class="field">
                        <label>Ten san pham</label>
                        <input type="text" name="name" value="{{ old('name') }}" required>
                    </div>
                    <div class="field">
                        <label>Danh muc</label>
                        <select name="category_id" required>
                            <option value="">-- Chon --</option>
                            @foreach ($danhMuc as $dm)
                                <option value="{{ $dm->id }}" @selected((int)old('category_id') === $dm->id)>{{ $dm->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-primary" type="submit">Them</button>
                </form>
            </div>
        </div>
    @endif

    <div class="card" style="margin-top: 12px;">
        <div class="card-hd">Danh sach</div>
        <div class="card-bd" style="padding:0;">
            <table>
                <thead>
                    <tr>
                        <th>Ten</th>
                        <th>Danh muc</th>
                        <th>Thao tac</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sanPham as $sp)
                        <tr>
                            <td>{{ $sp->name }}</td>
                            <td>{{ $sp->category?->name }}</td>
                            <td>
                                <a href="{{ route('sanpham.index', ['edit' => $sp->id] + request()->query()) }}">Sua</a>
                                <span class="muted"> | </span>
                                <form style="display:inline;" method="POST" action="{{ route('sanpham.destroy', $sp) }}"
                                      onsubmit="return confirm('Xoa san pham nay?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn" type="submit" style="padding:6px 10px;">Xoa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="padding:12px;">Chua co san pham.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top: 10px;">
        {{ $sanPham->links('pagination::simple-default') }}
    </div>
@endsection

