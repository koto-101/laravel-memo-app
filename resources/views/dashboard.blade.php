<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('メモアプリ') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (session('success'))
                        <div class="mb-4 text-green-600">
                            {{ session('success') }}
                        </div>
                    @endif
                    <h3 class="text-lg font-bold mb-4">メモ一覧</h3>
                    <a href="{{ route('memos.create') }}"
                    class="inline-block mb-4 px-4 py-2 bg-blue-500 text-white rounded">
                        メモ追加
                    </a>
                    @if ($memos->isEmpty())
                        <p>メモがまだありません</p>
                    @else
                        <ul class="space-y-3">
                            @foreach ($memos as $memo)
                                <li class="border rounded p-3">
                                    <h4 class="font-semibold">{{ $memo->title }}</h4>
                                    <p class="text-sm text-gray-600">{{ $memo->content }}</p>

                                    <a href="{{ route('memos.edit', $memo) }}"
                                    class="inline-block mb-4 px-4 py-2 bg-blue-500 text-white rounded">
                                        編集
                                    </a>
                                    <form method="POST"
                                        action="{{ route('memos.destroy', $memo) }}"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="inline-block mb-4 px-4 py-2 bg-blue-500 text-white rounded hover:text-red-800"
                                            onclick="return confirm('削除しますか？')">
                                            削除
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
