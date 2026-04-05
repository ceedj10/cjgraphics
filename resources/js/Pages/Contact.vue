<template>
    <MainLayout>
        <!-- Hero -->
        <section class="pt-32 pb-20 px-6">
            <div class="max-w-6xl mx-auto">
                <p class="text-amber-400 text-sm uppercase tracking-[0.3em] mb-4 font-light">Hör av dig</p>
                <h1 class="text-5xl md:text-6xl font-serif mb-6">Kontakta <span class="italic text-amber-400">oss</span></h1>
                <p class="text-neutral-400 font-light text-lg max-w-2xl leading-relaxed">
                    Intresserad av drönarfoto eller film? Kontakta oss så berättar vi mer om hur vi kan hjälpa dig.
                </p>
            </div>
        </section>

        <!-- Contact content -->
        <section class="px-6 pb-32">
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                    <!-- Contact form -->
                    <div>
                        <h2 class="text-2xl font-serif mb-8">Skicka ett <span class="text-amber-400">meddelande</span></h2>
                        <form @submit.prevent="submitForm" class="space-y-6">
                            <div>
                                <label class="block text-sm uppercase tracking-wider text-neutral-400 mb-2 font-light">Namn</label>
                                <input v-model="form.name" type="text" required
                                       class="w-full bg-neutral-900 border border-neutral-700 px-4 py-3 text-white font-light focus:border-amber-400 focus:outline-none transition-colors">
                            </div>
                            <div>
                                <label class="block text-sm uppercase tracking-wider text-neutral-400 mb-2 font-light">E-post</label>
                                <input v-model="form.email" type="email" required
                                       class="w-full bg-neutral-900 border border-neutral-700 px-4 py-3 text-white font-light focus:border-amber-400 focus:outline-none transition-colors">
                            </div>
                            <div>
                                <label class="block text-sm uppercase tracking-wider text-neutral-400 mb-2 font-light">Telefon</label>
                                <input v-model="form.phone" type="tel"
                                       class="w-full bg-neutral-900 border border-neutral-700 px-4 py-3 text-white font-light focus:border-amber-400 focus:outline-none transition-colors">
                            </div>
                            <div>
                                <label class="block text-sm uppercase tracking-wider text-neutral-400 mb-2 font-light">Meddelande</label>
                                <textarea v-model="form.message" rows="5" required
                                          class="w-full bg-neutral-900 border border-neutral-700 px-4 py-3 text-white font-light focus:border-amber-400 focus:outline-none transition-colors resize-none"></textarea>
                            </div>
                            <button type="submit"
                                    class="w-full px-8 py-4 bg-amber-400 text-neutral-950 font-medium uppercase tracking-wider text-sm hover:bg-amber-300 transition-all duration-300">
                                Skicka meddelande
                            </button>
                        </form>
                        <p v-if="submitted" class="mt-4 text-green-400 font-light">Tack! Vi hör av oss så snart vi kan.</p>
                    </div>

                    <!-- Contact info -->
                    <div class="lg:pl-8">
                        <h2 class="text-2xl font-serif mb-8">Kontakt<span class="text-amber-400">information</span></h2>
                        <div class="space-y-8">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 text-amber-400 shrink-0 mt-1">
                                    <svg class="w-full h-full" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-serif mb-1">Christian Jönsson</h3>
                                    <p class="text-neutral-400 font-light">Fotograf & pilot</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 text-amber-400 shrink-0 mt-1">
                                    <svg class="w-full h-full" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-serif mb-1">Plats</h3>
                                    <p class="text-neutral-400 font-light">Sonnarp, Örkelljunga</p>
                                    <p class="text-neutral-500 font-light text-sm">Vi täcker hela Skåne och södra Sverige</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 text-amber-400 shrink-0 mt-1">
                                    <svg class="w-full h-full" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-serif mb-1">E-post</h3>
                                    <a href="mailto:christian@cjgraphics.se" class="text-amber-400 font-light hover:text-amber-300 transition-colors">
                                        christian@cjgraphics.se
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Map placeholder -->
                        <div class="mt-12 aspect-video bg-neutral-800 flex items-center justify-center border border-neutral-700">
                            <div class="text-center">
                                <svg class="w-12 h-12 text-neutral-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                </svg>
                                <span class="text-neutral-600 text-sm">Simrishamn, Österlen</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </MainLayout>
</template>

<script setup>
import { ref, reactive } from 'vue';
import MainLayout from '@/Layouts/MainLayout.vue';

const submitted = ref(false);
const form = reactive({
    name: '',
    email: '',
    phone: '',
    message: '',
});

const submitForm = () => {
    submitted.value = true;
    form.name = '';
    form.email = '';
    form.phone = '';
    form.message = '';
};
</script>
