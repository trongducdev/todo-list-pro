@extends('tasks.layout')

@section('content')
    <div class="flex justify-center">
        <div class="w-full max-w-3xl">

            <div class="overflow-hidden bg-white border border-gray-200 shadow-lg rounded-2xl">

                <!-- Header -->
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <h2 class="text-xl font-bold text-gray-800">
                        📄 Chi tiết task
                    </h2>

                    <a href="{{ route('tasks.index') }}"
                        class="px-4 py-2 text-sm font-medium text-white transition bg-gray-600 rounded-lg hover:bg-gray-700">
                        ⬅ Quay lại
                    </a>
                </div>

                <!-- Content -->
                <div class="p-6">

                    <!-- Title -->
                    <h3 class="mb-4 text-2xl font-bold text-gray-900">
                        {{ $task->title }}
                    </h3>

                    <!-- Description -->
                    <div class="mb-5">
                        <p class="mb-2 text-sm font-semibold text-gray-500">
                            Mô tả
                        </p>

                        <p class="leading-relaxed text-gray-700">
                            {{ $task->description ?? 'Chưa có mô tả' }}
                        </p>
                    </div>

                    <!-- Deadline -->
                    <div class="mb-4">
                        <p class="mb-2 text-sm font-semibold text-gray-500">
                            Hạn chót
                        </p>

                        <span class="inline-flex px-3 py-1 text-sm font-semibold text-red-700 bg-red-100 rounded-full">
                            {{ $task->due_date }}
                        </span>
                    </div>

                    <!-- Status -->
                    <div class="mb-6">
                        <p class="mb-2 text-sm font-semibold text-gray-500">
                            Trạng thái
                        </p>

                        @switch($task->status)
                            @case(0)
                                <span class="inline-flex px-3 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full">
                                    Chưa làm
                                </span>
                            @break

                            @case(1)
                                <span
                                    class="inline-flex px-3 py-1 text-xs font-semibold text-yellow-700 bg-yellow-100 rounded-full">
                                    Đang làm
                                </span>
                            @break

                            @default
                                <span class="inline-flex px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                                    Hoàn thành
                                </span>
                        @endswitch
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">

                        <a href="{{ route('tasks.edit', $task->id) }}"
                            class="px-5 py-2 text-sm font-medium text-white transition bg-yellow-500 rounded-lg hover:bg-yellow-600">
                            ✏️ Sửa
                        </a>

                        <!-- Delete Form -->
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline-block"
                            onsubmit="return confirm('Bạn có chắc muốn xóa task này không?')">

                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-5 py-2 text-sm font-medium text-white transition bg-red-500 rounded-lg hover:bg-red-600">
                                🗑 Xóa
                            </button>
                        </form>

                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
