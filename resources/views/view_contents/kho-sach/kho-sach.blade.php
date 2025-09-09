@extends('layouts.app')

@section('content')
    <div class="body">
        <div class="body-content">
            <div class="container form-container">
                <h3 class="mb-4 mt-4 text-center">Kho sách</h3>
                <form method="GET" action="{{ route('sach.search') }}" id="search-book-form" class="d-flex align-items-center gap-2">
                    <label for="search-type" class="form-label me-2">Tìm theo:</label>
                    <select name="search_type" id="search-type" class="form-select" style="width: 150px;">
                        <option value="ten_sach">Tên sách</option>
                        <option value="ma_sach">Mã sách</option>
                    </select>

                    <input type="text" name="search" placeholder="Nhập từ khóa..." class="form-control" style="width: 300px;">
                    <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                </form>
                <br><br>
                <div class="kho-sach">
                    @foreach ($sachs as $index => $sach)
                        <div class="card mb-4" style="width: 12rem;">
                        <img src="{{ asset($sach->anh) }}" class="card-img-top" alt="Chưa có ảnh" width="" height="250">
                        <div class="card-body">
                            <h6 class="card-title f-size-15px">{{ $sach->ten_sach }}</h6>
                            <p class="card-text"></p>
                            <a href="#" class="btn btn-primary">Bộ truyện</a>
                        </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="container form-container">
                <form method="GET" action="{{ route('sach.search') }}" id="search-book-form" class="d-flex align-items-center gap-2">
                    <label for="search-type" class="form-label me-2">Tìm theo:</label>
                    <select name="search_type" id="search-type" class="form-select" style="width: 150px;">
                        <option value="ten_sach">Tên sách</option>
                        <option value="ma_sach">Mã sách</option>
                    </select>

                    <input type="text" name="search" placeholder="Nhập từ khóa..." class="form-control" style="width: 300px;">
                    <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                </form>
                <br>
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">STT</th>
                            <th scope="col">Mã Sách</th>
                            <th scope="col">Tên Sách</th>
                            <th scope="col">Ảnh</th>
                            <th scope="col">Tác Giả</th>
                            <th scope="col">NXB</th>
                            <th scope="col">Giá tiền</th>
                            <th scope="col">Số lượng</th>
                            <th scope="col">Đã mượn</th>
                            <th scope="col">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sachs as $index => $sach)
                        <tr id="sachRow{{ $sach->id }}">
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $sach->ma_sach }}</td>
                            <td>{{ $sach->ten_sach }}</td>
                            <td>
                                <img src="{{ asset($sach->anh) }}" alt="Ảnh sách" width="80" height="100" style="object-fit: cover;">
                            </td>
                            <td>{{ $sach->tac_gia }}</td>
                            <td>{{ $sach->nha_xuat_ban }}</td>
                            <td>{{ $sach->gia_tien }}đ</td>
                            <td>{{ $sach->so_luong }}</td>
                            <td>{{ $sach->da_muon }}</td>
                            <td>
                                <button class="btn btn-sm" onclick="editSach('{{ $sach->id }}')">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                        <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                        <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                                    </svg>
                                </button>
                                <button class="btn btn-sm" onclick="deleteSach('{{ $sach->id }}', '{{ $sach->ten_sach }}')">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                                        <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5"/>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        
    </script>
@endsection
