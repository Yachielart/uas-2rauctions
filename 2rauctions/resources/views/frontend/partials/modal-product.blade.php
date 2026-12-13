<!-- Modal 1: Quick View Product -->
<div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered lg:min-w-[1140px]">
		<div class="modal-content">
			<div class="modal-body p-8">
				<div class="absolute top-0 right-0 p-3">
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
						<svg
							xmlns="http://www.w3.org/2000/svg"
							class="icon icon-tabler icon-tabler-x text-gray-700"
							width="24"
							height="24"
							viewBox="0 0 24 24"
							stroke-width="2"
							stroke="currentColor"
							fill="none"
							stroke-linecap="round"
							stroke-linejoin="round"
						>
							<path stroke="none" d="M0 0h24v24H0z" fill="none" />
							<path d="M18 6l-12 12" />
							<path d="M6 6l12 12" />
						</svg>
					</button>
				</div>
				<div class="flex flex-wrap">
					<div class="md:w-1/2">
						<!-- img slide -->
						<div class="product productModal" id="productModal">
							<div class="zoom" onmousemove="zoom(event)" style="background-image: url({{ asset('frontend/assets/images/products/product-single-img-1.jpg') }})">
								<img src="{{ asset('frontend/assets/images/products/product-single-img-1.jpg') }}" alt="" />
							</div>
							<div>
								<div class="zoom" onmousemove="zoom(event)" style="background-image: url({{ asset('frontend/assets/images/products/product-single-img-2.jpg') }})">
									<img src="{{ asset('frontend/assets/images/products/product-single-img-2.jpg') }}" alt="" />
								</div>
							</div>
							<div>
								<div class="zoom" onmousemove="zoom(event)" style="background-image: url({{ asset('frontend/assets/images/products/product-single-img-3.jpg') }})">
									<img src="{{ asset('frontend/assets/images/products/product-single-img-3.jpg') }}" alt="" />
								</div>
							</div>
							<div>
								<div class="zoom" onmousemove="zoom(event)" style="background-image: url({{ asset('frontend/assets/images/products/product-single-img-4.jpg') }})">
									<img src="{{ asset('frontend/assets/images/products/product-single-img-4.jpg') }}" alt="" />
								</div>
							</div>
						</div>
						<!-- product tools -->
						<div class="product-tools">
							<div class="thumbnails flex gap-3" id="productModalThumbnails">
								<div class="w-1/4">
									<div class="thumbnails-img">
										<img src="{{ asset('frontend/assets/images/products/product-single-img-1.jpg') }}" alt="" />
									</div>
								</div>
								<div class="w-1/4">
									<div class="thumbnails-img">
										<img src="{{ asset('frontend/assets/images/products/product-single-img-2.jpg') }}" alt="" />
									</div>
								</div>
								<div class="w-1/4">
									<div class="thumbnails-img">
										<img src="{{ asset('frontend/assets/images/products/product-single-img-3.jpg') }}" alt="" />
									</div>
								</div>
								<div class="w-1/4">
									<div class="thumbnails-img">
										<img src="{{ asset('frontend/assets/images/products/product-single-img-4.jpg') }}" alt="" />
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="md:w-1/2 pr-4 pl-4">
						<div class="lg:pl-10 mt-6 md:mt-0">
							<div class="flex flex-col gap-4">
								<a href="#!" class="block text-green-600">Bakery Biscuits</a>
								<h1>Napolitanke Ljesnjak</h1>
								<div class="flex flex-col gap-2">
									<div class="flex items-center">
										<small class="text-yellow-500 inline-flex items-center">
											<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-star-filled" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M8.243 7.34l-6.38 .925l-.113 .023a1 1 0 0 0 -.44 1.684l4.622 4.499l-1.09 6.355l-.013 .11a1 1 0 0 0 1.464 .944l5.706 -3l5.693 3l.1 .046a1 1 0 0 0 1.352 -1.1l-1.091 -6.355l4.624 -4.5l.078 -.085a1 1 0 0 0 -.633 -1.62l-6.38 -.926l-2.852 -5.78a1 1 0 0 0 -1.794 0l-2.853 5.78z" stroke-width="0" fill="currentColor"></path></svg>
											<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-star-filled" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M8.243 7.34l-6.38 .925l-.113 .023a1 1 0 0 0 -.44 1.684l4.622 4.499l-1.09 6.355l-.013 .11a1 1 0 0 0 1.464 .944l5.706 -3l5.693 3l.1 .046a1 1 0 0 0 1.352 -1.1l-1.091 -6.355l4.624 -4.5l.078 -.085a1 1 0 0 0 -.633 -1.62l-6.38 -.926l-2.852 -5.78a1 1 0 0 0 -1.794 0l-2.853 5.78z" stroke-width="0" fill="currentColor"></path></svg>
											<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-star-filled" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M8.243 7.34l-6.38 .925l-.113 .023a1 1 0 0 0 -.44 1.684l4.622 4.499l-1.09 6.355l-.013 .11a1 1 0 0 0 1.464 .944l5.706 -3l5.693 3l.1 .046a1 1 0 0 0 1.352 -1.1l-1.091 -6.355l4.624 -4.5l.078 -.085a1 1 0 0 0 -.633 -1.62l-6.38 -.926l-2.852 -5.78a1 1 0 0 0 -1.794 0l-2.853 5.78z" stroke-width="0" fill="currentColor"></path></svg>
											<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-star-filled" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M8.243 7.34l-6.38 .925l-.113 .023a1 1 0 0 0 -.44 1.684l4.622 4.499l-1.09 6.355l-.013 .11a1 1 0 0 0 1.464 .944l5.706 -3l5.693 3l.1 .046a1 1 0 0 0 1.352 -1.1l-1.091 -6.355l4.624 -4.5l.078 -.085a1 1 0 0 0 -.633 -1.62l-6.38 -.926l-2.852 -5.78a1 1 0 0 0 -1.794 0l-2.853 5.78z" stroke-width="0" fill="currentColor"></path></svg>
											<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-star-filled" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M8.243 7.34l-6.38 .925l-.113 .023a1 1 0 0 0 -.44 1.684l4.622 4.499l-1.09 6.355l-.013 .11a1 1 0 0 0 1.464 .944l5.706 -3l5.693 3l.1 .046a1 1 0 0 0 1.352 -1.1l-1.091 -6.355l4.624 -4.5l.078 -.085a1 1 0 0 0 -.633 -1.62l-6.38 -.926l-2.852 -5.78a1 1 0 0 0 -1.794 0l-2.853 5.78z" stroke-width="0" fill="currentColor"></path></svg>
										</small>
										<a href="#" class="text-green-600">(30 reviews)</a>
									</div>
									<div class="text-md">
										<span class="text-gray-900 font-semibold">$18</span>
										<span class="line-through text-gray-500">$24</span>
										<span><small class="text-red-600">26% Off</small></span>
									</div>
								</div>
								<div class="flex flex-col gap-6">
									<hr />
									<div>
										<div class="w-1/3 md:w-1/4 lg:w-1/5">
											<div class="input-group input-spinner rounded-lg flex justify-between items-center">
												<input type="button" value="-" class="button-minus w-8 py-1 border-r cursor-pointer border-gray-300" data-field="quantity" />
												<input type="number" step="1" max="10" value="1" name="quantity" class="quantity-field w-9 px-2 text-center h-7 border-0 bg-transparent" />
												<input type="button" value="+" class="button-plus w-8 py-1 border-l cursor-pointer border-gray-300" data-field="quantity" />
											</div>
										</div>
									</div>
									<div class="flex flex-wrap justify-start gap-2 items-center">
										<div class="lg:w-1/3 md:w-2/5 w-full grid">
											<button
												type="button"
												class="btn bg-green-600 text-white border-green-600 disabled:opacity-50 disabled:pointer-events-none hover:text-white hover:bg-green-700 hover:border-green-700 active:bg-green-700 active:border-green-700 focus:outline-none focus:ring-4 focus:ring-green-300 justify-center"
											>
												<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-plus mr-2" width="12" height="12" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M12 5l0 14"></path><path d="M5 12l14 0"></path></svg>
												Add to cart
											</button>
										</div>
									</div>
									<hr />
								</div>
								<div>
									<table class="text-left w-full">
										<tbody>
											<tr>
												<td class="px-6 py-3">Product Code:</td>
												<td class="px-6 py-3">FBB00255</td>
											</tr>
											<tr>
												<td class="px-6 py-3">Availability:</td>
												<td class="px-6 py-3">In Stock</td>
											</tr>
											<tr>
												<td class="px-6 py-3">Type:</td>
												<td class="px-6 py-3">Fruits</td>
											</tr>
											<tr>
												<td class="px-6 py-3">Shipping:</td>
												<td class="px-6 py-3">
													<small>
														01 day shipping.
														<span class="text-gray-700">( Free pickup today)</span>
													</small>
												</td>
											</tr>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Modal 2: Buat Barang Lelang Baru -->
<div class="modal fade" id="createProductModal" tabindex="-1" aria-labelledby="createProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-body" style="padding: 2rem;">
                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-2xl font-bold text-gray-900" id="createProductModalLabel">Buat Barang Lelang</h3>
                    <button type="button" class="btn-close text-gray-500 hover:text-gray-800" data-bs-dismiss="modal" aria-label="Close">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-x"
                            width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M18 6l-12 12" />
                            <path d="M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form action="#" method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label for="auctionTitle" class="mb-2 block text-sm font-medium text-gray-800">Nama Barang Lelang</label>
                        <input type="text" id="auctionTitle" name="title" placeholder="Masukkan nama barang yang akan dilelang"
                            class="border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-sm" required>
                    </div>

                    <div class="mb-4">
                        <label for="auctionCategory" class="mb-2 block text-sm font-medium text-gray-800">Kategori</label>
                        <select id="auctionCategory" name="category_id"
                            class="border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-sm" required>
                            <option value="" selected disabled>Pilih Kategori</option>
                            <option value="1">Elektronik & Gadget</option>
                            <option value="2">Otomotif</option>
                            <option value="3">Barang Koleksi & Antik</option>
                            <option value="4">Fashion & Aksesoris</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="startingPrice" class="mb-2 block text-sm font-medium text-gray-800">Harga Awal (Open Bid)</label>
                            <input type="number" id="startingPrice" name="starting_price" placeholder="Contoh: 500000"
                                class="border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-sm" required>
                        </div>
                        <div>
                            <label for="bidIncrement" class="mb-2 block text-sm font-medium text-gray-800">Kelipatan Bid</label>
                            <input type="number" id="bidIncrement" name="bid_increment" placeholder="Contoh: 25000"
                                class="border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-sm" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="endTime" class="mb-2 block text-sm font-medium text-gray-800">Batas Waktu Lelang Berakhir</label>
                        <input type="datetime-local" id="endTime" name="end_time"
                            class="border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-sm" required>
                    </div>

                    <div class="mb-4">
                        <label for="auctionDescription" class="mb-2 block text-sm font-medium text-gray-800">Deskripsi Barang</label>
                        <textarea id="auctionDescription" name="description" rows="3" placeholder="Jelaskan kondisi barang, kelengkapan, dan lokasi..."
                            class="border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-sm" required></textarea>
                    </div>

                    <div class="mb-6">
                        <label for="auctionImage" class="mb-2 block text-sm font-medium text-gray-800">Foto Barang</label>
                        <input type="file" id="auctionImage" name="image" accept="image/*"
                            class="border border-gray-300 text-gray-900 rounded-lg block p-2 w-full text-sm" required>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" data-bs-dismiss="modal"
                            class="btn border border-gray-300 text-gray-700 hover:bg-gray-100 px-4 py-2">
                            Batal
                        </button>
                        <button type="submit"
                            class="btn bg-green-600 text-white border-green-600 hover:bg-green-700 px-5 py-2">
                            Mulai Lelang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>