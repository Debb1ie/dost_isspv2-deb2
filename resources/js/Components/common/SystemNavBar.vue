<template>
    <div class="w-full bg-blue-600 p-5">
        <!--<div @click="logout">Logout</div>-->
        <div class="flex flex-row justify-between text-2xl">
          <font-awesome-icon icon="fa-solid fa-bars" style="color:#fff" />
        </div>

        <div class="ml-3 relative">
          <Dropdown align="right" width="48">
              <template #trigger>
                  <button
                      v-if="
                          $page.props.jetstream
                              .managesProfilePhotos
                      "
                      class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300 transition"
                  >
                      <img
                          class="h-8 w-8 rounded-full object-cover"
                          :src="
                              $page.props.auth.user
                                  .profile_photo_url
                          "
                          :alt="
                              $page.props.auth.user.name
                          "
                      />
                  </button>

                  <span
                      v-else
                      class="inline-flex rounded-md"
                  >
                      <button
                          type="button"
                          class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition ease-in-out duration-150"
                      >
                          {{ $page.props.auth.user.name }}

                          <svg
                              class="ml-2 -mr-0.5 h-4 w-4"
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 24 24"
                              stroke-width="1.5"
                              stroke="currentColor"
                          >
                              <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M19.5 8.25l-7.5 7.5-7.5-7.5"
                              />
                          </svg>
                      </button>
                  </span>
              </template>

              <template #content>
                  <!-- Account Management -->
                  <div
                      class="block px-4 py-2 text-xs text-gray-400"
                  >
                      Manage Account
                  </div>

                  <DropdownLink
                      :href="route('profile.show')"
                  >
                      Profile
                  </DropdownLink>

                  <DropdownLink
                      v-if="
                          $page.props.jetstream
                              .hasApiFeatures
                      "
                      :href="route('api-tokens.index')"
                  >
                      API Tokens
                  </DropdownLink>

                  <div class="border-t border-gray-200" />

                  <!-- Authentication -->
                  <form @submit.prevent="logout">
                      <DropdownLink as="button">
                          Log Out
                      </DropdownLink>
                  </form>
              </template>
          </Dropdown>
      </div>
<!-- <div id="dropdownAvatarNameButton" data-dropdown-toggle="dropdownAvatarName" class="" type="button">
  John Steven -->
    <!-- <span class="sr-only">Open user menu</span>
    <img class="w-8 h-8 mr-2 rounded-full" src="profile-picture-3.jpg" alt="user photo">
    John Steven Penecitos
    <svg class="w-4 h-4 mx-1.5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg> -->
    <!-- </div> -->

        </div>
        

<!-- Dropdown menu
<div id="dropdownAvatarName" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44 dark:bg-gray-700 dark:divide-gray-600 ml-96">
    <div class="px-4 py-3 text-sm text-gray-900 dark:text-white">
      <div class="font-medium ">Pro User</div>
      <div class="truncate">name@flowbite.com</div>
    </div>
    <ul class="py-2 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownInformdropdownAvatarNameButtonationButton">
      <li>
        <a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Dashboard</a>
      </li>
      <li>
        <a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Settings</a>
      </li>
      <li>
        <a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Earnings</a>
      </li>
    </ul>
    <div class="py-2">
      <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white">Sign out</a>
    </div>
</div> -->

          
          
   

</template>
<script>
import { Head, router } from "@inertiajs/vue3";
export default {
    components: {
        Head,
    },
    props: ["data", "errors", "title"],
    // data() {
    //     return {};
    // },
    methods: {
        logout: () => {
            router.post(route("logout"));
        },
    },
};
</script>