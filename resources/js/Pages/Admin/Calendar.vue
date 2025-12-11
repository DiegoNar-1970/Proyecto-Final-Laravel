<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    currentDoctor: Object,
    doctors: Array,
    weekDays: Array,
});

const changeDoctor = (event) => {
    router.get(route('admin.calendar'), { doctor: event.target.value });
};
</script>

<template>
    <AppLayout title="Calendario Semanal">
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Calendario Semanal
                </h2>
                <select @change="changeDoctor" :value="currentDoctor.slug" class="rounded-md border-gray-300 dark:bg-gray-700 dark:text-white">
                    <option v-for="doc in doctors" :key="doc.id" :value="doc.slug">
                        {{ doc.name }}
                    </option>
                </select>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
                    
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <div v-for="day in weekDays" :key="day.date" class="border dark:border-gray-700 rounded-lg p-2">
                            <div class="text-center font-bold mb-4 uppercase text-gray-700 dark:text-gray-300 border-b pb-2">
                                {{ day.day_name }}
                            </div>
                            
                            <div class="space-y-2">
                                <div v-for="slot in day.slots" :key="slot.time" 
                                     class="text-xs p-2 rounded border text-center transition"
                                     :class="{
                                         'bg-green-100 border-green-200 text-green-800': !slot.is_booked,
                                         'bg-yellow-100 border-yellow-200 text-yellow-800': slot.status === 'pending',
                                         'bg-blue-100 border-blue-200 text-blue-800': slot.status === 'confirmed'
                                     }">
                                    <span class="font-bold block">{{ slot.time }}</span>
                                    
                                    <span v-if="!slot.is_booked" class="text-gray-400">Libre</span>
                                    <span v-else class="font-semibold truncate block">
                                        {{ slot.patient_name }}
                                        <div class="text-[10px] uppercase opacity-75">({{ slot.status }})</div>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </AppLayout>
</template>