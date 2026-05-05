@extends('layouts.dashboard')

@section('title', 'Customer Management - Dashboard')

@section('content')
    <!-- Content Header -->
    <div
        class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 mb-6 bg-gray-800 rounded-lg p-4 shadow-lg border border-gray-700">
        <h1 class="text-2xl md:text-3xl font-bold text-white">Customer Management</h1>
        <button onclick="openAddModal()"
            class="px-4 py-2 bg-cyan-500 hover:bg-cyan-600 text-white rounded-lg font-semibold transition shadow-lg hover:shadow-xl cursor-pointer border-2 border-cyan-400 text-sm">
            ➕ Add Customer
        </button>
    </div>

    <!-- Table Container -->
    <div class="bg-gray-800 rounded-lg shadow-lg overflow-hidden border border-gray-700">
        <div class="overflow-x-auto">
            <table class="w-full text-sm table-fixed" id="customersTable">
                <thead class="bg-gray-700 border-b border-gray-600">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-200 w-12">ID</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-200 w-1/3">Name</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-200 w-1/4">Email</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-200 w-28">Phone Number</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-200 w-1/4">Address</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-200 w-36">Actions</th>
                    </tr>
                </thead>
                <tbody id="customersTableBody">
                    <tr>
                        <td colspan="6" class="px-3 py-8 text-center text-gray-400">
                            <p class="text-sm font-medium">Loading data...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="flex flex-col md:flex-row items-center justify-between gap-4 mt-6">
        <div class="text-sm text-gray-400">
            Page <span id="currentPage" class="font-semibold text-cyan-400">1</span> of <span id="totalPages"
                class="font-semibold text-cyan-400">1</span> | Total: <span id="totalRecords"
                class="font-semibold text-cyan-400">0</span> data
        </div>
        <div class="flex gap-2 items-center">
            <button onclick="previousPage()"
                class="px-3 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg transition text-sm font-medium cursor-pointer disabled:opacity-50"
                id="prevBtn">
                ← Prev
            </button>
            <div id="paginationNumbers" class="flex gap-1">
                <!-- Numbers will be generated here -->
            </div>
            <button onclick="nextPage()"
                class="px-3 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg transition text-sm font-medium cursor-pointer disabled:opacity-50"
                id="nextBtn">
                Next →
            </button>
        </div>
    </div>
@endsection
