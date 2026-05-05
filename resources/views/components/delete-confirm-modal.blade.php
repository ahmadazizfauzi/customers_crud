<!-- Delete Confirmation Modal -->
<div id="deleteConfirmModal" class="modal hidden fixed inset-0 z-50 bg-black/50 items-center justify-center">
    <div class="modal-content bg-gray-800 rounded-xl shadow-2xl mx-4 border border-gray-700"
        style="max-width:640px; width: min(92%,640px);">
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-4 border-b border-gray-700">
            <h2 class="text-lg font-semibold text-white">⚠️ Delete Confirmation</h2>
            <button class="text-gray-400 hover:text-white hover:opacity-75 text-2xl transition cursor-pointer"
                onclick="closeDeleteConfirmModal()">&times;</button>
        </div>

        <!-- Modal Body -->
        <div class="p-4">
            <p class="text-gray-300 text-center text-lg font-medium">Are you sure you want to delete this customer?</p>
            <p class="text-gray-400 text-center text-sm mt-2">Deleted data cannot be recovered</p>
        </div>

        <!-- Modal Footer -->
        <div class="flex gap-4 p-4 border-t border-gray-700 bg-gray-800/50 justify-end">
            <button
                class="px-5 py-2 bg-gray-700 hover:bg-gray-600 hover:opacity-90 text-gray-200 rounded-md font-medium transition cursor-pointer text-sm"
                onclick="closeDeleteConfirmModal()">Cancel</button>
            <button
                class="px-5 py-2 bg-red-600 hover:bg-red-700 hover:opacity-90 text-white rounded-md font-medium transition shadow-lg cursor-pointer text-sm"
                onclick="confirmDelete()">Delete</button>
        </div>
    </div>
</div>
