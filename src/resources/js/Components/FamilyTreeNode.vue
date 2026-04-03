<template>
    <div class="tree-node">
        <!-- Person + Spouse pair -->
        <div class="flex items-start justify-center gap-2">
            <!-- Person card -->
            <div
                class="person-card rounded-lg border-2 p-3 shadow-sm w-40 text-center hover:shadow-md transition-shadow"
                :class="{
                    'border-blue-300 bg-blue-50': person.gender === 'male',
                    'border-pink-300 bg-pink-50': person.gender === 'female',
                    'border-purple-300 bg-purple-50': person.gender === 'other',
                    'border-gray-300 bg-gray-50': !person.gender,
                }"
            >
                <!-- Photo or initials -->
                <div class="mx-auto mb-2">
                    <img
                        v-if="person.photo"
                        :src="person.photo"
                        :alt="person.full_name"
                        class="h-14 w-14 rounded-full object-cover mx-auto"
                    />
                    <div
                        v-else
                        class="flex h-14 w-14 items-center justify-center rounded-full text-white font-bold text-lg mx-auto"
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

                <!-- Gender icon -->
                <div class="mb-1 text-lg">
                    <span v-if="person.gender === 'male'" class="text-blue-500">&#9794;</span>
                    <span v-else-if="person.gender === 'female'" class="text-pink-500">&#9792;</span>
                    <span v-else class="text-purple-500 text-sm">&#9895;</span>
                </div>

                <div class="text-xs font-semibold text-gray-800 leading-tight">{{ person.full_name }}</div>
                <div v-if="person.date_of_birth" class="text-xs text-gray-500 mt-1">
                    b. {{ formatYear(person.date_of_birth) }}
                </div>

                <Link :href="route('people.edit', person.id)" class="mt-2 inline-block text-xs text-indigo-500 hover:text-indigo-700">
                    Edit
                </Link>
            </div>

            <!-- Spouse card (inline) -->
            <template v-if="person.spouse">
                <div class="flex flex-col items-center justify-center mt-10">
                    <div class="h-0.5 w-6 bg-red-400"></div>
                    <div class="text-xs text-red-400">&#9829;</div>
                </div>
                <div
                    class="person-card rounded-lg border-2 p-3 shadow-sm w-40 text-center"
                    :class="{
                        'border-blue-300 bg-blue-50': person.spouse.gender === 'male',
                        'border-pink-300 bg-pink-50': person.spouse.gender === 'female',
                        'border-purple-300 bg-purple-50': person.spouse.gender === 'other',
                        'border-gray-300 bg-gray-50': !person.spouse.gender,
                    }"
                >
                    <div class="mx-auto mb-2">
                        <img
                            v-if="person.spouse.photo"
                            :src="person.spouse.photo"
                            :alt="person.spouse.full_name"
                            class="h-14 w-14 rounded-full object-cover mx-auto"
                        />
                        <div
                            v-else
                            class="flex h-14 w-14 items-center justify-center rounded-full text-white font-bold text-lg mx-auto"
                            :class="{
                                'bg-blue-400': person.spouse.gender === 'male',
                                'bg-pink-400': person.spouse.gender === 'female',
                                'bg-purple-400': person.spouse.gender === 'other',
                                'bg-gray-400': !person.spouse.gender,
                            }"
                        >
                            {{ person.spouse.full_name ? person.spouse.full_name[0] : '?' }}
                        </div>
                    </div>
                    <div class="mb-1 text-lg">
                        <span v-if="person.spouse.gender === 'male'" class="text-blue-500">&#9794;</span>
                        <span v-else-if="person.spouse.gender === 'female'" class="text-pink-500">&#9792;</span>
                        <span v-else class="text-purple-500 text-sm">&#9895;</span>
                    </div>
                    <div class="text-xs font-semibold text-gray-800 leading-tight">{{ person.spouse.full_name }}</div>
                    <div v-if="person.spouse.date_of_birth" class="text-xs text-gray-500 mt-1">
                        b. {{ formatYear(person.spouse.date_of_birth) }}
                    </div>
                    <Link :href="route('people.edit', person.spouse.id)" class="mt-2 inline-block text-xs text-indigo-500 hover:text-indigo-700">
                        Edit
                    </Link>
                </div>
            </template>
        </div>

        <!-- Children -->
        <div v-if="children.length > 0" class="mt-2 flex flex-col items-center">
            <div class="w-0.5 h-6 bg-gray-400"></div>
            <div class="relative flex items-start justify-center">
                <div
                    v-if="children.length > 1"
                    class="absolute top-0 h-0.5 bg-gray-400"
                    :style="childLineStyle"
                ></div>
                <div v-for="child in children" :key="child.id" class="flex flex-col items-center mx-4">
                    <div class="w-0.5 h-6 bg-gray-400"></div>
                    <FamilyTreeNode
                        :person="child"
                        :all-people="allPeople"
                        :depth="depth + 1"
                    />
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    person: {
        type: Object,
        required: true,
    },
    allPeople: {
        type: Array,
        default: () => [],
    },
    depth: {
        type: Number,
        default: 0,
    },
});

const children = computed(() => {
    if (props.depth >= 6) return [];
    return props.allPeople.filter(
        (p) => p.id !== props.person.id &&
               (p.father_id === props.person.id || p.mother_id === props.person.id) &&
               // Don't show spouse's children from previous relationship twice
               !(props.person.spouse && p.father_id === props.person.spouse.id && p.mother_id === props.person.spouse.id)
               || (p.father_id === props.person.id || p.mother_id === props.person.id)
    ).filter((p, index, self) => self.findIndex(c => c.id === p.id) === index);
});

const childLineStyle = computed(() => {
    const count = children.value.length;
    if (count <= 1) return {};
    // Each child cell is ~176px (w-40 = 10rem = 160px + 2*16px margin = 192px)
    const cellWidth = 192;
    const totalWidth = (count - 1) * cellWidth;
    return {
        left: `calc(50% - ${totalWidth / 2}px)`,
        width: `${totalWidth}px`,
    };
});

function formatYear(dateStr) {
    if (!dateStr) return '';
    return dateStr.substring(0, 4);
}
</script>

<style scoped>
.tree-node {
    display: inline-flex;
    flex-direction: column;
    align-items: center;
}
</style>
