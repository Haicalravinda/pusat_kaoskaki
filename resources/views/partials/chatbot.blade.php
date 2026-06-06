<div 
    x-data="initChatbot()"
    @open-checkout.window="openOrderForm($event.detail)"
    class="fixed bottom-6 right-6 z-[999] font-sans"
    x-cloak
>
    <!-- Toggle Floating Button -->
    <button 
        @click="toggleChat()"
        class="w-16 h-16 rounded-full bg-gradient-to-tr from-blue-600 via-blue-700 to-[#00C9FF] text-white flex items-center justify-center shadow-[0_10px_35px_rgba(25,118,210,0.45)] hover:scale-110 active:scale-95 hover:shadow-[0_12px_40px_rgba(0,201,255,0.7)] transition-all duration-500 relative group animate-bounce"
        style="animation-duration: 3.5s"
        x-show="!isOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-75"
        x-transition:enter-end="opacity-100 scale-100"
    >
        <!-- Custom Glow effect -->
        <span class="absolute inset-0 rounded-full bg-gradient-to-tr from-blue-600 to-[#00C9FF] blur-md opacity-0 group-hover:opacity-70 transition-opacity duration-500 -z-10"></span>
        
        <!-- Icon Chat Bubble -->
        <svg class="w-6.5 h-6.5 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
        </svg>
        <!-- Notification Dot -->
        <span class="absolute -top-0.5 -right-0.5 w-4.5 h-4.5 bg-red-500 rounded-full border-2 border-white flex items-center justify-center text-[9px] font-black text-white shadow-sm">1</span>
    </button>

    <!-- Chat Box Window -->
    <div 
        x-show="isOpen"
        x-transition:enter="transition ease-out duration-400"
        x-transition:enter-start="opacity-0 translate-y-12 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-12 scale-95"
        class="w-[370px] md:w-[420px] h-[600px] bg-white/95 rounded-[2.5rem] border border-slate-100 shadow-[0_20px_50px_rgba(15,23,42,0.15)] flex flex-col overflow-hidden backdrop-blur-xl"
    >
        <!-- Chat Header with rich dark corporate blue-cyan gradient -->
        <div class="bg-gradient-to-r from-[#0C1B40] via-[#102A6B] to-[#00C9FF] p-6 text-white flex items-center justify-between shadow-lg relative overflow-hidden">
            <!-- Subtle geometric background details -->
            <div class="absolute inset-0 opacity-10 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-white via-transparent to-transparent"></div>
            
            <div class="flex items-center gap-3.5 relative z-10">
                <div class="w-11 h-11 rounded-full bg-white/10 backdrop-blur-md flex items-center justify-center text-white border border-white/20 relative shadow-inner">
                    <svg class="w-5.5 h-5.5 text-[#00C9FF]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span class="absolute bottom-0 right-0 w-3 h-3 bg-emerald-400 rounded-full border-2 border-[#102A6B] animate-pulse"></span>
                </div>
                <div>
                    <h3 class="text-xs md:text-sm font-extrabold tracking-wide uppercase font-display">SDM Pusat Kaos Kaki Assistant</h3>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        <span class="text-[9px] text-[#00C9FF] font-bold uppercase tracking-wider">Asisten AI Online</span>
                    </div>
                </div>
            </div>
            <!-- Close Button -->
            <button 
                @click="isOpen = false"
                class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white/90 hover:text-white transition-all duration-300 relative z-10"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Messages Area -->
        <div 
            x-ref="messagesBox"
            class="flex-1 p-6 overflow-y-auto space-y-5 bg-gradient-to-b from-slate-50/30 to-white custom-scrollbar"
        >
            <template x-for="(msg, index) in messages" :key="index">
                <div 
                    class="flex flex-col"
                    :class="msg.sender === 'user' ? 'items-end' : 'items-start'"
                >
                    <!-- Sender Bubble -->
                    <div 
                        class="max-w-[85%] rounded-[1.5rem] p-4 text-[13px] md:text-sm leading-relaxed shadow-sm transition-all duration-300"
                        :class="msg.sender === 'user' 
                            ? 'bg-gradient-to-br from-blue-600 to-[#1976D2] text-white rounded-br-none font-semibold' 
                            : 'bg-[#F4F7FA] text-slate-900 border border-slate-100/50 rounded-bl-none font-medium'"
                    >
                        <div x-html="msg.text" class="space-y-1.5"></div>

                        <!-- Attached Products inside bubble -->
                        <template x-if="msg.products && msg.products.length > 0">
                            <div class="mt-4 space-y-3.5">
                                <template x-for="p in msg.products" :key="p.id">
                                    <div class="bg-white p-3.5 rounded-2xl border border-slate-100 flex gap-3.5 items-center shadow-sm hover:shadow-md hover:border-blue-100 transition-all duration-300 relative overflow-hidden group">
                                        <!-- Best Seller Badge tag -->
                                        <div class="absolute top-0 right-0 bg-blue-50 text-blue-600 text-[9px] font-black uppercase tracking-widest px-2.5 py-1 rounded-bl-xl border-l border-b border-blue-100">
                                            PILIHAN TERBAIK
                                        </div>

                                        <div class="w-14 h-14 rounded-xl bg-slate-100 overflow-hidden shrink-0 border border-slate-100 shadow-inner group-hover:scale-105 transition-transform duration-300">
                                            <template x-if="p.image">
                                                <img :src="p.image" :alt="p.name" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!p.image">
                                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                </div>
                                            </template>
                                        </div>
                                        <div class="flex-1 min-w-0 pr-10">
                                            <h4 class="text-xs md:text-sm font-black text-slate-900 truncate" x-text="p.name"></h4>
                                            <p class="text-[11px] md:text-xs text-slate-500 font-medium line-clamp-1 mt-0.5" x-text="p.description || 'Grosir kaos kaki berkualitas'"></p>
                                            <p class="text-xs md:text-sm text-blue-600 font-black mt-1" x-text="'Rp ' + Number(p.price).toLocaleString('id-ID')"></p>
                                        </div>
                                        <button 
                                            @click="openOrderForm(p)"
                                            class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-black uppercase tracking-wider shrink-0 shadow-md shadow-blue-500/10 hover:shadow-blue-500/20 active:scale-90 transition-all duration-200"
                                        >
                                            Beli
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                    <!-- Time/Meta info -->
                    <span class="text-[10px] text-slate-500 mt-1.5 px-1 font-bold" x-text="msg.time"></span>
                </div>
            </template>

            <div 
                x-show="state === 'checkout'"
                class="bg-white p-6 rounded-3xl border border-slate-100 shadow-[0_15px_40px_rgba(0,0,0,0.06)] space-y-4.5 reveal-up"
            >
                <div class="flex justify-between items-center pb-2.5 border-b border-slate-100">
                    <h4 class="text-xs md:text-sm font-extrabold text-slate-800 uppercase tracking-wider font-display">Form Pemesanan Cepat</h4>
                    <button @click="state = 'chat'" class="text-[11px] text-slate-400 hover:text-slate-600 font-black uppercase">Batal</button>
                </div>
                <div class="p-3.5 bg-blue-50/50 rounded-2xl flex gap-3.5 items-center border border-blue-100/30">
                    <div class="w-14 h-14 rounded-xl bg-slate-200 overflow-hidden shrink-0 border border-white shadow-inner">
                        <img :src="selectedProduct.image" x-show="selectedProduct.image" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 min-w-0">
                        <span class="text-[9px] font-black text-blue-600 uppercase bg-blue-100 px-2 py-0.75 rounded-md">Produk Pilihan</span>
                        <h5 class="text-xs md:text-sm font-bold text-slate-900 truncate mt-1" x-text="selectedProduct.name"></h5>
                        <p class="text-xs md:text-sm text-blue-600 font-black mt-0.5" x-text="'Rp ' + Number(selectedProduct.price).toLocaleString('id-ID')"></p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1.5">Nama Lengkap</label>
                        <input type="text" x-model="form.name" class="w-full bg-slate-50 border border-slate-200/80 focus:border-blue-500 focus:ring-1 focus:ring-blue-500/30 rounded-xl px-4 py-3 text-xs md:text-sm font-bold text-slate-800 outline-none transition-all" placeholder="Budi Santoso">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1.5">No. WhatsApp / HP</label>
                        <input type="text" x-model="form.phone" class="w-full bg-slate-50 border border-slate-200/80 focus:border-blue-500 focus:ring-1 focus:ring-blue-500/30 rounded-xl px-4 py-3 text-xs md:text-sm font-bold text-slate-800 outline-none transition-all" placeholder="08123456789">
                    </div>
                    <div class="grid grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 tracking-widest uppercase mb-1.5">Jumlah (Lusin)</label>
                            <input type="number" x-model.number="form.qty" min="1" class="w-full bg-slate-50 border border-slate-200/80 focus:border-blue-500 focus:ring-1 focus:ring-blue-500/30 rounded-xl px-4 py-3 text-xs md:text-sm font-black text-slate-800 outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 tracking-widest uppercase mb-1.5">Total Harga</label>
                            <div class="w-full bg-slate-100 rounded-xl px-4 py-3 text-xs md:text-sm font-black text-blue-600 border border-slate-200/30 flex items-center justify-center" x-text="'Rp ' + Number(selectedProduct.price * (form.qty || 1)).toLocaleString('id-ID')"></div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 tracking-widest uppercase mb-1.5">Alamat Kirim Lengkap</label>
                        <textarea x-model="form.address" rows="2" class="w-full bg-slate-50 border border-slate-200/80 focus:border-blue-500 focus:ring-1 focus:ring-blue-500/30 rounded-xl px-4 py-3 text-xs md:text-sm font-medium text-slate-800 outline-none transition-all resize-none" placeholder="Jalan Raya Bogor No. 45, Jakarta Timur"></textarea>
                    </div>
                </div>

                <button 
                    @click="processPayment()"
                    :disabled="isSubmitting"
                    class="w-full py-4 bg-gradient-to-r from-blue-600 to-[#00C9FF] hover:opacity-95 disabled:opacity-50 text-white rounded-xl text-xs font-black uppercase tracking-wider shadow-lg shadow-blue-500/20 flex items-center justify-center gap-2 transition-all active:scale-98"
                >
                    <svg class="w-4 h-4 animate-spin" x-show="isSubmitting" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span x-text="isSubmitting ? 'Memproses...' : 'Lanjutkan Pembayaran'"></span>
                </button>
            </div>

            <!-- Virtual Bank Transfer / Simulation Payment Gateway (Shown when state is 'mock_payment') -->
            <div 
                x-show="state === 'mock_payment'"
                class="bg-[#0b1329] text-white p-6 rounded-[2rem] border border-white/10 shadow-[0_20px_50px_rgba(0,0,0,0.4)] space-y-4.5 reveal-up"
            >
                <div class="text-center space-y-2">
                    <span class="inline-block text-[10px] font-black uppercase tracking-[0.25em] bg-[#00C9FF]/20 text-[#00C9FF] px-3.5 py-1.5 rounded-full border border-[#00C9FF]/25 shadow-inner">Midtrans Sandbox Simulator</span>
                    <h4 class="text-sm font-extrabold tracking-wide uppercase font-display">Virtual Account Transfer</h4>
                    <p class="text-xs text-slate-400 font-medium leading-relaxed">Pengujian transaksi instan gerbang pembayaran Midtrans.</p>
                </div>

                <!-- Sleek Virtual Card design -->
                <div class="bg-gradient-to-br from-white/10 to-white/5 border border-white/10 rounded-2.5xl p-5 space-y-3.5 relative overflow-hidden shadow-inner">
                    <div class="absolute -bottom-10 -right-10 w-24 h-24 bg-[#00C9FF]/10 rounded-full blur-xl"></div>
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] text-slate-400 uppercase tracking-wider font-light">Merchant</span>
                        <span class="text-[11px] font-bold text-white uppercase tracking-wider">SDM Pusat Kaos Kaki Socks</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] text-slate-400 uppercase tracking-wider font-light">Tagihan ID</span>
                        <span class="text-[11px] font-mono text-blue-300 font-bold" x-text="'ORD-' + mockOrderData.order_id"></span>
                    </div>
                    <div class="border-t border-white/5 pt-3 flex justify-between items-center">
                        <span class="text-[10px] text-slate-400 uppercase tracking-wider font-light">Total Pembayaran</span>
                        <span class="text-lg font-black text-[#00C9FF]" x-text="'Rp ' + Number(mockOrderData.total_price).toLocaleString('id-ID')"></span>
                    </div>
                </div>

                <div class="space-y-3.5">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Pilih Bank Simulasi</label>
                        <div class="relative">
                            <select class="w-full bg-white/5 border border-white/15 focus:border-[#00C9FF] rounded-xl px-4 py-3 text-xs md:text-sm font-bold text-white outline-none appearance-none transition-colors">
                                <option value="bca" class="bg-slate-950">BCA Virtual Account</option>
                                <option value="mandiri" class="bg-slate-950">Mandiri Bill Payment</option>
                                <option value="bni" class="bg-slate-950">BNI Virtual Account</option>
                                <option value="gopay" class="bg-slate-950">QRIS / Gopay</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Nomor Rekening Virtual</label>
                        <div class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3.5 font-mono text-xs md:text-sm font-black text-[#00C9FF] flex justify-between items-center border-dashed">
                            <span class="tracking-widest">88012081234567890</span>
                            <span class="text-[9px] uppercase tracking-widest bg-[#00C9FF]/20 text-[#00C9FF] px-2.5 py-1.5 rounded font-sans font-black shadow-sm cursor-pointer hover:bg-[#00C9FF]/30 transition-colors">Copy</span>
                        </div>
                    </div>
                </div>

                <button 
                    @click="confirmMockPayment()"
                    :disabled="isSubmitting"
                    class="w-full py-4 bg-[#00C9FF] hover:bg-[#00b0e0] text-slate-950 rounded-xl text-xs font-black uppercase tracking-wider flex items-center justify-center gap-2 transition-all shadow-lg shadow-[#00C9FF]/20 active:scale-98"
                >
                    <svg class="w-4 h-4 animate-spin" x-show="isSubmitting" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span x-text="isSubmitting ? 'Memproses Transfer VA...' : 'Selesaikan Pembayaran'"></span>
                </button>
            </div>
        </div>

        <!-- Quick Action Chips -->
        <div 
            x-show="state === 'chat'"
            class="px-5 py-3.5 border-t border-slate-100 bg-white flex gap-2.5 overflow-x-auto custom-scrollbar shrink-0"
        >
            <template x-for="chip in chips" :key="chip.text">
                <button 
                    @click="handleChipClick(chip)"
                    class="shrink-0 px-4 py-2.5 rounded-full border border-slate-200 hover:border-blue-500 hover:bg-blue-50/50 text-xs font-extrabold text-slate-700 hover:text-blue-600 shadow-sm hover:shadow hover:-translate-y-0.5 transition-all duration-300"
                    x-text="chip.text"
                ></button>
            </template>
        </div>

        <!-- Chat Input Bar -->
        <div 
            x-show="state === 'chat'"
            class="p-4.5 border-t border-slate-100 bg-white flex items-center gap-2.5 shrink-0"
        >
            <input 
                type="text" 
                x-model="userInput"
                @keydown.enter="sendUserMessage()"
                class="flex-1 bg-slate-50 border border-slate-200/80 focus:border-blue-500 focus:ring-1 focus:ring-blue-500/30 rounded-full px-5 py-3.5 text-xs md:text-sm font-bold text-slate-800 outline-none transition-all placeholder-slate-400"
                placeholder="Tulis pesan seputar kaos kaki..."
            >
            <button 
                @click="sendUserMessage()"
                class="w-11 h-11 rounded-full bg-blue-600 hover:bg-blue-700 text-white flex items-center justify-center shadow-md shadow-blue-500/10 hover:scale-105 active:scale-95 transition-all"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </button>
        </div>
    </div>
</div>

<!-- Dynamic Chatbot JS Logic -->
<script>
    if (typeof window.initChatbot === 'undefined') {
        window.initChatbot = function() {
            return {
                isOpen: false,
                userInput: '',
                state: 'chat', // 'chat', 'checkout', 'mock_payment'
                isSubmitting: false,
                
                selectedProduct: {
                    id: null,
                    name: '',
                    price: 0,
                    image: ''
                },

                form: {
                    name: '',
                    phone: '',
                    address: '',
                    qty: 1,
                    notes: ''
                },

                mockOrderData: {
                    order_id: null,
                    total_price: 0
                },

                chips: [
                    { text: '🙋 Tanya Model Kaos Kaki', tag: 'recommend' },
                    { text: '🔥 Kaos Kaki Paling Laris', tag: 'bestseller' },
                    { text: '📦 Cara Pemesanan', tag: 'how_to_order' },
                    { text: '💬 Hubungi Sales', tag: 'sales' }
                ],

                messages: [
                    {
                        sender: 'bot',
                        text: 'Halo! Selamat datang di <b>SDM Pusat Kaos Kaki</b>! 🧦<br><br>Saya asisten virtual Anda. Ada yang bisa saya bantu hari ini? Anda bisa menanyakan rekomendasi jenis kaos kaki, produk paling laris, atau melakukan pemesanan langsung dari sini!',
                        time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
                    }
                ],

                toggleChat() {
                    this.isOpen = !this.isOpen;
                    if (this.isOpen) {
                        this.scrollChatToBottom();
                    }
                },

                scrollChatToBottom() {
                    this.$nextTick(() => {
                        let box = this.$refs.messagesBox;
                        box.scrollTop = box.scrollHeight;
                    });
                },

                handleChipClick(chip) {
                    this.addMessage('user', chip.text);

                    setTimeout(() => {
                        if (chip.tag === 'recommend') {
                            this.addMessage('bot', 'Kami memproduksi berbagai macam kaos kaki berkualitas tinggi dengan desain rajut komputerisasi:<br><br>1. 🎓 <b>Kaos Kaki Sekolah:</b> Putih polos, telapak hitam, SD, SMP, SMA.<br>2. ⚽ <b>Kaos Kaki Olahraga:</b> Tebal, menyerap keringat, awet.<br>3. 👔 <b>Kaos Kaki Kantor / Formal:</b> Nyaman, bahan premium.<br>4. 🎨 <b>Kaos Kaki Kustom Desain:</b> Logo sekolah atau komunitas Anda sendiri.');
                        } 
                        else if (chip.tag === 'bestseller') {
                            let products = window.chatbotProducts || [];
                            let text = 'Ini adalah beberapa produk paling laris dan diminati oleh mitra/agen kami saat ini:';
                            
                            this.addMessage('bot', text, products.slice(0, 3));
                        }
                        else if (chip.tag === 'how_to_order') {
                            this.addMessage('bot', '<b>Cara pemesanan sangat mudah:</b><br><br>1. Anda bisa memesan langsung melalui asisten chat ini dengan mengeklik tombol <b>Beli</b> pada kartu produk yang saya tampilkan.<br>2. Isi nama, alamat kirim, jumlah pesanan, lalu bayar secara instan menggunakan <b>Midtrans (GoPay, Virtual Account, Transfer Bank)</b>.<br>3. Setelah pembayaran sukses, pesanan Anda akan langsung diproses di pabrik kami!');
                        }
                        else if (chip.tag === 'sales') {
                            this.addMessage('bot', 'Ingin berdiskusi mengenai pemesanan khusus dengan logo kustom atau pembelian partai besar?<br><br>Silakan hubungi sales kami melalui WhatsApp di: <a href="https://wa.me/6281234567890?text=Halo%20SDM%20%26%20NGR,%20saya%20tertarik%20pemesanan%20kaos%20kaki%20skala%20besar" target="_blank" class="text-blue-600 underline font-bold">0812-3456-7890</a>.');
                        }
                    }, 600);
                },

                sendUserMessage() {
                    if (this.userInput.trim() === '') return;

                    let input = this.userInput;
                    this.addMessage('user', input);
                    this.userInput = '';

                    // Add dynamic typing animation bubble
                    let typingId = 'typing_' + Date.now();
                    this.messages.push({
                        id: typingId,
                        sender: 'bot',
                        text: '<div class="flex items-center gap-1.5 py-1"><span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></span><span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0.25s"></span><span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0.4s"></span></div>',
                        products: [],
                        time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
                    });
                    this.scrollChatToBottom();

                    // Query the secure backend Gemini endpoint
                    fetch('/api/chatbot/chat', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ message: input })
                    })
                    .then(res => res.json())
                    .then(data => {
                        // Remove typing animation
                        this.messages = this.messages.filter(m => m.id !== typingId);
                        
                        if (data.success && data.reply) {
                            // Check if the query specifically triggers recommendations locally to show rich products cards
                            let query = input.toLowerCase();
                            let products = window.chatbotProducts || [];
                            let matchedProducts = [];

                            if (query.includes('sekolah') || query.includes('putih') || query.includes('hitam')) {
                                matchedProducts = products.filter(p => p.name.toLowerCase().includes('sekolah') || p.description.toLowerCase().includes('sekolah'));
                            } else if (query.includes('laris') || query.includes('laku') || query.includes('terlaris') || query.includes('rekomendasi')) {
                                matchedProducts = products.slice(0, 3);
                            } else if (query.includes('olahraga') || query.includes('sport') || query.includes('bola')) {
                                matchedProducts = products.filter(p => p.name.toLowerCase().includes('olahraga') || p.name.toLowerCase().includes('sport'));
                            } else if (query.includes('kantor') || query.includes('formal') || query.includes('dewasa')) {
                                matchedProducts = products.filter(p => p.name.toLowerCase().includes('kantor') || p.name.toLowerCase().includes('kerja'));
                            }

                            this.addMessage('bot', data.reply, matchedProducts);
                        } else {
                            this.triggerOfflineFallback(input, typingId);
                        }
                    })
                    .catch(err => {
                        // Remove typing animation and call local rule matcher
                        this.messages = this.messages.filter(m => m.id !== typingId);
                        this.triggerOfflineFallback(input, typingId);
                    });
                },

                triggerOfflineFallback(input, typingId) {
                    let products = window.chatbotProducts || [];
                    let query = input.toLowerCase();

                    if (query.includes('sekolah') || query.includes('putih') || query.includes('hitam')) {
                        let matched = products.filter(p => p.name.toLowerCase().includes('sekolah') || p.description.toLowerCase().includes('sekolah'));
                        this.addMessage('bot', 'Berikut adalah rekomendasi kaos kaki <b>Sekolah</b> terbaik dari kami yang sesuai dengan pencarian Anda:', matched);
                    } 
                    else if (query.includes('laris') || query.includes('laku') || query.includes('terlaris') || query.includes('rekomendasi')) {
                        this.addMessage('bot', 'Berikut adalah produk <b>Kaos Kaki Terlaris</b> kami langsung dari pabrik dengan jaminan kualitas terbaik:', products.slice(0, 3));
                    }
                    else if (query.includes('olahraga') || query.includes('sport') || query.includes('bola')) {
                        let matched = products.filter(p => p.name.toLowerCase().includes('olahraga') || p.name.toLowerCase().includes('sport'));
                        this.addMessage('bot', 'Tentu, ini adalah beberapa pilihan kaos kaki <b>Olahraga</b> terbaik kami yang tebal, elastis, dan nyaman:', matched);
                    }
                    else if (query.includes('kantor') || query.includes('formal') || query.includes('dewasa')) {
                        let matched = products.filter(p => p.name.toLowerCase().includes('kantor') || p.name.toLowerCase().includes('kerja'));
                        this.addMessage('bot', 'Ini adalah koleksi kaos kaki <b>Kantor & Formal</b> premium kami dengan tekstur rajut yang mewah:', matched);
                    }
                    else if (query.includes('halo') || query.includes('selamat') || query.includes('pagi') || query.includes('siang') || query.includes('sore')) {
                        this.addMessage('bot', 'Halo! Adakah tipe kaos kaki tertentu yang ingin Anda cari hari ini? Tulis saja seperti "kaos kaki sekolah" atau "kaos kaki terlaris" untuk mendapatkan rekomendasi produk instan!');
                    }
                    else {
                        this.addMessage('bot', 'Maaf, asisten kami sedang tidak terhubung. Namun, Anda bisa melihat beberapa produk unggulan kami berikut ini:', products.slice(0, 2));
                    }
                },

                addMessage(sender, text, products = []) {
                    this.messages.push({
                        sender: sender,
                        text: text,
                        products: products,
                        time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
                    });
                    this.scrollChatToBottom();
                },

                openOrderForm(product) {
                    this.selectedProduct = product;
                    this.form.name = '';
                    this.form.phone = '';
                    this.form.address = '';
                    this.form.qty = 1;
                    this.form.notes = '';
                    this.state = 'checkout';
                    this.isOpen = true;
                    this.scrollChatToBottom();
                },

                processPayment() {
                    if (!this.form.name || !this.form.phone || !this.form.address) {
                        alert('Harap lengkapi semua kolom form pemesanan!');
                        return;
                    }

                    this.isSubmitting = true;

                    fetch('/api/checkout', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            product_id: this.selectedProduct.id,
                            quantity: this.form.qty,
                            customer_name: this.form.name,
                            customer_phone: this.form.phone,
                            customer_address: this.form.address,
                            notes: this.form.notes
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.isSubmitting = false;
                        
                        if (data.success) {
                            if (data.is_mock) {
                                // Open simulator payment gateway
                                this.mockOrderData.order_id = data.order_id;
                                this.mockOrderData.total_price = data.total_price;
                                this.state = 'mock_payment';
                            } else {
                                // Real Midtrans Snap redirect/token handler
                                if (typeof snap !== 'undefined') {
                                    snap.pay(data.snap_token, {
                                        onSuccess: (result) => {
                                            this.confirmRealPayment(data.order_id);
                                        },
                                        onPending: (result) => {
                                            alert('Pembayaran tertunda, silakan selesaikan tagihan Anda.');
                                        },
                                        onError: (result) => {
                                            alert('Pembayaran gagal, silakan coba lagi.');
                                        }
                                    });
                                } else {
                                    // Redirect to redirect_url if Snap JS library is missing
                                    window.open(data.redirect_url, '_blank');
                                }
                            }
                        } else {
                            alert(data.message || 'Gagal membuat pesanan.');
                        }
                    })
                    .catch(err => {
                        this.isSubmitting = false;
                        alert('Terjadi kesalahan koneksi server.');
                    });
                },

                confirmMockPayment() {
                    this.isSubmitting = true;

                    fetch(`/api/checkout/${this.mockOrderData.order_id}/complete`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.isSubmitting = false;
                        this.state = 'chat';
                        this.addMessage('bot', '🎉 <b>PEMBAYARAN SIMULASI BERHASIL!</b><br><br>Terima kasih <b>' + this.form.name + '</b>, pembayaran Anda sejumlah <b>Rp ' + Number(this.mockOrderData.total_price).toLocaleString('id-ID') + '</b> telah kami terima dengan sukses.<br><br>Pesanan Anda telah masuk ke sistem antrean pabrik kami. Anda bisa memantau status pesanan langsung melalui admin panel.');
                    })
                    .catch(err => {
                        this.isSubmitting = false;
                        alert('Gagal menyelesaikan pembayaran simulasi.');
                    });
                },

                confirmRealPayment(orderId) {
                    fetch(`/api/checkout/${orderId}/complete`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.state = 'chat';
                        this.addMessage('bot', '🎉 <b>PEMBAYARAN MIDTRANS BERHASIL!</b><br><br>Terima kasih, pembayaran Anda telah berhasil kami terima secara real-time. Pesanan Anda telah resmi dijadwalkan untuk pengiriman di pabrik kami!');
                    });
                }
            };
        }
    }
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
        height: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 99px;
    }
</style>
