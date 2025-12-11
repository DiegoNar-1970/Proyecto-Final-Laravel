<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { router, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    appointments: Array,
});

const filter = ref('all'); // all, pending, confirmed

const filteredAppointments = computed(() => {
    if (filter.value === 'all') return props.appointments;
    return props.appointments.filter(app => app.status === filter.value);
});

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('es-ES', { 
        weekday: 'long', day: 'numeric', month: 'long', hour: '2-digit', minute: '2-digit' 
    });
};

const updateStatus = (slug, action) => {
    if (!confirm('¿Estás seguro?')) return;
    router.post(route(`appointments.${action}`, slug));
};
</script>

<template>
    <AppLayout title="Gestión de Citas">
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Gestión de Citas
                </h2>
                <Link :href="route('dashboard')" class="text-sm text-gray-500 hover:text-gray-900">← Volver</Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <div class="flex space-x-4 mb-8">
                    <button @click="filter = 'all'" :class="filter === 'all' ? 'bg-blue-900 text-white' : 'bg-white text-gray-600'" class="px-4 py-2 rounded-full text-sm font-semibold shadow transition">Todas</button>
                    <button @click="filter = 'pending'" :class="filter === 'pending' ? 'bg-yellow-500 text-white' : 'bg-white text-gray-600'" class="px-4 py-2 rounded-full text-sm font-semibold shadow transition">Pendientes</button>
                    <button @click="filter = 'confirmed'" :class="filter === 'confirmed' ? 'bg-green-500 text-white' : 'bg-white text-gray-600'" class="px-4 py-2 rounded-full text-sm font-semibold shadow transition">Confirmadas</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div v-for="cita in filteredAppointments" :key="cita.id" class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border border-gray-100 flex flex-col">
                        
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex items-center">
                                <div class="bg-blue-100 p-2 rounded-full mr-3 text-blue-600">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase">Paciente</p>
                                    <h3 class="font-bold text-gray-900 dark:text-white">{{ cita.patient_name }}</h3>
                                    <p class="text-xs text-gray-400">{{ cita.patient_email }}</p>
                                </div>
                            </div>
                            <span :class="{
                                'bg-yellow-100 text-yellow-800': cita.status === 'pending',
                                'bg-green-100 text-green-800': cita.status === 'confirmed',
                                'bg-red-100 text-red-800': cita.status === 'rejected'
                            }" class="px-2 py-1 text-xs font-bold rounded-full">
                                {{ cita.status === 'pending' ? 'Pendiente' : (cita.status === 'confirmed' ? 'Confirmada' : 'Rechazada') }}
                            </span>
                        </div>

                        <div class="space-y-3 mb-6 bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-purple-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" /></svg>
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Dr. {{ cita.doctor.name }}</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-blue-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300 capitalize">{{ formatDate(cita.scheduled_at) }}</span>
                            </div>
                        </div>

                        <div v-if="cita.status === 'pending'" class="grid grid-cols-2 gap-3 mt-auto">
                            <button @click="updateStatus(cita.slug, 'accept')" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg transition">
                                ✓ Aceptar
                            </button>
                            <button @click="updateStatus(cita.slug, 'reject')" class="bg-red-100 hover:bg-red-200 text-red-600 font-bold py-2 rounded-lg transition">
                                ✕ Rechazar
                            </button>
                        </div>
                    </div>
                </div>

                <div v-if="filteredAppointments.length === 0" class="text-center py-12 text-gray-500">
                    No hay citas en esta categoría.
                </div>

            </div>
        </div>
    </AppLayout>
</template>