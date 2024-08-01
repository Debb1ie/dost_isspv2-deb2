<script setup>
defineProps({
    type: {
        type: String,
        default: 'submit',
    },
});
</script>

<template>
    <button :type="type" class="inline-flex items-center px-7 py-2 ml-3 mr-10 bg-blue-900 border border-transparent rounded-md font-semibold text-base text-white capitalize tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150
    disabled:cursor-not-allowed">
        <slot />
    </button>
</template>
