<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    doctor: Object,
    weekDays: Array,
    currentDate: String,
});

const selectedDay = ref(props.weekDays[0]);

const selectDay = (day) => {
    selectedDay.value = day;
};

const changeWeek = (direction) => {
    const current = new Date(props.currentDate);
    const daysToAdd = direction === 'next' ? 7 : -7;
    current.setDate(current.getDate() + daysToAdd);
    const nextDate = current.toISOString().split('T')[0];

    router.visit(route('doctors.show', { 
        doctor: props.doctor.slug, 
        date: nextDate 
    }), {
        preserveScroll: true,
        preserveState: false,
    });
};

// --- CAMBIO DE IMAGEN AQUÍ TAMBIÉN ---
const realDoctorPhotos = [
    'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&q=80&w=400&h=400',
    'https://images.unsplash.com/photo-1594824476967-48c8b964273f?auto=format&fit=crop&q=80&w=400&h=400',
    'https://images.unsplash.com/photo-1537368910025-700350fe46c7?auto=format&fit=crop&q=80&w=400&h=400',
    'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&q=80&w=400&h=400',
    'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&q=80&w=400&h=400'
];

// Usamos la misma lógica del ID para que la foto coincida con la del inicio
const doctorImage = realDoctorPhotos[(props.doctor.id - 1) % realDoctorPhotos.length];


const capitalize = (s) => s.charAt(0).toUpperCase() + s.slice(1);

const dateRangeTitle = computed(() => {
    if (!props.weekDays.length) return '';
    const first = props.weekDays[0];
    const last = props.weekDays[props.weekDays.length - 1];
    
    const getMonth = (dateStr) => {
        const date = new Date(dateStr + 'T00:00:00');
        return date.toLocaleDateString('es-ES', { month: 'short' });
    };

    return `${first.day_number} ${getMonth(first.date)} - ${last.day_number} ${getMonth(last.date)}`;
});
</script>

<template>
    <Head :title="doctor.name" />

    <div class="min-h-screen bg-white text-gray-800 font-sans selection:bg-blue-100 selection:text-blue-900">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <Link :href="route('welcome')" class="inline-flex items-center text-gray-500 hover:text-blue-600 transition-colors font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Volver
            </Link>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

                <div class="lg:col-span-4 space-y-8">
                    <div class="aspect-square w-full rounded-2xl overflow-hidden bg-gray-100 shadow-lg relative">
                        <img :src="doctorImage" :alt="doctor.name" class="w-full h-full object-cover transform hover:scale-105 transition duration-500">
                    </div>

                    <div class="bg-blue-50/50 rounded-2xl p-6 border border-blue-100">
                        <h3 class="font-bold text-gray-900 mb-4">Información de Contacto</h3>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="bg-white p-2 rounded-full shadow-sm text-blue-600 mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">Clínica Central - Piso 5</p>
                                    <p class="text-xs text-gray-500">Av. Santander #55-12</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="bg-white p-2 rounded-full shadow-sm text-blue-600 mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">+57 (1) 1234-5678</p>
                                    <p class="text-xs text-gray-500">Lunes a Viernes, 8am - 5pm</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-8">
                    
                    <div class="mb-10">
                        <span class="text-blue-600 font-bold tracking-wide uppercase text-sm mb-2 block">{{ doctor.specialty }}</span>
                        <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4 tracking-tight">{{ doctor.name }}</h1>
                        <p class="text-gray-600 text-lg leading-relaxed mb-8">
                            {{ doctor.bio || 'Especialista con amplia experiencia en el tratamiento de lesiones traumatológicas y ortopédicas.' }}
                        </p>

                        <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-bold mb-1">Horario de Atención</p>
                                <p class="text-gray-900 font-semibold text-lg">8:00 AM - 5:00 PM</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-bold mb-1">Días de Atención</p>
                                <p class="text-gray-900 font-semibold text-lg">Lunes a Viernes</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Próximas Disponibilidades</h2>

                        <div class="flex items-center justify-between mb-6">
                            <button @click="changeWeek('prev')" class="p-2 rounded-full hover:bg-gray-100 text-gray-500 hover:text-blue-600 transition active:scale-95">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            
                            <span class="font-bold text-gray-900 text-lg">{{ dateRangeTitle }}</span>

                            <button @click="changeWeek('next')" class="p-2 rounded-full hover:bg-gray-100 text-gray-500 hover:text-blue-600 transition active:scale-95">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>

                        <div class="grid grid-cols-5 gap-4 mb-8">
                            <button v-for="day in weekDays" :key="day.date"
                                @click="selectDay(day)"
                                class="flex flex-col items-center justify-center py-4 px-2 rounded-xl transition-all duration-200 border"
                                :class="selectedDay.date === day.date 
                                    ? 'bg-blue-600 text-white border-blue-600 shadow-md transform scale-105' 
                                    : 'bg-gray-50 text-gray-600 border-transparent hover:bg-gray-100'">
                                
                                <span class="text-xs font-bold uppercase tracking-wider mb-1 opacity-80">
                                    {{ capitalize(day.day_name).slice(0, 3) }}
                                </span>
                                <span class="text-2xl font-bold">
                                    {{ day.day_number }}
                                </span>
                            </button>
                        </div>

                        <p class="text-sm font-semibold text-gray-900 mb-4">Selecciona horario disponible</p>

                        <div v-if="selectedDay && selectedDay.slots.length > 0" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-3">
                            <Link v-for="time in selectedDay.slots" :key="time"
                                  :href="`/appointments/new?doctor=${doctor.slug}&date=${selectedDay.date}&time=${time}`"
                                  class="py-3 px-2 text-center rounded-lg text-sm font-medium transition-all duration-200 bg-gray-100 text-gray-700 hover:bg-blue-600 hover:text-white border border-transparent hover:border-blue-600">
                                {{ time }}
                            </Link>
                        </div>

                        <div v-else class="text-center py-12 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                            <p class="text-gray-500">No hay espacios disponibles para este día.</p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</template>