<template>
    <MainLayout>
        <!-- Hero -->
        <section class="pt-32 pb-20 px-6">
            <div class="max-w-6xl mx-auto">
                <p class="text-amber-400 text-sm uppercase tracking-[0.3em] mb-4 font-light">Portfolio</p>
                <h1 class="text-5xl md:text-6xl font-serif mb-6">Våra <span class="italic text-amber-400">projekt</span></h1>
                <p class="text-neutral-400 font-light text-lg max-w-2xl leading-relaxed">
                    Ett urval av våra uppdrag. Från gårdar och fastigheter till byggprojekt och kyrkor.
                </p>
            </div>
        </section>

        <!-- Filter tabs -->
        <section class="px-6 pb-8">
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-wrap gap-4">
                    <button v-for="cat in categories" :key="cat.value"
                            @click="activeCategory = cat.value"
                            class="px-6 py-2 text-sm uppercase tracking-wider font-light border transition-all duration-300"
                            :class="activeCategory === cat.value
                                ? 'border-amber-400 bg-amber-400 text-neutral-950'
                                : 'border-neutral-700 text-neutral-400 hover:border-neutral-500'">
                        {{ cat.label }}
                    </button>
                </div>
            </div>
        </section>

        <!-- Project grid -->
        <section class="px-6 pb-32">
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-for="project in filteredProjects" :key="project.title"
                         class="group relative overflow-hidden aspect-[4/3] bg-neutral-800 cursor-pointer">
                        <img :src="project.image" :alt="project.title" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" />
                        <div class="absolute inset-0 bg-gradient-to-t from-neutral-950 via-neutral-950/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-6 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500">
                            <p class="text-amber-400 text-xs uppercase tracking-wider mb-1">{{ project.category }}</p>
                            <h3 class="text-lg font-serif">{{ project.title }}</h3>
                            <p class="text-neutral-400 text-sm font-light mt-1">{{ project.description }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="py-24 px-6 bg-neutral-900 text-center">
            <h2 class="text-3xl md:text-4xl font-serif mb-6">Har du ett projekt i åtanke?</h2>
            <p class="text-neutral-400 font-light mb-10 max-w-xl mx-auto">
                Vi hjälper dig gärna att dokumentera och fånga ditt projekt från ovan.
            </p>
            <Link href="/kontakt"
                  class="inline-block px-8 py-4 bg-amber-400 text-neutral-950 font-medium uppercase tracking-wider text-sm hover:bg-amber-300 transition-all duration-300">
                Kontakta oss
            </Link>
        </section>
    </MainLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import MainLayout from '@/Layouts/MainLayout.vue';

const activeCategory = ref('alla');

const categories = [
    { value: 'alla', label: 'Alla' },
    { value: 'fastighet', label: 'Fastigheter' },
    { value: 'byggprojekt', label: 'Byggprojekt' },
    { value: 'gård', label: 'Gårdar' },
    { value: 'kyrka', label: 'Kyrkor' },
];

const projects = [
    { title: 'Plantskola i Blekinge', category: 'gård', description: 'Överblick av plantskoleverkamhet', image: '/images/project-gard-simrishamn.jpg' },
    { title: 'Lantbruksfastighet Skepparslöv', category: 'fastighet', description: 'Flygfoto av lantbruksfastighet i Skepparslöv', image: '/images/project-lantbruksfastighet-skepparslov.jpg' },
    { title: 'Granskog', category: 'skog', description: 'Flygfoto av granskog', image: '/images/project-granskog.jpg' },
    { title: 'Rondell Simrishamn', category: 'byggprojekt', description: 'Dokumentering under uppförande', image: '/images/project-rondell-simrishamn.jpg' },
    { title: 'Åkermark', category: 'gård', description: 'Panorama över åkermark', image: '/images/project-lantgard-tomelilla.jpg' },
    { title: 'Lantbruksfastighet', category: 'fastighet', description: 'Lantbruksfastighet från ovan', image: '/images/project-herrgard-osterlen.jpg' },
    { title: 'Vemmentorpasjön', category: 'sjö', description: 'Flygfoto av Vemmentorpasjön', image: '/images/project-vementorpasjon.jpg' },
    { title: 'Hamnen Simrishamn', category: 'fastighet', description: 'Flygbild av hamnen i Simrishamn', image: '/images/project-hamnen-simrishamn.jpg' },
];

const filteredProjects = computed(() => {
    if (activeCategory.value === 'alla') return projects;
    return projects.filter(p => p.category === activeCategory.value);
});
</script>
