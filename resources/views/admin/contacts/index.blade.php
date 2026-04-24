@extends('layouts.admin_base')

@section('title', 'お問い合わせ一覧')

@section('content')
<p class="headerLink">TOP > お問い合わせ一覧</p>
<div class="adminWrap">

    <div class="mainArea">
        <h1 class="contactListTitle">お問い合わせ一覧</h1>
        <div class="tableScroll">
            <table class="contactTable">
                <tr>
                    <th>編集</th>
                    <th>削除</th>
                    <th>ステータス</th>
                    <th>会社名</th>
                    <th>氏名</th>
                    <th>電話番号</th>
                </tr>

                @foreach($contacts as $contact)
                <tr>
                    <td>
                        <a href="{{ route('admin.contacts.edit', $contact->id) }}" class="editBtn">編集</a>
                    </td>
                    <td>
                        <form action="{{ route('admin.contacts.delete', $contact->id) }}" method="POST"
                            onsubmit="return confirm('削除してよろしいですか？');">
                            @csrf
                            <button type="submit" class="deleteBtn">削除</button>
                        </form>
                    </td>
                    <td>{{ $contact->status }}</td>
                    <td>{{ $contact->company }}</td>
                    <td>{{ $contact->name }}</td>
                    <td>{{ $contact->phone }}</td>
                </tr>
                @endforeach
            </table>
        </div>
        <div class="paginationArea">
            {{ $contacts->links() }}
        </div>
    </div>

</div>

@endsection