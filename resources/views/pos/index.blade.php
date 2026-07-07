@extends('layouts.app')
@section('title', 'Kasir')

@push('head')
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<style>
    .cart-drawer {
        transition: transform 0.3s ease-in-out;
    }
    .cart-drawer.open {
        transform: translateY(0);
    }
    @media (min-width: 1024px) {
        .cart-drawer {
            transform: none !important;
            position: static !important;
            width: 24rem !important;
        }
        .cart-overlay {
            display: none !important;
        }
    }
</style>
@endpush

@section('content')
    @if ($errors->any())
        <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="flex flex-col lg:flex-row gap-4 lg:gap-6 h-full">
        <div class="flex-1 flex flex-col min-h-0">
            <div class="mb-4">
                <h1 class="text-xl lg:text-2xl font-bold text-gray-800">Kasir</h1>
            </div>
            <div class="mb-4 flex gap-2 overflow-x-auto pb-2 scrollbar-none">
                <button type="button" class="px-4 py-1.5 rounded-lg text-sm font-medium whitespace-nowrap bg-amber-600 text-white category-filter active" data-category="all">Semua</button>
                @foreach ($categories as $cat)
                    <button type="button" class="px-4 py-1.5 rounded-lg text-sm font-medium whitespace-nowrap bg-gray-100 hover:bg-gray-200 text-gray-700 category-filter" data-category="{{ $cat->id }}">{{ $cat->name }}</button>
                @endforeach
            </div>
            <div class="flex-1 overflow-y-auto grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2 lg:gap-3 content-start" id="product-grid">
                @foreach ($products as $product)
                    <button type="button" class="product-card bg-white rounded-xl border border-gray-200 p-2.5 lg:p-3 text-left hover:border-amber-400 hover:shadow-sm transition cursor-pointer category-{{ $product->category_id }}" data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock }}">
                        <div class="text-xs lg:text-sm font-semibold text-gray-800 truncate">{{ $product->name }}</div>
                        <div class="text-amber-600 font-bold mt-1 text-sm lg:text-base">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                        <div class="text-xs text-gray-400 mt-1">Stok: {{ $product->stock }}</div>
                    </button>
                @endforeach
            </div>
        </div>

        <button type="button" id="cart-toggle" class="lg:hidden fixed bottom-4 right-4 z-20 bg-amber-600 text-white p-3.5 rounded-full shadow-lg hover:bg-amber-700 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
            </svg>
            <span id="cart-badge" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center hidden">0</span>
        </button>

        <div id="cart-overlay" class="cart-overlay fixed inset-0 bg-black/50 z-30 hidden"></div>

        <div id="cart-drawer" class="cart-drawer fixed lg:static bottom-0 left-0 right-0 z-40 bg-white rounded-t-2xl lg:rounded-xl shadow-sm border border-gray-100 flex flex-col max-h-[85vh] lg:max-h-none lg:h-auto lg:w-96 translate-y-full lg:translate-y-0">
            <div class="p-4 border-b border-gray-100 flex items-center justify-between shrink-0">
                <h2 class="font-semibold text-gray-800">Keranjang</h2>
                <button type="button" id="cart-close" class="lg:hidden p-1 text-gray-500 hover:text-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto p-4 space-y-3 min-h-0" id="cart-items">
                <p class="text-gray-400 text-center text-sm py-8" id="cart-empty">Belum ada item</p>
            </div>
            <div class="p-4 border-t border-gray-100 space-y-3 shrink-0">
                <div class="flex justify-between text-lg font-bold">
                    <span>Total</span>
                    <span id="cart-total">Rp 0</span>
                </div>
                <form method="POST" action="{{ route('pos.store') }}" id="pos-form">
                    @csrf
                    <input type="hidden" name="items" id="items-input">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Metode Pembayaran</label>
                        <div class="flex gap-2">
                            <label class="flex-1 flex items-center justify-center gap-2 px-3 py-2.5 rounded-lg border-2 cursor-pointer transition payment-option {{ old('payment_method', 'cash') === 'cash' ? 'border-amber-600 bg-amber-50' : 'border-gray-200 bg-white' }}" data-method="cash">
                                <input type="radio" name="payment_method" value="cash" {{ old('payment_method', 'cash') === 'cash' ? 'checked' : '' }} class="sr-only">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <span class="text-sm font-medium">Tunai</span>
                            </label>
                            <label class="flex-1 flex items-center justify-center gap-2 px-3 py-2.5 rounded-lg border-2 cursor-pointer transition payment-option {{ old('payment_method') === 'qris' ? 'border-amber-600 bg-amber-50' : 'border-gray-200 bg-white' }}" data-method="qris">
                                <input type="radio" name="payment_method" value="qris" {{ old('payment_method') === 'qris' ? 'checked' : '' }} class="sr-only">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                <span class="text-sm font-medium">QRIS</span>
                            </label>
                        </div>
                    </div>

                    <div id="cash-section" class="{{ old('payment_method') === 'qris' ? 'hidden' : '' }}">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bayar</label>
                        <input type="number" name="paid_amount" id="paid-amount" required min="0" value="{{ old('paid_amount') }}"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition"
                            {{ old('payment_method') === 'qris' ? 'readonly' : '' }}>
                    </div>

                    <div id="qris-section" class="{{ old('payment_method') === 'qris' ? '' : 'hidden' }}">
                        <div class="bg-gray-50 rounded-xl p-4 text-center">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=QRIS-MYWARUNG-{{ config('app.name') }}"
                                 alt="QRIS" class="mx-auto w-40 h-40 rounded-lg"
                                 onerror="this.style.display='none';this.nextElementSibling.style.display='block'">
                            <div class="hidden text-gray-400 py-8">
                                <svg class="w-16 h-16 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                <div class="text-sm">QRIS</div>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Scan QRIS untuk membayar</p>
                            <p class="text-sm font-semibold text-gray-800 mt-1">Rp <span id="qris-amount">0</span></p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (opsional)</label>
                        <input type="text" name="notes" value="{{ old('notes') }}" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition">
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-medium rounded-lg transition mt-2">
                        Bayar
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const STORAGE_KEY = 'mywarung_cart';
    const cart = {};
    const productGrid = document.getElementById('product-grid');
    const cartItems = document.getElementById('cart-items');
    const cartTotal = document.getElementById('cart-total');
    const cartEmpty = document.getElementById('cart-empty');
    const itemsInput = document.getElementById('items-input');
    const paidAmount = document.getElementById('paid-amount');
    const cartDrawer = document.getElementById('cart-drawer');
    const cartOverlay = document.getElementById('cart-overlay');
    const cartToggle = document.getElementById('cart-toggle');
    const cartClose = document.getElementById('cart-close');
    const cartBadge = document.getElementById('cart-badge');

    function openCart() {
        cartDrawer.classList.add('open');
        cartOverlay.classList.remove('hidden');
        document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
    }

    function closeCart() {
        cartDrawer.classList.remove('open');
        cartOverlay.classList.add('hidden');
        document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
    }

    if (cartToggle) cartToggle.addEventListener('click', openCart);
    if (cartClose) cartClose.addEventListener('click', closeCart);
    if (cartOverlay) cartOverlay.addEventListener('click', closeCart);

    function saveCart() {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(cart));
        } catch (e) {}
    }

    function restoreCart() {
        try {
            const saved = localStorage.getItem(STORAGE_KEY);
            if (saved) {
                const data = JSON.parse(saved);
                Object.assign(cart, data);
            }
        } catch (e) {}
    }

    function clearCart() {
        try {
            localStorage.removeItem(STORAGE_KEY);
        } catch (e) {}
    }

    const hasOldInput = {{ old('payment_method') ? 'true' : 'false' }};
    if (!hasOldInput) {
        clearCart();
    }
    restoreCart();

    productGrid.addEventListener('click', (e) => {
        const card = e.target.closest('.product-card');
        if (!card) return;
        const id = card.dataset.id;
        const name = card.dataset.name;
        const price = parseInt(card.dataset.price);
        const stock = parseInt(card.dataset.stock);
        addToCart(id, name, price, stock);
    });

    function addToCart(id, name, price, stock) {
        if (!cart[id]) {
            if (stock < 1) { alert('Stok habis!'); return; }
            cart[id] = { id, name, price, qty: 1, stock };
        } else {
            if (cart[id].qty >= stock) { alert('Stok tidak mencukupi!'); return; }
            cart[id].qty++;
        }
        renderCart();
    }

    function removeFromCart(id) {
        if (cart[id].qty <= 1) { delete cart[id]; }
        else { cart[id].qty--; }
        renderCart();
    }

    function deleteFromCart(id) {
        delete cart[id];
        renderCart();
    }

    function renderCart() {
        const items = Object.values(cart);
        cartItems.innerHTML = '';
        let total = 0;
        const count = items.reduce((sum, i) => sum + i.qty, 0);

        if (items.length === 0) {
            cartItems.innerHTML = '<p class="text-gray-400 text-center text-sm py-8" id="cart-empty">Belum ada item</p>';
            cartBadge.classList.add('hidden');
        } else {
            cartBadge.classList.remove('hidden');
            cartBadge.textContent = count;
            items.forEach(item => {
                total += item.price * item.qty;
                const div = document.createElement('div');
                div.className = 'flex items-center justify-between py-2 border-b border-gray-50';
                div.innerHTML = `
                    <div class="flex-1 min-w-0 pr-2">
                        <div class="text-sm font-medium text-gray-800 truncate">${item.name}</div>
                        <div class="text-xs text-gray-500">Rp ${numberFormat(item.price)} x ${item.qty}</div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-sm font-semibold">Rp ${numberFormat(item.price * item.qty)}</div>
                        <div class="flex gap-1 mt-1 justify-end">
                            <button onclick="removeFromCart(${item.id})" class="px-2 py-0.5 text-xs bg-gray-100 hover:bg-gray-200 rounded">-</button>
                            <button onclick="addToCart(${item.id}, '${item.name}', ${item.price}, ${item.stock})" class="px-2 py-0.5 text-xs bg-gray-100 hover:bg-gray-200 rounded">+</button>
                            <button onclick="deleteFromCart(${item.id})" class="px-2 py-0.5 text-xs bg-red-100 hover:bg-red-200 text-red-600 rounded">x</button>
                        </div>
                    </div>
                `;
                cartItems.appendChild(div);
            });
        }
        cartTotal.textContent = 'Rp ' + numberFormat(total);
        itemsInput.value = JSON.stringify(items.map(i => ({ product_id: parseInt(i.id), quantity: i.qty })));
        saveCart();
    }

    document.getElementById('pos-form').addEventListener('submit', function() {
        saveCart();
    });

    const paymentOptions = document.querySelectorAll('.payment-option');
    const cashSection = document.getElementById('cash-section');
    const qrisSection = document.getElementById('qris-section');
    const qrisAmount = document.getElementById('qris-amount');

    paymentOptions.forEach(opt => {
        opt.addEventListener('click', function() {
            paymentOptions.forEach(o => {
                o.classList.remove('border-amber-600', 'bg-amber-50');
                o.classList.add('border-gray-200', 'bg-white');
            });
            this.classList.remove('border-gray-200', 'bg-white');
            this.classList.add('border-amber-600', 'bg-amber-50');
            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;
            const method = this.dataset.method;
            if (method === 'qris') {
                cashSection.classList.add('hidden');
                qrisSection.classList.remove('hidden');
                const total = parseInt(document.getElementById('cart-total').textContent.replace(/[^\d]/g, ''));
                qrisAmount.textContent = numberFormat(total);
                paidAmount.value = total;
                paidAmount.readOnly = true;
            } else {
                cashSection.classList.remove('hidden');
                qrisSection.classList.add('hidden');
                paidAmount.readOnly = false;
            }
        });
    });

    if ('{{ old('payment_method') }}' === 'qris') {
        paidAmount.readOnly = true;
    }

    renderCart();

    function numberFormat(n) {
        return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    document.querySelectorAll('.category-filter').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.category-filter').forEach(b => {
                b.classList.remove('bg-amber-600', 'text-white');
                b.classList.add('bg-gray-100', 'text-gray-700');
            });
            this.classList.remove('bg-gray-100', 'text-gray-700');
            this.classList.add('bg-amber-600', 'text-white');
            const cat = this.dataset.category;
            document.querySelectorAll('.product-card').forEach(card => {
                if (cat === 'all') { card.style.display = ''; }
                else { card.style.display = card.classList.contains('category-' + cat) ? '' : 'none'; }
            });
        });
    });
</script>
@endpush
