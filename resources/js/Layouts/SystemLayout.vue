/**
* System Name: ISSP Integrated System
* Module Name: System Layout
*
* Purpose of this file:
* This is the main layout component that structures the application's interface. It includes
* the resizable sidebar (`SystemSideBar`), the top navigation bar (`SystemNavBar`), and the main
* content area where pages are slotted. It handles the logic for resizing and toggling
* the sidebar's visibility.
*/
<template>
    <div class="">
        <Head :title="title" />
        <div class="w-full flex flex-row h-screen bg-main">
            <SystemSideBar 
                :label="label" 
                :isHidden="blnIsHiddenSidebar" 
                :style="{ width: intSidebarWidth + 'px' }" 
                :width="intSidebarWidth" 
            />

            <div :style="getStyle(blnIsHiddenSidebar)" class="w-full h-full overflow-y-hidden flex flex-col">
                <SystemNavBar 
                    :isHide = "!blnIsHiddenSidebar" 
                    :hide-sidebar="hideSidebar" 
                    :style = "getRadiusNavBar(blnIsHiddenSidebar)" 
                />
                <div class="swipe-button" 
                    @mousedown="startDrag" 
                    @click="hideSidebar">
                    <font-awesome-icon
                        v-if="blnIsHiddenSidebar === true"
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
                <div class="scroll-adjust" :style="getRadiusMain(blnIsHiddenSidebar)">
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

// Constants are used to avoid "magic numbers" in the code, as per standards.
const SIDEBAR_DEFAULT_WIDTH      = 400;
const SIDEBAR_MIN_WIDTH          = 50;
const SIDEBAR_MAX_WIDTH          = 600;
const SIDEBAR_COLLAPSE_THRESHOLD = 150;
const CONTAINER_BORDER_RADIUS_PX = 30;
const SWIPE_BUTTON_MARGIN_PX     = 30;

export default {
    components: {
        Head,
        SystemNavBar,
        SystemSideBar,
    },


    props: ["data", "errors", "title", "label"],


    data()
    {
        return {
            blnIsHiddenSidebar: false,
            intSidebarWidth   : SIDEBAR_DEFAULT_WIDTH,
            intStartX         : 0,
            intStartWidth     : 0,
            intMinWidth       : SIDEBAR_MIN_WIDTH,
            intMaxWidth       : SIDEBAR_MAX_WIDTH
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
        hideSidebar() 
        {
            this.blnIsHiddenSidebar = !this.blnIsHiddenSidebar;
        }, // end of hideSidebar

        
        /**
        * Initializes the drag-to-resize functionality for the sidebar.
        * @param {object} objEvent - The mousedown MouseEvent object.
        */
        startDrag(objEvent) 
        {
            objEvent.preventDefault(); 
            this.intStartX = objEvent.clientX;
            this.intStartWidth = this.intSidebarWidth;

            document.addEventListener('mousemove', this.onDrag);
            document.addEventListener('mouseup', this.stopDrag);
        }, // end of startDrag


        /**
        * Handles the sidebar width update during a drag operation.
        * It also controls the hidden state based on width thresholds.
        * @param {object} objEvent - The mousemove MouseEvent object.
        */
        onDrag(objEvent)
        {
            const intNewWidth = this.intStartWidth + (objEvent.clientX - this.intStartX);
        
            if (intNewWidth <= this.intMinWidth) 
            {
                this.intSidebarWidth = this.intMinWidth;
                this.blnIsHiddenSidebar = true;
            } 
            else if (intNewWidth >= this.intMaxWidth) 
            {
                this.intSidebarWidth = this.intMaxWidth;
                this.blnIsHiddenSidebar = false;
            }
            else 
            {
                this.intSidebarWidth = intNewWidth;
                this.blnIsHiddenSidebar = false;
            }
        }, // end of onDrag


        /**
        * Cleans up event listeners after the drag operation is finished and checks
        * if the sidebar should be collapsed based on its final width.
        */
        stopDrag() 
        {
            document.removeEventListener('mousemove', this.onDrag);
            document.removeEventListener('mouseup', this.stopDrag);

            if (this.intSidebarWidth < SIDEBAR_COLLAPSE_THRESHOLD) 
            {
                 this.blnIsHiddenSidebar = true;
            }
        }, // end of stopDrag


        /**
        * Gets the style for the main content area based on sidebar visibility.
        * Uses temporary boolean variables for clarity as per standards.
        * @param {boolean} blnIsHidden - The visibility state of the sidebar.
        * @returns {string} - The CSS style string.
        */
        getStyle(blnIsHidden)
        {
            const blnIsSidebarHidden = (blnIsHidden === true);
            
            if (blnIsSidebarHidden) 
            {
                return `margin-left: ${SWIPE_BUTTON_MARGIN_PX}px; border-radius: ${CONTAINER_BORDER_RADIUS_PX}px ${CONTAINER_BORDER_RADIUS_PX}px ${CONTAINER_BORDER_RADIUS_PX}px 0;`;
            }
        }, // end of getStyle

        
        /**
        * Gets the border-radius style for the Navbar based on sidebar visibility.
        * @param {boolean} blnIsHidden - The visibility state of the sidebar.
        * @returns {string|undefined} - The CSS style string or undefined.
        */
        getRadiusNavBar(blnIsHidden)
        {
            const blnIsSidebarHidden = (blnIsHidden === true);

            if (blnIsSidebarHidden) 
            {
                return `border-radius: ${CONTAINER_BORDER_RADIUS_PX}px ${CONTAINER_BORDER_RADIUS_PX}px 0 0`;
            }
        }, // end of getRadiusNavBar


        /**
        * Gets the border-radius style for the main content slot based on sidebar visibility.
        * @param {boolean} blnIsHidden - The visibility state of the sidebar.
        * @returns {string|undefined} - The CSS style string or undefined.
        */
        getRadiusMain(blnIsHidden)
        {
            const blnIsSidebarHidden = (blnIsHidden === true);
            
            if (blnIsSidebarHidden)
            {
                return `border-radius: 0 0 ${CONTAINER_BORDER_RADIUS_PX}px ${CONTAINER_BORDER_RADIUS_PX}px`;
            }
        } // end of getRadiusMain
    },
};
</script>

<style global>
html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
}
</style>