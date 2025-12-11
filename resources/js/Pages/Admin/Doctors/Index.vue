<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';

defineProps({ doctors: Array });

const deleteDoctor = (slug) => {
    if(confirm('¿Seguro que quieres eliminar este médico?')) {
        router.delete(route('doctors.destroy', slug));
    }
}
</script>

<template>
    <AppLayout title="Gestión de Médicos">
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">Gestión de Médicos</h2>
                <div class="flex space-x-4">
                    <Link :href="route('dashboard')" class="text-sm text-gray-500 hover:text-gray-900 mt-2">← Volver</Link>
                    <Link :href="route('doctors.create')" class="bg-blue-900 text-white px-4 py-2 rounded-full font-bold shadow hover:bg-blue-800 transition">
                        + Agregar Médico
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div v-for="doctor in doctors" :key="doctor.id" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 border border-gray-100 flex justify-between items-center">
                <div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ doctor.name }}</h3>
                    <p class="text-blue-600 font-medium">{{ doctor.specialty }}</p>
                    <p class="text-xs text-gray-400 mt-1">Slug: {{ doctor.slug }}</p>
                </div>
                <div class="flex space-x-3">
                    <Link :href="route('doctors.edit', doctor.slug)" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-semibold hover:bg-gray-50">
                        ✎ Editar
                    </Link>
                    <button @click="deleteDoctor(doctor.slug)" class="text-red-500 hover:text-red-700 text-sm font-bold">
                        Eliminar
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>