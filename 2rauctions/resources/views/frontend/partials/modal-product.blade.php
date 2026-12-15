<!-- Modal Create Product (Muncul saat tombol Create diklik, struktur sama persis dengan #userModal) -->
<div class="modal fade" id="createProductModal" tabindex="-1" aria-labelledby="createProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-8">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-gray-900" id="createProductModalLabel">Create New Product</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-x text-gray-700"
                        width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M18 6l-12 12" />
                        <path d="M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="modal-body p-0">
                <form action="{{ route('my-auctions.store') }}" method="POST" enctype="multipart/form-data"
                    class="needs-validation" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="auctionName" class="mb-2 block text-sm font-medium text-gray-800">Product
                            Name</label>
                        <input type="text" id="auctionName" name="name" value="{{ old('name') }}"
                            class="form-control border border-gray-300 text-gray-900 rounded-lg focus:shadow-[0_0_0_.25rem_rgba(10,173,10,.25)] focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-base"
                            placeholder="Enter product name" required />
                    </div>

                    <div class="mb-3">
                        <label for="auctionCategory"
                            class="mb-2 block text-sm font-medium text-gray-800">Category</label>
                        <select id="auctionCategory" name="category"
                            class="form-select border border-gray-300 text-gray-900 rounded-lg focus:shadow-[0_0_0_.25rem_rgba(10,173,10,.25)] focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-base"
                            required>
                            <option value="">Select Category</option>
                            <option value="Elektronik & Gadget" @selected(old('category') === 'Elektronik & Gadget')>Elektronik &amp; Gadget
                            </option>
                            <option value="Fashion & Aksesoris" @selected(old('category') === 'Fashion & Aksesoris')>Fashion &amp; Aksesoris
                            </option>
                            <option value="Collectibles & Art" @selected(old('category') === 'Collectibles & Art')>Collectibles &amp; Art
                            </option>
                            <option value="Otomotif" @selected(old('category') === 'Otomotif')>Otomotif</option>
                            <option value="Olahraga & Hobi" @selected(old('category') === 'Olahraga & Hobi')>Olahraga &amp; Hobi</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="auctionPrice" class="mb-2 block text-sm font-medium text-gray-800">Starting Price
                            (Rp)</label>
                        <input type="number" id="auctionPrice" name="starting_price" min="1000" step="1000"
                            value="{{ old('starting_price') }}"
                            class="form-control border border-gray-300 text-gray-900 rounded-lg focus:shadow-[0_0_0_.25rem_rgba(10,173,10,.25)] focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-base"
                            placeholder="Enter starting price" required />
                    </div>

                    <div class="grid grid-cols-2 gap-3 mb-3">
                        <div>
                            <label for="auctionStartTime" class="mb-2 block text-sm font-medium text-gray-800">Start
                                Time</label>
                            <input type="datetime-local" id="auctionStartTime" name="start_time"
                                value="{{ old('start_time', now()->timezone('Asia/Jakarta')->addMinutes(5)->format('Y-m-d\TH:i')) }}"
                                class="form-control border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-sm"
                                required />
                        </div>
                        <div>
                            <label for="auctionEndTime" class="mb-2 block text-sm font-medium text-gray-800">End
                                Time</label>
                            <input type="datetime-local" id="auctionEndTime" name="end_time"
                                value="{{ old('end_time', now()->timezone('Asia/Jakarta')->addDays(2)->format('Y-m-d\TH:i')) }}"
                                class="form-control border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-sm"
                                required />
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="auctionDescription"
                            class="mb-2 block text-sm font-medium text-gray-800">Description</label>
                        <textarea id="auctionDescription" name="description" rows="3"
                            class="form-control border border-gray-300 text-gray-900 rounded-lg focus:shadow-[0_0_0_.25rem_rgba(10,173,10,.25)] focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-base"
                            placeholder="Enter product description" required>{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-5">
                        <label for="auctionImage" class="mb-2 block text-sm font-medium text-gray-800">Product
                            Image</label>
                        <input type="file" id="auctionImage" name="image" accept="image/*"
                            class="form-control border border-gray-300 text-gray-900 rounded-lg p-2 w-full text-sm"
                            required />
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button"
                            class="btn border border-gray-300 text-gray-700 hover:bg-gray-100 px-4 py-2 font-medium"
                            data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit"
                            class="btn bg-green-600 text-white border-green-600 hover:bg-green-700 px-5 py-2 font-medium">
                            Create Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
