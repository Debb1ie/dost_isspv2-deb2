<template>
    <SystemLayout title="Report" label="Report">
        <div class="pb-10 bg-container border-container h-tab">
            <div class="mx-5 flex justify-between">
                <b><p class="mt-5 page-title">Report</p></b>
            </div>
            <div class="mx-5 mt-3 ">
                <div class="mt-4 bg-content rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                    <div class="mt-16 mx-5 p-10 px-24">
                        <input
                            id="rpt_type"
                            v-model="rpt_type"
                            type="text"
                            class="mr-10 block w-full rounded-lg shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                            maxlength="50"
                            required
                            autofocus
                        />
                        <select name="rpt_cy" id="rpt_cy"
                            class="mt-6 mr-10 block w-full rounded-lg shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                            v-model="rpt_cy" required> 
                            <option value="" selected>Select CY</option>
                        </select>
                        <select name="rpt_section" id="rpt_section"
                            class="mt-6 mr-10 block w-full rounded-lg shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                            v-model="rpt_section" required> 
                            <option value="" selected>Select Section</option>
                        </select>
                        <div class="w-full flex flex-row justify-end mt-12">
                            <div class="flex flex-row gap-3">
                                <button type="button"
                                    class="inline-flex items-center px-8 py-3 bg-white border border-btn rounded-lg font-semibold text-sm txt-btn capitalize tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-150 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                    @click="">
                                    <font-awesome-icon icon="fa-solid fa-print" color="#0C6787" class="text-xl mr-2"/> Preview
                                </button>
                            </div>
                        </div> 
                    </div>  
                </div>
            </div>
        </div>
    </SystemLayout>
</template>

<script>
import SystemLayout from "../Layouts/SystemLayout.vue";

export default {
    components: { SystemLayout },
    props: ["data", "errors"],
    data() {
        return {
            rpt_type: 'Information Systems Strategic Plan',
            rpt_cy: "",
            rpt_section: "",
        };
    },
    // created: function () {},
    methods: {},
};
</script>
