@extends('layouts.app')

@section('title', '新規登録')

@section('content')
    <div class="flex min-h-[70vh] items-center justify-center">
        <div class="w-full max-w-sm rounded-2xl border border-slate-200 bg-white p-8 shadow-lg">
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold">新規登録</h1>
                <p class="mt-1 text-sm text-slate-500">家計簿アプリ</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                @if ($errors->any())
                    <div class="rounded-lg bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label for="name" class="block text-sm font-medium mb-1">名前</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium mb-1">メールアドレス</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium mb-1">パスワード（8文字以上）</label>
                    <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium mb-1">パスワード（確認）</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>

                <button class="w-full rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-emerald-700">
                    登録する
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                すでにアカウントをお持ちの方は <a href="{{ route('login') }}" class="text-emerald-700 hover:underline">ログイン</a>
            </p>
        </div>
    </div>
@endsection