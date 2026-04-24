@extends('layouts.user_base')
@section('title', 'お問い合わせ')
@section('content')
<section class="contact">
    <div class="contactMainBox">
        <form action="{{route('contact.confirm')}}" method="POST">
            @csrf
            <div class="contactItem">
                <div class="textItem">
                    <span class="required">必須</span>
                    <label class="" for="company">会社名</label>
                </div>
                <div class="inputItem">
                    <input type="text" class="textInput" id="company" name="company" value="{{old('company')}}">
                    @error('company')
                    <span class="errorMessage">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="contactItem">
                <div class="textItem">
                    <span class="required">必須</span>
                    <label class="" for="name">氏名</label>
                </div>
                <div class="inputItem">
                    <input type="text" class="textInput" id="name" name="name" value="{{old('name')}}">
                    @error('name')
                    <span class="errorMessage">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="contactItem">
                <div class="textItem">
                    <span class="required">必須</span>
                    <label class="" for="phone">電話番号</label>
                </div>
                <div class="inputItem">
                    <input type="tel" class="textInput" id="phone" name="phone" value="{{old('phone')}}">
                    @error('phone')
                    <span class="errorMessage">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="contactItem">
                <div class="textItem">
                    <span class="required">必須</span>
                    <label class="" for="email">メールアドレス</label>
                </div>
                <div class="inputItem">
                    <input type="email" class="textInput" id="mail" name="mail" value="{{old('mail')}}">
                    @error('mail')
                    <span class="errorMessage">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="contactItem">
                <div class="textItem">
                    <span class="required">必須</span>
                    <label for="birthday">生年月日</label>
                </div>
                <div class="inputItem">
                    <input type="date" class="dateInput" id="birthday" name="birthday" value="{{old('birthday')}}">
                    <div>
                        @error('birthday')
                        <span class="errorMessage">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="contactItem">
                <div class="textItem">
                    <span class="required">必須</span>
                    <label class="label" for="sex">性別</label>
                </div>
                <div class="inputItem">
                    <input type="radio" id="male" name="sex" value="男"><label for="male">男</label>
                    <input type="radio" id="female" name="sex" value="女"><label for="female">女</label>
                    <div>
                        @error('sex')
                        <span class="errorMessage">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="contactItem">
                <div class="textItem">
                    <span class="required">必須</span>
                    <label for="label" for="job">職業</label>
                </div>
                <div class="inputItem">
                    <select class="select" name="job" id="job">
                        <option value="">選択してください</option>
                        <option value="会社員(正社員)">会社員(正社員)</option>
                        <option value="パート・アルバイト">パート・アルバイト</option>
                    </select>
                    <div>
                        @error('job')
                        <span class="errorMessage">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="contactItem">
                <div class="textItem">
                    <span class="required">必須</span>
                    <label class="label" for="contact">お問い合わせ内容</label>
                </div>
                <div class="inputItem">
                    <textarea name="contact" id="contact" class="contactText"></textarea>
                    <div>
                        @error('contact')
                        <span class="errorMessage">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
            <button type="submit" class="submitButton">確認する</button>
        </form>
    </div>
</section>