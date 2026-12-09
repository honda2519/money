@extends('layouts.app')

@section('title', 'ログイン')

@section('content')
    <div class="flex min-h-[70vh] items-center justify-center">
        <div class="w-full max-w-sm rounded-2xl border border-slate-200 bg-white p-8 shadow-lg">
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold">ログイン</h1>
                <p class="mt-1 text-sm text-slate-500">家計簿アプリ</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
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
                    <label for="email" class="block text-sm font-medium mb-1">メールアドレス</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium mb-1">パスワード</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>

                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="remember" value="1"> ログインしたままにする
                </label>

                <button class="w-full rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-emerald-700">
                    ログイン
                </button>
            </form>

            @if (config('demo.login_enabled'))
                <div class="my-5 flex items-center gap-3 text-xs text-slate-400">
                    <span class="h-px flex-1 bg-slate-200"></span>
                    または
                    <span class="h-px flex-1 bg-slate-200"></span>
                </div>

                <form method="POST" action="{{ route('demo.login') }}">
                    @csrf
                    <p class="mb-3 text-center text-sm text-slate-600">登録しなくても、サンプルデータ入りのデモアカウントで試せます。</p>
                    <button class="w-full rounded-lg border border-emerald-600 px-5 py-2.5 text-sm font-medium text-emerald-700 hover:bg-emerald-50">
                        デモアカウントでログイン
                    </button>
                </form>
            @endif

            <p class="mt-6 text-center text-sm text-slate-600">
                アカウントをお持ちでない方は <a href="{{ route('register') }}" class="text-emerald-700 hover:underline">新規登録</a>
            </p>
        </div>
    </div>
@endsection