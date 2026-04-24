<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Contact;

// use Symfony\Component\HttpFoundation\Request;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| お問い合わせフォーム
|--------------------------------------------------------------------------
*/
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact/confirm', [ContactController::class, 'confirm'])->name('contact.confirm');
Route::post('contact/send', [ContactController::class, 'send'])->name('contact.send');

/*
|--------------------------------------------------------------------------
| ログイン
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.show');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');


/*
|--------------------------------------------------------------------------
| 管理画面TOP
|--------------------------------------------------------------------------
*/
Route::get('/admin', function () {
    return view('admin.index');
})->name('admin.index');


/*
|--------------------------------------------------------------------------
| アカウント一覧
|--------------------------------------------------------------------------
*/

Route::get('/admin/accounts', function () {

    $users = User::paginate(5);

    return view('admin.accounts.index', compact('users'));
})->name('admin.accounts.index');

/*
|--------------------------------------------------------------------------
| 新規登録画面
|--------------------------------------------------------------------------
*/
Route::get('admin/accounts/create', function () {
    return view('admin.accounts.create');
})->name('admin.accounts.create');

/*
|--------------------------------------------------------------------------
| 保存処理
|--------------------------------------------------------------------------
*/

Route::post('/admin/accounts/store', function (Illuminate\Http\Request $request) {

    $request->validate([
        'name'       => 'required',
        'name_kana'  => 'required',
        'email'      => 'required|email',
        'phone'      => 'required',
        'password'   => 'required',
        'zipcode'    => 'required',
        'prefecture' => 'required',
        'city'       => 'required',
        'address'    => 'required',
    ]);

    User::create([
        'name'       => $request->name,
        'name_kana'  => $request->name_kana,
        'email'      => $request->email,
        'password'   => Hash::make('password123'),
        'phone'      => $request->phone,
        'zipcode'    => $request->zipcode,
        'prefecture' => $request->prefecture,
        'city'       => $request->city,
        'address'    => $request->address,
    ]);

    return redirect()->route('admin.accounts.index');
})->name('admin.accounts.store');


/*
|--------------------------------------------------------------------------
| ユーザー編集
|--------------------------------------------------------------------------
*/
Route::get('/admin/accounts/{id}/edit', function ($id) {

    $user = User::findOrFail($id);

    return view('admin.accounts.edit', compact('user'));
})->name('admin.accounts.edit');


/*
|--------------------------------------------------------------------------
| ユーザー更新
|--------------------------------------------------------------------------
*/
Route::post('/admin/accounts/{id}/update', function (Request $request, $id) {

    $request->validate([
        'name'       => 'required',
        'name_kana'  => 'required',
        'email'      => 'required|email',
        'phone'      => 'required',
        'zipcode'    => 'required',
        'prefecture' => 'required',
        'city'       => 'required',
        'address'    => 'required',
    ]);

    $user = User::findOrFail($id);

    $user->update([
        'name'       => $request->name,
        'name_kana'  => $request->name_kana,
        'email'      => $request->email,
        'phone'      => $request->phone,
        'zipcode'    => $request->zipcode,
        'prefecture' => $request->prefecture,
        'city'       => $request->city,
        'address'    => $request->address,
    ]);

    return redirect()->route('admin.accounts.index');
})->name('admin.accounts.update');

/*
|--------------------------------------------------------------------------
| ユーザー削除
|--------------------------------------------------------------------------
*/
Route::post('/admin/accounts/{id}/delete', function ($id) {
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->route('admin.accounts.index');
})->name('admin.accounts.delete');

/*
|--------------------------------------------------------------------------
| お問い合わせ管理画面
|--------------------------------------------------------------------------
*/

Route::get('/admin/contacts', function () {

    $contacts = Contact::paginate(5);

    return view('admin.contacts.index', compact('contacts'));
})->name('admin.contacts.index');

// ------ 削除 --------
Route::post('/admin/contacts/{id}/delete', function ($id) {
    $contact = Contact::findOrFail($id);
    $contact->delete();

    return redirect()->route('admin.contacts.index');
})->name('admin.contacts.delete');

// ------ 編集 --------
Route::get('/admin/contacts/{id}/edit', function ($id) {
    $contact = Contact::findOrFail($id);
    return view('admin.contacts.edit', compact('contact'));
})->name('admin.contacts.edit');

// ------ 更新 --------
Route::post('/admin.contacts/{id}/update', function (Request $request, $id) {
    $contact = Contact::findOrFail($id);

    $contact->update([
        'status' => $request->status,
        'remarks' => $request->remarks
    ]);

    return redirect()->route('admin.contacts.index');
})->name('admin.contacts.update');
