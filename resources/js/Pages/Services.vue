<template>
    <MainLayout>
        <!-- Hero -->
        <section class="pt-32 pb-20 px-6">
            <div class="max-w-6xl mx-auto">
                <p class="text-amber-400 text-sm uppercase tracking-[0.3em] mb-4 font-light">Vad vi gör</p>
                <h1 class="text-5xl md:text-6xl font-serif mb-6">Våra <span class="italic text-amber-400">tjänster</span></h1>
                <p class="text-neutral-400 font-light text-lg max-w-2xl leading-relaxed">
                    Professionell drönarfotografering och filmproduktion för alla typer av behov.
                </p>
            </div>
        </section>

        <!-- Services -->
        <section class="px-6 pb-32">
            <div class="max-w-6xl mx-auto space-y-24">
                <!-- Stillbilder -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="aspect-[4/3] bg-neutral-800 overflow-hidden">
                        <div class="w-full h-full bg-gradient-to-br from-amber-900/20 to-neutral-800 flex items-center justify-center">
                            <svg class="w-20 h-20 text-neutral-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h2 class="text-3xl md:text-4xl font-serif mb-6">Fotografi <span class="italic text-amber-400">från ovan</span></h2>
                        <p class="text-neutral-300 font-light leading-relaxed mb-6">
                            Ett fotografi från ovan säger mer än tusen bilder från marken. Vi levererar högupplösta
                            stillbilder som ger en helt ny överblick av din fastighet.
                        </p>
                        <ul class="space-y-4">
                            <li v-for="item in photoServices" :key="item" class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 mt-2 shrink-0"></span>
                                <span class="text-neutral-400 font-light">{{ item }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Film -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="order-2 lg:order-1">
                        <h2 class="text-3xl md:text-4xl font-serif mb-6">Filmer <span class="italic text-amber-400">från ovan</span></h2>
                        <p class="text-neutral-300 font-light leading-relaxed mb-6">
                            Film ger en snabb uppfattning av hur komplexa projekt ser ut när de är färdigställda.
                            Vi hjälper till med filmning, redigering och leverans av färdig produkt.
                        </p>
                        <ul class="space-y-4">
                            <li v-for="item in filmServices" :key="item" class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 mt-2 shrink-0"></span>
                                <span class="text-neutral-400 font-light">{{ item }}</span>
                            </li>
                        </ul>
                    </div>
                    <div class="order-1 lg:order-2 aspect-[4/3] bg-neutral-800 overflow-hidden">
                        <div class="w-full h-full bg-gradient-to-br from-neutral-800 to-amber-900/20 flex items-center justify-center">
                            <svg class="w-20 h-20 text-neutral-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Dokumentering -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="aspect-[4/3] bg-neutral-800 overflow-hidden">
                        <div class="w-full h-full bg-gradient-to-br from-amber-900/20 to-neutral-800 flex items-center justify-center">
                            <svg class="w-20 h-20 text-neutral-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h2 class="text-3xl md:text-4xl font-serif mb-6">Dokumentering av <span class="italic text-amber-400">projekt</span></h2>
                        <p class="text-neutral-300 font-light leading-relaxed mb-6">
                            Vi erbjuder fotografering av byggprojekt och anläggningar innan, under och efter slutfört arbete.
                            Använd bilderna för webbpublicering eller presentation av projektet.
                        </p>
                        <ul class="space-y-4">
                            <li v-for="item in docServices" :key="item" class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 mt-2 shrink-0"></span>
                                <span class="text-neutral-400 font-light">{{ item }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="py-24 px-6 bg-neutral-900 text-center">
            <h2 class="text-3xl md:text-4xl font-serif mb-6">Intresserad?</h2>
            <p class="text-neutral-400 font-light mb-10 max-w-xl mx-auto">
                Kontakta oss för att diskutera ditt projekt och få en offert.
            </p>
            <Link href="/kontakt"
                  class="inline-block px-8 py-4 bg-amber-400 text-neutral-950 font-medium uppercase tracking-wider text-sm hover:bg-amber-300 transition-all duration-300">
                Kontakta oss
            </Link>
        </section>
    </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';

const photoServices = [
    'Dokumentering av projekt',
    'Fotografering av gård, fastighet eller företag',
    'Fotografering av kyrka',
    'Presentbilder och gåvor',
];

const filmServices = [
    'Reklamfilmer för hemsida och sociala medier',
    'Informationsfilm för konferenser',
    'Dokumentation av byggprojekt',
    'Från filmning till klar produkt',
];

const docServices = [
    'Före, under och efter slutfört arbete',
    'Webbpublicering och presentationer',
    'Regelbunden uppföljning av byggprojekt',
    'Historisk dokumentation',
];
</script>
