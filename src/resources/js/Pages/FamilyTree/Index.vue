<template>
    <Head title="Family Tree" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Family Tree
                </h2>
                <Link
                    :href="route('people.create')"
                    class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                >
                    + Add Person
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

                <!-- Flash message -->
                <div v-if="$page.props.flash?.success" class="mb-4 rounded-md bg-green-50 p-4">
                    <p class="text-sm font-medium text-green-800">{{ $page.props.flash.success }}</p>
                </div>

                <!-- Empty state -->
                <div v-if="people.length === 0" class="rounded-lg bg-white p-12 text-center shadow">
                    <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">No family members yet</h3>
                    <p class="mt-2 text-sm text-gray-500">Get started by adding the first person to your family tree.</p>
                    <div class="mt-6">
                        <Link
                            :href="route('people.create')"
                            class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                        >
                            Add First Person
                        </Link>
                    </div>
                </div>

                <div v-else>
                    <!-- Tree Visualization -->
                    <div class="mb-8 overflow-x-auto rounded-lg bg-white p-6 shadow">
                        <h3 class="mb-6 text-lg font-semibold text-gray-700">Family Tree Diagram</h3>
                        <div class="min-w-max pb-4">
                            <div class="flex flex-wrap gap-12 justify-center">
                                <FamilyTreeNode
                                    v-for="root in rootPeople"
                                    :key="root.id"
                                    :person="root"
                                    :all-people="people"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- People Table -->
                    <div class="overflow-hidden rounded-lg bg-white shadow">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-700">All Family Members ({{ people.length }})</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Person</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Gender</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Date of Birth</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Father</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Mother</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Spouse</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    <tr v-for="person in people" :key="person.id" class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="h-10 w-10 flex-shrink-0">
                                                    <img
                                                        v-if="person.photo"
                                                        :src="person.photo"
                                                        :alt="person.full_name"
                                                        class="h-10 w-10 rounded-full object-cover"
                                                    />
                                                    <div
                                                        v-else
                                                        class="flex h-10 w-10 items-center justify-center rounded-full text-white font-semibold text-sm"
                                                        :class="{
                                                            'bg-blue-400': person.gender === 'male',
                                                            'bg-pink-400': person.gender === 'female',
                                                            'bg-purple-400': person.gender === 'other',
                                                            'bg-gray-400': !person.gender,
                                                        }"
                                                    >
                                                        {{ person.first_name ? person.first_name[0] : '?' }}{{ person.last_name ? person.last_name[0] : '' }}
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">{{ person.full_name }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                v-if="person.gender"
                                                class="inline-flex rounded-full px-2 text-xs font-semibold leading-5"
                                                :class="{
                                                    'bg-blue-100 text-blue-800': person.gender === 'male',
                                                    'bg-pink-100 text-pink-800': person.gender === 'female',
                                                    'bg-purple-100 text-purple-800': person.gender === 'other',
                                                }"
                                            >
                                                {{ person.gender }}
                                            </span>
                                            <span v-else class="text-gray-400">—</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ person.date_of_birth ? formatDate(person.date_of_birth) : '—' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ person.father ? person.father.full_name : '—' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ person.mother ? person.mother.full_name : '—' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ person.spouse ? person.spouse.full_name : '—' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <Link
                                                :href="route('people.edit', person.id)"
                                                class="mr-3 text-indigo-600 hover:text-indigo-900"
                                            >
                                                Edit
                                            </Link>
                                            <button
                                                @click="confirmDelete(person)"
                                                class="text-red-600 hover:text-red-900"
                                            >
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div v-if="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-xl">
                <h3 class="text-lg font-medium text-gray-900">Delete Person</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Are you sure you want to delete <strong>{{ personToDelete ? personToDelete.full_name : '' }}</strong>? This action cannot be undone.
                </p>
                <div class="mt-4 flex justify-end gap-3">
                    <button
                        @click="showDeleteModal = false"
                        class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                    >
                        Cancel
                    </button>
                    <button
                        @click="deletePerson"
                        class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700"
                    >
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FamilyTreeNode from '@/Components/FamilyTreeNode.vue';

const props = defineProps({
    people: {
        type: Array,
        default: () => [],
    },
});

const showDeleteModal = ref(false);
const personToDelete = ref(null);

// Find root people: those whose father_id and mother_id are not set or not in the dataset
const rootPeople = computed(() => {
    const ids = new Set(props.people.map((p) => p.id));
    return props.people.filter((p) => {
        const hasFatherInTree = p.father_id && ids.has(p.father_id);
        const hasMotherInTree = p.mother_id && ids.has(p.mother_id);
        return !hasFatherInTree && !hasMotherInTree;
    });
});

function formatDate(dateStr) {
    if (!dateStr) return '';
    const d = new Date(dateStr + 'T00:00:00');
    return d.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
}

function confirmDelete(person) {
    personToDelete.value = person;
    showDeleteModal.value = true;
}

function deletePerson() {
    if (personToDelete.value) {
        router.delete(route('people.destroy', personToDelete.value.id), {
            onFinish: () => {
                showDeleteModal.value = false;
                personToDelete.value = null;
            },
        });
    }
}
</script>
