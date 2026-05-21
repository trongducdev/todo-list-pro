@extends('tasks.layout')

@section('content')
    @if (session('success'))
        <div class="flex items-center justify-between px-4 py-3 mb-5 border border-green-200 bg-green-50 rounded-xl">

            <div class="flex items-center gap-2">
                <span class="text-green-600">✔</span>

                <p class="text-sm font-medium text-green-700">
                    {{ session('success') }}
                </p>
            </div>

            <button type="button" onclick="this.parentElement.remove()"
                class="text-green-500 transition hover:text-green-700">
                ✕
            </button>

        </div>
    @endif
    <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">

        <!-- Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">

            <h2 class="text-xl font-semibold text-gray-800">
                Danh sách Task
            </h2>

            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('tasks.index') }}"
                    class="px-4 py-2 text-blue-500 transition border border-blue-500 rounded-lg hover:bg-blue-50">
                    Danh sách
                </a>

                <a href="{{ route('tasks.create') }}"
                    class="inline-flex items-center px-4 py-2 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
                    + Thêm Task
                </a>

                <a href="{{ route('tasks.trash') }}"
                    class="inline-flex items-center px-4 py-2 text-white transition bg-red-600 rounded-lg hover:bg-red-700">
                    🗑 Thùng rác
                </a>

            </div>

        </div>
        <form method="GET" action="{{ route('tasks.index') }}"
            class="grid items-end grid-cols-1 gap-4 p-5 bg-white shadow-sm md:grid-cols-12">

            <!-- Search -->
            <div class="md:col-span-3">
                <label class="block mb-2 text-sm font-semibold text-gray-700">
                    Tìm kiếm
                </label>

                <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 Tìm kiếm task..."
                    class="w-full px-4 py-3 transition border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Filter Status -->
            <div class="md:col-span-3">
                <label class="block mb-2 text-sm font-semibold text-gray-700">
                    Trạng thái
                </label>

                <select name="status"
                    class="w-full px-4 py-3 transition border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    <option value="">
                        -- Lọc theo trạng thái --
                    </option>

                    <option value="0" @if (request('status') === '0') selected @endif>
                        Chưa làm
                    </option>

                    <option value="1" @if (request('status') === '1') selected @endif>
                        Đang làm
                    </option>

                    <option value="2" @if (request('status') === '2') selected @endif>
                        Hoàn thành
                    </option>

                </select>
            </div>

            <!-- Sort -->
            <div class="md:col-span-3">
                <label class="block mb-2 text-sm font-semibold text-gray-700">
                    Sắp xếp
                </label>

                <select name="sort_option"
                    class="w-full px-4 py-3 transition border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    <option value="">
                        -- Sắp xếp theo --
                    </option>

                    <option value="due_date_asc" @if (request('sort_option') === 'due_date_asc') selected @endif>
                        Deadline gần nhất
                    </option>

                    <option value="due_date_desc" @if (request('sort_option') === 'due_date_desc') selected @endif>
                        Deadline xa nhất
                    </option>

                    <option value="created_at_desc" @if (request('sort_option') === 'created_at_desc') selected @endif>
                        Ngày tạo mới nhất
                    </option>

                    <option value="created_at_asc" @if (request('sort_option') === 'created_at_asc') selected @endif>
                        Ngày tạo cũ nhất
                    </option>

                </select>
            </div>

            <!-- Submit -->
            <div class="flex gap-3 md:col-span-3">
                <button type="submit"
                    class="w-full px-4 py-3 font-medium text-white transition bg-blue-600 rounded-xl hover:bg-blue-700">
                    🔎 Lọc
                </button>

                @if (request()->has('search') || request()->has('status') || request()->has('sort_option'))
                    <a href="{{ route('tasks.index') }}"
                        class="flex items-center justify-center w-full px-4 py-3 font-medium text-white transition bg-red-500 rounded-xl hover:bg-red-600">
                        ✖ Xóa lọc
                    </a>
                @endif

            </div>
        </form>
        <!-- Table -->
        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-gray-200 table-fixed">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="px-6 py-3 text-xs font-semibold tracking-wider text-left text-gray-500 uppercase">
                            #
                        </th>

                        <th class="px-6 py-3 text-xs font-semibold tracking-wider text-left text-gray-500 uppercase">
                            Task
                        </th>

                        <th class="px-6 py-3 text-xs font-semibold tracking-wider text-left text-gray-500 uppercase">
                            Hạn chót
                        </th>

                        <th class="px-6 py-3 text-xs font-semibold tracking-wider text-left text-gray-500 uppercase">
                            Trạng thái
                        </th>

                        <th class="px-6 py-3 text-xs font-semibold tracking-wider text-left text-gray-500 uppercase">

                        </th>

                        <th class="px-6 py-3 text-xs font-semibold tracking-wider text-left text-gray-500 uppercase">
                            Thời gian tạo
                        </th>

                        <th class="px-6 py-3 text-xs font-semibold tracking-wider text-left text-gray-500 uppercase">
                            Người tạo
                        </th>

                        <th class="px-6 py-3 text-xs font-semibold tracking-wider text-right text-gray-500 uppercase">
                            Hành động
                        </th>

                    </tr>

                </thead>

                <tbody class="bg-white divide-y divide-gray-100">

                    @forelse ($tasks as $task)
                        <tr data-id="{{ $task->id }}" class="transition hover:bg-gray-50">

                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $task->id }}
                            </td>

                            <td class="px-6 py-4 text-sm font-medium text-gray-800">
                                <div class="break-words line-clamp-2">
                                    {{ $task->title }}
                                </div>
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $task->due_date }}
                            </td>

                            <td class="px-6 py-4">
                                @switch($task->status)
                                    @case(0)
                                        <span
                                            class="inline-flex px-3 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full badge-status">
                                            Chưa làm
                                        </span>
                                    @break

                                    @case(1)
                                        <span
                                            class="inline-flex px-3 py-1 text-xs font-semibold text-yellow-700 bg-yellow-100 rounded-full badge-status">
                                            Đang làm
                                        </span>
                                    @break

                                    @default
                                        <span
                                            class="inline-flex px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full badge-status">
                                            Hoàn thành
                                        </span>
                                @endswitch
                            </td>

                            <td class="px-6 py-4">

                                {{-- <div class="dropdown">

                                    <button class="btn btn-sm btn-outline-primary dropdown-toggle"
                                        data-bs-toggle="dropdown">
                                        Đổi trạng thái
                                    </button>

                                    <ul class="dropdown-menu">

                                        <li>
                                            <a class="dropdown-item change-status" data-status="0" href="#">
                                                Chưa làm
                                            </a>
                                        </li>

                                        <li>
                                            <a class="dropdown-item change-status" data-status="1" href="#">
                                                Đang làm
                                            </a>
                                        </li>

                                        <li>
                                            <a class="dropdown-item change-status" data-status="2" href="#">
                                                Hoàn thành
                                            </a>
                                        </li>

                                    </ul>

                                </div> --}}
                                <div x-data="{ open: false }" class="relative inline-block text-left">

                                    <button @click="open = !open" type="button"
                                        class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium text-blue-600 transition border border-blue-500 rounded-lg shadow-sm hover:bg-blue-50 hover:shadow-md">
                                        Đổi trạng thái

                                        <svg class="w-4 h-4 transition duration-200" :class="{ 'rotate-180': open }"
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>

                                    </button>

                                    <div x-show="open" x-cloak @click.away="open = false" x-transition
                                        class="absolute right-0 z-50 w-48 mt-2 origin-top-right bg-white border border-gray-200 shadow-lg rounded-xl">

                                        <div class="py-1">

                                            <a href="#" data-status="0" @click="open = false"
                                                class="block px-4 py-2 text-sm text-gray-700 transition whitespace-nowrap change-status hover:bg-gray-100">
                                                Chưa làm </a>

                                            <a href="#" data-status="1" @click="open = false"
                                                class="block px-4 py-2 text-sm text-gray-700 transition whitespace-nowrap change-status hover:bg-gray-100">
                                                Đang làm </a>

                                            <a href="#" data-status="2" @click="open = false"
                                                class="block px-4 py-2 text-sm text-gray-700 transition whitespace-nowrap change-status hover:bg-gray-100">
                                                Hoàn thành </a>

                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $task->created_at->format('Y-m-d') }}
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $task->user->name }}
                            </td>

                            <td class="px-6 py-4">

                                <div class="flex items-center justify-end gap-2">

                                    <a href="{{ route('tasks.show', $task->id) }}"
                                        class="px-2 py-2 text-sm font-medium text-white transition rounded-lg bg-sky-500 hover:bg-sky-600 ">
                                        👁️ Xem
                                    </a>

                                    <a href="{{ route('tasks.edit', $task->id) }}"
                                        class="px-2 py-2 text-sm font-medium text-white transition bg-yellow-500 rounded-lg hover:bg-yellow-600">
                                        ✏️ Sửa
                                    </a>
                                    <!-- Delete Form -->
                                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Bạn có chắc muốn xóa task này không?')">

                                        @csrf
                                        @method('DELETE')
                                        <button
                                            class="px-2 py-2 text-sm font-medium text-white transition bg-red-500 rounded-lg hover:bg-red-600">
                                            🗑 Xóa
                                        </button>
                                    </form>

                                </div>

                            </td>

                        </tr>
                        @empty
                            <tr>

                                <td colspan="8" class="px-6 py-12 text-center">

                                    <div class="flex flex-col items-center">

                                        <div class="mb-3 text-5xl">
                                            📋
                                        </div>

                                        <p class="text-lg text-gray-500">
                                            Hiện tại chưa có Task nào
                                        </p>

                                    </div>

                                </td>

                            </tr>
                        @endforelse




                    </tbody>

                </table>
                <!-- Hiển thị links phân trang -->
                <div class="flex justify-center mt-6 mb-6">
                    {{ $tasks->links('vendor.pagination.tailwind') }}
                </div>

            </div>

        </div>
    @endsection
    @push('scripts')
        <script>
            $(document).ready(function() {
                $('.change-status').click(function(e) {
                    e.preventDefault();

                    const taskRow = $(this).closest('tr');
                    const taskId = taskRow.data('id');
                    const newStatus = $(this).data('status');
                    $.ajax({
                        url: `/task/${taskId}/status`,
                        type: 'patch',
                        data: {
                            status: newStatus,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if (response.success) {
                                const badge = taskRow.find('.badge-status');
                                let badgeText = '';
                                let badgeClass =
                                    'inline-flex px-3 py-1 text-xs font-semibold rounded-full badge-status ';

                                switch (response.status) {
                                    case '0':
                                        badgeText = 'Chưa làm';
                                        badgeClass += 'text-blue-700 bg-blue-100';
                                        break;
                                    case '1':
                                        badgeText = 'Đang làm';
                                        badgeClass += 'text-yellow-700 bg-yellow-100';
                                        break;
                                    case '2':
                                        badgeText = 'Hoàn thành';
                                        badgeClass += 'text-green-700 bg-green-100';
                                        break;
                                }
                                badge.attr('class', badgeClass).text(badgeText);
                                toastr.success(response.message);
                            }
                        },
                        error: function(error) {
                            toastr.error('Cập nhật trạng thái thất bại');
                        }
                    });
                });
            });
        </script>
    @endpush
