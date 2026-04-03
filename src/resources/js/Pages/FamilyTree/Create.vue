<template>
    <Head title="Add Person" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-4">
                <Link :href="route('family-tree')" class="text-gray-500 hover:text-gray-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </Link>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Add Person</h2>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-2xl sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-lg bg-white shadow">
                    <form @submit.prevent="submit" enctype="multipart/form-data" class="p-6 space-y-6">

                        <!-- Name row -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">First Name *</label>
                                <input
                                    v-model="form.first_name"
                                    type="text"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.first_name }"
                                    placeholder="First name"
                                />
                                <p v-if="form.errors.first_name" class="mt-1 text-xs text-red-600">{{ form.errors.first_name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Last Name *</label>
                                <input
                                    v-model="form.last_name"
                                    type="text"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.last_name }"
                                    placeholder="Last name"
                                />
                                <p v-if="form.errors.last_name" class="mt-1 text-xs text-red-600">{{ form.errors.last_name }}</p>
                            </div>
                        </div>

                        <!-- Date of birth and gender -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date of Birth</label>
                                <input
                                    v-model="form.date_of_birth"
                                    type="date"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                />
                                <p v-if="form.errors.date_of_birth" class="mt-1 text-xs text-red-600">{{ form.errors.date_of_birth }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Gender</label>
                                <select
                                    v-model="form.gender"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                >
                                    <option value="">Select gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                                <p v-if="form.errors.gender" class="mt-1 text-xs text-red-600">{{ form.errors.gender }}</p>
                            </div>
                        </div>

                        <!-- Photo -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Photo</label>
                            <input
                                type="file"
                                accept="image/*"
                                @change="handlePhoto"
                                class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                            />
                            <p v-if="form.errors.photo" class="mt-1 text-xs text-red-600">{{ form.errors.photo }}</p>
                        </div>

                        <!-- Father -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Father</label>
                            <select
                                v-model="form.father_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            >
                                <option value="">None</option>
                                <option v-for="p in people" :key="p.id" :value="p.id">{{ p.full_name }}</option>
                            </select>
                            <p v-if="form.errors.father_id" class="mt-1 text-xs text-red-600">{{ form.errors.father_id }}</p>
                        </div>

                        <!-- Mother -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Mother</label>
                            <select
                                v-model="form.mother_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            >
                                <option value="">None</option>
                                <option v-for="p in people" :key="p.id" :value="p.id">{{ p.full_name }}</option>
                            </select>
                            <p v-if="form.errors.mother_id" class="mt-1 text-xs text-red-600">{{ form.errors.mother_id }}</p>
                        </div>

                        <!-- Spouse -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Spouse</label>
                            <select
                                v-model="form.spouse_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            >
                                <option value="">None</option>
                                <option v-for="p in people" :key="p.id" :value="p.id">{{ p.full_name }}</option>
                            </select>
                            <p v-if="form.errors.spouse_id" class="mt-1 text-xs text-red-600">{{ form.errors.spouse_id }}</p>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                            <Link
                                :href="route('family-tree')"
                                class="text-sm text-gray-600 hover:text-gray-900"
                            >
                                &larr; Back to Family Tree
                            </Link>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="inline-flex items-center rounded-md bg-indigo-600 px-6 py-2 text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                <span v-if="form.processing">Saving...</span>
                                <span v-else>Add Person</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    people: {
        type: Array,
        default: () => [],
    },
});

const form = useForm({
    first_name: '',
    last_name: '',
    date_of_birth: '',
    gender: '',
    photo: null,
    father_id: '',
    mother_id: '',
    spouse_id: '',
});

function handlePhoto(e) {
    form.photo = e.target.files[0] || null;
}

function submit() {
    form.post(route('people.store'), {
        forceFormData: true,
    });
}
</script>
