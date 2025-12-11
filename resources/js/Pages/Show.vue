<script setup>
import { Head, Link } from '@inertiajs/vue3';

// Recibimos al médico y las fechas del controlador
const props = defineProps({
    doctor: Object,
    weekDates: Array,
});

// Función simple para formatear mayúsculas
const capitalize = (s) => s.charAt(0).toUpperCase() + s.slice(1);
</script>

<template>
    <Head :title="doctor.name" />

    <div class="min-h-screen bg-gray-100 dark:bg-gray-900 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <Link :href="route('welcome')" class="text-blue-600 dark:text-blue-400 hover:underline mb-6 inline-block">
                &larr; Volver a la lista
            </Link>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 sticky top-6">
                        <div class="flex items-center justify-center mb-6">
                            <div class="h-24 w-24 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center text-blue-600 dark:text-blue-300 font-bold text-4xl">
                                {{ doctor.name.charAt(4) }}
                            </div>
                        </div>
                        <h1 class="text-2xl font-bold text-center text-gray-900 dark:text-white mb-2">
                            {{ doctor.name }}
                        </h1>
                        <p class="text-center text-blue-600 dark:text-blue-400 font-semibold mb-4">
                            {{ doctor.specialty }}
                        </p>
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">
                                Biografía
                            </h3>
                            <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed">
                                {{ doctor.bio }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">
                            Agenda Disponible
                        </h2>

                        <div class="flex space-x-2 overflow-x-auto pb-4 mb-4">
                            <button v-for="day in weekDates" :key="day.date"
                                class="flex-shrink-0 flex flex-col items-center justify-center w-20 h-20 rounded-lg border transition-colors duration-200 hover:bg-blue-50 dark:hover:bg-blue-900/20 border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                                    {{ capitalize(day.day_name) }}
                                </span>
                                <span class="text-xl font-bold">
                                    {{ day.day_number }}
                                </span>
                            </button>
                        </div>

                        <div class="p-8 text-center border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg">
                            <p class="text-gray-500 dark:text-gray-400">
                                Selecciona un día para ver los horarios disponibles.
                                <br>
                                (Pronto implementaremos la lógica de horas aquí)
                            </p>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</template>