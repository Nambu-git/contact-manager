@extends('layouts.admin_base')

@section('title', 'お問い合わせ編集')

@section('content')
<p class="headerLink">TOP > お問い合わせ一覧 > お問い合わせ詳細</p>
<div class="contactWrapper">

    <h1 class="editTitle">お問い合わせ詳細</h1>

    <form action="{{ route('admin.contacts.update', $contact->id) }}" method="POST">
        @csrf

        <div class="formBox">

            <label>ステータス</label>

            <select name="status" class="statusSelect">
                <option value="未対応"
                    {{ $contact->status == '未対応' ? 'selected' : '' }}>
                    未対応
                </option>

                <option value="対応中"
                    {{ $contact->status == '対応中' ? 'selected' : '' }}>
                    対応中
                </option>

                <option value="完了"
                    {{ $contact->status == '完了' ? 'selected' : '' }}>
                    完了
                </option>
            </select>

        </div>


        <div class="formBox">

            <label>備考欄</label>

            <textarea name="remarks" class="remarks">
            {{ old('remarks', $contact->remarks) }}
            </textarea>

        </div>


        <h2 class="customerInfo">お問い合わせ情報</h2>

        <p>会社名：{{ $contact->company }}</p>
        <p>氏名：{{ $contact->name }}</p>
        <p>電話番号：{{ $contact->phone }}</p>
        <p>メール：{{ $contact->mail }}</p>
        <p>生年月日：{{ $contact->birthday }}</p>
        <p>性別：{{ $contact->sex }}</p>
        <p>職業：{{ $contact->job }}</p>
        <p>内容：{{ $contact->contact }}</p>

        <button class="registerBtn" type="submit">登録</button>

    </form>

</div>

@endsection