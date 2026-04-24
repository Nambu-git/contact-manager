@extends('layouts.admin_base')
@section('title', '管理画面TOP')
@section('content')

<body>
    <div class="createWrapper">
        <h1 class="userCreateTitle">アカウント新規登録</h1>

        <form action="{{ route('admin.accounts.store') }}" method="POST">
            @csrf
            <div class="createUserWrap">
                <div class="textItem">
                    <span class="required">必須</span>
                    <label class="" for="name">名前</label>
                </div>
                <div class="inputItem new">
                    <input type="text" class="textInput" id="name" name="name" value="{{old('name')}}">
                    @error('name')
                    <span class="errorMessage">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="createUserWrap">
                <div class="textItem">
                    <span class="required">必須</span>
                    <label class="" for="name_kana">名前(カナ)</label>
                </div>
                <div class="inputItem new">
                    <input type="text" class="textInput" id="name_kana" name="name_kana" value="{{old('name_kana')}}">
                    @error('name_kana')
                    <span class="errorMessage">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="createUserWrap">
                <div class="textItem">
                    <span class="required">必須</span>
                    <label class="" for="email">メールアドレス</label>
                </div>
                <div class="inputItem new">
                    <input type="text" class="textInput" id="email" name="email" value="{{old('email')}}">
                    @error('email')
                    <span class="errorMessage">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="createUserWrap">
                <div class="textItem">
                    <span class="required">必須</span>
                    <label class="" for="password">パスワード</label>
                </div>
                <div class="inputItem new">
                    <input type="text" class="textInput" id="password" name="password" value="{{old('password')}}">
                    @error('password')
                    <span class="errorMessage">{{ $message }}</span>
                    @enderror
                </div>
            </div>


            <div class="createUserWrap">
                <div class="textItem">
                    <span class="required">必須</span>
                    <label class="" for="phone">電話番号</label>
                </div>
                <div class="inputItem new">
                    <input type="text" class="textInput" id="phone" name="phone" value="{{old('phone')}}">
                    @error('phone')
                    <span class="errorMessage">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="createUserWrap">
                <div class="textItem">
                    <span class="required">必須</span>
                    <label class="" for="zipcode">郵便番号</label>
                </div>
                <div class="inputItem new">
                    <input type="text" class="textInput" id="zipcode" name="zipcode" value="{{old('zipcode')}}">
                    @error('zipcode')
                    <span class="errorMessage">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="createUserWrap">
                <div class="textItem">
                    <span class="required">必須</span>
                    <label for="prefecture">都道府県</label>
                </div>

                <div class="inputItem new">
                    <select name="prefecture" id="prefecture" class="textInput">
                        <option value="">選択してください</option>

                        @php
                        $prefectures = [
                        '北海道','青森県','岩手県','宮城県','秋田県','山形県','福島県',
                        '茨城県','栃木県','群馬県','埼玉県','千葉県','東京都','神奈川県',
                        '新潟県','富山県','石川県','福井県','山梨県','長野県',
                        '岐阜県','静岡県','愛知県','三重県',
                        '滋賀県','京都府','大阪府','兵庫県','奈良県','和歌山県',
                        '鳥取県','島根県','岡山県','広島県','山口県',
                        '徳島県','香川県','愛媛県','高知県',
                        '福岡県','佐賀県','長崎県','熊本県','大分県','宮崎県','鹿児島県','沖縄県'
                        ];
                        @endphp

                        @foreach($prefectures as $prefecture)
                        <option value="{{ $prefecture }}"
                            {{ old('prefecture') == $prefecture ? 'selected' : '' }}>
                            {{ $prefecture }}
                        </option>
                        @endforeach
                    </select>

                    @error('prefecture')
                    <span class="errorMessage">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="createUserWrap">
                <div class="textItem">
                    <span class="required">必須</span>
                    <label class="" for="city">市町村</label>
                </div>
                <div class="inputItem new">
                    <input type="text" class="textInput" id="city" name="city" value="{{old('city')}}">
                    @error('city')
                    <span class="errorMessage">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="createUserWrap">
                <div class="textItem">
                    <span class="required">必須</span>
                    <label class="" for="address">番地・アパート名</label>
                </div>
                <div class="inputItem new">
                    <input type="text" class="textInput" id="address" name="address" value="{{old('address')}}">
                    @error('address')
                    <span class="errorMessage">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="createUserWrap">
                <div class="textItem">
                    <label class="" for="memo">備考欄</label>
                </div>
                <div class="inputItem new">
                    <textarea name="memo" id="memo"></textarea>
                </div>
            </div>

            <div class="btnFlex">
                <button class="saveBtn" type="submit">保存</button>

                <a href="{{ route('admin.accounts.index') }}" class="backBtn">
                    戻る
                </a>
            </div>

        </form>

    </div>

</body>

</html>
@endsection