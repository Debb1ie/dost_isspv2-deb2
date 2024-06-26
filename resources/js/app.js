import "./bootstrap";

import { createApp, h } from "vue";
import { createInertiaApp } from "@inertiajs/vue3";
import { ZiggyVue } from "../../vendor/tightenco/ziggy/dist/vue.m";

/* import the fontawesome core */
import { library } from "@fortawesome/fontawesome-svg-core";

/* import font awesome icon component */
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
/* import specific icons */
// import { faTwitterSquare } from "@fortawesome/free-brands-svg-icons";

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

createInertiaApp({
    title: (title) => `${title} - ${appName}`,

    resolve: (name) => require(`./Pages/${name}.vue`),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue, Ziggy)
            .component("font-awesome-icon", FontAwesomeIcon)
            .mount(el);
    },
    progress: {
        color: "#4B5563",
    },
});

import PdfViewer from './Components/PdfViewer.vue';

const app = createApp({});
app.component('pdf-viewer', PdfViewer);
app.mount('#app');

