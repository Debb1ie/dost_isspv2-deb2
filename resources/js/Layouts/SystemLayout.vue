/**
* System Name: ISSP Integrated System
* Module Name: SystemLayout
*
* Purpose of this file:
* This is the main layout component that structures the application's interface. It includes
* the resizable sidebar (`SystemSideBar`), the top navigation bar (`SystemNavBar`), and the main
* content area where pages are slotted. It handles the logic for resizing and toggling
* the sidebar.
*/
<template>
    <div class="">
        <Head :title="title" />
        <div class="w-full flex flex-row h-screen bg-main">
            <SystemSideBar 
                :label="label" 
                :isHidden="isHiddenSidebar" 
                :style="{ width: sidebarWidth + 'px' }" 
                :width="sidebarWidth" 
            />

            <div :style="getStyle(isHiddenSidebar)" class="w-full h-full overflow-y-hidden flex flex-col">
                <SystemNavBar 
                    :isHide = "!isHiddenSidebar" 
                    :hide-sidebar="hideSidebar" 
                    :style = "getRadiusNavBar(isHiddenSidebar)" 
                />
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
            maxWidth: 600
        };
    },

    methods: {
        /**
        * Logs out the current user by posting to the logout route.
        */
        logout: () => {
            router.post(route("logout"));
        }, // end of logout


        /**
        * Toggles the visibility state of the sidebar.
        */
        hideSidebar: function () {
            this.isHiddenSidebar = !this.isHiddenSidebar;
        }, // end of hideSidebar

        
        /**
        * Initializes the drag-to-resize functionality for the sidebar.
        * @param {MouseEvent} event - The mousedown event.
        */
        startDrag(event) {
            event.preventDefault(); 
            this.startX = event.clientX;
            this.startWidth = this.sidebarWidth;
            document.addEventListener('mousemove', this.onDrag);
            document.addEventListener('mouseup', this.stopDrag);
        }, // end of startDrag


        /**
        * Handles the sidebar width update during a drag operation.
        * @param {MouseEvent} event - The mousemove event.
        */
        onDrag(event) {
            const newWidth = this.startWidth + (event.clientX - this.startX);
        
            if (newWidth <= this.minWidth) {
                this.sidebarWidth = this.minWidth;
                this.isHiddenSidebar = true;
            } else if (newWidth >= this.maxWidth) {
                this.sidebarWidth = this.maxWidth;
                this.isHiddenSidebar = false;
            } else {
                this.sidebarWidth = newWidth;
                this.isHiddenSidebar = false;
            }
        }, // end of onDrag


        /**
        * Cleans up event listeners after the drag operation is finished.
        */
        stopDrag() {
            document.removeEventListener('mousemove', this.onDrag);
            document.removeEventListener('mouseup', this.stopDrag);

            if(this.sidebarWidth < 150) {
                 this.isHiddenSidebar = true;
            }
        }, // end of stopDrag


        /**
        * Gets the style for the main content area based on sidebar visibility.
        * @param {boolean} hidden - The visibility state of the sidebar.
        */
        getStyle(hidden) {
            if (hidden == true) {
                return 'margin-left: 30px; border-radius: 30px 30px 30px 0; ';
            }
        }, // end of getStyle

        
        /**
        * Gets the border-radius style for the Navbar based on sidebar visibility.
        * @param {boolean} hidden - The visibility state of the sidebar.
        */
        getRadiusNavBar(hidden) {
            if (hidden == true) {
                return 'border-radius: 30px 30px 0 0';
            }
        }, // end of getRadiusNavBar


        /**
        * Gets the border-radius style for the main content slot based on sidebar visibility.
        * @param {boolean} hidden - The visibility state of the sidebar.
        */
        getRadiusMain(hidden) {
            if (hidden == true) {
                return 'border-radius: 0 0 30px 30px';
            }
        } // end of getRadiusMain
    },
};
</script>