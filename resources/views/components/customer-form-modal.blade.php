<!-- Add/Edit Modal -->
<div id="formModal" class="modal hidden fixed inset-0 z-50 bg-black/50 items-center justify-center">
    <div class="modal-content bg-gray-800 rounded-xl shadow-2xl border border-gray-700"
        style="max-width:720px; width: min(94%,720px); max-height:80vh; overflow-y:auto;">
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-4 border-b border-gray-700">
            <h2 id="formTitle" class="text-lg font-semibold text-white">Add Customer</h2>
            <button class="text-gray-400 hover:text-white hover:opacity-75 text-2xl transition cursor-pointer"
                onclick="closeModal()">&times;</button>
        </div>

        <!-- Modal Body -->
        <div class="p-4">
            <form id="customerForm">
                <div class="mb-3">
                    <label for="name" class="block text-sm font-medium text-gray-200 mb-1">Name</label>
                    <input type="text" id="name" name="name" required
                        class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white placeholder-gray-400 focus:border-blue-500 focus:ring-1 focus:ring-blue-500/50 transition outline-none text-sm">
                </div>

                <div class="mb-3">
                    <label for="email" class="block text-sm font-medium text-gray-200 mb-1">Email</label>
                    <input type="email" id="email" name="email" required
                        class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white placeholder-gray-400 focus:border-blue-500 focus:ring-1 focus:ring-blue-500/50 transition outline-none text-sm">
                </div>

                <div class="mb-3">
                    <label for="phone_number" class="block text-sm font-medium text-gray-200 mb-1">Phone Number</label>
                    <input type="text" id="phone_number" name="phone_number" required
                        class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white placeholder-gray-400 focus:border-blue-500 focus:ring-1 focus:ring-blue-500/50 transition outline-none text-sm">
                </div>

                <div class="mb-3">
                    <label for="address" class="block text-sm font-medium text-gray-200 mb-1">Address</label>
                    <textarea id="address" name="address" rows="3"
                        class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white placeholder-gray-400 focus:border-blue-500 focus:ring-1 focus:ring-blue-500/50 transition outline-none text-sm"></textarea>
                </div>
            </form>
        </div>

        <!-- Modal Footer -->
        <div class="flex gap-3 p-4 border-t border-gray-700 bg-gray-800/50 justify-end">
            <button
                class="px-4 py-2 bg-gray-700 hover:bg-gray-600 hover:opacity-90 text-gray-200 rounded-md font-medium transition cursor-pointer text-sm"
                onclick="closeModal()">Cancel</button>
            <button
                class="px-4 py-2 bg-cyan-500 hover:bg-cyan-600 text-white rounded-md font-medium transition shadow-lg cursor-pointer border-2 border-cyan-400 text-sm"
                onclick="submitForm()">Save</button>
        </div>
    </div>
</div>
