<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            メモ編集
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('memos.update', $memo) }}">
                @csrf
                @method('PUT')

                <div>
                    <label>タイトル</label>
                    <input type="text" name="title" value="{{ old('title', $memo->title) }}">
                </div>

                <div>
                    <label>内容</label>
                    <textarea name="content">{{ old('content', $memo->content) }}</textarea>
                </div>

                <button type="submit">更新</button>
            </form>
        </div>
    </div>
</x-app-layout>
