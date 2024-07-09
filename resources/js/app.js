import "./bootstrap";

import { createApp, h, reactive  } from "vue";
import { createInertiaApp } from "@inertiajs/vue3";
import { ZiggyVue } from "../../vendor/tightenco/ziggy/dist/vue.m";

/* import the fontawesome core */
import { library } from "@fortawesome/fontawesome-svg-core";

/* import font awesome icon component */
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
/* import specific icons */
// import { faTwitterSquare } from "@fortawesome/free-brands-svg-icons";

import storeYear from './storeSelectedYear.js'; //store dynamically selected year from the side menu
import storeAgency from './storeSelectedAgency.js'; //store dynamically selected year from the side menu

import {
    faGripVertical, //slider
    faEye,
    faMinus,
    faEyeSlash,
    faCloudArrowUp,
    faUsers,
    faCircle,
    faCircleLeft,
    faCircleArrowLeft,
    faBars,
    faGaugeHigh,
    faBullseye,
    faFile,
    faBook,
    faBookBookmark,
    faCaretDown,
    faSquarePlus,
    faMagnifyingGlass,
    faPen,
    faTrashCan,
    faCircleXmark,
    faCirclePlus,
    faCheck,
    faCircleUser,
    faFileLines,
    faChartLine,
    faComputerMouse,
    faPeopleLine,
    faCircleMinus,
    faGears,
    faCircleInfo,
    faDatabase,
    faFolderTree,
    faArrowRightLong,
    faDesktop,
    faCircleCheck,
    faBuildingColumns,
    faSackDollar,
    faBoxOpen,
    faPenNib,
    faPeopleGroup,
    faUserGroup,
    faPrint,
    faBriefcase,
    faUser,
    faWallet,
    faClock,
    faCube,
    faToggleOn,
    faToggleOff,
    faRectangleList,
    faClipboardUser,
    faCircleQuestion,
    faRightFromBracket,
    faCalendarDays,
    faUsersViewfinder,
    faLaptop,
    faLayerGroup,
    faSquare,
    faPlus,
    faTrash,
    faXmark,
    faCaretUp,
    faLeftLong,
    faCartFlatbed,
    faCodeBranch,
    faEnvelope,
    faLock,
    faPesoSign,
    faSquareCaretDown,
    faUserGear,
    faTv,
    faPhone
} from "@fortawesome/free-solid-svg-icons";
    
library.add(
    faGripVertical, //slider
    faEye,
    faMinus,
    faEyeSlash,
    faCloudArrowUp,
    faUsers,
    faCircle,
    faCircleLeft,
    faCircleArrowLeft,
    faBars,
    faGaugeHigh,
    faBullseye,
    faFile,
    faBook,
    faBookBookmark,
    faCaretDown,
    faSquarePlus,
    faMagnifyingGlass,
    faTrashCan,
    faCircleXmark,
    faCheck,
    faCircleUser,
    faFileLines,
    faChartLine,
    faComputerMouse,
    faPeopleLine,
    faCircleMinus,
    faCirclePlus,
    faGears,
    faCircleInfo,
    faDatabase,
    faFolderTree,
    faPen,
    faArrowRightLong,
    faDesktop,
    faCircleCheck,
    faBuildingColumns,
    faSackDollar,
    faBoxOpen,
    faPenNib,
    faPeopleGroup,
    faUserGroup,
    faPrint,
    faBriefcase,
    faUser,
    faWallet,
    faClock,
    faCube,
    faToggleOn,
    faToggleOff,
    faRectangleList,
    faClipboardUser,
    faCircleQuestion,
    faRightFromBracket,
    faCalendarDays,
    faUsersViewfinder,
    faLaptop,
    faLayerGroup,
    faSquare,
    faPlus,
    faTrash,
    faXmark,
    faCaretUp,
    faLeftLong,
    faCartFlatbed,
    faCodeBranch,
    faEnvelope,
    faLock,
    faPesoSign,
    faSquareCaretDown,
    faUserGear,
    faTv,
    faPhone
);

const appName =
    window.document.getElementsByTagName("title")[0]?.innerText || "ISSP";

// store selected year from the side menu to be use in get function before clicking a tab in strat plan
// if no selected year, import store from './storeSelectedYear.js' will be use for dynamic retreival of the selected year
const globalState = reactive({
    globalStartCY: 0,
    globalEndCY: 0
  });

// store selected year from the side menu to be use in get function before clicking a tab in strat plan
// if no selected year, import store from './storeSelectedYear.js' will be use for dynamic retreival of the selected year
const globalStateAgency = reactive({
    globalAgencyID: 0,
  });

createInertiaApp({
    title: (title) => `${title} - ${appName}`,

    resolve: (name) => require(`./Pages/${name}.vue`),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue, Ziggy)
            .use(storeYear)
            .use(storeAgency)
            .component("font-awesome-icon", FontAwesomeIcon)
            .provide('globalState', globalState)
            .provide('globalStateAgency', globalStateAgency)
            .mount(el);
    },
    progress: {
        color: "#4B5563",
    },
});
