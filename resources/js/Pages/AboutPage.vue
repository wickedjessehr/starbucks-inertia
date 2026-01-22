<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
</script>

<template>
    <Head title="About" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                About
            </h2>
        </template>

        <div class="py-12">
            <div class="flex justify-center mb-6">
                <ApplicationLogo class="h-24 w-24 fill-current text-gray-500" />
            </div>
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg"
                >
                    <div class="p-6 text-gray-900">
                        STARBUCKS
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
