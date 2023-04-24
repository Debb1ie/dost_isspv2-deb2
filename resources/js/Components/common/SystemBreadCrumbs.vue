<template>
    <nav class="py-5 flex flex-row gap-2 items-center" aria-label="Breadcrumb">
        <font-awesome-icon
            class="text-blue-900 text-xl"
            icon="fa-solid fa-circle-arrow-left"
        />
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li v-for="item in navitem">
                <a
                    v-if="item.link !== '|'"
                    :href="item.link"
                    class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-gray-700 transition duration-300 cursor-pointer"
                >
                    {{ item.label }}
                </a>

                <div v-if="item.link === '|'" class="flex items-center">
                    <svg
                        aria-hidden="true"
                        class="w-6 h-6 text-gray-400"
                        fill="currentColor"
                        viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd"
                        ></path>
                    </svg>
                    <span
                        class="ml-1 text-sm font-medium text-gray-500 md:ml-2"
                        >{{ item.label }}</span
                    >
                </div>
            </li>
        </ol>
    </nav>
</template>
<script>
export default {
    components: {},
    props: ["data", "errors", "navitem"],
    // data() {
    //     return {};
    // },
    methods: {},
};
</script>
