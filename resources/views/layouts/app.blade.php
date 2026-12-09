<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', '家計簿')</title>
    {{-- ビルド不要で動かすため CDN の Tailwind を使用。本番運用では Vite でのビルドに切り替えてください。 --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-4xl mx-auto px-4 py-3 flex items-center justify-between gap-3">
            <a href="{{ route('months.show') }}" class="text-lg font-bold">家計簿</a>

            <div class="flex items-center gap-3 text-sm">
                @auth
                    <span class="hidden sm:inline text-slate-500">{{ auth()->user()->name }} さん</span>
                    <a href="{{ route('transactions.create') }}"
                       class="rounded-lg bg-emerald-600 px-4 py-2 font-medium text-white hover:bg-emerald-700">
                        ＋ 記録する
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-slate-500 hover:underline">ログアウト</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-600 hover:underline">ログイン</a>
                    <a href="{{ route('register') }}"
                       class="rounded-lg bg-emerald-600 px-4 py-2 font-medium text-white hover:bg-emerald-700">新規登録</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-6">
        @if (session('status'))
            <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
