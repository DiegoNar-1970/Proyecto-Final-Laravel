<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { useForm, Link } from '@inertiajs/vue3';

// Recibimos el médico que vamos a editar
const props = defineProps({
    doctor: Object,
});

// Inicializamos el formulario con los datos del médico
const form = useForm({
    name: props.doctor.name,
    specialty: props.doctor.specialty,
    bio: props.doctor.bio,
});

// Usamos PUT para actualizar, enviando el slug para saber cuál médico es
const submit = () => form.put(route('doctors.update', props.doctor.slug));
</script>

<template>
    <AppLayout title="Editar Médico">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
                Editar Médico: {{ doctor.name }}
            </h2>
        </template>

        <div class="py-12 max-w-2xl mx-auto px-4">
            <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow border border-gray-100 dark:border-gray-700">
                
                <form @submit.prevent="submit" class="space-y-6">
                    
                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Nombre Completo</label>
                        <input v-model="form.name" type="text" class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</div>
                    </div>

                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Especialidad</label>
                        <input v-model="form.specialty" type="text" class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                         <div v-if="form.errors.specialty" class="text-red-500 text-sm mt-1">{{ form.errors.specialty }}</div>
                    </div>

                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Biografía / Experiencia</label>
                        <textarea v-model="form.bio" class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg shadow-sm h-32 focus:border-blue-500 focus:ring-blue-500"></textarea>
                         <div v-if="form.errors.bio" class="text-red-500 text-sm mt-1">{{ form.errors.bio }}</div>
                    </div>
                    
                    <div class="flex justify-end space-x-4 pt-4 border-t border-gray-100 dark:border-gray-700">
                        <Link :href="route('doctors.index')" class="px-4 py-2 text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-white transition">Cancelar</Link>
                        <button type="submit" :disabled="form.processing" class="bg-blue-900 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-800 transition disabled:opacity-50">
                            {{ form.processing ? 'Guardando...' : 'Actualizar Médico' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>