<template>
    <div class="">
        <Head :title="title" />
        <div class="w-full flex flex-row h-screen bg-main">
            <SystemSideBar :isHidden="isHiddenSidebar" :style="{ width: sidebarWidth + 'px' }" />

            <div class="w-full h-full overflow-y-hidden flex flex-col">
                <SystemNavBar :hide-sidebar="hideSidebar" />
                <div class="swipe-button" 
                    @mousedown="startDrag" 
                    @click="hideSidebar">
                    <font-awesome-icon
                        v-if="isHiddenSidebar"
                        icon="fa-solid fa-arrow-right-long"
                        color="#1FF3E2"
                        class="text-xl"
                    />
                    <font-awesome-icon
                        v-else
                        icon="fa-solid fa-arrow-left-long"
                        color="#1FF3E2"
                        class="text-xl"
                    />
                </div>
                <div class="scroll-adjust">
                    <main class="h-full">
                        <slot />
                    </main>
                </div>
            </div>
            <div class="absolute note-footer bottom-2 ml-10">
                <p class="text-white">Copyright 2024 DOST. All rights reserved.</p>
            </div>
        </div>
    </div>
</template>

<script>
import { Head, router } from "@inertiajs/vue3";
import SystemNavBar from "../Components/common/SystemNavBar.vue";
import SystemSideBar from "../Components/common/SystemSideBar.vue";

export default {
    components: {
        Head,
        SystemNavBar,
        SystemSideBar,
    },
    props: ["data", "errors", "title", "label"],
    data() {
        return {
            isHiddenSidebar: false,
            sidebarWidth: 400,
            startX: 0,
            startWidth: 0,
            minWidth: 50
        };
    },
    // created: function () {
    //     console.log(this.user);
    // },
    methods: {
        logout: () => {
            router.post(route("logout"));
        },
        hideSidebar: function () {
            this.isHiddenSidebar = !this.isHiddenSidebar;
            //this.sidebarWidth = 0;
        },
        startDrag(event) {
            this.startX = event.clientX;
            this.startWidth = this.sidebarWidth;
            document.addEventListener('mousemove', this.onDrag);
            document.addEventListener('mouseup', this.stopDrag);
        },
        onDrag(event) {
            const newWidth = this.startWidth + (event.clientX - this.startX);
        
        if (newWidth <= this.minWidth) {
            this.sidebarWidth = this.minWidth;
            this.isHiddenSidebar = true;
        } else {
            this.sidebarWidth = newWidth;
            this.isHiddenSidebar = false;
        }
        },
        stopDrag() {
            document.removeEventListener('mousemove', this.onDrag);
            document.removeEventListener('mouseup', this.stopDrag);
        },
    },
};
</script>
