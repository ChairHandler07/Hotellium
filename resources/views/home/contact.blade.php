<section id="contact" class="py-24 relative">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-start">
            <div>
                <span class="text-amber-400 text-sm font-semibold tracking-wider uppercase">Contact Us</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-white mt-3 mb-4">Get in Touch</h2>
                <p class="text-slate-400 mb-8">Have a question or special request? We'd love to hear from you. Send us a message and we'll respond promptly.</p>

                @if(session('success'))
                    <div class="glass border border-emerald-500/30 text-emerald-400 px-5 py-3 rounded-xl flex items-center gap-3 mb-6">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Name</label>
                            <input type="text" name="name" class="form-glass" placeholder="Your name" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Email</label>
                            <input type="email" name="email" class="form-glass" placeholder="your@email.com" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Phone (optional)</label>
                        <input type="text" name="phone" class="form-glass" placeholder="09xx xxx xxxx">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Message</label>
                        <textarea name="message" rows="4" class="form-glass" placeholder="Tell us how we can help you..." required></textarea>
                    </div>
                    <button type="submit" class="btn-gold px-6 py-3 rounded-xl font-semibold">Send Message</button>
                </form>
            </div>

            <div class="space-y-6">
                <div class="glass rounded-xl p-6 card-glow">
                    <h3 class="text-lg font-semibold text-white mb-4">Visit Us</h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-amber-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <div>
                                <p class="text-sm font-medium text-white">Address</p>
                                <p class="text-sm text-slate-400">123 Rizal Avenue, Makati City, Metro Manila, Philippines 1200</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-amber-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <div>
                                <p class="text-sm font-medium text-white">Phone</p>
                                <p class="text-sm text-slate-400">+63 (2) 8123 4567</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-amber-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <div>
                                <p class="text-sm font-medium text-white">Email</p>
                                <p class="text-sm text-slate-400">hotellium@gmail.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="glass rounded-xl overflow-hidden h-64 card-glow">
                    <div class="w-full h-full bg-gradient-to-br from-amber-400/10 to-amber-600/10 flex items-center justify-center">
                        <p class="text-slate-500 text-sm">Map integration here</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
