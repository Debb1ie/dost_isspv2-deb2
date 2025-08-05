<template>
    <div class="">
        <Head :title="title" />
        <div class="w-full flex flex-row h-screen bg-main">
            <!-- MODIFIED: Pass sidebarWidth as a 'width' prop -->
            <SystemSideBar :label="label" :isHidden="isHiddenSidebar" :style="{ width: sidebarWidth + 'px' }" :width="sidebarWidth" />

            <div :style="getStyle(isHiddenSidebar)" class="w-full h-full overflow-y-hidden flex flex-col">
                <SystemNavBar :isHide = "!isHiddenSidebar" :hide-sidebar="hideSidebar" :style = "getRadiusNavBar(isHiddenSidebar)" />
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
                <div class="scroll-adjust" :style="getRadiusMain(isHiddenSidebar)">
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
            minWidth: 50,
            // MODIFIED: Added a max width to prevent sidebar from taking over the screen
            maxWidth: 600
        };
    },
    methods: {
        logout: () => {
            router.post(route("logout"));
        },
        hideSidebar: function () {
            this.isHiddenSidebar = !this.isHiddenSidebar;
        },
        startDrag(event) {
            // Prevent text selection while dragging
            event.preventDefault(); 
            this.startX = event.clientX;
            this.startWidth = this.sidebarWidth;
            document.addEventListener('mousemove', this.onDrag);
            document.addEventListener('mouseup', this.stopDrag);
        },
        // MODIFIED: Improved onDrag logic
        onDrag(event) {
            const newWidth = this.startWidth + (event.clientX - this.startX);
        
            if (newWidth <= this.minWidth) {
                // Snap to hidden state if dragged too small
                this.sidebarWidth = this.minWidth;
                this.isHiddenSidebar = true;
            } else if (newWidth >= this.maxWidth) {
                // Cap the width at the maximum
                this.sidebarWidth = this.maxWidth;
                this.isHiddenSidebar = false;
            } else {
                // Update width and ensure sidebar is visible
                this.sidebarWidth = newWidth;
                this.isHiddenSidebar = false;
            }
        },
        stopDrag() {
            document.removeEventListener('mousemove', this.onDrag);
            document.removeEventListener('mouseup', this.stopDrag);

            // Optional: If the user stops dragging and the sidebar is very narrow, collapse it.
            if(this.sidebarWidth < 150) {
                 this.isHiddenSidebar = true;
            }
        },
        getStyle(hidden) {
            if (hidden == true) {
                return 'margin-left: 30px; border-radius: 30px 30px 30px 0; ';
            }
        },
        getRadiusNavBar(hidden) {
            if (hidden == true) {
                return 'border-radius: 30px 30px 0 0';
            }
        },
        getRadiusMain(hidden) {
            if (hidden == true) {
                return 'border-radius: 0 0 30px 30px';
            }
        }
    },
};
</script>
