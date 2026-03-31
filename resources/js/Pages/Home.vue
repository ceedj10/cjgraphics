<template>
    <MainLayout>
        <!-- Hero Section -->
        <section class="relative h-screen flex items-center justify-center overflow-hidden">
            <!-- Background with gradient overlay -->
            <div class="absolute inset-0 bg-gradient-to-b from-neutral-950/30 via-neutral-950/50 to-neutral-950"></div>
            <div class="absolute inset-0 bg-[url('/images/hero-bg.jpg')] bg-cover bg-center bg-no-repeat"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-neutral-950/40 via-neutral-950/60 to-neutral-950"></div>

            <div class="relative z-10 text-center max-w-4xl mx-auto px-6">
                <p class="text-amber-400 text-sm uppercase tracking-[0.3em] mb-6 font-light animate-fade-in">Drönarfoto & Film</p>
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-serif font-bold leading-tight mb-8 animate-fade-in-up">
                    Vy från <span class="italic text-amber-400">ovan</span>
                </h1>
                <p class="text-lg md:text-xl text-neutral-300 font-light max-w-2xl mx-auto mb-12 leading-relaxed animate-fade-in-up-delay">
                    Professionell drönarfotografering av din fastighet, ditt företag och dina projekt. Se världen från ett nytt perspektiv.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fade-in-up-delay-2">
                    <Link href="/kontakt"
                          class="px-8 py-4 bg-amber-400 text-neutral-950 font-medium uppercase tracking-wider text-sm hover:bg-amber-300 transition-all duration-300 rounded-none">
                        Boka en fotografering
                    </Link>
                    <Link href="/projekt"
                          class="px-8 py-4 border border-white/30 text-white font-light uppercase tracking-wider text-sm hover:bg-white/10 transition-all duration-300 rounded-none">
                        Se våra projekt
                    </Link>
                </div>
            </div>

            <!-- Scroll indicator -->
            <div class="absolute bottom-10 left-1/2 -translate-x-1/2 animate-bounce">
                <svg class="w-6 h-6 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                </svg>
            </div>
        </section>

        <!-- About Section -->
        <section class="py-32 px-6">
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div>
                        <p class="text-amber-400 text-sm uppercase tracking-[0.3em] mb-4 font-light">Om oss</p>
                        <h2 class="text-4xl md:text-5xl font-serif mb-8 leading-tight">
                            Fånga ditt företag <br><span class="italic text-amber-400">från ovan</span>
                        </h2>
                        <p class="text-neutral-400 font-light leading-relaxed text-lg mb-6">
                            Vem har inte drömt om att flyga? Nu kan vi hjälpa dig med ett av de närmsta substituten.
                            Beställ drönarbilder på din gård, ditt hus, eller ditt företag.
                        </p>
                        <p class="text-neutral-400 font-light leading-relaxed text-lg">
                            Ett fotografi från ovan säger mer än tusen bilder från marken. Vi erbjuder högkvalitativ
                            drönarfotografering och filmproduktion för alla typer av projekt.
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="aspect-[3/4] bg-neutral-800 rounded-sm overflow-hidden group">
                            <div class="w-full h-full bg-gradient-to-br from-amber-900/20 to-neutral-800 flex items-center justify-center">
                                <span class="text-neutral-600 text-sm">Drönarbild 1</span>
                            </div>
                        </div>
                        <div class="aspect-[3/4] bg-neutral-800 rounded-sm overflow-hidden mt-8">
                            <div class="w-full h-full bg-gradient-to-br from-neutral-800 to-amber-900/20 flex items-center justify-center">
                                <span class="text-neutral-600 text-sm">Drönarbild 2</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Preview -->
        <section class="py-32 px-6 bg-neutral-900/50">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-20">
                    <p class="text-amber-400 text-sm uppercase tracking-[0.3em] mb-4 font-light">Våra tjänster</p>
                    <h2 class="text-4xl md:text-5xl font-serif">Vad vi <span class="italic text-amber-400">erbjuder</span></h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div v-for="service in services" :key="service.title"
                         class="group p-8 bg-neutral-900 border border-neutral-800 hover:border-amber-400/30 transition-all duration-500">
                        <div class="w-12 h-12 mb-6 text-amber-400">
                            <svg v-if="service.icon === 'camera'" class="w-full h-full" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <svg v-else-if="service.icon === 'film'" class="w-full h-full" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            <svg v-else class="w-full h-full" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-serif mb-3 group-hover:text-amber-400 transition-colors">{{ service.title }}</h3>
                        <p class="text-neutral-400 font-light leading-relaxed">{{ service.description }}</p>
                    </div>
                </div>

                <div class="text-center mt-12">
                    <Link href="/tjanster"
                          class="inline-block px-8 py-4 border border-amber-400 text-amber-400 font-light uppercase tracking-wider text-sm hover:bg-amber-400 hover:text-neutral-950 transition-all duration-300">
                        Alla tjänster
                    </Link>
                </div>
            </div>
        </section>

        <!-- Testimonial -->
        <section class="py-32 px-6 relative overflow-hidden">
            <div class="absolute inset-0 bg-[url('/images/testimonial-bg.jpg')] bg-cover bg-center bg-fixed opacity-20"></div>
            <div class="relative z-10 max-w-4xl mx-auto text-center">
                <svg class="w-16 h-16 text-amber-400/40 mx-auto mb-8" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10H14.017zM0 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151C7.546 6.068 5.983 8.789 5.983 11h4v10H0z"/>
                </svg>
                <blockquote class="text-xl md:text-2xl font-light leading-relaxed text-neutral-200 mb-8 italic">
                    "Som landskapsarkitekt är det ibland en svårighet att på ett lättförståeligt sätt presentera ett färdigt
                    projekt som är komplext. Med Christian Jönssons högupplösta filmsekvenser från en drönare får man en snabb
                    uppfattning av ett komplext projekt på bara någon minut."
                </blockquote>
                <div>
                    <p class="text-amber-400 font-serif text-lg">Christer Göransson</p>
                    <p class="text-neutral-500 font-light text-sm uppercase tracking-wider mt-1">Mellanrum Landskapsarkitekter</p>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-32 px-6 bg-neutral-900">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-4xl md:text-5xl font-serif mb-6">
                    Ge någon en present med <span class="italic text-amber-400">hög standard</span>
                </h2>
                <p class="text-neutral-400 font-light text-lg max-w-2xl mx-auto mb-12 leading-relaxed">
                    Fotografi från ovan kan vara en fantastisk present. Till exempel för någon som har bott på sin gård i hela livet.
                    Tänk att få se sin gård uppifrån!
                </p>
                <Link href="/kontakt"
                      class="inline-block px-10 py-5 bg-amber-400 text-neutral-950 font-medium uppercase tracking-wider text-sm hover:bg-amber-300 transition-all duration-300">
                    Hör av dig för att få reda på mer
                </Link>
            </div>
        </section>
    </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';

const services = [
    {
        icon: 'camera',
        title: 'Stillbilder från ovan',
        description: 'Högupplösta drönarbilder av fastigheter, gårdar, kyrkor och företag. Perfekt för webbpublicering och presentation.',
    },
    {
        icon: 'film',
        title: 'Film från ovan',
        description: 'Professionell drönarfilm för dokumentation, reklamfilmer och presentationer. Från filmning till klar produkt.',
    },
    {
        icon: 'building',
        title: 'Dokumentering av projekt',
        description: 'Fotografering av byggprojekt och anläggningar innan, under och efter slutfört arbete.',
    },
];
</script>
