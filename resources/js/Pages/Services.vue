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
                        <img src="/images/service-foto.jpg" alt="Drönarfotografi av landskap" class="w-full h-full object-cover" />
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
                        <img src="/images/service-film.jpg" alt="Drönarfilm av landskap" class="w-full h-full object-cover" />
                    </div>
                </div>

                <!-- Dokumentering -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="aspect-[4/3] bg-neutral-800 overflow-hidden">
                        <img src="/images/service-dokumentering.jpg" alt="Dokumentering av byggprojekt" class="w-full h-full object-cover" />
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
