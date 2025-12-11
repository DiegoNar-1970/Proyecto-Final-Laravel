<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { useForm, Link } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    specialty: 'Traumatología y ortopedia',
    bio: '',
});

const submit = () => form.post(route('doctors.store'));
</script>

<template>
    <AppLayout title="Nuevo Médico">
        <div class="py-12 max-w-2xl mx-auto px-4">
            <div class="bg-white p-8 rounded-xl shadow">
                <h2 class="text-2xl font-bold mb-6">Agregar Nuevo Médico</h2>
                
                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Nombre Completo</label>
                        <input v-model="form.name" type="text" class="w-full border-gray-300 rounded-lg" required placeholder="Ej: Dr. Pepito Pérez">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Especialidad</label>
                        <input v-model="form.specialty" type="text" class="w-full border-gray-300 rounded-lg" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Biografía / Experiencia</label>
                        <textarea v-model="form.bio" class="w-full border-gray-300 rounded-lg h-32"></textarea>
                    </div>
                    
                    <div class="flex justify-end space-x-4 pt-4">
                        <Link :href="route('doctors.index')" class="px-4 py-2 text-gray-600">Cancelar</Link>
                        <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-800">
                            Guardar Médico
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>