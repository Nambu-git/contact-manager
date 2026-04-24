@extends('layouts.admin_base')
@section('title', '管理画面TOP')
@section('content')
<p class="headerLink">TOP</p>
<h2 class="homeTitle">Home</h2>
<div class="homeContainer">
    <div class="HomeFlex">
        <div>
            <h3>アカウント登録</h3>
            <a href="{{ route('admin.accounts.index') }}">アカウント一覧</a>
        </div>
        <div>
            <h3>お問い合わせ情報</h3>
            <a href="{{ route('admin.contacts.index') }}">お問い合わせ情報</a>
        </div>
    </div>
</div>
@endsection