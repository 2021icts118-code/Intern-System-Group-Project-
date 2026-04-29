<footer id="footer" class="bg-slate-950 text-slate-300 py-20 relative overflow-hidden border-t border-slate-800/50">
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-gd-green-500/10 rounded-full blur-[120px] pointer-events-none">
    </div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-[120px] pointer-events-none">
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 mb-16 items-start">
            <div class="max-w-lg">
                <div class="flex items-center gap-4 mb-8">
                    <div class="p-2.5 bg-white rounded-2xl shadow-sm border border-slate-200/50">
                        <img src="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php' || basename($_SERVER['PHP_SELF']) == 'about.php') ? '' : '../../'; ?>assets/images/logo.png"
                            alt="InternSystem Logo" class="h-10 w-auto object-contain">
                    </div>
                    <span class="text-white font-bold text-xl tracking-tight">InternSystem</span>
                </div>
                <p class="text-slate-400 leading-relaxed text-sm antialiased max-w-md">
                    Our platform empowers the next generation of professionals by bridging the gap between academic
                    theory and industry practice. We streamline internship management to help students, companies, and
                    universities achieve excellence together.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-12 lg:justify-items-end">
                <div class="lg:text-left">
                    <h5 class="text-white font-bold text-xs uppercase tracking-[0.2em] mb-6 opacity-60">Location</h5>
                    <div class="flex items-start gap-4 group">
                        <div
                            class="w-8 h-8 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center text-gd-green-500 shrink-0">
                            <i class="ph-thin ph-map-pin text-xl"></i>
                        </div>
                        <span class="text-slate-400 text-sm leading-relaxed">
                            Pampaimadu,<br>
                            Vavuniya, Sri Lanka
                        </span>
                    </div>
                </div>
                <div class="lg:text-left">
                    <h5 class="text-white font-bold text-xs uppercase tracking-[0.2em] mb-6 opacity-60">Connect</h5>
                    <ul class="space-y-4 text-sm">
                        <li class="flex items-center gap-4 group">
                            <div
                                class="w-8 h-8 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center text-gd-green-500 shrink-0">
                                <i class="ph-thin ph-envelope text-lg"></i>
                            </div>
                            <a href="mailto:info@vau.ac.lk"
                                class="text-slate-400 hover:text-white transition-colors">info@vau.ac.lk</a>
                        </li>
                        <li class="flex items-center gap-4 group">
                            <div
                                class="w-8 h-8 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center text-gd-green-500 shrink-0">
                                <i class="ph-thin ph-phone text-lg"></i>
                            </div>
                            <a href="tel:+94242223333" class="text-slate-400 hover:text-white transition-colors">+94 24
                                222 3333</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div
            class="border-t border-slate-800/40 pt-10 flex flex-col md:flex-row justify-between items-center gap-6 text-[10px] uppercase tracking-[0.15em] font-medium text-slate-500">
            <p>&copy; <?php echo date('Y'); ?> INTERNSYSTEM MANAGEMENT. ALL RIGHTS RESERVED.</p>
            <p class="flex items-center gap-2">
                Designed & Developed by <span class="text-slate-300 font-bold">GROUP 30 TEAM</span>
            </p>
        </div>
    </div>
</footer>