@extends('layouts.app')

@section('title', 'Categories - Laravel')

@section('content')
    <div class="mb-10 flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-bold text-white mb-2">Categories</h2>
            <p class="text-gray-400">Manage your product classifications and hierarchy.</p>
        </div>
        <button onclick="toggleModal('categoryModal')" class="px-6 py-2.5 bg-[#f53003] hover:bg-[#d42a02] text-white font-semibold rounded-xl transition-all shadow-lg shadow-[#f53003]/20 flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>New Category</span>
        </button>
    </div>

    @if(session('success'))
        <div class="mb-8 p-4 bg-green-500/20 border border-green-500/50 text-green-300 rounded-2xl flex items-center space-x-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            <p class="font-medium text-sm">{{ session('success') }}</p>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-8 p-4 bg-red-500/20 border border-red-500/50 text-red-300 rounded-2xl">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Categories Table -->
    <div class="glass rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-800 bg-black/20">
                        <th class="px-6 py-4 text-sm font-semibold text-gray-400 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-400 uppercase tracking-wider">Category Name</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-400 uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse($categories as $category)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="px-6 py-4 text-white font-medium">#{{ $category->categories_id }}</td>
                            <td class="px-6 py-4 text-white">{{ $category->categories_name }}</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button class="p-2 text-gray-400 hover:text-white transition-colors" title="Edit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                <button class="p-2 text-gray-400 hover:text-[#f53003] transition-colors" title="Delete">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-20 text-center">
                                <div class="w-16 h-16 bg-gray-800/50 rounded-full flex items-center justify-center mb-6 mx-auto text-gray-500">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-white mb-2">No Categories Yet</h3>
                                <p class="text-gray-500 max-w-xs mx-auto text-sm mb-6">Organize your inventory by creating your first product category.</p>
                                <button onclick="toggleModal('categoryModal')" class="px-6 py-2.5 bg-[#f53003] hover:bg-[#d42a02] text-white font-semibold rounded-xl transition-all shadow-lg shadow-[#f53003]/20">
                                    Add New Category
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Category Modal -->
    <div id="categoryModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="toggleModal('categoryModal')"></div>

        <!-- Modal Content -->
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="glass relative w-full max-w-md transform overflow-hidden rounded-3xl p-8 text-left transition-all shadow-2xl border-white/10">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-white">New Category</h3>
                    <button onclick="toggleModal('categoryModal')" class="text-gray-400 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-400 mb-2" for="categories_name">Category Name</label>
                        <input type="text" name="categories_name" id="categories_name" required
                            class="w-full px-4 py-3 bg-black/40 border border-gray-700 rounded-xl focus:ring-2 focus:ring-[#f53003] focus:border-transparent transition-all outline-none text-white placeholder-gray-600">
                    </div>

                    <div class="flex items-center space-x-4">
                        <button type="button" onclick="toggleModal('categoryModal')" 
                            class="flex-1 px-4 py-3 bg-gray-800 hover:bg-gray-700 text-white font-semibold rounded-xl transition-all">
                            Cancel
                        </button>
                        <button type="submit" 
                            class="flex-1 px-4 py-3 bg-[#f53003] hover:bg-[#d42a02] text-white font-semibold rounded-xl transition-all shadow-lg shadow-[#f53003]/20">
                            Create Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            } else {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        }
    </script>
@endsection
