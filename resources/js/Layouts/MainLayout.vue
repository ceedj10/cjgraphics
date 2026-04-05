<template>
    <div class="min-h-screen bg-neutral-950 text-white">
        <!-- Navigation -->
        <nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-500"
             :class="scrolled ? 'bg-neutral-950/95 backdrop-blur-md shadow-lg' : 'bg-transparent'">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    <Link href="/" class="text-2xl font-serif tracking-wide text-white hover:text-amber-400 transition-colors">
                        CJ<span class="text-amber-400">graphics</span>
                    </Link>

                    <!-- Desktop nav -->
                    <div class="hidden md:flex items-center gap-8">
                        <Link v-for="link in navLinks" :key="link.href"
                              :href="link.href"
                              class="relative text-sm uppercase tracking-widest font-light transition-colors duration-300"
                              :class="isActive(link.href) ? 'text-amber-400' : 'text-neutral-300 hover:text-white'">
                            {{ link.label }}
                            <span v-if="isActive(link.href)"
                                  class="absolute -bottom-1 left-0 right-0 h-px bg-amber-400"></span>
                        </Link>
                    </div>

                    <!-- Mobile menu button -->
                    <button @click="mobileOpen = !mobileOpen" class="md:hidden text-white p-2">
                        <svg v-if="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg v-else class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile menu -->
            <transition
                enter-active-class="transition duration-300 ease-out"
                enter-from-class="opacity-0 -translate-y-4"
                enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition duration-200 ease-in"
                leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 -translate-y-4">
                <div v-if="mobileOpen" class="md:hidden bg-neutral-950/98 backdrop-blur-lg border-t border-neutral-800">
                    <div class="px-6 py-6 space-y-4">
                        <Link v-for="link in navLinks" :key="link.href"
                              :href="link.href"
                              @click="mobileOpen = false"
                              class="block text-lg font-light tracking-wide transition-colors"
                              :class="isActive(link.href) ? 'text-amber-400' : 'text-neutral-300'">
                            {{ link.label }}
                        </Link>
                    </div>
                </div>
            </transition>
        </nav>

        <!-- Main content -->
        <main>
            <slot />
        </main>

        <!-- Footer -->
        <footer class="bg-neutral-900 border-t border-neutral-800">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    <div>
                        <h3 class="text-xl font-serif mb-4">CJ<span class="text-amber-400">graphics</span></h3>
                        <p class="text-neutral-400 font-light leading-relaxed">
                            Professionell drönarfotografering och film. Vi fångar ditt företag, din fastighet och dina projekt från ovan.
                        </p>
                    </div>
                    <div>
                        <h4 class="text-sm uppercase tracking-widest text-amber-400 mb-4">Navigation</h4>
                        <div class="space-y-3">
                            <Link v-for="link in navLinks" :key="link.href"
                                  :href="link.href"
                                  class="block text-neutral-400 hover:text-white transition-colors font-light">
                                {{ link.label }}
                            </Link>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-sm uppercase tracking-widest text-amber-400 mb-4">Kontakt</h4>
                        <div class="space-y-3 text-neutral-400 font-light">
                            <p>Christian Jönsson</p>
                            <p>Skåne, Sverige</p>
                            <a href="mailto:christian@cjgraphics.se" class="block hover:text-white transition-colors">christian@cjgraphics.se</a>
                        </div>
                    </div>
                </div>
                <div class="border-t border-neutral-800 mt-12 pt-8 text-center text-neutral-500 text-sm font-light">
                    &copy; {{ new Date().getFullYear() }} CJ Graphics. Alla rättigheter förbehållna.
                </div>
            </div>
        </footer>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { usePage } from '@inertiajs/vue3';

const mobileOpen = ref(false);
const scrolled = ref(false);

const navLinks = [
    { href: '/', label: 'Hem' },
    { href: '/projekt', label: 'Projekt' },
    { href: '/tjanster', label: 'Tjänster' },
    { href: '/kontakt', label: 'Kontakt' },
];

const isActive = (href) => {
    const currentUrl = usePage().url;
    if (href === '/') return currentUrl === '/';
    return currentUrl.startsWith(href);
};

const handleScroll = () => {
    scrolled.value = window.scrollY > 50;
};

onMounted(() => {
    window.addEventListener('scroll', handleScroll);
    handleScroll();
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});
</script>
