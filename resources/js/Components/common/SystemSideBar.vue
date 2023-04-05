<template>
  <div class="w-3/12 bg-blue-900 h-screen">
    <div class="mx-6 my-4 w-70 "><img src="/storage/assets/ISSP_Banner.png"></div>
        <hr class="h-0.5 bg-white sm:m-1">
            <div class=" text-white text-sm my-4 text-center">Thursday 04 April 2023 | 01:57:00 PM</div>
        <hr class="h-px bg-white w-90 mx-4">
    <div class="mt-4 h-screen">
        <ul class="text-sm text-white flex flex-col mx-10">
            <li>      
              <span class="hover:bg-white hover:rounded hover:text-black w-full flex justify-start items-center px-3 py-2 "> 
                <font-awesome-icon icon="fa-solid fa-gauge-high" class="text-xl mx-2"/>Dashboard
              </span>
            </li>
            <li>
              <span class="hover:bg-white hover:rounded hover:text-black w-full flex justify-start items-center px-3 py-2 ">
                <font-awesome-icon icon="fa-solid fa-file" class="text-xl mx-2"/>Part I
              </span>
            </li>
            <li>  
              <span class="hover:bg-white hover:rounded hover:text-black w-full flex justify-start items-center px-3 py-2 ">
                <font-awesome-icon icon="fa-solid fa-file" class="text-xl mx-2"/>Part II
              </span>
            </li>
            <li>
              <span class="hover:bg-white hover:rounded hover:text-black w-full flex justify-start items-center px-3 py-2 ">
                <font-awesome-icon icon="fa-solid fa-file" class="text-xl mx-2"/>Part III</span>
            </li>
            <li>
              <span class="hover:bg-white hover:rounded hover:text-black w-full flex justify-start items-center px-3 py-2 ">
                <font-awesome-icon icon="fa-solid fa-file" class="text-xl mx-2"/>Part IV</span>
            </li>
            <li>
              <span class="hover:bg-white hover:rounded hover:text-black w-full flex justify-start items-center px-3 py-2 ">
                <font-awesome-icon icon="fa-solid fa-file" class="text-xl mx-2"/>Part V</span>
            </li>
            <li>
              <span class="hover:bg-white hover:rounded hover:text-black w-full flex justify-start items-center px-3 py-2 ">
                <font-awesome-icon icon="fa-solid fa-file" class="text-xl mx-2"/>Part VI</span>
            </li>
            <li  class=" flex flex-col">

                <div @click="setdropdown(!isdropdown)" class=" hover:bg-white hover:rounded hover:text-black w-full px-3 py-2 flex space-x-40 ">
                  <font-awesome-icon icon="fa-solid fa-book-open" class="text-xl mx-2"/>Library <font-awesome-icon icon="fa-solid fa-caret-down"/>
                </div>
                <div v-if="isdropdown">
                  <ul class="w-full flex px-3 py-2 flex-col bg-gray-200 text-black rounded-b-lg">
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
          isdropdown:false
        };
    },
    methods: {
        logout: () => {
            router.post(route("logout"));
        },
        setdropdown: function(value = false){
          this.isdropdown = value
        }

    },
};
</script>

