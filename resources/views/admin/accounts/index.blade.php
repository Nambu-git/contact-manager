@extends('layouts.admin_base')
@section('title', '管理画面TOP')
@section('content')
<p class="headerLink">TOP > アカウント一覧</p>
<div class="adminTableArea">
    <div class="contentHead">
        <h2 class="contentTitle">アカウント一覧</h2>
        <a href="{{ route('admin.accounts.create') }}" class="createBtn">+ 新規作成</a>
    </div>
    <div class="tableScroll">
        <table class="table">
            <thead class="tableThead">
                <tr>
                    <th scope="col">編集</th>
                    <th scope="col">削除</th>
                    <th scope="col">名前</th>
                    <th scope="col">メールアドレス</th>
                    <th scope="col">電話番号</th>
                    <th scope="col">都道府県</th>
                    <th scope="col">市町村</th>
                    <th scope="col">番地・アパート名</th>
                </tr>
            </thead>
            <tbody class="tableTbody">
                @foreach($users as $user)
                <tr>
                    <td><a href="{{ route('admin.accounts.edit', $user->id) }}" class="tableCreateLink">編集</a></td>

                    <td>
                        <form action="{{ route('admin.accounts.delete', $user->id) }}"
                            method="POST"
                            onsubmit="return confirm('削除してよろしいですか？');">
                            @csrf
                            <button type="submit" class="deleteBtn">
                                削除
                            </button>
                        </form>
                    </td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>{{ $user->prefecture }}</td>
                    <td>{{ $user->city }}</td>
                    <td>{{ $user->address }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="paginationArea">
        {{ $users->links() }}
    </div>
</div>
@endsection