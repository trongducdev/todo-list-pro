@extends('tasks.layout')

@section('content')
    <div class="flex justify-center">

        <div class="w-full max-w-2xl">

            <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">

                <!-- Header -->
                <div class="px-6 py-4 border-b border-gray-200">

                    <h2 class="text-2xl font-semibold text-gray-800">
                        + Thêm task
                    </h2>

                </div>

                <!-- Form -->
                <div class="p-6">

                    <form action="{{ route('tasks.store') }}" method="POST" class="space-y-6" novalidate>

                        @csrf

                        <!-- Title -->
                        <div>

                            <label for="title" class="block mb-2 text-sm font-medium text-gray-700">
                                Tên task
                            </label>

                            <input type="text" id="title" name="title" placeholder="Nhập tên task..." required
                                class="w-full px-4 py-3 transition border border-gray-300 rounded-xl focus:outline-none focus:ring-2 {{ $errors->has('title') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500' }}">
                            @error('title')
                                <p class="mt-2 text-sm text-red-500">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>

                            <label for="description" class="block mb-2 text-sm font-medium text-gray-700">
                                Mô tả
                            </label>

                            <textarea id="description" name="description" rows="4" placeholder="Nhập mô tả chi tiết..."
                                class="w-full px-4 py-3 transition border border-gray-300 rounded-xl focus:outline-none focus:ring-2 {{ $errors->has('description') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500' }}"></textarea>
                            @error('description')
                                <p class="mt-2 text-sm text-red-500">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Due Date -->
                        <div>

                            <label for="due_date" class="block mb-2 text-sm font-medium text-gray-700">
                                Hạn chót
                            </label>

                            <input type="date" id="due_date" name="due_date"
                                class="w-full px-4 py-3 transition border border-gray-300 rounded-xl focus:outline-none focus:ring-2 {{ $errors->has('due_date') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500' }}">
                            @error('due_date')
                                <p class="mt-2 text-sm text-red-500">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div>

                            <label for="status" class="block mb-2 text-sm font-medium text-gray-700">
                                Trạng thái
                            </label>

                            <select id="status" name="status"
                                class="w-full px-4 py-3 transition border border-gray-300 rounded-xl focus:outline-none focus:ring-2 {{ $errors->has('status') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500' }}">
                                <option value="0">
                                    Chưa làm
                                </option>
                                <option value="1">
                                    Đang làm
                                </option>
                                <option value="2">
                                    Hoàn thành
                                </option>
                                @error('status')
                                    <p class="mt-2 text-sm text-red-500">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </select>

                        </div>

                        <!-- Actions -->
                        <div class="flex items-center justify-between pt-2">

                            <a href="{{ route('tasks.index') }}"
                                class="inline-flex items-center px-5 py-2 font-medium text-gray-700 transition bg-gray-200 rounded-xl hover:bg-gray-300">
                                ⬅ Quay lại
                            </a>

                            <button type="submit"
                                class="inline-flex items-center px-5 py-2 font-medium text-white transition bg-blue-600 rounded-xl hover:bg-blue-700">
                                💾 Lưu
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>
@endsection
