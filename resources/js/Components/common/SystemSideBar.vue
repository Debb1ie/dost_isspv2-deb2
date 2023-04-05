<template>
    <div class="w-3/12 bg-blue-900">
        <div class="mx-6 my-4 w-70">
            <img src="/storage/assets/ISSP_Banner.png" />
        </div>
        <hr class="h-0.5 bg-white sm:m-1" />
        <div class="text-white text-sm my-4 text-center">
            Thursday 04 April 2023 | 01:57:00 PM
        </div>
        <hr class="h-px bg-white w-90 mx-4" />
        <div class="mt-4">
            <ul class="text-sm text-white flex flex-col mx-10 gap-2">
                <li>
                    <span
                        class="hover:bg-white hover:rounded hover:text-black w-full flex justify-start items-center px-3 py-2 flex-row gap-2"
                    >
                        <font-awesome-icon
                            icon="fa-solid fa-gauge-high"
                            class="text-xl"
                        />
                        <p>Dashboard</p>
                    </span>
                </li>
                <li>
                    <span
                        class="hover:bg-white hover:rounded hover:text-black w-full flex justify-start items-center px-3 py-2 flex-row gap-2"
                    >
                        <font-awesome-icon
                            icon="fa-solid fa-file"
                            class="text-xl"
                        />
                        <p>Part I</p>
                    </span>
                </li>
                <li>
                    <span
                        class="hover:bg-white hover:rounded hover:text-black w-full flex justify-start items-center px-3 py-2 flex-row gap-2"
                    >
                        <font-awesome-icon
                            icon="fa-solid fa-file"
                            class="text-xl"
                        />
                        <p>Part II</p>
                    </span>
                </li>
                <li>
                    <span
                        class="hover:bg-white hover:rounded hover:text-black w-full flex justify-start items-center px-3 py-2 flex-row gap-2"
                    >
                        <font-awesome-icon
                            icon="fa-solid fa-file"
                            class="text-xl"
                        />
                        <p>Part III</p>
                    </span>
                </li>
                <li>
                    <span
                        class="hover:bg-white hover:rounded hover:text-black w-full flex justify-start items-center px-3 py-2 flex-row gap-2"
                    >
                        <font-awesome-icon
                            icon="fa-solid fa-file"
                            class="text-xl"
                        />
                        <p>Part IV</p>
                    </span>
                </li>
                <li>
                    <span
                        class="hover:bg-white hover:rounded hover:text-black w-full flex justify-start items-center px-3 py-2 flex-row gap-2"
                    >
                        <font-awesome-icon
                            icon="fa-solid fa-file"
                            class="text-xl"
                        />
                        <p>Part V</p>
                    </span>
                </li>
                <li>
                    <span
                        class="hover:bg-white hover:rounded hover:text-black w-full flex justify-start items-center px-3 py-2 flex-row gap-2"
                    >
                        <font-awesome-icon
                            icon="fa-solid fa-file"
                            class="text-xl"
                        />
                        <p>Part VI</p>
                    </span>
                </li>
                <li class="flex flex-col">
                    <div
                        @click="setdropdown(!isdropdown)"
                        class="hover:bg-white hover:rounded hover:text-black w-full px-3 py-2 flex space-x-60 flex-row gap-2"
                    >
                        <font-awesome-icon
                            icon="fa-solid fa-book"
                            class="text-xl"
                        />Library
                        <font-awesome-icon icon="fa-solid fa-caret-down" />
                    </div>
                    <div v-if="isdropdown">
                        <ul
                            class="w-full flex px-3 py-2 flex-col bg-gray-200 text-black rounded-b-lg"
                        >
                            <li>test</li>
                            <li>test2</li>
                            <li>test2</li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</template>

<script>
import { Head, router } from "@inertiajs/vue3";
export default {
    components: {
        Head,
    },
    props: ["data", "errors", "title"],
    data() {
        return {
            isdropdown: false,
        };
    },
    methods: {
        logout: () => {
            router.post(route("logout"));
        },
        setdropdown: function (value = false) {
            this.isdropdown = value;
        },
    },
};
</script>
