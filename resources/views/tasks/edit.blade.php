@extends('tasks.layout')

@section('content')
    <div class="flex justify-center">
        <div class="w-full max-w-2xl">

            <div class="overflow-hidden bg-white border border-gray-200 shadow-lg rounded-2xl">

                <!-- Header -->
                <div class="px-6 py-4 border-b border-gray-100">
                    <h2 class="text-xl font-bold text-gray-800">
                        ✏️ Sửa task
                    </h2>
                </div>

                <!-- Form -->
                <div class="p-6">

                    <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="space-y-5" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Title -->
                        <div>
                            <label for="title" class="block mb-2 text-sm font-semibold text-gray-700">
                                Tên task
                            </label>

                            <input type="text" id="title" name="title" value="{{ $task->title }}"
                                class="w-full px-4 py-3 transition border border-gray-300 rounded-xl focus:outline-none focus:ring-2 {{ $errors->has('title') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500' }}">
                            @error('title')
                                <p class="mt-2 text-sm text-red-500">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block mb-2 text-sm font-semibold text-gray-700">
                                Mô tả
                            </label>

                            <textarea id="description" name="description" rows="4"
                                class="w-full px-4 py-3 transition border border-gray-300 rounded-xl focus:outline-none focus:ring-2 {{ $errors->has('description') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500' }}">{{ $task->description ?? 'Chưa có mô tả' }}</textarea>
                            @error('description')
                                <p class="mt-2 text-sm text-red-500">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Due Date -->
                        <div>
                            <label for="due_date" class="block mb-2 text-sm font-semibold text-gray-700">
                                Hạn chót
                            </label>

                            <input type="date" id="due_date" name="due_date" value="{{ $task->due_date }}"
                                class="w-full px-4 py-3 transition border border-gray-300 rounded-xl focus:outline-none focus:ring-2 {{ $errors->has('due_date') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500' }}">
                            @error('due_date')
                                <p class="mt-2 text-sm text-red-500">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div>
                            <label for="status" class="block mb-2 text-sm font-semibold text-gray-700">
                                Trạng thái
                            </label>

                            <select id="status" name="status"
                                class="w-full px-4 py-3 transition border border-gray-300 rounded-xl focus:outline-none focus:ring-2 {{ $errors->has('status') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500' }}">
                                <option value="0" @if ($task->status == 0) seleted @endif>Chưa làm</option>
                                <option value="1" @if ($task->status == 1) seleted @endif>Đang làm</option>
                                <option value="2" @if ($task->status == 2) seleted @endif>Hoàn thành</option>
                                @error('status')
                                    <p class="mt-2 text-sm text-red-500">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </select>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center justify-between pt-4">

                            <a href="{{ route('tasks.index') }}"
                                class="px-5 py-2 text-sm font-medium text-white transition bg-gray-600 rounded-lg hover:bg-gray-700">
                                ⬅ Quay lại
                            </a>

                            <button type="submit"
                                class="px-5 py-2 text-sm font-medium text-white transition bg-green-600 rounded-lg hover:bg-green-700">
                                ✔ Cập nhật
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
@endsection
